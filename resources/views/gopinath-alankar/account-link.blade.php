@php($accountRoute = match (auth()->user()?->role) {
    'admin', 'staff' => 'admin.dashboard',
    null => 'login',
    default => 'account.dashboard',
})
@php($popup = config('mobile.enabled') && auth('web')->guest())
<a href="{{ $popup ? '#account' : route($accountRoute) }}"
    @if($popup) data-account-open aria-haspopup="dialog" aria-controls="customer-access" @endif
    class="flex items-center justify-center gap-1.5 rounded-full border border-stone-200 px-3 py-2 text-xs font-semibold text-stone-700"
    aria-label="{{ auth()->check() ? 'My account' : 'Access account' }}">
    <i class="fi fi-rr-user" aria-hidden="true"></i>
    @unless ($compactAccountLink ?? false)
        {{ auth()->check() ? 'My account' : 'Account' }}
    @endunless
</a>
