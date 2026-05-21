@props(['url'])
<tr>
<td class="header" style="background-color: black; padding: 50px 0">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
@else
<img src="{{asset('images/logo-white.png')}}" alt={{config('app.name')}} style="max-width: 100%" width="250px"/>
{{-- {{ $slot }} --}}
@endif
</a>
</td>
</tr>
<tr>
    <td height="200px" style="background-image: url('{{asset('images/bg-mail.jpg')}}');
    background-size: cover; background-repeat: no-repeat">
    </td>
</tr>
