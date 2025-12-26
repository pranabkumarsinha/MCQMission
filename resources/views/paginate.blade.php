@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Download Files</h2>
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
            <th>Filename</th>
            <th>Actions</th>
        </tr>
        @foreach ($data as $file)
            <tr>
                <td><a href="{{ route('getFile', pathinfo(storage_path($file), PATHINFO_FILENAME) .'.'.pathinfo(storage_path($file), PATHINFO_EXTENSION)) }}">{{ pathinfo(storage_path($file), PATHINFO_FILENAME) .'.'.pathinfo(storage_path($file), PATHINFO_EXTENSION) }}</a></td>
                <!-- get the name of the file -->
                <td><a href="{{ url('admin/removeFile/'. pathinfo(storage_path($file), PATHINFO_FILENAME) .'.'.pathinfo(storage_path($file), PATHINFO_EXTENSION) . '/') }}">Delete</a></td>
            </tr>
        @endforeach
    </table>
    {{ $data->links('pagination::bootstrap-4') }}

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