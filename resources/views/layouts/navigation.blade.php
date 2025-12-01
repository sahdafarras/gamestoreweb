<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    @auth
                        @if(auth()->user()->email == 'admin@gmail.com')
                            <!-- Admin Links -->
                            <x-nav-link href="{{ route('admin.games.index') }}" :active="request()->routeIs('admin.games.*')">
                                {{ __('Manage Games') }}
                            </x-nav-link>
                        @else
                            <!-- User Links -->
                            <x-nav-link href="{{ route('games.index') }}" :active="request()->routeIs('games.index')">
                                {{ __('Game Store') }}
                            </x-nav-link>

                            <x-nav-link href="{{ route('games.library') }}" :active="request()->routeIs('games.library')">
                                {{ __('My Library') }}
                            </x-nav-link>

                            <a href="{{ route('games.index') }}"
                               class="px-3 py-1 ml-3 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition text-sm">
                               Browse
                            </a>
                        @endif
                    @endauth

                    @guest
                        <x-nav-link href="{{ route('games.index') }}" :active="request()->routeIs('games.index')">
                            {{ __('Game Store') }}
                        </x-nav-link>
                        <a href="{{ route('games.index') }}"
                           class="px-3 py-1 ml-3 rounded-md bg-blue-600 text-white hover:bg-blue-700 transition text-sm">
                           Browse
                        </a>
                    @endguest

                </div>
            </div>

            <!-- Settings Dropdown (only when authenticated) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ auth()->user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:underline">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm text-gray-700 hover:underline">Register</a>
                        @endif
                    </div>
                @endguest
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            @auth
                @if(auth()->user()->email == 'admin@gmail.com')
                    <x-responsive-nav-link href="{{ route('admin.games.index') }}" :active="request()->routeIs('admin.games.*')">
                        {{ __('Manage Games') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link href="{{ route('games.index') }}" :active="request()->routeIs('games.index')">
                        {{ __('Game Store') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link href="{{ route('games.library') }}" :active="request()->routeIs('games.library')">
                        {{ __('My Library') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link href="{{ route('games.index') }}">
                        Browse
                    </x-responsive-nav-link>
                @endif
            @endauth

            @guest
                <x-responsive-nav-link href="{{ route('games.index') }}" :active="request()->routeIs('games.index')">
                    {{ __('Game Store') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link href="{{ route('games.index') }}">
                    Browse
                </x-responsive-nav-link>    
            @endguest

        </div>

        <!-- Responsive Settings -->
        <div class="pt-4 pb-1 border-t border-gray-200">

            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="font-medium text-sm text-gray-500">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                              onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @endauth

            @guest
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">Welcome</div>
                    <div class="font-medium text-sm text-gray-500">Please log in</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link href="{{ route('login') }}">
                        {{ __('Log in') }}
                    </x-responsive-nav-link>

                    @if (Route::has('register'))
                        <x-responsive-nav-link href="{{ route('register') }}">
                            {{ __('Register') }}
                        </x-responsive-nav-link>
                    @endif
                </div>
            @endguest

        </div>

    </div>
</nav>
