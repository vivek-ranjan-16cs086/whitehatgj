@extends('layouts.admin')
@section('page-title', 'My profile')
@section('description', 'Manage your '.ucfirst($user->role).' account.')
@section('content')
<div class="admin-content-grid">
    <section class="panel profile-details">
        <h2>Profile details</h2>
        <form class="form-stack" action="{{ route('admin.profile.update') }}" method="post">
            @csrf
            @method('PUT')
            <label>Full name
                <input name="name" autocomplete="name" required maxlength="150" value="{{ old('name', $user->name) }}">
            </label>
            <label>Sign-in mobile number
                <input name="phone" type="tel" autocomplete="tel" required maxlength="20" value="{{ old('phone', $user->phone) }}">
            </label>
            <label>Email address
                <input name="email" type="email" autocomplete="email" required maxlength="190" value="{{ old('email', $user->email) }}">
            </label>
            <label>Address (optional)
                <textarea name="address" autocomplete="street-address" maxlength="2000" rows="3">{{ old('address', $user->address) }}</textarea>
            </label>
            <label>Current password
                <input name="current_password" type="password" autocomplete="current-password">
                <small>Required when changing your mobile number or email.</small>
            </label>
            <button class="button">Save changes</button>
        </form>
    </section>
    <div class="profile-settings">
        <section class="panel" id="photo">
            <h2>Profile photo</h2>
            <div class="profile-photo">
                <div>
                    @include('admin.avatar')
                    @if($hasPhoto)
                        <form action="{{ route('admin.profile.remove') }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="mini-button danger-button">Remove photo</button>
                        </form>
                    @endif
                </div>
                <form class="form-stack" action="{{ route('admin.profile.upload') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <label>Choose photo
                        <input type="file" name="photo" required accept="image/jpeg,image/png,image/webp">
                    </label>
                    <small>JPEG, PNG or WebP up to 2 MB and 4096 × 4096 pixels. Photos are cropped to a square from the centre.</small>
                    <button class="button">{{ $hasPhoto ? 'Replace photo' : 'Upload photo' }}</button>
                </form>
            </div>
        </section>
        <section class="panel" id="password">
            <h2>Change password</h2>
            <form class="form-stack" action="{{ route('admin.profile.password') }}" method="post">
                @csrf
                @method('PUT')
                <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
                <label>New password (at least 8 characters)<input type="password" name="password" autocomplete="new-password" minlength="8" required></label>
                <label>Confirm new password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required></label>
                <button class="button">Update password</button>
            </form>
        </section>
    </div>
</div>
@endsection
