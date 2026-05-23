@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'input-custom w-full p-2 border border-gray-300 rounded-lg bg-transparent text-gray-200 
                           placeholder-gray-300 focus:ring-gray-400 focus:outline-none']) }}>
