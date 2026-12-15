@extends('layouts.app')

@section('content')

<!-- Schema Markup -->
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": ["RealEstateListing", "Accommodation"],
  "@@id": "https://thehanudharaa.com/#listing",
  "name": "The Hanudharaa - Residential Plots in Dholera SIR, Kotda",
  "description": "The Hanudharaa is a gated, freehold residential plotted township in Kotda, Dholera, Gujarat, positioned on the Ahmedabad-Bhavnagar Highway near the outer edge of the Dholera Special Investment Region (SIR). Surveyed grid-pattern plots start from 113 sq. yards, priced at Rs 9,999 per sq. yard, with boundary wall, manned security entry, paved internal roads, green belts, and rainwater harvesting.",
  "url": "{{ url('/') }}",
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
    "url": "{{ url('/contact') }}",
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
    { "@@type": "PropertyValue", "name": "Plot Type", "value": "Open Residential Plot (Land Parcel)" },
    { "@@type": "PropertyValue", "name": "Price per sq. yard", "value": "9999", "unitText": "INR" },
    { "@@type": "PropertyValue", "name": "Minimum Plot Size", "value": "113", "unitText": "sq. yards" },
    { "@@type": "PropertyValue", "name": "Land Status", "value": "NA (Non-Agricultural) Approved" },
    { "@@type": "PropertyValue", "name": "Ownership Type", "value": "Freehold" },
    { "@@type": "PropertyValue", "name": "Layout Type", "value": "Surveyed, Grid-Pattern Gated Township" }
  ],
  "amenityFeature": [
    { "@@type": "LocationFeatureSpecification", "name": "Gated Township", "value": true },
    { "@@type": "LocationFeatureSpecification", "name": "Manned Security Entry", "value": true },
    { "@@type": "LocationFeatureSpecification", "name": "Wide Internal Roads", "value": true },
    { "@@type": "LocationFeatureSpecification", "name": "Landscaped Green Belts", "value": true },
    { "@@type": "LocationFeatureSpecification", "name": "Street Lighting", "value": true },
    { "@@type": "LocationFeatureSpecification", "name": "Rainwater Harvesting", "value": true },
    { "@@type": "LocationFeatureSpecification", "name": "Two-Way Internal Roads", "value": true },
    { "@@type": "LocationFeatureSpecification", "name": "Direct Highway Frontage (NH-751)", "value": true }
  ]
}
</script>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "RealEstateAgent",
  "@@id": "https://thehanudharaa.com/#organization",
  "name": "The Hanudharaa",
  "alternateName": "Sumiram Sai Realtors",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('assets/img/Festive Hanudharaa Christmas Logo.png') }}",
  "image": "{{ asset('assets/img/banner.webp') }}",
  "description": "The Hanudharaa offers gated, freehold residential plots in Kotda, Dholera, Gujarat, near the Dholera Special Investment Region (SIR), on the Ahmedabad-Bhavnagar Highway. Plots start from 113 sq. yards at Rs 9,999 per sq. yard.",
  "telephone": "+91-8586000300",
  "email": "info@thehanudharaa.com",
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "G-192, Sector 63",
    "addressLocality": "Noida",
    "addressRegion": "Uttar Pradesh",
    "postalCode": "201301",
    "addressCountry": "IN"
  },
  "geo": { "@@type": "GeoCoordinates", "latitude": "21.976383", "longitude": "72.120909" },
  "openingHoursSpecification": {
    "@@type": "OpeningHoursSpecification",
    "dayOfWeek": ["Monday", "Tuesday", "Thursday", "Friday", "Saturday", "Sunday"],
    "opens": "10:00",
    "closes": "19:00"
  },
  "areaServed": { "@@type": "Place", "name": "Dholera Special Investment Region, Gujarat, India" },
  "sameAs": [
    "https://www.facebook.com/TheHanuDharaa",
    "https://www.instagram.com/thehanudharaaofficial",
    "https://www.linkedin.com/company/the-hanudhara/",
    "https://in.pinterest.com/thehanudharaa/",
    "https://x.com/TheHanuDharaa"
  ]
}
</script>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "WebSite",
  "@@id": "https://thehanudharaa.com/#website",
  "name": "The Hanudharaa",
  "url": "{{ url('/') }}",
  "publisher": { "@@id": "https://thehanudharaa.com/#organization" },
  "inLanguage": "en-IN"
}
</script>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    { "@@type": "Question", "name": "Where exactly is The Hanudharaa located?", "acceptedAnswer": { "@@type": "Answer", "text": "In Kotda village, directly on the Ahmedabad–Bhavnagar Highway (NH-751 corridor), near the outer boundary of the Dholera Special Investment Region, Gujarat." } },
    { "@@type": "Question", "name": "Is the project inside Dholera SIR or just near it?", "acceptedAnswer": { "@@type": "Answer", "text": "The project is positioned near the outer boundary of Dholera SIR. Buyers should confirm exact zoning classification for any specific plot with the sales team and local land records." } },
    { "@@type": "Question", "name": "How far is The Hanudharaa from Ahmedabad?", "acceptedAnswer": { "@@type": "Answer", "text": "Approximately 130–135 km, roughly a 60-minute drive via the operational NH-751 expressway." } },
    { "@@type": "Question", "name": "Are the plots freehold or leasehold?", "acceptedAnswer": { "@@type": "Answer", "text": "Freehold. Buyers receive independent ownership of their specific plot." } },
    { "@@type": "Question", "name": "Is the land NA (Non-Agricultural) approved?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes, the underlying land has undergone NA conversion for residential use. Buyers should independently verify this documentation." } }
  ]
}
</script>

<header id="header">
    <a href="{{ url('/') }}" class="brand" rel="noreferrer">
        <img src="{{ asset('assets/img/Festive Hanudharaa Christmas Logo.png') }}" alt="The Hanudharaa Logo" width="180">
    </a>
    <nav>
        <a href="#about">About</a>
        <a href="#amenities">Amenities</a>
        <a href="#layout-price">Layout Plan</a>
        <a href="#layout-price">Price List</a>
        <a href="{{ route('blog.index') }}">Blog</a>
        <a href="#contact">Contact</a>
        <a href="tel:+918586000300" class="nav-cta"> +91 8586 000 300</a>
    </nav>
    <div class="hamburger" id="hamBtn" aria-label="Open menu">
        <span></span><span></span><span></span>
    </div>
</header>

<div class="mob-nav" id="mobNav">
    <button class="close-btn" id="closeNav">&#10005;</button>
    <a href="#about" onclick="closeMobNav()">About</a>
    <a href="#growth-corridor" onclick="closeMobNav()">Shanghai Vision</a>
    <a href="#companies" onclick="closeMobNav()">Industries</a>
    <a href="#explore" onclick="closeMobNav()">Virtual Tour</a>
    <a href="#amenities" onclick="closeMobNav()">Amenities</a>
    <a href="#gallery" onclick="closeMobNav()">Gallery</a>
    <a href="#faq" onclick="closeMobNav()">FAQ</a>
    <a href="#contact" onclick="closeMobNav()">Contact</a>
    <a href="#footer" onclick="closeMobNav()" style="background:var(--grad);color:var(--bg);padding:12px 32px;border-radius:2px;font-weight:700;font-size:0.95rem">Invest Now</a>
</div>

<div id="grab-offer-tab">
    <button onclick="openInquiry()">&#10022; Grab the Offer &#10022;</button>
</div>

<!-- ===== INQUIRY PANEL ===== -->
<div id="inquiry-panel">
    <div class="inq-header">
        <span>Get <span>Exclusive</span> Offer</span>
        <button class="close-inq" onclick="closeInquiry()">&#10005;</button>
    </div>
    <form class="inq-form" id="inqForm" novalidate>
        <div class="field-group">
            <label>Full Name *</label>
            <input type="text" id="inqName" placeholder="Your full name">
            <span class="field-error" id="inqNameErr">Please enter your full name.</span>
        </div>
        <div class="field-group">
            <label>Email Address *</label>
            <input type="email" id="inqEmail" placeholder="your@email.com">
            <span class="field-error" id="inqEmailErr">Please enter a valid email address.</span>
        </div>
        <div class="field-group">
            <label>Phone Number *</label>
            <input type="tel" id="inqPhone" placeholder="+91 00000 00000" maxlength="10">
            <span class="field-error" id="inqPhoneErr">Enter a valid 10-digit mobile number.</span>
        </div>
        <div class="field-group">
            <label>Message</label>
            <textarea id="inqMsg" placeholder="Tell us about your investment goals..."></textarea>
        </div>
        <div class="inq-disclaimer">
            <label class="consent-label">
                <input type="checkbox" id="inqConsent" checked>
                <span id="consentText">
                    I authorize the team to contact me via Call...
                    <a href="javascript:void(0);" id="consentToggle" onclick="toggleConsent()">Read More</a>
                </span>
            </label>
        </div>
        <button type="submit" class="inq-submit">Submit Inquiry &rarr;</button>
        <p class="inq-note">Your information is secure. We'll reach out within 24 hours.</p>
    </form>
    <div class="inq-success" id="inqSuccess">
        <strong>&#10003; Thank you!</strong><br>Our team will contact you within 24 hours.
    </div>
</div>

