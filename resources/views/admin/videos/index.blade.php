@extends('layouts.custom')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">📂 All Uploaded Videos</h2>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">➕ Upload New Video</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width:60%">Title</th>
                        <th style="width:40%" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $video)
                        <tr>
                            <td>{{ $video->title }}</td>

                            <td class="text-center">
                                <a href="{{ route('admin.threats.index', $video) }}" class="btn btn-warning btn-sm">⚡ Mark Threats</a>
                                <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-info btn-sm">✏️ Edit</a>
                                <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this video?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑 Delete</button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted">No videos uploaded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
