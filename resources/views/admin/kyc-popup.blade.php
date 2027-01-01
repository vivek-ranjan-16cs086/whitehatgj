<dialog id="kyc-popup" class="admin-kyc-popup">
    <div class="admin-kyc-popup-head">
        <div><h2>KYC verification requests</h2><p>Review submitted documents and verify customers.</p></div>
        <button type="button" onclick="this.closest('dialog').close()" aria-label="Close">&times;</button>
    </div>
    <div class="admin-kyc-popup-list">
        @forelse($customers as $customer)
            <article class="admin-kyc-request" data-kyc-customer="{{ $customer->id }}" hidden>
                <div>
                    <h3>{{ $customer->name }}</h3>
                    <p>{{ $customer->phone }} · {{ $customer->email }} · DOB {{ $customer->date_of_birth?->format('d M Y') }}</p>
                    <p>{{ $customer->address }}</p>
                    <small>Masked Aadhaar ending {{ $customer->kyc_document['last_four'] }} · {{ $customer->kyc_submitted_at?->diffForHumans() }}</small>
                </div>
                <div class="admin-kyc-images">
                    @foreach(['front' => 'Front', 'back' => 'Back'] as $side => $label)
                        @if($side === 'back' && !isset($customer->kyc_document['back']))
                            <span>Back side missing</span>
                        @else
                            <a href="{{ route('admin.kyc.document', [$customer, $side]) }}" target="_blank" rel="noreferrer"><img src="{{ route('admin.kyc.document', [$customer, $side]) }}" alt="{{ $label }} Aadhaar document"><span>{{ $label }}</span></a>
                        @endif
                    @endforeach
                </div>
                <form method="post" action="{{ route('admin.kyc.decide', $customer) }}" class="admin-kyc-actions">
                    @csrf
                    <input type="hidden" name="submission" value="{{ hash('sha256', $customer->kyc_document['path']) }}">
                    <textarea name="reason" maxlength="300" placeholder="Reason if requesting resubmission"></textarea>
                    @if(isset($customer->kyc_document['back']))<button type="submit" name="decision" value="verified">Approve KYC</button>@endif
                    <button type="submit" name="decision" value="rejected">Request resubmission</button>
                </form>
            </article>
        @empty
            <p class="admin-kyc-empty">No customer documents are waiting for review.</p>
        @endforelse
    </div>
</dialog>
