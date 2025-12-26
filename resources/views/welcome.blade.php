@extends('layouts.main')
@section('styles')
    <style>
        .parent-div {
            text-align: center;
        }

        .first_btn {
            display: inline-block;
            float: left;
        }

        .third_btn {
            display: inline-block;
            float: right;
        }

        .second_btn {
            display: inline-block;
            float: none;
        }
    </style>
@stop

@section('content')
    <!-- Page Content -->
    <div class="container-fluid">
        <form action="{{ route('questions.show') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Heading Row -->
            <div class="row align-items-center my-4 bg-secondary">
                <div class="col-lg-7">
                    <div class="card text-white bg-dark my-5 py-1 text-center">
                        <div class="card-body">
                            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                <ol class="carousel-indicators">
                                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                                </ol>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img class="d-block w-100" style="height: 300px"
                                             src="{{ asset('images/quiz.jpg') }}"
                                             alt="First slide">
                                    </div>
                                    <div class="carousel-item">
                                        <img class="d-block w-100" style="height: 300px"
                                             src="{{ asset('images/quiz-1.jpg') }}"
                                             alt="Second slide">
                                    </div>
                                </div>
                                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button"
                                   data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button"
                                   data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.col-lg-8 -->
                <div class="col-lg-5">
                    <div class="card text-white bg-dark">
                        <div class="card-body">
                            <h2 class="card-title">MCQ-MISSION, the total IT Solution</h2>
                            <p class="text-white bg-secondary" style="padding: 10px">The purpose of MCQ-MISSION is to
                                explore questions and
                                its
                                answer with solution on Computer Science,
                                evaluates the knowledge base of specially Computer Science students on various subjects
                                of
                                Computer
                                Science and their chapters!</p>
                        </div>
                        <div class="card-footer">
                            <div class="parent-div">
                                <a class="btn btn-primary first_btn" href="#">Contact me!</a>
                                <a class="btn btn-primary second_btn @foreach ($setups as $setup) @if(!$setup->param_2) disabled @endif @endforeach"
                                   href="{{ route('attendance.index') }}">Register Attendance!</a>
                                <a class="btn btn-primary third_btn" href="{{ route('test.index') }}">Go for
                                    Test!</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-4 -->
            </div>
            <!-- /.row -->

            <!-- Content Row -->
            <div class="row">
                <div class="col-md-4 mb-5">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-header">Subjects</h4>
                            <p class="card-text"><select class="form-control" name="subject_code">
                                    <option value="">Subject</option>
                                    @foreach ($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                                    @endforeach
                                </select></p>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-4 -->
                <div class="col-md-4 mb-5">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-header">Chapters</h4>
                            <p class="card-text"><select class="form-control" name="chapter_code">
                                    <option value="">Chapter description</option>
                                </select></p>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-primary btn-sm">View questions</button>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-4 -->
                <div class="col-md-4 mb-5">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="card-header">Messages</h4>
                            <p class="card-text">@if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Error!</strong>
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif</p>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-4 -->

            </div>
            <!-- /.row -->

            <!-- Call to Action Well -->
        <!--div class="card text-white bg-secondary my-5 py-4 text-center">
            <div class="card-body">
                <p class="text-white m-0"><img class="img-fluid rounded mb-4 mb-lg-0"
                                               src="{{ asset('images/quiz-2.jpg') }}" alt=""></p>
            </div>
        </div-->
        </form>

    </div>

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
