<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WorkflowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectComponentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\FormElementController;
use App\Http\Controllers\FormDataController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\FormController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;







// Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);



Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');
Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update');
Route::get('/reset-password/{token}', function ($token) {
    return view('/reset-password'); 
})->middleware('guest')->name('password.reset');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->get('/verify-token', function (Request $request) {
    return response()->json(['valid' => true]);
});


Route::get('/pdf', function(){
    return view('pages/Pdf');
});




// web.php
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('projects', ProjectController::class);
    Route::post('/projects/{project}/components', [ProjectComponentController::class, 'store']);
    Route::put('/components/{id}', [ProjectComponentController::class, 'update']);
});


// form submit 


Route::post('/forms', [FormController::class, 'store']);
// Route::get('/forms', [FormController::class, 'index']);
// Route::get('/forms/{id}', [FormController::class, 'show']);

//save workflow action 
Route::post('/save-workflow', [WorkflowController::class, 'store']);
Route::Post('/save-page-element',[WorkflowController::class, 'storePageElement']);

Route::post('/save-form', [FormElementController::class, 'store']);

// for user view page like backend page or front page show or hide by user authentication 
Route::get('/inno/{business}/{page}', [WorkflowController::class, 'showBusinessSlug']);
Route::get('/businesses/{slug}', [BusinessController::class, 'indexWithSlug']);
Route::get('get-prodect/{id}', [FormDataController::class, 'index']);
Route::post('/submit-payment', [PaymentController::class , 'store']);
Route::get('/page-title/{id}',[PageController::class, 'pagesgettitle']);


// business 

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/businesses', [BusinessController::class, 'index']);
    Route::post('/businesses', [BusinessController::class, 'store']);
    Route::put('/businesses-update/{business}', [BusinessController::class, 'update']);
    Route::delete('/businesses-delete/{bid}', [BusinessController::class, 'destroy']);
    Route::get('/user-name',[AuthController::class , 'user']);


    Route::get('/pages/{slug}', [PageController::class, 'show']);
    Route::post('/pages', [PageController::class, 'store']);
    Route::get('/get-all-links/{business}', [PageController::class, 'showAllLinks']);
    
    Route::get('/update-page-get/{id}', [PageController::class, 'pageByIdGet']);
    Route::put('/pages-put/{id}', [PageController::class, 'updatePage']); // update
    Route::delete('/page-delete/{id}', [PageController::class, 'pageDestroy']);
    


    //save workflow action 
    Route::post('/button-action-workflow', [WorkflowController::class, 'storeButtonActionWorkflow']);
    // Route::post('/update-action-workflow', [WorkflowController::class, 'updateButtonActionWorkflow']);
    Route::get('/get-steps-data/{id}', [WorkflowController::class, 'showStepsDate']);

    // in the page get data 
    Route::get('/get-steps-action/{id}',[WorkflowController::class , 'getStepsActions']);

    Route::get('/singlepage', [WorkflowController::class, 'showdataSingle'])->name('singlepage');


    Route::post('/save-page-element',[WorkflowController::class, 'storePageElement']);
    Route::get('/get-page-data/{id}', [WorkflowController::class, 'indexPageElement']);

    
    // All Form data save in database 
    Route::post('/submit-form', [FormDataController::class, 'submitForm']);
   




    

    Route::post('/save-form', [FormElementController::class, 'store']);
    Route::get('/forms', [FormDataController::class, 'index']);
    Route::get('/forms/{id}', [FormDataController::class, 'show']);



    Route::get('show-forms-data',[FormDataController::class, 'showFormsData']);
    Route::delete('delete-form/{id}', [FormDataController::class, 'destroy']);
    Route::get('/update-form-show/{id}', [FormDataController::class , 'updateFormshow']);
    Route::get('/get-item-Cart',[FormDataController::class,'getItemCart']);
    Route::put('/update-form/{id}', [FormDataController::class, 'updateForm']);
    Route::get('get-categories-user/{id}', [FormDataController::class, 'getAllCategories']);


    // Payment routes 
    
    // Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/payments/{business_id?}', [PaymentController::class, 'index']);

    Route::delete('/payment-delete/{id}' , [PaymentController::class, 'destroy']);

    // Dashboard Order order-structure 
    Route::post('/order-structure-save', [OrderController::class ,'store']);
    Route::get('/order-structure', [OrderController::class,'show']);
    Route::get('/order-structure/{business_id}', [OrderController::class, 'getStructure']);

    // reports daily, weekly, monthly, or custom reports.
    Route::post('/sales-report', [PaymentController::class, 'salesReport']);

    Route::get('/user-top-sales/{business_id?}', [PaymentController::class, 'userTopSales']);


    
});





