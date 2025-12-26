@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>File Upload</h2>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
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

    <form action="{{ route('file.upload.post') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">

            <div class="col-md-6">
                <input type="file" name="file" class="form-control">
            </div>

            <div class="col-md-6">
                <button type="submit" class="btn btn-success">Upload</button>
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
