@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Question Bank (Add)</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('questions.index') }}" title="Go back"> <i
                        class="fas fa-backward "></i> </a>
            </div>
        </div>
    </div>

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
    <form action="{{ route('questions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Question:</strong>
                    <textarea class="form-control" style="height:200px" name="question"
                              placeholder="question">@if ($errors->any()) {{ old('question') }} @endif</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Option1:</strong>
                    <textarea class="form-control" style="height:200px" name="option1"
                              placeholder="option1">@if ($errors->any()) {{ old('option1') }} @endif</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Option2:</strong>
                    <textarea class="form-control" style="height:200px" name="option2"
                              placeholder="option2">@if ($errors->any()) {{ old('option2') }} @endif</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Option3:</strong>
                    <textarea class="form-control" style="height:200px" name="option3"
                              placeholder="option3">@if ($errors->any()) {{ old('option3') }} @endif</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Option4:</strong>
                    <textarea class="form-control" style="height:200px" name="option4"
                              placeholder="option4">@if ($errors->any()) {{ old('option4') }} @endif</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Solution:</strong>
                    <textarea class="form-control" style="height:200px" name="solution"
                              placeholder="solution">@if ($errors->any()) {{ old('solution') }} @endif</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Answer:</strong>
                    <input type="text" class="form-control" name="answer"
                           placeholder="answer" value="{{ old('answer') }}">
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <select class="form-control" name="subject_code">
                    <option value="">Subject</option>
                    @foreach ($subjects as $subject)
                        @if(empty($subject_code))
                        <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                        @else
                            <option value="{{ $subject->id }}" @if($subject_code == $subject->id)
                            selected
                                @endif
                            >{{ $subject->subject_name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Chapter description:</strong>
                    <select class="form-control" name="chapter_code">

                        @if(empty($chapter_code))
                            <option value="">Chapter description</option>
                        @else
                            <option value="">Chapter description</option>
                            <option value="{{ $chapter_code }}" selected>{{ $chapter_description }}</option>
                        @endif

                    </select>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>

    </form>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}")
        @endif
    </script>
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        (function () {
            var mathElements = [
                'math',
                'maction',
                'maligngroup',
                'malignmark',
                'menclose',
                'merror',
                'mfenced',
                'mfrac',
                'mglyph',
                'mi',
                'mlabeledtr',
                'mlongdiv',
                'mmultiscripts',
                'mn',
                'mo',
                'mover',
                'mpadded',
                'mphantom',
                'mroot',
                'mrow',
                'ms',
                'mscarries',
                'mscarry',
                'msgroup',
                'msline',
                'mspace',
                'msqrt',
                'msrow',
                'mstack',
                'mstyle',
                'msub',
                'msup',
                'msubsup',
                'mtable',
                'mtd',
                'mtext',
                'mtr',
                'munder',
                'munderover',
                'semantics',
                'annotation',
                'annotation-xml'
            ];
            CKEDITOR.plugins.addExternal('ckeditor_wiris', 'https://www.wiris.net/demo/plugins/ckeditor/', 'plugin.js');

            CKEDITOR.replace('question', {
                extraPlugins: 'mathjax, justify, ckeditor_wiris',
                //extraPlugins: 'mathjax',
                //mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
                // For now, MathType is incompatible with CKEditor file upload plugins.
                filebrowserUploadUrl: "{{route('settings.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form',
                height: 320,
                // Update the ACF configuration with MathML syntax.
                extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            });
            CKEDITOR.replace('option1', {
                //extraPlugins: 'ckeditor_wiris',
                // For now, MathType is incompatible with CKEditor file upload plugins.
                filebrowserUploadUrl: "{{route('settings.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form',
                height: 320,
                // Update the ACF configuration with MathML syntax.
                extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            });
            CKEDITOR.replace('option2', {
                //extraPlugins: 'ckeditor_wiris',
                // For now, MathType is incompatible with CKEditor file upload plugins.
                filebrowserUploadUrl: "{{route('settings.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form',
                height: 320,
                // Update the ACF configuration with MathML syntax.
                extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            });
            CKEDITOR.replace('option3', {
                //extraPlugins: 'ckeditor_wiris',
                // For now, MathType is incompatible with CKEditor file upload plugins.
                filebrowserUploadUrl: "{{route('settings.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form',
                height: 320,
                // Update the ACF configuration with MathML syntax.
                extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            });
            CKEDITOR.replace('option4', {
                //extraPlugins: 'ckeditor_wiris',
                // For now, MathType is incompatible with CKEditor file upload plugins.
                filebrowserUploadUrl: "{{route('settings.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form',
                height: 320,
                // Update the ACF configuration with MathML syntax.
                extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            });
            CKEDITOR.replace('solution', {
                //extraPlugins: 'ckeditor_wiris',
                // For now, MathType is incompatible with CKEditor file upload plugins.
                filebrowserUploadUrl: "{{route('settings.upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form',
                height: 320,
                // Update the ACF configuration with MathML syntax.
                extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            });
        }());
    </script>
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
                        url: "{{ route('questions.getchapters') }}",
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
@endsection
@extends('layouts.js')
