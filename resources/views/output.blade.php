@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="container mt-5">
        <h2 class="text-center mb-3">Progress Report</h2>

        <div class="d-flex justify-content-end mb-4">
            <a class="btn btn-primary" href="{{ URL::to('/admin/importExportViewPDF') }}">Export to PDF</a>
        </div>

        <table class="table table-bordered mb-5">
            <thead>
                <tr class="table-danger">
                    <th scope="col">#</th>
                    <th scope="col">Roll no</th>
                    <th scope="col">Mobile No.</th>
                    <th scope="col">Marks</th>
                    <th scope="col">Created at</th>
                </tr>
            </thead>
            <tbody>
                @if (!empty($outputs))
                    @php
                        $serial = ($outputs->currentpage() - 1) * $outputs->perpage();
                    @endphp
                    @foreach ($outputs as $test_id => $output1)
                        <tr>
                            <th colspan="3" style="background-color: #F7F7F7">{{ $output1[0][0]->test_id }}:
                                {{ \App\Http\Controllers\OutputController::TestName($output1[0][0]->test_id) }}
                            </th>
                        </tr>

                        @foreach ($output1 as $subject_code => $output)
                            <tr>
                                <th colspan="3" style="background-color: #F7F7F7">
                                    {{ \App\Http\Controllers\ParameterController::subject_name($output[0]->subject_code) }}
                                    : {{ $output->count() }}
                                </th>
                            </tr>
                            @foreach ($output ?? '' as $d)
                                <tr>
                                    <td>{{ $serial + 1 }}.</td>
                                    <td>{{ $d->roll_no }}</td>
                                    <td>{{ $d->mobile }}</td>
                                    <td>{{ $d->marks }}</td>
                                    <td>{{ $d->created_at }}</td>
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
            {!! $outputs->links() !!}
        </div>

    </div>
@endsection
@extends('layouts.js')
