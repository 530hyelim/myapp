<p>@{{ $name }}</p>
<p>{{ $name }}</p>
<?php $name = htmlspecialchars($name); ?>
<p>{!! $script !!}</p>
<p>지금은 {{ now() }} 입니다.</p>

@for ($i = 0; $i < 10; $i++)
    숫자 증가 {{ $i }} <br>
@endfor

{{-- . / \ 가능 --}}
@include('sub.inc')
@includeIf('sub/inx')

@php
    $a = 10;
    $a++;
    echo '<p>a의 값은 '.$a.' 입니다</p>';
@endphp