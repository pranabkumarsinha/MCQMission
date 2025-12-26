@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Parameter</h2>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <hr>

    <table class="table table-bordered table-responsive-lg">
        <tr>
            <th></th>
            <th>Parameter 1</th>
            <th></th>
        </tr>
        <tr>
            <th>No</th>
            <th>View Answer in Question List(Y/N)</th>
            <th>Activate Attendance(Y/N)</th>
            <th>Actions</th>
        </tr>

        @foreach ($parameters as $parameter)
            <tr>
                <td>{{ $parameter->id }}</td>
                <td>{{ $parameter->param_1==1?'Yes':'No' }}</td>
                <td>{{ $parameter->param_2==1?'Yes':'No' }}</td>
                <td>
                    <a href="{{ route('setup.edit', ['id' => $parameter->id]) }}">
                        <i class="fas fa-edit  fa-lg"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </table>

    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}")
        @endif
    </script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        $('.delete-confirm').on('click', function (event) {
            event.preventDefault();
            const url = $(this).attr('href');
            swal({
                title: 'Are you sure?',
                text: 'This record and it`s details will be permanantly deleted!',
                icon: 'warning',
                buttons: ["Cancel", "Yes!"],
            }).then(function (value) {
                if (value) {
                    window.location.href = url;
                }
            });
        });
    </script>
@endsection
@extends('layouts.js')