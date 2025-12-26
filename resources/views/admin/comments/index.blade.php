@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')

    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Comments</h2>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <hr>
    <div class="row">
        <div class="col-sm-6 ml-auto">
            <section class="content-header">
                <div class="content-header-right">
                    <form action="{{ route('comments.search') }}" method="POST" role="search">
                        {{ csrf_field() }}
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" placeholder="Search pages"
                                   value="{{ isset($q)?$q:'' }}"> <span class="input-group-btn">
                            <button type="submit" class="btn btn-default">
                                Search
                            </button>
                        </span>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <table class="table table-bordered table-responsive-lg">
        <tr>
            <th>No</th>
            <th>Subject</th>
            <th>Chapter</th>
            <th>Author</th>
            <th>Email</th>
            <th>Comment</th>
            <th>Reply</th>
            <th>Publish</th>
            <th>Actions</th>
        </tr>
        @foreach ($comments as $comment)
            <tr>
                <td>{{ $comment->id }}</td>
                <td>{{ $comment->subject->subject_name }}</td>
                <td>{{ $comment->chapter->chapter_description }}</td>
                <td>{{ $comment->author }}</td>
                <td>{{ $comment->email }}</td>
                <td>{{ $comment->comments }}</td>
                <td>{{ $comment->reply }}</td>
                <td>{{ $comment->publish==1? 'Yes': 'No' }}</td>
                <td>
                    <a href="{{ route('comments.edit', ['id' => $comment->id]) }}">
                        <i class="fas fa-edit  fa-lg"></i>
                    </a>
                    <a href="{{ route('comments.destroy', ['id' => $comment->id]) }}" class="button delete-confirm">
                        <i class="fas fa-trash fa-lg text-danger"></i>
                    </a>
                </td>
            </tr>
        @endforeach
    </table>

    {!! $comments->links("pagination::bootstrap-4") !!}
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