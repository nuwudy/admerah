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
<body class="bg-obsidian-950 text-ivory-100 antialiased min-h-screen flex">

    {{-- Desktop Left Sidebar --}}
    <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-obsidian-900 border-r border-gold-400/20 min-h-screen sticky top-0 h-screen">
        <div class="px-6 py-6 border-b border-gold-400/15">
            <a href="{{ route('admin.dashboard') }}" class="block">
                <span class="font-display text-xl tracking-[0.28em] text-gold-gradient font-semibold">ADMERAH®</span>
                <p class="text-[10px] tracking-[0.28em] uppercase text-ivory-400 mt-1">Commerce Studio</p>
            </a>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1.5 text-xs tracking-[0.14em] uppercase">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-gold-400/15 text-gold-200 border border-gold-400/35' : 'text-ivory-300 hover:bg-obsidian-950 hover:text-gold-200' }}">
                <span>◈</span>
                <span>Overview</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.products.index') || request()->routeIs('admin.products.edit') ? 'bg-gold-400/15 text-gold-200 border border-gold-400/35' : 'text-ivory-300 hover:bg-obsidian-950 hover:text-gold-200' }}">
                <span>❖</span>
                <span>Products</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.products.create') ? 'bg-gold-gradient text-obsidian-950 font-semibold' : 'text-gold-300 hover:bg-gold-400/10 border border-gold-400/25' }}">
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

        <div class="p-4 border-t border-gold-400/15 space-y-2.5">
            <div class="px-3 py-2 rounded bg-obsidian-950/70 border border-gold-400/15">
                <p class="text-[10px] tracking-[0.2em] uppercase text-ivory-400">Signed in as</p>
                <p class="text-xs text-gold-300 truncate mt-0.5">{{ auth()->user()->email }}</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="block text-center w-full border border-gold-400/30 hover:border-gold-300 text-ivory-200 hover:text-gold-200 text-[11px] tracking-[0.18em] uppercase py-2.5 rounded transition">
                View Storefront ↗
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-obsidian-950 hover:bg-obsidian-800 border border-white/10 text-ivory-300 hover:text-ivory-100 text-[11px] tracking-[0.18em] uppercase py-2.5 rounded transition cursor-pointer">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Column --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Mobile / Top Header --}}
        <header class="bg-obsidian-900/90 backdrop-blur-md border-b border-gold-400/20 px-4 sm:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="lg:hidden font-display text-lg tracking-[0.24em] text-gold-gradient font-semibold">ADMERAH®</a>
                <h1 class="hidden lg:block font-serif text-2xl text-ivory-100">@yield('page_title', 'Overview')</h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.create') }}" class="bg-gold-gradient text-obsidian-950 font-semibold text-[11px] tracking-[0.18em] uppercase px-4 py-2 rounded shadow">
                    + Upload Product
                </a>
                <a href="{{ route('home') }}" target="_blank" class="lg:hidden border border-gold-400/35 text-gold-200 text-[11px] uppercase px-3 py-2 rounded">Store ↗</a>
            </div>
        </header>

        {{-- Mobile Quick Nav --}}
        <nav class="lg:hidden bg-obsidian-900 border-b border-gold-400/15 px-4 py-2.5 flex items-center gap-2 overflow-x-auto text-[11px] tracking-[0.14em] uppercase">
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Overview</a>
            <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.products.*') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Products</a>
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.orders.*') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Orders</a>
            <a href="{{ route('admin.inquiries.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('admin.inquiries.*') ? 'bg-gold-400/20 text-gold-200' : 'text-ivory-300' }}">Inquiries</a>
        </nav>

        {{-- Content Area --}}
        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto space-y-6">
            @if (session('admin_status'))
                <div class="p-4 rounded-lg bg-gold-400/15 border border-gold-400/45 text-sm text-gold-200 flex items-center justify-between">
                    <span>✦ {{ session('admin_status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-amber-950/60 border border-amber-500/40 text-xs text-amber-200 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
