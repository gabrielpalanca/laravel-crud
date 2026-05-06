@extends('layout.layout')
@section('content')
    <h1>Users Page</h1>
    <a href="{{ route('users.form') }}" class="btn btn-sm btn-outline-secondary my-3">Create New User</a>

    @if(session('success_message'))
    <div class="alert alert-success" role="alert">
        {{ session('success_message') }}
    </div>
    @endif

    <table class="table table-tripped">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th></th>
        </tr>
        @if($users->isEmpty())
            <tr>
                <td colspan="3">No users found.</td>
            </tr>
        @else
            @foreach($users as $user)
                <tr>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>

                    <form action="{{ route('users.edit', $user->id) }} "method="POST" style="display:inline">
                            @csrf
                            @method('PUT')
                        <button class="btn btn-primary" type="submit"
                        onclick="return confirm('Are you sure you want to edit?')">
                            Edit
                        </button>
                        </form>
                        

                        <form action="{{ route('users.delete', $user->id) }} "method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                        <button class="btn btn-danger" type="submit"
                        onclick="return confirm('Are you sure you want to delete?')">
                            Delete
                        </button>
                        </form>

                    </td>
                </tr>
               
            @endforeach
        @endif
    </table>
@endsection('content')