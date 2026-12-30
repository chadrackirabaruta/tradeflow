<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\supplier;;
use App\Models\product;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_products != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $categories = Category::all();
        $suppliers = supplier::all();
      
        $product = Product::with('category', 'supplier')->get();
        return view('product.index', compact('product', 'categories','suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_products != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $product = new Product(); // Create a new product instance or fetch it from your database
        $categories = Category::all();
        $suppliers = Supplier::all();
            
        return view('product.create', compact('product', 'categories', 'suppliers'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_products != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'weight' => 'required|string|max:10',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric', 
            'category_id' => 'required',
            'supplier_id' => 'required',
        ]);
    
        // Create a new product instance with the validated data 
        $product = new Product;
        $product->name = $request->input('name');
        $product->weight = $request->input('weight');
        $product->description = $request->input('description') != '' ?$request->input('description'):'';
        $product->price = $request->input('price');
        $product->quantity_available = 0;
        $product->category_id = $request->input('category_id') != 'none' ? $request->input('category_id'):NULL;
        $product->supplier_id = $request->input('supplier_id') != 'none' ? $request->input('supplier_id'):NULL;
        
        if ($request->hasFile('image')) 
        {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            // $file->storeAs('public/course_logos', $filename); // Store in storage/app/public/course_logos
            $product_images = public_path('product_images');
            // Create the directory if it doesn't exist
            if (!file_exists($product_images)) {
                mkdir($product_images, 0755, true);
            }
            // Move the uploaded file to the public directory
            $file->move($product_images, $filename);

            $product->image = $filename;
        }

        // Save the product to the database
        $product->save();
    
        // Redirect the user to the product index page with a success message
        return redirect()->route('product.index')->with('success_message', 'Product created successfully.');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_products != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
       
           return view('product.show',['product'=>$product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_products != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $categories = Category::all();
        $suppliers = Supplier::all();
            
        return view('product.edit', compact('product', 'categories', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_products != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'product_id' => 'required',
            'weight' => 'required|string|max:10',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric', 
            'category_id' => 'required',
            'supplier_id' => 'required',
        ]);

         // Remove null or empty values from the validated data
         $product = Product::find($validatedData['product_id']);
         $product->name = $request->input('name');
         $product->weight = $request->input('weight');
         $product->description = $request->input('description') != '' ?$request->input('description'):'';
         $product->price = $request->input('price');
         $product->category_id = $request->input('category_id') != 'none' ? $request->input('category_id'):NULL;
         $product->supplier_id = $request->input('supplier_id') != 'none' ? $request->input('supplier_id'):NULL;


        if ($request->hasFile('image')) 
        {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            // $file->storeAs('public/course_logos', $filename); // Store in storage/app/public/course_logos
            $product_images = public_path('product_images');
            // Create the directory if it doesn't exist
            if (!file_exists($product_images)) {
                mkdir($product_images, 0755, true);
            }
            // Move the uploaded file to the public directory
            $file->move($product_images, $filename);

            $product->image = $filename;
        }

        // Update the product with the validated data
        if ($product->save()) {
            // Redirect the user to the product index page with a success message
            return redirect()->route('product.index')->with('success_message', 'Product was successfully updated.');
        } else {
            // Handle the case where the update operation fails
            return redirect()->back()->with('error', 'Failed to update the product.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_products != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if($product->sale_products AND $product->sale_products->count()>0 )
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This Product has dependant Sales in the system!' );
        }

        if($product->purchase_products AND $product->purchase_products->count()>0 )
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This Product has dependant Purchases in the system!' );
        }

        $product->delete();

        return to_route('product.index',$product)->with('success_message','product wassuccessfully deleted ');
    }


    public function stock_report()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->stock_report != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $categories = Category::all();
        $suppliers = supplier::all();
      
        $product = Product::with('category', 'supplier')->get();
        return view('product.report', compact('product', 'categories','suppliers'));
    }




}
