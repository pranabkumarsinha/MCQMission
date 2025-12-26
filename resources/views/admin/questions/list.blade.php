@extends('layouts.app')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')

    <script type="text/javascript" id="MathJax-script" async
            src="{{ asset('mathjax/es5/tex-mml-chtml.js') }}">
    </script>
    <div class="container-fluid">
        <div class="row align-items-center bg-secondary">
            <div class="col-lg-8">
                <div class="card text-white bg-dark my-5 py-1 text-center">
                    <div class="card-body">
                        <p class="text-white m-0"><img class="img-fluid rounded w-100 mb-4 mb-lg-0"
                                                       style="height: 300px" src="{{ asset('images/quiz-3.jpg') }}"
                                                       alt=""></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card text-white bg-dark my-5 py-1 text-center">
                    <div class="card-body">
                        <p class="text-white m-0"><img class="img-fluid rounded w-100 mb-4 mb-lg-0"
                                                       style="height: 300px" src="{{ asset('images/quiz-1.jpg') }}"
                                                       alt=""></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row my-5">
            <div class="col-md-8">
                <h5>Question on Subject: {{ $subject->subject_name }} and
                    Chapter: {{ $chapter->chapter_description }}</h5>
                <hr>
                @php
                    $i = 0;
                    $serial = ($questions->currentpage()-1) * $questions->perpage();
                @endphp
                @foreach ($questions as $question)
                    <div><span style="float:left"><strong>{{ $serial + 1 }}.</strong><input type="hidden"
                                                                                            id="{{ "question". $i  }}"
                                                                                            value="{{ $question->id }}">&nbsp;&nbsp;&nbsp;</span>
                        {!! $question->question !!}</div>
                    <div><span style="float:left">a)&nbsp;&nbsp;&nbsp;</span> {!! $question->option1 !!}</div>
                    <div><span style="float:left">b)&nbsp;&nbsp;&nbsp;</span> {!! $question->option2 !!}</div>
                    <div><span style="float:left">c)&nbsp;&nbsp;&nbsp;</span> {!! $question->option3 !!}</div>
                    <div><span style="float:left">d)&nbsp;&nbsp;&nbsp;</span> {!! $question->option4!!}</div>

                    @if($parameter->param_1 == 1)
                    <div>
                        <button id="{{ $i }}">View answer</button>
                    </div>
                    <div>
                        <para id="{{ 'para' . $i }}" style="display:none"><span style="float:left">Answer:&nbsp;&nbsp;&nbsp;</span>{{ $question->answer==1?'a':($question->answer==2?'b':($question->answer==3?'c':'d')) }}
                            <br>
                            <span style="float:left">Solution:&nbsp;&nbsp;&nbsp;</span>{!! $question->solution !!}
                        </para>
                    </div>
                    @endif
                    @php
                        $i++;
                        $serial++;
                    @endphp
                    <hr>
                @endforeach

                {!! $questions->links("pagination::bootstrap-4") !!}

            </div>
        </div>
        <div class="row">
            <div class="col-md-8">
                @foreach ($comments as $comment)
                    <div class="p-1">
                        <div><span><img src="{{ asset('images/avatar-2.jpg') }}" style="with:30px;height:30px">&nbsp;&nbsp;{{ $comment->author . '[' . $comment->email . ']' }}<p>{{ $comment->comments }}&nbsp;&nbsp;{{ $comment->created_at->diffForHumans() }}</p></span>
                        </div>

                        @if (!empty($comment->reply))
                            <div class="pl-2"><span><img src="{{ asset('images/avatar-1.jpg') }}"
                                                         style="with:30px;height:30px">&nbsp;&nbsp;{{ $comment->reply }}&nbsp;&nbsp;{{ $comment->updated_at->diffForHumans() }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <form>
                    <input type="hidden" id="subject_code" name="subject_code" value="{{ $subject->id }}">
                    <input type="hidden" id="chapter_code" name="chapter_code" value="{{ $chapter->id }}">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Comments:</strong>
                            <textarea class="form-control" style="height:180px" name="comments" id="comments"
                                      placeholder="comments" required></textarea>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Author</strong>
                            <textarea class="form-control" style="height:40px" name="author" id="author"
                                      placeholder="name" required></textarea>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group">
                            <strong>Email</strong>
                            <textarea class="form-control" style="height:40px" name="email" id="email"
                                      placeholder="email" required></textarea>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <button type="submit" id="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
                <div id="message">
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <!--script>
        @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}")
        @endif
        </script-->
    <!--script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script-->
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            $("button").click(function () {
                const id = $(this).attr('id');
                $("#para" + id).toggle();
            });

            $('#comments').bind("cut copy paste",function(e) {
                e.preventDefault();
            });

            $('#author').bind("cut copy paste",function(e) {
                e.preventDefault();
            });

            $('#email').bind("cut copy paste",function(e) {
                e.preventDefault();
            });
        });

        $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $("#submit").click(function () {
                let subject_code = $("#subject_code").val();
                let chapter_code = $("#chapter_code").val();
                let comments = $("#comments").val();
                let author = $("#author").val();
                let email = $("#email").val();

                $.ajax({
                    type: 'POST',
                    url: "{{ route('saveblog') }}",
                    data: {
                        subject_code: subject_code,
                        chapter_code: chapter_code,
                        comments: comments,
                        author: author,
                        email: email
                    },
                }).done(function (data) {
                    if (data.success === 'false') {
                        $("#message").removeClass("alert alert-success")
                        $("#message").addClass("alert alert-danger");
                        //console.log(data.message);
                        var error = '<ul>';
                        jQuery.each(data.message, function (key, item) {
                            error += '<li>' + item[0] + '</li>'
                        })
                        error += '</ul>';
                        $("#message").html(
                            error
                        );
                    } else if (data.success === 'true') {
                        $("#message").removeClass("alert alert-danger")
                        $("#message").addClass("alert alert-success");
                        //console.log(data.message.success);
                        var success = data.message.success;
                        $("#message").html(
                            success
                        );
                    }
                });

                event.preventDefault();
            });
        });
    </script>
@endsection
@extends('layouts.js')