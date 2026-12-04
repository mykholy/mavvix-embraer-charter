<?php
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
Route::prefix('v1')->group(function(){
 Route::get('/site',[PublicController::class,'site']);
 Route::get('/content/{kind}/{slug?}',[PublicController::class,'content'])->where('kind','page|service|aircraft|industry|region|article|faq');
 Route::post('/inquiries',[PublicController::class,'inquiry'])->middleware('throttle:inquiries');
});
