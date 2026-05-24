@extends('layout.app')

@section('title' , __('app.updatetitle'))

@section('content')
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
<div class="d-flex flex-column align-items-center mt-5">
    <form class="form-control bg-body-light w-50  " action="{{ route('users.update' , $Employee->id) }}"  method="POST">
        @csrf
        @method('PUT')
        <div class="d-flex flex-column align-items-center text-center py-4">
            <h4 class="fw-bold">
                {{  __('app.edititle') }}
            </h4>
            </div>
            <br>
            <p> {{ __('app.editdescription') }}</p>

    
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label"> {{ __('app.name') }}</label>
                <input type="text" value="{{ old('name') }}" name="name" class="form-control" id="exampleInputPassword1">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label"> {{ __('app.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control " id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label"> {{ __('app.password') }}</label>
                <input type="password" value="{{ old('password') }}" name="password" class="form-control" id="exampleInputPassword1">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label"> {{ __('app.job_title') }}</label>
                <input type="text" value="{{ old('job_title') }}" name="job_title" class="form-control" id="exampleInputPassword1">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">{{ __('app.UserType') }}</label>
                <select class="form-control" name="UserType" id="exampleInputPassword1">
                    @foreach($UserTypes as $UserType)
                        <option value="{{ $UserType->id}}">{{ $UserType->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">{{ __('app.EmployeeStatus') }}</label>
                <select class="form-control" name="Active" id="exampleInputPassword1">
                        <option value="1">Active</option>
                        <option value="0">Not Active</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('app.editsubmit')}}</button>
    </form>
</div>
@endsection
