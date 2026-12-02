@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'required' => false,
    'autofocus' => false,
    'autocomplete' => null,
    'placeholder' => '',
])

<div {{ $attributes->only('class') }}>
    @if ($label || isset($labelRight))
        <div class="flex items-center justify-between mb-1.5">
            @if ($label)
                <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700">
                    {{ $label }}
                    @if ($required)
                        <span class="text-rose-500">*</span>
                    @endif
                </label>
            @endif

            @isset($labelRight)
                {{ $labelRight }}
            @endisset
        </div>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if ($required) required @endif
        @if ($autofocus) autofocus @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        {{ $attributes->except('class')->merge([
            'class' => 'block w-full rounded-xl border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/20'
        ]) }}
    />

    @error($name)
        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror
</div>