<!-- ===== HERO ===== -->
<section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-eyebrow">Kotda, Dholera</div>
        <div class="hero-title">
            <span class="gold-text" id="gold-text-span">Gated Township At</span>
        </div>
        <h1 class="hero-title" id="gold-text">
            The Hanudharaa
        </h1>
        <span class="underlinetext"></span>
        <br>
        <p class="hero-sub">A gated residential township on the Ahmedabad-Bhavnagar Highway, offering plots in Dholera Smart City — near the airport zone, on the edge of the Dholera Special Investment Region.</p>
        <div class="hero-actions">
            <button class="btn-primary" onclick="openInquiry()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                Explore Plots
            </button>
            <a href="#explore" class="btn-outline">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10,8 16,12 10,16" fill="currentColor"/></svg>
                Virtual Tour
            </a>
        </div>
    </div>
    <div class="hero-scroll">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- ===== MARQUEE ===== -->
<div class="marquee-section">
    <div class="marquee-track">
        <div class="marquee-item"><span class="dot"></span>The Hanudharaa <strong>Kotda, Dholera</strong></div>
        <div class="marquee-item"><span class="dot"></span>Ahmedabad-Bhavnagar Highway <strong>Direct Access</strong></div>
        <div class="marquee-item"><span class="dot"></span>~45 min to <strong>Dholera Int'l Airport</strong></div>
        <div class="marquee-item"><span class="dot"></span>91,000 Cr <strong>Tata Semiconductor Fab</strong></div>
        <div class="marquee-item"><span class="dot"></span>Gated Township <strong>Planned Layout</strong></div>
        <div class="marquee-item"><span class="dot"></span>Govt. Backed <strong>Dholera SIR</strong></div>
        <div class="marquee-item"><span class="dot"></span>The Hanudharaa <strong>Kotda, Dholera</strong></div>
        <div class="marquee-item"><span class="dot"></span>Ahmedabad-Bhavnagar Highway <strong>Direct Access</strong></div>
        <div class="marquee-item"><span class="dot"></span>~45 min to <strong>Dholera Int'l Airport</strong></div>
        <div class="marquee-item"><span class="dot"></span>91,000 Cr <strong>Tata Semiconductor Fab</strong></div>
        <div class="marquee-item"><span class="dot"></span>Gated Township <strong>Planned Layout</strong></div>
        <div class="marquee-item"><span class="dot"></span>Govt. Backed <strong>Dholera SIR</strong></div>
    </div>
</div>

<!-- ===== ABOUT ===== -->
<section id="about">
    <div class="about-grid reveal">
        <div class="about-img-wrap">
            <img src="{{ asset('assets/img/hanudaraa/Plot_View.webp') }}" alt="Freehold residential plot in Kotda near Dholera SIR, Gujarat">
            <div class="about-badge">
                <span class="num">45</span>
                <span class="lbl">Min to Airport</span>
            </div>
        </div>
        <div class="about-text">
            <span class="section-label">About The Hanudharaa</span>
            <h2 class="section-title">A Gated Township in <span class="gold-text">Kotda, Dholera</span></h2>
            <p class="section-sub">
                Among the Dholera residential projects taking shape along the highway corridor, The Hanudharaa was planned around a simple question: does this piece of ground make sense five or ten years from now? Spread across 5 acres in Kotda, it sits directly along the Ahmedabad–Bhavnagar Highway, on the edge of the Dholera SIR growth region, offering residential plots for sale with clear documentation.
            </p>
            <div class="about-checks">
                <div class="check-item"><div class="check-icon">&#10022;</div><span>5-acre gated township in Kotda, with wide internal roads and green belts</span></div>
                <div class="check-item"><div class="check-icon">&#10022;</div><span>Residential plots for sale starting from 113 sq. yards — build now or hold for the future</span></div>
                <div class="check-item"><div class="check-icon">&#10022;</div><span>Direct frontage on the Ahmedabad-Bhavnagar Highway</span></div>
                <div class="check-item"><div class="check-icon">&#10022;</div><span>Approximately a 45-minute drive from the upcoming Dholera International Airport</span></div>
                <div class="check-item"><div class="check-icon">&#10022;</div><span>Close to the Tata Electronics semiconductor fab and other confirmed industries in Dholera SIR</span></div>
                <div class="check-item"><div class="check-icon">&#10022;</div><span>NA-approved(Non Agriculture) plots with independent title documents</span></div>
            </div>
            <button type="button" class="read-more-toggle" id="aboutReadMoreBtn" aria-expanded="false" aria-controls="aboutMoreContent">
                <span class="rm-label">Read Full Story</span>
                <span class="rm-icon">&#8964;</span>
            </button>
            <div class="about-more" id="aboutMoreContent" role="region" aria-hidden="true">
                <div class="about-more-inner">
                    <div class="accordion-item">
                        <button type="button" class="accordion-head">
                            <span>The Location: Why Kotda</span>
                            <span class="acc-icon">&#43;</span>
                        </button>
                        <div class="accordion-body"><p>The project sits in Kotda, a village that has become more relevant over the past couple of years because of where it is. Kotda runs along the Ahmedabad–Bhavnagar Highway, the road corridor that has linked these two Gujarat cities for decades, and the village now finds itself close to the outer edge of the Dholera Special Investment Region — one of the largest planned industrial and urban development zones in the country.</p></div>
                    </div>
                    <div class="accordion-item">
                        <button type="button" class="accordion-head">
                            <span>The Layout: A Surveyed, Grid-Pattern Township</span>
                            <span class="acc-icon">&#43;</span>
                        </button>
                        <div class="accordion-body"><p>The layout is a surveyed, grid-pattern residential plotting scheme. "Surveyed" means the boundaries of the land, and of every individual plot within it, have been measured and recorded rather than informally divided.</p></div>
                    </div>
                    <div class="accordion-item">
                        <button type="button" class="accordion-head">
                            <span>Plot Sizes &amp; Ownership</span>
                            <span class="acc-icon">&#43;</span>
                        </button>
                        <div class="accordion-body"><p>Plot sizes begin at 113 square yards. All plots are sold freehold — buyers receive independent ownership of their specific plot.</p></div>
                    </div>
                    <div class="about-more-summary"><p>In short: This is a plotted township, not a promise of a finished home; a freehold asset in an early-to-mid-stage growth corridor.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== STATS ===== -->
<section id="stats">
    <div class="stats-grid reveal">
        <div class="stat-card">
            <div class="stat-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l7.1-1.01L12 2z" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></div>
            <div class="stat-num">~20 min</div>
            <div class="stat-label">Velavadar Blackbuck National Park</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" fill="currentColor"/></svg></div>
            <div class="stat-num">~45 min</div>
            <div class="stat-label">drive from the upcoming Dholera International Airport site</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="3" fill="currentColor"/><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/></svg></div>
            <div class="stat-num">~30 min</div>
            <div class="stat-label">to the operational Bhavnagar Airport — existing domestic connectivity</div>
        </div>
    </div>
</section>

<!-- ===== EXPLORE ===== -->
<section id="explore">
    <div class="explore-inner">
        <div class="explore-head reveal">
            <span class="section-label">Immersive Experience</span>
            <h2 class="section-title">See &amp; Explore <span class="gold-text">Dholera SIR</span></h2>
            <p class="section-sub" style="margin:0 auto 32px;text-align:center">Watch the cinematic overview or swipe to take our live 360&deg; virtual tour.</p>
        </div>
        <div class="explore-tabs reveal">
            <button class="explore-tab active" id="tabVideo" onclick="switchTab(0)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Video Tour
            </button>
            <button class="explore-tab" id="tab360" onclick="switchTab(1)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><path d="M2 12h20"/></svg> 360&deg; Virtual Tour
            </button>
        </div>
        <div class="explore-slider-viewport reveal" id="exploreViewport">
            <div class="explore-arrows-side">
                <button onclick="slideExplore(-1)" aria-label="Previous"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button>
                <button onclick="slideExplore(1)" aria-label="Next"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></button>
            </div>
            <div class="explore-slider-track" id="exploreTrack">
                <div class="explore-slide explore-slide-video">
                    <div class="slide-label-bar"><span class="tour-badge">Cinematic Overview</span></div>
                    <video autoplay muted loop playsinline preload="none" class="overview-video">
                        <source src="{{ asset('assets/WhatsApp Video 2026-06-25 at 11.04.18.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <div class="explore-slide explore-slide-360 blurred" id="slide360" onclick="handle360Click(event)">
                    <div class="slide-label-bar" style="z-index:4;pointer-events:none"><span class="tour-badge">Live 360&deg; Virtual Tour</span></div>
                    <iframe src="https://www.google.com/maps/embed?pb=!3m2!1sen!2sin!4v1782369253912!5m2!1sen!2sin!6m8!1m7!1sCGpeISmKqcMzExV4m4CeHg!2m2!1d22.23072537868823!2d72.200447917577!3f325.58020868654523!4f-13.936510022415519!5f0.7820865974627469" allowfullscreen loading="lazy" title="Dholera SIR Virtual Tour" id="tourIframe"></iframe>
                    <div class="tour-blur-overlay" id="tourBlurOverlay">
                        <div class="tour-inquiry-card" onclick="event.stopPropagation()">
                            <button class="tour-card-close" onclick="unlock360()">&#10005;</button>
                            <p id="mobile-form">Unlock the <span class="gold-text">360&deg; Tour</span></p>
                            <form class="tour-form" id="tourForm" novalidate>
                                <input type="text" id="tourFirst" placeholder="First Name *">
                                <span class="field-error" id="tourFirstErr" style="font-size:0.76rem;color:var(--error);display:none">Enter your first name.</span>
                                <input type="text" id="tourLast" placeholder="Last Name">
                                <input type="email" id="tourEmail" placeholder="Email Address *">
                                <span class="field-error" id="tourEmailErr" style="font-size:0.76rem;color:var(--error);display:none">Enter a valid email address.</span>
                                <input type="tel" id="tourPhone" placeholder="Phone Number *" maxlength="10">
                                <span class="field-error" id="tourPhoneErr" style="font-size:0.76rem;color:var(--error);display:none">Enter a valid 10-digit mobile number.</span>
                                <div class="inq-disclaimer">
                                    <label>
                                        <input type="checkbox" checked>
                                        <span>I authorize the team to contact me via Call, SMS, WhatsApp and Email regarding this project.</span>
                                    </label>
                                </div>
                                <button type="submit" class="tour-form-submit">Access Virtual Tour &rarr;</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="explore-nav">
                <div class="explore-dot active" onclick="switchTab(0)"></div>
                <div class="explore-dot" onclick="switchTab(1)"></div>
            </div>
        </div>
        <div class="swipe-cue"><span></span> Swipe or click tabs to switch views <span></span></div>
    </div>
</section>

<!-- ===== AMENITIES ===== -->
<section id="amenities">
    <div class="amenities-inner">
        <div class="amenities-head reveal">
            <span class="section-label">Township Amenities</span>
            <h2 class="section-title">Everything Your <span class="gold-text">Plot Deserves</span></h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">The Hanudharaa is designed for long-term liveability, with features that make every plot ready for a home.</p>
        </div>
        <div class="amenities-grid reveal">
            <div class="amenity-card">
                <img src="{{ asset('assets/img/aiport.jpg') }}" alt="Land near Dholera International Airport - The Hanudharaa Kotda">
                <div class="amenity-overlay"></div>
                <div class="amenity-label"><h3>Airport</h3><span>International airline</span></div>
            </div>
            <div class="amenity-card">
                <img src="{{ asset('assets/img/highway.jpg') }}" alt="Freehold plots Ahmedabad Bhavnagar Highway - The Hanudharaa">
                <div class="amenity-overlay"></div>
                <div class="amenity-label"><h3>Highways connectivity</h3><span>Smart Highway Advantage</span></div>
            </div>
            <div class="amenity-card">
                <img src="{{ asset('assets/img/sea_port.jpg') }}" alt="Sea port connectivity near Dholera SIR Gujarat">
                <div class="amenity-overlay"></div>
                <div class="amenity-label"><h3>Sea Port</h3><span>Boundless Sea Connections</span></div>
            </div>
            <div class="amenity-card">
                <img src="{{ asset('assets/img/solar_plat.jpg') }}" alt="Gated residential plots internal street lighting The Hanudharaa">
                <div class="amenity-overlay"></div>
                <div class="amenity-label"><h3>Street Lighting</h3><span>On Internal Roads</span></div>
            </div>
            <div class="amenity-card">
                <img src="{{ asset('assets/img/metro.jpg') }}" alt="Metro connectivity near Dholera SIR residential plots">
                <div class="amenity-overlay"></div>
                <div class="amenity-label"><h3>Metro Connectivity</h3><span>Time Saving Travel</span></div>
            </div>
            <div class="amenity-card">
                <img src="{{ asset('assets/img/image (2).jpeg') }}" alt="Plots in Ahmedabad Bhavnagar Highway direct frontage">
                <div class="amenity-overlay"></div>
                <div class="amenity-label"><h3>Highway Frontage</h3><span>Corridor Front Advantage</span></div>
            </div>
            <div class="amenity-card">
                <img src="{{ asset('assets/img/hanudaraa/ABCD_Building_Inside.webp') }}" alt="Dholera SIR Administrative Cum Business Centre near Kotda plots">
                <div class="amenity-overlay"></div>
                <div class="amenity-icon">&#128220;</div>
                <div class="amenity-label"><h3>City Integrated Operations Centre</h3><span>Dholera SIR</span></div>
            </div>
            <div class="amenity-card">
                <img src="{{ asset('assets/img/hospital.jpeg') }}" alt="Multi-speciality hospital near residential plots Gujarat">
                <div class="amenity-overlay"></div>
                <div class="amenity-label"><h3>Multi-Speciality Hospital</h3><span>Healthy and Thriving Community</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== GROWTH CORRIDOR ===== -->
<section id="growth-corridor">
    <div class="growth-inner">
        <div class="growth-head reveal">
            <span class="section-label">The Bigger Picture</span>
            <h2 class="section-title">Why Kotda Is Worth a <span class="gold-text">Second Look</span></h2>
            <p class="growth-intro">Kotda isn't a manufactured "upcoming hotspot" — it's an existing village with its own settled community, agricultural activity, and a location on a highway corridor that runs past the edge of one of India's largest planned investment regions.</p>
        </div>
        <div class="growth-cards reveal">
            <div class="growth-card">
                <span class="gc-num">01</span>
                <h3>A Working Highway, Not a Construction Zone</h3>
                <p>Many plot schemes near Dholera sit deep inside the SIR's activation area. Kotda sits on an established highway with existing local traffic and activity today.</p>
            </div>
            <div class="growth-card">
                <span class="gc-num">02</span>
                <h3>NA Land Status, Verified</h3>
                <p>Non-Agricultural conversion clears land for residential use — ask to see the NA documentation directly.</p>
            </div>
            <div class="growth-card">
                <span class="gc-num">03</span>
                <h3>Infrastructure Before Population</h3>
                <p>Dholera SIR's stated approach is to build trunk infrastructure before large-scale construction arrives.</p>
            </div>
        </div>
        <div style="text-align:center">
            <button type="button" class="growth-rm-btn" id="growthRmBtn" aria-expanded="false" aria-controls="growthRmContent">
                <span class="growth-rm-label">Read Full Story</span>
                <span class="growth-rm-icon">&#8964;</span>
            </button>
        </div>
        <div class="growth-rm-content" id="growthRmContent" aria-hidden="true">
            <div class="growth-rm-inner reveal">
                <div class="growth-detail-grid">
                    <div class="growth-detail-card">
                        <h3 class="growth-detail-title">Why Kotda's Highway Position Matters</h3>
                        <p>Kotda takes a different position on the map: close enough to the SIR to benefit from its long-term growth, but sitting on an established highway with existing local traffic.</p>
                    </div>
                    <div class="growth-detail-card">
                        <h3 class="growth-detail-title">Non-Agricultural Land Status</h3>
                        <p>NA land status is a meaningful local detail. Buyers evaluating any project should ask to see NA documentation directly.</p>
                    </div>
                </div>
            </div>
        </div>
        <p class="growth-note reveal">This is a factual overview of the region's current development status, not investment advice or a guarantee of outcomes.</p>
    </div>
</section>

<!-- ===== COMPANIES ===== -->
<section id="companies">
    <div class="companies-inner reveal">
        <div class="companies-head">
            <span class="section-label">Confirmed Industrial Capital</span>
            <h2 class="section-title">Companies Already Building in <span class="gold-text">Dholera SIR</span></h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">In May 2026, Tata Electronics signed an MoU with ASML to support the fab's advanced chip-making capability.</p>
        </div>
        <div class="table-wrap">
            <table class="lux-table">
                <thead>
                    <tr><th>No.</th><th>Company</th><th>Sector / Project</th><th>Approx. Investment</th></tr>
                </thead>
                <tbody>
                    <tr><td><b>1</b></td><td>Tata Electronics + Powerchip Semiconductor Manufacturing Corporation</td><td>Semiconductor Fab Plant</td><td>₹91,000 Crore</td></tr>
                    <tr><td><b>2</b></td><td>Larsen &amp; Toubro (L&amp;T Vyom)</td><td>AI / Data Centre &amp; Digital Infrastructure</td><td>₹25,000 Crore (reported proposal)</td></tr>
                    <tr><td><b>3</b></td><td>Tsingshan Holding Group</td><td>Steel &amp; EV Battery Manufacturing</td><td>₹21,000 Crore (reported proposal)</td></tr>
                    <tr><td><b>4</b></td><td>NextGen Semiconductors</td><td>Semiconductor &amp; Optoelectronics</td><td>₹8,800 Crore (reported)</td></tr>
                    <tr><td><b>5</b></td><td>Tata Power</td><td>Solar Energy Project</td><td>₹4,000 Crore+</td></tr>
                    <tr><td><b>6</b></td><td>Grew Energy</td><td>Solar Module Manufacturing</td><td>₹3,800 Crore (reported)</td></tr>
                    <tr><td><b>7</b></td><td>Mahindra Lifespaces</td><td>Industrial Township / Real Estate Development</td><td>₹2,000 Crore (reported)</td></tr>
                    <tr><td><b>8</b></td><td>ReNew</td><td>Renewable Energy / Solar Manufacturing</td><td>₹1,200 Crore (reported)</td></tr>
                    <tr><td><b>9</b></td><td>Jabil</td><td>Electronics &amp; Manufacturing Ecosystem</td><td>₹1,000 Crore (reported)</td></tr>
                    <tr><td><b>10</b></td><td>INOX Air Products</td><td>Specialty Gases for Industry</td><td>₹500 Crore (reported)</td></tr>
                </tbody>
            </table>
        </div>
        <p class="companies-note">As Dholera SIR's factories move from construction to operation, the workforce around them grows — engineers, contractors, and support staff who will need homes nearby.</p>
    </div>
