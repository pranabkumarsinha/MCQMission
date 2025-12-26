@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Chapters</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('videos.create') }}" title="Create a video"> <i
                        class="fas fa-plus-circle"></i>
                </a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif 

    <table class="table table-bordered table-responsive-lg">
        <tr>
            <th>No</th>
            <th>Video Gallery Title</th>
            <th>Video Gallery Link</th>
            <th>Actions</th>
        </tr>
        @foreach ($videos as $video)
            <tr>
                <td>{{ $video->id }}</td>
                <td>{{ $video->video_gal_title }}</td>
                <td>{{ $video->video_gal_link }}</td>
                <td>
                    <a href="{{ route('videos.edit', ['id' => $video->id]) }}">
                        <i class="fas fa-edit  fa-lg"></i>
                    </a>
                    <a href="{{ route('videos.destroy', ['id' => $video->id]) }}" class="button delete-confirm">
                        <i class="fas fa-trash fa-lg text-danger"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </table>

    {!! $videos->links("pagination::bootstrap-4") !!}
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