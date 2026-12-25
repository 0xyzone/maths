@php
    $accent = $isProd ? '#84cc16' : '#64748b';
    $accentSoft = $isProd ? 'rgba(132, 204, 22, 0.14)' : 'rgba(100, 116, 139, 0.16)';
    $buttonText = $isProd ? '#0f172a' : '#ffffff';
@endphp

<x-filament-panels::page>
    <div style="display: grid; gap: 2rem;">

        {{-- Minimalist Editorial Hero Header with Gigantic Ultra-Thin Typography --}}
        <section style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.5rem; padding: 0.5rem 0 0.75rem;">
            <div style="display: flex; align-items: center; gap: 1.35rem; min-width: 0;">
                @if ($school->logo)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($school->logo) }}"
                        alt="{{ $school->name }} logo"
                        style="width: clamp(6rem, 9vw, 8rem); height: clamp(6rem, 9vw, 8rem); object-fit: contain; background: transparent; border: none; box-shadow: none; flex-shrink: 0;"
                    >
                @endif

                <div style="min-width: 0;">
                    <div style="display: inline-flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; opacity: 0.75; margin-bottom: 0.45rem;">
                        <span style="width: 0.4rem; height: 0.4rem; border-radius: 9999px; background: {{ $accent }};"></span>
                        <span>School Workspace &middot; {{ $school->registration_locked ? 'Locked' : 'Open' }}</span>
                        @if ($school->pending_logo)
                            <span style="padding: 0.12rem 0.55rem; border-radius: 9999px; background: rgba(245, 158, 11, 0.16); border: 1px solid rgba(245, 158, 11, 0.38); color: #fcd34d; letter-spacing: 0.04em;">
                                New Logo Pending Approval
                            </span>
                        @endif
                    </div>
                    <h1 class="maths-thin-display" style="margin: 0;">
                        {{ $school->name }}
                    </h1>
                </div>
            </div>

            @if ($canCreateParticipant)
                <a
                    href="{{ $createParticipantUrl }}"
                    style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.35rem; border-radius: 9999px; background: {{ $accent }}; color: {{ $buttonText }}; text-decoration: none; font-size: 0.875rem; font-weight: 600; box-shadow: 0 12px 24px -8px {{ $accentSoft }}; transition: transform 150ms ease;"
                    onmouseover="this.style.transform='translateY(-1px)'"
                    onmouseout="this.style.transform='translateY(0)'"
                >
                    <span>+ Add Student</span>
                </a>
            @endif
        </section>

        {{-- Minimal Frosted Glass Metric Strip --}}
        <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr)); gap: 1.15rem;">
            <div class="maths-glass-panel" style="padding: 1.5rem 1.65rem;">
                <div style="font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.55; margin-bottom: 0.75rem;">
                    Students
                </div>
                <div style="display: flex; align-items: baseline; gap: 0.45rem;">
                    <span class="maths-thin-metric">{{ $participantsCount }}</span>
                    <span style="font-size: 0.9rem; opacity: 0.5;">/ {{ $maxParticipants }}</span>
                </div>
                <div style="margin-top: 0.9rem; height: 0.25rem; border-radius: 9999px; background: rgba(148, 163, 184, 0.2); overflow: hidden;">
                    <div style="height: 100%; width: {{ $usagePercent }}%; background: {{ $accent }}; border-radius: 9999px;"></div>
                </div>
            </div>

            <div class="maths-glass-panel" style="padding: 1.5rem 1.65rem;">
                <div style="font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.55; margin-bottom: 0.75rem;">
                    Contacts
                </div>
                <div class="maths-thin-metric">{{ $contacts->count() }}</div>
                <div style="margin-top: 0.65rem; font-size: 0.8rem; opacity: 0.6;">
                    {{ $contacts->where('is_primary', true)->count() }} primary representative(s)
                </div>
            </div>

            <div class="maths-glass-panel" style="padding: 1.5rem 1.65rem;">
                <div style="font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.55; margin-bottom: 0.75rem;">
                    Portal Access
                </div>
                <div class="maths-thin-metric" style="font-size: clamp(1.5rem, 2.5vw, 2rem); font-weight: 300;">
                    {{ $school->registration_locked ? 'Locked' : 'Active' }}
                </div>
                <div style="margin-top: 0.75rem; font-size: 0.8rem; opacity: 0.6;">
                    {{ $school->registration_locked ? 'Edits frozen by admin' : 'Student edits enabled' }}
                </div>
            </div>

            <div class="maths-glass-panel" style="padding: 1.5rem 1.65rem;">
                <div style="font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.55; margin-bottom: 0.75rem;">
                    Exhibitions
                </div>
                <div class="maths-thin-metric">{{ $school->eventExhibitors()->count() }}</div>
                <div style="margin-top: 0.65rem; font-size: 0.8rem; opacity: 0.6;">
                    Confirmed exhibitor booths
                </div>
            </div>
        </section>

        {{-- Asymmetric 2/3 + 1/3 Frosted Glass Bento --}}
        <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(19rem, 1fr)); gap: 1.25rem; align-items: start;">
            {{-- School Profile --}}
            <div class="maths-glass-panel" style="padding: 1.85rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                    <h2 style="margin: 0; font-size: 1.35rem; font-weight: 300; letter-spacing: -0.02em;">
                        Registration Profile
                    </h2>
                    <span style="padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.72rem; font-weight: 600; background: {{ $accentSoft }}; color: {{ $accent }};">
                        Verified
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(12rem, 1fr)); gap: 1.35rem;">
                    <div>
                        <div style="font-size: 0.7rem; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.5; margin-bottom: 0.3rem;">Official Email</div>
                        <div style="font-size: 0.95rem; font-weight: 500;">{{ $school->email ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.7rem; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.5; margin-bottom: 0.3rem;">Website</div>
                        <div style="font-size: 0.95rem; font-weight: 500;">
                            @if ($school->website)
                                <a href="{{ $school->website }}" target="_blank" rel="noopener" style="color: {{ $accent }}; text-decoration: none;">{{ $school->website }}</a>
                            @else
                                —
                            @endif
                        </div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div style="font-size: 0.7rem; letter-spacing: 0.08em; text-transform: uppercase; opacity: 0.5; margin-bottom: 0.3rem;">Address</div>
                        <div style="font-size: 0.95rem; font-weight: 500;">{{ $school->address ?? '—' }}</div>
                    </div>
                </div>
            </div>

            {{-- School Contacts --}}
            <div class="maths-glass-panel" style="padding: 1.85rem;">
                <h2 style="margin: 0 0 1.25rem; font-size: 1.35rem; font-weight: 300; letter-spacing: -0.02em;">
                    School Contacts
                </h2>

                @if ($contacts->isEmpty())
                    <p style="margin: 0; opacity: 0.6; font-size: 0.9rem;">No contacts linked yet.</p>
                @else
                    <div style="display: grid; gap: 0.85rem;">
                        @foreach ($contacts as $contact)
                            <div style="padding: 0.95rem 1.1rem; border-radius: 1rem; border: 1px solid rgba(148, 163, 184, 0.16); background: rgba(148, 163, 184, 0.05);">
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.2rem;">
                                    <span style="font-weight: 600; font-size: 0.95rem;">{{ $contact->name }}</span>
                                    @if ($contact->is_primary)
                                        <span style="padding: 0.12rem 0.5rem; border-radius: 9999px; font-size: 0.68rem; font-weight: 600; background: {{ $accentSoft }}; color: {{ $accent }};">Primary</span>
                                    @endif
                                </div>
                                <div style="font-size: 0.78rem; opacity: 0.6; margin-bottom: 0.45rem;">
                                    {{ ucfirst($contact->relation ?? 'Contact') }}
                                </div>
                                <div style="font-size: 0.82rem; opacity: 0.85; line-height: 1.55;">
                                    @if ($contact->phone)
                                        <div>{{ $contact->phone }}</div>
                                    @endif
                                    @if ($contact->alt_phone)
                                        <div>Alt: {{ $contact->alt_phone }}</div>
                                    @endif
                                    @if ($contact->email)
                                        <div>{{ $contact->email }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

    </div>
</x-filament-panels::page>
