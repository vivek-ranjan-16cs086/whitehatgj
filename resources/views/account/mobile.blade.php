<link rel="stylesheet" href="{{ asset('assets/css/account-dialog.css') }}">
<dialog id="customer-access" aria-labelledby="access-title">
    <div class="access-banner">
        <span>Gopinath Alankar</span>
        <button type="button" aria-label="Close account window" data-close>×</button>
    </div>
    <div class="access-body">
        <h2 id="access-title">Your account</h2>
        <p id="chosen-scheme" hidden></p>
        <p id="access-error" role="alert" hidden></p>
        <form method="post" action="{{ route('mobile.send') }}" id="send-code">
            @csrf
            <p>Enter your mobile number to start a plan or manage your jewellery savings.</p>
            <label for="account-mobile">Mobile number</label>
            <div class="number-entry">
                <span>+91</span>
                <input id="account-mobile" name="phone" type="tel" autocomplete="tel-national" inputmode="numeric" enterkeyhint="go" pattern="[6-9][0-9]{9}" title="Enter a 10-digit Indian mobile number" placeholder="10-digit number" required>
            </div>
            <button type="submit">Send OTP <span aria-hidden="true">→</span></button>
            <small>First visit? Verification creates your account.</small>
        </form>
        <form method="post" action="{{ route('mobile.verify') }}" id="verify-code" hidden>
            @csrf
            <input type="hidden" name="phone">
            <p>Enter the six digits for <b id="account-phone"></b>. The code expires in five minutes.</p>
            <label id="code-label" for="otp">One-time password</label>
            <input id="otp" name="otp" type="hidden">
            <button type="submit">Verify & open dashboard <span aria-hidden="true">→</span></button>
            <div class="code-tools">
                <button type="button" data-change>Change number</button>
                <button type="button" id="resend">Resend code</button>
            </div>
            @if(app()->environment('local', 'testing') && !config('mobile.endpoint'))
                <small>Test mode · No SMS is sent.</small>
            @endif
        </form>
    </div>
</dialog>
<script src="{{ asset('assets/js/mobile-otp.js') }}?v=6" defer></script>
