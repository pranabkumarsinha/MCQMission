@extends('layouts.main')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">
<style>
    h1 {
        color: green;
    }

    img {
        float: left;
        margin: 5px;
    }

    p {
        text-align: justify;
        font-size: 16px;
    }
</style>
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Download Files</h2>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 ml-auto">
                            <section class="content-header">
                                <div class="content-header-right">
                                    <form action="{{ route('about.search') }}" method="POST" role="search">
                                        {{ csrf_field() }}
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="q" placeholder="Search pages"
                                                   value="{{ isset($q)?$q:'' }}"> <span class="input-group-btn">
                                            <button type="submit" class="btn btn-default">
                                                Search
                                            </button>
                                        </span>
                                        </div>
                                    </form>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-bordered table-responsive-lg">
                <thead>
                    <tr role="row">
                        <th>Sl.No</th>
                        <th>Subject Name</th>
                        <th>Filename</th>
                    </tr>
                </thead>
                <tbody id="DataTables_Table_0">
                    @if (!empty($uploads))
                        <?php $k = 1; ?>
                        @php
                            $i = 0;
                            $serial = ($uploads->currentpage() - 1) * $uploads->perpage();
                        @endphp
                        @foreach ($uploads as $file)
                            <tr>
                                <td>{{ $serial + 1 }}.</td>
                                <td>{{ $file->subject_name }}</td>
                                <td><a
                                        href="{{ route('getFile', pathinfo(storage_path($file->upload_file_name), PATHINFO_FILENAME) . '.' . pathinfo(storage_path($file->upload_file_name), PATHINFO_EXTENSION)) }}">{{ $file->upload_file_name }}</a>
                                </td>
                            </tr>
                            <?php $k++; ?>
                            @php
                                $i++;
                                $serial++;
                            @endphp
                        @endforeach()
                    @endif
                </tbody>
            </table>
            {!! $uploads->links('pagination::bootstrap-4') !!}          
        </div>
    </div>
    @push('scripts')   

        {{-- <script>
            $(document).ready(function() {


                $("#subject_code").change(function() {
                    var subject_code = $(this).val();
                    src_placements(subject_code, 1);
                });

                $('#page_links').on('click', 'a', function(e) {
                    e.preventDefault();
                    var pageno = $(this).text();
                    var subject_code = $('#subject_code').val();
                    src_placements(pageno);
                });
            });

            function src_placements(page) {
                $.ajax({
                    type: 'GET',
                    data: {
                        subject_code: subject_code,
                        page: page
                    },
                    dataType: 'json',
                    url: "{{ url('about/uploadSearch') }}",

                    success: function(response) {
                        $('#DataTables_Table_0').html('');
                        $('#page_links').html('');
                        $('#DataTables_Table_0').html(response.html);
                        $('#page_links').html(response.links);
                    }
                });
            }
        </script> --}}

    @endpush
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
@endsection
