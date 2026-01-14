<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;

class SeeIfIsActiveUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        if (!Auth::user()->statusi) {
            return redirect('/userjoaktiv');
        } else if(Auth::user()->vlefshmeria < date("Y-m-d") && Auth::user()->roles()->pluck('name')[0] != 'superadmin') {
            return redirect('/vlefshmeriaskaduar');
        }

        return $next($request);
    }
}
