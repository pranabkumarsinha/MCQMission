@extends('layouts.main')
<link rel="stylesheet" href="{{ asset('css/toastr.min.css') }}">

@section('content')
    <div class="row" style="padding: 50px 50px 50px 50px;">       
            @if (!empty($data['videos']))
                @foreach ($data['videos'] as $video)
                    <div class="col-md-4">
                        <iframe width="420" height="345" src="<?php echo $video->video_gal_link; ?>">
                        </iframe>
                        <h3 class="text-center">{{ $video->video_gal_title }}</h3>
                    </div>
                @endforeach()
            @endif
        </div>    
@endsection
