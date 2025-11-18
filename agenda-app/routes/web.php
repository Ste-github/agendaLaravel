<?php

use Illuminate\Support\Facades\Route;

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

//rota padrao que trabalha sem a controller
//Route::get('/', function () {
  //  return view('welcome');
//});


//primeira''indica o caminho do site, só a barra pq é a index, dps da / = index smp. Depois indica o caminho. e o metodo
Route::get('/',[\App\Http\Controllers\registroController::Class,'paginaInicial']);  
Route::get('/cadastrar',[\App\Http\Controllers\registroController::Class,'cad']);
Route::get('/cadastrar/salvar',[\App\Http\Controllers\registroController::Class,'inserir']);    