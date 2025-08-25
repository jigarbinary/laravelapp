<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\CustomerController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/test', function(){
//     return view('test');
// });

// Route::get('/demo', function() {
//     echo "Hello World !";
// });

// Route::post('/pr',function(){
//     return "Hello world...!";
// });

// Route::get('/',[DemoController::class,'index']);

// Route::get('/form',[FormController::class, 'index']);

// Route::post('/form',[FormController::class, 'form']);

// Route::get('/{name?}', function($name = null){
//     $data = compact('name');
// return view ('home')->with($data);
// });

// Route::get('/loops', function(){
//     return view('loops');
// });

// Route::resource('/crud',CrudController::class);
Route::get('/',function(){
    return view('index');
});
Route::get('/customer/create',[CustomerController::class,'create']);
Route::post('/customer',[CustomerController::class,'store']);
Route::get('/customer/view',[CustomerController::class,'view']);
Route::get('/customer/delete/{id}',[CustomerController::class,'delete']);
Route::get('/customer/edit/{id}', [CustomerController::class, 'edit']);
Route::post('/customer/update/{id}', [CustomerController::class, 'update']);
Route::get('/register',[CustomerController::class,'index']);
