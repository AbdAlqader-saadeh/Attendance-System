@extends('layout.app')

@section('title' , __('app.changeshift'))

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
    <form class="form-control bg-body-light w-50" action="{{ route('shifts.changeshift' , $user_shift->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="d-flex flex-column align-items-center text-center py-4">
            <h4 class="fw-bold">
                {{  __('app.changeshift') }}
            </h4>
            </div>
            <br>
            <div class="form-control mt-3 border-secondary">
                <h5 class="card-title">{{__('app.employee_data')}}</h5>
                <!-- <hr class="w-50"> -->
                <div class="field grid align-items-center mt-4">
                    <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2 ">{{__('app.name')}}</label>
                    <div class="col-10 d-inline">
                        <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user_shift->user?->name }}</label>
                    </div>
                </div>
                <div class="field grid align-items-center mt-1">
                    <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.email')}}</label>
                    <div class="col-10 d-inline">
                        <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user_shift->user?->email }}</label>
                    </div>
                </div>
                <div class="field grid align-items-center mt-3">
                    <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.shifttime')}}</label>
                    <div class="col-10 d-inline">
                        <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user_shift->shift?->start_time }} - {{ $user_shift->shift?->end_time }} </label>
                    </div>
                </div>

            </div>
            <p class="mt-3"> {{ __('app.editdescription') }}</p>


            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">{{ __('app.shifttime') }} </label>
                <select class="form-control" name="shift_id" id="exampleInputPassword1">
                    @foreach($shifts as $shift)
                        <option value="{{ $shift->id}}">{{ $shift->start_time}} - {{ $shift->end_time }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">{{ __('app.editsubmit')}}</button>
    </form>
</div>
@endsection