</section>

<!-- ===== LAYOUT & PRICE LIST ===== -->
<section id="layout-price">
    <div class="lp-inner">
        <div class="lp-head reveal">
            <span class="section-label" id="list">Plan &amp; Pricing</span>
            <h2 class="section-title">Layout Plan &amp; <span class="gold-text">Price List</span></h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">Explore the township master plan and unlock the price list by sharing your details.</p>
        </div>
        <div class="lp-grid reveal">
            <div class="lp-card-body">
                <div class="lp-blur-overlay" id="layoutOverlay">
                    <button class="lp-unlock-btn" onclick="openLPPopup('layout')">Download Layout Plan</button>
                </div>
            </div>
            <div class="lp-card-body">
                <div class="lp-blur-overlay" id="priceOverlay">
                    <button class="lp-unlock-btn" onclick="openLPPopup('price')">Download Price List</button>
                </div>
            </div>
        </div><br>
        <center>
            <div class="lp-unlock-badge" onclick="openBrochurePopup()" style="cursor:pointer">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span>Download Brochure</span>
            </div>
        </center>
    </div>
</section>

<!-- ===== LAYOUT & PRICE POPUP ===== -->
<div id="lp-popup-overlay" onclick="closeLPPopup()">
    <div id="lp-popup-box" onclick="event.stopPropagation()">
        <button class="lp-popup-close" onclick="closeLPPopup()">&#10005;</button>
        <div id="lpFormStep">
            <div class="lp-popup-icon" id="lpPopupIcon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <div class="popup-tag" id="lpPopupTag">Unlock Document</div>
            <form class="popup-form" id="lpForm" novalidate>
                <div class="popup-field">
                    <label>Name *</label>
                    <input type="text" id="lpFirst" placeholder="First name">
                    <span class="field-error" id="lpFirstErr">Please enter your name.</span>
                </div>
                <div class="popup-field">
                    <label>Email Address *</label>
                    <input type="email" id="lpEmail" placeholder="your@email.com">
                    <span class="field-error" id="lpEmailErr">Please enter a valid email address.</span>
                </div>
                <div class="popup-field">
                    <label>Phone Number *</label>
                    <input type="tel" id="lpPhone" placeholder="+91 XXXXX XXXXX" maxlength="10">
                    <span class="field-error" id="lpPhoneErr">Enter a valid 10-digit Indian mobile number.</span>
                </div>
                <div class="popup-disclaimer">
                    <label>
                        <input type="checkbox" id="lpConsent" checked>
                        <span>I authorize the team to contact me via Call, SMS, WhatsApp and Email regarding this project.</span>
                    </label>
                </div>
                <button type="submit" class="popup-submit-btn" id="lpSubmitBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg> Send to My Email
                </button>
            </form>
        </div>
        <div id="lpSuccessStep" style="display:none;text-align:center;padding:20px 0">
            <div class="lp-success-icon"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
            <h3 style="margin-bottom:12px">Document Sent!</h3>
            <p style="color:var(--muted);font-size:0.96rem;line-height:1.8;font-weight:300">
                The <strong id="lpSuccessDocName" style="color:var(--gold2)">document</strong> has been sent to your email.<br>
                Please check your inbox (and spam folder) within a few minutes.<br><br>
                Our team will also follow up to answer any questions.
            </p>
            <button class="popup-submit-btn" onclick="closeLPPopup()" style="margin-top:24px;max-width:220px;margin-inline:auto">Close</button>
        </div>
    </div>
</div>

<!-- ===== GOVT ===== -->
<section id="govt">
    <div class="govt-inner reveal">
        <div class="govt-head">
            <span class="section-label">Policy Support</span>
            <h2 class="section-title">Government <span class="gold-text">Backing</span></h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">Dholera SIR isn't only privately funded. State policy supports it directly.</p>
        </div>
        <div class="govt-grid">
            <div class="govt-card"><h3>Gujarat Semiconductor Policy (2022)</h3><p>India's first dedicated state semiconductor policy, offering up to 75% land subsidy for eligible units.</p></div>
            <div class="govt-card"><h3>Aatmanirbhar Gujarat Scheme</h3><p>Up to 12% capital investment subsidy, plus interest subsidies and SGST reimbursement for qualifying projects.</p></div>
            <div class="govt-card"><h3>Gujarat Budget 2026–27</h3><p>Rs 610 crore allocated for Dholera SIR's Phase 1 trunk infrastructure.</p></div>
        </div>
    </div>
</section>

<!-- ===== CONNECTIVITY ===== -->
<section id="connectivity">
    <div class="connectivity-inner reveal">
        <div class="connectivity-head">
            <span class="section-label">Getting Here</span>
            <h2 class="section-title">Location &amp; <span class="gold-text">Connectivity</span></h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">Kotda sits on the Ahmedabad-Bhavnagar Highway, right at the SIR's outer edge.</p>
        </div>
        <div class="table-wrap">
            <table class="lux-table">
                <thead><tr><th>Landmark</th><th>Distance / Time</th></tr></thead>
                <tbody>
                    <tr class="table-category"><td colspan="2">By Road</td></tr>
                    <tr><td>Ahmedabad</td><td>Approximately 130–135 km, roughly a 60-minute drive via the operational NH-751 expressway.</td></tr>
                    <tr><td>Bhavnagar city</td><td>Approximately a 25-minute drive along the Ahmedabad–Bhavnagar Highway.</td></tr>
                    <tr class="table-category"><td colspan="2">By Air</td></tr>
                    <tr><td>Bhavnagar Airport (operational)</td><td>Approximately a 30-minute drive — existing domestic connectivity today.</td></tr>
                    <tr><td>Dholera International Airport (under construction)</td><td>Approximately a 45-minute drive from the project to the site.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ===== INVESTMENT ===== -->
<section id="investment">
    <div class="investment-inner">
        <div class="investment-head reveal">
            <span class="section-label">Important to Know</span>
            <h2 class="section-title">Investment <span class="gold-text">Considerations</span></h2>
            <p class="investment-intro">Real estate values are influenced by market conditions, infrastructure timelines, government policy, and economic factors — none of which any developer can predict or control.</p>
        </div>
        <div class="investment-grid reveal">
            <div class="investment-card">
                <div class="investment-icon">📋</div>
                <h3>Verify Documentation</h3>
                <p>Review the layout plan and confirm the specific plot's location, size, and road frontage directly.</p>
                <div class="read-more" onclick="toggleInvest(this)">Read More <span class="read-more-arrow">→</span></div>
                <div class="investment-expand"><p>Ask to see NA (Non-Agricultural) status and title documents through official land records.</p></div>
            </div>
            <div class="investment-card">
                <div class="investment-icon">🏗️</div>
                <h3>Site Inspection Essential</h3>
                <p>Visit the site in person to assess current road access, surrounding development, and general conditions.</p>
                <div class="read-more" onclick="toggleInvest(this)">Read More <span class="read-more-arrow">→</span></div>
                <div class="investment-expand"><p>See the highway frontage yourself, evaluate the surrounding area, and understand the current stage of internal infrastructure.</p></div>
            </div>
            <div class="investment-card">
                <div class="investment-icon">⚖️</div>
                <h3>Legal Consultation</h3>
                <p>Speak with an independent legal advisor before signing any purchase agreement.</p>
                <div class="read-more" onclick="toggleInvest(this)">Read More <span class="read-more-arrow">→</span></div>
                <div class="investment-expand"><p>Particularly focus on title verification. Don't rely solely on paperwork provided by the seller.</p></div>
            </div>
            <div class="investment-card">
                <div class="investment-icon">⏱️</div>
                <h3>Timeline Expectations</h3>
                <p>Treat any timeline for regional infrastructure as subject to change, since large projects commonly experience delays.</p>
                <div class="read-more" onclick="toggleInvest(this)">Read More <span class="read-more-arrow">→</span></div>
                <div class="investment-expand"><p>The airport and SIR industrial build-out may take longer than initially projected.</p></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== BUYER PROFILES ===== -->
<section id="buyer-profiles">
    <div class="profiles-inner">
        <div class="profiles-head reveal">
            <span class="section-label">Ideal For</span>
            <h2 class="section-title">Who Should <span class="gold-text">Buy</span></h2>
            <p class="section-sub" style="margin:20px auto 0;text-align:center;max-width:800px">The Hanudharaa suits a range of buyer profiles — each with different timelines and investment goals.</p>
        </div>
        <div class="profiles-grid reveal">
            <div class="profile-card"><div class="profile-icon">💼</div><h3>Long-Term Investors</h3><p>Comfortable holding through multi-year infrastructure build-out, without expecting near-term liquidity.</p></div>
            <div class="profile-card"><div class="profile-icon">🌍</div><h3>NRI Buyers</h3><p>Want a documented, freehold Gujarat asset that's straightforward to evaluate and manage from abroad.</p></div>
            <div class="profile-card"><div class="profile-icon">🏡</div><h3>Future Home Builders</h3><p>Want to lock in a plot now and build whenever their personal or financial plans align — no imposed deadline.</p></div>
            <div class="profile-card"><div class="profile-icon">👤</div><h3>First-Time Land Buyers</h3><p>Looking for an accessible entry point with clear documentation rather than informal agricultural subdivision.</p></div>
            <div class="profile-card"><div class="profile-icon">🏭</div><h3>Business Owners</h3><p>Tracking Dholera's industrial growth who want a land presence in the wider corridor without core SIR commitment.</p></div>
            <div class="profile-card"><div class="profile-icon">🚀</div><h3>Growth-Focused Professionals</h3><p>Understand the region's potential and want to position themselves before major developments materialize.</p></div>
        </div>
    </div>
