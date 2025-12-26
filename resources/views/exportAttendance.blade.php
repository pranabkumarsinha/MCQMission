@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <!-- Styles -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-datepicker.css') }}" rel="stylesheet">
    <div class="container">
        <div class="card bg-light mt-3">
            <div class="card-header">
                Attendance Report
            </div>
            <div class="card-body">
                <form action="{{ route('exportAttendance') }}" method="POST">
                    @csrf

                    <div class="form-group row">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Attendance Date</label>
                        <div class="col-md-2">
                            <input class="date form-control" type="text" name="attendance_date">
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



                    <div class="col-md-6 offset-md-4">
                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/bootstrap-datepicker.js') }}"></script>
    <script type="text/javascript">
        $('.date').datepicker({
            format: 'dd-mm-yyyy'
        });
    </script>
@endsection
@extends('layouts.js')
