<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DemoProtection
{
    public static function fingerprint(): string
    {
        return hash_hmac('sha256', (string) config('demo.password'), (string) config('app.key'));
    }

    public function handle(Request $request, Closure $next)
    {
        if (! config('demo.enabled')) {
            return $next($request);
        }

        $authenticated = filled(config('demo.password'))
            && hash_equals(self::fingerprint(), (string) $request->session()->get('demo_authenticated', ''));

        if (! $request->routeIs('demo.*') && ! $authenticated) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Demo authentication required.'], 401)->header('Cache-Control', 'no-store, private');
            }
            if ($request->isMethod('GET')) {
                $request->session()->put('demo_intended', $request->getRequestUri());
            }
            $response = redirect()->route('demo.login', array_filter(['lang' => in_array($request->query('lang'), ['de', 'fa'], true) ? $request->query('lang') : null]));
        } else {
            $response = $next($request);
        }

        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
