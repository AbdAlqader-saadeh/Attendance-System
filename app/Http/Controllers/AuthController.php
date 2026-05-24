<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public static function index()
    {
        if (Auth::check())
        {
            return to_route('users.index');
        }

        return view('Auth.login');
    }

    public static function create()
    {
        return redirect()->back();
    }

    public static function store()
    {
        return redirect()->back();
    }
    
    public static function show($id)
    {
        return redirect()->back();
    }


    public static function edit($id)
    {
        return redirect()->back();
    }
    public static function update($id)
    {
        return redirect()->back();
    }
    public static function destroy($id)
    {
        return redirect()->back();
    }


    public static function register()
    {
        return view('Auth.register');
    }

    public static function loginprocess(Request $request)
    {
        request()->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        $credential = $request->only('email' , 'password');
        if (Auth::attempt($credential))
        {           
            // $user = User::findOrFail($request->id);

            return to_route('users.index');
        }

        return back()->withInput()->with('status' , 'Invalid credential');
    }

    public static function processForm(Request $request)
    {
        request()->validate([
            'email' => ['required' , 'max:255' , 'string', 'email' , 'exists:users,email'],
        ]);

        $Employee = User::where('email', $request->email)->firstOrFail();

        return to_route('Auth.changepassword' ,$Employee->id );
    }

    public function changepassword($id)
    {
        $Employee = User::findOrFail($id);
        
        return view('Auth.change', compact('Employee'));
    }

    public function updatepassword(Request $request, $id)
    {

        $request->validate([
            'password' => ['required', 'string', 'min:5', 'same:confirmpassword'],
            'confirmpassword' => ['required'],
        ]);

        $Employee = User::findOrFail($id);

        $Employee->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect('/')->with('status', 'Change password Successfully!');
    }
    public function change(Request $request)
    {
        $lang = $request->locale;

        if (in_array($lang, ['en', 'ar'])) {
            session()->put('locale', $lang);
            app()->setLocale($lang);
        }
        
        return redirect()->back();
    }


    public static function logout()
    {
        Session::flush();
        Auth::logout();

        return redirect('/')->with('status' , 'logout Successful');
    }
}
