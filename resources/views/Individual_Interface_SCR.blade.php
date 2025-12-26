@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="container mt-5">
        <h2 class="text-center mb-3">Individual Progress Report</h2>

        <div class="d-flex justify-content-end mb-4">
            <form action="{{ route('createIndividualOutputPDF') }}" method="POST">

                @csrf
                @foreach ($results as $result)
                    <div>
                        <input type="hidden" name="test_id" value="{{ $result->test_id }}">
                        <input type="hidden" name="roll_no" value="{{ $result->roll_no }}">
                        <input type="hidden" name="created_at" value="{{ $result->created_at }}">
                    </div>
                @endforeach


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
                <button class="btn btn-primary" type="submit">Export to PDF</button>
            </form>    
        </div>
    </div>
@endsection
@extends('layouts.js')