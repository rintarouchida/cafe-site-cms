@props(['media', 'sizes', 'lazy' => true])

{{-- 表示幅に合う大きさをブラウザーに選ばせる。幅と高さを出して、読み込み中のずれを防ぐ --}}
<img
    src="{{ $media->thumbUrl() }}"
    srcset="{{ $media->thumbUrl() }} {{ $media->thumbWidth() }}w, {{ $media->url() }} {{ $media->width }}w"
    sizes="{{ $sizes }}"
    width="{{ $media->width }}"
    height="{{ $media->height }}"
    alt="{{ $media->alt }}"
    @if ($lazy) loading="lazy" @endif
    {{ $attributes }}
>
