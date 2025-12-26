@extends('adminlte::page')
@extends('layouts.css')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
@section('content')
    <script type="text/javascript" id="MathJax-script" async
            src="{{ asset('mathjax/es5/tex-mml-chtml.js') }}">
    </script>
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Test Setup</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-success" href="{{ route('parameters.create') }}" title="Create a test"> <i
                        class="fas fa-plus-circle"></i>
                </a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="alert alert-danger">
            <p>{{ $message }}</p>
        </div>
    @endif

    <hr>

    <table class="table table-bordered table-responsive-lg">
        <tr>
            <th>No</th>
            <th>Test ID</th>
            <th>Tag Test</th>
            <th>Test Name</th>
            <th>Subject Code - 1</th>
            <th>QNOs</th>
            <th>Subject Code - 2</th>
            <th>QNOs</th>
            <th>Subject Code - 3</th>
            <th>QNOs</th>
            <th>Subject Code - 4</th>
            <th>QNOs</th>
            <th>Subject Code - 5</th>
            <th>QNOs</th>
            <th>Duration</th>
            <th>Start Hour</th>
            <th>Start Minutes</th>
            <th>PIN</th>
            <th>Actions</th>
        </tr>
        @php
            $i = ($parameters->currentpage()-1)* $parameters->perpage() + 1;
        @endphp

        @foreach ($parameters as $parameter)
            <tr>
                <td>{{ $i }}
                    <input type="hidden" id="{{ $parameter->id  }}" value="{{ $parameter->id  }}">
                </td>
                <td>{{ $parameter->id }}</td>
                <td>
                    <input class="checkbox-inline" type="checkbox"
                           id="{{ $parameter->id }}" {{ $parameter->tag == 1? "checked": "" }}>
                </td>
                <td>{{ $parameter->test_name }}</td>
                <td>{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field1) }}</td>
                <td>{{ $parameter->qno1 }}</td>
                <td>{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field2) }}</td>
                <td>{{ $parameter->qno2 }}</td>
                <td>{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field3) }}</td>
                <td>{{ $parameter->qno3 }}</td>
                <td>{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field4) }}</td>
                <td>{{ $parameter->qno4 }}</td>
                <td>{{ \App\Http\Controllers\ParameterController::subject_name($parameter->field5) }}</td>
                <td>{{ $parameter->qno5 }}</td>
                <td>{{ $parameter->duration }}</td>
                <td>{{ $parameter->start_hour }}</td>
                <td>{{ $parameter->start_min }}</td>
                <td>{{ $parameter->pin }}</td>
                <td>
                    <a href="{{ route('parameters.destroy', ['id' => $parameter->id]) }}" class="button delete-confirm">
                        <i class="fas fa-trash fa-lg text-danger"></i>
                    </a>
                </td>
            </tr>
            @php
                $i++;
            @endphp
        @endforeach
    </table>

    {!! $parameters->links("pagination::bootstrap-4") !!}
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}")
        @endif
    </script>
    <!--script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script-->
    <script src="{{ asset('js/sweetalert.min.js') }}"></script>
    <script>
        $('.delete-confirm').on('click', function (event) {
            event.preventDefault();
            const url = $(this).attr('href');
            swal({
                title: 'Are you sure?',
                text: 'This record and it`s details will be permanantly deleted!',
                icon: 'warning',
                buttons: ["Cancel", "Yes!"],
            }).then(function (value) {
                if (value) {
                    window.location.href = url;
                }
            });
        });
    </script>
    <script type="text/javascript">

        jQuery(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click', '.checkbox-inline', function () {

                let id = $(this).attr("id");
                let checked = $(this).is(':checked') ? 1 : 0;

                jQuery.ajax({
                    url: "{{ route('parameters.updateTag') }}",
                    type: "POST",
                    data: {id: id, checked: checked},
                    success: function (data) {
                        console.log(data.ok);
                        swal({
                            title: "Test Setup",
                            text: data.ok,
                            icon: "success",
                        });
                    }
                });
            });
        });
    </script>
@endsection
@extends('layouts.js')