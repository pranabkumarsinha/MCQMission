@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Add New Master User</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('users.index') }}" title="Go back"> <i
                        class="fas fa-backward "></i> </a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>User ID:</strong>
                    <textarea class="form-control" style="height:50px" name="user_name"
                              placeholder="user ID">{{ old('user_name') }}</textarea>
                    <button class="btn btn-primary" name="user_id">Generate User ID</button>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Email:</strong>
                    <textarea class="form-control" style="height:50px" name="email"
                              placeholder="Email">{{ old('email') }}</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>

    </form>
@endsection
<script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
<script type="text/javascript">

    jQuery(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        jQuery('button[name="user_id"]').on('click', function (e) {

            e.preventDefault();

            $.ajax({
                type:'POST',
                url:"{{ route('users.getUserid') }}",
                success: function (data) {
                    console.log(data.user_id);
                    $('textarea[name="user_name"]').val(data.user_id);
                }
            });
        });

    });
</script>
@extends('layouts.js')