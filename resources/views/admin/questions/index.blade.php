@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')
    <script type="text/javascript" id="MathJax-script" async
            src="{{ asset('mathjax/es5/tex-mml-chtml.js') }}">
    </script>
    <div class="row">
        <div class="col-lg-8 margin-tb">
            <div class="pull-left">
                <h2>Question Bank</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('questions.create') }}" title="Create a question"> <i
                        class="fas fa-plus-circle"></i>
                </a>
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
                    <form action="/admin/questions/search" method="POST" role="search">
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

    <div align="left">
        <input type="submit" name="multiple_update" id="multiple_update" class="btn btn-info"
               value="Multiple Update"/>
        <span style="color: blue; font-weight: bold;" id="div1"></span>
    </div>
    <br/>
    @if(isset($questions))
        <table class="table table-bordered table-responsive-lg">
            <tr>
                <th>No</th>
                <th>Question</th>
                <th>Option 1</th>
                <th>Option 2</th>
                <th>Option 3</th>
                <th>Option 4</th>
                <th>Solution</th>
                <th>Answer</th>
                <th>Subject Name</th>
                <th>Chapter Description</th>
                <th>Actions</th>
            </tr>

            @php
                $i = 0;
                $serial = ($questions->currentpage()-1) * $questions->perpage();
            @endphp
            @foreach ($questions as $question)
                <tr>
                    <td>{{ $serial + 1 }}</td>
                    <td>{!! $question->question !!}</td>
                    <td>{!! $question->option1 !!}</td>
                    <td>{!! $question->option2 !!}</td>
                    <td>{!! $question->option3 !!}</td>
                    <td>{!! $question->option4 !!}</td>
                    <td>{!! $question->solution !!}</td>
                    <td>{{ $question->answer }}</td>
                    <td>{{ $question->subject->subject_name }}</td>
                    <td>{{ $question->chapter->chapter_description }}</td>
                    <td>
                        <a href="{{ route('questions.edit', ['id' => $question->id]) }}">
                            <i class="fas fa-edit  fa-lg"></i>
                        </a>
                        <a href="{{ route('questions.destroy', ['id' => $question->id]) }}"
                           class="button delete-confirm">
                            <i class="fas fa-trash fa-lg text-danger"></i>
                        </a>
                    </td>
                </tr>
                @php
                    $i++;
                    $serial++;
                @endphp
            @endforeach
        </table>
    @elseif(isset($search_result))
        <table class="table table-bordered table-responsive-lg">
            <tr>
                <th>No</th>
                <th>Question</th>
                <th>Option 1</th>
                <th>Option 2</th>
                <th>Option 3</th>
                <th>Option 4</th>
                <th>Solution</th>
                <th>Answer</th>
                <th>Subject Name</th>
                <th>Chapter Description</th>
                <th>Actions</th>
            </tr>
        </table>
        <p>{{ $search_result }}</p>
    @endif

    @if(isset($questions))
        {!! $questions->links("pagination::bootstrap-4") !!}
    @endif
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}")
        @endif
    </script>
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
@endsection
@extends('layouts.js')