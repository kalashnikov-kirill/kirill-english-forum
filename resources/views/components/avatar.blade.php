@props(['user'])
@if($user->id <= 12)
<img class="avatar" width="46" height="46" src="/assets/avatars/{{ $user->id }}.svg" alt="">
@else
<span class="avatar initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name,0,1)) }}</span>
@endif
