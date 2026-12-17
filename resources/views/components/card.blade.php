@props(['is' => 'a'])

<{{ $is }} href="{{ $attributes->get('href', '#') }}"
    {{ $attributes->except('href')->merge([
        'class' => 'block border border-border rounded-lg md:text-sm p-4 bg-card',
    ]) }}>
    {{ $slot }}
    </{{ $is }}>
