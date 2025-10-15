@extends('layouts.custom')
@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">✏️ Edit Video</h2>

<form action="{{ route('admin.videos.update', $video) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="title" class="form-label">Video Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $video->title) }}"
               class="form-control @error('title') is-invalid @enderror" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" id="is_tutorial" name="is_tutorial" value="1"
               class="form-check-input"
               {{ old('is_tutorial', $video->is_tutorial) ? 'checked' : '' }}>
        <label for="is_tutorial" class="form-check-label">Jadikan Video Tutorial</label>
    </div>

    <button type="submit" class="btn btn-success">💾 Save Changes</button>
    <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">⬅ Back</a>
</form>

</div>
@endsection
