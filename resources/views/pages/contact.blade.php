@extends('layouts.app')

@section('title', 'Contact — The Hanudharaa')
@section('description', 'Contact The Hanudharaa for site visits and inquiries about residential plots in Kotda, Dholera SIR, Gujarat.')

@section('content')
<section>
    <div class="container">
        <h1 style="font-family: 'Baskervville', serif; font-size: 2.5rem; margin-bottom: 1rem; color: var(--primary);">Contact Us</h1>
        <p style="color: #666; margin-bottom: 3rem;">Book your site visit or send us an inquiry about our residential plots.</p>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <div>
                <div class="contact-form">
                    @if (session('success'))
                        <div class="alert success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert error">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert error">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('inquiry.submit') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea name="message" id="message" rows="5">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn" style="width: 100%;">Submit Inquiry</button>
                    </form>
                </div>
            </div>
            
            <div>
                <h3 style="font-family: 'Baskervville', serif; font-size: 1.75rem; margin-bottom: 1.5rem; color: var(--primary);">Contact Details</h3>
                <ul style="list-style: none; line-height: 2;">
                    <li style="margin-bottom: 1rem;"><strong>Phone / WhatsApp:</strong> +91 8586000300</li>
                    <li style="margin-bottom: 1rem;"><strong>Email:</strong> info@thehanudharaa.com</li>
                    <li style="margin-bottom: 1rem;"><strong>Corporate Office:</strong> G-192, Sector 63, Noida, Uttar Pradesh 201301</li>
                </ul>
                
                <h3 style="font-family: 'Baskervville', serif; font-size: 1.75rem; margin-top: 2rem; margin-bottom: 1.5rem; color: var(--primary);">Project Location</h3>
                <p style="line-height: 1.8;">Kotda village, Ahmedabad-Bhavnagar Highway, Dholera, Gujarat - 382455</p>
                
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14600.723991848578!2d72.120909!3d21.976384!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395f6d6f6e6e6e6e%3A0x76543210abcdef!2sThe%20Hanudharaa%2C%20Kotda%2C%20Dholera%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1782369253912!5m2!1sen!2sin" 
                    width="100%" 
                    height="300" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>
@endsection
