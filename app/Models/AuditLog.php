<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLog extends Model
{
    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'details', 'ip_address'];
    protected function casts(): array { return ['details' => 'array']; }

    public static function record(Request $request, string $action, ?Model $subject = null, ?User $actor = null): self
    {
        $actor ??= $request->user();
        // Store a label for catalogue records even after deletion. Never copy request payloads.
        $label = match (true) {
            $subject instanceof Product, $subject instanceof ProductCategory,
            $subject instanceof Scheme, $subject instanceof StoreLocation => $subject->name,
            $subject instanceof HomeBanner, $subject instanceof StorePromise,
            $subject instanceof Offer => $subject->title,
            default => null,
        };
        $details = [
            'actor' => $actor->name,
            'subject_label' => $label,
            'user_agent' => mb_scrub(mb_substr((string) $request->userAgent(), 0, 512)),
            'city' => $request->server('GEOIP_CITY'),
        ];
        if ($subject && str_ends_with($action, '.updated')) {
            $details['changed_fields'] = array_values(array_diff(array_keys($subject->getChanges()),
                ['updated_at', 'password', 'remember_token', 'email_verified_at']));
        }
        if ($subject && isset($subject->is_active)) {
            $details['is_active'] = (bool) $subject->is_active;
        }
        if ($subject instanceof Payment) {
            $details['receipt_number'] = $subject->receipt_number;
            $details['amount'] = $subject->amount;
        }
        if ($subject instanceof ExchangeEnquiry) {
            $details['status'] = $subject->status;
        }

        return self::create([
            'user_id' => $actor->getKey(),
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'ip_address' => $request->ip(),
            'details' => array_filter($details, fn ($value) => $value !== null && $value !== []),
        ]);
    }

    public function activityLabel(): string
    {
        $label = ucfirst(str_replace(['.', '_'], ' ', $this->action));
        if ($this->subject_id) {
            $label .= ' #'.$this->subject_id;
        }
        if (!empty($this->details['subject_label'])) {
            $label .= ' · '.$this->details['subject_label'];
        }
        if (!empty($this->details['changed_fields'])) {
            $label .= ' ('.str_replace('_', ' ', implode(', ', $this->details['changed_fields'])).')';
        }
        return $label;
    }
}
