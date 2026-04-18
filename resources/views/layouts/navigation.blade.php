<nav x-data="{ open: false }" class="top-nav">
    <div class="app-container">
        <div class="flex min-h-[5.5rem] items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="inline-flex">
                    <x-application-logo class="max-w-[16rem]" />
                </a>
            </div>

            <div class="hidden items-center gap-2 lg:flex">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">Dashboard</a>

                @if (Auth::user()->hasAnyRole(['student', 'admin', 'staff']))
                    <a href="{{ route('requests.index') }}" class="nav-link {{ request()->routeIs('requests.index') || request()->routeIs('requests.show') ? 'nav-link-active' : '' }}">My Requests</a>
                    <a href="{{ route('requests.create') }}" class="nav-link {{ request()->routeIs('requests.create') ? 'nav-link-active' : '' }}">New Request</a>
                @endif

                @if (Auth::user()->hasAnyRole(['admin', 'staff']))
                    <a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.requests.*') ? 'nav-link-active' : '' }}">Manage Requests</a>
                @endif

                @if (Auth::user()->hasRole('admin'))
                    <a href="{{ route('document-types.index') }}" class="nav-link {{ request()->routeIs('document-types.*') ? 'nav-link-active' : '' }}">Document Types</a>
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'nav-link-active' : '' }}">Reports</a>
                @endif
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                <div class="text-right">
                    <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">{{ Auth::user()->name }}</p>
                    <p class="text-xs uppercase tracking-[0.22em] text-slate-500">{{ Auth::user()->role_label }}</p>
                </div>

                <x-dropdown align="right" width="48" contentClasses="rounded-2xl border border-[color:var(--app-line)] bg-white/95 p-2">
                    <x-slot name="trigger">
                        <button class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[color:var(--app-line)] bg-white text-[color:var(--app-ink)] transition hover:border-[color:var(--app-accent)] hover:text-[color:var(--app-ink-strong)] focus:outline-none">
                            <span class="text-sm font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Log Out</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = !open" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[color:var(--app-line)] bg-white text-[color:var(--app-ink)] lg:hidden">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <div x-show="open" x-transition class="border-t border-[color:var(--app-line)] pb-6 pt-4 lg:hidden" style="display: none;">
            <div class="flex flex-col gap-2">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">Dashboard</a>

                @if (Auth::user()->hasAnyRole(['student', 'admin', 'staff']))
                    <a href="{{ route('requests.index') }}" class="nav-link {{ request()->routeIs('requests.index') || request()->routeIs('requests.show') ? 'nav-link-active' : '' }}">My Requests</a>
                    <a href="{{ route('requests.create') }}" class="nav-link {{ request()->routeIs('requests.create') ? 'nav-link-active' : '' }}">New Request</a>
                @endif

                @if (Auth::user()->hasAnyRole(['admin', 'staff']))
                    <a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.requests.*') ? 'nav-link-active' : '' }}">Manage Requests</a>
                @endif

                @if (Auth::user()->hasRole('admin'))
                    <a href="{{ route('document-types.index') }}" class="nav-link {{ request()->routeIs('document-types.*') ? 'nav-link-active' : '' }}">Document Types</a>
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'nav-link-active' : '' }}">Reports</a>
                @endif

                <a href="{{ route('profile.edit') }}" class="nav-link">Profile</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full justify-start">Log Out</button>
                </form>
            </div>
        </div>
    </div>
</nav>
