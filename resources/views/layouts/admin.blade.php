<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ADMERAH® Commerce Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-obsidian-950 text-ivory-100 antialiased min-h-screen">

    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Desktop Left Sidebar --}}
        <aside class="hidden lg:flex flex-col justify-between w-64 shrink-0 bg-obsidian-900 border-r border-gold-400/20 lg:sticky lg:top-0 lg:h-screen">
            <div class="flex flex-col flex-1 overflow-y-auto">
                <div class="px-6 py-6 border-b border-gold-400/15">
                    <a href="{{ route('admin.dashboard') }}" class="block">
                        <span class="font-display text-xl tracking-[0.26em] text-gold-gradient font-semibold">ADMERAH®</span>
                        <p class="text-[10px] tracking-[0.26em] uppercase text-ivory-400 mt-1">Commerce Studio</p>
                    </a>
                </div>

                <nav class="px-4 py-6 space-y-1.5 text-xs tracking-[0.14em] uppercase">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-gold-400/15 text-gold-200 border border-gold-400/35' : 'text-ivory-300 hover:bg-obsidian-950 hover:text-gold-200' }}">
                        <span>◈</span>
                        <span>Overview</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.edit') ? 'bg-gold-400/15 text-gold-200 border border-gold-400/35' : 'text-ivory-300 hover:bg-obsidian-950 hover:text-gold-200' }}">
                        <span>❖</span>
                        <span>Products</span>
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.products.create') ? 'bg-gold-gradient text-obsidian-950 font-semibold shadow-lg' : 'text-gold-300 hover:bg-gold-400/10 border border-gold-400/25' }}">
                        <span>＋</span>
                        <span>Upload Product</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.orders.*') ? 'bg-gold-400/15 text-gold-200 border border-gold-400/35' : 'text-ivory-300 hover:bg-obsidian-950 hover:text-gold-200' }}">
                        <span>▣</span>
                        <span>Orders</span>
                    </a>
                    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.inquiries.*') ? 'bg-gold-400/15 text-gold-200 border border-gold-400/35' : 'text-ivory-300 hover:bg-obsidian-950 hover:text-gold-200' }}">
                        <span>✉</span>
                        <span>Inquiries</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gold-400/15 space-y-2.5">
                <div class="px-3 py-2 rounded-lg bg-obsidian-950/70 border border-gold-400/15">
                    <p class="text-[10px] tracking-[0.18em] uppercase text-ivory-400">Signed in as</p>
                    <p class="text-xs text-gold-300 truncate mt-0.5">{{ auth()->user()->email }}</p>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="block text-center w-full border border-gold-400/30 hover:border-gold-300 text-ivory-200 hover:text-gold-200 text-[11px] tracking-[0.18em] uppercase py-2.5 rounded-lg transition">
                    View Storefront ↗
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-obsidian-950 hover:bg-obsidian-800 border border-white/10 text-ivory-300 hover:text-ivory-100 text-[11px] tracking-[0.18em] uppercase py-2.5 rounded-lg transition cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Top Bar --}}
            <header class="bg-obsidian-900/95 backdrop-blur-md border-b border-gold-400/20 px-5 sm:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <a href="{{ route('admin.dashboard') }}" class="lg:hidden font-display text-lg tracking-[0.22em] text-gold-gradient font-semibold shrink-0">ADMERAH®</a>
                    <h1 class="hidden lg:block font-serif text-2xl sm:text-3xl text-ivory-100 truncate">@yield('page_title', 'Overview')</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    @if (!request()->routeIs('admin.products.create'))
                        <a href="{{ route('admin.products.create') }}" class="bg-gold-gradient text-obsidian-950 font-semibold text-[11px] tracking-[0.18em] uppercase px-4 py-2.5 rounded-lg shadow">
                            + Upload Product
                        </a>
                    @endif
                    <a href="{{ route('home') }}" target="_blank" class="lg:hidden border border-gold-400/35 text-gold-200 text-[11px] uppercase px-3 py-2 rounded-lg">Store ↗</a>
                </div>
            </header>

            {{-- Mobile Nav Strip --}}
            <nav class="lg:hidden bg-obsidian-900 border-b border-gold-400/15 px-4 py-2.5 flex items-center gap-2 overflow-x-auto text-[11px] tracking-[0.14em] uppercase">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('admin.dashboard') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Overview</a>
                <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.edit') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Products</a>
                <a href="{{ route('admin.products.create') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('admin.products.create') ? 'bg-gold-gradient text-obsidian-950 font-semibold' : 'text-gold-300' }}">+ Upload</a>
                <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('admin.orders.*') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Orders</a>
                <a href="{{ route('admin.inquiries.index') }}" class="px-3 py-1.5 rounded-lg shrink-0 {{ request()->routeIs('admin.inquiries.*') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Inquiries</a>
            </nav>

            {{-- Page Body --}}
            <main class="flex-1 p-5 sm:p-8 max-w-6xl w-full mx-auto space-y-6">
                @if (session('admin_status'))
                    <div class="p-4 rounded-xl bg-gold-400/15 border border-gold-400/45 text-sm text-gold-200">
                        ✦ {{ session('admin_status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-amber-950/60 border border-amber-500/40 text-xs text-amber-200 space-y-1">
                        <p class="font-semibold uppercase tracking-wider text-amber-300 mb-1">Please fix the following:</p>
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
