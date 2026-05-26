<?php
namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        // Kalau request API, jangan redirect — kembalikan null
        if ($request->expectsJson()) {
            return null;
        }

        return null; // ← ubah ini, jangan return route('login')
    }
}