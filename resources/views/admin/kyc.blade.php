@extends('layouts.admin')
@section('page-title', 'KYC reviews')
@section('content')
<section style="display:grid;gap:20px">
    @forelse($customers as $customer)
        <article style="padding:24px;background:white;border:1px solid #e4ddd4;border-radius:14px">
            <h2>{{ $customer->name }}</h2>
            <p>{{ $customer->phone }} · {{ $customer->email }} · DOB {{ $customer->date_of_birth?->format('d M Y') }}</p>
            <p>{{ $customer->address }}</p>
            <p>Masked Aadhaar ending {{ $customer->kyc_document['last_four'] }} · Submitted {{ $customer->kyc_submitted_at?->diffForHumans() }}</p>
            <details>
                <summary style="cursor:pointer">Review document and decide</summary>
                <p>Check the name, date of birth and last four digits. Reject unmasked or unclear images. Do not include identity numbers in the reason.</p>
                @foreach(['front' => 'Front side', 'back' => 'Back side'] as $side => $label)
                    @if($side === 'back' && !isset($customer->kyc_document['back']))
                        <p role="alert">Back side missing. Request resubmission with both sides.</p>
                    @else
                        <h3>Aadhaar · {{ $label }}</h3>
                        <img loading="lazy" style="max-width:100%;max-height:420px" src="{{ route('admin.kyc.document', [$customer, $side]) }}" alt="Masked Aadhaar {{ $side }}">
                    @endif
                @endforeach
                <form method="post" action="{{ route('admin.kyc.decide', $customer) }}" style="display:grid;gap:14px;margin-top:16px">
                    @csrf
                    <input type="hidden" name="submission" value="{{ hash('sha256', $customer->kyc_document['path']) }}">
                    <label>Reason for rejection, shown to customer <textarea name="reason" maxlength="300" style="width:100%;border:1px solid #bbb"></textarea></label>
                    <div>
                        @if(isset($customer->kyc_document['back']))
                            <button type="submit" name="decision" value="verified" style="background:#175139;color:white;padding:12px 18px;border-radius:8px">Approve KYC</button>
                        @endif
                        <button type="submit" name="decision" value="rejected" style="background:#7f2633;color:white;padding:12px 18px;border-radius:8px">Request resubmission</button>
                    </div>
                </form>
            </details>
        </article>
    @empty
        <p>No customer documents are waiting for review.</p>
    @endforelse
    {{ $customers->links() }}
</section>
@endsection
