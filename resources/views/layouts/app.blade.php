<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover, interactive-widget=resizes-content">
    <title>{{ $title ?? 'The Hanudharaa' }} — Residential Plots Kotda, Dholera SIR</title>
    <meta name="description" content="{{ $description ?? 'The Hanudharaa offers premium plots in Kotda, Dholera SIR near the Ahmedabad-Bhavnagar Highway and Dholera SIR. Gated layout, wide roads.' }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon-32x32.png') }}">
    <link rel="canonical" href="{{ $canonical ?? 'https://thehanudharaa.com/' }}">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $ogTitle ?? 'The Hanudharaa – Plots in Kotda, Dholera SIR, Gujarat' }}">
    <meta property="og:description" content="{{ $ogDescription ?? 'The Hanudharaa offers gated residential plots in Dholera Smart City, Kotda, Gujarat. Near Dholera SIR. Highway-front. Book your site visit today.' }}">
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
    <meta name="twitter:image" content="{{ asset('assets/img/banner.webp') }}" />
    <meta name="twitter:site" content="@thehanudharaa" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baskervville:ital,wght@0,400..700;1,400..700&amp;family=Cormorant+Garamond:wght@400;500;600;700&amp;family=Inter:wght@300;400;500;600;700&amp;family=Marcellus&amp;family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>
<body class="{{ $bodyClass ?? '' }}">

    @yield('content')

    <script src="{{ asset('js/christmas-snow.js') }}" defer></script>

    @stack('scripts')

</body>
</html>
