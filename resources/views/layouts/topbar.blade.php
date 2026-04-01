<header class="h-16 bg-white border-b flex justify-end items-center px-6">
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button class="flex items-center text-sm">
                {{ Auth::user()->name }}
            </button>
        </x-slot>
        <x-slot name="content">
            <x-dropdown-link :href="route('profile.edit')">
                Profile
            </x-dropdown-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Logout
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>

</header>
