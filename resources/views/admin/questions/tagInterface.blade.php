@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Tag Interface</h2>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-8 margin-tb">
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
        </div>
    </div>


    <form action="{{ route('questions.tagQuestions')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-xs-8 col-sm-8 col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div class="form-group">
                            <strong>Subject code:</strong>
                            <select class="form-control" name="subject_code">
                                <option value="">Select</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <strong>Chapters:</strong>
                            <select class="form-control" name="chapter_code">
                                <option value="">Chapter description</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-8 col-sm-8 col-md-8 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
@endsection

<script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
<script type="text/javascript">

    jQuery(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        jQuery('select[name="subject_code"]').on('change', function (e) {

            e.preventDefault();

            let ID = $('select[name="subject_code"]').val();

            if (ID) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('getchapters') }}",
                    data: {subject_code: ID},
                    success: function (data) {

                        console.log(data.chapters);
                        data.chapters.forEach((item) => {
                            console.log(item.chapter_description);
                        });
                        jQuery('select[name="chapter_code"]').empty();
                        $('select[name="chapter_code"]').append('<option value="">Chapter description</option>');
                        jQuery.each(data.chapters, function (key, item) {

                            $('select[name="chapter_code"]').append('<option value="' + item.id + '">' + item.chapter_description + '</option>');
                        });
                    }
                });
            } else {
                jQuery('select[name="chapter_code"]').empty();
            }
        });

    });
</script>

@extends('layouts.js')