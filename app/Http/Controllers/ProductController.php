<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use PHPUnit\Metadata\BeforeClass;

class ProductController extends Controller
{
    private $product;
    private $price_per_unit;

    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    public function index()
    {
        $all_products = $this->product->all();

        foreach($all_products as $product){
            $product->price_per_unit = $this->calculatePricePerUnit($product); 
        }
        
        return view('products.index')->with('all_products', $all_products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'unit_value' => 'required'
        ]);

        $this->product->name = $request->name;
        $this->product->price = $request->price;
        $this->product->unit_value = $request->unit_value;
        $this->product->unit = $request->unit;
        $this->product->save();

        return back();
    }

    private function calculatePricePerUnit($product)
    {
        $price = $product->price;
        $unit = $product->unit;
        $unit_value = $product->unit_value;

        if($unit == 'g' || $unit == 'ml'){
            return $price / $unit_value;
        } elseif($unit == 'l' || $unit == 'kg'){
            return $price / ($unit_value * 1000);
        }
    }
}
