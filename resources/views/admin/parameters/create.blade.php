@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Add New Test</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route('parameters.index') }}" title="Go back"> <i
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

    <form action="{{ route('parameters.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-xs-10 col-sm-10 col-md-10">
                <!--Card-->
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <div class="form-group">
                            <strong>Test Name</strong>
                            <div class="form-group">
                                <input class="form-control" type="text" name="test_name" placeholder="Test Name"
                                       value="{{ old('test_name') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <!--Card-->
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <h4 class="card-title"><strong>Setup for Subject 1</strong></h4>
                        <div class="input-group">
                            <select class="form-control subject_code1-form-search" name="subject_code1">
                                <option value="">Select</option>
                                @foreach ($subjects as $subject)
                                    <option
                                        value="{{ $subject->id }}" {{ (old("subject_code1") == $subject->id ? "selected":"") }}>{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-prepend">
                                <span class="input-group-text">-</span>
                            </div>
                            <input type="text" class="form-control" name="qno1" placeholder="No. of questions"
                                   value="{{ old("qno1") }}">
                        </div>
                    </div>
                </div>

                <!--Card-->
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <h4 class="card-title"><strong>Setup for Subject 2</strong></h4>
                        <div class="input-group">
                            <select class="form-control subject_code2-form-search" name="subject_code2">
                                <option value="">Select</option>
                                @foreach ($subjects as $subject)
                                    <option
                                        value="{{ $subject->id }}" {{ (old("subject_code2") == $subject->id ? "selected":"") }}>{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-prepend">
                                <span class="input-group-text">-</span>
                            </div>
                            <input type="text" class="form-control" name="qno2" placeholder="No. of questions"
                                   value="{{ old("qno2") }}">
                        </div>
                    </div>
                </div>

                <!--Card-->
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <h4 class="card-title"><strong>Setup for Subject 3</strong></h4>
                        <div class="input-group">
                            <select class="form-control subject_code3-form-search" name="subject_code3">
                                <option value="">Select</option>
                                @foreach ($subjects as $subject)
                                    <option
                                        value="{{ $subject->id }}" {{ (old("subject_code3") == $subject->id ? "selected":"") }}>{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-prepend">
                                <span class="input-group-text">-</span>
                            </div>
                            <input type="text" class="form-control" name="qno3" placeholder="No. of questions"
                                   value="{{ old("qno3") }}">
                        </div>
                    </div>
                </div>

                <!--Card-->
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <h4 class="card-title"><strong>Setup for Subject 4</strong></h4>
                        <div class="input-group">
                            <select class="form-control subject_code4-form-search" name="subject_code4">
                                <option value="">Select</option>
                                @foreach ($subjects as $subject)
                                    <option
                                        value="{{ $subject->id }}" {{ (old("subject_code4") == $subject->id ? "selected":"") }}>{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-prepend">
                                <span class="input-group-text">-</span>
                            </div>
                            <input type="text" class="form-control" name="qno4" placeholder="No. of questions"
                                   value="{{ old("qno4") }}">
                        </div>
                    </div>
                </div>

                <!--Card-->
                <div class="card">
                    <!--Card content-->
                    <div class="card-body">
                        <!--Title-->
                        <h4 class="card-title"><strong>Setup for Subject 5</strong></h4>
                        <div class="input-group">
                            <select class="form-control subject_code5-form-search" name="subject_code5">
                                <option value="">Select</option>
                                @foreach ($subjects as $subject)
                                    <option
                                        value="{{ $subject->id }}" {{ (old("subject_code5") == $subject->id ? "selected":"") }}>{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-prepend">
                                <span class="input-group-text">-</span>
                            </div>
                            <input type="text" class="form-control" name="qno5" placeholder="No. of questions"
                                   value="{{ old("qno5") }}">
                        </div>
                        <div class="form-group">
                            <strong>Starting Hour</strong>
                            <select class="form-control start_hour-form-search" name="start_hour">
                                <option value="">Select</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                                <option value="9">9</option>
                                <option value="10">10</option>
                                <option value="11">11</option>
                                <option value="12">12</option>
                                <option value="13">13</option>
                                <option value="14">14</option>
                                <option value="15">15</option>
                                <option value="16">16</option>
                                <option value="17">17</option>
                                <option value="18">18</option>
                                <option value="19">19</option>
                                <option value="20">20</option>
                                <option value="21">21</option>
                                <option value="22">22</option>
                                <option value="23">23</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <strong>Starting Minute</strong>
                            <select class="form-control start_min-form-search" name="start_min">
                                <option value="">Select</option>
                                <option value="0">0</option>
                                <option value="10">10</option>
                                <option value="15">15</option>
                                <option value="20">20</option>
                                <option value="25">25</option>
                                <option value="30">30</option>
                                <option value="35">35</option>
                                <option value="40">40</option>
                                <option value="45">45</option>
                                <option value="50">50</option>
                                <option value="55">55</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <strong>Duration (in Seconds)</strong>
                            <div class="form-group">
                                <input class="form-control" type="text" name="duration" placeholder="duration"
                                       value="{{ old('duration') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <strong>PIN</strong>
                            <div class="form-group">
                                <input class="form-control" type="text" name="pin" placeholder="pin"
                                       value="{{ old('pin') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </form>
    <script src="{{ asset('js/jquery-3.5.1.min.js') }}"></script>
@endsection
@extends('layouts.js')
