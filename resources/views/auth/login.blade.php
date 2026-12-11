@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    @include('partials.errors')

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <p><label>Email <input type="email" name="email" value="{{ old('email') }}"></label></p>
        <p><label>Password <input type="password" name="password"></label></p>
        <button type="submit">Login</button>
    </form>
@endsection