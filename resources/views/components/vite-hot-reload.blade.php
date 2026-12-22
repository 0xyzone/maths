@if (app()->isLocal() && file_exists(public_path('hot')))
    @vite(['resources/js/app.js'])
@endif
