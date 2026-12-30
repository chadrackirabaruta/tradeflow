<?php

namespace App\Http\Controllers;

use App\Models\customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        $customer = Customer::all();
        return view('customer.index', compact('customer'));
    }



 /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        $customer = Customer::all();
        return view('customer.create',compact('customer'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, customer $customer)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|numeric',
            'address' => 'nullable|string|max:200', // Fix field name to lowercase
        ]);
        
        $customer =new customer();
        $customer->first_name = $validatedData['first_name'];
        $customer->last_name = $validatedData['last_name'];
        $customer->email = $validatedData['email'];
        $customer->phone = $validatedData['phone'];
        $customer->address = $validatedData['address'];
        $customer->save();

        return redirect()->route('customer.index')
            ->with('success_message', 'Customer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(customer $customer)
    { 
        if(auth()->user()->role != 'admin' AND auth()->user()->read_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(customer $customer)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, customer $customer)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $validatedData = $request->validate([
            'customer_id' => 'required',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|numeric',
            'address' => 'nullable|string|max:200', // Fix field name to lowercase
        ]);

        $customer = customer::find($validatedData['customer_id']);
        $customer->first_name = $request->input('first_name');
        $customer->last_name = $request->input('last_name');
        $customer->email = $request->input('email');
        $customer->phone = $request->input('phone');
        $customer->address = $request->input('address');
        $customer->save();

        return redirect()->route('customer.index')
            ->with('success_message', 'Customer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(customer $customer)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_customers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if(($customer->sales) AND $customer->sales->count()>0)
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This Customer has dependant sales in the system!' );
        }
        
        $customer->delete();

        return redirect()->route('customer.index')
            ->with('success_message', 'Customer deleted successfully.');
    }
}
