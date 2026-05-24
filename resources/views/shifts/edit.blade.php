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
    <form class="form-control bg-body-light w-50" action="{{ route('shifts.update' , $shift->id) }}"  method="POST">
        @csrf
        @method('PUT')
        <div class="d-flex flex-column align-items-center text-center py-4">
            <h4 class="fw-bold">
                {{  __('app.title_edit_shift') }}
            </h4>
            </div>
            <br>
            <p> {{ __('app.description_edit_shift') }}</p>

    
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">{{ __('app.start_date') }}</label>
                <input type="time" value="{{ old('start_time') }}" name="start_time" class="form-control" id="exampleInputPassword1">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">{{ __('app.end_date') }}</label>
                <input type="time" name="end_time" value="{{ old('end_time') }}" class="form-control " id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>

            <button type="submit" class="btn btn-primary">{{ __('app.editsubmit')}}</button>
    </form>
</div>
@endsection
