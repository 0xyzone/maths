@php
    $isProd = app()->environment('production');
    $accent = $isProd ? '#06b6d4' : '#64748b';
    $accentSoft = $isProd ? 'rgba(6, 182, 212, 0.14)' : 'rgba(100, 116, 139, 0.16)';
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} — {{ config('app.name', 'maths') }}</title>
    <link rel="icon" href="{{ asset($isProd ? 'favicon-prod.svg' : 'favicon-local.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-vite-hot-reload />
</head>
<body class="min-h-screen bg-[#03060d] text-slate-100 antialiased"
      style="background-image: radial-gradient(ellipse 75% 45% at 80% 0%, {{ $accentSoft }}, transparent 60%);">

    <header class="border-b border-white/10 bg-[#070b16]/75 backdrop-blur-xl">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/events') }}"><x-brand-logo /></a>
            <div class="flex items-center gap-3 text-xs font-semibold">
                <a href="{{ route('events.index') }}" class="text-slate-300 hover:text-white">&larr; All Events</a>
                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <a href="{{ route('events.checkout', $event) }}" class="px-4 py-2 rounded-full text-white" style="background: {{ $accent }};">
                        Get Tickets
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-12 space-y-10">
        <section class="rounded-3xl border border-white/10 bg-[#090e1c]/80 backdrop-blur-2xl p-8">
            <div class="flex flex-wrap items-start justify-between gap-6">
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-widest mb-3"
                          style="background: {{ $accentSoft }}; color: {{ $isProd ? '#67e8f9' : '#cbd5e1' }};">
                        {{ ucfirst($event->status) }} Exhibition
                    </span>
                    <h1 class="text-4xl sm:text-5xl font-extralight tracking-tight text-white">{{ $event->title }}</h1>
                    @if ($event->theme)
                        <p class="mt-2 text-base text-slate-300">{{ $event->theme }}</p>
                    @endif
                    @if ($event->description)
                        <p class="mt-3 text-sm text-slate-400 leading-relaxed">{{ $event->description }}</p>
                    @endif
                    <div class="mt-5 flex flex-wrap gap-5 text-xs text-slate-300">
                        <span>Venue: <strong>{{ $event->venue ?? 'TBA' }}</strong></span>
                        <span>Starts: <strong>{{ $event->starts_at?->format('M j, Y g:i A') ?? 'TBA' }}</strong></span>
                        @if ($event->ends_at)
                            <span>Ends: <strong>{{ $event->ends_at->format('M j, Y g:i A') }}</strong></span>
                        @endif
                    </div>
                </div>

                @if ($event->ticketTypes->isNotEmpty() && in_array($event->status, [\App\Models\Event::STATUS_OPEN, \App\Models\Event::STATUS_ONGOING], true))
                    <a href="{{ route('events.checkout', $event) }}"
                       class="px-6 py-3 rounded-full text-sm font-semibold text-white transition hover:brightness-110"
                       style="background: {{ $accent }};">
                        Book Entry Tickets &rarr;
                    </a>
                @endif
            </div>
        </section>

        @if ($event->ticketTypes->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-2xl font-light text-white">Ticket Passes</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->ticketTypes as $tier)
                        <div class="rounded-2xl border border-white/10 bg-[#090e1c]/75 p-5 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-lg font-medium text-white">{{ $tier->name }}</h3>
                                    <span class="text-sm font-semibold" style="color: {{ $accent }};">{{ $tier->formattedPrice($event) }}</span>
                                </div>
                                @if ($tier->description)
                                    <p class="text-xs text-slate-400 mt-1.5">{{ $tier->description }}</p>
                                @endif
                            </div>
                            <div class="text-xs text-slate-400">
                                @if ($tier->availableQuantity($event->getKey()) !== null)
                                    {{ $tier->availableQuantity($event->getKey()) }} pass(es) remaining
                                @else
                                    Open availability
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->sessions->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-2xl font-light text-white">Schedule &amp; Demonstrations</h2>
                <div class="grid gap-3">
                    @foreach ($event->sessions as $session)
                        <div class="rounded-2xl border border-white/10 bg-[#090e1c]/75 p-5 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $session->title }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    {{ ucwords(str_replace('_', ' ', $session->session_type)) }}
                                    @if ($session->speaker_name) &middot; {{ $session->speaker_name }} @endif
                                </div>
                            </div>
                            <div class="text-xs text-slate-300 text-right">
                                <div>{{ $session->zone_or_hall ?? 'Main Hall' }}</div>
                                <div class="text-slate-400">{{ $session->starts_at?->format('M j, g:i A') ?? 'TBA' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($event->exhibitors->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-2xl font-light text-white">Confirmed Exhibitor Schools</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($event->exhibitors as $exhibitor)
                        <div class="rounded-2xl border border-white/10 bg-[#090e1c]/75 p-5 flex items-start gap-4">
                            @if ($exhibitor->school?->logo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($exhibitor->school->logo) }}"
                                     alt="{{ $exhibitor->school->name }}"
                                     class="w-12 h-12 object-contain shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-white truncate">{{ $exhibitor->school?->name }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $exhibitor->exhibit_title ?? 'Maths Exhibition Booth' }}</div>
                                <div class="text-[11px] text-slate-400 mt-1.5">
                                    Booth: <strong class="text-slate-200">{{ $exhibitor->booth_number ?? 'TBA' }}</strong>
                                    &middot; {{ $exhibitor->students->count() }} student(s)
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <x-version-timeline-modal />
    <x-deploy-maintenance-wall />
</body>
</html>
