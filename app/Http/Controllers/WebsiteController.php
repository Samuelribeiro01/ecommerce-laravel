<?php

namespace App\Http\Controllers;

class WebsiteController extends Controller
{

    public function index()
    {
        $produtos = [
            ["nome" => "Tenis", "preco" => 100.00],
            ["nome" => "Camisa", "preco" => 50.00],
            ["nome" => "Calça", "preco" => 80.00]
        ];

        return view('index', compact('produtos'));
    }

    public function catalogo()
    {
        $catalogo = [
        ["nome" => "Tenis", "preco" => 100.00],
        ["nome" => "Camisa", "preco" => 50.00],
        ["nome" => "Calça", "preco" => 80.00],
        ["nome" => "Jaqueta", "preco" => 150.00],
        ["nome" => "Boné", "preco" => 30.00],
        ["nome" => "Mochila", "preco" => 120.00],
        ["nome" => "Relógio", "preco" => 200.00],
        ["nome" => "Óculos", "preco" => 90.00]
        ];

        return view('catalogo', compact('catalogo')); 
    }

    public function produto()
    {
        return view ('produto');
    }

    public function carrinho()
    {
        return view ('carrinho');
    }

    public function contato()
    {
        return view ('contato');
    }

    public function checkout()
    {
        return view ('checkout');
    }
    
    public function termosdeuso()
    {
        return view ('termosdeuso');
    }
}