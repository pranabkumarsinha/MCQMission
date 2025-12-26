<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="container">
        <div class="form-group">
            <form action="#" id="form" name="f2" method="POST">
                <label for="lang">Choose Language</label>

                <select class="form-control" name="language">
                    <option value="c">C</option>
                    <option value="cpp">C++</option>
                    <option value="cpp11">C++11</option>
                    <option value="java">Java</option>

                </select><br>

                <label for="ta">Write Your Code</label>
                <textarea class="form-control" name="code" rows="10" cols="50"></textarea><br><br>
                <label for="in">Enter Your Input</label>
                <textarea class="form-control" name="input" rows="10" cols="50"></textarea><br><br>
                <input type="submit" id="st" class="btn btn-success" value="Run Code"><br><br><br>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $("#st").click(function() {
                $("#div").html("Loading ......");
            });
        });
    </script>

    <script>
        //wait for page load to initialize script
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            //listen for form submission
            $('form').on('submit', function(e) {
                //prevent form from submitting and leaving page
                e.preventDefault();

                // AJAX
                $.ajax({
                    type: "POST", //type of submit
                    cache: false, //important or else you might get wrong data returned to you
                    url: "{{ route('test.onlineMake') }}", //destination
                    datatype: "html", //expected data format from process.php
                    data: $('form').serialize(), //target your form's data and serialize for a POST
                    success: function(
                        result) { // data is the var which holds the output of your process.php

                        // locate the div with #result and fill it with returned data from process.php
                        $('#div').html(result);
                    }
                });
            });
        });
    </script>

    <label for="out">Output</label>
    <textarea id='div' class="form-control" name="output" rows="10" cols="50"></textarea><br><br>

    <!--<script>
        "use strict";

        function submitForm(oFormElement) {
            var xhr = new XMLHttpRequest();
            var display = document.getElementById('div');
            xhr.onload = function() {
                display.innerHTML = xhr.responseText;
            }
            xhr.open(oFormElement.method, oFormElement.action, true);
            xhr.send(new FormData(oFormElement));
            return false;
        }
    </script>-->
    <!--<label for="out">Output</label>
    <textarea id='div' class="form-control" name="output" rows="10" cols="50"></textarea><br><br>-->

</body>

</html>
