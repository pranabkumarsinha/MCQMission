@extends('layouts.attendance')
@section('css')
    <style>
        .headerDiv {
            width: 100%;
            color: red;
            margin: 0 auto;
            font-size: 30px;
            height: auto;
            padding: 10px;
            text-align: center;
            border: 2px solid green;
        }

        .centerDiv {
            width: 100%;
            height: auto;
            margin: 0 auto;
            background-color: lightgray;
            color: black;
            font-size: 16px;
            padding: 10px;
            border: 5px solid green;
            text-align: left;
        }

        body {
            font-family: 'Times New Roman';
        }
    </style>
@stop
@section('content')
    <main class="login-form">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">Register your Attendance</div>
                        @if ($message = Session::get('message'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif
                        <div class="card-body">

                            <form action="{{ route('attendance.post_register') }}" method="POST">
                                @csrf
                                <div class="form-group row">
                                    <label for="name" class="col-md-4 col-form-label text-md-right">Name</label>
                                    <div class="col-md-6">
                                        <input type="text" id="name" class="form-control" name="name">
                                        @if ($errors->has('name'))
                                            <span class="text-danger">{{ $errors->first('name') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="roll_no" class="col-md-4 col-form-label text-md-right">Roll
                                        Number</label>
                                    <div class="col-md-6">
                                        <input type="text" id="roll_no" class="form-control" name="roll_no">
                                        @if ($errors->has('roll_no'))
                                            <span class="text-danger">{{ $errors->first('roll_no') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email_address" class="col-md-4 col-form-label text-md-right">E-Mail
                                        Address</label>
                                    <div class="col-md-6">
                                        <input type="text" id="email_address" class="form-control" name="email">
                                        @if ($errors->has('email'))
                                            <span class="text-danger">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email_address" class="col-md-4 col-form-label text-md-right">Subject
                                        Name</label>
                                    <div class="col-md-6">
                                        <select class="form-control" name="subject_code">
                                            <option value="">Select</option>
                                            @foreach ($subjects as $subject)
                                                <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email_address" class="col-md-4 col-form-label text-md-right">Date
                                        (d-m-Y)</label>
                                    <div class="col-md-6">
                                        <select class="form-control" name="attendance_date">
                                            <option value="">Select</option>
                                            @foreach ($dates as $date)
                                                <option value="{{ $date }}">{{ $date }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-6 offset-md-4">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="remember"> Remember Me
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        Register
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
