<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckBacSiMiddle
{
    
    public function handle(Request $request, Closure $next): Response
    {
       $user = Auth::guard('sanctum')->user();
        if($user && $user instanceof \App\Models\BacSi && $user->tinh_trang ==1) {
            return $next($request);
        }else{
            return response()->json(['message'=>'Unauthorized'],401);
        }
    }
}
