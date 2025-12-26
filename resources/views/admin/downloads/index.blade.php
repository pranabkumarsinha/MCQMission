@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">All downloads</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="row">
                        <div class="col-sm-6 ml-auto">
                            <section class="content-header">
                                <div class="content-header-right">
                                    <form action="{{ route('downloads.search')}}" method="POST" role="search">
                                        {{ csrf_field() }}
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="q"
                                                placeholder="Search pages" value="{{ isset($q) ? $q : '' }}"> <span
                                                class="input-group-btn">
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
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Subject Name</th>
                                <th>download File Name</th>
                                <th>Downloads</th>                               
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($downloads))
                                @php $i=1; @endphp
                                @foreach ($downloads as $download)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $download->subject_name }}</td>
                                        <td><a href="{{ asset($download->upload_file_name) }}">{{ asset($download->upload_file_name) }}</a></td>
                                        <td><a target="_blank"
                                                href="{{ asset($download->upload_file_name) }}"><img
                                                    style="height: 30px;" src="{{ asset('images/pdf.png') }}"
                                                    class="img-fluid rounded-start" alt="..."></a></td>                                       
                                    </tr>                                   
                                    @php $i++; @endphp
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    {!! $downloads->links('pagination::bootstrap-4') !!}
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        @if (Session::has('error'))
            toastr.success("{{ Session::get('error') }}")
        @endif
        @if (Session::has('success'))
            toastr.success("{{ Session::get('success') }}")
        @endif
    </script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        $('.delete-confirm').on('click', function(event) {
            event.preventDefault();
            const url = $(this).attr('href');
            swal({
                title: 'Are you sure?',
                text: 'This record and it`s details will be permanantly deleted!',
                icon: 'warning',
                buttons: ["Cancel", "Yes!"],
            }).then(function(value) {
                if (value) {
                    window.location.href = url;
                }
            });
        });
    </script>
@endsection
@extends('layouts.js')
