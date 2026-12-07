@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-barroc-yellow focus:ring-barroc-yellow rounded-md shadow-sm']) }}>
