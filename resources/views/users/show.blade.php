@extends('layout.app')

@section('title' , __('app.showtitle'))

@section('content')
    <hr>
    <table class="table text-center">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('app.name') }}</th>
                <th scope="col">{{ __('app.email') }}</th>
                <th scope="col">{{ __('app.createdat') }}</th>
                <th scope="col">{{ __('app.updatedat') }}</th>
                <th scope="col">{{ __('app.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Employees as $Employee)
                <tr>
                    <th scope="row">{{ $Employee->id }}</th>
                    <td>{{ $Employee->name }}</td>
                    <td>{{ $Employee->email }}</td>
                    <td>{{ $Employee->created_at }}</td>
                    <td>{{ $Employee->updated_at}}</td>
                    @if (Gate::allows('is_hr' , Auth::user()))
                        <td>
                            <a href="{{ route('users.edit' , $Employee->id)}}" class="btn btn-success d-inline">{{ __('app.edit') }}</a>

                            <form action="{{ route('users.destroy' , $Employee->id)}}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                @csrf
                                @method('delete')

                                <button type="submit" class="btn btn-danger">{{ __('app.destroy') }}</button>
                            </form>
                            
                            <form name="Active" action="{{ route('users.activestatuse' , $Employee->id) }}" class="d-inline" method="POST">
                                @csrf
                                @method('PATCH')
                                <button value="{{ $Employee->Active == true ? 0 : 1 }}" name="Active" type="submit" class="btn {{ $Employee->Active == true ? 'btn-dark' : 'btn-info' }} d-inline">{{ $Employee->Active == true ? __('app.disable') : __('app.enable')}}</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection


