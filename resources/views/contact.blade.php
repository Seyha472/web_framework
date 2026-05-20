@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section class="hero">
        <h1 class="section-title">Contact Our Team</h1>
        <p class="section-intro">Have a question about our furniture collection or want help choosing the right piece? Send us a message and we will reply within one business day.</p>
    </section>

    <section class="contact-panel">
        <div class="contact-box">
            <h3>Visit Us</h3>
            <p>123 Maple Avenue<br>Furniture City, FC 56789</p>
            <p><strong>Phone:</strong> <a href="tel:+1234567890">+1 (234) 567-890</a></p>
            <p><strong>Email:</strong> <a href="mailto:hello@furnitureshop.com">hello@furnitureshop.com</a></p>
            <p><strong>Hours:</strong><br>Mon - Fri: 9:00 AM - 6:00 PM<br>Sat: 10:00 AM - 5:00 PM</p>
        </div>

        <form>
            <label for="name">Full Name</label>
            <input id="name" type="text" placeholder="Your name">

            <label for="email">Email Address</label>
            <input id="email" type="email" placeholder="you@example.com">

            <label for="message">Message</label>
            <textarea id="message" rows="6" placeholder="Tell us how we can help"></textarea>

            <button type="button">Send Message</button>
        </form>
    </section>
@endsection
