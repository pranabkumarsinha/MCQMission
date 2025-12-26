@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')
    <script type="text/javascript" id="MathJax-script" async src="{{ asset('mathjax/es5/tex-mml-chtml.js') }}">
    </script>
    <div class="row">
        <div class="col-lg-8 margin-tb">
            <div class="pull-left">
                <h2>Question Bank</h2>
            </div>
        </div>
    </div>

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

    <hr>
    <div class="row">
        <div class="col-sm-6 ml-auto">
            <section class="content-header">
                <div class="content-header-right">
                    <form action="{{ route('questions.indexTagInterface.search') }}" method="GET" role="search">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Search pages"
                                value="{{ isset($search) ? $search : '' }}">
                            @if (isset($questions))
                                @foreach ($questions as $question)
                                    <input type="hidden" class="form-control" name="subject_code"
                                        value="{{ $question->subject_code }}">
                                    <input type="hidden" class="form-control" name="chapter_code"
                                        value="{{ $question->chapter_code }}">
                                @endforeach
                            @endif
                            <span class="input-group-btn">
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

    <div style="float: left">
        <input type="submit" name="multiple_update" id="multiple_update" class="btn btn-info" value="Multiple Update" />
        <span style="color: blue; font-weight: bold;" id="div1">&nbsp;&nbsp;</span>
    </div>

    <div style="float: left">
        <input type="submit" id="tag_all" name="tag_all" class="btn btn-info" value="Tag All" />
        <span style="color: blue; font-weight: bold;">&nbsp;&nbsp;</span>
    </div>

    <div style="float: left">
        <input type="submit" id="untag_all"  name="untag_all" class="btn btn-info" value="Untag All" />
    </div>

    <br />
    @if (isset($questions))
        <table class="table table-bordered table-responsive-lg">
            <tr>
                <th>No</th>
                <th>Select All<input type="checkbox" id="select_all" name="select_all" /></th>
                <th>Question</th>
                <th>Option 1</th>
                <th>Option 2</th>
                <th>Option 3</th>
                <th>Option 4</th>
                <th>Solution</th>
                <th>Subject Name</th>
                <th>Chapter Description</th>
                <th>Answer</th>
                <th>TAG</th>
            </tr>

            @php
                $i = 0;
                $serial = ($questions->currentpage() - 1) * $questions->perpage();
            @endphp
            @foreach ($questions as $question)
                <tr>
                    <td>{{ $serial + 1 }}</td>
                    <td>
                        <input class="checkbox" type="checkbox" name="check[]" {{ $question->tag == 1 ? 'checked' : '' }}>
                        <input type="hidden" id="{{ 'question' . $i }}" value="{{ $question->id }}">
                    </td>
                    <td>{!! $question->question !!}</td>
                    <td>{!! $question->option1 !!}</td>
                    <td>{!! $question->option2 !!}</td>
                    <td>{!! $question->option3 !!}</td>
                    <td>{!! $question->option4 !!}</td>
                    <td>{!! $question->solution !!}</td>
                    <td>{{ $question->subject->subject_name }}</td>
                    <td>{{ $question->chapter->chapter_description }}</td>
                    <td>{{ $question->answer }}</td>
                    <td>{{ $question->tag }}</td>
                </tr>
                @php
                    $i++;
                    $serial++;
                @endphp
            @endforeach

        </table>


        {!! $questions->links('pagination::bootstrap-4') !!}
    @else
        {{ $message }}
    @endif

    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        @if (Session::has('success'))
            toastr.success("{{ Session::get('success') }}")
        @endif
    </script>
    <!--script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script-->
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>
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
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $("#select_all").change(function(e) {
                e.preventDefault();
                $(".checkbox").prop('checked', $(this).prop("checked"));
            });

            $('.checkbox').change(function() {
                if (false == $(this).prop("checked")) {
                    $("#select_all").prop('checked', false);
                }

                if ($('.checkbox:checked').length == $('.checkbox').length) {
                    $("#select_all").prop('checked', true);
                }
            });

            $("#multiple_update").click(function(e) {
                e.preventDefault();
                let checkbox = $(".checkbox");

                for (let i = 0; i < $(".checkbox").length; i++) {

                    if (checkbox[i].checked) {
                        let QID = 'question' + i;
                        let id = $("#" + QID).val();
                        jQuery.ajax({
                            url: "{{ route('questions.indexTagInterface.updateQuestionTag') }}",
                            type: "POST",
                            data: {
                                id: id,
                                option: 1
                            },
                            success: function(data) {
                                console.log(data.ok);
                                $("#div1").html(data.ok);
                            }
                        });
                    } else {
                        let QID = 'question' + i;
                        let id = $("#" + QID).val();
                        jQuery.ajax({
                            url: "{{ route('questions.indexTagInterface.updateQuestionTag') }}",
                            type: "POST",
                            data: {
                                id: id,
                                option: 2
                            },
                            success: function(data) {
                                console.log(data.ok);
                                $("#div1").html(data.ok);
                            }
                        });
                    }
                }
            });

            $("#tag_all").click(function(e) {
                e.preventDefault();
                jQuery.ajax({
                    url: "{{ route('questions.indexTagInterface.tag') }}",
                    type: "POST",
                    data: {
                        subject: {{ $question->subject_code }},
                        chapter: {{ $question->chapter_code }},
                    },
                    success: function(data) {
                        console.log(data.ok);
                        setTimeout(function() {
                            // window.location.replace('');
                            location.reload();
                        }, 1000)
                    }
                });
            });

            $("#untag_all").click(function(e) {
                e.preventDefault();
                jQuery.ajax({
                    url: "{{ route('questions.indexTagInterface.untag') }}",
                    type: "POST",
                    data: {
                        subject: {{ $question->subject_code }},
                        chapter: {{ $question->chapter_code }},
                    },
                    success: function(data) {
                        console.log(data.ok);
                        setTimeout(function() {
                            // window.location.replace('');
                            location.reload();
                        }, 1000)
                    }
                });
            });
        });
    </script>
@endsection
@extends('layouts.js')
