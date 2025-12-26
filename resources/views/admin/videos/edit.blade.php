@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Edit chapter</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('chapters.index') }}" title="Go back"> <i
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
    <form action="{{ route('videos.update', ['id' => $video->id]) }}" method="POST">
        @csrf

        <div class="col-xs-6 col-sm-6 col-md-6">
            <div class="form-group">
                <strong>Video Gallery Title:</strong>
                <input type="text" class="form-control" name="video_gal_title" value="{{ $video->video_gal_title }}" />
            </div>
            <div class="form-group">
                <strong>Video Gallery Link:</strong>
                <input type="text" class="form-control" name="video_gal_link" value="{{ $video->video_gal_link }}" />
            </div>
        </div>

        <div class="col-xs-6 col-sm-6 col-md-6 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
        </div>

    </form>
@endsection
@extends('layouts.js')
