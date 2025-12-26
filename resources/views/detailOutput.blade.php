@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="container">
        <div class="card bg-light mt-3">
            <div class="card-header">
                Individual Progress Report
            </div>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <div class="card-body">
                <form action="{{ URL::to('/admin/detail-ind-outputs') }}" method="POST">
                    @csrf

                    <!-- Test Name -->
                    <div class="form-group row">
                        <label for="test_id" class="col-md-4 col-form-label text-md-right">
                            Test Name
                        </label>
                        <div class="col-md-6">
                            <select class="form-control" name="test_id" id="test_id">
                                <option value="">Select</option>
                                @foreach ($tests as $test)
                                    <option value="{{ $test->id }}">{{ $test->test_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Roll No -->
                    <div class="form-group row">
                        <label for="roll_no" class="col-md-4 col-form-label text-md-right">
                            Roll No.
                        </label>
                        <div class="col-md-6">
                            <input type="text" name="roll_no" id="roll_no" class="form-control">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group row">
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-primary">
                                Submit
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    {{-- @if ($message = Session::get('error'))
        <div class="alert alert-danger alert-block">
            <button type="button" class="close" data-dismiss="alert">×</button>	
            <strong >{{ $message }}</strong>
        </div>
    @endif     --}}
@endsection
@extends('layouts.js')
