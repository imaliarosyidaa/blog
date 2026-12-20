@php
    $appName = config('app.name', 'Laravel');
    $pageTitle = filled($title ?? null) ? $title.' - '.$appName : $appName;
    $description = filled($metaDescription ?? null)
        ? Str::limit(strip_tags($metaDescription), 160)
        : 'Kitab Coding menyajikan tutorial pemrograman, artikel teknologi, dan panduan karier software engineer dalam bahasa Indonesia.';
    $ogType = $ogType ?? 'website';
    $canonicalUrl = $canonical ?? url()->current();
    $ogImageUrl = filled($ogImage ?? null)
        ? (Str::startsWith($ogImage, ['http://', 'https://']) ? $ogImage : url($ogImage))
        : null;
@endphp

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $pageTitle }}</title>

<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

<meta property="og:locale" content="id_ID">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:site_name" content="{{ $appName }}">

@if ($ogImageUrl)
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="675">
    <meta property="og:image:alt" content="{{ $title ?? $appName }}">
@endif

<meta name="twitter:card" content="{{ $ogImageUrl ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $description }}">

@if ($ogImageUrl)
    <meta name="twitter:image" content="{{ $ogImageUrl }}">
@endif

@if (filled($publishedTime ?? null))
    <meta property="article:published_time" content="{{ $publishedTime }}">
@endif

<link rel="apple-touch-icon" sizes="180x180" href="/favicon_io/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon_io/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon_io/favicon-16x16.png">
<link rel="manifest" href="/favicon_io/site.webmanifest">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
