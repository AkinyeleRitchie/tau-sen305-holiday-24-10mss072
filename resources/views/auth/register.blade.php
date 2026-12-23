@extends('layouts.app')
@section('title', 'Register')

@section('content')
<form class="card" method="POST" action="{{ route('register') }}">
    @csrf
    <h1>Create account</h1>
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name') }}" required autofocus>
    @error('name') <small class="error">{{ $message }}</small> @enderror

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @error('email') <small class="error">{{ $message }}</small> @enderror

    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    @error('password') <small class="error">{{ $message }}</small> @enderror

    <label for="password_confirmation">Confirm password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" required>
    <button>Register</button>
</form>
@endsection
