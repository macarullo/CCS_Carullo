@extends('layout')

@section('title','About Page')

@section('content')
    <div class="home-bg"></div>
    <div class="content-container">
        
    <h1 class="fw-bold fs-1 about-title">About Us</h1><br>

    <p class="lead fs-4 about-text">
        This page tells you more about CCS Department.
    </p><br>

    <ul class="lead fw-bold fs-5 list-unstyled mb-4 about-list">
        <li class="fs-3">COURSES OFFERED</li><br>
        <li>BS in Information Technology</li>
        <li>BS in Computer Science</li>
        <li>BS in Library and Information Science</li>
        <li>BS in Information System</li>
    </ul>

    <div class="btn-container">
        <a href="/home" class="btn btn-outline-primary mx-2">Back to Home</a>
        <a href="/contact" class="btn btn-outline-success mx-2">Go to Contact Page</a>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("About Page Loaded");
    });
</script>
@endsection
