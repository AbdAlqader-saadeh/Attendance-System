<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use App\Models\user_shifts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\user_types;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public static function index()
    {
        $user = User::FindOrFail(Auth::user()->id);
        $userattendances = Attendance::where('user_id' , Auth::user()->id)->get();
        $usershift = user_shifts::where('user_id' , Auth::user()->id)->get();
        $users = User::get();
        $user = Auth::user();

        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('in_datetime', now()->toDateString())
            ->first();

        return view('users.index' , ['user' => $user , 'userattendances' => $userattendances , 'usershift' => $usershift , 'todayAttendance' => $todayAttendance , 'users' => $users]);
    }

    public static function create()
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            $UserTypes = user_types::get();

            return view('users.create' , ['UserTypes' => $UserTypes]);
        }
        else
            return redirect()->back();

    }

    public static function store(Request $request)
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'job_title' => $request->job_title,
                'UserType' => $request->UserType,
                'Active' => $request->Active,
            ]);

            return to_route('users.show' , 1);
        }
        else
            return redirect()->back();
    }
    
    public static function activestatuse(Request $request ,$id)
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            $Employee = User::FindOrFail($id);

            $Employee->update([
                'Active' => $request->Active,
            ]);

            return to_route('users.show' , $id);
        }
        else
            return redirect()->back();
    }

    public static function show($id)
    {
        if (Gate::allows('is_hr' , Auth::user()) || Gate::allows('is_manager' , Auth::user()))
        {
            $Employees = User::get();

            return view('users.show' , ['Employees' => $Employees]);
        }
        else
            return redirect()->back();
    }
    
    public static function edit($id)
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            $Employee = User::FindOrFail($id);
            $UserTypes = user_types::get();

            return view('users.edit' , ['Employee' => $Employee , 'UserTypes' => $UserTypes]);
        }
        else
            return redirect()->back();
    }

    public static function update(Request $request , $id)
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            $Employee = User::FindOrFail($id);

            $Employee->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'job_title' => $request->job_title,
                'UserType' => $request->UserType,
                'Active' => $request->Active,
            ]);

            return to_route('users.show' , $id);
        }
        else
            return redirect()->back();
    }
    public static function destroy($id)
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            $user = User::FindOrFail($id);

            $user->delete();
            return redirect()->back();
        }        
        else
            return redirect()->back();
    }
}
