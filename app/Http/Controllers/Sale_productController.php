<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Sale_product;
use App\Models\Sale;
use Illuminate\Http\Request;

class Sale_productController extends Controller
{
    public function index()
    {
        // Logic for displaying a list of sale products, if needed.
    }

    public function create()
    {
        // Logic for showing a form to create a new sale product, if needed.
    }
    public function store(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'sale_id'    => 'required|numeric',
        'product_id' => 'required|numeric',
        'unit_price' => 'required|numeric',
        'quantity'   => 'required|numeric',
        'discount' => 'required|numeric',
        'tax'   => 'required|numeric',
    ]);

    // Find the product based on the product ID
    $product = Product::find($request->input('product_id'));

    // Check if the requested quantity is available in stock
    if ($product->quantity_available < $request->input('quantity') || $product->quantity_available == 0) {
        return redirect()->back()->with('errorMessage', 'This quantity is not available');
    }

    // Create a new Sale_product instance
    $sale_product = new Sale_product;
    $sale_product->sale_id = $request->input('sale_id');
    $sale_product->product_id = $request->input('product_id');
    $sale_product->unit_price = $request->input('unit_price');
    $sale_product->quantity = $request->input('quantity');
    $sale_product->discount = $request->input('discount', 0); // Store the discount value
    $sale_product->tax = $request->input('tax', 0); // Store the tax value

    // Save the sale_product to the database
    $sale_product->save();

    // Reduce the product's available quantity in stock
    $product->quantity_available -= $request->input('quantity');
    $product->save();

    return redirect()->back()->with('success_message', 'Product added successfully.');
}

    
    public function show(Product $product)
    {
        // Logic for displaying a single sale product, if needed.
    }

    public function edit(Sale $sale)
    {
        // Logic for showing a form to edit an existing sale product, if needed.
    }

    public function update(Request $request, Product $product)
    {
        // Logic for updating a sale product's details, if needed.
    }

    public function destroy(Sale_product $sale_product)
    {
        // Check if the user has the necessary privileges to delete a sale product
        if(auth()->user()->role != 'admin' AND auth()->user()->create_sales != 'yes') {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.');
        }

        // Get the associated sale
        $sale = $sale_product->sale;

        // Restore the product's available quantity in stock
        $product = $sale_product->product;
        $product->quantity_available += $sale_product->quantity;
        $product->save();

        // Delete the sale_product from the database
        $sale_product->delete();

        // If there are no more products in the sale, mark the sale as empty
        if($sale->sale_products->count() <= 0) {
            $sale->status = 'empty';
            $sale->save();
        }

        return redirect()->back()->with('success_message', 'Product removed successfully.');
    }
}
