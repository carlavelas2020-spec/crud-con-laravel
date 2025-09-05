<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
Route::get('/', function () {
    return view('auth.login');
});
/*Route::get('/empleado', function () {
    return view('empleado.index');
});  

Route::get('empleado/create',[EmpleadoController::class,'create']);*/

Route::resource('empleado',EmpleadoController::class)->middleware('auth');/*desde el ->midd... sirve para que cuando yo copie el ur de empleados me mande directamente a login para que no entre intruso*/
Auth::routes(['register' => false,'reset' => false]);/* y este codigo es para eliminar la parte de "olvidaste tu contraseña"y el nuevo registro*/

Route::get('/home', [EmpleadoController::class, 'index'])->name('home');

Route::group(['middleware' => 'auth'], function () {
Route::get('/', [EmpleadoController::class, 'index'])->name('home');
});