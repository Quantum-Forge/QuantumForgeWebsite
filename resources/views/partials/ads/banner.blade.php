@php
    $width = (int) $width;
    $height = (int) $height;
    $key = (string) $key;
@endphp
<div class="qf-ad qf-ad-{{ $width }}x{{ $height }} {{ $class ?? '' }}">
    <script>
        atOptions = {
            'key' : '{{ $key }}',
            'format' : 'iframe',
            'height' : {{ $height }},
            'width' : {{ $width }},
            'params' : {}
        };
    </script>
    <script data-cfasync="false" src="https://bauval.org/22/{{ $key }}"></script>
</div>
