@extends('layouts.public')

@section('title', "ギャラリー | {$shop->name}")
@section('description', "{$shop->name}の店内や商品の写真")

@push('scripts')
    @vite('resources/js/public/gallery.ts')
@endpush

@section('content')
    <main class="mx-auto max-w-5xl px-6 py-12">
        <h1 class="text-wood text-2xl font-bold">ギャラリー</h1>

        @if ($photos->isEmpty())
            <p class="mt-10">ただいま準備中です。</p>
        @else
            <ul class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5">
                @foreach ($photos as $photo)
                    <li>
                        <a
                            href="{{ $photo->media->url() }}"
                            data-lightbox-link
                            data-caption-text="{{ $photo->caption }}"
                            aria-label="{{ $photo->caption ?? $photo->media->alt ?? "写真{$loop->iteration}" }}を拡大する"
                            class="block overflow-hidden rounded-2xl"
                        >
                            <x-photo
                                :media="$photo->media"
                                :lazy="$loop->index >= 4"
                                sizes="(min-width: 768px) 320px, 50vw"
                                class="aspect-square w-full object-cover"
                            />
                        </a>
                        @if ($photo->caption)
                            <p class="mt-2 text-sm break-words">{{ $photo->caption }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>

            <dialog data-lightbox aria-label="写真の拡大表示" class="text-ink m-auto max-w-[min(95vw,64rem)] rounded-2xl bg-white p-3 backdrop:bg-black/70">
                <img alt="" class="mx-auto max-h-[75vh] w-auto max-w-full rounded-xl">
                <p data-caption aria-live="polite" class="mt-2 text-center text-sm break-words"></p>
                <div class="mt-2 flex justify-center gap-3">
                    <button type="button" data-prev class="rounded-full border px-4 py-2 text-sm">前の写真</button>
                    <button type="button" data-next class="rounded-full border px-4 py-2 text-sm">次の写真</button>
                    <button type="button" data-close class="rounded-full border px-4 py-2 text-sm">閉じる</button>
                </div>
            </dialog>
        @endif
    </main>
@endsection
