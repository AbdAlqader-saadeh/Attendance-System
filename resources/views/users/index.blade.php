@extends('layout.app')

@section('title' , __('app.title'))

@section('content')
<div class="col-12 xl:col-7">
    <div class="row d-flex align-items-center justify-content-start " style="min-height: 400px;">

        <div class="card mt-3 mb-3 m-2" style="width: 50rem; max-height: 300px;">
            <div class="card-body">
                <h5 class="card-title">{{__('app.employee_data')}}</h5>


            <div class="field grid align-items-center">
                <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.name')}}</label>
                <div class="col-10 d-inline">
                    <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user->name }}</label>
                </div>
            </div>
            <div class="field grid align-items-center">
                <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{ __('app.job_title') }}</label>
                <div class="col-10 d-inline">
                    <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user->job_title }}</label>
                </div>
            </div>
            <div class="field grid align-items-center">
                <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.email')}}</label>
                <div class="col-10 d-inline">
                    <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user->email }}</label>
                </div>
            </div>
            <div class="field grid align-items-center">
                <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.employee_type')}}</label>
                <div class="col-10 d-inline">
                    <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user->usertype?->name }}</label>
                </div>
            </div>
            <div class="field grid align-items-center">
                <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.shifttime')}}</label>
                <div class="col-10 d-inline">
                    <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $user->shifts->first()->start_time ?: 'No Shift Assigned' }} - {{ $user->shifts->first()->end_time ?: 'No Shift Assigned' }}</label>
                </div>
            </div>
            <div class="field grid align-items-center">
                <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.start_date')}}</label>
                <div class="col-10 d-inline">
                    <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $usershift->first()->from_date }}</label>
                </div>
            </div>
            <div class="field grid align-items-center">
                <label id="form:j_idt30" class="ui-outputlabel ui-widget col-2">{{__('app.end_date')}}</label>
                <div class="col-10 d-inline">
                    <label id="form:j_idt33" class="ui-outputlabel ui-widget">{{ $usershift->first()->to_date }}</label>
                </div>
            </div>

            @if(!$todayAttendance)
                <form action="{{ route('attendance.store') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-outline-dark">{{__('app.attendance_registration')}}</button>
                </form>
            @else
                <span class="badge bg-success">  {{__('app.attendance_statuse')}}</span>
            @endif

            </div>  
    </div>
</div>


<table class="table table-success table-striped ">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">{{__('app.date')}}</th>
            <th scope="col">{{__('app.in_time')}}</th>
            <th scope="col">{{__('app.out_time')}}</th>
            <th scope="col">{{__('app.logging_out')}}</th>
        </tr>
    </thead>
    <tbody>
            @foreach($userattendances as $userattendance)
            <tr>
                <th scope="row">{{ $userattendance->id }}</th>
                
                <td>{{ \Carbon\Carbon::parse($userattendance->in_datetime)->format('Y-m-d') }}</td>
                
                <td>{{ \Carbon\Carbon::parse($userattendance->in_datetime)->format('h:i A') }}</td>

                <td>
                        {{ $userattendance->out_datetime ? \Carbon\Carbon::parse($userattendance->out_datetime)->format('h:i A') : '--:--' }}
                </td>
                <td>
                @if(!$userattendance->out_datetime)
                    <form action="{{ route('attendance.update', $userattendance->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-outline-danger">{{__('app.logging_out')}}</button>
                    </form>
                @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection

