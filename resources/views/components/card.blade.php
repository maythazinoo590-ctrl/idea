@props(['is' => 'a'])

<{{ $is }}
    @if ($is === 'a')
        href="{{ $attributes->get('href', '#') }}"
    @endif
    {{ $attributes->except('href')->merge([
        'class' => 'block border border-border rounded-lg md:text-sm p-4 bg-card',
    ]) }}>
    {{ $slot }}
    </{{ $is }}>
