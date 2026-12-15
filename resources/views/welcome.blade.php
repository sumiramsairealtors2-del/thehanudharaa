@extends('layouts.app')

@section('title', 'The Hanudharaa — Residential Plots Kotda, Dholera SIR')
@section('description', 'The Hanudharaa offers premium plots in Kotda, Dholera SIR near the Ahmedabad-Bhavnagar Highway and Dholera SIR. Gated layout, wide roads.')
@section('ogTitle', 'The Hanudharaa – Plots in Kotda, Dholera SIR, Gujarat')
@section('ogDescription', 'The Hanudharaa offers gated residential plots in Dholera Smart City, Kotda, Gujarat. Near Dholera SIR. Highway-front. Book your site visit today.')
@section('canonical', 'https://thehanudharaa.com/')

@section('styles')
<style>
    .scheme-jsonld { display: none; }
</style>
@endsection

@section('content')

<!-- Schema Markup -->
<script type="application/ld+json" class="scheme-jsonld">
{
  "@@context": "https://schema.org",
  "@@type": ["RealEstateListing", "Accommodation"],
  "@@id": "https://thehanudharaa.com/#listing",
  "name": "The Hanudharaa - Residential Plots in Dholera SIR, Kotda",
  "description": "The Hanudharaa is a gated, freehold residential plotted township in Kotda, Dholera, Gujarat, positioned on the Ahmedabad-Bhavnagar Highway near the outer edge of the Dholera Special Investment Region (SIR). Surveyed grid-pattern plots start from 113 sq. yards, priced at Rs 9,999 per sq. yard, with boundary wall, manned security entry, paved internal roads, green belts, and rainwater harvesting.",
  "url": "https://thehanudharaa.com/",
  "image": [
    "{{ asset('assets/img/banner.webp') }}",
    "{{ asset('assets/img/hanudaraa/Plot_View.webp') }}"
  ],
  "datePosted": "2026-06-26",
  "floorSize": {
    "@@type": "QuantitativeValue",
    "value": 113,
    "unitCode": "YDK",
    "unitText": "sq. yards (minimum plot size)"
  },
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "Kotda, Ahmedabad-Bhavnagar Highway",
    "addressLocality": "Dholera",
    "addressRegion": "Gujarat",
    "postalCode": "382455",
    "addressCountry": "IN"
  },
  "geo": {
    "@@type": "GeoCoordinates",
    "latitude": "21.976384",
    "longitude": "72.120909"
  },
  "offers": {
    "@@type": "Offer",
    "url": "{{ route('contact') }}",
    "priceCurrency": "INR",
    "price": "1129887",
    "priceValidUntil": "2026-12-31",
    "availability": "https://schema.org/InStock",
    "businessFunction": "http://purl.org/goodrelations/v1#Sell",
    "priceSpecification": {
      "@@type": "UnitPriceSpecification",
      "price": "9999",
      "priceCurrency": "INR",
      "unitText": "per sq. yard",
      "referenceQuantity": {
        "@@type": "QuantitativeValue",
        "value": 1,
        "unitCode": "YDK",
        "unitText": "sq. yard"
      }
    },
    "seller": {
      "@@id": "https://thehanudharaa.com/#organization"
    }
  },
  "additionalProperty": [
    {
      "@@type": "PropertyValue",
      "name": "Plot Type",
      "value": "Open Residential Plot (Land Parcel)"
    },
    {
      "@@type": "PropertyValue",
      "name": "Price per sq. yard",
      "value": "9999",
      "unitText": "INR"
    },
    {
      "@@type": "PropertyValue",
      "name": "Minimum Plot Size",
      "value": "113",
      "unitText": "sq. yards"
    },
    {
      "@@type": "PropertyValue",
      "name": "Land Status",
      "value": "NA (Non-Agricultural) approved"
    },
    {
      "@@type": "PropertyValue",
      "name": "Ownership",
      "value": "Freehold, individual title per plot"
    }
  ]
}
</script>

<header>
    <nav class="nav-container container">
        <div class="logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('assets/img/TheHanuDharaa_logo.webp') }}" alt="The Hanudharaa Logo" height="60">
            </a>
        </div>
        <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#amenities">Amenities</a></li>
            <li><a href="#layout">Layout Plan</a></li>
            <li><a href="#price">Price List</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
        <a href="tel:+918586000300" class="nav-cta">+91 8586 000 300</a>
    </nav>
</header>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h1>The Hanudharaa — Residential Plots in Kotda, Dholera SIR</h1>
        <p>Gated, freehold plotted township on the Ahmedabad-Bhavnagar Highway, near the outer edge of Dholera SIR, Gujarat. Plots from 113 sq. yards at Rs 9,999 per sq. yard.</p>
        <a href="{{ route('contact') }}" class="btn">Book Site Visit</a>
        <a href="{{ route('contact') }}" class="btn btn-outline" style="margin-left: 1rem;">Enquire Now</a>
    </div>
