@props(['label' => null, 'required' => false])

@php
    $isRequired = $required || $attributes->has('required');
    $selectId = $attributes->get('id') ?? ('select-' . \Illuminate\Support\Str::random(8));
@endphp

<div class="w-full">
    @if ($label)
        <label for="{{ $selectId }}" class="text-xs font-bold text-slate-700 block mb-1.5 uppercase tracking-wider">
            {{ $label }}
            @if ($isRequired)
                <span class="text-rose-500 font-bold">*</span>
            @endif
        </label>
    @endif
    <select {{ $isRequired ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full bg-white border border-[#E9EFEF] rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#ffa916]/20 focus:border-[#ffa916] transition-all duration-150 shadow-[0_2px_8px_rgba(11,19,15,0.02)]'])->merge($attributes->has('id') ? [] : ['id' => $selectId]) }}>
        {{ $slot ?? '' }}
    </select>
</div>