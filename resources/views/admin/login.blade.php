@extends('layouts.app')

@section('title', 'Admin Sign In — ADMERAH®')

@section('content')
    <section class="min-h-[75vh] flex items-center justify-center py-20 px-4 bg-obsidian-950 admerah-wave-bg">
        <div class="w-full max-w-md p-8 sm:p-10 rounded-xl bg-obsidian-900 border border-gold-400/30 shadow-2xl space-y-6">
            <div class="text-center space-y-2">
                <p class="text-[11px] tracking-[0.3em] uppercase text-gold-400">House of ADMERAH®</p>
                <h1 class="font-serif text-3xl sm:text-4xl text-ivory-100">Admin Portal</h1>
                <p class="text-xs text-ivory-400">Sign in to manage orders, customer inquiries, and catalog.</p>
            </div>

            @if ($errors->any())
                <div class="p-3.5 rounded-lg bg-amber-950/60 border border-amber-500/40 text-xs text-amber-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">Admin Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admerahcare@gmail.com"
                        class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded"
                    >
                </div>

                <div>
                    <label class="block text-[11px] tracking-[0.2em] uppercase text-gold-300 mb-2">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full bg-obsidian-950 border border-gold-400/25 focus:border-gold-400 focus:outline-none px-4 py-3 text-sm text-ivory-100 rounded"
                    >
                </div>

                <label class="flex items-center gap-2.5 text-xs text-ivory-300 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="accent-gold-400">
                    <span>Keep me signed in on this device</span>
                </label>

                <button type="submit" class="w-full bg-gold-gradient text-obsidian-950 font-semibold text-xs tracking-[0.24em] uppercase py-3.5 rounded shadow-xl cursor-pointer">
                    Sign In to Dashboard
                </button>
            </form>
        </div>
    </section>
@endsection
