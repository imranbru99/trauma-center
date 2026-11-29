@extends('layouts.app')
@section('title', 'Contact Ridgeline')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (713) 555-0963, WhatsApp, or send a note — Houston, TX crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (713) 555-0963</p>
                <p><strong>Email:</strong> hello@ridgelinetrauma.example</p>
                <p><strong>Address:</strong> 6411 Fannin Street, Suite 1200, Houston, TX 77030</p>
                <p><strong>Hours:</strong> 24/7 trauma activation · Elective follow-ups Mon–Fri 8am–5pm · Rehab handoffs daily</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
