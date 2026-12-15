@if($hasPhoto)
    <img class="avatar" src="{{ route('admin.profile.photo') }}" alt="">
@else
    <span class="avatar" aria-hidden="true"></span>
@endif
