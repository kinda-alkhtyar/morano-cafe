<?php

namespace App\Http\Controllers;

use App\Http\Middleware\DemoProtection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class DemoController
{
    public function show()
    {
        return config('demo.enabled') ? response()->view('pages.demo') : redirect('/');
    }

    public function unlock(Request $request)
    {
        if (! config('demo.enabled')) {
            return redirect('/');
        }

        $key = 'demo-login:'.hash('sha256', (string) $request->ip());
        $fa = app()->getLocale() === 'fa';
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->view('pages.demo', ['error' => $fa ? 'تلاش‌های زیادی انجام شده است. لطفاً یک دقیقه صبر کنید.' : 'Zu viele Versuche. Bitte warten Sie eine Minute.'], 429)
                ->header('Retry-After', (string) RateLimiter::availableIn($key));
        }
        RateLimiter::hit($key, 60);

        $password = $request->input('password');
        if (! is_string($password) || strlen($password) > 1024 || blank(config('demo.password'))
            || ! hash_equals(hash('sha256', (string) config('demo.password')), hash('sha256', $password))) {
            return response()->view('pages.demo', ['error' => $fa ? 'رمز عبور نادرست است.' : 'Das Passwort ist nicht korrekt.'], 422);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $request->session()->put('demo_authenticated', DemoProtection::fingerprint());
        $intended = $request->session()->pull('demo_intended', '/');
        if (! is_string($intended) || ! str_starts_with($intended, '/') || str_starts_with($intended, '//') || str_contains($intended, '\\')) {
            $intended = '/';
        }

        return redirect($intended);
    }
}