</section>

<!-- About -->
<section id="about">
    <div class="container">
        <h2>About The Hanudharaa</h2>
        <p class="section-subtitle">A gated, freehold residential plotted township in Kotda village, Dholera, Gujarat.</p>
        <div class="grid-3">
            <div class="card">
                <img src="{{ asset('assets/img/hanudaraa/Plot_View.webp') }}" alt="Plot View">
                <h3>Freehold Plots</h3>
                <p>Individual title ownership. Minimum plot size 113 sq. yards. NA (Non-Agricultural) approved land.</p>
            </div>
            <div class="card">
                <img src="{{ asset('assets/img/hanudaraa/Highway.webp') }}" alt="Highway">
                <h3>Highway Connectivity</h3>
                <p>On the Ahmedabad-Bhavnagar Highway (NH-751 corridor). ~130-135 km from Ahmedabad (~60 min).</p>
            </div>
            <div class="card">
                <img src="{{ asset('assets/img/hanudaraa/Night_View.webp') }}" alt="Night View">
                <h3>Gated Township</h3>
                <p>5 acres, grid-pattern layout with internal roads, boundary wall, single manned entry point.</p>
            </div>
        </div>
    </div>
</section>

<!-- Amenities -->
<section id="amenities">
    <div class="container">
        <h2>Amenities & Connectivity</h2>
        <p class="section-subtitle">Everything you need within reach.</p>
        <div class="grid-3">
            <div class="card">
                <img src="{{ asset('assets/img/aiport.jpg') }}" alt="Airport">
                <h3>Dholera International Airport</h3>
                <p>~45 min drive to site (under construction).</p>
            </div>
            <div class="card">
                <img src="{{ asset('assets/img/highway.jpg') }}" alt="Highway">
                <h3>Ahmedabad-Bhavnagar Highway</h3>
                <p>Direct highway access via NH-751 corridor.</p>
            </div>
            <div class="card">
                <img src="{{ asset('assets/img/metro.jpg') }}" alt="Metro">
                <h3>Metro Connectivity</h3>
                <p>Planned metro connectivity to the region.</p>
            </div>
            <div class="card">
                <img src="{{ asset('assets/img/sea_port.jpg') }}" alt="Sea Port">
                <h3>Sea Port</h3>
                <p>Near Dholera port development.</p>
            </div>
            <div class="card">
                <img src="{{ asset('assets/img/solar_plat.jpg') }}" alt="Solar Plant">
                <h3>Solar Plant</h3>
                <p>Renewable energy infrastructure in the region.</p>
            </div>
            <div class="card">
                <img src="{{ asset('assets/img/hospital.jpeg') }}" alt="Hospital">
                <h3>Hospital</h3>
                <p>Healthcare facilities nearby.</p>
            </div>
        </div>
    </div>
</section>

<!-- Price -->
<section id="price">
    <div class="container">
        <h2>Price List</h2>
        <p class="section-subtitle">Transparent pricing. Freehold ownership.</p>
        <div class="grid-3">
            <div class="card" style="text-align: center;">
                <h3>Rs 9,999</h3>
                <p style="font-size: 0.9rem; color: #666;">per sq. yard</p>
                <p style="margin-top: 1rem;"><strong>Minimum plot:</strong> 113 sq. yards</p>
                <p style="margin-top: 1rem;"><strong>Total from:</strong> Rs 11,29,887</p>
                <a href="{{ route('contact') }}" class="btn" style="width: 100%;">Get Price List</a>
            </div>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact">
    <div class="container">
        <h2>Contact Us</h2>
        <p class="section-subtitle">Book your site visit today.</p>
        <div class="contact-form">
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
                    <textarea name="message" id="message" rows="4">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Submit Inquiry</button>
            </form>
        </div>
        <div style="margin-top: 3rem; text-align: center;">
            <p><strong>Phone / WhatsApp:</strong> +91 8586000300</p>
            <p><strong>Email:</strong> info@thehanudharaa.com</p>
            <p><strong>Corporate Office:</strong> G-192, Sector 63, Noida, Uttar Pradesh 201301</p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="grid-3">
            <div>
                <h3>The Hanudharaa</h3>
                <p>Gated, freehold residential plotted township in Kotda village, Dholera SIR, Gujarat, India.</p>
            </div>
            <div>
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('terms') }}">Terms & Conditions</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('disclaimer') }}">Disclaimer</a></li>
                </ul>
            </div>
            <div>
                <h3>Contact</h3>
                <ul>
                    <li>+91 8586000300</li>
                    <li>info@thehanudharaa.com</li>
                    <li>G-192, Sector 63, Noida, UP 201301</li>
                </ul>
            </div>
        </div>
        <div class="bottom">
            &copy; {{ date('Y') }} The Hanudharaa. All rights reserved.
        </div>
    </div>
</footer>

@endsection

@section('scripts')
<script>
console.log('The Hanudharaa site loaded');
</script>
@endsection
