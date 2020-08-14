<?php

namespace App\Http\Middleware;

use Closure;

class DispatchMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
      if ($request->user() && $request->user()->type != 'dispatch')
      {
      return new Response(view('unauthorized')->with('role', 'DISPATCH'));
      }
      return $next($request);
   }
}
