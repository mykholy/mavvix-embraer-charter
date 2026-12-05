<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuotationPdfController;
Route::get('/',fn()=>redirect('/admin'));
Route::get('/admin/quotations/{quotation}/pdf',QuotationPdfController::class)->middleware('auth')->name('quotations.pdf');

Route::get('/admin/exports/inquiries',\App\Http\Controllers\InquiryExportController::class)->middleware('auth')->name('inquiries.export');
