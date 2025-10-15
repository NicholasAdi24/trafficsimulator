{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.custom')

@section('title', 'Profile')
@section('page_title', '👤 Profile')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white fw-semibold">
        Update Profile Information
    </div>
    <div class="card-body">
        @include('profile.partials.update-profile-information-form')
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white fw-semibold">
        Update Password
    </div>
    <div class="card-body">
        @include('profile.partials.update-password-form')
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-danger text-white fw-semibold">
        Delete Account
    </div>
    <div class="card-body">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection
