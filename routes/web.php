<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;

// 1. Dashboard Utama
Route::get('/', [PenjualanController::class, 'index'])->name('dashboard');

// 2. Alur Preview (Tampilan Dulu)
Route::get('/preview-excel', [PenjualanController::class, 'previewExcel'])->name('preview.excel');
Route::get('/preview-pdf', [PenjualanController::class, 'previewPdf'])->name('preview.pdf');

// 3. Alur Download (Proses Unduh)
Route::get('/download-excel', [PenjualanController::class, 'exportExcel'])->name('export.excel');
Route::get('/download-pdf', [PenjualanController::class, 'exportPdf'])->name('export.pdf');
