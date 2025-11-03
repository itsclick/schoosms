<?php

use App\Http\Controllers\ControlerPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControlerStaff;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


 Route::get('/staff_list/{sid}',[ControlerStaff::class, 'getallStaff']);

 Route::post('/staffData',[ControlerStaff::class, 'savestaff']); 
 
 Route::post('/staffupdate',[ControlerStaff::class, 'updatestaff']); 
 Route::delete('/staffdelete/{id}',[ControlerStaff::class, 'deletestaff']); 


 //payment route
 Route::post('/addpaymentbtn',[ControlerPayment::class, 'addpayment']);

 //route to get all payments
 Route::get('/getallpayment',[ControlerPayment::class, 'getallpayments']);


 //payment update route 
 Route::post('/updatepayment/{id}',[ControlerPayment::class, 'updatepayment']);
 
 //route to delete payment
 Route::post('/deletepay/{id}',[ControlerPayment::class, 'deletepay']);

  //route to get spefic data
  Route::post('/getspecificpayment/{id}',[ControlerPayment::class, 'getspecificpayment']);

  //using a where clause
  Route::post('/getwhere/{pid}', [ControlerPayment::class, 'getwhere']);

  //select column with where clause getwherewithfiled  joindata
  Route::post('/getwherewithfiled/{pid}/{id}', [ControlerPayment::class, 'getwherewithfiled']);

   //select clause using  joindata
   Route::get('/joindata', [ControlerPayment::class, 'joindata']);

   //serch route
   Route::get('/searchdata', [ControlerPayment::class, 'searchdata']);



  

//  Route::post('/staffupdate/{id}',[ControlerStaff::class, 'updatestaff']); 


//route::method(path, controller class, function name )

// Route::post('/super_report/{urlpage}',[ReportMobControllerSec::class,'superReportData']);



