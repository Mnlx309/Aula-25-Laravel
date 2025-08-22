<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class Productcontroller extends Controller
{
    public function create()
    {


        $novoproduto = new Product();
        $novoproduto->Name = 'Mouse';
        $novoproduto->Price = 89.90;
        $novoproduto->save();

        return "Produto Criado com Sucesso!";
    }

    public function index()
    {
        //product::all puxa todos os dados, os :: define o metodo a ser utilizado
        $produtos = Product::all();
        return view('products.index',['produtos' => $produtos]);
    }
}
