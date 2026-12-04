<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class InternalApi {
 public function handle(Request $request,Closure $next):Response{
  if(app()->environment(['local','testing']))return $next($request);
  $token=config('charter.internal_api_token');
  if(!is_string($token)||strlen($token)<32||!hash_equals($token,(string)$request->header('X-Charter-Internal-Token','')))abort(403);
  return $next($request);
 }
}
