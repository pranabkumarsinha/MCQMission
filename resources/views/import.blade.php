@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="container">
        <div class="card bg-light mt-3">
            <div class="card-header">
                Progress Report
            </div>
            <div class="card-body">
                <form action="{{ route('export') }}" method="POST">
                    @csrf

                    <div class="form-group row">
                        <label for="email_address" class="col-md-4 col-form-label text-md-right">Test
                            Name</label>
                        <div class="col-md-6">
                            <select class="form-control" name="test_id">
                                <option value="">Select</option>
                                @foreach ($tests as $test)
                                    <option value="{{ $test->id }}">{{ $test->test_name }}</option>
                                @endforeach
                            </select>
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
@endsection
@extends('layouts.js')