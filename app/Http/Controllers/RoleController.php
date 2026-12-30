<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\supplier;;
use App\Models\User;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

use Illuminate\Support\Facades\Hash; // Add this import

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        // if(auth()->user()->role != 'admin')
        // {
        //     // Are you admin? 
        //     return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        // }

        // $user = User::all();
        // return view('user.index', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // if(auth()->user()->role != 'admin')
        // {
        //     // Are you admin? 
        //     return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        // }

        // $user = new User(); // Create a new user instance or fetch it from your database 
        // return view('user.create', compact('user'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // if(auth()->user()->role != 'admin')
        // {
        //     // Are you admin? 
        //     return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        // }

        // // Validate the incoming request data
        // $validatedData = $request->validate([
        //     'name' => 'required|string',
        //     'email' => 'required|email|unique:users,email',
        //     'role' => 'string',
        //     'password' => 'required|string|min:8'
        // ]);
        
        // // Create a new User instance with the validated data and the image file path
        // $user = new User;
        // $user->name = $validatedData['name'];
        // $user->email = $validatedData['email'];
        // $user->password = $validatedData['password'];
        // // Check if the 'role' field is set
        // $user->role = $request->has('role')?$validatedData['role']:'user';
        
        // $user->save();

        // // Redirect the user to the User index page with a success message
        // return redirect()->route('user.index')->with('success_message', 'User created successfully.');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // if(auth()->user()->role != 'admin')
        // {
        //     // Are you admin? 
        //     return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        // }

        // return view('user.show',['user'=>$user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // if(auth()->user()->role != 'admin')
        // {
        //     // Are you admin? 
        //     return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        // }

        // return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        if(auth()->user()->role != 'admin')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'user_id' => ['required'],
            'create_purchases'  => ['nullable', 'string'], 
            'read_purchases'    => ['nullable', 'string'], 
            'update_purchases'  => ['nullable', 'string'], 
            'delete_purchases'  => ['nullable', 'string'], 
            'purchasedashboard'  => ['nullable', 'string'], 

            'create_products'  => ['nullable', 'string'], 
            'read_products'    => ['nullable', 'string'], 
            'update_products'  => ['nullable', 'string'],
            'productdashboard'  => ['nullable', 'string'], 

            'create_sales'     => ['nullable', 'string'], 
            'read_sales'       => ['nullable', 'string'], 
            'update_sales'     => ['nullable', 'string'],
            'delete_sales'     => ['nullable', 'string'], 
            'salesdashboard'  => ['nullable', 'string'], 

            'create_suppliers' => ['nullable', 'string'], 
            'read_suppliers'   => ['nullable', 'string'], 
            'update_suppliers' => ['nullable', 'string'],
            'delete_suppliers' => ['nullable', 'string'],
            'suppliersdashboard'  => ['nullable', 'string'], 
            
            'create_customers' => ['nullable', 'string'], 
            'read_customers'   => ['nullable', 'string'], 
            'update_customers' => ['nullable', 'string'],
            'delete_customers' => ['nullable', 'string'],
            'customersdashboard'  => ['nullable', 'string'], 
            
            'empty_sales'      => ['nullable', 'string'], 
            'pending_sales'    => ['nullable', 'string'], 
            'canceled_sales'   => ['nullable', 'string'],
            'done_sales'       => ['nullable', 'string'],

            'empty_purchases'   => ['nullable', 'string'], 
            'pending_purchases' => ['nullable', 'string'], 
            'canceled_purchases'=> ['nullable', 'string'],
            'done_purchases'    => ['nullable', 'string'],

            'stock_report'    => ['nullable', 'string'],
            'revenuedashboard'    => ['nullable', 'string'],
           
        ]);

        $user = User::find($validatedData['user_id']);

        // Check if the 'role' field is set
        $user->empty_sales = $request->has('empty_sales') ? 'yes' : '';
        $user->pending_sales  = $request->has('pending_sales')   ? 'yes' : '';
        $user->canceled_sales = $request->has('canceled_sales') ? 'yes' : '';
        $user->done_sales = $request->has('done_sales') ? 'yes' : '';

        $user->empty_purchases = $request->has('empty_purchases') ? 'yes' : '';
        $user->pending_purchases  = $request->has('pending_purchases')   ? 'yes' : '';
        $user->canceled_purchases = $request->has('canceled_purchases') ? 'yes' : '';
        $user->done_purchases = $request->has('done_purchases') ? 'yes' : '';
        $user->purchasedashboard = $request->has('purchasedashboard') ? 'yes' : '';

        $user->create_purchases = $request->has('create_purchases') ? 'yes' : '';
        $user->read_purchases  = $request->has('read_purchases')   ? 'yes' : '';
        $user->update_purchases = $request->has('update_purchases') ? 'yes' : '';
        $user->delete_purchases = $request->has('delete_purchases') ? 'yes' : '';

        $user->create_sales = $request->has('create_sales') ? 'yes' : '';
        $user->read_sales   = $request->has('read_sales')   ? 'yes' : '';
        $user->update_sales = $request->has('update_sales') ? 'yes' : '';
        $user->delete_sales = $request->has('delete_sales') ? 'yes' : '';
        $user->salesdashboard = $request->has('salesdashboard') ? 'yes' : '';

        $user->create_products = $request->has('create_products') ? 'yes' : '';
        $user->read_products   = $request->has('read_products')   ? 'yes' : '';
        $user->update_products = $request->has('update_products') ? 'yes' : '';
        $user->delete_products = $request->has('delete_products') ? 'yes' : '';
        $user->productdashboard = $request->has('productdashboard') ? 'yes' : '';

        $user->create_categories = $request->has('create_categories') ? 'yes' : '';
        $user->read_categories   = $request->has('read_categories')   ? 'yes' : '';
        $user->update_categories = $request->has('update_categories') ? 'yes' : '';
        $user->delete_categories = $request->has('delete_categories') ? 'yes' : '';

        $user->create_suppliers = $request->has('create_suppliers') ? 'yes' : '';
        $user->read_suppliers   = $request->has('read_suppliers')   ? 'yes' : '';
        $user->update_suppliers = $request->has('update_suppliers') ? 'yes' : '';
        $user->delete_suppliers = $request->has('delete_suppliers') ? 'yes' : '';   
        $user->suppliersdashboard = $request->has('suppliersdashboard') ? 'yes' : '';

        $user->create_customers = $request->has('create_customers') ? 'yes' : '';
        $user->read_customers   = $request->has('read_customers')   ? 'yes' : '';
        $user->update_customers = $request->has('update_customers') ? 'yes' : '';
        $user->delete_customers = $request->has('delete_customers') ? 'yes' : '';
        $user->customersdashboard = $request->has('customersdashboard') ? 'yes' : '';

        $user->stock_report = $request->has('stock_report') ? 'yes' : '';
        $user->revenuedashboard = $request->has('revenuedashboard') ? 'yes' : '';
     
      
 
   

        // dd($user);

        // Save the user instance
        if ($user->save()) {
            // Redirect the user to the user index page with a success message
            return redirect()->back()->with('success_message', 'User was successfully updated.');
        } else {
            // Handle the case where the update operation fails
            return redirect()->back()->with('errorMessage', 'Failed to update the user.');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // if(auth()->user()->role != 'admin')
        // {
        //     // Are you admin? 
        //     return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        // }

        // $user->delete();

        // return to_route('user.index',$user)->with('success_message','User was successfully deleted ');
    }
}
