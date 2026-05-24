@extends('layout.app')

@section('title' , __('app.find_account'))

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
    <form class="form-control bg-body-tertiary w-50" action="{{ route('Auth.processForm') }}"  method="POST">
        @csrf
        <div class="d-flex flex-column align-items-center text-center py-4">
            <h4 class="fw-bold">
                {{ __('app.find_account') }}
            </h4>
        </div>
        <br>
        <p>{{ __('app.find_description') }}</p>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">{{ __('app.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" require class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>

        <button type="submit" class="btn btn-primary">{{ __('app.find_continue') }}</button>
        <hr>
        <a href="{{ route('index') }}" class="mt-3">{{ __('app.back_to_login') }}</a>
    </form>
</div>
@endsection
