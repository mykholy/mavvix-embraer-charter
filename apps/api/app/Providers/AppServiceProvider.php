<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class AppServiceProvider extends ServiceProvider {
 public function boot(): void {
  RateLimiter::for('inquiries', fn(Request $r)=>Limit::perMinute(5)->by($r->ip()));
  Gate::before(fn($user,$ability)=>$user->role==='super_admin'&&!in_array($ability,['delete','deleteAny','forceDelete','forceDeleteAny'],true)?true:null);
 }
}
