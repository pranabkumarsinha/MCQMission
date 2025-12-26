@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
    @if ($message = Session::get('error'))
        <div class="alert alert-danger">
            <p>{{ $message }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card bg-light mt-3">
                <div class="card-header">
                    Flush data for new Test Setup
                </div>
                <div class="card-body">
                    <form action="{{ route('utilities.flush-data') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <strong>Test ID:</strong>
                            <select name="test_id" class="form-control">
                                <option value="">Select</option>
                                @foreach ($parameters as $parameter)
                                    <option value="{{ $parameter->id }}">{{ $parameter->id }}:{{ $parameter->test_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-success">Go</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.js')
