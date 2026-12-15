@extends('gopinath-alankar.layout')
@section('title', ($joining ? 'Create account' : 'Sign in').' | Gopinath Alankar')
@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/access.css') }}">
@endpush
@section('page-content')
<main class="ga-access">
    <section class="ga-panel {{ $joining ? 'ga-wide' : '' }}">
        <aside><span>GOPINATH ALANKAR</span><strong>Jewellery for<br><i>every milestone.</i></strong></aside>
        <div class="ga-details">
            <nav aria-label="Customer account">
                <a href="{{ route('login') }}" @unless($joining) aria-current="page" @endunless>Sign in</a>
                <a href="{{ route('register') }}" @if($joining) aria-current="page" @endif>Create account</a>
            </nav>
            <h1>{{ $joining ? 'Create your account' : 'Welcome back' }}</h1>
            <p>{{ $joining ? 'Join to manage your jewellery savings in one place.' : 'Sign in to track your savings and payments.' }}</p>
            <form method="post" action="{{ route($joining ? 'register.submit' : 'login.submit') }}">
                @csrf
                @if($joining)
                    <label>Full name<input name="name" required maxlength="150" autocomplete="name" value="{{ old('name') }}"></label>
                @endif
                <label>Mobile number<input name="phone" required type="tel" autocomplete="tel" value="{{ old('phone') }}"
                    @if($joining) pattern="\+?[0-9]{8,15}" title="Enter 8–15 digits with an optional leading +" @endif></label>
                @if($joining)
                    <label>Email<input name="email" required type="email" autocomplete="email" value="{{ old('email') }}"></label>
                    <label>Date of birth<input name="date_of_birth" required type="date" autocomplete="bday" value="{{ old('date_of_birth') }}"></label>
                    <label class="ga-full">Address<textarea name="address" required rows="2" autocomplete="street-address">{{ old('address') }}</textarea></label>
                    <label>Marital status<select name="marital_status" required>
                        <option value="">Select status</option>
                        @foreach(['unmarried','married'] as $status)
                            <option value="{{ $status }}" @selected(old('marital_status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select></label>
                    <label>Anniversary date<input type="date" name="anniversary_date" value="{{ old('anniversary_date') }}"></label>
                @endif
                @foreach($joining ? ['password','password_confirmation'] : ['password'] as $field)
                    <label>{{ $field === 'password' ? 'Password' : 'Confirm password' }}
                        <span><input type="password" name="{{ $field }}" required autocomplete="{{ $joining ? 'new-password' : 'current-password' }}"
                            @if($joining) minlength="8" maxlength="72" placeholder="8–72 characters" @endif>
                            <button type="button" aria-label="Show {{ str_replace('_',' ', $field) }}">Show</button>
                        </span>
                    </label>
                @endforeach
                <button class="ga-full" type="submit">{{ $joining ? 'Create account' : 'Sign in' }} &nbsp; →</button>
            </form>
        </div>
    </section>
</main>
<script>
(() => {
    const form = document.querySelector('.ga-access form');
    const {marital_status: status, anniversary_date: date} = form.elements;
    if (status) {
        const sync = () => {
            date.required = status.value === 'married';
            date.disabled = date.parentElement.hidden = !date.required;
        };
        status.addEventListener('change', sync);
        sync();
    }
    form.querySelectorAll('button[type=button]').forEach(button => {
        button.addEventListener('click', () => {
            const input = button.previousElementSibling;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Hide' : 'Show';
            button.setAttribute('aria-label', button.textContent + ' ' + input.name.replace('_',' '));
        });
    });
})();
</script>
@endsection
