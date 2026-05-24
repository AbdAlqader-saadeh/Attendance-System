<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\shift;
use App\Models\User;
use App\Models\user_shifts;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class ShiftController extends Controller
{
    public static function index()
    {
        if (Gate::allows('is_hr' , Auth::user()) || Gate::allows('is_manager' , Auth::user()))
        {
        $shifts = shift::get();
        $users_shifts = user_shifts::get();

        return view('shifts.index', ['shifts' => $shifts , 'users_shifts' => $users_shifts]);
        }
        else
            return redirect()->back();
    }

    public static function change($id)
    {
        if (Gate::allows('is_hr' , Auth::user()) || Gate::allows('is_manager' , Auth::user()))
        {
            $user_shift = user_shifts::FindOrFail($id);

            $shifts = shift::get();
            $users_shifts = user_shifts::get();

            return view('shifts.change', ['user_shift' => $user_shift , 'shifts' => $shifts]);
        }
        else
            return redirect()->back();
    }

    public static function changeshift(Request $request , $id)
    {
        $user_shift = user_shifts::FindOrFail($id);

        $user_shift->update([
            'shift_id' => $request->shift_id,
        ]);

        return to_route('shifts.index');
    }

    public static function create()
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            return view('shifts.create');
        }
        else
            return redirect()->back();
    }

    public static function store(Request $request)
    {
        shift::create([
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return to_route('shifts.index');
    }
    
    public static function show($id)
    {
        return redirect()->back();
    }


    public static function edit($id)
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            $shift = shift::FindOrFail($id);
        
            return view('shifts.edit' , ['shift' => $shift]);
        }
        else
            return redirect()->back();
    }

    public static function update(Request $request , $id)
    {
        $shift = shift::FindOrFail($id);

        $shift->update([
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return to_route('shifts.index');
    }
    
    public static function destroy($id)
    {
        if (Gate::allows('is_hr' , Auth::user()))
        {
            $shift = shift::FindOrFail($id);

            $shift->delete();
            return redirect()->back();
        }
        else
            return redirect()->back();
    }
}
