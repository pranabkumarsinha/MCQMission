@extends('layouts.test')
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
                        <div class="card-header">Validate Test Passkey</div>
                        @if ($message = Session::get('error'))
                            <div class="alert alert-danger">
                                <p>{{ $message }}</p>
                            </div>
                        @endif
                        <div class="card-body">

                            <form action="{{ route('test.validate_passkey') }}" method="POST">
                                @csrf

                                <div class="form-group row">
                                    <label for="name" class="col-md-4 col-form-label text-md-right">Test:</label>
                                    <div class="col-md-6">
                                        <select class="form-control" name="test_id">
                                            <option value="">Select</option>
                                            @foreach ($parameters as $parameter)
                                                <option
                                                    value="{{ $parameter->id }}">{{ $parameter->test_name }}@if($parameter->field1)
                                                        :{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field1) }}@endif @if($parameter->field2)
                                                        :{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field2) }}@endif @if($parameter->field3)
                                                        :{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field3) }}@endif @if($parameter->field4)
                                                        :{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field4) }}@endif @if($parameter->field5)
                                                        :{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field5) }}@endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-md-4 col-form-label text-md-right">Passkey:</label>
                                    <div class="col-md-6">
                                        <input type="text" id="passkey" class="form-control" name="passkey">
                                        @if ($errors->has('passkey'))
                                            <span class="text-danger">{{ $errors->first('passkey') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        Validate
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
