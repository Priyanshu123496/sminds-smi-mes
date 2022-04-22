<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
class AnalystMiddleware {

      public function handle($request, Closure $next) {
     if(Auth::user()->type != 'Analyst') 
      {
        return redirect("/");
      }
      return $next($request);
      
    }
}