</section>

<!-- ===== WHY FREEHOLD ===== -->
<section id="why-freehold">
    <div class="freehold-inner">
        <div class="freehold-head reveal">
            <span class="section-label">Ownership Structure</span>
            <h2 class="section-title">Why Freehold <span class="gold-text">Residential Plots</span></h2>
        </div>
        <div class="freehold-content reveal">
            <div class="freehold-text">
                <p><strong>Freehold and leasehold are not interchangeable</strong>. A freehold plot means you own the land outright, indefinitely, subject only to standard government regulations.</p>
                <p>A leasehold arrangement gives you rights to use land for a fixed period, after which those rights may need renewal or revert to the original owner.</p>
                <p>For a plotted residential purchase intended as a long-term asset, freehold ownership offers more straightforward long-term control.</p>
            </div>
            <div class="freehold-list">
                <div class="freehold-item"><div class="freehold-icon">✓</div><div><h3>Full Ownership</h3><p>Own the land outright with no lease clock running down</p></div></div>
                <div class="freehold-item"><div class="freehold-icon">✓</div><div><h3>Easy Transfer</h3><p>Simpler to sell, mortgage, or gift to heirs</p></div></div>
                <div class="freehold-item"><div class="freehold-icon">✓</div><div><h3>No Renewal Burden</h3><p>No lease renewal negotiations or potential reversion</p></div></div>
                <div class="freehold-item"><div class="freehold-icon">✓</div><div><h3>Long-Term Control</h3><p>Complete control over your asset indefinitely</p></div></div>
                <div class="freehold-item"><div class="freehold-icon">✓</div><div><h3>Independent Title</h3><p>Each plot at The Hanudharaa has its own title document</p></div></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== HOW BUYING WORKS ===== -->
<section id="buying-process">
    <div class="process-inner">
        <div class="process-head reveal">
            <span class="section-label">The Journey</span>
            <h2 class="section-title">How Buying <span class="gold-text">Works</span></h2>
            <p class="section-sub" style="margin:20px auto 0;text-align:center;max-width:800px">A straightforward 8-step process from initial inquiry to handover.</p>
        </div>
        <div class="process-timeline reveal">
            <div class="process-step"><div class="process-number">1</div><div class="process-content"><h3>Initial Enquiry</h3><p>Reach out via phone, WhatsApp, or the contact form to discuss plot sizes, current availability, and pricing.</p></div></div>
            <div class="process-step"><div class="process-number">2</div><div class="process-content"><h3>Layout Plan Review</h3><p>Review the surveyed layout, plot numbering, and the specific location of the plots you're considering.</p></div></div>
            <div class="process-step"><div class="process-number">3</div><div class="process-content"><h3>Site Visit</h3><p>Visit Kotda in person to see the highway frontage, surrounding area, and current stage of internal infrastructure.</p></div></div>
            <div class="process-step"><div class="process-number">4</div><div class="process-content"><h3>Document Review</h3><p>Ask for and review NA land status documentation, title records, and project registration details.</p></div></div>
            <div class="process-step"><div class="process-number">5</div><div class="process-content"><h3>Booking</h3><p>Formalize your plot selection with a booking agreement and initial payment as per the agreed payment plan.</p></div></div>
            <div class="process-step"><div class="process-number">6</div><div class="process-content"><h3>Sale Agreement</h3><p>Execute the formal sale agreement, ideally with your own legal counsel reviewing the terms.</p></div></div>
            <div class="process-step"><div class="process-number">7</div><div class="process-content"><h3>Registration</h3><p>Complete registration of the sale deed at the relevant sub-registrar office, transferring the title into your name.</p></div></div>
            <div class="process-step"><div class="process-number">8</div><div class="process-content"><h3>Handover</h3><p>Receive your plot documentation and physical possession details. You are now the proud owner!</p></div></div>
        </div>
    </div>
</section>

<!-- ===== LANDMARKS ===== -->
<section id="landmarks">
    <div class="landmarks-inner">
        <div class="landmarks-head reveal">
            <span class="section-label">In The Vicinity</span>
            <h2 class="section-title">Nearby <span class="gold-text">Landmarks</span></h2>
        </div>
        <div class="landmarks-grid reveal">
            <div class="landmark-card"><h3>Dholera SIR Activation Area &amp; ABCD Building</h3><p>The administrative and infrastructure core of the SIR, roughly a 30-minute drive from the project.</p></div>
            <div class="landmark-card"><h3>Velavadar Blackbuck National Park</h3><p>Approximately 20 km away — a notable grassland wildlife sanctuary in the wider region.</p></div>
            <div class="landmark-card"><h3>Bhavnagar City</h3><p>Established markets, schools, and healthcare facilities within easy driving distance.</p></div>
            <div class="landmark-card"><h3>Pipli Interchange</h3><p>A junction on the Ahmedabad–Dholera Expressway, linking toward the airport site.</p></div>
        </div>
    </div>
</section>

<!-- ===== HIGHLIGHTS ===== -->
<section id="highlights">
    <div class="highlights-inner reveal">
        <div class="highlights-col">
            <span class="section-label">The Layout</span>
            <h3>Project Highlights</h3>
            <div class="highlights-list">
                <div class="hl-item"><span class="hl-dot"></span>Gated plotted township across 5 acres in Kotda</div>
                <div class="hl-item"><span class="hl-dot"></span>Plot sizes starting from 113 sq. yards</div>
                <div class="hl-item"><span class="hl-dot"></span>Direct frontage on the Ahmedabad-Bhavnagar Highway</div>
                <div class="hl-item"><span class="hl-dot"></span>~45-minute drive from the upcoming Dholera International Airport</div>
                <div class="hl-item"><span class="hl-dot"></span>Build now, or hold for later — your choice</div>
            </div>
        </div>
        <div class="highlights-col">
            <span class="section-label">The Finish</span>
            <h3>Amenities, In Detail</h3>
            <div class="highlights-list">
                <div class="hl-item"><span class="hl-dot"></span>All-weather internal roads, built for two-way traffic</div>
                <div class="hl-item"><span class="hl-dot"></span>Landscaped green belts spread across the layout</div>
                <div class="hl-item"><span class="hl-dot"></span>Gated boundary wall, single manned entry point</div>
                <div class="hl-item"><span class="hl-dot"></span>Street lighting on internal roads</div>
                <div class="hl-item"><span class="hl-dot"></span>Grid-pattern layout, every plot gets clear road frontage</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== GALLERY ===== -->
<section id="gallery">
    <div class="gallery-inner">
        <div class="gallery-head reveal">
            <span class="section-label">Visual Showcase</span>
            <h2 class="section-title">A Glimpse of the <span class="gold-text">Future</span></h2>
        </div>
        <div class="gallery-grid reveal">
            <div class="gallery-item" onclick="openLightbox('{{ asset('assets/img/image (2).jpeg') }}')"><img src="{{ asset('assets/img/image (2).jpeg') }}" alt="Residential plots Gujarat - The Hanudharaa Kotda city view"><div class="gallery-overlay"><svg viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></div></div>
            <div class="gallery-item" onclick="openLightbox('{{ asset('assets/img/image (1).jpeg') }}')"><img src="{{ asset('assets/img/image (1).jpeg') }}" alt="Smart infrastructure NA approved plots Dholera"><div class="gallery-overlay"><svg viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></div></div>
            <div class="gallery-item" onclick="openLightbox('{{ asset('assets/img/image (3).jpeg') }}')"><img src="{{ asset('assets/img/image (3).jpeg') }}" alt="Freehold plots in Kotda residential township"><div class="gallery-overlay"><svg viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></div></div>
            <div class="gallery-item" onclick="openLightbox('{{ asset('assets/img/image (4).jpeg') }}')"><img src="{{ asset('assets/img/image (4).jpeg') }}" alt="Green space gated township near Dholera SIR"><div class="gallery-overlay"><svg viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></div></div>
            <div class="gallery-item" onclick="openLightbox('{{ asset('assets/img/image (5).jpeg') }}')"><img src="{{ asset('assets/img/image (5).jpeg') }}" alt="Healthcare facility near land for sale in Dholera"><div class="gallery-overlay"><svg viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></div></div>
        </div>
    </div>
</section>

<!-- ===== AUDIENCE ===== -->
<section id="audience">
    <div class="audience-inner reveal">
        <div class="audience-head">
            <span class="section-label">Buyer Profiles</span>
            <h2 class="section-title">Who This <span class="gold-text">Suits</span></h2>
        </div>
        <div class="audience-grid">
            <div class="audience-card"><h3>Long-Term Investors</h3><p>Comfortable with a multi-year horizon, watching confirmed industrial capital move from announcement to construction.</p></div>
            <div class="audience-card"><h3>NRIs</h3><p>Want a documented, gated Gujarat land asset they can evaluate and manage remotely.</p></div>
            <div class="audience-card"><h3>Future Home Builders</h3><p>Ready to secure a plot now, build whenever their plans firm up.</p></div>
            <div class="audience-card"><h3>Land Banking Investors</h3><p>Diversifying into a government-backed growth corridor.</p></div>
            <div class="audience-card"><h3>Business Owners</h3><p>Tracking Dholera SIR's industrial growth, want a land presence nearby.</p></div>
            <div class="audience-card"><h3>First-Time Land Buyers</h3><p>Want a manageable, well-documented entry point.</p></div>
        </div>
    </div>
