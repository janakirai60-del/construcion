@php($seoDescription = $__env->yieldContent('meta_description', config('mandala.description')))
@php($seoImage = $__env->yieldContent('og_image', config('mandala.hero_image')))
@php($seoType = $__env->yieldContent('og_type', 'website'))
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="{{ $seoDescription }}">
<meta name="robots" content="@yield('meta_robots', 'index, follow')">
<meta name="theme-color" content="#70101D">
<title>@yield('title', 'Mandala Construction') | {{ config('mandala.name') }}</title>
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:site_name" content="{{ config('mandala.name') }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:title" content="@yield('title', config('mandala.name')) | {{ config('mandala.name') }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', config('mandala.name')) | {{ config('mandala.name') }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
@php($schema = [chr(64).'context' => 'https://schema.org', chr(64).'type' => 'GeneralContractor', 'name' => config('mandala.name'), 'description' => config('mandala.description'), 'telephone' => config('mandala.phone'), 'email' => config('mandala.email'), 'address' => [chr(64).'type' => 'PostalAddress', 'streetAddress' => config('mandala.address')], 'image' => config('mandala.hero_image'), 'url' => url('/'), 'sameAs' => array_values(array_filter(config('mandala.socials', [])))])
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
