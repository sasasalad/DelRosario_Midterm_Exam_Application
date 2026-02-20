<?php

namespace App\Http\Controllers;

class ProductController 
{
    public function index()
    {
        $products = [
            ['name' => 'Laptop', 'price' => 50000, 'stock' => 10],
            ['name' => 'Samartphone', 'price' => 20000, 'stock' =>25],
            ['name' => 'Headphone', 'price' => 10000, 'stock' =>15],
            ['name' => 'Mouse', 'price' => 500, 'stock' =>50],
        ];
        //This looks for resources/views/welcome.blade.php
        return view('welcome', compact('products'));
    }
}
