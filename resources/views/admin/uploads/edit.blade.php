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
    <form action="{{ route('chapters.update', ['id' => $chapter->id]) }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>Subject name:</strong>
                    <select class="form-control" name="subject_code">
                        <option value="">Select</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}"
                            @if($subject->id == $chapter->subject_code)
                                selected
                            @endif
                            >{{ $subject->subject_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="form-group">
                    <strong>chapter description:</strong>
                    <textarea class="form-control" style="height:50px" name="chapter_description"
                              placeholder="chapter description">{{ $chapter->chapter_description }}</textarea>
                </div>
            </div>

            <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>

    </form>
@endsection
@extends('layouts.js')
