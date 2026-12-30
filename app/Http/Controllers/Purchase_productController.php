<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\supplier;;
use App\Models\product;
use App\Models\purchase_product;
use App\Models\purchase;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

class Purchase_productController extends Controller
{
    public function index()
    {

    }

    public function create()
    {

    }
    
    public function store(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        // Validate the incoming request data
        $validatedData = $request->validate([
            'purchase_id' => 'required|numeric',
            'product_id'  => 'required|numeric',
            'unit_price'  => 'required|numeric',
            'quantity'    => 'required|numeric'
        ]);
    
        // Create a new product instance with the validated data 
        $purchase_product = new Purchase_product;
        $purchase_product->purchase_id = $request->input('purchase_id');
        $purchase_product->product_id = $request->input('product_id');
        $purchase_product->unit_price = $request->input('unit_price');
        $purchase_product->quantity = $request->input('quantity');
        
        // Save the purchase_product to the database
        $purchase_product->save();
        $purchase = Purchase::find($request->input('purchase_id'));
       
        $purchase->status ='pending';
        $purchase->save();
    
        // Redirect the user to the product index page with a success message
        return redirect()->back()->with('success_message', 'Product Added successfully.');
    }
    
    public function show(product $product)
    {
       
    }

    public function edit(purchase $purchase)
    {
        
    }

    public function update(Request $request, Product $product)
    {

    }

    public function destroy(purchase_product $purchase_product)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $purchase = $purchase_product->purchase;
        $purchase_product->delete();

        if($purchase->purchase_products->count()<=0)
        {
            // dd($purchase->purchase_products->count());
            $purchase->status ='empty';
            $purchase->save();
        }

        return redirect()->back()->with('success_message', 'product removed successfully');
    }
}
