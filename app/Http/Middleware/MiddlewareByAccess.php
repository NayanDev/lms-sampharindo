<?php

namespace App\Http\Middleware;

use App\Helpers\Constant;
use App\Models\AccessToken;
use App\Models\KelasJabatan;
use App\Models\TblUser;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;

class MiddlewareByAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
    */

    public function handle(Request $request, Closure $next)
    {
        $routeName = $request->route()->getName();
        $allowAccess = (new Constant())->permissions();
        
        return in_array($routeName, $allowAccess['list_access']) ? $next($request) : abort(404);
    }
}
