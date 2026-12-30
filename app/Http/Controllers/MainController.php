<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class MainController extends Controller
{
    private function check_is_admin()
    {
        return auth()->user()->role == 'admin'?'true':'false';
    }

    public function index()
    {
        return redirect()->route('dashboard.index');
    }

    public function search(Request $request)
    {
        // Get the search parameters from the form
        $keyword = $request->input('keyword');

        // Query the activities based on the search criteria
        $activities = activity::where('activity_status', 'active')
            ->where('activity_date', '>=', now())
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('activity_title', 'like', '%' . $keyword . '%')
                        ->orWhere('activity_description', 'like', '%' . $keyword . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

            return view('pages.activities',[
                                        'activities' => $activities
                                    ]);
    }

    public function activities()
    {
         //
         $activities = activity::where('activity_status', 'active')
                    ->where('activity_date', '>=', now())
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);

            return view('pages.activities',[
                                        'activities' => $activities
                                    ]);
    }

    public function signin()
    {
        return view('pages.signin');
    }

    public function signup()
    {
        return view('pages.signup');
    }

    public function setting()
    {
        if($this->check_is_admin() == 'false')
        {
            return redirect()->back()->with('errorMessage', 'You do not have the necessary privileges to perform this action.' );
        }
        return view('pages.app_settings.setting');
    }

}
