@extends('layouts.app')
@section('title', 'Log in')

@section('content')
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<form class="card card-body" method="POST" action="{{ route('login') }}">
    @csrf
    <h1 class="h3 mb-3">Log in</h1>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control @error('password') is-invalid @enderror" id="password" type="password" name="password" required>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-check mb-3">
        <input class="form-check-input" id="remember" type="checkbox" name="remember">
        <label class="form-check-label" for="remember">Remember me</label>
    </div>
    <button class="btn btn-primary w-100">Log in</button>
</form>
</div></div>
@endsection
