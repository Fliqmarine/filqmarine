<?php

namespace App\Http\Middleware;

use App\Services\ResponseUtil;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AllowValidAppRequestMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if(!$request->header('app_hash') || $request->header('app_hash') !== config('auth.app_request_header_hash')){
            return Response::json(ResponseUtil::makeError("Authentication failed!"),  401);
        }
        return $next($request);
    }
}
