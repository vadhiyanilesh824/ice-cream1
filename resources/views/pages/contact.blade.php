@extends('layouts.app')

@section('title', 'Ice Cream Blog')

@section('content')
    <!-- contact section start -->
    <div class="contact_section layout_padding" style="background-color:#f9f9f9; padding:60px 0;">
        <div class="container">
            <div class="row">
                <!-- Heading -->
                <div class="col-md-12 mb-5 text-center">
                    <h1 style="font-size:40px; font-weight:bold; color:#373736;">
                        {{ __('contact') }}
                    </h1>
                    <p style="font-size:16px; color:#555;">
                        {{ __('subtitle') }}
                    </p>
                </div>
            </div>

            <div class="row">
                <!-- Contact Form -->
                <div class="col-md-6 mb-4">


                    @if (session('success'))
                        <div id="success-message" class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif


                    <form action="{{ route('contact.submit') }}" method="POST"
                        style="background:#ffffff; padding:20px; border-radius:10px; box-shadow:0px 2px 10px rgba(0,0,0,0.1);">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" name="name" id="name" class="form-control" required
                                placeholder="Enter your name">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" name="email" id="email" class="form-control" required
                                placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message</label>
                            <textarea name="message" id="message" class="form-control" rows="5" required placeholder="Write your message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="background-color:#1E93AB; border:none;">
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Google Map -->
                <div class="col-md-6 mb-4">
                    <div
                        style="width:100%; height:400px; border-radius:10px; overflow:hidden; box-shadow:0px 2px 10px rgba(0,0,0,0.1);">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d236295.21072593905!2d70.65647503405663!3d22.273721554816284!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959c98ac71cdf0f%3A0x76dd15cfbe93ad3b!2sRajkot%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1757066412541!5m2!1sen!2sin"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact section end -->
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let message = document.getElementById('success-message');
        if (message) {
            setTimeout(function() {
                message.style.display = 'none';
            }, 3000);
    });
</script>
