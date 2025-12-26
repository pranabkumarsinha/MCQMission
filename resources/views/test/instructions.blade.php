@extends('layouts.test')
@section('css')
    <style>
        .headerDiv
        {
            width: 100%;
            color: red;
            margin: 0 auto;
            font-size: 30px;
            height: auto;
            padding: 10px;
            text-align: center;
            border: 2px solid green;
        }

        .centerDiv
        {
            width: 100%;
            height: auto;
            margin: 0 auto;
            background-color: lightgray;
            color: black;
            font-size: 16px;
            padding: 10px;
            border: 5px solid green;
            text-align: left;
        }

        body
        {
            font-family: 'Times New Roman';
        }
    </style>
@stop
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form name="instructions" method="post" action="{{ route('test.init') }}">
                    @csrf
                    <div class="headerDiv">Read the Instructions</div>
                    <br>
                    <br>
                    <div class="centerDiv">
                        <ol>
                            <li><b>"DONT OPEN ANY OTHER WINDOW EXCEPT THE TEST WINDOW, DURING THE TEST. OTHERWISE TEST
                                    WILL BE AUTOMATICALLY SUBMITTED"</b></li>
                            <br>
                            <li>Total {{ $totalQuestions }} questions. For correct answer (+2). .</li>
                            <li><b>No negative marking.</b></li>
                            <li>Total time {{ $duration/60 }} minutes.</li>
                            <li>Answer automatically saved.</li>
                            <li>To save all answers at a time, press Save Button.</li>
                            <li>If the Test is interrupted in between there is no need to panic. Your test would resume
                                at the point where it was interrupted.
                            </li>
                            <br>
                            <li><span style="color:red; font-size: 14px;"><b><i>"***  PLEASE CHECK YOUR ROLLNO, NAME, SCORE AND LIST OF MCQS' APPEAR AT THE FINAL PAGE ALONG WITH GRAPH; AFTER THE TEST SUBMITS, OTHERWISE THERE IS PROBLEM ***"</i></b></span>
                            </li>
                            <br>
                            <li><span style="color:red; font-size: 14px;"><b>LOGOUT AFTER TEST IS OVER, OTHERWISE YOUR SCORE IS NOT SAVED</b></span>
                            </li>
                            <li><span style="color:red; font-size: 14px;"><b>USE MANUAL CALCULATOR.</b></span><span
                                    style="color:#000; font-size: 16px;"> DON'T OPEN SYSTEM CALCULATOR; THAT WILL INTERRUPT YOUR TEST.</span>
                            </li>
                            <li><span style="color:#000; font-size: 16px;">Bring rough sheet, Pen and Pencil of your own.</span>
                            </li>
                        </ol>
                    </div>
                    <br>
                    <br>

                    <div><p align="center"><input type="Submit" value="Start Test"></p></div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
    <script type="text/javascript">
        window.history.forward();
    </script>
@stop

