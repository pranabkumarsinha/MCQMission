@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="container mt-5">
        <h2 class="text-center mb-3">Progress Report</h2>

        <div class="d-flex justify-content-end mb-4">
            <a class="btn btn-primary" href="#">Export to PDF</a>
        </div>

        <table class="table table-bordered mb-5">
            <thead>               
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Question</th>
                    <th scope="col">Option-1</th>
                    <th scope="col">Option-2</th>
                    <th scope="col">Option-3</th>
                    <th scope="col">Option-4</th>
                    <th scope="col">Answer</th>
                    <th scope="col">Reply</th>                    
                </tr>
            </thead>
            <tbody>
                @if (!empty($fetchData))
                    @php
                        $serial = ($fetchData->currentpage() - 1) * $fetchData->perpage();
                    @endphp
                    @foreach ($fetchData as $test_id => $data)
                        <tr>
                            <th colspan="3" style="background-color: #F7F7F7">{{ $data[0][0]->test_id }}:
                                {{ \App\Http\Controllers\OutputController::TestName($data[0][0]->test_id) }}
                                Roll No.: {{ $data[0][0]->roll_no }}
                            </th>
                        </tr>

                        @foreach ($data as $subject_code => $dd)
                            <tr>
                                <th colspan="3" style="background-color: #F7F7F7">
                                    {{ \App\Http\Controllers\ParameterController::subject_name($dd[0]->subject_code) }}
                                    : {{ $data->count() }}
                                </th>
                            </tr>
                            @foreach ($dd ?? '' as $d)
                                <tr>
                                    <td>{{ $serial + 1 }}.</td>
                                    <td>{!! $d->question !!}</td>
                                    <td>{!! $d->option1 !!}</td>
                                    <td>{!! $d->option2 !!}</td>
                                    <td>{!! $d->option3 !!}</td>
                                    <td>{!! $d->option4 !!}</td>
                                    <td>{{ $d->answer }}</td>
                                    <td>{{ $d->reply }}</td>                                   
                                </tr>
                                @php
                                    $serial++;
                                @endphp
                            @endforeach
                        @endforeach
                    @endforeach
                @endif
            </tbody>
        </table>
        <div class="d-flex">
            {!! $fetchData->links() !!}
        </div>

    </div>
@endsection
@extends('layouts.js')