</section>

<!-- ===== FAQ ===== -->
<section id="faq">
    <div class="faq-inner">
        <div class="faq-head reveal">
            <span class="section-label">Frequently Asked</span>
            <h2 class="section-title">Your Questions, <span class="gold-text">Answered</span></h2>
        </div>
        <div class="reveal">
            <div class="faq-category-label">Location &amp; Access</div>
            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)"><h3>Where exactly is The Hanudharaa located?</h3><div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                <div class="faq-a"><div class="faq-a-inner">In Kotda village, directly on the Ahmedabad–Bhavnagar Highway (NH-751 corridor), near the outer boundary of the Dholera Special Investment Region, Gujarat.</div></div>
            </div>
            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)"><h3>Is the project inside Dholera SIR or just near it?</h3><div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                <div class="faq-a"><div class="faq-a-inner">The project is positioned near the outer boundary of Dholera SIR. Buyers should confirm exact zoning classification for any specific plot with the sales team and local land records.</div></div>
            </div>
            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)"><h3>How far is The Hanudharaa from Ahmedabad?</h3><div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                <div class="faq-a"><div class="faq-a-inner">Approximately 130–135 km, roughly a 60-minute drive via the operational NH-751 expressway.</div></div>
            </div>
            <div class="faq-category-label">Ownership &amp; Legal</div>
            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)"><h3>Are the plots freehold or leasehold?</h3><div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                <div class="faq-a"><div class="faq-a-inner">Freehold. Buyers receive independent ownership of their specific plot.</div></div>
            </div>
            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)"><h3>Is the land NA (Non-Agricultural) approved?</h3><div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                <div class="faq-a"><div class="faq-a-inner">Yes, the underlying land has undergone NA conversion for residential use. Buyers should independently verify this documentation.</div></div>
            </div>
            <div class="faq-category-label">Regional &amp; Investment</div>
            <div class="faq-item">
                <button class="faq-q" onclick="toggleFaq(this)"><h3>What companies are investing in Dholera SIR?</h3><div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                <div class="faq-a"><div class="faq-a-inner">The most significant confirmed project is Tata Electronics' semiconductor fabrication plant. Several other companies have announced or proposed projects at varying stages.</div></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== MORE CONTENT ===== -->
<section id="more-content">
    <div class="more-inner">
        <div class="more-head reveal">
            <span class="section-label">Why The Hanudharaa</span>
            <h2 class="section-title">What Makes It <span class="gold-text">Different</span></h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">Every serious buyer asks this after hearing the location pitch: why this plot scheme, in this village, over the others nearby?</p>
        </div>
        <div class="more-grid reveal">
            <div class="more-card">
                <div class="more-card-img"><img src="{{ asset('assets/img/aiport.jpg') }}" alt="Airport proximity"></div>
                <div class="more-card-body">
                    <h3>~45 Minutes to the International Airport</h3>
                    <p>Distance to the upcoming airport is the clearest answer. The Hanudharaa is closer than many comparable plot schemes in the same corridor.</p>
                    <div class="more-card-full"><p>That positions it to benefit early from airport-linked logistics and commercial activity once the airport opens.</p></div>
                </div>
            </div>
            <div class="more-card">
                <div class="more-card-img"><img src="{{ asset('assets/img/image (2).jpeg') }}" alt="Highway frontage"></div>
                <div class="more-card-body">
                    <h3>Direct Highway Frontage</h3>
                    <p>The township sits right on the Ahmedabad-Bhavnagar Highway, giving every plot effortless access to two major cities.</p>
                    <div class="more-card-full"><p>This gives Kotda something rare: the open space and lower density of a working Gujarat village, plus direct highway access to a region rapidly gaining infrastructure.</p></div>
                </div>
            </div>
            <div class="more-card">
                <div class="more-card-img"><img src="{{ asset('assets/img/download_page-0001 (1).jpg') }}" alt="Gated township"></div>
                <div class="more-card-body">
                    <h3>Gated &amp; Documented Layout</h3>
                    <p>A planned, gated community with clear titles, grid-pattern roads, and no agricultural subdivision chaos.</p>
                    <div class="more-card-full"><p>The master plan includes all-weather internal roads, landscaped green belts, a single manned entry point, street lighting, and planned rainwater drainage.</p></div>
                </div>
            </div>
        </div>
        <div class="hd-readmore-wrap" style="margin-top:50px;max-width:800px">
            <h3 style="font-size:1.3rem;margin-bottom:16px;color:var(--gold2)">How Buyers Use This Land</h3>
            <div class="hd-readmore-content">
                <p style="color:var(--muted);font-weight:300;line-height:1.9;font-size:0.96rem">A plot has no fixed structure and no fixed timeline — that's the appeal. Some buyers build a home soon after purchase. Others build a weekend house, away from city pace but close enough to Ahmedabad or Bhavnagar.</p>
            </div>
            <button class="hd-readmore-btn">Read More &gt;&gt;&gt;</button>
        </div>
    </div>
</section>

<!-- ===== BLOG ===== -->
<section id="blog">
    <div class="blog-inner">
        <div class="blog-head reveal">
            <span class="section-label">Market Insights</span>
            <h2 class="section-title">Latest from Our <span class="gold-text">Experts</span></h2>
        </div>
        <div class="blog-grid reveal">
            @foreach($recentPosts as $post)
            <div class="blog-card">
                <div class="blog-img"><img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}"></div>
                <div class="blog-body">
                    <span class="blog-tag">{{ $post->category }}</span>
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                    <div class="blog-meta"><span>{{ $post->published_at?->format('F Y') }}</span><a href="{{ route('blog.show', $post) }}" rel="noreferrer">Read &rarr;</a></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== CONTACT SECTION ===== -->
<section id="contact">
    <div class="contact-inner">
        <div class="contact-head reveal">
            <span class="section-label">Get In Touch</span>
            <h2 class="section-title">Speak to Our <span class="gold-text">Sales Team</span></h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">Have questions about plots, pricing, or a site visit? Our team is ready to help — reach out through any channel below or fill the form.</p>
        </div>
        <div class="contact-layout reveal">
            <div class="contact-info">
                <div>
                    <h3 class="contact-info-title">We'd love to hear from you</h3>
                    <p class="contact-info-sub">Whether you're a first-time land buyer, a seasoned investor, or an NRI looking to secure a Gujarat asset — connect with us and we'll walk you through everything.</p>
                </div>
                <div class="contact-detail-cards">
                    <div class="c-detail-card">
                        <div class="c-detail-icon"><svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 11.5 19.79 19.79 0 0 1 1.61 2.84 2 2 0 0 1 3.57 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.54a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
                        <div class="c-detail-text">
                            <span class="c-label">Phone / WhatsApp</span>
                            <span class="c-value"><a href="tel:8586000300">+91 8586000300</a></span>
                        </div>
                    </div>
                    <div class="c-detail-card">
                        <div class="c-detail-icon"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                        <div class="c-detail-text">
                            <span class="c-label">Email</span>
                            <span class="c-value"><a href="mailto:info@thehanudharaa.in">info@thehanudharaa.in</a></span>
                        </div>
                    </div>
                    <div class="c-detail-card">
                        <div class="c-detail-icon"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
                        <div class="c-detail-text">
                            <span class="c-label">Offices</span>
                            <div class="c-office-row"><span class="c-office-pill">G 192 Sector 63 Noida Uttar Pradesh 201301</span></div>
                        </div>
                    </div>
                    <div class="c-detail-card">
                        <div class="c-detail-icon"><svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div>
                        <div class="c-detail-text">
                            <span class="c-label">Business Hours</span>
                            <span class="c-value" style="font-size:0.88rem;color:var(--muted)">Wednesday Close &nbsp;|&nbsp; 10 AM – 7 PM IST</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-form-wrap">
                <h3>Send Us a <span class="gold-text">Message</span></h3>
                <p class="form-sub">Fill in your details and we'll get back to you within 24 hours. Fields marked * are required.</p>
                <form class="contact-form" id="contactForm" novalidate>
                    <div class="field-wrap">
                        <label>Name *</label>
                        <input type="text" id="cfFirst" placeholder="First name">
                        <span class="field-error" id="cfFirstErr">Please enter your first name.</span>
                    </div>
                    <div class="field-wrap">
                        <label>Phone Number *</label>
                        <input type="tel" id="cfPhone" placeholder="+91 XXXXX XXXXX" maxlength="10">
                        <span class="field-error" id="cfPhoneErr">Enter a valid 10-digit mobile number.</span>
                    </div>
                    <div class="field-wrap">
                        <label>Message</label>
                        <textarea id="cfMsg" placeholder="Tell us about your investment goals, timeline, or any questions..."></textarea>
                    </div>
                    <div class="inq-disclaimer">
                        <label>
                            <input type="checkbox" id="cfConsent" checked>
                            <span>I authorize the team to contact me via Call, SMS, WhatsApp and Email regarding this project.</span>
                        </label>
                    </div>
                    <button type="submit" class="form-submit-btn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Send Message
                    </button>
                </form>
                <div class="form-success-msg" id="cfSuccess">
                    <strong>&#10003; Message sent successfully!</strong><br>
                    Thank you for reaching out. Our team will contact you within 24 hours.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer id="footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="brand" rel="noreferrer">
                <img src="{{ asset('assets/img/Festive Hanudharaa Christmas Logo.png') }}" alt="The Hanudharaa Logo" width="180">
            </a>
            <p>Gated plots in Kotda, Dholera — inside the region many call India's Shanghai. Near Dholera SIR, the highway, and the airport zone.</p>
            <div class="social-row" style="margin-top:20px">
                <a href="https://www.facebook.com/TheHanuDharaa" class="social-btn" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
                <a href="https://www.instagram.com/thehanudharaaofficial" class="social-btn" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M7.75 2C4.57 2 2 4.57 2 7.75v8.5C2 19.43 4.57 22 7.75 22h8.5C19.43 22 22 19.43 22 16.25v-8.5C22 4.57 19.43 2 16.25 2h-8.5zm0 2h8.5C18.33 4 20 5.67 20 7.75v8.5C20 18.33 18.33 20 16.25 20h-8.5C5.67 20 4 18.33 4 16.25v-8.5C4 5.67 5.67 4 7.75 4zm9.25 1a1.25 1.25 0 1 0 0 2.5A1.25 1.25 0 0 0 17 5zm-5 1A6 6 0 1 0 18 12a6 6 0 0 0-6-6zm0 2A4 4 0 1 1 8 12a4 4 0 0 1 4-4z"/></svg></a>
                <a href="https://www.linkedin.com/company/the-hanudhara/" class="social-btn" aria-label="LinkedIn"><svg viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg></a>
                <a href="https://x.com/TheHanuDharaa" class="social-btn" aria-label="X"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.901 1H22.58l-8.04 9.19L24 23h-7.406l-5.8-7.584L4.16 23H.48l8.6-9.832L0 1h7.594l5.243 6.932L18.901 1zM17.61 20.77h2.048L6.48 3.113H4.28L17.61 20.77z"/></svg></a>
            </div>
        </div>
        <div class="footer-col">
            <h2>Explore</h2>
            <ul>
                <li><a href="#about">About The Hanudharaa</a></li>
                <li><a href="#growth-corridor">Shanghai Vision</a></li>
                <li><a href="#companies">Industries</a></li>
                <li><a href="#explore">Virtual Tour</a></li>
                <li><a href="#amenities">Amenities</a></li>
                <li><a href="#gallery">Gallery</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h2>Other</h2>
            <ul>
                <li><a href="{{ route('terms') }}">Terms and Conditions</a></li>
                <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h2>Contact</h2>
            <ul>
                <li><a href="tel:+918586000300">+91 8586 000 300</a></li>
                <li><a href="mailto:info@thehanudharaa.com">info@thehanudharaa.com</a></li>
                <li><a href="https://maps.app.goo.gl/B4c3Wxvh8QwHX3ji6" target="_blank">Corporate Office: G-192 Sector 63 Noida Uttar Pradesh 201301</a></li>
                <li><a href="https://maps.app.goo.gl/ksvofdhotA2wc7uR7" target="_blank">Site Address: The Hanudharaa, Kotda, Dholera, Ahmedabad District, Gujarat – 382455</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy;2026 <a href="{{ url('/') }}">The Hanudharaa.</a> All rights reserved.</p>
        <p style="color:var(--muted);font-size:0.78rem;max-width:560px;text-align:right">The Shanghai comparison describes a shared development model — not a guarantee of identical results.</p>
    </div>
