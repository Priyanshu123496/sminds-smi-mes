<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
class AdminAnalystMiddleware {


    public function handle($request, Closure $next) {
  
     if(Auth::user()->type == 'admin' || Auth::user()->type == 'Admin' || Auth::user()->type == 'Analyst' || Auth::user()->type =='MES' ) 
      {
        return $next($request); 
      }
     else
      {
        return redirect("/");
      } 
    
      
    }
}
