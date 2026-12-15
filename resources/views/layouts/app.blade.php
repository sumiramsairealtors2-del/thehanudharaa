<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover, interactive-widget=resizes-content">
    <title>{{ $title ?? 'The Hanudharaa — Residential Plots Kotda, Dholera SIR' }}</title>
    <meta name="description" content="{{ $description ?? 'The Hanudharaa offers premium plots in Kotda, Dholera SIR near the Ahmedabad-Bhavnagar Highway and Dholera SIR. Gated layout, wide roads.' }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon-32x32.png') }}">
    <link rel="canonical" href="{{ $canonical ?? 'https://thehanudharaa.com/' }}">
    <meta name="msvalidate.01" content="629DA6236EFBD3CFE9B3F874F77B5D4B" />
    <meta name="robots" content="index, follow">
    <meta name="p:domain_verify" content="af561dc7173f91380019672bbfba349c"/>

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $ogTitle ?? 'The Hanudharaa – Plots in Kotda, Dholera SIR, Gujarat' }}" />
    <meta property="og:description" content="{{ $ogDescription ?? 'The Hanudharaa offers gated residential plots in Dholera Smart City, Kotda, Gujarat. Near Dholera SIR. Highway-front. Book your site visit today.' }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ $ogUrl ?? 'https://thehanudharaa.com/' }}" />
    <meta property="og:image" content="{{ $ogImage ?? asset('assets/img/banner.webp') }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="The Hanudharaa" />

    <!-- X (Twitter) Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $twitterTitle ?? 'The Hanudharaa Kotda Residential Plots in Kotda, Dholera SIR, Gujarat' }}" />
    <meta name="twitter:description" content="{{ $twitterDescription ?? 'The Hanudharaa is a gated plots township in Kotda, Dholera SIR, Gujarat. On the Ahmedabad–Bhavnagar Highway, Near Dholera SIR. Plots from 113 sq. yards. Book a site visit.' }}" />
    <meta name="twitter:image" content="{{ $twitterImage ?? asset('assets/img/banner.webp') }}" />
    <meta name="twitter:site" content="@thehanudharaa" />

    <meta name="google-site-verification" content="5nN_NxMnQ4BwU--0eWn6wHqiH2923lLZjUKgKDwbXQw">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-2CCZH40006"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-2CCZH40006');
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baskervville:ital,wght@0,400..700;1,400..700&amp;family=Cormorant+Garamond:wght@400;500;600;700&amp;family=Inter:wght@300;400;500;600;700&amp;family=Marcellus&amp;family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">

    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --bg:#0e241d;--bg2:#0a1c16;--bg3:#112b22;
            --gold1:#c9a84c;--gold2:#f0d080;--gold3:#e8c060;
            --white:#ffffff;--muted:rgba(255,255,255,0.62);--border:rgba(201,168,76,0.22);
            --grad:linear-gradient(135deg,#c9a84c 0%,#f0d080 40%,#e8c060 70%,#c9a84c 100%);
            --font-head:'Marcellus','Playfair Display',serif;
            --font-body:'Inter',sans-serif;
            --radius:12px;--transition:0.35s cubic-bezier(0.4,0,0.2,1);
            --error:#ff6b6b;--success:#4caf93;
        }
        html{scroll-behavior:smooth}
        body{background:var(--bg);color:var(--white);font-family:var(--font-body);overflow-x:hidden;line-height:1.6}
        img{max-width:100%;display:block}
        a{text-decoration:none;color:inherit}
        section{position:relative}
        h1,h2,h3,h4{font-family:var(--font-head);font-weight:400;line-height:1.2;letter-spacing:0.01em}
        .gold-text{background:#fff;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
        #gold-text{font-family:'Baskervville',serif;font-size:50px;line-height:1px;text-transform:uppercase;letter-spacing:1px;}
        #gold-text-span{ font-family:'Baskervville',serif;font-size:1em;line-height:1px;}
        .underlinetext{content:'';display:block;width:350px;height:1px;background:var(--gold1)}
        .section-label{font-size:0.74rem;letter-spacing:0.32em;text-transform:uppercase;color:var(--gold1);margin-bottom:14px;display:flex;align-items:center;gap:12px}
        .section-label::before{content:'';width:24px;height:1px;background:var(--gold1)}
        .section-title{font-size:clamp(2rem,4vw,3.2rem);margin-bottom:18px;font-weight:400}
        .section-sub{color:var(--muted);font-size:1.05rem;max-width:620px;line-height:1.85;font-weight:300}
        ::-webkit-scrollbar{width:6px}
        ::-webkit-scrollbar-track{background:var(--bg2)}
        ::-webkit-scrollbar-thumb{background:var(--gold1);border-radius:3px}

        /* ===== HEADER ===== */
        #header{position:fixed;top:0;left:0;right:0;z-index:900;padding:18px 5%;display:flex;align-items:center;justify-content:space-between;transition:background var(--transition),padding var(--transition),backdrop-filter var(--transition),border-color var(--transition);border-bottom:1px solid transparent}
        #header.scrolled{background:rgba(10,28,22,0.97);backdrop-filter:blur(14px);padding:10px 5%;border-bottom:1px solid var(--border)}
        .brand{display:flex;align-items:center;gap:14px}
        .brand-mark{width:52px;height:52px;flex-shrink:0;border-radius:8px;background:var(--bg3);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;transition:width var(--transition),height var(--transition)}
        .brand-mark::before{content:'';position:absolute;inset:0;border:1px solid var(--gold1);opacity:0.35;border-radius:8px;margin:3px}
        .brand-mark img{width:100%;height:100%;object-fit:cover;display:block}
        .brand-mark .mark-fallback{font-family:var(--font-head);font-size:1.3rem;color:var(--gold1)}
        #header.scrolled .brand-mark{width:42px;height:42px}
        .brand-text{display:flex;flex-direction:column;line-height:1.15}
        .brand-text .brand-name{font-family:var(--font-head);font-size:1.32rem;letter-spacing:0.02em;color:var(--white)}
        .brand-text .brand-name span{background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .brand-text .brand-sub{font-size:0.64rem;letter-spacing:0.32em;text-transform:uppercase;color:var(--gold1);margin-top:3px}
        nav{display:flex;gap:34px;align-items:center}
        #header.scrolled nav a{color:var(--white)}
        nav a{font-size:0.84rem;letter-spacing:0.08em;text-transform:uppercase;color:#0e241d;transition:color var(--transition);position:relative;font-weight:500}
        nav a::after{content:'';position:absolute;bottom:-5px;left:0;width:0;height:1px;background:var(--gold1);transition:width var(--transition)}
        nav a:hover::after{width:100%}
        .nav-cta{background:var(--grad);color:var(--bg)!important;padding:11px 26px;border-radius:2px;font-weight:600;font-size:0.78rem;letter-spacing:0.12em;transition:opacity var(--transition),transform var(--transition)!important;border:1px solid transparent}
        .nav-cta::after{display:none!important}
        .nav-cta:hover{opacity:0.88;transform:translateY(-1px)!important}
        .hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:4px}
        .hamburger span{display:block;width:24px;height:1.5px;background:var(--gold1);border-radius:2px;transition:var(--transition)}
        .mob-nav{display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(10,28,22,0.99);z-index:950;flex-direction:column;align-items:center;justify-content:center;gap:30px}
        .mob-nav.open{display:flex}
        .mob-nav a{font-size:1.3rem;font-family:var(--font-head);letter-spacing:0.04em}
        .mob-nav .close-btn{position:absolute;top:22px;right:22px;font-size:1.8rem;cursor:pointer;color:var(--gold1);background:none;border:none}
        .mob-nav .brand{margin-bottom:10px}

        /* ===== HERO ===== */
        #hero{min-height:100vh;display:flex;align-items:center;overflow:hidden;position:relative}
        .hero-bg{position:absolute;inset:0;background:url('{{ asset('assets/img/banner.webp') }}') center/cover no-repeat}
        .hero-bg::after{content:'';position:absolute;inset:0;background:linear-gradient(40deg,rgb(14 36 29) 0%,rgb(14 36 29 / 7%) 60%,rgb(14 36 29 / 0%) 100%)}
        .hero-content{position:relative;z-index:2;padding:0 5%;max-width:780px;margin-top:162px}
        .hero-eyebrow{display:inline-flex;align-items:center;gap:10px;font-size:1rem;letter-spacing:0.28em;text-transform:uppercase;color:var(--gold1);margin-bottom:22px}
        .hero-title{font-family:var(--font-head);font-weight:400;font-size:2em;line-height:1.60;margin-bottom:26px;letter-spacing:0.04em}
        .hero-sub{font-size:1rem;color:rgba(255,255,255,0.78);margin-bottom:40px;max-width:500px;line-height:1.2;font-weight:300}
        .hero-actions{display:flex;gap:16px;flex-wrap:wrap}
        .btn-primary{background:var(--grad);color:var(--bg);font-weight:700;padding:15px 36px;border-radius:2px;font-size:0.85rem;letter-spacing:0.1em;text-transform:uppercase;transition:opacity var(--transition),transform var(--transition);border:none;cursor:pointer;display:inline-flex;align-items:center;gap:8px}
        .btn-primary:hover{opacity:0.9;transform:translateY(-2px)}
        .btn-outline{border:1px solid var(--gold1);color:var(--gold1);padding:14px 34px;border-radius:2px;font-size:0.85rem;letter-spacing:0.1em;text-transform:uppercase;transition:background var(--transition),color var(--transition),transform var(--transition);display:inline-flex;align-items:center;gap:8px}
        .btn-outline:hover{background:var(--gold1);color:var(--bg);transform:translateY(-2px)}
        .hero-scroll{position:absolute;bottom:12px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:6px;z-index:2}
        .hero-scroll span{font-size:0.7rem;letter-spacing:0.24em;color:var(--muted);text-transform:uppercase}
        .scroll-line{width:1px;height:48px;background:linear-gradient(to bottom,var(--gold1),transparent);animation:scrollLine 1.8s ease-in-out infinite}
        @keyframes scrollLine{0%,100%{opacity:0;transform:scaleY(0);transform-origin:top}50%{opacity:1;transform:scaleY(1)}}

        /* iOS SAFARI FIXES */
        input, select, textarea { font-size: 16px !important; -webkit-appearance: none; appearance: none; touch-action: manipulation; }
        .btn-primary, .btn-outline, .form-submit-btn, .inq-submit, .popup-submit-btn, .lp-unlock-btn, .tour-form-submit, .nav-cta, .read-more-btn { -webkit-tap-highlight-color: transparent; touch-action: manipulation; }
        #inquiry-panel { height: 100vh; height: 100dvh; }
        #popup-box, #lp-popup-box, #brochure-popup-box { max-height: 96vh; max-height: 96dvh; }
        #whatsapp-btn { bottom: calc(28px + env(safe-area-inset-bottom)); right: calc(28px + env(safe-area-inset-bottom)); }
        #grab-offer-tab { padding-bottom: env(safe-area-inset-bottom); }

        /* ===== MARQUEE ===== */
        .marquee-section{background:var(--bg2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:20px 0;overflow:hidden}
        .marquee-track{display:flex;gap:60px;animation:marquee 30s linear infinite;width:max-content}
        .marquee-track:hover{animation-play-state:paused}
        .marquee-item{display:flex;align-items:center;gap:14px;white-space:nowrap;font-size:0.86rem;color:var(--muted);letter-spacing:0.08em;text-transform:uppercase}
        .marquee-item .dot{width:5px;height:5px;border-radius:50%;background:var(--gold1);flex-shrink:0}
        .marquee-item strong{color:var(--gold1);font-weight:600}
        @keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

        /* ===== ABOUT ===== */
        #about{padding:110px 5%}
        .about-grid{display:grid;grid-template-columns:1fr 1fr;gap:70px;align-items:center;max-width:1200px;margin:0 auto}
        .about-img-wrap{position:relative}
        .about-img-wrap img{width:100%;border-radius:var(--radius);object-fit:cover;height:520px}
        .about-badge{position:absolute;bottom:-24px;right:-24px;background:var(--grad);color:var(--bg);padding:24px 28px;border-radius:4px;text-align:center;font-family:var(--font-head)}
        .about-badge .num{font-size:2.4rem;font-weight:600;display:block;line-height:1;font-family:var(--font-head)}
        .about-badge .lbl{font-size:0.7rem;letter-spacing:0.16em;text-transform:uppercase;margin-top:4px;display:block}
        .about-text .section-sub{margin-bottom:32px}
        .about-checks{display:flex;flex-direction:column;gap:14px}
        .check-item{display:flex;align-items:flex-start;gap:12px;font-size:0.95rem;color:rgba(255,255,255,0.8);font-weight:300}
        .check-icon{width:22px;height:22px;background:var(--grad);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;font-size:0.65rem;color:var(--bg)}

        /* ===== STATS ===== */
        #stats{padding:80px 5%;background:var(--bg3)}
        .stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:var(--border);max-width:1100px;margin:0 auto;border-radius:var(--radius);overflow:hidden}
        .stat-card{background:var(--bg3);padding:50px 40px;text-align:center;position:relative;overflow:hidden;transition:background var(--transition)}
        .stat-card:hover{background:var(--bg2)}
        .stat-icon{width:56px;height:56px;margin:0 auto 20px;background:linear-gradient(135deg,rgba(201,168,76,0.15),rgba(240,208,128,0.05));border-radius:14px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border)}
        .stat-icon svg{width:28px;height:28px;fill:var(--gold1)}
        .stat-num{font-family:var(--font-head);font-size:2.8rem;font-weight:600;margin-bottom:6px;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .stat-label{font-size:0.88rem;color:var(--muted);line-height:1.6;max-width:200px;margin:0 auto;font-weight:300}

        /* ===== EXPLORE ===== */
        #explore{padding:100px 5%;background:var(--bg2)}
        .explore-inner{max-width:1200px;margin:0 auto}
        .explore-head{text-align:center;margin-bottom:50px}
        .explore-head .section-label{justify-content:center}
        .explore-tabs{display:flex;justify-content:center;gap:0;margin-bottom:40px;border:1px solid var(--border);border-radius:50px;overflow:hidden;max-width:420px;margin:0 auto 40px}
        .explore-tab{flex:1;padding:13px 28px;background:none;border:none;color:var(--muted);font-family:var(--font-head);font-size:0.88rem;font-weight:400;cursor:pointer;transition:background var(--transition),color var(--transition);display:flex;align-items:center;justify-content:center;gap:8px;letter-spacing:0.04em}
        .explore-tab.active{background:var(--grad);color:var(--bg)}
        .explore-tab:first-child{border-radius:50px 0 0 50px}
        .explore-tab:last-child{border-radius:0 50px 50px 0}
        .explore-slider-viewport{position:relative;overflow:hidden;border-radius:20px;border:2px solid var(--border);box-shadow:0 30px 80px rgba(0,0,0,0.5);background:#000}
        .explore-slider-track{display:flex;transition:transform 0.6s cubic-bezier(0.4,0,0.2,1);will-change:transform}
        .explore-slide{min-width:100%;position:relative}
        .explore-slide-video iframe,.explore-slide-video video{width:100%;height:580px;display:block;border:none}
        .explore-slide-video .slide-label-bar{position:absolute;top:0;left:0;right:0;height:60px;background:linear-gradient(to bottom,rgba(14,36,29,0.9),transparent);display:flex;align-items:center;padding:0 24px;pointer-events:none;z-index:2}
        .explore-slide-360{position:relative;cursor:pointer}
        .explore-slide-360 iframe{width:100%;height:580px;display:block;border:none;transition:filter 0.4s ease;pointer-events:none}
        .explore-slide-360.blurred iframe{filter:blur(12px) brightness(0.4);pointer-events:none}
        .explore-slide-360:not(.blurred) iframe{pointer-events:auto}
        .tour-badge{background:var(--grad);color:var(--bg);padding:5px 16px;border-radius:50px;font-size:0.72rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase}
        .slide-label-bar{position:absolute;top:0;left:0;right:0;height:60px;background:linear-gradient(to bottom,rgba(14,36,29,0.9),transparent);display:flex;align-items:center;padding:0 24px;pointer-events:none;z-index:4}
        .tour-blur-overlay{position:absolute;inset:0;z-index:3;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity 0.4s ease}
        .explore-slide-360.blurred .tour-blur-overlay{opacity:1;pointer-events:all}
        .tour-inquiry-card{background:rgba(10,28,22,0.96);border:1px solid var(--border);border-radius:20px;padding: 7px 36px;max-width:400px;width:90%;backdrop-filter:blur(20px);box-shadow:0 20px 60px rgba(0,0,0,0.6);animation:cardPop 0.4s cubic-bezier(0.4,0,0.2,1)}
        @keyframes cardPop{from{opacity:0;transform:scale(0.9) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
        .tour-inquiry-card h3{font-family:var(--font-head);font-size:1.35rem;margin-bottom:6px;text-align:center}
        .tour-inquiry-card p{font-size:0.85rem;color:var(--muted);text-align:center;margin-bottom:22px;line-height:1.6}
        .tour-form{display:flex;flex-direction:column;gap:6px}
        .tour-form input{background:rgba(255,255,255,0.07);border:1px solid var(--border);border-radius:8px;color:var(--white);padding: 4px 12px;font-family:var(--font-body);font-size:0.88rem;outline:none;transition:border-color var(--transition)}
        .tour-form input:focus{border-color:var(--gold1)}
        .tour-form-submit{background:var(--grad);color:var(--bg);border:none;padding:13px;border-radius:50px;font-family:var(--font-head);font-weight:700;font-size:0.62rem;cursor:pointer;transition:opacity var(--transition)}
        .tour-form-submit:hover{opacity:0.88}
        .tour-card-close{position:absolute;top:-14px;right:-14px;width:32px;height:32px;background:var(--bg3);border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:1rem;color:var(--muted);transition:color var(--transition),border-color var(--transition)}
        .tour-card-close:hover{color:var(--gold1);border-color:var(--gold1)}
        .tour-inquiry-card{position:relative}
        .explore-nav{position:absolute;bottom:20px;left:50%;transform:translateX(-50%);display:flex;align-items:center;gap:16px;z-index:5}
        .explore-dot{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,0.3);transition:background var(--transition),transform var(--transition);cursor:pointer}
        .explore-dot.active{background:var(--gold1);transform:scale(1.4)}
        .explore-arrows-side{position:absolute;top:50%;transform:translateY(-50%);display:flex;justify-content:space-between;width:100%;padding:0 14px;z-index:5;pointer-events:none}
        .explore-arrows-side button{pointer-events:all;width:44px;height:44px;background:rgba(14,36,29,0.75);border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;backdrop-filter:blur(8px);transition:border-color var(--transition),background var(--transition)}
        .explore-arrows-side button:hover{border-color:var(--gold1);background:rgba(201,168,76,0.15)}
        .explore-arrows-side button svg{width:18px;height:18px;fill:none;stroke:var(--white);stroke-width:2}
        .swipe-cue{text-align:center;margin-top:16px;font-size:0.78rem;color:var(--muted);letter-spacing:0.1em;display:flex;align-items:center;justify-content:center;gap:8px}
        .swipe-cue span{width:28px;height:1px;background:var(--border);display:inline-block}

        /* ===== AMENITIES ===== */
        #amenities{padding:100px 5%}
        .amenities-inner{max-width:1200px;margin:0 auto}
        .amenities-head{text-align:center;margin-bottom:60px}
        .amenities-head .section-label{justify-content:center}
        .amenities-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
        .amenity-card{border-radius:var(--radius);overflow:hidden;position:relative;aspect-ratio:3/4;cursor:pointer}
        .amenity-card img{width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease}
        .amenity-card:hover img{transform:scale(1.07)}
        .amenity-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(14,36,29,0.9) 0%,rgba(14,36,29,0.1) 60%,transparent 100%)}
        .amenity-label{position:absolute;bottom:20px;left:18px;right:18px}
        .amenity-label h4{font-family:var(--font-head);font-size:1.05rem;margin-bottom:4px}
        .amenity-label span{font-size:0.76rem;color:var(--gold1);letter-spacing:0.08em}
        .amenity-icon{position:absolute;top:16px;right:16px;width:38px;height:38px;background:rgba(201,168,76,0.15);border:1px solid rgba(201,168,76,0.3);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;backdrop-filter:blur(6px)}

        /* ===== GALLERY ===== */
        #gallery{padding:100px 5%;background:var(--bg3)}
        .gallery-inner{max-width:1200px;margin:0 auto}
        .gallery-head{text-align:center;margin-bottom:50px}
        .gallery-head .section-label{justify-content:center}
        .gallery-grid{display:grid;grid-template-columns:repeat(3,1fr);grid-template-rows:auto auto;gap:16px}
        .gallery-item{border-radius:12px;overflow:hidden;cursor:pointer;position:relative}
        .gallery-item img{width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease}
        .gallery-item:hover img{transform:scale(1.05)}
        .gallery-item:first-child{grid-column:1/3;grid-row:1/2}
        .gallery-item:first-child img{height:320px}
        .gallery-item:not(:first-child) img{height:200px}
        .gallery-overlay{position:absolute;inset:0;background:rgba(14,36,29,0.4);opacity:0;transition:opacity var(--transition);display:flex;align-items:center;justify-content:center}
        .gallery-item:hover .gallery-overlay{opacity:1}
        .gallery-overlay svg{width:40px;height:40px;fill:var(--gold1)}

        /* ===== SHANGHAI / GROWTH CORRIDOR ===== */
        #growth-corridor{padding:110px 5%;background:var(--bg)}
        .growth-inner{max-width:1200px;margin:0 auto}
        .growth-head{margin-bottom:50px;max-width:760px}
        .growth-intro{font-family:var(--font-body);font-size:1rem;font-weight:300;color:rgba(255,255,255,0.88);line-height:1.7;margin-bottom:18px}
        .growth-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin:60px 0}
        .growth-card{background:linear-gradient(135deg,rgba(17,43,34,0.8) 0%,rgba(10,28,22,0.8) 100%);border:1px solid var(--border);border-radius:var(--radius);padding:32px 28px;position:relative;overflow:hidden;transition:all var(--transition);cursor:pointer}
        .growth-card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(201,168,76,0.1) 0%,transparent 100%);opacity:0;transition:opacity var(--transition)}
        .growth-card:hover{border-color:var(--gold1);transform:translateY(-8px);box-shadow:0 16px 40px rgba(201,168,76,0.15)}
        .growth-card:hover::before{opacity:1}
        .gc-num{font-family:var(--font-head);font-size:3rem;font-weight:600;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;display:block;margin-bottom:16px;line-height:1}
        .growth-card h4{font-size:1.3rem;margin-bottom:12px;color:var(--gold2);position:relative;z-index:1}
        .growth-card p{font-size:0.95rem;color:var(--muted);line-height:1.7;font-weight:300;position:relative;z-index:1}
        .growth-rm-btn{display:inline-flex;align-items:center;gap:8px;margin-top:40px;padding:14px 32px;background:transparent;border:1.5px solid var(--gold1);color:var(--gold1);font-family:var(--font-head);font-size:14px;letter-spacing:0.8px;cursor:pointer;border-radius:50px;transition:all var(--transition);text-transform:uppercase;font-weight:500}
        .growth-rm-btn:hover{background:var(--gold1);color:var(--bg);transform:translateY(-2px);box-shadow:0 8px 20px rgba(201,168,76,0.3)}
        .growth-rm-icon{display:inline-block;transition:transform 0.4s cubic-bezier(0.4,0,0.2,1);font-size:18px}
        .growth-rm-btn[aria-expanded="true"] .growth-rm-icon{transform:rotate(180deg)}
        .growth-rm-content{max-height:0;overflow:hidden;transition:max-height 0.6s cubic-bezier(0.4,0,0.2,1);margin-top:0}
        .growth-rm-content.open{max-height:8000px;margin-top:40px}
        .growth-rm-inner{padding:40px 0}
        .growth-detail-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:32px;margin-bottom:40px}
        .growth-detail-card{background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);padding:32px;transition:all var(--transition);position:relative;overflow:hidden}
        .growth-detail-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:4px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform var(--transition)}
        .growth-detail-card:hover::before{transform:scaleX(1)}
        .growth-detail-card:hover{border-color:var(--gold1);transform:translateX(4px)}
        .growth-detail-title{font-family:var(--font-head);font-size:1.25rem;color:var(--gold2);margin-bottom:16px;display:flex;align-items:center;gap:12px}
        .growth-detail-title::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--gold1);flex-shrink:0}
        .growth-detail-card p{font-size:0.95rem;color:var(--muted);line-height:1.8;margin-bottom:12px;font-weight:300}
        .growth-detail-card p:last-child{margin-bottom:0}
        .growth-acc-container{display:grid;grid-template-columns:1fr;gap:16px}
        .growth-acc-item{background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:all var(--transition)}
        .growth-acc-item.active{border-color:var(--gold1);box-shadow:0 12px 32px rgba(201,168,76,0.1)}
        .growth-acc-head{width:100%;display:flex;justify-content:space-between;align-items:center;background:transparent;border:none;text-align:left;padding:24px 28px;cursor:pointer;font-family:var(--font-head);font-size:16px;color:var(--white);font-weight:400;letter-spacing:0.3px;transition:background var(--transition)}
        .growth-acc-head:hover{background:rgba(201,168,76,0.05)}
        .growth-acc-item.active .growth-acc-head{background:rgba(201,168,76,0.08);color:var(--gold2)}
        .growth-acc-icon{font-size:20px;color:var(--gold1);transition:transform 0.4s cubic-bezier(0.4,0,0.2,1);display:inline-block;flex-shrink:0}
        .growth-acc-item.active .growth-acc-icon{transform:rotate(45deg)}
        .growth-acc-body{max-height:0;overflow:hidden;transition:max-height 0.4s cubic-bezier(0.4,0,0.2,1),padding 0.4s ease}
        .growth-acc-item.active .growth-acc-body{max-height:2000px}
        .growth-acc-body-inner{padding:0 28px 28px;border-top:1px solid var(--border)}
        .growth-acc-body-inner p{margin-bottom:16px;font-size:0.95rem;line-height:1.85;color:var(--muted);font-weight:300}
        .growth-acc-body-inner p:last-child{margin-bottom:0}
        .growth-sublabel{margin-top:20px;margin-bottom:12px;font-family:var(--font-head);font-size:14px;color:var(--gold1);text-transform:uppercase;letter-spacing:0.5px;font-weight:500}
        .growth-list{margin:12px 0 16px 20px;padding:0}
        .growth-list li{margin-bottom:10px;font-size:0.94rem;line-height:1.7;color:var(--muted);list-style-type:disc;font-weight:300}
        .growth-note{margin-top:40px;padding:20px 24px;background:rgba(201,168,76,0.06);border:1px solid var(--border);border-radius:var(--radius);font-size:0.88rem;color:var(--muted);line-height:1.7;font-style:italic;text-align:center}

        /* ===== COMPANIES ===== */
        #companies{padding:110px 5%;background:var(--bg2)}
        .companies-inner{max-width:1100px;margin:0 auto}
        .companies-head{margin-bottom:46px;text-align:center}
        .companies-head .section-label{justify-content:center}
        .table-wrap{overflow-x:auto;border:1px solid var(--border);border-radius:var(--radius);background:var(--bg3)}
        table.lux-table{width:100%;border-collapse:collapse;min-width:680px}
        table.lux-table th{font-family:var(--font-head);font-size:0.82rem;letter-spacing:0.08em;text-transform:uppercase;color:var(--gold1);text-align:left;padding:18px 22px;border-bottom:1px solid var(--border);background:rgba(201,168,76,0.06)}
        table.lux-table td{padding:18px 22px;font-size:0.9rem;color:rgba(255,255,255,0.85);border-bottom:1px solid var(--border);font-weight:300;line-height:1.6}
        table.lux-table tr:last-child td{border-bottom:none}
        table.lux-table td:first-child{font-weight:500;color:var(--white)}
        .companies-note{margin-top:24px;font-size:0.88rem;color:var(--muted);line-height:1.8;font-weight:300}

        /* ===== GOVT ===== */
        #govt{padding:100px 5%}
        .govt-inner{max-width:1100px;margin:0 auto}
        .govt-head{margin-bottom:46px;text-align:center}
        .govt-head .section-label{justify-content:center}
        .govt-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
        .govt-card{background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);padding:30px 26px;transition:transform var(--transition),border-color var(--transition)}
        .govt-card:hover{transform:translateY(-6px);border-color:var(--gold1)}
        .govt-card h4{font-size:1.08rem;margin-bottom:12px;color:var(--gold2)}
        .govt-card p{font-size:0.88rem;color:var(--muted);line-height:1.8;font-weight:300}

        /* ===== CONNECTIVITY ===== */
        #connectivity{padding:110px 5%;background:var(--bg3)}
        .connectivity-inner{max-width:1100px;margin:0 auto}
        .connectivity-head{margin-bottom:46px;text-align:center}
        .connectivity-head .section-label{justify-content:center}
        .connectivity-note{margin-top:24px;font-size:0.88rem;color:var(--muted);line-height:1.8;font-weight:300;max-width:760px}

        /* ===== HIGHLIGHTS ===== */
        #highlights{padding:100px 5%}
        .highlights-inner{max-width:1100px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:60px}
        .highlights-col h3{font-size:1.4rem;margin-bottom:24px;color:var(--gold2)}
        .highlights-list{display:flex;flex-direction:column;gap:14px}
        .hl-item{display:flex;align-items:flex-start;gap:14px;font-size:0.94rem;color:rgba(255,255,255,0.82);font-weight:300;line-height:1.6}
        .hl-dot{width:7px;height:7px;border-radius:50%;background:var(--gold1);margin-top:8px;flex-shrink:0}

        /* ===== AUDIENCE ===== */
        #audience{padding:100px 5%;background:var(--bg2)}
        .audience-inner{max-width:1100px;margin:0 auto}
        .audience-head{margin-bottom:46px;text-align:center}
        .audience-head .section-label{justify-content:center}
        .audience-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
        .audience-card{background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);padding:26px 24px;text-align:left;transition:border-color var(--transition),transform var(--transition)}
        .audience-card:hover{border-color:var(--gold1);transform:translateY(-4px)}
        .audience-card h4{font-size:1rem;color:var(--gold2);margin-bottom:8px}
        .audience-card p{font-size:0.85rem;color:var(--muted);line-height:1.7;font-weight:300}

        /* ===== FAQ ===== */
        #faq{padding:100px 5%}
        .faq-inner{max-width:860px;margin:0 auto}
        .faq-head{text-align:center;margin-bottom:60px}
        .faq-head .section-label{justify-content:center}
        .faq-item{border-bottom:1px solid var(--border)}
        .faq-q{width:100%;display:flex;align-items:center;justify-content:space-between;padding:22px 0;font-family:var(--font-head);font-size:1.05rem;background:none;border:none;color:var(--white);cursor:pointer;text-align:left;gap:16px;transition:color var(--transition)}
        .faq-q:hover{color:var(--gold1)}
        .faq-icon{width:28px;height:28px;background:linear-gradient(135deg,rgba(201,168,76,0.15),rgba(240,208,128,0.05));border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:transform var(--transition),background var(--transition)}
        .faq-item.open .faq-icon{transform:rotate(45deg);background:var(--grad)}
        .faq-icon svg{width:14px;height:14px;stroke:var(--gold1);fill:none;stroke-width:2}
        .faq-item.open .faq-icon svg{stroke:var(--bg)}
        .faq-a{max-height:0;overflow:hidden;transition:max-height 0.45s cubic-bezier(0.4,0,0.2,1),padding var(--transition)}
        .faq-a-inner{padding:0 0 20px;color:var(--muted);font-size:0.96rem;line-height:1.8;font-weight:300}
        .faq-item.open .faq-a{max-height:300px}

        /* ===== MORE CONTENT ===== */
        #more-content{padding:100px 5%;background:var(--bg2)}
        .more-inner{max-width:1100px;margin:0 auto}
        .more-head{text-align:center;margin-bottom:50px}
        .more-head .section-label{justify-content:center}
        .more-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
        .more-card{background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:transform var(--transition),box-shadow var(--transition)}
        .more-card:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,0.4)}
        .more-card-img{height:200px;overflow:hidden}
        .more-card-img img{width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease}
        .more-card:hover .more-card-img img{transform:scale(1.05)}
        .more-card-body{padding:24px}
        .more-card-body h4{font-family:var(--font-head);font-size:1.1rem;margin-bottom:8px}
        .more-card-body p{font-size:0.9rem;color:var(--muted);line-height:1.75;font-weight:300}
        .more-card-full{max-height:0;overflow:hidden;transition:max-height 0.5s ease}
        .more-card.active .more-card-full{max-height:500px}
        .more-card-full p{font-size:0.88rem;color:var(--muted);line-height:1.8;font-weight:300;margin-top:14px;padding-top:14px;border-top:1px solid var(--border)}
        .read-more-btn{display:inline-flex;align-items:center;gap:6px;margin-top:15px;padding:8px 16px;border:1px solid var(--gold2);background:transparent;color:var(--gold2);cursor:pointer;border-radius:30px;font-size:0.9rem;font-weight:500;transition:all .3s ease}
        .read-more-btn:hover{background:var(--gold2);color:#fff}
        .hd-readmore-wrap{position:relative}
        .hd-readmore-content{max-height:52px;overflow:hidden;position:relative;transition:max-height .5s ease}
        .hd-readmore-content.hd-expanded{max-height:1000px}
        .hd-readmore-btn{background:none;border:none;color:var(--gold2);font-size:15px;font-weight:600;cursor:pointer;margin-top:12px;padding:0;transition:.3s}
        .hd-readmore-btn:hover{opacity:.8}

        /* ===== BLOG ===== */
        #blog{padding:100px 5%}
        .blog-inner{max-width:1200px;margin:0 auto}
        .blog-head{text-align:center;margin-bottom:50px}
        .blog-head .section-label{justify-content:center}
        .blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
        .blog-card{background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:transform var(--transition),box-shadow var(--transition)}
        .blog-card:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,0.4)}
        .blog-img{height:200px;overflow:hidden}
        .blog-img img{width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease}
        .blog-card:hover .blog-img img{transform:scale(1.05)}
        .blog-body{padding:24px}
        .blog-tag{font-size:0.72rem;letter-spacing:0.16em;text-transform:uppercase;color:var(--gold1);margin-bottom:10px;display:block}
        .blog-body h4{font-family:var(--font-head);font-size:1.1rem;margin-bottom:8px;line-height:1.35}
        .blog-body p{font-size:0.88rem;color:var(--muted);line-height:1.7;margin-bottom:16px;font-weight:300}
        .blog-meta{display:flex;align-items:center;justify-content:space-between;font-size:0.78rem;color:var(--muted)}
        .blog-meta a{color:var(--gold1)}

        /* ===== CONTACT SECTION ===== */
        #contact{padding:110px 5%;background:var(--bg)}
        .contact-inner{max-width:1100px;margin:0 auto}
        .contact-head{text-align:center;margin-bottom:60px}
        .contact-head .section-label{justify-content:center}
        .contact-layout{display:grid;grid-template-columns:1fr 1.4fr;gap:60px;align-items:start}
        .contact-info{display:flex;flex-direction:column;gap:32px}
        .contact-info-title{font-family:var(--font-head);font-size:1.6rem;margin-bottom:12px;line-height:1.3}
        .contact-info-sub{font-size:0.96rem;color:var(--muted);line-height:1.85;font-weight:300;margin-bottom:10px}
        .contact-detail-cards{display:flex;flex-direction:column;gap:16px}
        .c-detail-card{display:flex;align-items:flex-start;gap:16px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);padding:20px 22px;transition:border-color var(--transition),transform var(--transition)}
        .c-detail-card:hover{border-color:var(--gold1);transform:translateX(4px)}
        .c-detail-icon{width:44px;height:44px;background:linear-gradient(135deg,rgba(201,168,76,0.18),rgba(240,208,128,0.06));border:1px solid var(--border);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .c-detail-icon svg{width:20px;height:20px;stroke:var(--gold1);fill:none;stroke-width:1.8}
        .c-detail-text .c-label{font-size:0.72rem;letter-spacing:0.18em;text-transform:uppercase;color:var(--gold1);display:block;margin-bottom:4px}
        .c-detail-text .c-value{font-size:0.96rem;color:var(--white);font-weight:400;display:block}
        .c-detail-text .c-value a{color:var(--white);transition:color var(--transition)}
        .c-detail-text .c-value a:hover{color:var(--gold1)}
        .c-office-row{display:flex;gap:12px;margin-top:8px}
        .c-office-pill{background:rgba(201,168,76,0.08);border:1px solid var(--border);border-radius:50px;padding:8px 18px;font-size:0.8rem;color:var(--muted);display:flex;align-items:center;gap:6px}
        .c-office-pill::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--gold1);flex-shrink:0}

        /* Contact Form */
        .contact-form-wrap{background:var(--bg3);border:1px solid var(--border);border-radius:20px;padding:44px 40px}
        .contact-form-wrap h3{font-family:var(--font-head);font-size:1.45rem;margin-bottom:6px}
        .contact-form-wrap .form-sub{font-size:0.88rem;color:var(--muted);margin-bottom:28px;font-weight:300;line-height:1.6}
        .contact-form{display:flex;flex-direction:column;gap:18px}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .field-wrap{display:flex;flex-direction:column;gap:6px}
        .field-wrap label{font-size:0.74rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--gold1)}
        .field-wrap input,
        .field-wrap select,
        .field-wrap textarea{background:rgba(255,255,255,0.05);border:1px solid var(--border);border-radius:8px;color:var(--white);padding:12px 14px;font-family:var(--font-body);font-size:0.9rem;outline:none;transition:border-color var(--transition),box-shadow var(--transition);width:100%}
        .field-wrap input:focus,
        .field-wrap select:focus,
        .field-wrap textarea:focus{border-color:var(--gold1);box-shadow:0 0 0 3px rgba(201,168,76,0.1)}
        .field-wrap input.error,
        .field-wrap select.error,
        .field-wrap textarea.error{border-color:var(--error)}
        .field-wrap select{cursor:pointer}
        .field-wrap select option{background:var(--bg2)}
        .field-wrap textarea{resize:vertical;min-height:110px}
        .field-error{font-size:0.76rem;color:var(--error);display:none;margin-top:4px}
        .field-error.show{display:block}
        .form-submit-btn{background:var(--grad);color:var(--bg);border:none;padding:15px;border-radius:50px;font-family:var(--font-head);font-weight:700;font-size:0.96rem;cursor:pointer;transition:opacity var(--transition),transform var(--transition);margin-top:6px;display:flex;align-items:center;justify-content:center;gap:8px}
        .form-submit-btn:hover{opacity:0.88;transform:translateY(-2px)}
        .form-success-msg{display:none;text-align:center;padding:20px;background:rgba(76,175,147,0.1);border:1px solid rgba(76,175,147,0.3);border-radius:12px;color:var(--success);font-size:0.95rem;line-height:1.6}
        .form-success-msg.show{display:block}

        /* ===== FOOTER ===== */
        #footer{background:var(--bg2);border-top:1px solid var(--border);padding:70px 5% 30px}
        .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:50px;max-width:1200px;margin:0 auto 50px}
        .footer-brand .brand{margin-bottom:16px}
        .footer-brand p{font-size:0.9rem;color:var(--muted);line-height:1.8;max-width:300px;font-weight:300}
        .footer-col h5{font-family:var(--font-head);font-size:1rem;margin-bottom:20px;color:var(--gold1);font-weight:400}
        .footer-col ul{list-style:none;display:flex;flex-direction:column;gap:10px}
        .footer-col ul li a{font-size:0.88rem;color:var(--muted);transition:color var(--transition)}
        .footer-col ul li a:hover{color:var(--gold1)}
        .footer-bottom{max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;padding-top:28px;border-top:1px solid var(--border);flex-wrap:wrap;gap:16px}
        .footer-bottom p{font-size:0.8rem;color:var(--muted)}
        .social-row{display:flex;gap:12px}
        .social-btn{width:38px;height:38px;border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;transition:border-color var(--transition),background var(--transition)}
        .social-btn:hover{border-color:var(--gold1);background:rgba(201,168,76,0.1)}
        .social-btn svg{width:16px;height:16px;fill:var(--muted);transition:fill var(--transition)}
        .social-btn:hover svg{fill:var(--gold1)}

        /* ===== GRAB OFFER TAB ===== */
        #grab-offer-tab{position:fixed;right:0;top:50%;transform:translateY(-50%) rotate(180deg);z-index:800;writing-mode:vertical-rl;text-orientation:mixed}
        #grab-offer-tab button{background:var(--grad);color:var(--bg);border:none;padding:20px 14px;font-family:var(--font-head);font-size:0.82rem;font-weight:700;letter-spacing:0.14em;cursor:pointer;border-radius:0px 10px 10px 0px;box-shadow:-4px 0 20px rgba(201,168,76,0.35);transition:opacity var(--transition);position:relative;overflow:hidden;animation:grabPulse 2.5s ease-in-out infinite}
        #grab-offer-tab button::before{content:'';position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:linear-gradient(45deg,transparent 30%,rgba(255,255,255,0.25) 50%,transparent 70%);animation:grabShine 2.5s ease-in-out infinite}
        @keyframes grabPulse{0%,100%{box-shadow:-4px 0 20px rgba(201,168,76,0.35),-8px 0 0 0 rgba(201,168,76,0)}50%{box-shadow:-4px 0 30px rgba(201,168,76,0.6),-8px 0 0 0 rgba(201,168,76,0.12)}}
        @keyframes grabShine{0%{transform:translateX(-100%) translateY(-100%)}100%{transform:translateX(100%) translateY(100%)}}
        #grab-offer-tab button:hover{opacity:0.9}

        /* ===== INQUIRY PANEL ===== */
        #inquiry-panel{position:fixed;right:-420px;top:0px;width:400px;height:100vh;background:var(--bg2);border-left:1px solid var(--border);z-index:850;transition:right 0.45s cubic-bezier(0.4,0,0.2,1);padding:90px 28px;backdrop-filter:blur(10px)}
        #inquiry-panel.open{right:0}
        .inq-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px}
        .inq-header h3{font-family:var(--font-head);font-size:1.4rem}
        .inq-header h3 span{background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .close-inq{width:34px;height:34px;border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;background:none;color:var(--muted);font-size:1.2rem;transition:border-color var(--transition),color var(--transition)}
        .close-inq:hover{border-color:var(--gold1);color:var(--gold1)}
        .inq-form{display:flex;flex-direction:column;gap:16px}
        .field-group{display:flex;flex-direction:column;gap:6px}
        .field-group label{font-size:0.74rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--gold1)}
        .field-group input,.field-group select,.field-group textarea{background:rgba(255,255,255,0.05);border:1px solid var(--border);border-radius:8px;color:var(--white);padding:12px 14px;font-family:var(--font-body);font-size:0.9rem;outline:none;transition:border-color var(--transition),box-shadow var(--transition)}
        .field-group input:focus,.field-group select:focus,.field-group textarea:focus{border-color:var(--gold1);box-shadow:0 0 0 3px rgba(201,168,76,0.1)}
        .field-group input.error,.field-group textarea.error{border-color:var(--error)}
        .field-group select{cursor:pointer}
        .field-group select option{background:var(--bg2)}
        .field-group textarea{resize:vertical;min-height:40px}
        .field-group .field-error{font-size:0.76rem;color:var(--error);display:none;margin-top:4px}
        .field-group .field-error.show{display:block}
        .inq-submit{background:var(--grad);color:var(--bg);border:none;padding:15px;border-radius:50px;font-family:var(--font-head);font-weight:700;font-size:0.95rem;cursor:pointer;transition:opacity var(--transition),transform var(--transition);margin-top:6px}
        .inq-submit:hover{opacity:0.88;transform:translateY(-2px)}
        .inq-note{font-size:0.76rem;color:var(--muted);text-align:center;line-height:1.6;margin-top:4px}
        .inq-disclaimer{margin:4px 0;padding:12px 14px;background:rgba(201,168,76,0.08);border:1px solid var(--border);border-radius:10px}
        .inq-disclaimer label{display:flex;align-items:flex-start;gap:10px;cursor:pointer;line-height:1.5}
        .inq-disclaimer input[type="checkbox"]{accent-color:var(--gold1);width:18px;height:18px;margin-top:2px;flex-shrink:0}
        .inq-disclaimer span{color:var(--muted);font-size: 8px;font-family:var(--font-body)}
        .inq-disclaimer a{color:var(--gold2);text-decoration:none}
        .inq-disclaimer a:hover{text-decoration:underline}
        .inq-success{display:none;text-align:center;padding:20px;background:rgba(76,175,147,0.1);border:1px solid rgba(76,175,147,0.3);border-radius:12px;color:var(--success);font-size:0.95rem;line-height:1.6;margin-top:16px}
        .inq-success.show{display:block}

        /* ===== WHATSAPP ===== */
        #whatsapp-btn{position:fixed;bottom:28px;right:28px;z-index:850;width:58px;height:58px;background:#25D366;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 24px rgba(37,211,102,0.45);transition:transform var(--transition),box-shadow var(--transition);animation:waPulse 2s ease-in-out infinite}
        #whatsapp-btn:hover{transform:scale(1.12);box-shadow:0 8px 32px rgba(37,211,102,0.6)}
        #whatsapp-btn svg{width:30px;height:30px;fill:#fff}
        @keyframes waPulse{0%,100%{box-shadow:0 6px 24px rgba(37,211,102,0.45),0 0 0 0 rgba(37,211,102,0)}50%{box-shadow:0 6px 24px rgba(37,211,102,0.45),0 0 0 10px rgba(37,211,102,0)}}

        /* ===== POPUP ===== */
        #popup-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.75);z-index:1000;align-items:center;justify-content:center;backdrop-filter:blur(4px);animation:fadeIn 0.4s ease}
        #popup-overlay.show{display:flex}
        @keyframes fadeIn{from{opacity:0}to{opacity:1}}
        #popup-box{background:var(--bg3);border:1px solid var(--border);border-radius:18px;max-width:520px;width:92%;padding:48px 40px;text-align:center;position:relative;animation:slideUp 0.4s cubic-bezier(0.4,0,0.2,1);max-height:96vh;overflow-y:auto}
        @keyframes slideUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
        #popup-box .popup-tag{font-size:0.78rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--gold1);margin-bottom:12px}
        #popup-box h3{font-family:var(--font-head);font-size:1.8rem;margin-bottom:12px}
        #popup-box .popup-intro{color:var(--muted);font-size:0.95rem;line-height:1.7;margin-bottom:28px;font-weight:300}
        .popup-close{position:absolute;top:16px;right:18px;background:none;border:none;font-size:1.4rem;color:var(--muted);cursor:pointer;transition:color var(--transition)}
        .popup-close:hover{color:var(--gold1)}
        .popup-form{display:flex;flex-direction:column;gap:14px;text-align:left}
        .popup-form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .popup-field{display:flex;flex-direction:column;gap:5px}
        .popup-field label{font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--gold1)}
        .popup-field input,.popup-field select,.popup-field textarea{background:rgba(255,255,255,0.07);border:1px solid var(--border);border-radius:8px;color:var(--white);padding:11px 14px;font-family:var(--font-body);font-size:0.88rem;outline:none;transition:border-color var(--transition),box-shadow var(--transition);width:100%}
        .popup-field input:focus,.popup-field select:focus{border-color:var(--gold1);box-shadow:0 0 0 3px rgba(201,168,76,0.1)}
        .popup-field input.error,.popup-field select.error{border-color:var(--error)}
        .popup-field .field-error{font-size:0.75rem;color:var(--error);display:none;margin-top:3px}
        .popup-field .field-error.show{display:block}
        .popup-field select option{background:var(--bg2)}
        .popup-submit-btn{background:var(--grad);color:var(--bg);border:none;padding:13px;border-radius:50px;font-family:var(--font-head);font-weight:700;font-size:0.92rem;cursor:pointer;transition:opacity var(--transition);margin-top:4px;width:100%}
        .popup-submit-btn:hover{opacity:0.88}
        .popup-disclaimer{margin:2px 0;padding:10px 12px;background:rgba(201,168,76,0.07);border:1px solid var(--border);border-radius:8px}
        .popup-disclaimer label{display:flex;align-items:flex-start;gap:8px;cursor:pointer;line-height:1.5}
        .popup-disclaimer input[type="checkbox"]{accent-color:var(--gold1);width:16px;height:16px;margin-top:2px;flex-shrink:0}
        .popup-disclaimer span{color:var(--muted);font-size:12px;font-family:var(--font-body)}
        .popup-skip{font-size:0.8rem;color:var(--muted);cursor:pointer;text-decoration:underline;background:none;border:none;margin-top:10px;display:block;text-align:center}
        .popup-success{display:none;text-align:center;padding:20px;background:rgba(76,175,147,0.1);border:1px solid rgba(76,175,147,0.3);border-radius:12px;color:var(--success);font-size:0.95rem;line-height:1.6;margin-top:10px}
        .popup-success.show{display:block}

        /* ===== LIGHTBOX ===== */
        #lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:1100;align-items:center;justify-content:center;backdrop-filter:blur(6px)}
        #lightbox.show{display:flex}
        #lightbox img{max-width:90vw;max-height:85vh;object-fit:contain;border-radius:8px}
        #lightbox .lb-close{position:absolute;top:20px;right:24px;font-size:2rem;color:var(--white);cursor:pointer;background:none;border:none}

        /* ===== REVEAL ===== */
        .reveal{opacity:0;transform:translateY(28px);transition:opacity 0.7s ease,transform 0.7s ease}
        .reveal.visible{opacity:1;transform:translateY(0)}

        /* Responsive */
        @media(max-width:1024px){
            .about-grid{grid-template-columns:1fr}
            .amenities-grid{grid-template-columns:repeat(2,1fr)}
            .footer-grid{grid-template-columns:1fr 1fr}
            .about-badge{right:0;bottom:-20px}
            .stats-grid{grid-template-columns:1fr 1fr}
            .explore-tab{font-size:0.82rem;padding:12px 18px}
            .shanghai-cols,.growth-cards,.growth-detail-grid{grid-template-columns:1fr}
            .govt-grid{grid-template-columns:1fr}
            .highlights-inner{grid-template-columns:1fr;gap:36px}
            .audience-grid{grid-template-columns:1fr 1fr}
            nav{gap:22px}
            .contact-layout{grid-template-columns:1fr}
            .contact-form-wrap{padding:32px 28px}
        }
        @media(max-width:900px){
            .more-grid,.blog-grid{grid-template-columns:1fr 1fr}
            .form-row{grid-template-columns:1fr}
            .popup-form-row{grid-template-columns:1fr}
        }
        @media(max-width:768px){
            nav{display:none}
            .hamburger{display:flex}
            .hero-title{font-size:2.4rem}
            .blog-grid,.more-grid{grid-template-columns:1fr}
            .amenities-grid{grid-template-columns:1fr 1fr}
            .gallery-grid{grid-template-columns:1fr 1fr}
            .gallery-item:first-child{grid-column:1/3}
            .stats-grid{grid-template-columns:1fr}
            .footer-grid{grid-template-columns:1fr}
            #inquiry-panel{width:100%;right:-100%}
            #inquiry-panel.open{right:0;}
            .explore-slide-video iframe,.explore-slide-video video,.explore-slide-360 iframe{height:340px}
            .hero-actions{flex-direction:column;align-items:flex-start}
            .about-img-wrap img{height:auto;aspect-ratio:16/9}
            .amenity-card{aspect-ratio:4/3}
            .explore-tabs{max-width:90%}
            .audience-grid{grid-template-columns:1fr}
            .brand-text .brand-name{font-size:1.1rem}
            .brand-text .brand-sub{font-size:0.56rem;letter-spacing:0.24em}
            .brand-mark{width:42px;height:42px}
            #header.scrolled .brand-mark{width:36px;height:36px}
            table.lux-table th,table.lux-table td{padding:14px 16px;font-size:0.82rem}
            .contact-layout{grid-template-columns:1fr}
            .contact-form-wrap{padding:28px 20px}
            #popup-box{padding:32px 20px}
            .form-row{grid-template-columns:1fr}
            .popup-form-row{grid-template-columns:1fr}
            .c-office-row{flex-direction:column}
        }
        @media(max-width:480px){
            .amenities-grid{grid-template-columns:1fr}
            .gallery-grid{grid-template-columns:1fr}
            .gallery-item:first-child{grid-column:1/2}
            #popup-box{padding:28px 16px}
            .blog-grid{grid-template-columns:1fr}
            .hero-title{font-size:2.1rem}
            .hero-eyebrow{font-size:0.68rem}
            .section-title{font-size:1.8rem}
            .hero-actions .btn-primary,.hero-actions .btn-outline{padding:12px 28px;font-size:0.78rem}
            .marquee-item{font-size:0.72rem}
            .about-badge{padding:16px 20px;right:8px;bottom:-16px}
            .about-badge .num{font-size:1.8rem}
            .brand-mark{width:38px;height:38px;border-radius:6px}
            .brand-text .brand-name{font-size:1rem}
            #header{padding:14px 4%}
            .contact-form-wrap{padding:24px 16px}
            .contact-layout{gap:36px}
        }
        @media(max-width:360px){
            .hero-title{font-size:1.85rem}
            .hero-sub{font-size:0.88rem}
            .explore-tab{padding:10px 14px;font-size:0.72rem}
            .brand-text .brand-sub{display:none}
        }
    </style>

    @stack('styles')
</head>
<body class="{{ $bodyClass ?? '' }}">

    @yield('content')

    <script src="{{ asset('js/christmas-snow.js') }}" defer></script>

    @stack('scripts')

</body>
</html>
