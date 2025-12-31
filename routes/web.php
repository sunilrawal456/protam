<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\{AuthController,QuoteController};


/* --- cache clear routes --- */
Route::get('/clear', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return 'Cleared!';
});


Route::fallback(function () {
    return response()->view('admin::errors');
});



/* ---------------- CUSTOMER PANEL ROUTES -------------------*/
Route::match(['get','post'], '/',[AuthController::class, 'customerLogin'])->name('customer.login');
Route::post('logout', [AuthController::class, 'customerLogout'])->name('customer.logout');



Route::middleware(['customerAuth'])->prefix('customer')->group(function(){
    Route::get('dashboard', [AuthController::class, 'customerDashboard'])->name('customer.dashboard');  
    Route::get('profile',[AuthController::class,'customerProfile'])->name('customer.profile');
    Route::get('quotation',[QuoteController::class,'quotation'])->name('customer.quotation');
    Route::get('viewquotation',[QuoteController::class,'quotationview'])->name('customer.quotation.view');
    Route::get('moreviewquotation/{quotation_id}',[QuoteController::class,'moreView'])->name('more.quotation.view');
    Route::get('get-products',[QuoteController::class,'get_products'])->name('admin.get-products');
    Route::get('get-thicknesses', [QuoteController::class, 'get_thicknesses'])->name('admin.get-thicknesses');
    Route::get('get-terminations', [QuoteController::class, 'getterminations'])->name('admin.getterminations');
    Route::get('get-drillings', [QuoteController::class, 'getdrillings'])->name('admin.getdrillings');   
    Route::get('get-piececs', [QuoteController::class, 'getpieces'])->name('getpieces'); 
    Route::get('getcircularcut', [QuoteController::class, 'getcircularcut'])->name('getcircularcut'); 
    Route::get('get-thickness-separator', [QuoteController::class, 'thicknessSeparator'])->name('admin.get-thickness-separator');   
    Route::get('get_protam_price', [QuoteController::class, 'getprotamprice'])->name('getprotamprice');   
    Route::get('getprotamprice_B', [QuoteController::class, 'getprotamprice_B'])->name('getprotamprice_B'); 
    Route::get('get_thicknesses_B', [QuoteController::class, 'get_thicknesses_B'])->name('admin.get-thicknesses_B');   
    Route::get('thickness_separator_dropdown_price', [QuoteController::class, 'thickness_separator_dropdown_price'])->name('admin.thickness_separator_dropdown_price');
    Route::get('terminationthickness', [QuoteController::class, 'get_terminationthickness'])->name('admin.terminationthickness');
    Route::get('termination_thickness_protamprice', [QuoteController::class, 'termination_thickness_protamprice'])->name('admin.termination_thickness_protamprice');
    Route::get('get_shape_cut_protam_price', [QuoteController::class, 'get_shape_cut_protam_price'])->name('admin.get-shape-cut-protam-price');
    Route::get('get_circular_cut_protam_price', [QuoteController::class, 'get_circular_cut_protam_price'])->name('admin.get-circular-cut-protam-price');  
    Route::post('quote-store', [QuoteController::class, 'quotestore'])->name('quotestore'); 
    Route::get('calculate-dimensions', [QuoteController::class, 'calculatedimensions'])->name('admin.calculatedimensions');
    Route::GET('quotation-pdf/{quotation_id}',[QuoteController::class, 'generatePdf'])->name('admin.quotation.pdf');
    
    Route::get('quotation-edit/{quotation_id}',[QuoteController::class,'quotation_edit'])->name('quotation.edit');
    Route::post('quotation-update',[QuoteController::class,'quotation_update'])->name('quotation.update'); 
    
    Route::get('get-edit-products',[QuoteController::class,'get_edit_products'])->name('admin.get-edit-products'); 
    Route::get('get-edit-thickness',[QuoteController::class,'get_edit_thickness'])->name('admin.get-edit-thicknesses');   
    Route::get('get-edit-thickness-B',[QuoteController::class,'get_edit_thicknesses_B'])->name('admin.get-edit-thicknesses_B');  
    Route::get('get-edit-thickness-separator',[QuoteController::class,'get_edit_thickness_separator'])->name('admin.get-edit-thickness-separator'); 
    Route::get('get-edit-pieces',[QuoteController::class,'get_edit_pieces'])->name('quotation.get-edit-pieces');  
    Route::get('get-edit-terminationthickness',[QuoteController::class,'edit_terminationthickness'])->name('quote.edit-terminationthickness');
    
    

    
});