</footer>

<!-- ===== WHATSAPP ===== -->
<a href="https://wa.me/918586000300?text=Hello%2C%20I%20am%20interested%20in%20The%20HanuDharaa%20plots%20in%20Dholera%2C%20Gujarat.%20Please%20share%20the%20project%20details%2C%20plot%20sizes%2C%20pricing%2C%20and%20availability." id="whatsapp-btn" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
</a>

<!-- ===== LIGHTBOX ===== -->
<div id="lightbox" onclick="closeLightbox()">
    <button class="lb-close">&#10005;</button>
    <img id="lightbox-img" src="" alt="Gallery">
</div>

<!-- ===== POPUP: GET PRIORITY ACCESS ===== -->
<div id="popup-overlay">
    <div id="popup-box">
        <button class="popup-close" onclick="closePopup()">&#10005;</button>
        <div class="popup-tag">Exclusive Offer — Limited Plots</div>
        <h2>Get <span class="gold-text">Priority Access</span></h2>
        <p class="popup-intro">Secure your plot at The Hanudharaa before public launch. Join investors who are already part of Kotda's growth story.</p>
        <form class="popup-form" id="popupForm" novalidate>
            <div class="popup-field">
                <label> Name *</label>
                <input type="text" id="ppFirst" placeholder=" name">
                <span class="field-error" id="ppFirstErr">Please enter your name.</span>
            </div>
            <div class="popup-field">
                <label>Email Address *</label>
                <input type="email" id="ppEmail" placeholder="your@email.com">
                <span class="field-error" id="ppEmailErr">Please enter a valid email address.</span>
            </div>
            <div class="popup-field">
                <label>Phone Number *</label>
                <input type="tel" id="ppPhone" placeholder="+91 XXXXX XXXXX" maxlength="10" pattern="[6-9][0-9]{9}" inputmode="numeric" required>
                <span class="field-error" id="ppPhoneErr">Enter a valid 10-digit Indian mobile number.</span>
            </div>
            <div class="popup-disclaimer">
                <label>
                    <input type="checkbox" id="lpConsent" checked>
                    <span>I authorize the team to contact me via Call, SMS, WhatsApp and Email regarding this project.</span>
                </label>
            </div>
            <button type="submit" class="popup-submit-btn">Claim Priority Access &rarr;</button>
        </form>
        <div class="popup-success" id="ppSuccess">
            <strong>&#10003; You're on the priority list!</strong><br>
            Our team will reach out within 24 hours with exclusive details.
        </div>
        <button class="popup-skip" onclick="closePopup()">No thanks, I'll explore later</button>
    </div>
</div>

@endsection

@section('scripts')
<script>
function toggleConsent() {
    const text = document.getElementById("consentText");
    if (text.dataset.expanded === "true") {
        text.innerHTML = `I authorize the team to contact me via Call... <a href="javascript:void(0);" id="consentToggle" onclick="toggleConsent()">Read More</a>`;
        text.dataset.expanded = "false";
    } else {
        text.innerHTML = `I authorize the team to contact me via Call, SMS, WhatsApp and Email regarding this project. I understand that my information will be used only for property-related communication. <a href="javascript:void(0);" id="consentToggle" onclick="toggleConsent()">Read Less</a>`;
        text.dataset.expanded = "true";
    }
}

