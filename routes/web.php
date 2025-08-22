<?php

use Illuminate\Support\Facades\Route;
//colocamos a rota de onde esta a nossa http, no casso App->Http->Controller->arquivo
use App\Http\Controllers\Olacontroller;
use App\Http\Controllers\Productcontroller;

Route::get('/', function () {
    return view('welcome');
});

//criar rota para levar pra nossa pagina ola, criada no controller e na view;
//estamos instanciando a classe route, e utilizando o método get para localizar o arquivo
//a barra significa nada, é onde está o nosso dominio e dps vem o nome da classe
Route::Get('/ola', [Olacontroller::class,'index']);
Route::Get('/produtos/criar',[Productcontroller::class,'create']);
Route::Get('/produtos',[Productcontroller::class,'index']);

