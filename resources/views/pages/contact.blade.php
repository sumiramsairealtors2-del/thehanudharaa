@extends('layouts.app')

@section('content')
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
@endsection
