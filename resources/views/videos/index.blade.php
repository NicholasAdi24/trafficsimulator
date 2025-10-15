@extends('layouts.user')
@section('content')
<div class="container">
    <h2>Daftar Video Latihan</h2>
    <ul>
        @foreach($videos as $video)
            <li>
                <a href="{{ url('/videos/'.$video->id) }}">{{ $video->title }}</a>
            </li>
        @endforeach
    </ul>
</div>
@endsection