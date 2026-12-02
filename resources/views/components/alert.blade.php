@props(['type' => 'info'])

<div @class([
    'rounded border p-4',
    'border-blue-200 bg-blue-50 text-blue-800' => $type === 'info',
    'border-green-200 bg-green-50 text-green-800' => $type === 'success',
    'border-red-200 bg-red-50 text-red-800' => $type === 'error',
])>
    {{ $slot }}
</div>