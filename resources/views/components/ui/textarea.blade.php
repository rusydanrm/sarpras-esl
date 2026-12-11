@props(['label' => null, 'error' => null, 'rows' => 3, 'required' => false])

@php
    $isRequired = $required || $attributes->has('required');
    $textareaId = $attributes->get('id') ?? ('textarea-' . \Illuminate\Support\Str::random(8));
@endphp

<div class="w-full">
    @if ($label)
        <label for="{{ $textareaId }}" class="text-xs font-semibold text-[#181B21] block mb-1.5">
            {{ $label }}
            @if ($isRequired)
                <span class="text-[#EF4444] font-bold">*</span>
            @endif
        </label>
    @endif
    <textarea rows="{{ $rows }}" {{ $isRequired ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full bg-white border border-[#DEE2E7] rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-[#181B21] placeholder-[#9EA9B9] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors duration-150'])->merge($attributes->has('id') ? [] : ['id' => $textareaId]) }}>{{ $slot }}</textarea>
    @if ($error)
        <p class="text-xs text-[#EF4444] mt-1 font-medium">{{ $error }}</p>
    @endif
</div>
