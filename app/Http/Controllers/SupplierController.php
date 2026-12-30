<?php

namespace App\Http\Controllers;

use App\Models\supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        if(auth()->user()->role != 'admin' AND auth()->user()->read_suppliers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $supplier = Supplier::all();
        return view('supplier.index', compact('supplier'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_suppliers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        $supplier =new supplier();
        return view('supplier.create',compact('supplier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,supplier $supplier)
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
        return redirect()->route('supplier.index')->with('success_message', 'Supplier created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(supplier $supplier)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_suppliers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('supplier.show', compact('supplier'));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(supplier $supplier)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_suppliers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, supplier $supplier)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_suppliers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'nullable|email|unique:suppliers,email,' . $supplier->id,
            'phone'      => 'nullable|numeric',
            'address'    => 'nullable|string|max:200',
        ]);

        $supplier->update($validatedData);

        return redirect()->route('supplier.index')->with('success_message', 'Supplier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(supplier $supplier)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_suppliers != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if($supplier->products AND $supplier->products->count()>0 )
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This Supplier has dependant products in the system!' );
        }

        if($supplier->purchases AND $supplier->purchases->count()>0 )
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This Supplier has dependant purchases in the system!' );
        }

       $supplier->delete();

       return redirect()->route('supplier.index')->with('success_message', 'Supplier was successfully deleted.');
}
}

