@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">All Uploads</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                        Upload File
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="tab-pane show active" id="input-types-preview">
                                        <form action="{{ route('uploads.store') }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label for="subject_code" class="form-label">Subject Name:</label>
                                                        @php
                                                            $subjects = \App\Models\Subject::all();
                                                        @endphp
                                                        <select class="form-control" name="subject_code">
                                                            <option value="">Select</option>
                                                            @foreach ($subjects as $subject)
                                                                <option value="{{ $subject->id }}">
                                                                    {{ $subject->subject_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label for="example-fileinput" class="form-label">Upload File
                                                            Name</label>
                                                        <input type='file' class="form-control" name="upload_file_name">
                                                    </div>
                                                </div>
                                            </div>

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 ml-auto">
                            <section class="content-header">
                                <div class="content-header-right">
                                    <form action="{{ route('uploads.search')}}" method="POST" role="search">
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
                                <th>Upload File Name</th>
                                <th>Downloads</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($uploads))
                                @php $i=1; @endphp
                                @foreach ($uploads as $upload)
                                    <tr>
                                        <td>{{ $i }}</td>
                                        <td>{{ $upload->subject_name }}</td>
                                        <td><a href="{{ asset($upload->upload_file_name) }}">{{ asset($upload->upload_file_name) }}</a></td>
                                        <td><a target="_blank"
                                                href="{{ asset($upload->upload_file_name) }}"><img
                                                    style="height: 30px;" src="{{ asset('images/pdf.png') }}"
                                                    class="img-fluid rounded-start" alt="..."></a></td>
                                        <td class="table-action">
                                            <a type="button" data-bs-toggle="modal"
                                                data-bs-target="#danger-alert-modal{{ $i }}"><i
                                                    class="fas fa-trash fa-lg text-danger"></i> </a>
                                        </td>
                                    </tr>
                                    {{-- delete modal start --}}
                                    <div id="danger-alert-modal{{ $i }}" class="modal fade" tabindex="-1"
                                        role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-sm">
                                            <div class="modal-content modal-filled bg-danger">
                                                <div class="modal-body p-4">
                                                    <div class="text-center">
                                                        <i class="dripicons-wrong h1"></i>
                                                        <h4 class="mt-2">Oh snap!</h4>
                                                        <p class="mt-3">do you want to delete It?</p>
                                                        <a href="#" type="button" class="btn btn-warning my-2"
                                                            data-bs-dismiss="modal">cancel</a>
                                                        <a href="{{ route('uploads.destroy', [$upload->id]) }}"
                                                            type="button" class="btn btn-primary my-2">Confirm</a>
                                                    </div>
                                                </div>
                                            </div><!-- /.modal-content -->
                                        </div><!-- /.modal-dialog -->
                                    </div>
                                    {{-- delete modal end --}}
                                    @php $i++; @endphp
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                    {!! $uploads->links('pagination::bootstrap-4') !!}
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
