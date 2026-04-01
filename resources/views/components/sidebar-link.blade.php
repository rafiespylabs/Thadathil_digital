@props(['href', 'active'])
<a href="{{ $href }}"
   class="block w-full px-4 py-2 rounded-md
          {{ $active
                ? 'bg-indigo-100 text-indigo-700 font-semibold'
                : 'text-white hover:bg-indigo-500 hover:text-white' }}">
    {{ $slot }}
</a>
