@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-600 bg-gray-700/50 text-white focus:border-emerald-500 focus:ring focus:ring-emerald-500 focus:ring-opacity-50 rounded-md shadow-sm']) !!}>
