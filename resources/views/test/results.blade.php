@extends('layouts.test')
@section('css')
    <style>
        .headerDiv {
            width: 60%;
            color: red;
            margin: 0 auto;
            font-size: 30px;
            height: auto;
            padding: 10px;
            text-align: center;
            border: 2px solid green;
        }

        .centerDiv {
            width: 60%;
            height: auto;
            margin: 0 auto;
            background-color: lightgray;
            color: black;
            font-size: 16px;
            padding: 10px;
            border: 5px solid green;
            text-align: left;
        }

        body {
            font-family: 'Times New Roman';
            font-size: 18px;
            font-weight: 600;
        }

        table.center {
            margin-left: auto;
            margin-right: auto;
        }
    </style>
@stop
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <form name="instructions" method="post" action="{{ route('test.logout') }}">
                @csrf
                <div class="headerDiv">Score Sheet</div>
                <br>
                <br>
                <div class="centerDiv">
                    <table class="table-bordered center">
                        <tr>
                            <td>Roll No.:</td>
                            <td>{{ $roll_no }}</td>
                        </tr>
                        <tr>
                            <td>Student Name:</td>
                            <td>{{ $name }}</td>
                        </tr>
                        <tr>
                            <td>Marks:</td>
                            <td>{{ $marks }}</td>
                        </tr>
                    </table>
                </div>
                <br>
                <br>

                <div><p align="center"><input type="Submit" value="Logout"></p></div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('javascript')
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>
    <script type="text/javascript" id="MathJax-script" async
            src="{{ asset('mathjax/es5/tex-mml-chtml.js') }}">
    </script>
    <script>

        function preventBack() {
            window.history.forward();
        }

        setTimeout("preventBack()", 0);
        window.onunload = function () {
            null
        };
    </script>
@stop
