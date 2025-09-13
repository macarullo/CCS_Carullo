@extends('layout')

@section('title','Home Page')

@section('content')
    <div class="home-bg"></div>
    <div class="content-container">
        
        <h1 class="fw-bold fs-1 text-yellow">
            Welcome to College of Computer Studies
        </h1> 
        <br>

        <p class="lead fw-bold fs-5 text-white-shadow">
            College of Computer Studies aims to provide <br>
            quality instruction so as to produce graduates who are <br>
            equipped with the competencies required for professional <br>
            Information and Communications Technology.
        </p><br></br>

        <p class="lead fw-bold fs-5 text-white-shadow">
            Come on and be part of Matitini - 
            <span class="text-yellow-highlight">CCS</span>
        </p>
        <br>

        <div class="btn-container">
            <a href="/about" class="btn btn-outline-primary m-2">About Us</a>
            <a href="/contact" class="btn btn-outline-success m-2">Go to Contact Page</a>
        </div>
    </div>
@endsection
