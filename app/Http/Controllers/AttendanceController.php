<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AttendanceController extends Controller
{
    public static function index()
    {
        return redirect()->back();
    }
    
    public static function create()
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

    public static function destroy($id)
    {
        return redirect()->back();
    }

    public static function store()
    {
        $user = User::FindOrFail(Auth::user()->id);

        Attendance::create([
            'user_id' => Auth::user()->id,
            'shift_id' => $user->shifts->first()->id,
            'in_datetime' => now(),
            'out_datetime' => null,
        ]);

        return redirect()->back();
    }

    public static function update($Id)
    {
        $CurrentAttendance = Attendance::FindOrFail($Id);

    if ($CurrentAttendance) {
        $CurrentAttendance->update([
            'out_datetime' => now()
    ]);
}

        return redirect()->back();
    }
}
