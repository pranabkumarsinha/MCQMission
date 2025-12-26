@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')
    <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="col-xs-6 col-sm-6 col-md-6">
            <select class="form-control" name="subject_code">
                <option value="">Subject</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-xs-6 col-sm-6 col-md-6">
            <div class="form-group">
                <strong>Chapter description:</strong>
                <select class="form-control" name="chapter_code">
                    <option value="">Chapter description</option>
                </select>
            </div>
        </div>

        <div class="col-xs-6 col-sm-6 col-md-6">
            <div class="form-group">
                <strong>Excel/CSV File:</strong>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                @if ($errors->has('file'))
                    <span class="text-danger">{{ $errors->first('file') }}</span>
                @endif
            </div>
        </div>

        <div class="col-xs-6 col-sm-6 col-md-6 text-center">
            <button type="submit" class="btn btn-primary">Go</button>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-6">
            <div><strong>EXCEL FILE HEADER</strong></div>
            <ol>
                <li><strong>question</strong></li>
                <li><strong>option1</strong></li>
                <li><strong>option2</strong></li>
                <li><strong>option3</strong></li>
                <li><strong>option4</strong></li>
                <li><strong>answer</strong></li>
            </ol>            
        </div>
        <div><strong>For uploading Coding Questions, copy the full Code in Excel Formula Bar, so that it's contained within a Single Cell.</strong></div>
    </form>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        @if (Session::has('success'))
            toastr.success("{{ Session::get('success') }}")
        @endif
        @if (Session::has('error'))
            toastr.error("{{ Session::get('error') }}")
        @endif
    </script>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            jQuery('select[name="subject_code"]').on('change', function(e) {

                e.preventDefault();

                let ID = $('select[name="subject_code"]').val();

                if (ID) {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('questions.getchapters') }}",
                        data: {
                            subject_code: ID
                        },
                        success: function(data) {

                            console.log(data.chapters);
                            data.chapters.forEach((item) => {
                                console.log(item.chapter_description);
                            });
                            jQuery('select[name="chapter_code"]').empty();
                            $('select[name="chapter_code"]').append(
                                '<option value="">Chapter description</option>');
                            jQuery.each(data.chapters, function(key, item) {

                                $('select[name="chapter_code"]').append(
                                    '<option value="' + item.id + '">' + item
                                    .chapter_description + '</option>');
                            });
                        }
                    });
                } else {
                    jQuery('select[name="chapter_code"]').empty();
                }
            });
        });
    </script>
@endsection
@extends('layouts.js')
