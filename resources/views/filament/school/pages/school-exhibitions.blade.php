@php
    $accent = $isProd ? '#84cc16' : '#64748b';
    $accentSoft = $isProd ? 'rgba(132, 204, 22, 0.14)' : 'rgba(100, 116, 139, 0.16)';
    $buttonText = $isProd ? '#0f172a' : '#ffffff';
@endphp

<x-filament-panels::page>
    <div style="display: grid; gap: 2rem;">
        <section style="padding: 0.5rem 0 0.25rem;">
            <div style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; opacity: 0.65; margin-bottom: 0.45rem;">
                <span style="width: 0.4rem; height: 0.4rem; border-radius: 9999px; background: {{ $accent }};"></span>
                <span>Maths Exhibitions</span>
            </div>
            <h1 class="maths-thin-display" style="margin: 0;">Exhibitions &amp; Booths</h1>
            <p style="margin: 0.5rem 0 0; font-size: 0.9rem; opacity: 0.7;">
                Submit payment proof for open exhibitions. Once an administrator verifies your payment and attaches your school, your booth and student roster will appear here.
            </p>
        </section>

        @if ($events->isEmpty())
            <div class="maths-glass-panel" style="padding: 2rem; text-align: center;">
                <div style="font-size: 1.1rem; font-weight: 400; margin-bottom: 0.35rem;">No active exhibitions yet</div>
                <div style="font-size: 0.85rem; opacity: 0.65;">Upcoming Maths Exhibition events will appear here once published by administrators.</div>
            </div>
        @else
            <div style="display: grid; gap: 1.5rem;">
                @foreach ($events as $event)
                    @php
                        $exhibitor = $event->exhibitors->first();
                        $latestPayment = $event->payments->first();
                    @endphp

                    <div class="maths-glass-panel" style="padding: 1.75rem;">
                        <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;">
                            <div>
                                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.55rem; margin-bottom: 0.4rem;">
                                    <h2 style="margin: 0; font-size: 1.45rem; font-weight: 400; letter-spacing: -0.02em;">{{ $event->title }}</h2>
                                    <span style="padding: 0.16rem 0.6rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 600; background: {{ $accentSoft }}; color: {{ $accent }};">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </div>
                                @if ($event->theme)
                                    <div style="font-size: 0.85rem; opacity: 0.75; margin-bottom: 0.35rem;">Theme: {{ $event->theme }}</div>
                                @endif
                                <div style="display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.8rem; opacity: 0.65;">
                                    <span>Venue: {{ $event->venue ?? 'TBA' }}</span>
                                    <span>Starts: {{ $event->starts_at?->format('M j, Y g:i A') ?? 'TBA' }}</span>
                                    <span>Fee: {{ (float) $event->exhibitor_fee > 0 ? "{$event->currency} ".number_format((float) $event->exhibitor_fee, 0) : 'Free' }}</span>
                                </div>
                            </div>

                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem;">
                                @if ($exhibitor)
                                    <span style="padding: 0.3rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.35); color: #6ee7b7;">
                                        Confirmed Exhibitor @if($exhibitor->booth_number) &middot; Booth {{ $exhibitor->booth_number }} @endif
                                    </span>
                                    @if (! $school->registration_locked)
                                        <button
                                            type="button"
                                            wire:click="mountAction('manageExhibit', { eventId: {{ $event->getKey() }} })"
                                            style="padding: 0.55rem 1.05rem; border-radius: 9999px; background: {{ $accent }}; color: {{ $buttonText }}; border: none; font-size: 0.8rem; font-weight: 600; cursor: pointer;"
                                        >
                                            Manage Exhibit &amp; Students
                                        </button>
                                    @endif
                                @elseif ($latestPayment && $latestPayment->status === \App\Models\EventPayment::STATUS_VERIFIED)
                                    <span style="padding: 0.3rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: rgba(56, 189, 248, 0.14); border: 1px solid rgba(56, 189, 248, 0.32); color: #7dd3fc;">
                                        Payment Verified &middot; Awaiting Booth Assignment
                                    </span>
                                @elseif ($latestPayment && $latestPayment->status === \App\Models\EventPayment::STATUS_PENDING)
                                    <span style="padding: 0.3rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.35); color: #fcd34d;">
                                        Payment Pending Verification ({{ $latestPayment->reference_number }})
                                    </span>
                                @else
                                    @if ($latestPayment && $latestPayment->status === \App\Models\EventPayment::STATUS_REJECTED)
                                        <span style="padding: 0.3rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.32); color: #fca5a5;">
                                            Payment Rejected: {{ $latestPayment->rejection_reason }}
                                        </span>
                                    @endif
                                    @if ($event->status === \App\Models\Event::STATUS_OPEN)
                                        <button
                                            type="button"
                                            wire:click="mountAction('submitPayment', { eventId: {{ $event->getKey() }} })"
                                            style="padding: 0.55rem 1.05rem; border-radius: 9999px; background: {{ $accent }}; color: {{ $buttonText }}; border: none; font-size: 0.8rem; font-weight: 600; cursor: pointer;"
                                        >
                                            Submit Payment
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>

                        @if ($exhibitor)
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(12rem, 1fr)); gap: 1rem; padding: 1rem; border-radius: 0.9rem; background: rgba(148, 163, 184, 0.06); border: 1px solid rgba(148, 163, 184, 0.14); margin-bottom: 1rem;">
                                <div>
                                    <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; opacity: 0.55;">Booth / Zone</div>
                                    <div style="font-size: 0.9rem; margin-top: 0.2rem;">{{ $exhibitor->booth_number ?? 'TBA' }} {{ $exhibitor->zone ? "({$exhibitor->zone})" : '' }}</div>
                                </div>
                                <div>
                                    <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; opacity: 0.55;">Exhibit Title</div>
                                    <div style="font-size: 0.9rem; margin-top: 0.2rem;">{{ $exhibitor->exhibit_title ?? 'Not set yet' }}</div>
                                </div>
                                <div>
                                    <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; opacity: 0.55;">Assigned Students</div>
                                    <div style="font-size: 0.9rem; margin-top: 0.2rem;">
                                        {{ $exhibitor->students->isNotEmpty() ? $exhibitor->students->pluck('name')->join(', ') : 'None assigned yet' }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($event->sessions->isNotEmpty())
                            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; opacity: 0.55; margin-bottom: 0.5rem;">
                                Event Schedule
                            </div>
                            <div style="display: grid; gap: 0.45rem;">
                                @foreach ($event->sessions as $session)
                                    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 0.5rem; font-size: 0.82rem; padding: 0.55rem 0.8rem; border-radius: 0.7rem; background: rgba(148, 163, 184, 0.05);">
                                        <span><strong>{{ $session->title }}</strong> @if($session->speaker_name) &middot; {{ $session->speaker_name }} @endif</span>
                                        <span style="opacity: 0.65;">{{ $session->zone_or_hall ?? 'Main Hall' }} &middot; {{ $session->starts_at?->format('M j, g:i A') ?? 'TBA' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-panels::page>
