@extends('adminlte::page')
@extends('layouts.css')
@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop
{{-- <link rel="stylesheet" href="{{ asset('vendors/plugins/bootstrap/css/bootstrap.min.css') }}">
<script src="{{ asset('vendors/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendors/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendors/dist/js/adminlte.min.js') }}"></script> --}}
@section('content')
    @if (\Session::has('error'))
        <div class="alert alert-danger">
            {{ \Session::get('error') }}
        </div>
    @endif
    <div class="row">
        <div class="col-md-4">
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">Subjects</h5>
                    <p class="card-text">{{ 'Total:' . count($subjects) }}</p>
                    <a href="{{ url('admin/subjects/') }}" class="btn btn-primary">Go to Subject</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">Chapters</h5>
                    <p class="card-text">{{ 'Total:' . count($chapters) }}</p>
                    <a href="{{ url('admin/chapters/') }}" class="btn btn-primary">Go to Chapter</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">Questions</h5>
                    <p class="card-text">{{ 'Total:' . count($questions) }}</p>
                    <a href="{{ url('admin/questions/') }}" class="btn btn-primary">Go to Question</a>
                </div>
            </div>
        </div>
    </div>
@stop
@extends('layouts.js')
