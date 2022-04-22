<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
class ShopFloorMiddleware {

    
    public function handle($request, Closure $next) {
     if(Auth::user()->type == 'ShopFloor') 
      {
        return redirect("/Dashboard");
      }
      else
      {
        return $next($request);
      }
     
      
    }
}
