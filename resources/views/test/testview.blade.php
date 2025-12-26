@extends('layouts.test')
@section('css')
    <style>
        body {
            font-family: 'Times New Roman';
        }

        fieldset {
            overflow: scroll;
        }

        input[type=radio],
        input.radio {
            float: left;
            clear: none;
            margin: 2px 8px 0 2px;
        }

        .identification {
            border: solid 5px pink;
            position: fixed;
            top: 2%;
            left: 2%;
            width: 20%;
            height: auto;
            background-color: red;
            color: white;
            opacity: 0.8;
            text-align: left;
            padding: 5px;
        }

        .mt-10 {
            margin-top: 100px !important;
        }

        hr {
            border-top: 1px solid red;
        }

        .subjects {
            position: fixed;
            top: 15%;
            right: 10%;
            width: 20%;
            height: auto;
            background-color: grey;
            color: yellow;
            opacity: 0.8;
            border: solid 5px red;
            text-align: center;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        .subjects a {
            color: yellow;
        }

        a.answer-check-un {
            display: inline-block;
            width: 28px;
            font-size: 8px;
            text-align: center;
            border: solid 1px red;
            background-color: red;
            display: block;
            -moz-appearance: button;
            -webkit-appearance: button;
            text-decoration: none;
            font: menu;
            color: yellow;
            display: inline-block;
            text-align: center;
        }

        a.answer-check {
            display: inline-block;
            border: solid 1px red;
            width: 28px;
            font-size: 8px;
            text-align: center;
            background-color: green;
            display: block;
            -moz-appearance: button;
            -webkit-appearance: button;
            text-decoration: none;
            font: menu;
            color: yellow;
            display: inline-block;
            text-align: center;
        }

        .questions-check-uncheck {
            display: inline-block;
            border: solid 5px red;
            position: fixed;
            padding: 5px;
            top: 40%;
            right: 10%;
            width: 20%;
            height: auto;
            line-height: 20px;
            background-color: grey;
            color: black;
            opacity: 0.8;
            text-align: justify;
        }

        .questions-save {
            position: fixed;
            top: 83%;
            right: 10%;
            width: 20%;
            height: auto;
            text-align: center;
            padding: 10px;
            background-color: #00A0B1;
            color: yellow;
            opacity: 0.8;
        }

        .divider {
            border-top: 1px solid #4FFFA1;
            background-color: #f8eaea;
            color: black;
            padding: 30px;
            width: 100%;
            height: auto;
        }

        .topButton {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 30px;
            z-index: 99;
            border: none;
            outline: none;
            background-color: red;
            color: white;
            cursor: pointer;
            padding: 15px;
            border-radius: 10px;
        }

        .topButton:hover {
            background-color: #555;
        }

        .doodle {
            position: fixed;
            overflow: scroll;
            z-index: 2400;
            opacity: 0.80;
            right: 0;
            width: 40%;
            top: 30% !important;
            -webkit-transition: all 0.5s ease-in-out;
            -moz-transition: all 0.5s ease-in-out;
            -ms-transition: all 0.5s ease-in-out;
            -o-transition: all 0.5s ease-in-out;
            transition: all 0.5s ease-in-out;
        }

        .timer {
            position: fixed;
            border: solid 5px pink;
            top: 4%;
            right: 10%;
            width: 20%;
            background-color: red;
            color: white;
            opacity: 4;
            font-weight: bold;
            font-size: 20px;
            text-align: center;
        }

        @media screen and (max-width: 600px) {
            .identification {
                /*display: inline-block;*/
                display: none;
                border: solid 5px pink;
                position: fixed;
                top: 2%;
                left: 2%;
                width: 50%;
                height: auto;
                background-color: red;
                color: white;
                opacity: 0.8;
                text-align: left;
                padding: 5px;
                font-size: 11px;
            }

            .questions-check-uncheck {
                /*display: inline-block;*/
                display: none;
                border: solid 5px red;
                position: fixed;
                padding: 5px;
                top: 35%;
                right: 10%;
                width: 50%;
                height: auto;
                line-height: 20px;
                background-color: grey;
                color: black;
                opacity: 0.8;
                text-align: justify;
            }

            .timer {
                position: fixed;
                border: solid 5px pink;
                top: 4%;
                right: 10%;
                width: 50%;
                background-color: red;
                color: white;
                opacity: 4;
                font-weight: bold;
                font-size: 16px;
                text-align: center;
            }

            .subjects {
                /*display: inline-block;*/
                display: none;
                position: fixed;
                top: 15%;
                right: 10%;
                width: 50%;
                height: auto;
                background-color: grey;
                color: yellow;
                opacity: 0.8;
                border: solid 5px red;
                text-align: center;
                font-size: 11px;
            }

            .questions-save {
                position: fixed;
                top: 80%;
                right: 10%;
                width: 50%;
                height: auto;
                text-align: center;
                padding: 10px;
                background-color: #00A0B1;
                color: yellow;
                opacity: 0.8;
                font-size: 9px;
            }
        }

        IFRAME {
            width: 650px;
            margin-left: 150px;
            height: 300px;
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        #network-status {
            position: fixed;           
            padding: 12px 18px;
            color: #fff;
            font-weight: bold;
            border-radius: 6px;
            display: none;
            z-index: 9999;
            font-size: 11px;
        }

        .online {
            background-color: #16a34a;
            /* green */
        }

        .offline {
            background-color: #dc2626;
            /* red */
        }
    </style>
@stop
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form id="testview" action="{{ route('test.results') }}" method="POST" role="search">
                    {{ csrf_field() }}
                    @php
                        $i = 0;
                    @endphp
                    <IFRAME src="https://onecompiler.com/c/3zpcwt2x8"></IFRAME>

                    <div class="identification">
                        <span>Welcome : {{ $roll_no }} - {{ $name }}</span>
                    </div>
                    <div id="network-status"></div>
                    <div class="row">
                        <div class="col-md-8">

                            <div id="top"></div>
                            <div style="background-color: #0094ff; color: white; font-size: 20px; text-align: center">
                                {{ \App\Http\Controllers\ParameterController::subject_name($subject_code1) }}</div>
                            <hr>
                            <div id="set1"></div>
                            @foreach ($questions1 as $buffer)
                                <fieldset>
                                    <div>
                                        <strong>{{ $i + 1 . '.' }}</strong>
                                    </div>
                                    <div><a name="link{{ $i }}">
                                            {!! $buffer->question !!}
                                    </div>
                                    <input type="hidden" id="QID{{ $i }}" name="QID{{ $i }}"
                                        value="{{ $buffer->id }}">
                                    <input type="hidden" name="question{{ $i }}"
                                        value="{{ $buffer->question }}">
                                    <input type="hidden" name="option1{{ $i }}"
                                        value="{{ $buffer->option1 }}">
                                    <input type="hidden" name="option2{{ $i }}"
                                        value="{{ $buffer->option2 }}">
                                    <input type="hidden" name="option3{{ $i }}"
                                        value="{{ $buffer->option3 }}">
                                    <input type="hidden" name="option4{{ $i }}"
                                        value="{{ $buffer->option4 }}">
                                    <input type="hidden" name="questionID{{ $i }}"
                                        value="{{ $buffer->question_id }}">
                                    <input type="hidden" name="subject_code{{ $i }}"
                                        value="{{ $buffer->subject_code }}">
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="1"
                                            {{ $buffer->reply == 1 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option1 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="2"
                                            {{ $buffer->reply == 2 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option2 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="3"
                                            {{ $buffer->reply == 3 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option3 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="4"
                                            {{ $buffer->reply == 4 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option4 !!}
                                    </div>
                                    <div>
                                        <input type="hidden" name="answer[{{ $i }}][ans]"
                                            value="{{ $buffer->encrypt_decrypt('encrypt', $buffer->answer) }}">
                                    </div>
                                </fieldset>

                                <hr>
                                @php
                                    $i++;
                                @endphp
                            @endforeach

                            <div style="background-color: #0094ff; color: white; font-size: 20px; text-align: center">
                                {{ \App\Http\Controllers\ParameterController::subject_name($subject_code2) }}</div>
                            <hr>
                            <div id="set2"></div>
                            @foreach ($questions2 as $buffer)
                                <fieldset>
                                    <div>
                                        <strong>{{ $i + 1 . '.' }}</strong>
                                    </div>
                                    <div><a name="link{{ $i }}">
                                            {!! $buffer->question !!}
                                    </div>
                                    <input type="hidden" id="QID{{ $i }}" name="QID{{ $i }}"
                                        value="{{ $buffer->id }}">
                                    <input type="hidden" name="question{{ $i }}"
                                        value="{{ $buffer->question }}">
                                    <input type="hidden" name="option1{{ $i }}"
                                        value="{{ $buffer->option1 }}">
                                    <input type="hidden" name="option2{{ $i }}"
                                        value="{{ $buffer->option2 }}">
                                    <input type="hidden" name="option3{{ $i }}"
                                        value="{{ $buffer->option3 }}">
                                    <input type="hidden" name="option4{{ $i }}"
                                        value="{{ $buffer->option4 }}">
                                    <input type="hidden" name="questionID{{ $i }}"
                                        value="{{ $buffer->question_id }}">
                                    <input type="hidden" name="subject_code{{ $i }}"
                                        value="{{ $buffer->subject_code }}">
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="1"
                                            {{ $buffer->reply == 1 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option1 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="2"
                                            {{ $buffer->reply == 2 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option2 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="3"
                                            {{ $buffer->reply == 3 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option3 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="4"
                                            {{ $buffer->reply == 4 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option4 !!}
                                    </div>
                                    <div>
                                        <input type="hidden" name="answer[{{ $i }}][ans]"
                                            value="{{ $buffer->encrypt_decrypt('encrypt', $buffer->answer) }}">
                                    </div>
                                </fieldset>

                                <hr>
                                @php
                                    $i++;
                                @endphp
                            @endforeach

                            <div style="background-color: #0094ff; color: white; font-size: 20px; text-align: center">
                                {{ \App\Http\Controllers\ParameterController::subject_name($subject_code3) }}</div>
                            <hr>
                            <div id="set3"></div>
                            @foreach ($questions3 as $buffer)
                                <fieldset>
                                    <div>
                                        <strong>{{ $i + 1 . '.' }}</strong>
                                    </div>
                                    <div><a name="link{{ $i }}">
                                            {!! $buffer->question !!}
                                    </div>
                                    <input type="hidden" id="QID{{ $i }}" name="QID{{ $i }}"
                                        value="{{ $buffer->id }}">
                                    <input type="hidden" name="question{{ $i }}"
                                        value="{{ $buffer->question }}">
                                    <input type="hidden" name="option1{{ $i }}"
                                        value="{{ $buffer->option1 }}">
                                    <input type="hidden" name="option2{{ $i }}"
                                        value="{{ $buffer->option2 }}">
                                    <input type="hidden" name="option3{{ $i }}"
                                        value="{{ $buffer->option3 }}">
                                    <input type="hidden" name="option4{{ $i }}"
                                        value="{{ $buffer->option4 }}">
                                    <input type="hidden" name="questionID{{ $i }}"
                                        value="{{ $buffer->question_id }}">
                                    <input type="hidden" name="subject_code{{ $i }}"
                                        value="{{ $buffer->subject_code }}">
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="1"
                                            {{ $buffer->reply == 1 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option1 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="2"
                                            {{ $buffer->reply == 2 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option2 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="3"
                                            {{ $buffer->reply == 3 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option3 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="4"
                                            {{ $buffer->reply == 4 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option4 !!}
                                    </div>
                                    <div>
                                        <input type="hidden" name="answer[{{ $i }}][ans]"
                                            value="{{ $buffer->encrypt_decrypt('encrypt', $buffer->answer) }}">
                                    </div>
                                </fieldset>

                                <hr>
                                @php
                                    $i++;
                                @endphp
                            @endforeach

                            <div style="background-color: #0094ff; color: white; font-size: 20px; text-align: center">
                                {{ \App\Http\Controllers\ParameterController::subject_name($subject_code4) }}</div>
                            <hr>
                            <div id="set4"></div>
                            @foreach ($questions4 as $buffer)
                                <fieldset>
                                    <div>
                                        <strong>{{ $i + 1 . '.' }}</strong>
                                    </div>
                                    <div><a name="link{{ $i }}">
                                            {!! $buffer->question !!}
                                    </div>
                                    <input type="hidden" id="QID{{ $i }}" name="QID{{ $i }}"
                                        value="{{ $buffer->id }}">
                                    <input type="hidden" name="question{{ $i }}"
                                        value="{{ $buffer->question }}">
                                    <input type="hidden" name="option1{{ $i }}"
                                        value="{{ $buffer->option1 }}">
                                    <input type="hidden" name="option2{{ $i }}"
                                        value="{{ $buffer->option2 }}">
                                    <input type="hidden" name="option3{{ $i }}"
                                        value="{{ $buffer->option3 }}">
                                    <input type="hidden" name="option4{{ $i }}"
                                        value="{{ $buffer->option4 }}">
                                    <input type="hidden" name="questionID{{ $i }}"
                                        value="{{ $buffer->question_id }}">
                                    <input type="hidden" name="subject_code{{ $i }}"
                                        value="{{ $buffer->subject_code }}">
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="1"
                                            {{ $buffer->reply == 1 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option1 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="2"
                                            {{ $buffer->reply == 2 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option2 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="3"
                                            {{ $buffer->reply == 3 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option3 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="4"
                                            {{ $buffer->reply == 4 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option4 !!}
                                    </div>
                                    <div>
                                        <input type="hidden" name="answer[{{ $i }}][ans]"
                                            value="{{ $buffer->encrypt_decrypt('encrypt', $buffer->answer) }}">
                                    </div>
                                </fieldset>

                                <hr>
                                @php
                                    $i++;
                                @endphp
                            @endforeach

                            <div style="background-color: #0094ff; color: white; font-size: 20px; text-align: center">
                                {{ \App\Http\Controllers\ParameterController::subject_name($subject_code5) }}</div>
                            <hr>
                            <div id="set5"></div>
                            @foreach ($questions5 as $buffer)
                                <fieldset>
                                    <div>
                                        <strong>{{ $i + 1 . '.' }}</strong>
                                    </div>
                                    <div><a name="link{{ $i }}">
                                            {!! $buffer->question !!}
                                    </div>
                                    <input type="hidden" id="QID{{ $i }}" name="QID{{ $i }}"
                                        value="{{ $buffer->id }}">
                                    <input type="hidden" name="question{{ $i }}"
                                        value="{{ $buffer->question }}">
                                    <input type="hidden" name="option1{{ $i }}"
                                        value="{{ $buffer->option1 }}">
                                    <input type="hidden" name="option2{{ $i }}"
                                        value="{{ $buffer->option2 }}">
                                    <input type="hidden" name="option3{{ $i }}"
                                        value="{{ $buffer->option3 }}">
                                    <input type="hidden" name="option4{{ $i }}"
                                        value="{{ $buffer->option4 }}">
                                    <input type="hidden" name="questionID{{ $i }}"
                                        value="{{ $buffer->question_id }}">
                                    <input type="hidden" name="subject_code{{ $i }}"
                                        value="{{ $buffer->subject_code }}">
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="1"
                                            {{ $buffer->reply == 1 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option1 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="2"
                                            {{ $buffer->reply == 2 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option2 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="3"
                                            {{ $buffer->reply == 3 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option3 !!}
                                    </div>
                                    <div>
                                        <input type="radio" class="rdo" id="rdo{{ $i }}"
                                            name="choice{{ $i }}[]" value="4"
                                            {{ $buffer->reply == 4 ? 'checked' : '' }}
                                            @if ($buffer->status == 1) disabled @endif>{!! $buffer->option4 !!}
                                    </div>
                                    <div>
                                        <input type="hidden" name="answer[{{ $i }}][ans]"
                                            value="{{ $buffer->encrypt_decrypt('encrypt', $buffer->answer) }}">
                                    </div>
                                </fieldset>

                                <hr>
                                @php
                                    $i++;
                                @endphp
                            @endforeach
                        </div>

                        <div class="col-md-4">
                            <div class="timer" id="timer"></div>
                            <div class="subjects"><span>
                                    @if ($subject_code1)
                                        <a
                                            href="#set1">{{ \App\Http\Controllers\ParameterController::subject_name($subject_code1) }}</a>
                                        <br>
                                    @endif
                                    @if ($subject_code2)
                                        <a
                                            href="#set2">{{ \App\Http\Controllers\ParameterController::subject_name($subject_code2) }}</a>
                                        <br>
                                    @endif
                                    @if ($subject_code3)
                                        <a
                                            href="#set3">{{ \App\Http\Controllers\ParameterController::subject_name($subject_code3) }}</a>
                                        <br>
                                    @endif
                                    @if ($subject_code4)
                                        <a
                                            href="#set4">{{ \App\Http\Controllers\ParameterController::subject_name($subject_code4) }}</a>
                                        <br>
                                    @endif
                                    @if ($subject_code5)
                                        <a
                                            href="#set5">{{ \App\Http\Controllers\ParameterController::subject_name($subject_code5) }}</a>
                                        <br>
                                    @endif
                                    <a id="top" href="#bottom">Bottom</a>
                                </span>
                            </div>

                            <div class="questions-check-uncheck">
                                @foreach ($questions as $k => $item)
                                    @if ($item->reply != 0)
                                        <a class="answer-check" href="#link{{ $k }}"
                                            id="button{{ $k }}">{{ $k + 1 }}</a>
                                    @else
                                        <a class="answer-check-un" href="#link{{ $k }}"
                                            id="button{{ $k }}">{{ $k + 1 }}</a>
                                    @endif
                                @endforeach
                            </div>

                            <div class="questions-save">
                                <span><button class="all-submit" type="button">Save your Answer</button></span>
                                <div id="replyStatus"></div>
                                <input type="hidden" value="{{ sizeof($questions) }}" id="Q-LENGTH">
                            </div>
                            <div style="color:green;font-weight:bold;position:fixed;width:100px;height:50px;top:50%;left:50%;margin-left:-50px;margin-top:-25px"
                                id="all-status">
                            </div>
                            <a href="#top" class="topButton" title="Go to top">Top</a>
                        </div>
                    </div>

                    <a href="#" id="bottom"></a>
                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <button type="submit" id="submit-button" class="btn btn-primary submit-confirm btn-sm">Submit
                        </button>
                    </div>


                </form>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>
    <script type="text/javascript" id="MathJax-script" async src="{{ asset('mathjax/es5/tex-mml-chtml.js') }}"></script>
    <script>
        function preventBack() {
            window.history.forward();
        }

        setTimeout("preventBack()", 0);
        window.onunload = function() {
            null
        };

        let Timer;
        let TotalSeconds;

        let timesup = false;
        let submitted = false;
        let noticeIsOn = false;

        function CreateTimer(TimerID, delay, dur) {

            Timer = document.getElementById(TimerID);

            if (delay < 0) {
                TotalSeconds = 0;
            } else {
                TotalSeconds = dur - delay;
            }
            if (TotalSeconds < 0)
                TotalSeconds = 0;
            UpdateTimer();
            window.setTimeout("Tick()", 1000);
        }

        function Tick() {
            if (TotalSeconds === 0) {
                timesup = true;
                //alert("Your Time's up!!!");
                swal({
                    title: "Your Time's up!!!",
                    text: 'test over',
                    icon: 'warning',
                    buttons: "Ok",
                }).then(function(value) {
                    submitted = true;
                    let event = jQuery.Event("submit");
                    $("#testview").trigger(event);
                });
            } else {
                TotalSeconds -= 1;
                UpdateTimer();
                window.setTimeout("Tick()", 1000);
            }
        }

        function UpdateTimer() {
            let obj = secondsToTime(TotalSeconds);
            Timer.innerHTML = obj;
        }

        function secondsToTime(secs) {
            let hours = Math.floor(secs / (60 * 60));

            let divisor_for_minutes = secs % (60 * 60);
            let minutes = Math.floor(divisor_for_minutes / 60);
            let divisor_for_seconds = divisor_for_minutes % 60;
            let seconds = Math.ceil(divisor_for_seconds);
            return hours + ":" + minutes + ":" + seconds;
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            let exit_counter = getCookie("pop");
            if (exit_counter) {
                eraseCookie("pop");
            }
            CreateTimer('timer', "{{ $start_end_diff }}", "{{ $duration }}");

            $('.submit-confirm').on('click', function(event) {
                event.preventDefault();
                swal({
                    title: 'Are you sure?',
                    text: 'test will be submitted',
                    icon: 'warning',
                    buttons: ["Cancel", "Yes!"],
                }).then(function(value) {
                    if (value) {
                        submitted = true;
                        var event = jQuery.Event("submit");
                        $("#testview").trigger(event);
                    }
                });
            });

            window.addEventListener('focus', function() {
                let exit_counter = getCookie("pop");
                if (!exit_counter) {
                    exit_counter = "0";
                    setCookie("pop", exit_counter, 1);
                }
                exit_counter = parseInt(getCookie("pop"));
                exit_counter++;
                setCookie("pop", exit_counter.toString(), 1);

                if (exit_counter >= 4) {
                    swal({
                        title: "Sorry test Over. You have opened some unwanted Popups !!!",
                        text: 'test will be submitted',
                        icon: 'warning',
                        buttons: "Ok",
                    }).then(function(value) {
                        submitted = true;
                        eraseCookie("pop");
                        let event = jQuery.Event("submit");
                        $("#testview").trigger(event);
                    });
                }
            });

            window.addEventListener('blur', function() {

                if ($('#doodle:hover').length != 0) {
                    return;
                }

                if (document.activeElement.tagName == "IFRAME") {
                    return;
                }

                if (!noticeIsOn && !submitted && !timesup) {

                    noticeIsOn = true;

                    swal({
                        title: "Please do not Switch the test Window. You may be Disqualified from the test !!!",
                        text: 'test will be submitted',
                        icon: 'warning',
                        buttons: "Ok",
                    });
                    window.focus();
                    setTimeout(function() {
                        noticeIsOn = false;
                    }, 100)
                }
            });
            document.onblur = window.onblur;
            document.focus = window.focus;

            function setCookie(name, value, days) {
                var expires = "";
                if (days) {
                    var date = new Date();
                    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                    expires = "; expires=" + date.toUTCString();
                }
                document.cookie = name + "=" + (value || "") + expires + "; path=/";
            }

            function getCookie(name) {
                var nameEQ = name + "=";
                var ca = document.cookie.split(';');
                for (var i = 0; i < ca.length; i++) {
                    var c = ca[i];
                    while (c.charAt(0) == ' ') c = c.substring(1, c.length);
                    if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
                }
                return null;
            }

            function eraseCookie(name) {
                var expires = "";
                var date = new Date();
                date.setTime(date.getTime() - 7200000);
                expires = "; expires=" + date.toUTCString();
                document.cookie = name + "=" + (0 || "") + expires + "; path=/";
            }

            $('.rdo').change(function() {

                let rdoId = $(this).attr('id');
                let rdoName = $(this).attr('name');
                let id = rdoId.substring(3);
                let QID = $("#" + "QID" + id).val();
                let radios = $('[name="' + rdoName + '"]');
                let rdoValue = 0;

                //let button_id = 'button' + id;
                $("#" + "button" + id).css("background", "green");

                //document.getElementById(button_id);
                //button.style.background = "green";

                for (let j = 0; j < radios.length; j++) {
                    if (radios[j].checked) {
                        rdoValue = radios[j].value;
                    }
                }

                if (QID) {

                    jQuery.ajax({
                        url: "{{ route('test.updateReply') }}",
                        type: "POST",
                        data: {
                            QID: QID,
                            rdoValue: rdoValue
                        },

                        success: function(result) {
                            console.log(result.ok);
                            $("#replyStatus").html(result.ok);
                            /*
                            if (result.ok == 'Cannot change answer') {
                                var radios = document.getElementsByName(rdoName);
                                for (var i = 0, r = radios, l = r.length; i < l; i++) {
                                    r[i].disabled = true;
                                }
                            }
                            */
                        },
                        error: function(result) {
                            $("#replyStatus").html(result.ok);
                        }
                    });
                }
            });

            $('.rdo').mousedown(function() {

                if (this.checked) {

                    $(this).mouseup(function() {
                        let radio = this;
                        let rdoId = $(this).attr('id');
                        let rdoName = $(this).attr('name');
                        let id = rdoId.substring(3);
                        let QID = $("#" + "QID" + id).val();
                        let radios = $('[name="' + rdoName + '"]');
                        let rdoValue = 0;

                        //let button_id = 'button' + id;
                        //let button = document.getElementById(button_id);
                        //button.style.background = "red";

                        $("#" + "button" + id).css("background", "red");

                        if (QID) {
                            jQuery.ajax({
                                url: "{{ route('test.updateReply') }}",
                                type: "POST",
                                data: {
                                    QID: QID,
                                    rdoValue: rdoValue
                                },

                                success: function(result) {
                                    console.log(result.ok);
                                    $("#replyStatus").html(result.ok);
                                    /*
                                    if (result.ok == 'Cannot change answer') {
                                        var radios = document.getElementsByName(rdoName);
                                        for (var i = 0, r = radios, l = r.length; i < l; i++) {
                                            r[i].disabled = true;
                                        }
                                    }
                                    */
                                },
                                error: function(result) {
                                    $("#replyStatus").html(result.ok);
                                }
                            });
                            setTimeout(function() {
                                radio.checked = false;
                            }, 5);

                            $(this).unbind('mouseup');
                        }
                    });
                }
            });

            $(".all-submit").click(function(e) {
                let questions = $("#Q-LENGTH").val();
                for (let i = 0; i < questions; i++) {
                    let rdoName = 'choice' + i + '[]';
                    let QID = $("#" + "QID" + i).val();

                    let radios = $('[name="' + rdoName + '"]'); //document.getElementsByName(rdoName);

                    let rdoValue = 0;
                    for (let j = 0; j < radios.length; j++) {
                        if (radios[j].checked) {
                            rdoValue = radios[j].value;
                        }
                    }

                    if (rdoValue != 0) {
                        $("#all-status").html(
                            "<div style='position:fixed;width:200px;height:50px;top:50%;left:50%;margin-left:-50px;margin-top:-25px'>Please&nbsp;wait.&nbsp;<img src='{{ asset('images/loader1.gif') }}'/></div>"
                        );
                        //document.getElementById("all-status").innerHTML = "<div style='position:fixed;width:200px;height:50px;top:50%;left:50%;margin-left:-50px;margin-top:-25px'>Please&nbsp;wait.&nbsp;<img src='{{ asset('images/loader1.gif') }}'/></div>"

                        jQuery.ajax({
                            url: "{{ route('test.updateReply') }}",
                            type: "POST",
                            data: {
                                QID: QID,
                                rdoValue: rdoValue
                            },

                            success: function(result) {
                                console.log(result.ok);
                                $("#replyStatus").html(result.ok);
                                $("#all-status").html("");
                                //document.getElementById("all-status").innerHTML = "";
                            },
                            error: function(result) {
                                $("#replyStatus").html(result.ok);
                                $("#all-status").html(
                                    "<div style='position:fixed;width:200px;height:50px;top:50%;left:50%;margin-left:-50px;margin-top:-25px'>Network error&nbsp;wait.&nbsp;<img src='{{ asset('images/loader1.gif') }}'/></div>"
                                );
                                //document.getElementById("all-status").innerHTML = "<div style='position:fixed;width:200px;height:50px;top:50%;left:50%;margin-left:-50px;margin-top:-25px'>Network error&nbsp;wait.&nbsp;<img src='{{ asset('images/loader1.gif') }}'/></div>"
                            }
                        });
                    }
                }
            });

            function scrollFunction() {
                if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                    $(".topButton").css("display", "block");
                } else {
                    $(".topButton").css("display", "none");
                }
                $("#replyStatus").html("");
            }

            window.onscroll = function() {
                scrollFunction()
            };
        });
    </script>
    <script>
        window.addEventListener('load', function() {

            const statusBox = document.getElementById('network-status');

            function updateNetworkStatus() {
                if (navigator.onLine) {
                    statusBox.textContent = "Back Online";
                    statusBox.className = "online";
                    statusBox.style.display = "block";

                    // hide after 3 seconds
                    setTimeout(() => {
                        statusBox.style.display = "none";
                    }, 3000);

                } else {
                    statusBox.textContent = "No Internet Connection";
                    statusBox.className = "offline";
                    statusBox.style.display = "block";
                }
            }

            // Run on page load
            updateNetworkStatus();

            // Listen for network changes
            window.addEventListener('online', updateNetworkStatus);
            window.addEventListener('offline', updateNetworkStatus);
        });
    </script>
@stop
