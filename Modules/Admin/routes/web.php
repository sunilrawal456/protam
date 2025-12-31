<?php
use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\{
    AdminController,
    AuthController,
    CustomerController,
    CategoryController,
    GlassTypeController,
    SpacerCategoryController,
    SpacerController,
    TerminationController,
    CutsController,
    ColorController,
    PiecedController,
    AdminQuotationController
};
     
     
     
Route::fallback(function () {
    return response()->view('admin::errors');
});




Route::get('/clear', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return 'Cleared!';
});

Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('login-check',[AuthController::class,'loginCheck'])->name('logincheck');

// MIDDLEWARE
Route::middleware(['adminAuth'])->prefix('admin')->group(function(){
    
    Route::get('dashboard',[AuthController::class,'dashboard'])->name('admin.dashboard');    
    Route::post('logout',[AuthController::class,'logout'])->name('admin.logout');    
  
    Route::get('customer',[CustomerController::class,'index'])->name('customer');
    Route::get('customer-create',[CustomerController::class,'create'])->name('customer-create');
    Route::post('customer-store',[CustomerController::class,'store'])->name('customer.store');
    Route::get('customeredit/{id}',[CustomerController::class,'edit'])->name('customer.edit');
    Route::post('customer-update/{id}',[CustomerController::class,'customerupdate'])->name('customer.update');
    Route::get('customer-view/{id}',[CustomerController::class,'view'])->name('users.show');
    Route::delete('/customer-delete/{user}', [CustomerController::class, 'destroy'])->name('users.destroy');
    Route::get('cutomer-setting',[CustomerController::class,'setting'])->name('customer.setting');
    // Route::get('cutomer-profile',[CustomerController::class,'customerProfile'])->name('customer.profile');
    
    Route::get('category',[CategoryController::class,'index'])->name('admin.category.index');
    Route::get('category-create',[CategoryController::class,'create'])->name('admin.category.create');  
    Route::post('category-store',[CategoryController::class,'store'])->name('admin.category.store');
    Route::get('category-edit/{id}',[CategoryController::class,'edit'])->name('admin.category.edit');  
    Route::post('category-update/{id}',[CategoryController::class,'update'])->name('admin.category.update'); 
    Route::delete('category-delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');
    Route::get('uploadbulkdata-index',[CategoryController::class,'uploadbulkdata_index'])->name('uploadbulkdata.index');
    Route::get('upload-data',[CategoryController::class,'uploaddata'])->name('upload.data');
    
    
    Route::get('subcategory',[GlassTypeController::class,'index'])->name('admin.product.index');  
    Route::get('subcategory-create',[GlassTypeController::class,'create'])->name('admin.product.create');  
    Route::post('subcategory-store',[GlassTypeController::class,'store'])->name('admin.product.store');
    Route::get('subcategory-edit/{id}',[GlassTypeController::class,'edit'])->name('admin.product.edit');  
    Route::post('subcategory-update/{id}',[GlassTypeController::class,'update'])->name('admin.product.update'); 
    Route::delete('subcategory-delete/{id}', [GlassTypeController::class, 'delete'])->name('admin.product.delete');
    Route::post('glassprice-import', [GlassTypeController::class, 'importData'])->name('price-import');
    

    
     
    Route::get('spacercategory',[SpacerCategoryController::class,'index'])->name('admin.spacercategory.index');
    Route::get('spacercategory-create',[SpacerCategoryController::class,'create'])->name('admin.spacercategory.create');  
    Route::post('spacercategory-store',[SpacerCategoryController::class,'store'])->name('admin.spacercategory.store');
    Route::get('spacercategory-edit/{id}',[SpacerCategoryController::class,'edit'])->name('admin.spacercategory.edit');  
    Route::post('spacercategory-update/{id}',[SpacerCategoryController::class,'update'])->name('admin.spacercategory.update'); 
    Route::delete('spacercategory-delete/{id}', [SpacerCategoryController::class, 'delete'])->name('admin.spacercategory.delete');
    
    
    Route::get('finish',[TerminationController::class,'index'])->name('admin.finish.index');
    Route::get('finish-create',[TerminationController::class,'create'])->name('admin.finish.create');  
    Route::post('finish-store',[TerminationController::class,'store'])->name('admin.finish.store');
    Route::get('finish-edit/{id}',[TerminationController::class,'edit'])->name('admin.finish.edit');  
    Route::post('finish-update/{id}',[TerminationController::class,'update'])->name('admin.finish.update'); 
    Route::delete('finish-delete/{id}', [TerminationController::class, 'delete'])->name('admin.finish.delete');   
    
    Route::get('cuts',[CutsController::class,'index'])->name('admin.cuts.index');
    Route::get('cuts-create',[CutsController::class,'create'])->name('admin.cuts.create');  
    Route::post('cuts-store',[CutsController::class,'store'])->name('admin.cuts.store');
    Route::get('cuts-edit/{id}',[CutsController::class,'edit'])->name('admin.cuts.edit');  
    Route::post('cuts-update/{id}',[CutsController::class,'update'])->name('admin.cuts.update'); 
    Route::delete('cuts-delete/{id}', [CutsController::class, 'delete'])->name('admin.cuts.delete'); 
    
    Route::get('piece',[PiecedController::class,'index'])->name('admin.piece.index');
    Route::get('piece-create',[PiecedController::class,'create'])->name('admin.piece.create');  
    Route::post('piece-store',[PiecedController::class,'store'])->name('admin.piece.store');
    Route::get('piece-edit/{id}',[PiecedController::class,'edit'])->name('admin.piece.edit');  
    Route::post('piece-update/{id}',[PiecedController::class,'update'])->name('admin.piece.update'); 
    Route::delete('piece-delete/{id}', [PiecedController::class, 'delete'])->name('admin.piece.delete'); 
    
    
    Route::get('color',[ColorController::class,'index'])->name('admin.color.index');
    Route::get('color-create',[ColorController::class,'create'])->name('admin.color.create');  
    Route::post('color-store',[ColorController::class,'store'])->name('admin.color.store');
    Route::get('color-edit/{id}',[ColorController::class,'edit'])->name('admin.color.edit');  
    Route::post('color-update/{id}',[ColorController::class,'update'])->name('admin.color.update'); 
    Route::delete('color-delete/{id}', [ColorController::class, 'delete'])->name('admin.color.delete');
    Route::post('color-import', [ColorController::class, 'import'])->name('color.import');
    
    Route::get('spacer',[SpacerController::class,'index'])->name('admin.spacer.index');
    Route::get('spacer-create',[SpacerController::class,'create'])->name('admin.spacer.create');  
    Route::post('spacer-store',[SpacerController::class,'store'])->name('admin.spacer.store');
    Route::get('spacer-edit/{id}',[SpacerController::class,'edit'])->name('admin.spacer.edit');  
    Route::post('spacer-update/{id}',[SpacerController::class,'update'])->name('admin.spacer.update'); 
    Route::delete('spacer-delete/{id}', [SpacerController::class, 'delete'])->name('admin.spacer.delete');
    
    Route::get('quotation',[AdminQuotationController::class,'index'])->name('admin.quotation.index');
    Route::get('view-quotation/{quotation_id}',[AdminQuotationController::class,'viewQuotation'])->name('view.quotation');
    Route::get('quotationpdf/{quotation_id}',[AdminQuotationController::class, 'generatePdf'])->name('quotation.pdf');
    
    


});