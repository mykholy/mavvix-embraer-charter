<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuotationPdfController;
Route::get('/',fn()=>redirect('/admin'));
Route::get('/admin/quotations/{quotation}/pdf',QuotationPdfController::class)->middleware('auth')->name('quotations.pdf');
