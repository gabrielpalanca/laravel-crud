@extends('layout.layout')

@section('content')
    <h1>Edit Users Page</h1>

    @if(session('success_message'))
    <div class="alert alert-success" role="alert">
        {{ session('success_message') }}
    </div>
    @endif

    <form action="{{ route('users.update') }}" method="POST" class="p-4 rounded-0 shadow-sm m-5">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Name:</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password:</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="enter new passsword" required>
    </div>

    <button type="submit" class="btn btn-primary">Edit User</button>
    </form>
@endsection