<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Payroll') - Payroll Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                        serif: ['DM Serif Display', 'serif'],
                    },
                    colors: {
                        shell: '#0d1117',
                        panel: '#161b22',
                        line: '#30363d',
                        ink: '#e6edf3',
                        muted: '#8b949e',
                        gold: '#f0b429',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button { margin: 0; }
    </style>
</head>
<body class="min-h-screen bg-shell text-ink font-sans antialiased">
    @auth
        @php
            $role = auth()->user()->role;
            $nav = [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'layout-dashboard', 'roles' => ['admin', 'finance', 'employee']],
                ['label' => 'Employees', 'route' => 'employees.index', 'icon' => 'users', 'roles' => ['admin']],
                ['label' => 'Payroll', 'route' => 'payroll.index', 'icon' => 'wallet-cards', 'roles' => ['admin', 'finance']],
                ['label' => 'My Profile', 'route' => 'employee.profile', 'icon' => 'user-round', 'roles' => ['employee']],
                ['label' => 'Payslips', 'route' => 'employee.payslips', 'icon' => 'receipt-text', 'roles' => ['employee']],
            ];
        @endphp

        <button id="sidebarToggle" class="fixed left-4 top-4 z-50 rounded-md border border-line bg-panel p-2 text-ink shadow lg:hidden" aria-label="Open navigation">
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-line bg-[#0b0f15]/95 backdrop-blur transition-transform duration-200 lg:translate-x-0">
            <div class="flex h-full flex-col">
                <div class="border-b border-line px-6 py-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-md bg-gradient-to-br from-gold to-[#ffe08a] text-lg font-black text-[#111827]">PX</span>
                        <span>
                            <span class="block font-serif text-2xl leading-6 text-ink">Payroll</span>
                            <span class="text-xs uppercase tracking-[0.25em] text-muted">Cameroon</span>
                        </span>
                    </a>
                </div>

                <nav class="flex-1 space-y-1 px-4 py-5">
                    @foreach ($nav as $item)
                        @if (in_array($role, $item['roles']))
                            <a href="{{ route($item['route']) }}" class="group flex items-center gap-3 rounded-md px-3 py-3 text-sm font-semibold transition {{ request()->routeIs($item['route']) ? 'bg-gold text-[#111827]' : 'text-muted hover:bg-panel hover:text-ink' }}">
                                <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5"></i>
                                {{ $item['label'] }}
                            </a>
                        @endif
                    @endforeach
                </nav>

                <div class="border-t border-line p-4">
                    <div class="mb-4 rounded-md border border-line bg-panel p-3">
                        <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                        <span class="mt-3 inline-flex rounded-full border border-gold/30 bg-gold/10 px-3 py-1 text-xs font-semibold capitalize text-gold">{{ $role }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="flex w-full items-center justify-center gap-2 rounded-md border border-line px-3 py-2 text-sm font-semibold text-muted transition hover:border-gold/60 hover:text-gold">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    @endauth

    <main class="@auth lg:pl-72 @endauth min-h-screen">
        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            @auth
                <header class="mb-8 flex flex-col gap-3 pt-12 lg:pt-2">
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-gold">@yield('eyebrow', 'Payroll Office')</p>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h1 class="font-serif text-4xl text-ink md:text-5xl">@yield('page-title', 'Dashboard')</h1>
                            <p class="mt-2 max-w-2xl text-sm text-muted">@yield('page-subtitle', 'Manage payroll operations with approvals, audit trails, and XAF disbursements.')</p>
                        </div>
                        @yield('page-actions')
                    </div>
                </header>
            @endauth

            @if (session('success'))
                <div class="mb-5 rounded-md border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-5 rounded-md border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-md border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        lucide.createIcons();
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebarToggle');
        if (toggle && sidebar) {
            toggle.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
        }
    </script>
</body>
</html>
