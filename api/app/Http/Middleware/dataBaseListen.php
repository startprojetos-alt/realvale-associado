<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Log;
use Closure;

use DB;

class dataBaseListen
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
        DB::listen(function ($query){
          $content = "\n ->>>>>>> ";
          $content .= "\nquery - time: (";
          $content .= $query->time;
          $content .= ")\n";
          $content .= $query->sql;
          $content .= "\n ->>>>>>> valores  ";
          $content .= "\n";
          $content .= json_encode($query->bindings);
          Log::info($content);
        });

        return $next($request);
    }
}
