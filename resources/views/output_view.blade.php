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
        $pdf->page_text(72, 18, "OES: {PAGE_NUM} of {PAGE_COUNT}", $font, 16, [0,0,0]);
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
    <h1>OES - Result</h1>

    <table class="table table-bordered">
        <tbody>
            @foreach ($data as $test_id => $output1)
                <tr>
                    <th colspan="3" style="background-color:white; color: #ed4c4c">{{ $output1[0][0]->test_id }}:
                        {{ \App\Http\Controllers\OutputController::TestName($output1[0][0]->test_id) }}
                    </th>
                </tr>
                @foreach ($output1 as $subject_code => $output)
                    <tr>
                        <th colspan="3" style="background-color:white; color: #ed4c4c">
                            {{ \App\Http\Controllers\ParameterController::subject_name($output[0]->subject_code) }}
                            : {{ $output->count() }}
                        </th>
                    </tr>

                    <thead>
                        <tr class="table-danger" style="background-color: #ed4c4c; color: white">
                            <td>#</td>
                            <td>Roll no</td>
                            <td>Mobile No.</td>
                            <td>Marks</td>
                            <td>Created at</td>
                        </tr>
                    </thead>

                    @foreach ($output ?? '' as $d)
                        <tr>
                            <th scope="row">{{ $d->id }}</th>
                            <td>{{ $d->roll_no }}</td>
                            <td>{{ $d->mobile }}</td>
                            <td>{{ $d->marks }}</td>
                            <td>{{ $d->created_at }}</td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
        </tbody>
    </table>
    <!-- h1>Page 1</h1>
<div class="page-break"></div>
<h1>Page 2</h1 -->
</body>

</html>
