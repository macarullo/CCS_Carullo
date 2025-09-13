@extends('layout')

@section('title','Contact Page')

@section('content')
    <div class="home-bg"></div>
    <div class="content-container">
        
    <h1 class="fw-bold fs-1 text-yellow">Contact Us</h1>
    <p class="fw-bold text-white">If you have any questions, please feel free to contact us.</p>


    <form action="" method="POST" class="contact-form bg-white p-4 shadow rounded mx-auto">
        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message:</label>
            <textarea name="message" rows="4" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Send</button>
    </form>

    <div class="mt-3">
        <a href="/home" class="btn btn-outline-primary m-2">Back to Home</a>
        <a href="/about" class="btn btn-outline-success m-2">Go to About Page</a>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Contact Page Loaded");

            const form = document.querySelector("form");
            form.addEventListener("submit", function(e) {
                e.preventDefault();
                alert("Form submitted successfully!");
            });
        });
    </script>
@endsection
