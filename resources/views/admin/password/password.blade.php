@extends('adminlte::page')
@extends('layouts.css')
@section('content') 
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

    <form action="{{ route('password.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-xs-6 col-sm-6 col-md-6">
                <!--Card-->
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <div class="form-group">
                            <strong>Reset Password</strong>
                            <div class="form-group">
                                <input class="form-control" type="text" name="password" placeholder="Password"
                                       value="{{ old('password') }}">
                            </div>
                            <div class="form-group">
                                <input class="form-control" type="text" name="retype_password" placeholder="Retype Password"                                       >
                            </div>
                        </div>
                    </div>
                </div>               

                <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
@endsection
@extends('layouts.js')
