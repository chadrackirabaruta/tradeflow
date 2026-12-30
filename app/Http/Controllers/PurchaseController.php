<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\supplier;;
use App\Models\purchase;
use App\Models\product;
use Illuminate\Http\Request;
use App\Models\User;
use PhpParser\Node\Stmt\Return_;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $suppliers = supplier::all();
        $user_id =  auth()->user()->id;
        $purchase = Purchase::with('supplier')->where('user_id', $user_id )->get();
        $users = User::all();
        return view('purchase.index', compact('purchase', 'suppliers','users'));
    }


    public function purchases_by_date(Request $request)
    {
        if (auth()->user()->role != 'admin' && auth()->user()->read_purchases != 'yes') {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.');
        }
    
        // Validate input dates
        $validatedData = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);
    
        // Create a period object with start and end dates
        $period = collect();
        $period->start_date = $validatedData['start_date'];
        $period->end_date = $validatedData['end_date'];
    
        // Fetch all users for the filter dropdown
        $users = User::all(); 
    
        // Get the authenticated user's ID
        $user_id = auth()->user()->id;
    
        // Filter purchases by date
        $purchase = Purchase::with('supplier')
                            ->where('user_id', $user_id)
                            ->where('date', '>=', $validatedData['start_date'])
                            ->where('date', '<=', $validatedData['end_date'])
                            ->get();
    
        // Return the view with necessary variables
        return view('purchase.index', [
            'purchase' => $purchase, 
            'suppliers' => Supplier::all(),
            'users' => $users, // Pass users variable to the view
            'period' => $period
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $purchase = new Purchase(); // Create a new purchase instance or fetch it from your database
        $suppliers = Supplier::all();
            
        return view('purchase.create', compact('purchase', 'suppliers'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'supplier_id' => 'required',
        ]);
    
        // Create a new purchase instance with the validated data 
        $purchase = new Purchase;
        $purchase->user_id = auth()->user()->id;
        $purchase->supplier_id	= $request->input('supplier_id');
        $purchase->status = 'empty';
        $purchase->date = Carbon::now();
        
        // Save the purchase to the database
        $purchase->save();
    
        return redirect()->route('purchase.show', $purchase->id)->with('success_message', 'A New Purchase created successfully.');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(purchase $purchase)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_purchases != 'yes'
        AND auth()->user()->empty_purchases != 'yes' AND auth()->user()->pending_purchases != 'yes'
        AND auth()->user()->canceled_purchases != 'yes' AND auth()->user()->done_purchases != 'yes' )
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $categories = Category::all();
        $suppliers = supplier::all();
        $products = Product::with('category', 'supplier')->get();
       
        return view('purchase.show',[
                                        'purchase'=>$purchase,
                                        'categories'=>$categories,
                                        'suppliers'=>$suppliers,
                                        'products'=>$products
                                    ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(purchase $purchase)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $suppliers = Supplier::all();
            
        return view('purchase.edit', compact('purchase', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, purchase $purchase)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'purchase_id' => 'required',
            'date' => 'nullable',
            'supplier_id' => 'nullable',
        ]);

         // Remove null or empty values from the validated data
         $purchase = purchase::find($validatedData['purchase_id']);
         $purchase->date = $request->input('date');
         $purchase->supplier_id = $request->input('supplier_id') != 'none' ? $request->input('supplier_id'):NULL;
       
        // Update the purchase with the validated data
        if ($purchase->save()) {
            // Redirect the user to the purchase index page with a success message
            return redirect()->route('purchase.index')->with('success_message', 'Purchase was successfully updated.');
        } else {
            // Handle the case where the update operation fails
            return redirect()->back()->with('error', 'Failed to update the Purchase.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(purchase $purchase)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if(($purchase->purchase_products) AND $purchase->purchase_products->count()>0)
        {
            return redirect()->back()->with('errorMessage', 'Remove  products first!' );
        }

        $purchase->delete();

        return to_route('purchase.index',$purchase)->with('success_message','Purchase was successfully deleted!');
    }


    // Store A new Supplier 
    public function store_supplier(Request $request,supplier $supplier)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_suppliers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
     
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'nullable|numeric',
            'address' => 'nullable|string|max:200', // Fix field name to lowercase
        ]);
        
        $supplier=supplier::create($validatedData);
    
        // Create a new purchase instance with the validated data 
        $purchase = new Purchase;
        $purchase->user_id = auth()->user()->id;
        $purchase->supplier_id	= $supplier->id;
        $purchase->status = 'empty';
        $purchase->date = Carbon::now();
        
        // Save the purchase to the database
        $purchase->save();
    
        return redirect()->route('purchase.show', $purchase->id)->with('success_message', 'A New Supplier and Purchase created successfully!');
    }



    // Store A new Supplier 
    public function save_purchase(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
     
        $validatedData = $request->validate([
            'purchase_id' => 'required',
            'status' => 'required',
        ]);
        
        // Remove null or empty values from the validated data
        $purchase = purchase::find($validatedData['purchase_id']);
        if(($purchase->purchase_products) AND $purchase->purchase_products->count()>0)
        {
            $purchase->status = $request->input('status');
            foreach($purchase->purchase_products as $purchased_product)
            {
                $product = product::find($purchased_product->product_id);
                $product->quantity_available += $purchased_product->quantity;
                $product->save();
            }
            $purchase->save();
            return redirect()->route('purchase.index')->with('success_message', 'Purchase Done successfully!');
        }
        else{
            return redirect()->back()->with('errorMessage', 'No product found!');
        }
    }


    // Store A new Supplier 
    public function cancel_purchase(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
     
        $validatedData = $request->validate([
            'purchase_id' => 'required',
            'status' => 'required',
        ]);
        
        // Remove null or empty values from the validated data
        $purchase = purchase::find($validatedData['purchase_id']);
        if(($purchase->purchase_products) AND $purchase->purchase_products->count()>0)
        {
            $purchase->status = $request->input('status');
            foreach($purchase->purchase_products as $purchased_product)
            {
                $product = product::find($purchased_product->product_id);
                $product->quantity_available -= $purchased_product->quantity;
                $product->save();
            }
            $purchase->save();
            return redirect()->route('purchase.index')->with('success_message', 'Purchase Canceled successfully!');
        }
        else{
            return redirect()->back()->with('errorMessage', 'No product found!');
        }
    }


    /**
     * Reports
     */
    public function empty_purchases(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->empty_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if($request->input('report_type') AND !empty($request->input('report_type')))
        {
            $validatedData = $request->validate([
                'start_date' => 'required',
                'end_date' => 'required',
            ]);
            $report_type = $request->input('report_type');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $period->start_date = $validatedData['start_date'];
            $period->end_date = $validatedData['end_date'];

            $purchase = Purchase::where('status','empty')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $purchase = Purchase::where('status','empty')->get();
        }

        $report_type = 'empty';
        $suppliers = supplier::all();
        $purchase = $purchase->sortByDesc('date')->values();
        return view('purchase.report', compact('purchase','report_type', 'period', 'suppliers'));
    }

    public function pending_purchases(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->pending_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if($request->input('report_type') AND !empty($request->input('report_type')))
        {
            $validatedData = $request->validate([
                'start_date' => 'required',
                'end_date' => 'required',
            ]);
            $report_type = $request->input('report_type');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $period->start_date = $validatedData['start_date'];
            $period->end_date = $validatedData['end_date'];

            $purchase = Purchase::where('status','pending')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $purchase = Purchase::where('status','pending')->get();
        }

        $report_type = 'pending';

        $suppliers = supplier::all();
        $purchase = $purchase->sortByDesc('date')->values();
        return view('purchase.report', compact('purchase', 'suppliers', 'report_type', 'period'));
    }


    public function canceled_purchases(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->canceled_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if($request->input('report_type') AND !empty($request->input('report_type')))
        {
            $validatedData = $request->validate([
                'start_date' => 'required',
                'end_date' => 'required',
            ]);
            $report_type = $request->input('report_type');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $period->start_date = $validatedData['start_date'];
            $period->end_date = $validatedData['end_date'];

            $purchase = Purchase::where('status','canceled')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $purchase = Purchase::where('status','canceled')->get();
        }

        $report_type = 'canceled';

        $suppliers = supplier::all();
        $purchase = $purchase->sortByDesc('date')->values();
        return view('purchase.report', compact('purchase', 'suppliers', 'report_type', 'period'));
    }


    public function done_purchases(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->done_purchases != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if($request->input('report_type') AND !empty($request->input('report_type')))
        {
            $validatedData = $request->validate([
                'start_date' => 'required',
                'end_date' => 'required',
            ]);
            $report_type = $request->input('report_type');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $period->start_date = $validatedData['start_date'];
            $period->end_date = $validatedData['end_date'];

            $purchase = Purchase::where('status','done')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $purchase = Purchase::where('status','done')->get();
        }
        $report_type = 'done';

        $suppliers = supplier::all();
        $purchase = $purchase->sortByDesc('date')->values();
        return view('purchase.report', compact('purchase', 'suppliers', 'report_type', 'period'));
    }

    public function trending_products_report_purchase(Request $request)
    {
        $period = collect();
        $purchase = collect();

        // Check user privileges
        if(auth()->user()->role != 'admin' AND auth()->user()->done_purchases != 'yes')
        {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.');
        }

        if($request->input('report_type') AND !empty($request->input('report_type')))
        {
            $validatedData = $request->validate([
                'start_date' => 'required',
                'end_date' => 'required',
            ]);
            $report_type = $request->input('report_type');
            $start_date = $request->input('start_date');
            $end_date = $request->input('end_date');

            $period->start_date = $validatedData['start_date'];
            $period->end_date = $validatedData['end_date'];

            $purchases = Purchase::where('status','done')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $purchases = Purchase::where('status','done')->get();
        }
        // Process each purchase and its products
        foreach($purchases as $purchaseData)
        {
            foreach($purchaseData->purchase_products as $product)
            {
                $product_id = $product->product_id;

                // Check if the product already exists in the purchase collection
                $existingProduct = $purchase->firstWhere('product_id', $product_id);

                if ($existingProduct) {
                    // Update the quantity for the existing product
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount +=  $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $purchase->push($product);
                } 
            }
        }

        $report_type = 'trending';
        // Return the view with purchase data
        $purchase = $purchase->sortByDesc('frequency')->values();
        return view('purchase.trending_products_report_purchase', [
                                                                    'purchase' => $purchase,
                                                                    'report_type' => $report_type,
                                                                    'period' => $period
                                                                ]); 
    }

}
