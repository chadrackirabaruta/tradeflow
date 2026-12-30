<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_categories != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        $category = Category::all();
        return view('category.index', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_categories != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        $category =new category();
        return view("category.create", compact("category"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->create_categories != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
          
           
        ]);

        category::create($validatedData);

        return redirect()->route('category.index')->with('success_message', 'category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->read_categories != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('category.show',['category'=>$category]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_categories != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->update_categories != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        $data=$request->validate([

            'name'=>['required','string'],
            'description'=>['required','string'],
           // Add validation rules for the image
        ]);

      
        $category->update($data);
        return redirect()->route('category.index')->with('success_message', 'category was successfully updated.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        if(auth()->user()->role != 'admin' AND auth()->user()->delete_categories != 'yes')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        if($category->products AND $category->products->count()>0 )
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This Category has dependant products in the system!' );
        }
        $category->delete();

        return to_route('category.index',$category)->with('success_message','category wassuccessfully deleted ');
    }
}
