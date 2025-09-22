<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Brand\BrandController;
use App\Http\Controllers\Unit\UnitController;
use App\Http\Controllers\FoodItem\FoodItemController;
use App\Http\Controllers\SetupItem\SetupItemController;
use App\Http\Controllers\EventVenu\EventVenuController;
use App\Http\Controllers\Hall\HallController;
use App\Http\Controllers\Qoutation\QoutationEventController;
use App\Http\Controllers\Qoutation\FoodQoutationController;
use App\Http\Controllers\Qoutation\SetupQoutationController;
use App\Http\Controllers\Qoutation\EventDetailController;
use App\Http\Controllers\Qoutation\CustomerController;
use App\Http\Controllers\Qoutation\QoutFoodSaleController;
use App\Http\Controllers\Qoutation\QoutationInvoice;
use App\Http\Controllers\payment\InvoicePaymentController;
use App\Http\Controllers\EventReport\EventReportController;
use App\Http\Controllers\passwordSetting\passwordSettingController;

/*use App\Http\Controllers\FoodPrice\FoodPriceController;
use App\Http\Controllers\FoodPrice\FoodPriceAjax;*/
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/',function(){
    return view('auth.login');
})->name('main');
Route::post('loginIn',[UserController::class,'loginIn'])->name('loginIn');



  Route::get('/dashboard',[DashBoardController::class,'index'])->name('dashboard')->middleware('auth');
  Route::get('user',[UserController::Class,'index'])->name('user');




    /*  Route::get('qoutation',[QoutationController::Class,'qoutation'])->name('qoutation');
      */
      Route::post('logout',[UserController::class,'logout'])->name('logout');
      Route::post('addUser',[UserController::class,'addUser'])->name('addUser');
      Route::get('editUser/{id}',[UserController::class,'editUser'])->name('editUser');
      Route::put('updateUser/{id}',[UserController::class,'update'])->name('updateUser');
      Route::put('passwordSetting/{id}',[userController::class,'changePassword'])->name('passwordSetting');
      // User Password setting

      Route::resource('cateogries', CategoryController::Class);
      Route::resource('brands',BrandController::Class);
      Route::resource('units',UnitController::Class);
      Route::resource('foods_item',FoodItemController::Class);
      Route::resource('setup',SetupItemController::Class);
      Route::resource('venue',EventVenuController::Class);
      Route::resource('qoutation',QoutationEventController::Class);
      Route::resource('Hall',HallController::Class);


        Route::group(array('prefix' =>'qoutation'),function() {

            // Qoutation Customer Controller
            Route::post('/customerRegistration',[CustomerController::Class,'customerRegistration'])->name('customerRegistration');
            Route::get('editCustomer/{id}',[CustomerController::Class,'editCustomer'])->name('editCustomer');
            Route::put('updateCustomer/{id}',[CustomerController::Class,'updateCustomer'])->name('updateCustomer');
            Route::get('customerInfo/{id}',[CustomerController::Class,'customerInfo'])->name('customerInfo');

            // Event Detial Controller

            Route::post('/createEvent',[EventDetailController::Class,'createEvent'])->name('createEvent');
            Route::get('getEventDetail/{mobile_no}',[EventDetailController::Class,'getEventDetail'])->name('getEventDetail');
            Route::get('showAll',[HallController::class,'showAll'])->name('showAll');
            Route::get('editEvent/{event_id}',[EventDetailController::class,'editEvent'])->name('editEvent');
            Route::get('eventHall/{event_id}',[EventDetailController::class,'eventHall'])->name('eventHall');
            Route::post('updateEvent/{id}',[EventDetailController::class,'updateEvent'])->name('updateEvent');
            Route::get('getCurEventInfo/{event_id}',[EventDetailController::Class,'getCurEventInfo'])->name('getCurEventInfo');
            Route::get('getLastEvent/{QoutNo}',[EventDetailController::Class,'getQoutEventInfo'])->name('getLastEvent');
            // Qoutation Food Ajax
            Route::get('foodlist/{category_id}',[FoodQoutationController::Class,'foodlist'])->name('foodlist');
            Route::get('FoodItemDetail/{food_id}',[FoodQoutationController::Class,'FoodItemDetail'])->name('FoodItemDetail');
            Route::post('createFood',[FoodQoutationController::Class ,'createFood'])->name('createFood');
            Route::get('qoutFoodOrder/{qoutNo}',[FoodQoutationController::class,'qoutFoodOrder'])->name('qoutFoodOrder');
            Route::get('deleteQoutFood/{id}',[FoodQoutationController::class,'deleteQoutFood'])->name('deleteQoutFood');
            Route::get('getFoodSummary/{id}',[FoodQoutationController::class,'getFoodSummary'])->name('getFoodSummary');

            //Route::get('getLastEvent/{event_id}',[EventDetailController::Class,'getLastEvent'])->name('getLastEvent');
            //Qoutation Setup Ajax
            Route::get('setupcategory/{brand_id}',[SetupQoutationController::Class,'setupcategory'])->name('setupcategory');
            Route::get('setuplist/{setupcategory_id}',[SetupQoutationController::Class,'setuplist'])->name('setuplist');
            Route::get('SetupItemDetail/{setup_id}',[SetupQoutationController::Class,'SetupItemDetail'])->name('SetupItemDetail');

            Route::post('createSetup',[SetupQoutationController::Class ,'createSetup'])->name('createSetup');
            Route::get('qoutSetupOrder/{qoutNo}',[SetupQoutationController::class,'qoutSetupOrder'])->name('qoutSetupOrder');
            Route::get('deleteQoutSetup/{id}',[SetupQoutationController::class,'deleteQoutSetup'])->name('deleteQoutSetup');
            Route::get('getSetupSummary/{id}',[SetupQoutationController::class,'getSetupSummary'])->name('getSetupSummary');







      });
      Route::group(array('prefix' =>'qoutationInvoice'),function() {
        Route::get('QoutInvoice',[QoutationInvoice::class,'index'])->name('QoutInvoice');
        Route::get('eventInvoice/{qoutNo}',[QoutationInvoice::class,'eventInvoice'])->name('eventInvoice');
        Route::get('invoiceSummary/{qoutNo}',[QoutationInvoice::class,'invoiceSummary'])->name('invoiceSummary');

      });
        Route::get('/PDFInvoice/{qoutNo}',[QoutationInvoice::class,'pdfInvoice'])->name('PDFInvoice');


        Route::get('invoiceInfo/{qoutNo}',[InvoicePaymentController::class,'InvoiceInfo'])->name('invoiceInfo');
        Route::get('invoicePayment',[InvoicePaymentController::class,'index'])->name('invoicePayment');
        Route::post('createInvoice',[InvoicePaymentController::class,'createInvoice'])->name('createInvoice');
        Route::get('getInvoicePayments/{invoice_no}',[QoutationInvoice::class,'getInvoicePayments'])->name('getInvoicePayments');
        Route::get('deletePayment/{id}',[InvoicePaymentController::class,'deletePayment'])->name('deletePayment');
        Route::get('editPayment/{id}',[InvoicePaymentController::class,'edit'])->name('editPayment');
        Route::put('updatePayment/{id}',[InvoicePaymentController::Class,'update'])->name('updatePayment');

      //Reports

        Route::get('eventReports',[EventReportController::class,'index'])->name('eventReports');















