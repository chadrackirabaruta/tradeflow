<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\customer;;
use App\Models\sale;
use App\Models\Purchase;
use App\Models\product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpParser\Node\Stmt\Return_;
use Carbon\Carbon;
use App\Models\User;


class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $user_id =  auth()->user()->id;
        $sale = Sale::where('user_id', $user_id )->get();
        $sale = $sale->sortByDesc('date')->values();
        $users = User::all();
        return view('sale.index', compact('sale','users'));
    }

    public function sales_by_date(Request $request)
    {
        if (auth()->user()->role != 'admin' AND auth()->user()->read_sales != 'yes') {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.');
        }
    
        $validatedData = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);
    
        $period = collect();
        $period->start_date = $validatedData['start_date'];
        $period->end_date = $validatedData['end_date'];
    
        $users = User::all();
        $user_id = auth()->user()->id;
        $sale = Sale::where('user_id', $user_id)
                    ->where('date', '>=', $validatedData['start_date'])
                    ->where('date', '<=', $validatedData['end_date'])
                    ->get();
    
        return view('sale.index', [
            'sale' => $sale,
            'period' => $period,
            'users' => $users
        ]);
    }
    
    
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $sale = new Sale(); // Create a new sale instance or fetch it from your database
        $customers = customer::all();
            
        return view('sale.create', compact('sale', 'customers'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'customer_id' => 'required',
        ]);
    
        // Create a new sale instance with the validated data 
        $sale = new Sale;
        $sale->user_id = auth()->user()->id;
        $sale->customer_id	= $request->input('customer_id');
        $sale->status = 'empty';
        $sale->date = Carbon::now();
        
        // Save the sale to the database
        $sale->save();
    
        return redirect()->route('sale.show', $sale->id)->with('success_message', 'A New Sale created successfully.');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(sale $sale)
    {
        if( auth()->user()->role != 'admin'  AND auth()->user()->read_sales != 'yes' 
        AND auth()->user()->empty_sales != 'yes' AND auth()->user()->pending_sales != 'yes'
        AND auth()->user()->canceled_sales != 'yes' AND auth()->user()->done_sales != 'yes' )
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $categories = Category::all();
        $customers = customer::all();
        $products = Product::with('category')->get();
       
        return view('sale.show',[
                                        'sale'=>$sale,
                                        'categories'=>$categories,
                                        'customers'=>$customers,
                                        'products'=>$products
                                    ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(sale $sale)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $customers = customer::all();
            
        return view('sale.edit', compact('sale', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, sale $sale)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'sale_id' => 'required',
            'date' => 'nullable',
            'customer_id' => 'nullable',
        ]);

         // Remove null or empty values from the validated data
         $sale = sale::find($validatedData['sale_id']);
         $sale->date = $request->input('date');
         $sale->customer_id = $request->input('customer_id') != 'none' ? $request->input('customer_id'):NULL;
       
        // Update the sale with the validated data
        if ($sale->save()) {
            // Redirect the user to the sale index page with a success message
            return redirect()->route('sale.index')->with('success_message', 'Sale was successfully updated.');
        } else {
            // Handle the case where the update operation fails
            return redirect()->back()->with('error', 'Failed to update the Sale.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(sale $sale)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if(($sale->sale_products) AND $sale->sale_products->count()>0)
        {
            return redirect()->back()->with('errorMessage', 'Remove  products First!' );
        }

        $sale->delete();

        return to_route('sale.index',$sale)->with('success_message','Sale was successfully deleted!');
    }


    // Store A new customer 
    public function store_customer(Request $request,customer $customer)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
     
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|numeric',
            'address' => 'nullable|string|max:200', // Fix field name to lowercase
        ]);
        
        $customer=customer::create($validatedData);
    
        // Create a new sale instance with the validated data 
        $sale = new Sale;
        $sale->user_id = auth()->user()->id;
        $sale->customer_id	= $customer->id;
        $sale->status = 'empty';
        $sale->date = Carbon::now();
        
        // Save the sale to the database
        $sale->save();
    
        return redirect()->route('sale.show', $sale->id)->with('success_message', 'A New customer and Sale created successfully!');
    }



    // Store A new customer 
    public function save_sale(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
     
        $validatedData = $request->validate([
            'sale_id' => 'required',
            'status' => 'required',
        ]);
        
        // Remove null or empty values from the validated data
        $sale = sale::find($validatedData['sale_id']);
        if(($sale->sale_products) AND $sale->sale_products->count()>0)
        {
            $sale->status = $request->input('status');
            foreach($sale->sale_products as $saled_product)
            {
                $product = product::find($saled_product->product_id);
                if($product->quantity_available < $saled_product->quantity OR $product->quantity_available==0)
                {
                    return redirect()->back()->with('errorMessage', 'This quantity is not available * '.$product->name.' *' );
                }
                
                $product->quantity_available -= $saled_product->quantity;
                $product->save();
            }
            $sale->save();
            return redirect()->route('sale.index')->with('success_message', 'Sale Done successfully!');
        }
        else{
            return redirect()->back()->with('errorMessage', 'No product found!');
        }
    }


    // Store A new customer 
    public function cancel_sale(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_sales != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
     
        $validatedData = $request->validate([
            'sale_id' => 'required',
            'status' => 'required',
        ]);
        
        // Remove null or empty values from the validated data
        $sale = sale::find($validatedData['sale_id']);
        if(($sale->sale_products) AND $sale->sale_products->count()>0)
        {
            $sale->status = $request->input('status');
            foreach($sale->sale_products as $saled_product)
            {
                $product = product::find($saled_product->product_id);
                $product->quantity_available += $saled_product->quantity;
                $product->save();
            }
            $sale->save();
            return redirect()->route('sale.index')->with('success_message', 'Sale Returned successfully!');
        }
        else{
            return redirect()->back()->with('errorMessage', 'No product found!');
        }
    }




    /**
     * Reports
     */
    public function empty_sales(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->empty_sales != 'yes')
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

            $sale = Sale::where('status','empty')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $sale = Sale::where('status','empty')->get();
        }
        
        $report_type = 'empty';
        $sale = $sale->sortByDesc('date')->values();
        return view('sale.report', compact('sale', 'report_type', 'period'));
    }

    public function pending_sales(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->pending_sales != 'yes')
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

            $sale = Sale::where('status','pending')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $sale = Sale::where('status','pending')->get();
        }

        $report_type = 'pending';
        $sale = $sale->sortByDesc('date')->values();
        return view('sale.report', compact('sale', 'report_type', 'period'));
    }


    public function canceled_sales(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->canceled_sales != 'yes')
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

            $sale = Sale::where('status','canceled')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $sale = Sale::where('status','canceled')->get();
        }

        $report_type = 'canceled';
        $sale = $sale->sortByDesc('date')->values();
        return view('sale.report', compact('sale', 'report_type', 'period'));
    }


    public function done_sales(Request $request)
    {
        $period = collect();
        if(auth()->user()->role != 'admin' AND auth()->user()->done_sales != 'yes')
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

            $sale = Sale::where('status','done')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $sale = Sale::where('status','done')->get();
        }
        $report_type = 'done';
        $sale = $sale->sortByDesc('date')->values();
        return view('sale.report', compact('sale', 'report_type', 'period'));
    }


    public function trending_products_report(Request $request)
    {
        // Initialize sale collection
        $period = collect();
        $sale = collect();
        // Check user privileges
        if(auth()->user()->role != 'admin' AND auth()->user()->done_sales != 'yes')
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

            $sales = Sale::where('status','done')
                        ->where('date', '>=', $validatedData['start_date'])
                        ->where('date', '<=', $validatedData['end_date'])
                        ->get();
        }
        else
        {
            $sales = Sale::where('status','done')->get();
        }

        // Process each sale and its products
        foreach($sales as $saleData)
        {
            foreach($saleData->sale_products as $product)
            {
                $product_id = $product->product_id;

                // Check if the product already exists in the sale collection
                $existingProduct = $sale->firstWhere('product_id', $product_id);

                if ($existingProduct) {
                    // Update the quantity for the existing product
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount +=  $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $sale->push($product);
                } 

                // dd( $sale);

            }
        }

        $report_type = 'trending';
        // Return the view with sale data
        $sale = $sale->sortByDesc('frequency')->values();
        return view('sale.trending_products_report', [
                                                        'sale' => $sale,
                                                        'report_type' => $report_type,
                                                        'period' => $period
                                                    ]);
    }

    public function benefit_report()
    {
        // Check user privileges
        if(auth()->user()->role != 'admin' AND auth()->user()->done_sales != 'yes')
        {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.');
        }

        // Initialize sale collection
        $sale = collect();
        $purchase = collect();

        // Fetch sales with their products
        $sales = Sale::where('status', 'done')->get();
        $purchases = Purchase::where('status', 'done')->get();
        
        // Process each sale and its products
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

                    // $existingProduct->sold_prods_Purchase_amount += ;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $purchase->push($product);
                } 
            }
        }
        
        // Process each sale and its products
        foreach($sales as $saleData)
        {
            foreach($saleData->sale_products as $product)
            {
                $product_id = $product->product_id;

                // Check if the product already exists in the sale collection
                $existingProduct = $sale->firstWhere('product_id', $product_id);
                
                if ($existingProduct) {
                    // Update the quantity for the existing product
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount +=  $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $sale->push($product);
                } 
            }
        }


        foreach($purchase as $purchaseInfo)
        {
            $product_id = $purchaseInfo->product_id;
            $existingProduct = $sale->firstWhere('product_id', $product_id);

            if ($existingProduct) {
                $existingProduct->purchase_amount = $existingProduct->quantity*($purchaseInfo->amount/$purchaseInfo->quantity);
            }
        }

        // Return the view with purchase data
        $sale = $sale->map(function ($item) {
            $item->profit = $item->amount - $item->purchase_amount;
            return $item;
        });
        $sale = $sale->sortByDesc('profit')->values();
        return view('sale.benefit_report', [
                                                'sale' => $sale,
                                                'purchase' => $purchase
                                            ]);
    }


    public function benefit_report_by_date(Request $request)
    {
        // Check user privileges
        if(auth()->user()->role != 'admin' AND auth()->user()->done_sales != 'yes')
        {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.');
        }

        $validatedData = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);

        $period = collect();
        $period->start_date = $validatedData['start_date'];
        $period->end_date = $validatedData['end_date'];
        // Initialize sale collection
        $old_purchase = collect();
        $old_sale = collect();
        $sale = collect();
        $purchase = collect();

        
        // Fetch sales with their products
        $sales = Sale::where('status', 'done')
                     ->where('date', '>=', $validatedData['start_date'])
                     ->where('date', '<=', $validatedData['end_date'])
                     ->get();
        $purchases = Purchase::where('status', 'done')
                             ->where('date', '>=', $validatedData['start_date'])
                             ->where('date', '<=', $validatedData['end_date'])
                             ->get();

        $old_purchases = Purchase::where('status', 'done')
                             ->where('date', '<', $validatedData['start_date'])
                             ->get();

        $old_sales = Sale::where('status', 'done')
                     ->where('date', '<', $validatedData['start_date'])
                     ->get();
        
        // Process each old purchase and its products
        foreach($old_purchases as $old_purchaseData)
        {
            foreach($old_purchaseData->purchase_products as $product)
            {
                $product_id = $product->product_id;

                // Check if the product already exists in the purchase collection
                $existingProduct = $old_purchase->firstWhere('product_id', $product_id);

                if ($existingProduct) {
                    // Update the quantity for the existing product
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount +=  $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;

                    // $existingProduct->sold_prods_Purchase_amount += ;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $old_purchase->push($product);
                } 
            }
        }

        
        // Process each old sale and its products
        foreach($old_sales as $old_saleData)
        {
            foreach($old_saleData->sale_products as $product)
            {
                $product_id = $product->product_id;

                // Check if the product already exists in the sale collection
                $existingProduct = $old_sale->firstWhere('product_id', $product_id);
                
                if ($existingProduct) {
                    // Update the quantity for the existing product
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount +=  $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $old_sale->push($product);
                } 
            }
        }
        
        foreach($old_sale as $old_saleInfo)
        {
            $product_id = $old_saleInfo->product_id;
            $existingProduct = $old_purchase->firstWhere('product_id', $product_id);

            if ($existingProduct) {
                $existingProduct->amount -= (($existingProduct->amount/$existingProduct->quantity)*$old_saleInfo->quantity);
                $existingProduct->quantity -= $old_saleInfo->quantity;
            }
        }
        
        
        // Process each newly Purchase and its products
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

                    // $existingProduct->sold_prods_Purchase_amount += ;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $purchase->push($product);
                } 
            }
        }


        // Process each newly Purchase and its products
        foreach($old_purchase as $product)
        {
            $product_id = $product->product_id;
            // Check if the product already exists in the purchase collection
            $existingProduct = $purchase->firstWhere('product_id', $product_id);

            if ($existingProduct) {
                // Update the quantity for the existing product
                $existingProduct->quantity += $product->quantity;
                $existingProduct->amount +=  $product->amount;

                // $existingProduct->sold_prods_Purchase_amount += ;
            } else {
                // Add the new product to the collection
                $purchase->push($product);
            } 
        }
        
        // Process each new sale and its products
        foreach($sales as $saleData)
        {
            foreach($saleData->sale_products as $product)
            {
                $product_id = $product->product_id;

                // Check if the product already exists in the sale collection
                $existingProduct = $sale->firstWhere('product_id', $product_id);
                
                if ($existingProduct) {
                    // Update the quantity for the existing product
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount +=  $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    // Add the new product to the collection
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $sale->push($product);
                } 
            }
        }
        
        foreach($purchase as $purchaseInfo)
        {
            $product_id = $purchaseInfo->product_id;
            $existingProduct = $sale->firstWhere('product_id', $product_id);

            if ($existingProduct) {
                $existingProduct->purchase_amount = $existingProduct->quantity*($purchaseInfo->amount/$purchaseInfo->quantity);
            }
        }

        // Return the view with purchase data
        $sale = $sale->sortByDesc('amount')->values();
        return view('sale.benefit_report', [
                                                'sale'     => $sale,
                                                'purchase' => $purchase,
                                                'period'   => $period
                                            ]);
    }
    

    
    public function generateBill($saleId)
    {
        // Retrieve the sale with its related customer and sale products
        $sale = Sale::with(['customer', 'sale_products.product'])->findOrFail($saleId);

        // Check if the sale has any products associated with it
        if ($sale->sale_products->isEmpty()) {
            // Redirect back with an error message if there are no products
            return redirect()->back()->withErrors('The sale has no products associated with it. Unable to generate an empty bill.');
        }

        // Calculate the total amount
        $total = $sale->sale_products->sum(function($sale_product) {
            return $sale_product->quantity * $sale_product->unit_price;
        });

        // Load the Blade view and pass the data
        $pdf = PDF::loadView('pdf.sale_bill', compact('sale', 'total'));

        // Stream the PDF in the browser for preview
        return $pdf->stream('sale_bill_' . $saleId . '.pdf');
    }

    public function GenerateReport(Request $request)
    {
        // Check user privileges
        if (auth()->user()->role != 'admin' && auth()->user()->done_sales != 'yes') {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.');
        }

        $validatedData = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);

        $period = collect();
        $period->start_date = $validatedData['start_date'];
        $period->end_date = $validatedData['end_date'];

        // Initialize collections
        $old_purchase = collect();
        $old_sale = collect();
        $sale = collect();
        $purchase = collect();

        // Fetch sales and purchases within the specified date range
        $sales = Sale::where('status', 'done')
                     ->where('date', '>=', $validatedData['start_date'])
                     ->where('date', '<=', $validatedData['end_date'])
                     ->get();

        $purchases = Purchase::where('status', 'done')
                             ->where('date', '>=', $validatedData['start_date'])
                             ->where('date', '<=', $validatedData['end_date'])
                             ->get();

        $old_purchases = Purchase::where('status', 'done')
                             ->where('date', '<', $validatedData['start_date'])
                             ->get();

        $old_sales = Sale::where('status', 'done')
                     ->where('date', '<', $validatedData['start_date'])
                     ->get();

        // Process old purchases
        foreach ($old_purchases as $old_purchaseData) {
            foreach ($old_purchaseData->purchase_products as $product) {
                $product_id = $product->product_id;
                $existingProduct = $old_purchase->firstWhere('product_id', $product_id);

                if ($existingProduct) {
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount += $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $old_purchase->push($product);
                }
            }
        }

        // Process old sales
        foreach ($old_sales as $old_saleData) {
            foreach ($old_saleData->sale_products as $product) {
                $product_id = $product->product_id;
                $existingProduct = $old_sale->firstWhere('product_id', $product_id);

                if ($existingProduct) {
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount += $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $old_sale->push($product);
                }
            }
        }

        foreach ($old_sale as $old_saleInfo) {
            $product_id = $old_saleInfo->product_id;
            $existingProduct = $old_purchase->firstWhere('product_id', $product_id);

            if ($existingProduct) {
                $existingProduct->amount -= (($existingProduct->amount / $existingProduct->quantity) * $old_saleInfo->quantity);
                $existingProduct->quantity -= $old_saleInfo->quantity;
            }
        }

        // Process new purchases
        foreach ($purchases as $purchaseData) {
            foreach ($purchaseData->purchase_products as $product) {
                $product_id = $product->product_id;
                $existingProduct = $purchase->firstWhere('product_id', $product_id);

                if ($existingProduct) {
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount += $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $purchase->push($product);
                }
            }
        }

        foreach ($old_purchase as $product) {
            $product_id = $product->product_id;
            $existingProduct = $purchase->firstWhere('product_id', $product_id);

            if ($existingProduct) {
                $existingProduct->quantity += $product->quantity;
                $existingProduct->amount += $product->amount;
            } else {
                $purchase->push($product);
            }
        }

        // Process new sales
        foreach ($sales as $saleData) {
            foreach ($saleData->sale_products as $product) {
                $product_id = $product->product_id;
                $existingProduct = $sale->firstWhere('product_id', $product_id);

                if ($existingProduct) {
                    $existingProduct->quantity += $product->quantity;
                    $existingProduct->amount += $product->quantity * $product->unit_price;
                    $existingProduct->frequency += 1;
                } else {
                    $product->amount = $product->quantity * $product->unit_price;
                    $product->frequency = 1;
                    $sale->push($product);
                }
            }
        }

        foreach ($purchase as $purchaseInfo) {
            $product_id = $purchaseInfo->product_id;
            $existingProduct = $sale->firstWhere('product_id', $product_id);

            if ($existingProduct) {
                $existingProduct->purchase_amount = $existingProduct->quantity * ($purchaseInfo->amount / $purchaseInfo->quantity);
                $existingProduct->benefit = $existingProduct->amount - $existingProduct->purchase_amount;
            }
        }

        // Load product names and categories
        foreach ($sale as $item) {
            $product = Product::find($item->product_id);
            $item->product_name = $product->name;
            $item->category = $product->category->name;
        }

        // Sort sales by amount
        $sale = $sale->sortByDesc('amount')->values();

        // Check if there is any data to display
        if ($sale->isEmpty() && $purchase->isEmpty()) {
            return redirect()->back()->with('errorMessage', 'No data available for the selected period.');
        }

        // Generate the PDF
        $pdf = PDF::loadView('pdf.benefit_report', [
            'sale'     => $sale,
            'purchase' => $purchase,
            'period'   => $period
        ]);

        // Set the headers to open PDF inline
        return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="benefit_report.pdf"');
    }
    
    

}
