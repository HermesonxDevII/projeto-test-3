<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Mirantte')
<!-- <img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo"> -->
<img src="{{ asset('assets/img/mirantte_logo@2x.png') }}" class="logo" alt="Mirantte Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
