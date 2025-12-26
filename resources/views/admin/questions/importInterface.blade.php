@extends('adminlte::page')
@extends('layouts.css')
@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card bg-light mt-3">                
                <div class="card-header">
                   Import Questions from Excel File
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
                <div class="card-body">
                    <form action="{{ route('questions.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <select class="form-control" name="subject_code">
                                <option value="">subject</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->subject_code }}" 
                                        @if ($subject->subject_code === old('subject_code'))
                                            selected
                                        @endif>{{ $subject->subject_code }}</option>
                                @endforeach                            
                            </select>
                        </div>
                        <div class="form-group">
                            <select class="form-control" name="section">
                                <option value="">section</option>
                                <option value="1">Section - A</option>
                                <option value="2">Section - B</option>                            
                            </select>
                        </div>
                        <div class="form-group">    
                            <input type="file" name="file" class="form-control">
                        </div>
                        <div class="form-group">                          
                            <button class="btn btn-success">Import Data</button>  
                        </div>                                                                   
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.js')