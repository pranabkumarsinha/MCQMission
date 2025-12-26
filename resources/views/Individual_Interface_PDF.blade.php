<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PDF Demo in Laravel 7</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <style>
        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <script type="text/php">
    // New Version

    if ( isset($pdf) ) {
        $font = $fontMetrics->getFont("helvetica", "bold");
        $pdf->page_text(72, 18, "OES: {PAGE_NUM} of {PAGE_COUNT}", $font, 6, array(0,0,0));
    }

    /*
    if (isset($pdf)) {
        $x = 250;
        $y = 10;
        $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
        $font = $fontMetrics->getFont("helvetica", "bold");
        $size = 14;
        $color = array(255,0,0);
        $word_space = 0.0;  //  default
        1$char_space = 0.0;  //  default
        $angle = 0.0;   //  default
        $pdf->page_text($x, $y, $text, $font, $size, $color, $word_space, $char_space, $angle);
    }
    */

</script>
    <h1>INDIVIDUAL OES - Result</h1>

    <table class="table table-bordered mb-5">
        <thead>
            <tr class="table-danger">
                <th scope="col">#</th>
                <th scope="col">Question</th>
                <th scope="col">Answer</th>
                <th scope="col">Reply</th>
            </tr>
        </thead>
        <tbody>
            @php
                $flag = true;
                $i = 1;
            @endphp
            @foreach ($results as $result)
                <?php
                    if ($flag == true) {
                        ?>
                <tr>
                    <th colspan="3" style="background-color: #F7F7F7">{{ $result->test_id }}:
                        {{ \App\Http\Controllers\OutputController::TestName($result->test_id) }}
                        Roll No: {{ $result->roll_no }}</th>
                </tr>
                <?php  
                        $flag = false;  
                    }                            
                    ?>
                <tr>
                    <th scope="row">{{ $i }}</th>
                    <td>{!! $result->question !!}</td>
                    <td>{{ $result->answer }}</td>
                    <td>{{ $result->reply }}</td>
                </tr>
                @php
                    $i++;
                @endphp
            @endforeach
        </tbody>
    </table>
    <h1>Page 1</h1>
    <div class="page-break"></div>
    <h1>Page 2</h1>
</body>

</html>
