<x-filament-panels::page>
    <div style="display: grid; gap: 1.5rem;">
        {{-- School Registration Card --}}
        <x-filament::section>
            <x-slot name="heading">
                School Registration Details
            </x-slot>
            <x-slot name="description">
                Verified registration profile managed by the maths administration team.
            </x-slot>

            <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-start;">
                @if ($school->logo)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($school->logo) }}"
                        alt="{{ $school->name }} logo"
                        style="width: 5rem; height: 5rem; border-radius: 0.75rem; object-fit: cover; border: 1px solid rgba(148, 163, 184, 0.25);"
                    >
                @endif

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(14rem, 1fr)); gap: 1rem; flex: 1;">
                    <div>
                        <div style="font-size: 0.75rem; opacity: 0.65; text-transform: uppercase; letter-spacing: 0.05em;">School Name</div>
                        <div style="font-weight: 600; font-size: 1rem;">{{ $school->name }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; opacity: 0.65; text-transform: uppercase; letter-spacing: 0.05em;">Email</div>
                        <div style="font-weight: 500;">{{ $school->email ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; opacity: 0.65; text-transform: uppercase; letter-spacing: 0.05em;">Website</div>
                        <div style="font-weight: 500;">
                            @if ($school->website)
                                <a href="{{ $school->website }}" target="_blank" rel="noopener" style="text-decoration: underline;">{{ $school->website }}</a>
                            @else
                                —
                            @endif
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; opacity: 0.65; text-transform: uppercase; letter-spacing: 0.05em;">Address</div>
                        <div style="font-weight: 500;">{{ $school->address ?? '—' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; opacity: 0.65; text-transform: uppercase; letter-spacing: 0.05em;">Registered Participants</div>
                        <div style="font-weight: 700; font-size: 1.15rem;">{{ $participantsCount }}</div>
                    </div>
                </div>
            </div>
        </x-filament::section>

        {{-- School Contacts --}}
        <x-filament::section>
            <x-slot name="heading">
                School Contacts
            </x-slot>

            @if ($contacts->isEmpty())
                <p style="margin: 0; opacity: 0.7; font-size: 0.9rem;">No contacts linked yet.</p>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr)); gap: 1rem;">
                    @foreach ($contacts as $contact)
                        <div style="border: 1px solid rgba(148, 163, 184, 0.22); border-radius: 0.75rem; padding: 1rem;">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.35rem;">
                                <span style="font-weight: 600;">{{ $contact->name }}</span>
                                @if ($contact->is_primary)
                                    <x-filament::badge color="success">Primary</x-filament::badge>
                                @endif
                            </div>
                            <div style="font-size: 0.8rem; opacity: 0.7; margin-bottom: 0.5rem;">
                                {{ ucfirst($contact->relation ?? 'Contact') }}
                            </div>
                            <div style="font-size: 0.85rem; line-height: 1.55;">
                                @if ($contact->phone)
                                    <div>Phone: {{ $contact->phone }}</div>
                                @endif
                                @if ($contact->alt_phone)
                                    <div>Alt: {{ $contact->alt_phone }}</div>
                                @endif
                                @if ($contact->email)
                                    <div>Email: {{ $contact->email }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-filament::section>

        {{-- Event Updates & Scores (Ready for future updates) --}}
        <x-filament::section>
            <x-slot name="heading">
                Event Updates &amp; Scores
            </x-slot>
            <x-slot name="description">
                Live announcements, schedules, and participant scores will appear here as events progress.
            </x-slot>
            <p style="margin: 0; opacity: 0.75; font-size: 0.9rem;">
                No event scores or announcements published yet.
            </p>
        </x-filament::section>
    </div>
</x-filament-panels::page>
