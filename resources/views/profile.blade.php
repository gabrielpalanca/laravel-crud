@extends('layout.layout')

    @section('content')
        <div class="row">
            <div class="col-md-3">
                <h5>Sidebar</h5>
                <ul class="list-group">
                    <li class="list-group-item"><a href="/">Home</a></li>
                    <li class="list-group-item"><a href="/profile">Profile</a></li>
                    <li class="list-group-item"><a href="/contact">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-9">
                <h1>Profile</h1>
                <p>Name: John Doe</p>
                <p>Skills: HTML, CSS, JavaScript, Bootstrap</p>
                <p>Experience: 5 years in web development</p>
                <p>Interests: Coding, Music, Traveling</p>
            </div>
        </div>
    @endsection('content')
    