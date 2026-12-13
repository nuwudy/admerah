@extends('layouts.admin')

@section('title', 'Inquiries — ADMERAH® Commerce Studio')
@section('page_title', 'Concierge Inquiries')

@section('content')
    <div class="rounded-xl bg-obsidian-900 border border-gold-400/20 overflow-hidden">
        @if ($inquiries->isEmpty())
            <div class="p-14 text-center space-y-3">
                <p class="font-serif text-2xl text-ivory-200">No concierge inquiries yet</p>
                <p class="text-sm text-ivory-400">Messages sent via <a href="{{ route('contact') }}" class="text-gold-300 underline">/contact</a> will appear here.</p>
            </div>
        @else
            <div class="divide-y divide-gold-400/10">
                @foreach ($inquiries as $inq)
                    <div class="p-6 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="font-serif text-xl text-ivory-100">{{ $inq->subject }}</h3>
                            <span class="text-xs text-ivory-400">{{ $inq->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <p class="text-xs text-gold-300">
                            {{ $inq->name }} · <a href="mailto:{{ $inq->email }}" class="underline">{{ $inq->email }}</a>
                            @if ($inq->phone)
                                · {{ $inq->phone }}
                            @endif
                        </p>
                        <p class="text-sm text-ivory-300 leading-relaxed pt-1">{{ $inq->message }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
