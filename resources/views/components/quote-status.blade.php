@props(['status'])

<span @class([
    'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
    'bg-yellow-100 text-yellow-800' => $status === 'openstaand',
    'bg-green-100 text-green-800' => $status === 'verzonden',
    'bg-gray-100 text-gray-700' => ! in_array($status, ['openstaand', 'verzonden'], true),
])>
    {{ ucfirst($status) }}
</span>
