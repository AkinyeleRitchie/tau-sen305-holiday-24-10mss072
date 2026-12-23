@extends('layouts.app')
@section('title', 'Log in')

@section('content')
<form class="card" method="POST" action="{{ route('login') }}">
    @csrf
    <h1>Log in</h1>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email') <small class="error">{{ $message }}</small> @enderror

    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    @error('password') <small class="error">{{ $message }}</small> @enderror

    <label><input type="checkbox" name="remember"> Remember me</label>
    <button>Log in</button>
</form>
@endsection
