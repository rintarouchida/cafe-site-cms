@props(['name', 'label', 'required' => false, 'help' => null])

{{-- 入力欄、説明、エラーを結び付け、読み上げでも分かるようにする --}}
<div>
    <label for="{{ $name }}" class="font-bold">
        {{ $label }}
        <span class="ml-1 text-sm font-normal">{{ $required ? '(必須)' : '(任意)' }}</span>
    </label>
    @if ($help)
        <p id="{{ $name }}-help" class="mt-1 text-sm">{{ $help }}</p>
    @endif
    {{ $slot }}
    @error($name)
        <p id="{{ $name }}-error" class="mt-1 text-sm font-bold text-red-700">{{ $message }}</p>
    @enderror
</div>
