@php $len = mb_strlen((string) $text); @endphp
@if($len)
  <span class="badge {{ $len > $max ? 'text-bg-warning' : 'text-bg-light border' }} ms-1" title="{{ $len > $max ? 'Longer than '.$max.' characters, Google may cut it' : 'Good length' }}">{{ $len }}</span>
@else
  <span class="badge text-bg-danger ms-1">missing</span>
@endif
