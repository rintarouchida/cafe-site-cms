@props(['shop'])

<footer class="bg-wood mt-16 text-white">
    <div class="mx-auto max-w-5xl px-6 py-8 text-sm">
        <p class="font-bold">{{ $shop->name }}</p>
        <p class="mt-2">{{ $shop->address }}</p>
        <p class="mt-1">電話 {{ $shop->phone }}</p>
    </div>
</footer>
