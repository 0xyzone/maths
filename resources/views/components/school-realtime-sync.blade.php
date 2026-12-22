@if (auth('school')->check())
    @php
        $schoolId = (int) auth('school')->id();
    @endphp
    <script>
        (function () {
            if (window.__mathsSchoolSyncBound) return;
            window.__mathsSchoolSyncBound = true;

            const schoolId = @json($schoolId);

            function bindSchoolChannel() {
                if (!window.Echo) return false;

                window.Echo.private(`school.${schoolId}`)
                    .listen('.SchoolDataUpdated', () => {
                        if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
                            window.Livewire.dispatch('school-data-updated');
                        }
                    });

                return true;
            }

            if (!bindSchoolChannel()) {
                let attempts = 0;
                const timer = setInterval(() => {
                    attempts++;
                    if (bindSchoolChannel() || attempts > 30) {
                        clearInterval(timer);
                    }
                }, 400);
            }
        })();
    </script>
@endif
