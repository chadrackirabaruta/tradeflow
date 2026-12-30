<?php

namespace App\Http\Controllers;
use App\Models\category;
use App\Models\supplier;;
use App\Models\user;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

use Illuminate\Support\Facades\Hash; // Add this import

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        if(auth()->user()->role != 'admin')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $user = User::all();
        return view('user.index', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role != 'admin')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        $user = new User(); // Create a new user instance or fetch it from your database 
        return view('user.create', compact('user'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(auth()->user()->role != 'admin')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'role' => 'string',
            'password' => 'required|string|min:8'
        ]);
        
        // Create a new User instance with the validated data and the image file path
        $user = new User;
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->password = $validatedData['password'];
        // Check if the 'role' field is set
        $user->role = $request->has('role')?$validatedData['role']:'user';
        
        $user->save();

        // Redirect the user to the User index page with a success message
        return redirect()->route('user.index')->with('success_message', 'User created successfully.');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        if(auth()->user()->role != 'admin')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        return view('user.show',['user'=>$user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        if(auth()->user()->role != 'admin')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        return view('user.edit', compact('user'));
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
            'name' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['nullable', 'string'], // Make password nullable to allow for no change
            'role' => ['nullable','string'] // Ensure role is required for consistency
        ]);

        // Check if the 'role' field is set
        $user->role = $request->has('role') ? $validatedData['role'] : 'user';

        // Update the user with the validated data except the password
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];

        // If password is present in the request, hash it and update the password field
        if (!empty($validatedData['password'])) {
            $user->password = Hash::make($validatedData['password']);
        }

        // Save the user instance
        if ($user->save()) {
            // Redirect the user to the user index page with a success message
            return redirect()->route('user.index')->with('success_message', 'User was successfully updated.');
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
        if(auth()->user()->role != 'admin')
        {
            // Are you admin? 
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }

        if($user->sales AND $user->sales->count()>0 )
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This user has done some sales in the system!' );
        }

        if($user->purchases AND $user->purchases->count()>0 )
        {
            return redirect()->back()->with('errorMessage', 'This action can not be done As This user has done some purchases in the system!' );
        }
        
        $user->delete();

        return to_route('user.index',$user)->with('success_message','User was successfully deleted ');
    }




    

}
