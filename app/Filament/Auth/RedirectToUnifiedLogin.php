<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login;

class RedirectToUnifiedLogin extends Login
{
    public function mount(): void
    {
        $this->redirect(route('login'));
    }
}
