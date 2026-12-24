@props(['post'])

<time datetime="{{ $post->published_at->toDateString() }}" {{ $attributes }}>{{ $post->published_at->isoFormat('YYYY年M月D日') }}</time>
