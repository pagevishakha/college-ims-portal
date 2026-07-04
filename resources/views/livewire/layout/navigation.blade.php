<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate class="text-lg font-bold text-indigo-600">
                        Mini College IMS
                    </a>
                </div>

                <div class="hidden space-x-6 sm:ms-10 sm:flex">
                    @auth
                        @if (auth()->user()->isStudent())
                            <a href="{{ route('student.dashboard') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-indigo-600">My Dashboard</a>
                        @elseif (auth()->user()->isFaculty())
                            <a href="{{ route('faculty.dashboard') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-indigo-600">Review Queue</a>
                        @elseif (auth()->user()->isAdmin())
                            <a href="{{ route('admin.users') }}" wire:navigate class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-indigo-600">Manage Users</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                <span class="mr-4 text-sm text-slate-500">{{ auth()->user()->name }} <span class="capitalize text-slate-400">({{ auth()->user()->role }})</span></span>

                <div class="relative">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-slate-500 hover:text-rose-600">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-500">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="space-y-1 pb-3 pt-2">
            @auth
                @if (auth()->user()->isStudent())
                    <a href="{{ route('student.dashboard') }}" wire:navigate class="block px-4 py-2 text-sm text-slate-600">My Dashboard</a>
                @elseif (auth()->user()->isFaculty())
                    <a href="{{ route('faculty.dashboard') }}" wire:navigate class="block px-4 py-2 text-sm text-slate-600">Review Queue</a>
                @elseif (auth()->user()->isAdmin())
                    <a href="{{ route('admin.users') }}" wire:navigate class="block px-4 py-2 text-sm text-slate-600">Manage Users</a>
                @endif
            @endauth
            <form method="POST" action="{{ route('logout') }}" class="px-4 py-2">
                @csrf
                <button type="submit" class="text-sm text-slate-600">{{ __('Log Out') }}</button>
            </form>
        </div>
    </div>
</nav>
