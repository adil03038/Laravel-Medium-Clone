@props(['user', 'size' => "w-12 h-12"])

@if ($user->imageUrl())
    <img src="{{$user->imageUrl()}}" alt="{{$user->name}}'s Avatar" class="{{$size}} rounded-full">
@else 
    <img src="{{Storage::url("avatars/dummy_avatar.png")}}" alt="Dummy Avatar" class="{{$size}} rounded-full">
@endif