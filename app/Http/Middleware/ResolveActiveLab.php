<?php

namespace App\Http\Middleware;

use App\Support\LabContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ResolveActiveLab
{
    public function handle(Request $request, Closure $next): Response
    {
        $activeLabs = LabContext::activeLabs();
        $activeLab  = LabContext::resolve($request);

        $request->attributes->set('activeLab', $activeLab);
        View::share('activeLabs', $activeLabs);
        View::share('activeLab', $activeLab);

        return $next($request);
    }
}
