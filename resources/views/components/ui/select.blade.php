@props(['label' => null, 'error' => null, 'required' => false])

@php
    $isRequired = $required || $attributes->has('required');
    $selectId = $attributes->get('id') ?? ('select-' . \Illuminate\Support\Str::random(8));
@endphp

<div class="w-full">
    @if ($label)
        <label for="{{ $selectId }}" class="text-xs font-semibold text-[#181B21] block mb-1.5">
            {{ $label }}
            @if ($isRequired)
                <span class="text-[#EF4444] font-bold">*</span>
            @endif
        </label>
    @endif
    <select {{ $isRequired ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full bg-white border border-[#DEE2E7] rounded-xl px-3.5 py-2.5 min-h-[42px] text-base sm:text-sm text-[#181B21] focus:outline-none focus:ring-2 focus:ring-[#120F8B]/15 focus:border-[#120F8B] transition-colors duration-150 cursor-pointer'])->merge($attributes->has('id') ? [] : ['id' => $selectId]) }}>
        {{ $slot ?? '' }}
    </select>
    @if ($error)
        <p class="text-xs text-[#EF4444] mt-1 font-medium">{{ $error }}</p>
    @endif
</div>