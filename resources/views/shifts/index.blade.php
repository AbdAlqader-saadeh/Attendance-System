@extends('layout.app')

@section('title' , __('app.shifts'))

@section('content')
    <hr>
    <div class="d-flex justify-content-between align-items-center px-2">
        <h3 class="fw-bold text-dark m-0">{{ __('app.shifts') }}</h3>
        
        <a href="{{ route('shifts.create') }}" class="btn text-white shadow-sm d-flex align-items-center gap-2" style="background-color: #b32424;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.5 4.5a.5.5 0 0 0-1 0v3h-3a.5.5 0 0 0 0 1h3v3a.5.5 0 0 0 1 0v3h3a.5.5 0 0 0 0-1h-3z"/>
            </svg>
            {{ __('app.create_shift') }}
        </a>
    </div>
    <hr>
    <table class="table text-center">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('app.start_time') }} </th>
                <th scope="col">{{ __('app.end_time') }}</th>
                <th scope="col">{{ __('app.createdat') }}</th>
                <th scope="col">{{ __('app.updatedat') }}</th>
                <th scope="col">{{ __('app.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($shifts as $shift)
                <tr>
                    <th scope="row">{{ $shift->id }}</th>
                    <td>{{ $shift->start_time }}</td>
                    <td>{{ $shift->end_time }}</td>
                    <td>{{ $shift->created_at }}</td>
                    <td>{{ $shift->updated_at}}</td>
                    @if (Gate::allows('is_hr' , Auth::user()))
                        <td>
                            <a href="{{ route('shifts.edit' , $shift->id)}}" class="btn btn-success d-inline">{{ __('app.edit') }}</a>

                            <form action="{{ route('shifts.destroy' , $shift->id)}}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                @csrf
                                @method('delete')

                                <button type="submit" class="btn btn-danger">{{ __('app.destroy') }}</button>
                            </form>
                            
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-satrt m-2  text-dark mt-5">
        <hr>
        <h3 >{{ __('app.employeeshifts') }}</h3>
        <hr >
    </div>

        <table class="table text-center">
        <thead>
            <tr>
                <th scope="col">{{ __('app.employee') }} </th>
                <th scope="col">{{ __('app.shifttime') }} </th>
                <th scope="col">{{ __('app.start_date') }}</th>
                <th scope="col">{{ __('app.end_date') }}</th>
                <th scope="col">{{ __('app.updatedat') }}</th>
                <th scope="col">{{ __('app.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users_shifts as $user_shift)
                <tr>
                    <th scope="row">{{ $user_shift->user->email ?? "User Undefined" }}</th>
                    <td>{{ $user_shift->shift->start_time ?? "No Start Time" }} - {{ $user_shift->shift->end_time ?? "No End Time" }}</td>
                    <td>{{ $user_shift->from_date }}</td>
                    <td>{{ $user_shift->to_date }}</td>
                    <td>{{ $user_shift->updated_at}}</td>

                    <td>
                        <a href="{{ route('shifts.change' , $user_shift->id)}}"  class="btn btn-success d-inline">{{ __('app.changeshift') }}</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection


