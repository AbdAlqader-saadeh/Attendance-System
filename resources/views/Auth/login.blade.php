@extends('layout.app')

@section('title' , __('app.logtitle'))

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
    <form class="form-control bg-body-tertiary w-50  " action="{{ route('Auth.loginprocess') }}"  method="POST">
        @csrf
        <div class="d-flex flex-column align-items-center text-center py-4">
            <h4 class="fw-bold">
            {{  __('app.logintitle') }}
            </h4>
            </div>
            <br>
            <p> {{ __('app.EmailInstructions') }}</p>

        <div class="mb-3">

        <label for="exampleInputEmail1" class="form-label"> {{ __('app.email') }}</label>
        <input type="text" name="email" value="{{ old('email') }}" class="form-control " id="exampleInputEmail1" aria-describedby="emailHelp">
    </div>
    <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label"> {{ __('app.password') }}</label>
        <input type="password" value="{{ old('password') }}" name="password" class="form-control" id="exampleInputPassword1">
    </div>
    <button type="submit" class="btn btn-primary">{{ __('app.submit')}}</button>
    <hr>

    <a href="{{ route('Auth.register') }}" class="mt-3 " >{{ __('app.forgot_passwrod')}}</a>
    </form>
</div>
@endsection
