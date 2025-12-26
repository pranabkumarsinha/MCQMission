@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Edit Parameter</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('setup.index') }}" title="Go back"> <i
                        class="fas fa-backward "></i> </a>
            </div>
        </div>
    </div>

    <hr>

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
    <form action="{{ route('setup.update', ['id' => $parameter->id]) }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-xs-6 col-sm-6 col-md-6">
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <h4 class="card-title"><strong>View Answer in Question List(Y/N):</strong></h4>
                        <div style="float:left; margin-left: 10px">
                            <input type="radio" name="param_1" value="1" {{ $parameter->param_1==1?'checked':'' }}>
                            <label for="1">Yes</label><br>
                            <input type="radio" name="param_1" value="0" {{ $parameter->param_1==0?'checked':'' }}>
                            <label for="0">No</label><br>
                        </div>

                        <h4 class="card-title" style="margin-left: 70px"><strong>Activate Attendance(Y/N):</strong></h4>
                        <div style="float:left; margin-left: 10px">
                            <input type="radio" name="param_2" value="1" {{ $parameter->param_2==1?'checked':'' }}>
                            <label for="1">Yes</label><br>
                            <input type="radio" name="param_2" value="0" {{ $parameter->param_2==0?'checked':'' }}>
                            <label for="0">No</label><br>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>

    </form>
@endsection
@extends('layouts.js')
