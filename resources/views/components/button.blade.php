@props(['color' => 'blue', 'href' => '#'])

@php
    $colorClass = match($color) {
        'red' => 'bg-red-500 hover:bg-red-600 text-white',
        'green' => 'bg-green-500 hover:bg-green-600 text-white',
        'blue' => 'bg-blue-500 hover:bg-blue-600 text-white',
        'pink' => 'bg-pink-500 hover:bg-pink-600 text-white',
        default => 'bg-gray-500 hover:bg-gray-600 text-white'
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "px-4 py-2 rounded $colorClass inline-block text-center mt-2"]) }}>
    {{ $slot }}
</a>