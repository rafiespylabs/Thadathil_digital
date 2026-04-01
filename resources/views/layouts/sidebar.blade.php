<aside class="w-64 bg-black border-r md:block">
    <div class="h-16 flex items-center px-6 border-b font-bold">
        <img src="{{ asset('web/assets/images/logo/logo.png') }}" alt="{{ config('app.name') }}" class="block h-15 w-auto fill-current text-gray-800">
    </div>
    <nav class="p-4 space-y-1">
        <x-sidebar-link href="{{ route('dashboard') }}"
            :active="request()->routeIs('dashboard')">
            Dashboard
        </x-sidebar-link>
        <x-sidebar-link href="{{ route('services.index') }}"
            :active="request()->routeIs('services.index')">
           Services
        </x-sidebar-link>
        <div x-data="{ open: {{ request()->routeIs('portfolios.*')||request()->routeIs('categories.*') ? 'true' : 'false' }} }">
            <button @click="open = !open"
            class="w-full flex justify-between items-center px-3 py-2 text-left rounded-md hover:bg-gray-800 text-white">
            <span>Portfolio</span>
            <svg :class="{'rotate-180': open}" 
                class="w-4 h-4 transform transition-transform duration-200"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <div x-show="open" x-transition class="ml-4 mt-1 space-y-1">
                <x-sidebar-link href="{{ route('categories.index') }}"
                    :active="request()->routeIs('categories.index')">
                    All Categories
                </x-sidebar-link>
                <x-sidebar-link href="{{ route('portfolios.index') }}"
                    :active="request()->routeIs('portfolios.index')">
                    Portfolios
                </x-sidebar-link>
            </div>
        </div>
        <x-sidebar-link href="{{ route('blogs.index') }}"
            :active="request()->routeIs('blogs.index')">
           Blogs
        </x-sidebar-link>
        <x-sidebar-link href="{{ route('seo.index') }}"
            :active="request()->routeIs('seo.index')">
           SEO Settings
        </x-sidebar-link>
        <x-sidebar-link href="{{ route('studio_services.index') }}"
            :active="request()->routeIs('studio_services.index')">
           Studio Services
        </x-sidebar-link>
        
    </nav>
</aside>
