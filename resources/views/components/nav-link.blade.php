@props(['href', 'active' => false])

<a href="{{ $href }}"
   class="{{ $active
       ? 'font-semibold text-blue-600'
       : 'text-gray-600 hover:text-gray-900' }}">
    {{ $slot }}
</a>