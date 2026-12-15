<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KycReviewController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')->where('kyc_status', 'pending')
            ->oldest('kyc_submitted_at')->paginate(12);
        return view('admin.kyc', compact('customers'));
    }

    public function document(Request $request, User $user, string $side = 'front')
    {
        abort_unless($user->role === 'customer' && $user->kyc_status === 'pending' && $user->kyc_document, 404);
        $document = $user->kyc_document;
        if ($side === 'back') {
            abort_unless(isset($document['back']), 404);
            $document = $document['back'];
        }
        $contents = Storage::disk('local')->get($document['path']);
        abort_unless($contents, 404);
        AuditLog::record($request, 'kyc.'.$side.'.viewed', $user);
        return response(Crypt::decryptString($contents), 200, [
            'Content-Type' => $document['mime'], 'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff', 'Cross-Origin-Resource-Policy' => 'same-origin',
        ]);
    }

    public function decide(Request $request, User $user)
    {
        $data = $request->validate([
            'decision' => 'required|in:verified,rejected',
            'reason' => 'nullable|required_if:decision,rejected|string|max:300',
            'submission' => 'required|string',
        ]);
        $paths = DB::transaction(function () use ($user, $request, $data) {
            $user = User::lockForUpdate()->findOrFail($user->id);
            abort_unless($user->role === 'customer' && $user->kyc_status === 'pending' && $user->kyc_document
                && hash_equals(hash('sha256', $user->kyc_document['path']), $data['submission']), 409);
            $paths = array_filter([$user->kyc_document['path'], $user->kyc_document['back']['path'] ?? null]);
            if ($data['decision'] === 'verified') {
                abort_unless($user->is_active && $user->phone_verified_at && count($paths) === 2, 409);
                foreach ($paths as $path) {
                    abort_unless(Storage::disk('local')->exists($path), 409);
                }
            }
            $user->kyc_status = $data['decision'];
            $user->kyc_reason = $data['decision'] === 'rejected' ? $data['reason'] : null;
            $user->kyc_reviewed_at = now();
            $user->kyc_reviewer_id = $request->user()->id;
            $user->kyc_document = null;
            $user->save();
            AuditLog::record($request, 'kyc.'.$data['decision'], $user);
            return $paths;
        });
        Storage::disk('local')->delete($paths);
        return to_route('admin.kyc.index')->with('success', 'Review recorded.');
    }
}
