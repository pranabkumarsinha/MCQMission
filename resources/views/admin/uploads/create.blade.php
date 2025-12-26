@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-colored-header bg-dark">
                    <h4 class="modal-title" id="dark-header-modalLabel">Add Uploads</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <div class="tab-pane show active" id="input-types-preview">
                        <form action="{{ route('uploads.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label for="example-fileinput" class="form-label">Upload File Name</label>
                                        <input type='file' class="form-control" name="upload_file_name">
                                        @if ($errors->has('upload_file_name'))
                                            <span class="text-danger">{{ $errors->first('upload_file_name') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-dark">Upload</button>
                    </form>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
@endsection
@extends('layouts.js')
