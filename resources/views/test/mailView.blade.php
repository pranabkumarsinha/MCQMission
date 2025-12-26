
@extends('layouts.test')
@section('css')
    <style>
        .headerDiv
        {
            width: 100%;
            color: red;
            margin: 0 auto;
            font-size: 30px;
            height: auto;
            padding: 10px;
            text-align: center;
            border: 2px solid green;
        }

        .centerDiv
        {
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

        body
        {
            font-family: 'Times New Roman';
        }
    </style>
@stop
@section('content')
    <main class="login-form">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-header">Retrieve Password</div>
                        <div class="card-body">

                            <form action="{{ route('test.sendEmail') }}" method="POST">
                                @csrf

                                <div class="form-group row">
                                    <label for="roll_no" class="col-md-4 col-form-label text-md-right">Roll Number</label>
                                    <div class="col-md-6">
                                        <input type="text" id="roll_no" class="form-control" name="roll_no">
                                        @if ($errors->has('roll_no'))
                                            <span class="text-danger">{{ $errors->first('roll_no') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        Submit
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
