@extends('layout.app')

@section('title', __('app.changeshift'))

@section('content')
<div class="container d-flex flex-column align-items-center mt-5">
    
    @if (session('status'))
        <div class="alert alert-success w-50">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger w-50">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-control bg-body-light w-50 p-4 shadow-sm" action="{{ route('Auth.updatepassword', $Employee->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="text-center py-2">
            <h4 class="fw-bold text-dark">{{ __('app.change_password') }}</h4>
        </div>
        
        <div class="card p-3 my-3 border-secondary bg-light">
            <h5 class="card-title fw-bold text-muted mb-3">{{ __('app.employee_data') }}</h5>
            
            <div class="row mb-2">
                <div class="col-3 fw-semibold">{{ __('app.name') }}:</div>
                <div class="col-9 text-dark">{{ $Employee->name }}</div>
            </div>
            
            <div class="row mb-2">
                <div class="col-3 fw-semibold">{{ __('app.email') }}:</div>
                <div class="col-9 text-dark">{{ $Employee->email }}</div>
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">{{ __('app.password') }}</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        
        <div class="mb-3">
            <label for="confirmpassword" class="form-label fw-semibold">{{ __('app.confirmpassword') }}</label>
            <input type="password" name="confirmpassword" class="form-control" id="confirmpassword" required>
        </div>

        <button type="submit" class="btn btn-danger w-100 fw-bold mt-2">{{ __('app.editsubmit') }}</button>
    </form>
</div>
@endsection