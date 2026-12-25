<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectWrongPanelUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $panelId = Filament::getCurrentPanel()?->getId();

        if ($panelId === 'portal' && ! auth('web')->check() && auth('school')->check()) {
            return redirect('/school');
        }

        if ($panelId === 'school' && ! auth('school')->check() && auth('web')->check()) {
            $webUser = auth('web')->user();

            if ($webUser instanceof User && $webUser->hasAnyRole(['super_admin', 'admin', 'security'])) {
                return redirect('/portal');
            }
        }

        return $next($request);
    }
}
