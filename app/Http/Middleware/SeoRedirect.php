<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Redirect;

class SeoRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = '/'.ltrim($request->path(), '/');
        $redirect = Redirect::where('old_url', $path)->where('is_active', 1)->first();
        if ($redirect) {
            return redirect($redirect->new_url, $redirect->status_code);
        }
        return $next($request);
    }
}
