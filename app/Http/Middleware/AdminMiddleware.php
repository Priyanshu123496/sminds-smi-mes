<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\User;
use Illuminate\Http\Response;
class AdminMiddleware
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
       if ($request->user() && ($request->user()->type != 'admin' ||  $request->user()->type != 'Admin' ))
       {
       return new Response(view('unauthorized')->with('role', 'ADMIN'));
       }
       return $next($request);
       }
}
