@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#00ac77] focus:ring-[#00ac77] rounded-md shadow-sm']) }}>