function isValidEmail(v){return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim())}
function isValidPhone(v){
    let d = v.replace(/[\s\-]/g,'').replace(/^\+91/,'').replace(/^91(?=[6-9])/,'').replace(/^0/,'');
    return /^[6-9]\d{9}$/.test(d);
}
function setError(inputEl, errEl, show){
    if(show){inputEl.classList.add('error');errEl.classList.add('show')}else{inputEl.classList.remove('error');errEl.classList.remove('show')}
}
function lockScroll(){
    const y = window.scrollY;
    document.body.dataset.scrollY = y;
    document.body.style.position = 'fixed';
    document.body.style.top = `-${y}px`;
    document.body.style.width = '100%';
}
function unlockScroll(){
    const y = parseInt(document.body.dataset.scrollY || '0', 10);
    document.body.style.position = '';
    document.body.style.top = '';
    document.body.style.width = '';
    window.scrollTo(0, y);
}
function markFormSubmitted(){
    try{ localStorage.setItem('hd_form_submitted','1'); }catch(e){}
}
function hasSubmittedForm(){
    try{ return localStorage.getItem('hd_form_submitted') === '1'; }catch(e){ return false; }
}
function submitToCRM(formData, onDone){
    const url = "https://sumiramsairealtors.in/public/c/the-hanudharaa-dholera-TnFWT/submit";
    fetch(url, { method: "POST", body: formData, headers: { 'Accept': 'application/json' }, mode: 'cors' })
    .then(response => { onDone(true); })
    .catch(err => {
        fetch(url, { method: "POST", body: formData, mode: 'no-cors' })
        .then(() => onDone(true)).catch(() => onDone(true));
    });
}
const header = document.getElementById('header');
window.addEventListener('scroll', ()=>{ header.classList.toggle('scrolled', window.scrollY > 60); });
document.getElementById('hamBtn').addEventListener('click', ()=>{ document.getElementById('mobNav').classList.add('open'); });
document.getElementById('closeNav').addEventListener('click', closeMobNav);
function closeMobNav(){document.getElementById('mobNav').classList.remove('open')}
function openInquiry(){ document.getElementById('inquiry-panel').classList.add('open'); lockScroll(); }
function closeInquiry(){ document.getElementById('inquiry-panel').classList.remove('open'); unlockScroll(); }
function submitInquiry(e){
    e.preventDefault();
    let valid=true;
    const name=document.getElementById('inqName');
    const email=document.getElementById('inqEmail');
    const phone=document.getElementById('inqPhone');
    setError(name,document.getElementById('inqNameErr'),!name.value.trim());
    if(!name.value.trim())valid=false;
    setError(email,document.getElementById('inqEmailErr'),!isValidEmail(email.value));
    if(!isValidEmail(email.value))valid=false;
    setError(phone,document.getElementById('inqPhoneErr'),!isValidPhone(phone.value));
    if(!isValidPhone(phone.value))valid=false;
    if(!valid)return;
    const formData = new FormData();
    formData.append('name', name.value.trim());
    formData.append('email', email.value.trim());
    formData.append('mobile', phone.value.trim());
    formData.append('message', document.getElementById('inqMsg').value.trim() || 'Inquiry submitted via Grab the Offer panel.');
    submitToCRM(formData, () => {
        document.getElementById('inqForm').style.display='none';
        document.getElementById('inqSuccess').classList.add('show');
        markFormSubmitted();
    });
}
function toggleFaq(btn){
    const item=btn.closest('.faq-item');
    const isOpen=item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i=>i.classList.remove('open'));
    if(!isOpen)item.classList.add('open');
}
function openLightbox(src){
    document.getElementById('lightbox-img').src=src;
    document.getElementById('lightbox').classList.add('show');
    lockScroll();
}
function closeLightbox(){document.getElementById('lightbox').classList.remove('show');unlockScroll();}
setTimeout(()=>{ if (!hasSubmittedForm()) { document.getElementById('popup-overlay').classList.add('show'); } },3000);
function closePopup(){document.getElementById('popup-overlay').classList.remove('show')}
function submitPopupForm(e) {
    e.preventDefault();
    let valid = true;
    const first = document.getElementById('ppFirst');
    const email = document.getElementById('ppEmail');
    const phone = document.getElementById('ppPhone');
    setError(first, document.getElementById('ppFirstErr'), !first.value.trim());
    if (!first.value.trim()) valid = false;
    setError(email, document.getElementById('ppEmailErr'), !isValidEmail(email.value));
    if (!isValidEmail(email.value)) valid = false;
    setError(phone, document.getElementById('ppPhoneErr'), !isValidPhone(phone.value));
    if (!isValidPhone(phone.value)) valid = false;
    if (!valid) return;
    const formData = new FormData();
    formData.append('name', first.value.trim());
    formData.append('email', email.value.trim());
    formData.append('mobile', phone.value.trim());
    formData.append('message', "Inquiry submitted via website popup form.");
    submitToCRM(formData, () => {
        document.getElementById('popupForm').style.display = 'none';
        document.getElementById('ppSuccess').classList.add('show');
        document.querySelector('.popup-skip').style.display = 'none';
        markFormSubmitted();
        setTimeout(closePopup, 4000);
    });
}
function submitContactForm(e) {
    e.preventDefault();
    fetch("{{ route('contact.submit') }}", {
        method: "POST",
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({
            name: document.getElementById('cfFirst').value.trim(),
            email: 'info@sumiramsairealtors.com',
            phone: document.getElementById('cfPhone').value.trim(),
            message: document.getElementById('cfMsg').value.trim() || "Inquiry submitted via main page contact form."
        })
    })
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            document.getElementById('contactForm').style.display = 'none';
            document.getElementById('cfSuccess').classList.add('show');
        }
    })
    .catch(() => {
        document.getElementById('contactForm').style.display = 'none';
        document.getElementById('cfSuccess').classList.add('show');
    });
}
const observer=new IntersectionObserver((entries)=>{ entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');observer.unobserve(e.target)}}); },{threshold:0.12});
document.querySelectorAll('.reveal').forEach(el=>{observer.observe(el);const r=el.getBoundingClientRect();if(r.top<window.innerHeight&&r.bottom>0)el.classList.add('visible');});
function switchTab(index){
    const track=document.getElementById('exploreTrack');
    if(!track)return;
    track.style.transform=`translateX(-${index*100}%)`;
    document.querySelectorAll('.explore-tab').forEach((tab,i)=>tab.classList.toggle('active',i===index));
    document.querySelectorAll('.explore-dot').forEach((dot,i)=>dot.classList.toggle('active',i===index));
}
function slideExplore(dir){
    const track=document.getElementById('exploreTrack');
    if(!track)return;
    let cur=Math.round(parseFloat((track.style.transform||'translateX(0)').replace('translateX(-','').replace('%)',''))/100)||0;
    let next=cur+dir; if(next<0)next=1; if(next>1)next=0;
    switchTab(next);
}
function unlock360(){document.getElementById('slide360').classList.remove('blurred')}
function submitTourForm(e){
    e.preventDefault();
    let valid=true;
    const first=document.getElementById('tourFirst');
    const email=document.getElementById('tourEmail');
    const phone=document.getElementById('tourPhone');
    if(!first.value.trim()){first.classList.add('error');document.getElementById('tourFirstErr').style.display='block';valid=false}else{first.classList.remove('error');document.getElementById('tourFirstErr').style.display='none'}
    if(!isValidEmail(email.value)){email.classList.add('error');document.getElementById('tourEmailErr').style.display='block';valid=false}else{email.classList.remove('error');document.getElementById('tourEmailErr').style.display='none'}
    if(!isValidPhone(phone.value)){phone.classList.add('error');document.getElementById('tourPhoneErr').style.display='block';valid=false}else{phone.classList.remove('error');document.getElementById('tourPhoneErr').style.display='none'}
    if(!valid)return;
    unlock360();
    markFormSubmitted();
}
function handle360Click(e){
    const slide=document.getElementById('slide360');
    if(slide&&slide.classList.contains('blurred')){e.stopPropagation();return}
}
document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('.more-card').forEach(card=>{
        const full=card.querySelector('.more-card-full');
        if(full){
            const btn=document.createElement('button');
            btn.className='read-more-btn';btn.textContent='Read More';
            card.querySelector('.more-card-body').appendChild(btn);
            btn.addEventListener('click',function(){
                card.classList.toggle('active');
                if(card.classList.contains('active')){full.style.maxHeight=full.scrollHeight+'px';btn.textContent='Read Less';}
                else{full.style.maxHeight='0px';btn.textContent='Read More';}
            });
        }
    });
    document.querySelectorAll('.hd-readmore-btn').forEach(function(btn){
        btn.addEventListener('click',function(){
            const content=this.previousElementSibling;
            if(content.classList.contains('hd-expanded')){content.classList.remove('hd-expanded');this.innerHTML='Read More &gt;&gt;&gt;';}
            else{content.classList.add('hd-expanded');this.innerHTML='Read Less &lt;&lt;&lt;';}
        });
    });
});
(function () {
    const toggleBtn = document.getElementById('aboutReadMoreBtn');
    const moreContent = document.getElementById('aboutMoreContent');
    if (!toggleBtn || !moreContent) return;
    toggleBtn.addEventListener('click', function () {
        const expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
        toggleBtn.setAttribute('aria-expanded', String(!expanded));
        moreContent.setAttribute('aria-hidden', String(expanded));
        moreContent.classList.toggle('open');
        toggleBtn.querySelector('.rm-label').textContent = expanded ? 'Read Full Story' : 'Show Less';
        if (!expanded) { setTimeout(function () { moreContent.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }, 150); }
    });
    document.querySelectorAll('.accordion-head').forEach(function (head) {
        head.addEventListener('click', function () { head.parentElement.classList.toggle('active'); });
    });
})();
document.addEventListener('DOMContentLoaded', function () {
    function wireReadMore(btnId, contentId) {
        const btn = document.getElementById(btnId);
        const content = document.getElementById(contentId);
        if (!btn || !content) return;
        btn.addEventListener('click', function () {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            content.setAttribute('aria-hidden', String(expanded));
            content.classList.toggle('open');
            const label = btn.querySelector('.growth-rm-label');
            if (label) label.textContent = expanded ? 'Read Full Story' : 'Show Less';
            if (!expanded) { setTimeout(function () { content.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }, 150); }
        });
    }
    function wireAccordion(headSelector) {
        document.querySelectorAll(headSelector).forEach(function (head) {
            head.addEventListener('click', function () {
                const item = head.parentElement;
                const isActive = item.classList.contains('active');
                document.querySelectorAll('.growth-acc-item').forEach(function (accItem) { accItem.classList.remove('active'); });
                if (!isActive) item.classList.add('active');
            });
        });
    }
    function initReveal() {
        const obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { entry.target.classList.add('visible'); obs.unobserve(entry.target); }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(function (el) { obs.observe(el); const r=el.getBoundingClientRect(); if(r.top<window.innerHeight&&r.bottom>0)el.classList.add('visible'); });
    }
    wireReadMore('growthRmBtn', 'growthRmContent');
    wireAccordion('.growth-acc-head');
    initReveal();
});
function toggleInvest(btn) {
    const card = btn.closest('.investment-card');
    card.classList.toggle('expanded');
    const arrow = btn.querySelector('.read-more-arrow');
    if (card.classList.contains('expanded')) {
        btn.textContent = 'Show Less ';
        btn.appendChild(arrow);
    } else {
        btn.textContent = 'Read More ';
        btn.appendChild(arrow);
    }
}
function openLPPopup(target) {
    document.getElementById('lpFormStep').style.display = 'block';
    document.getElementById('lpSuccessStep').style.display = 'none';
    document.getElementById('lp-popup-overlay').classList.add('show');
    lockScroll();
}
function closeLPPopup() { document.getElementById('lp-popup-overlay').classList.remove('show'); unlockScroll(); }
function openBrochurePopup() {
    document.getElementById('brochure-popup-overlay').classList.add('show');
    lockScroll();
}
function closeBrochurePopup() { document.getElementById('brochure-popup-overlay').classList.remove('show'); unlockScroll(); }
</script>
@endsection
