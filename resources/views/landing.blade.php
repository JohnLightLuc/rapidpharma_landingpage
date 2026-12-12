<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>RapidPharma · Produit indisponible ? Trouvez-le dans l'officine la plus proche</title>
    <meta name="description" content="Votre pharmacie n'a pas le produit ? Demandez un code de recherche RapidPharma, valable 24 h et à usage unique, et trouvez-le dans les officines à proximité à Abidjan.">
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="robots" content="index, follow">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0A4A40">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RapidPharma">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/icons/apple-touch-icon.png') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="RapidPharma">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="RapidPharma · Produit indisponible ? Trouvez-le dans l'officine la plus proche">
    <meta property="og:description" content="Un code de recherche, les officines à proximité, la plus proche qui a votre produit.">
    <meta property="og:image" content="{{ asset('assets/img/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="RapidPharma : demandez un code, trouvez votre produit dans l'officine la plus proche">
    <meta property="og:locale" content="fr_CI">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="RapidPharma · Produit indisponible ? Trouvez-le dans l'officine la plus proche">
    <meta name="twitter:description" content="Un code de recherche, les officines à proximité, la plus proche qui a votre produit.">
    <meta name="twitter:image" content="{{ asset('assets/img/og-image.jpg') }}">
    <script type="application/ld+json">{"@@context":"https://schema.org","@type":"Organization","name":"RapidPharma","url":"{{ url('/') }}","logo":"{{ asset('assets/img/symbole.png') }}","email":"{{ config('rapidpharma.contact_email') }}","address":{"@type":"PostalAddress","addressLocality":"Abidjan","addressCountry":"CI"}}</script>
    {{-- Identifiant public de mesure d'audience (aucun secret) ; chargé seulement après consentement --}}
    <meta name="rp-analytics-id" content="{{ config('rapidpharma.analytics.ga4_id') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="{{ asset('assets/img/screens/pharma-code.jpg') }}" fetchpriority="high">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0..1,0&icon_names=add,add_business,alarm,android,arrow_forward,arrow_upward,chat,check,check_circle,close,computer,cookie,directions_walk,download,error,event,forum,group,handshake,inbox,install_mobile,inventory,local_pharmacy,location_on,lock,login,looks_one,mail,medication,more_horiz,near_me,notifications_active,person,phone_iphone,pin,play_circle,qr_code_scanner,recycling,schedule,send,smartphone,storefront,support_agent,sync,task_alt,travel_explore&display=block" rel="stylesheet" crossorigin>
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">
    <script src="{{ asset('assets/js/site.js') }}" defer></script>
    <script src="{{ asset('assets/js/landing.js') }}" defer></script>
    @if (config('rapidpharma.turnstile.site_key'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body>
<div style="min-height:100vh;display:flex;flex-direction:column">

<header style="position:sticky;top:0;z-index:20;background:rgba(246,249,248,.88);backdrop-filter:saturate(1.4) blur(14px);-webkit-backdrop-filter:saturate(1.4) blur(14px);border-bottom:1px solid #E4EAE8">
  <div style="max-width:1200px;margin:0 auto;padding:12px clamp(16px,4vw,32px);display:flex;align-items:center;gap:16px;flex-wrap:wrap">
    <a href="#top" style="display:flex;align-items:center;flex-shrink:0"><img src="{{ asset('assets/img/logo-horizontal.png') }}" width="420" height="81" alt="RapidPharma" style="height:30px;width:auto;display:block"></a>
    <nav style="flex:1 1 360px;min-width:0;display:flex;gap:4px;overflow-x:auto;scrollbar-width:none;justify-content:safe center;order:2">
      <a href="#concept" style="padding:8px 12px;border-radius:10px;font:500 14px Poppins;color:#14292F;white-space:nowrap" data-hover="background:#E8F1EE">Le concept</a>
      <a href="#fonctionnement" style="padding:8px 12px;border-radius:10px;font:500 14px Poppins;color:#14292F;white-space:nowrap" data-hover="background:#E8F1EE">Comment ça marche</a>
      <a href="#services" style="padding:8px 12px;border-radius:10px;font:500 14px Poppins;color:#14292F;white-space:nowrap" data-hover="background:#E8F1EE">Services</a>
      <a href="#proximite" style="padding:8px 12px;border-radius:10px;font:500 14px Poppins;color:#14292F;white-space:nowrap" data-hover="background:#E8F1EE">De garde</a>
      <a href="#pharmacies" style="padding:8px 12px;border-radius:10px;font:500 14px Poppins;color:#14292F;white-space:nowrap" data-hover="background:#E8F1EE">Pharmacies</a>
      <a href="#tarifs" style="padding:8px 12px;border-radius:10px;font:500 14px Poppins;color:#14292F;white-space:nowrap" data-hover="background:#E8F1EE">Tarifs</a>
      <a href="#faq" style="padding:8px 12px;border-radius:10px;font:500 14px Poppins;color:#14292F;white-space:nowrap" data-hover="background:#E8F1EE">FAQ</a>
    </nav>
    <div style="margin-left:auto;display:flex;gap:8px;align-items:center;order:3">
      <button id="rp-install" style="display:none;height:40px;padding:0 14px;border-radius:12px;border:1.5px solid #CFE0DB;background:#fff;color:#0A4A40;font:600 13px Poppins;cursor:pointer;align-items:center;gap:6px"><span class="ms" style="font-size:18px">install_mobile</span>Installer</button>
      <a href="#telecharger" style="height:40px;padding:0 16px;border-radius:12px;background:#F28A1E;color:#14292F;font:600 13.5px Poppins;display:flex;align-items:center;gap:6px;display:flex;align-items:center;gap:6px" data-hover="background:#E07A10;color:#14292F"><span class="ms" style="font-size:19px">download</span>Télécharger l'app</a>
    </div>
  </div>
</header>

@php
    $f = fn (int $amount) => number_format($amount, 0, ',', ' ').' F';
    $reservation = $pricing['reservation'];
    $plans = collect($pricing['plans']);
    $monthly = $plans->firstWhere('months', 1) ?? $plans->sortBy('price')->first();
@endphp
<main id="top" style="flex:1">

<section style="max-width:1200px;margin:0 auto;padding:clamp(40px,7vw,96px) clamp(16px,4vw,32px) clamp(48px,7vw,88px);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,440px),1fr));gap:clamp(32px,5vw,64px);align-items:center">
  <div style="display:flex;flex-direction:column;gap:24px">
    <span style="align-self:flex-start;display:flex;align-items:center;gap:8px;padding:6px 12px 6px 8px;border-radius:20px;background:#E3F2EE;color:#0A4A40;font:500 13px Poppins"><span style="width:8px;height:8px;border-radius:4px;background:#F28A1E;animation:rpPulse 2s infinite"></span>Produit indisponible dans votre pharmacie ?</span>
    <h1 style="margin:0;font:700 clamp(36px,5.6vw,64px)/1.06 Poppins;letter-spacing:-1.5px;color:#0A4A40;text-wrap:balance">Demandez un code. Trouvez-le dans l'officine la plus proche.</h1>
    <p style="margin:0;max-width:520px;font:400 clamp(16px,1.6vw,19px)/1.6 Poppins;color:#3E5257;text-wrap:pretty">Votre pharmacie ne dispose pas du produit ? Elle vous remet un code de recherche. RapidPharma interroge les officines à proximité, vous recevez leurs réponses et vous rendez dans la plus proche pour votre achat.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
      <a href="#telecharger" style="height:54px;padding:0 22px;border-radius:16px;background:#F28A1E;color:#14292F;font:600 15.5px Poppins;display:flex;align-items:center;gap:8px;box-shadow:0 10px 24px -10px rgba(242,138,30,.7)" data-hover="background:#E07A10;color:#14292F;transform:translateY(-2px)"><span class="ms" style="font-size:20px">download</span>Télécharger RapidPharma</a>
      <a href="#concept" style="height:54px;padding:0 10px;border-radius:16px;background:transparent;color:#0A4A40;font:600 15.5px Poppins;display:flex;align-items:center;gap:8px" data-hover="border-color:#0B7A68;color:#0A4A40"><span class="ms" style="font-size:20px">play_circle</span>Découvrir le concept</a>
    </div>
    <div style="display:flex;gap:20px;flex-wrap:wrap;padding-top:4px">
      <span style="display:flex;align-items:center;gap:6px;font:500 13.5px Poppins;color:#3E5257"><span class="ms" style="font-size:19px;color:#0B7A68">pin</span>Code valable 24 h</span>
      <span style="display:flex;align-items:center;gap:6px;font:500 13.5px Poppins;color:#3E5257"><span class="ms" style="font-size:19px;color:#0B7A68">looks_one</span>Usage unique</span>
      <span style="display:flex;align-items:center;gap:6px;font:500 13.5px Poppins;color:#3E5257"><span class="ms" style="font-size:19px;color:#0B7A68">near_me</span>Officines à proximité</span>
    </div>
  </div>

  <div style="position:relative;display:flex;justify-content:center;align-items:flex-end;padding:12px 0;min-height:clamp(380px,48vw,560px)">
    <div style="position:absolute;inset:4% 0;border-radius:48px;background:radial-gradient(120% 90% at 40% 30%,#CFE9E1 0%,#E3F2EE 45%,rgba(246,249,248,0) 75%)"></div>
    <figure style="position:relative;margin:0;width:min(42%,250px);transform:translateX(12%) rotate(-4deg);z-index:1;display:flex;flex-direction:column;align-items:center;gap:10px">
      <img src="{{ asset('assets/img/screens/pharma-code.jpg') }}" width="600" height="1276" decoding="async" fetchpriority="high" alt="Application Pharmacie : remise d'un code de recherche au comptoir" style="width:100%;height:auto;display:block;border-radius:15%/7%;box-shadow:0 30px 60px -30px rgba(10,74,64,.45);">
      <figcaption style="padding:5px 12px;border-radius:12px;background:#0A4A40;color:#fff;font:600 12px Poppins;white-space:nowrap">1 · La pharmacie remet le code</figcaption>
    </figure>
    <figure style="position:relative;margin:0 0 32px;width:min(46%,275px);transform:translateX(-8%) rotate(3deg);z-index:2;display:flex;flex-direction:column;align-items:center;gap:10px;animation:rpFloat 6s ease-in-out infinite">
      <img src="{{ asset('assets/img/screens/client-code.jpg') }}" width="600" height="1271" decoding="async" alt="Application patient : saisie du code de recherche" style="width:100%;height:auto;display:block;border-radius:15%/7%;box-shadow:0 30px 60px -30px rgba(10,74,64,.45);">
      <figcaption style="padding:5px 12px;border-radius:12px;background:#F28A1E;color:#fff;font:600 12px Poppins;white-space:nowrap">2 · Le patient lance sa recherche</figcaption>
    </figure>
  </div>
</section>

</section>

<section data-reveal="" id="concept" style="background:#0A4A40;color:#fff">
  <div style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:clamp(32px,5vw,64px);align-items:center">
    <div style="display:flex;flex-direction:column;gap:18px">
      <span style="font:600 13px Poppins;letter-spacing:1.6px;color:#F7B266;text-transform:uppercase">Le concept</span>
      <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;text-wrap:balance">Le produit manque ? Votre pharmacie vous donne le code pour le trouver ailleurs.</h2>
      <p style="margin:0;font:400 clamp(15px,1.4vw,17px)/1.65 Poppins;color:#C6E2DA;text-wrap:pretty">Vous êtes dans une pharmacie, près de chez vous ou non, et le produit de santé que vous cherchez n'est pas disponible. Au lieu de faire le tour du quartier, demandez au comptoir un code de recherche RapidPharma. Il lance votre demande auprès des officines à proximité : elles vous répondent, et vous vous rendez dans la plus proche pour effectuer votre achat.</p>
      <div style="display:flex;flex-direction:column;gap:10px;padding-top:6px">
        <span style="display:flex;gap:12px;align-items:flex-start;font:400 15px/1.55 Poppins;color:#E3F2EE"><span class="ms" style="font-size:22px;color:#F7B266;flex-shrink:0">storefront</span>Le code est remis par une pharmacie partenaire, au comptoir ou directement dans votre application.</span>
        <span style="display:flex;gap:12px;align-items:flex-start;font:400 15px/1.55 Poppins;color:#E3F2EE"><span class="ms" style="font-size:22px;color:#F7B266;flex-shrink:0">near_me</span>Les officines autour de vous indiquent si elles ont le produit, et à quel prix.</span>
        <span style="display:flex;gap:12px;align-items:flex-start;font:400 15px/1.55 Poppins;color:#E3F2EE"><span class="ms" style="font-size:22px;color:#F7B266;flex-shrink:0">directions_walk</span>Vous allez directement dans celle qui a le produit, la plus proche.</span>
      </div>
    </div>
    <div style="position:relative;display:flex;justify-content:center;padding:8px 0 24px">
      <img src="{{ asset('assets/img/screens/client-suivi.jpg') }}" width="600" height="1276" decoding="async" alt="Suivi de la recherche : envoyée à 10 officines, 3 réponses reçues" style="width:min(300px,72vw);height:auto;display:block;border-radius:15%/7%;box-shadow:0 30px 60px -30px rgba(10,74,64,.45);box-shadow:0 40px 80px -30px rgba(0,0,0,.6)">
      <div style="position:absolute;left:max(0px,calc(50% - 290px));top:58%;background:#fff;color:#14292F;border-radius:18px;padding:12px 14px;display:flex;align-items:center;gap:10px;box-shadow:0 18px 40px -16px rgba(0,0,0,.45)">
        <span style="width:38px;height:38px;border-radius:12px;background:#FDF0DE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:22px;color:#F28A1E">schedule</span></span>
        <span style="display:flex;flex-direction:column"><span style="font:600 14px Poppins;color:#0A4A40">Valable 24 h</span><span style="font:400 11.5px Poppins;color:#55676C">Usage unique</span></span>
      </div>
      <div style="position:absolute;right:max(0px,calc(50% - 290px));bottom:6%;background:#fff;color:#14292F;border-radius:18px;padding:12px 14px;display:flex;align-items:center;gap:10px;box-shadow:0 18px 40px -16px rgba(0,0,0,.45)">
        <span style="width:38px;height:38px;border-radius:12px;background:#E3F2EE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:22px;color:#0B7A68">forum</span></span>
        <span style="display:flex;flex-direction:column"><span style="font:600 14px Poppins;color:#0A4A40">10 officines interrogées</span><span style="font:400 11.5px Poppins;color:#55676C">3 réponses en 12 min</span></span>
      </div>
    </div>
  </div>
</section>

<section data-reveal="" id="fonctionnement" style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:flex;flex-direction:column;gap:clamp(28px,4vw,48px)">
  <div style="max-width:680px;display:flex;flex-direction:column;gap:12px">
    <span style="font:600 13px Poppins;letter-spacing:1.6px;color:#0B7A68;text-transform:uppercase">Comment ça marche</span>
    <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;color:#0A4A40;text-wrap:balance">Du comptoir qui ne l'a pas à celui qui l'a.</h2>
  </div>
  <ol style="list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,240px),1fr));gap:16px">
    <li style="background:#fff;border:1px solid #E4EAE8;border-radius:24px;padding:24px;display:flex;flex-direction:column;gap:14px">
      <div style="display:flex;align-items:center;justify-content:space-between"><span style="width:48px;height:48px;border-radius:16px;background:#E3F2EE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:26px;color:#0B7A68">pin</span></span><span style="font:700 34px Poppins;color:#E1EBE8">01</span></div>
      <span style="font:600 17.5px Poppins;color:#0A4A40">Demandez un code</span>
      <span style="font:400 14.5px/1.6 Poppins;color:#3E5257">Le produit n'est pas disponible ? La pharmacie vous remet un code de recherche, valable 24 h et à usage unique.</span>
    </li>
    <li style="background:#fff;border:1px solid #E4EAE8;border-radius:24px;padding:24px;display:flex;flex-direction:column;gap:14px">
      <div style="display:flex;align-items:center;justify-content:space-between"><span style="width:48px;height:48px;border-radius:16px;background:#E3F2EE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:26px;color:#0B7A68">travel_explore</span></span><span style="font:700 34px Poppins;color:#E1EBE8">02</span></div>
      <span style="font:600 17.5px Poppins;color:#0A4A40">Lancez la recherche</span>
      <span style="font:400 14.5px/1.6 Poppins;color:#3E5257">Saisissez le code dans l'application, puis photographiez l'ordonnance ou la boîte, ou listez les produits.</span>
    </li>
    <li style="background:#fff;border:1px solid #E4EAE8;border-radius:24px;padding:24px;display:flex;flex-direction:column;gap:14px">
      <div style="display:flex;align-items:center;justify-content:space-between"><span style="width:48px;height:48px;border-radius:16px;background:#E3F2EE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:26px;color:#0B7A68">forum</span></span><span style="font:700 34px Poppins;color:#E1EBE8">03</span></div>
      <span style="font:600 17.5px Poppins;color:#0A4A40">Recevez les réponses</span>
      <span style="font:400 14.5px/1.6 Poppins;color:#3E5257">Les officines à proximité vous disent si elles ont le produit, à quel prix et à quelle distance.</span>
    </li>
    <li style="background:#fff;border:1px solid #E4EAE8;border-radius:24px;padding:24px;display:flex;flex-direction:column;gap:14px">
      <div style="display:flex;align-items:center;justify-content:space-between"><span style="width:48px;height:48px;border-radius:16px;background:#FDF0DE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:26px;color:#F28A1E">directions_walk</span></span><span style="font:700 34px Poppins;color:#E1EBE8">04</span></div>
      <span style="font:600 17.5px Poppins;color:#0A4A40">Rendez-vous sur place</span>
      <span style="font:400 14.5px/1.6 Poppins;color:#3E5257">Allez dans l'officine la plus proche qui a le produit. Vous pouvez aussi lui demander de le mettre de côté.</span>
    </li>
  </ol>
</section>

<section data-reveal="" id="services" style="background:#fff;border-top:1px solid #E4EAE8;border-bottom:1px solid #E4EAE8">
  <div style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:flex;flex-direction:column;gap:clamp(28px,4vw,48px)">
    <div style="max-width:720px;display:flex;flex-direction:column;gap:12px">
      <span style="font:600 13px Poppins;letter-spacing:1.6px;color:#0B7A68;text-transform:uppercase">Vos services santé</span>
      <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;color:#0A4A40;text-wrap:balance">Et entre deux passages en pharmacie, RapidPharma veille sur vous.</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:16px">
      <div style="border-radius:28px;background:#F6F9F8;border:1px solid #E4EAE8;display:flex;flex-direction:column;overflow:hidden">
        <div style="padding:28px 28px 0;display:flex;flex-direction:column;gap:12px">
          <span style="display:flex;align-items:center;gap:10px"><span style="width:44px;height:44px;border-radius:14px;background:#E3F2EE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:24px;color:#0B7A68">alarm</span></span><span style="font:600 20px Poppins;color:#0A4A40">Rappel de médication</span></span>
          <span style="font:400 15px/1.6 Poppins;color:#3E5257;text-wrap:pretty">Vos prises du jour heure par heure. Marquez « Pris » ou « Ignorer » d'un geste, et soyez prévenu quand il faut renouveler.</span>
        </div>
        <div style="margin-top:24px;height:clamp(300px,34vw,380px);overflow:hidden;display:flex;justify-content:center;background:linear-gradient(180deg,#F6F9F8 0%,#E3F2EE 100%)">
          <img src="{{ asset('assets/img/screens/client-medication.jpg') }}" width="600" height="1272" loading="lazy" decoding="async" alt="Rappel de médication : prises du jour avec Pris et Ignorer" style="width:min(80%,260px);height:auto;align-self:flex-start;margin-top:8px;border-radius:15%/7%;box-shadow:0 24px 48px -24px rgba(10,74,64,.5)">
        </div>
      </div>
      <div style="border-radius:28px;background:#F6F9F8;border:1px solid #E4EAE8;display:flex;flex-direction:column;overflow:hidden">
        <div style="padding:28px 28px 0;display:flex;flex-direction:column;gap:12px">
          <span style="display:flex;align-items:center;gap:10px"><span style="width:44px;height:44px;border-radius:14px;background:#E3F2EE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:24px;color:#0B7A68">event</span></span><span style="font:600 20px Poppins;color:#0A4A40">Rendez-vous</span></span>
          <span style="font:400 15px/1.6 Poppins;color:#3E5257;text-wrap:pretty">Consultations, examens, vaccinations des enfants : tous vos rendez-vous au même endroit, avec rappel avant chaque date.</span>
        </div>
        <div style="margin-top:24px;height:clamp(300px,34vw,380px);overflow:hidden;display:flex;justify-content:center;background:linear-gradient(180deg,#F6F9F8 0%,#E3F2EE 100%)">
          <img src="{{ asset('assets/img/screens/client-rdv.jpg') }}" width="600" height="1234" loading="lazy" decoding="async" alt="Rendez-vous à venir et passés" style="width:min(80%,260px);height:auto;align-self:flex-start;margin-top:8px;border-radius:15%/7%;box-shadow:0 24px 48px -24px rgba(10,74,64,.5)">
        </div>
      </div>
      <div style="border-radius:28px;background:#F6F9F8;border:1px solid #E4EAE8;display:flex;flex-direction:column;overflow:hidden">
        <div style="padding:28px 28px 0;display:flex;flex-direction:column;gap:12px">
          <span style="display:flex;align-items:center;gap:10px"><span style="width:44px;height:44px;border-radius:14px;background:#E3F2EE;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:24px;color:#0B7A68">medication</span></span><span style="font:600 20px Poppins;color:#0A4A40">Boîte à pharmacie</span></span>
          <span style="font:400 15px/1.6 Poppins;color:#3E5257;text-wrap:pretty">Les produits de votre armoire et leur date de péremption. L'application signale ceux qui expirent bientôt ou sont périmés.</span>
        </div>
        <div style="margin-top:24px;height:clamp(300px,34vw,380px);overflow:hidden;display:flex;justify-content:center;background:linear-gradient(180deg,#F6F9F8 0%,#E3F2EE 100%)">
          <img src="{{ asset('assets/img/screens/client-boite.jpg') }}" width="600" height="1254" loading="lazy" decoding="async" alt="Boîte à pharmacie avec dates de péremption" style="width:min(80%,260px);height:auto;align-self:flex-start;margin-top:8px;border-radius:15%/7%;box-shadow:0 24px 48px -24px rgba(10,74,64,.5)">
        </div>
      </div>
    </div>
    <div style="border-radius:28px;background:#0A4A40;color:#fff;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:24px;align-items:center;overflow:hidden">
      <div style="padding:clamp(24px,4vw,40px);display:flex;flex-direction:column;gap:12px">
        <span style="display:flex;align-items:center;gap:8px;font:600 13px Poppins;color:#F7B266;letter-spacing:1.2px;text-transform:uppercase"><span class="ms" style="font-size:20px">support_agent</span>Conseils en ligne</span>
        <span style="font:600 clamp(22px,2.6vw,30px)/1.25 Poppins;text-wrap:balance">Des pharmaciens à l'écoute, des conseils fiables.</span>
        <span style="font:400 15px/1.6 Poppins;color:#C6E2DA;text-wrap:pretty">Discutez avec un pharmacien et lisez les conseils et astuces publiés par les officines partenaires, relus par RapidPharma.</span>
      </div>
      <div style="height:clamp(260px,30vw,340px);overflow:hidden;display:flex;justify-content:center">
        <img src="{{ asset('assets/img/screens/client-conseils.jpg') }}" width="600" height="1243" loading="lazy" decoding="async" alt="Conseils et astuces publiés par les pharmaciens" style="width:min(70%,250px);height:auto;align-self:flex-start;margin-top:28px;border-radius:15%/7%;box-shadow:0 24px 48px -20px rgba(0,0,0,.6)">
      </div>
    </div>
  </div>
</section>

<section data-reveal="" style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px)">
  <div style="border-radius:clamp(24px,3vw,36px);background:#E3F2EE;padding:clamp(28px,5vw,56px);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,360px),1fr));gap:clamp(24px,4vw,48px);align-items:center">
    <div style="display:flex;flex-direction:column;gap:16px">
      <span style="align-self:flex-start;display:flex;align-items:center;gap:8px;padding:6px 12px;border-radius:20px;background:#fff;color:#0A4A40;font:600 12.5px Poppins"><span class="ms" style="font-size:18px;color:#0B7A68">recycling</span>Box de collecte</span>
      <h2 style="margin:0;font:600 clamp(26px,3.4vw,40px)/1.18 Poppins;letter-spacing:-.5px;color:#0A4A40;text-wrap:balance">Vos médicaments périmés ne finissent plus à la poubelle.</h2>
      <p style="margin:0;font:400 16px/1.65 Poppins;color:#2F4A50;text-wrap:pretty">L'application repère les produits périmés de votre boîte à pharmacie et vous oriente vers la box de collecte de la pharmacie la plus proche de votre domicile. Scannez son QR code, déposez : c'est enregistré.</p>
      <ol style="list-style:none;margin:6px 0 0;padding:0;display:flex;flex-direction:column;gap:10px">
        <li style="display:flex;gap:12px;align-items:center;font:500 14.5px/1.5 Poppins"><span style="width:36px;height:36px;border-radius:12px;background:#FDF0DE;display:flex;align-items:center;justify-content:center;flex-shrink:0"><span class="ms" style="font-size:20px;color:#F28A1E">notifications_active</span></span>Alerte « périmé » ou « bientôt périmé »</li>
        <li style="display:flex;gap:12px;align-items:center;font:500 14.5px/1.5 Poppins"><span style="width:36px;height:36px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0"><span class="ms" style="font-size:20px;color:#0B7A68">qr_code_scanner</span></span>Scan du QR code de la box en pharmacie</li>
        <li style="display:flex;gap:12px;align-items:center;font:500 14.5px/1.5 Poppins"><span style="width:36px;height:36px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0"><span class="ms" style="font-size:20px;color:#0B7A68">task_alt</span></span>Dépôt tracé, côté patient et côté officine</li>
      </ol>
    </div>
    <div style="display:flex;justify-content:center">
      <img src="{{ asset('assets/img/screens/client-deposer.jpg') }}" width="600" height="1251" loading="lazy" decoding="async" alt="Déposer un produit périmé : scanner la box de la pharmacie la plus proche du domicile" style="width:min(80%,300px);height:auto;display:block;border-radius:15%/7%;box-shadow:0 30px 60px -24px rgba(10,74,64,.5)">
    </div>
  </div>
</section>

<section data-reveal="" id="proximite" style="background:#fff;border-top:1px solid #E4EAE8;border-bottom:1px solid #E4EAE8">
  <div style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:flex;flex-direction:column;gap:clamp(24px,3vw,36px)">
    <div style="max-width:720px;display:flex;flex-direction:column;gap:12px">
      <span style="font:600 13px Poppins;letter-spacing:1.6px;color:#0B7A68;text-transform:uppercase">Près de chez vous</span>
      <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;color:#0A4A40;text-wrap:balance">Pharmacies de garde et box de collecte, sans compte.</h2>
      <p style="margin:0;font:400 16px/1.65 Poppins;color:#3E5257">Les pharmacies de garde en ce moment, d'après le planning publié, et les box où déposer vos médicaments périmés.</p>
    </div>
    <form id="rp-near" action="#proximite" style="display:flex;flex-direction:column;gap:14px">
      <div role="tablist" aria-label="Que cherchez-vous ?" style="display:flex;gap:6px;padding:4px;border-radius:14px;background:#F0F5F3;align-self:flex-start">
        <button type="button" role="tab" aria-selected="true" data-kind="garde" style="height:40px;padding:0 16px;border:0;border-radius:11px;font:600 14px Poppins;cursor:pointer;display:flex;align-items:center;gap:6px"><span class="ms" style="font-size:19px">local_pharmacy</span>De garde</button>
        <button type="button" role="tab" aria-selected="false" data-kind="box" style="height:40px;padding:0 16px;border:0;border-radius:11px;font:600 14px Poppins;cursor:pointer;display:flex;align-items:center;gap:6px"><span class="ms" style="font-size:19px">recycling</span>Box de collecte</button>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="button" id="rp-near-locate" style="height:50px;padding:0 18px;border-radius:14px;border:0;background:#0A4A40;color:#fff;font:600 14.5px Poppins;cursor:pointer;display:flex;align-items:center;gap:8px" data-hover="background:#0B7A68"><span class="ms" style="font-size:20px">near_me</span>Autour de moi</button>
        <label for="rp-near-q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Commune ou quartier</label>
        <input id="rp-near-q" name="q" type="search" maxlength="80" placeholder="ou une commune, un quartier : Cocody, Riviera…" autocomplete="address-level2" style="flex:1 1 260px;height:50px;padding:0 16px;border-radius:14px;border:1.5px solid #D5DCDA;font:400 15px Poppins;color:#14292F;background:#fff">
        <button type="submit" style="height:50px;padding:0 18px;border-radius:14px;border:1.5px solid #CFE0DB;background:#fff;color:#0A4A40;font:600 14.5px Poppins;cursor:pointer;display:flex;align-items:center;gap:8px" data-hover="border-color:#0B7A68"><span class="ms" style="font-size:20px">travel_explore</span>Chercher</button>
      </div>
    </form>
    <p id="rp-near-status" role="status" aria-live="polite" style="margin:0;font:500 14px/1.5 Poppins;color:#3E5257">Choisissez « Autour de moi » ou indiquez une commune.</p>
    <ul id="rp-near-list" style="list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr));gap:12px"></ul>
  </div>
</section>

<section data-reveal="" id="pharmacies" style="background:#0F1B1E;color:#fff;overflow:hidden">
  <div style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:flex;flex-direction:column;gap:clamp(32px,5vw,56px)">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:clamp(20px,4vw,48px);align-items:end">
      <div style="display:flex;flex-direction:column;gap:18px">
        <span style="font:600 13px Poppins;letter-spacing:1.6px;color:#F7B266;text-transform:uppercase">Pour les pharmacies</span>
        <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;text-wrap:balance">Ne laissez plus repartir un patient sans solution.</h2>
      </div>
      <div style="display:flex;flex-direction:column;gap:18px">
        <p style="margin:0;font:400 16px/1.65 Poppins;color:#B9CCC8;text-wrap:pretty">Ordonnance non servie en totalité ? Remettez un code de recherche en un geste. Recevez aussi les demandes des patients de votre zone et répondez en quelques secondes. Un seul compte, sur mobile et sur le web, synchronisés en temps réel.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <a href="{{ rtrim(config('rapidpharma.urls.web_app'), '/') }}/inscription" style="height:52px;padding:0 20px;border-radius:16px;border:1.5px solid rgba(255,255,255,.55);background:rgba(255,255,255,.08);color:#fff;font:600 15px Poppins;display:flex;align-items:center;gap:8px" data-hover="background:rgba(255,255,255,.16);border-color:#fff;color:#fff"><span class="ms" style="font-size:20px">add_business</span>Inscrire ma pharmacie</a>
          <a href="{{ config('rapidpharma.urls.web_app') }}" style="height:52px;padding:0 12px;border-radius:16px;color:#fff;font:600 15px Poppins;display:flex;align-items:center;gap:8px" data-hover="border-color:#fff;color:#fff"><span class="ms" style="font-size:20px">computer</span>Espace Pharmacie web</a>
        </div>
      </div>
    </div>
    <div style="position:relative;padding-right:clamp(0px,12vw,150px)">
      <div style="border-radius:clamp(12px,1.6vw,20px);background:#1C2A2E;padding:clamp(6px,.8vw,10px);box-shadow:0 50px 100px -40px rgba(0,0,0,.8)">
        <div style="display:flex;gap:6px;padding:4px 6px 10px"><span style="width:10px;height:10px;border-radius:5px;background:#3A4A4E"></span><span style="width:10px;height:10px;border-radius:5px;background:#3A4A4E"></span><span style="width:10px;height:10px;border-radius:5px;background:#3A4A4E"></span></div>
        <img src="{{ asset('assets/img/screens/web-dashboard.jpg') }}" width="1240" height="735" loading="lazy" decoding="async" alt="Espace web pharmacie : tableau de bord avec requêtes en attente et mises de côté" style="width:100%;height:auto;display:block;border-radius:clamp(6px,1vw,12px)">
      </div>
      <img src="{{ asset('assets/img/screens/pharma-accueil.jpg') }}" width="600" height="1273" loading="lazy" decoding="async" alt="Application mobile pharmacie : requêtes en attente et remise de code" style="position:absolute;right:0;bottom:-6%;width:clamp(110px,22vw,250px);height:auto;border-radius:15%/7%;box-shadow:0 30px 60px -20px rgba(0,0,0,.8)">
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;font:500 13px Poppins;color:#B9CCC8;padding-top:8px"><span style="display:flex;align-items:center;gap:6px"><span class="ms" style="font-size:18px;color:#5FD0B6">computer</span>Espace web</span><span style="opacity:.4">·</span><span style="display:flex;align-items:center;gap:6px"><span class="ms" style="font-size:18px;color:#5FD0B6">smartphone</span>Application mobile</span><span style="opacity:.4">·</span><span style="display:flex;align-items:center;gap:6px"><span class="ms" style="font-size:18px;color:#5FD0B6">sync</span>Synchronisés en temps réel</span></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:12px">
      <div style="display:flex;gap:14px;padding:18px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)"><span class="ms" style="font-size:26px;color:#5FD0B6;flex-shrink:0">pin</span><span style="display:flex;flex-direction:column;gap:4px"><span style="font:600 15.5px Poppins">Codes de recherche</span><span style="font:400 13.5px/1.55 Poppins;color:#B9CCC8">Au comptoir avec QR code, ou envoyé par notification grâce au téléphone ou à l'ID du patient.</span></span></div>
      <div style="display:flex;gap:14px;padding:18px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)"><span class="ms" style="font-size:26px;color:#5FD0B6;flex-shrink:0">inbox</span><span style="display:flex;flex-direction:column;gap:4px"><span style="font:600 15.5px Poppins">Requêtes de la zone</span><span style="font:400 13.5px/1.55 Poppins;color:#B9CCC8">Ordonnance zoomable, réponse ligne par ligne, compte à rebours de clôture.</span></span></div>
      <div style="display:flex;gap:14px;padding:18px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)"><span class="ms" style="font-size:26px;color:#5FD0B6;flex-shrink:0">inventory</span><span style="display:flex;flex-direction:column;gap:4px"><span style="font:600 15.5px Poppins">Mises de côté</span><span style="font:400 13.5px/1.55 Poppins;color:#B9CCC8">Compte à rebours de retrait et validation par code. @if ($reservation['enabled'])Vous percevez {{ $reservation['pharmacy_share'] }} % de chaque frais de réservation.@endif</span></span></div>
      <div style="display:flex;gap:14px;padding:18px;border-radius:18px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1)"><span class="ms" style="font-size:26px;color:#5FD0B6;flex-shrink:0">group</span><span style="display:flex;flex-direction:column;gap:4px"><span style="font:600 15.5px Poppins">Équipe et droits</span><span style="font:400 13.5px/1.55 Poppins;color:#B9CCC8">Chaque assistant a son accès et ses droits, avec journal d'activité.</span></span></div>
    </div>
    <div style="border-radius:clamp(20px,2.4vw,28px);background:#14262A;border:1px solid rgba(255,255,255,.08);display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));gap:clamp(20px,3vw,40px);align-items:center;padding:clamp(20px,3vw,32px)">
      <div style="display:flex;flex-direction:column;gap:12px">
        <span style="display:flex;align-items:center;gap:8px;font:600 13px Poppins;color:#5FD0B6;letter-spacing:1.2px;text-transform:uppercase"><span class="ms" style="font-size:20px">recycling</span>Box de collecte</span>
        <span style="font:600 clamp(20px,2.4vw,26px)/1.3 Poppins;text-wrap:balance">Suivez le remplissage de votre box et marquez la collecte en un bouton.</span>
        <span style="font:400 14.5px/1.6 Poppins;color:#B9CCC8;text-wrap:pretty">Statut, niveau de remplissage, QR code imprimable, dépôts identifiés par patient. Alerte quand la box est presque pleine.</span>
      </div>
      <img src="{{ asset('assets/img/screens/web-box.jpg') }}" width="1240" height="733" loading="lazy" decoding="async" alt="Espace web pharmacie : box de collecte avec niveau de remplissage et QR code" style="width:100%;height:auto;display:block;border-radius:14px;box-shadow:0 30px 60px -30px rgba(0,0,0,.8)">
    </div>
  </div>
</section>

<section data-reveal="" id="tarifs" style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:flex;flex-direction:column;gap:clamp(28px,4vw,48px)">
  <div style="max-width:680px;display:flex;flex-direction:column;gap:12px">
    <span style="font:600 13px Poppins;letter-spacing:1.6px;color:#0B7A68;text-transform:uppercase">Tarifs</span>
    <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;color:#0A4A40;text-wrap:balance">Simple et transparent.</h2>
    <p style="margin:0;font:400 16px/1.65 Poppins;color:#3E5257">Les médicaments sont toujours réglés au comptoir, au prix de l'officine.</p>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:16px">
    <div style="background:#fff;border:1px solid #E4EAE8;border-radius:24px;padding:28px;display:flex;flex-direction:column;gap:12px">
      <span style="font:600 15px Poppins;color:#3E5257">Recherche</span>
      <span style="font:700 40px Poppins;color:#0A4A40;letter-spacing:-1px">{{ $f($pricing['search_price']) }}</span>
      <span style="font:400 14.5px/1.6 Poppins;color:#3E5257">Par demande, débitée de votre porte-monnaie. Recréditée si aucune pharmacie ne répond.</span>
    </div>
    @if ($reservation['enabled'])
    <div style="background:#fff;border:1px solid #E4EAE8;border-radius:24px;padding:28px;display:flex;flex-direction:column;gap:12px">
      <span style="font:600 15px Poppins;color:#3E5257">Frais de réservation</span>
      <span style="font:700 40px Poppins;color:#0A4A40;letter-spacing:-1px">{{ $f($reservation['fee']) }}</span>
      <span style="font:400 14.5px/1.6 Poppins;color:#3E5257">Frais de service fixe pour la mise de côté. Ce n'est pas un acompte : il n'est ni déduit du total, ni remboursable. Produits gardés {{ $reservation['hold_hours'] }} h.</span>
    </div>
    @endif
    <div style="background:#0A4A40;color:#fff;border-radius:24px;padding:28px;display:flex;flex-direction:column;gap:12px">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap"><span style="font:600 15px Poppins;color:#C6E2DA">Abonnement</span><span style="padding:4px 10px;border-radius:12px;background:#F28A1E;color:#14292F;font:600 11.5px Poppins">Recherches illimitées</span></div>
      <span style="font:700 40px Poppins;letter-spacing:-1px">dès {{ $f($monthly['price']) }}<span style="font:500 15px Poppins;color:#C6E2DA"> / {{ $monthly['months'] === 1 ? 'mois' : $monthly['months'].' mois' }}</span></span>
      <div style="display:flex;flex-direction:column;gap:6px;font:400 14px/1.5 Poppins;color:#E3F2EE">
        @foreach ($plans as $plan)
        <span style="display:flex;justify-content:space-between;gap:12px"><span>{{ $plan['label'] }}</span><span style="font-weight:600">{{ $f($plan['price']) }}</span></span>
        @endforeach
      </div>
      @php($extras = array_values(array_diff($plans->last()['services'] ?? [], $monthly['services'] ?? [])))
      @if ($extras)
      <span style="font:400 13px/1.5 Poppins;color:#C6E2DA">{{ $plans->last()['label'] }} : en plus, {{ mb_strtolower(implode(', ', $extras)) }}.</span>
      @endif
      <span style="font:400 13px/1.5 Poppins;color:#C6E2DA">Payable par mobile money ou porte-monnaie RapidPharma.</span>
    </div>
  </div>
</section>

<section data-reveal="" id="faq" style="background:#fff;border-top:1px solid #E4EAE8">
  <div style="max-width:860px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:flex;flex-direction:column;gap:28px">
    <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;color:#0A4A40">Questions fréquentes</h2>
    <div style="display:flex;flex-direction:column;gap:10px">
      <details style="border:1px solid #E4EAE8;border-radius:18px;background:#F6F9F8;padding:0 20px"><summary style="cursor:pointer;padding:18px 0;display:flex;align-items:center;gap:12px;font:600 16px Poppins;color:#14292F"><span style="flex:1">Comment obtenir un code de recherche ?</span><span class="ms faq-ic" style="font-size:22px;color:#0B7A68;transition:transform .2s">add</span></summary><p style="margin:0 0 18px;font:400 15px/1.65 Poppins;color:#3E5257">Demandez-le au comptoir de la pharmacie partenaire qui ne dispose pas du produit. Il est valable 24 h et ne sert qu'une seule fois. Elle peut aussi l'envoyer directement dans votre application : donnez simplement votre numéro ou votre ID RapidPharma.</p></details>
      <details style="border:1px solid #E4EAE8;border-radius:18px;background:#F6F9F8;padding:0 20px"><summary style="cursor:pointer;padding:18px 0;display:flex;align-items:center;gap:12px;font:600 16px Poppins;color:#14292F"><span style="flex:1">Et si aucune pharmacie ne répond ?</span><span class="ms faq-ic" style="font-size:22px;color:#0B7A68;transition:transform .2s">add</span></summary><p style="margin:0 0 18px;font:400 15px/1.65 Poppins;color:#3E5257">Les {{ $f($pricing['search_price']) }} de la recherche sont recrédités sur votre porte-monnaie. Relancez avec un rayon plus large ou une autre adresse.</p></details>
      <details style="border:1px solid #E4EAE8;border-radius:18px;background:#F6F9F8;padding:0 20px"><summary style="cursor:pointer;padding:18px 0;display:flex;align-items:center;gap:12px;font:600 16px Poppins;color:#14292F"><span style="flex:1">Puis-je réserver dans plusieurs pharmacies ?</span><span class="ms faq-ic" style="font-size:22px;color:#0B7A68;transition:transform .2s">add</span></summary><p style="margin:0 0 18px;font:400 15px/1.65 Poppins;color:#3E5257">Non : une seule offre par recherche. Dès que vous réservez, les autres réponses restent consultables mais ne sont plus réservables. Les officines ne mettent ainsi de côté que des produits réellement attendus.</p></details>
      <details style="border:1px solid #E4EAE8;border-radius:18px;background:#F6F9F8;padding:0 20px"><summary style="cursor:pointer;padding:18px 0;display:flex;align-items:center;gap:12px;font:600 16px Poppins;color:#14292F"><span style="flex:1">Mon assurance est-elle prise en compte ?</span><span class="ms faq-ic" style="font-size:22px;color:#0B7A68;transition:transform .2s">add</span></summary><p style="margin:0 0 18px;font:400 15px/1.65 Poppins;color:#3E5257">Indiquez vos assurances, mutuelles ou bons dans l'application. Chaque réponse précise si l'officine les accepte. Absente de la liste ? Ajoutez-la : elle rejoint le référentiel commun.</p></details>
      <details style="border:1px solid #E4EAE8;border-radius:18px;background:#F6F9F8;padding:0 20px"><summary style="cursor:pointer;padding:18px 0;display:flex;align-items:center;gap:12px;font:600 16px Poppins;color:#14292F"><span style="flex:1">Comment ma pharmacie peut-elle rejoindre RapidPharma ?</span><span class="ms faq-ic" style="font-size:22px;color:#0B7A68;transition:transform .2s">add</span></summary><p style="margin:0 0 18px;font:400 15px/1.65 Poppins;color:#3E5257">Inscrivez l'officine depuis l'application RapidPharma Pharmacie ou l'espace web : informations de l'officine, du titulaire et documents justificatifs. Le dossier est vérifié sous 48 h ouvrées.</p></details>
    </div>
  </div>
</section>

<section data-reveal="" id="telecharger" style="max-width:1200px;margin:0 auto;padding:clamp(56px,8vw,104px) clamp(16px,4vw,32px);display:flex;flex-direction:column;gap:clamp(28px,4vw,44px)">
  <div style="display:flex;flex-wrap:wrap;gap:16px 40px;align-items:flex-end;justify-content:space-between">
    <div style="max-width:640px;display:flex;flex-direction:column;gap:12px">
      <span style="font:600 13px Poppins;letter-spacing:1.6px;color:#0B7A68;text-transform:uppercase">Les applications</span>
      <h2 style="margin:0;font:600 clamp(28px,3.8vw,44px)/1.15 Poppins;letter-spacing:-.6px;color:#0A4A40;text-wrap:balance">Une solution, trois applications.</h2>
    </div>
    <p style="margin:0;max-width:420px;font:400 15.5px/1.65 Poppins;color:#3E5257;text-wrap:pretty">Une application pour les patients, deux outils pour les officines. Côté officine, le même compte sur mobile et sur ordinateur, synchronisé en temps réel.</p>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:16px;align-items:stretch">
    <article style="background:#fff;border:1px solid #E4EAE8;border-radius:28px;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 1px 2px rgba(20,41,47,.04)" data-hover="box-shadow:0 24px 48px -28px rgba(10,74,64,.35)">
        <div style="position:relative;height:clamp(240px,24vw,280px);overflow:hidden;background:linear-gradient(160deg,#FFF6EA 0%,#FDE6C8 100%);display:flex;justify-content:center"><img src="{{ asset('assets/img/screens/client-code.jpg') }}" width="600" height="1271" loading="lazy" decoding="async" alt="Application patient RapidPharma : saisie du code de recherche" style="width:min(58%,220px);height:auto;align-self:flex-start;margin-top:28px;border-radius:15%/7%;box-shadow:0 24px 48px -20px rgba(10,74,64,.45)"></div>
        <div style="padding:24px 26px 26px;display:flex;flex-direction:column;gap:10px;flex:1">
          <span style="display:flex;align-items:center;gap:8px;flex-wrap:wrap"><span style="display:flex;align-items:center;gap:5px;padding:4px 10px;border-radius:10px;background:#FDF0DE;color:#9A5300;font:600 11.5px Poppins"><span class="ms" style="font-size:15px">smartphone</span>Mobile</span><span style="font:500 12.5px Poppins;color:#55676C">Pour les patients</span></span>
          <h3 style="margin:4px 0 0;font:600 22px Poppins;color:#0A4A40">RapidPharma</h3>
          <p style="margin:0;font:400 14.5px/1.6 Poppins;color:#3E5257;text-wrap:pretty">Saisissez le code remis par votre pharmacie, recevez les réponses des officines à proximité et gérez rappels, rendez-vous et boîte à pharmacie.</p>
          <div style="margin-top:auto;padding-top:14px;display:flex;gap:8px;flex-wrap:wrap"><a href="{{ config('rapidpharma.urls.client_play') }}" target="_blank" rel="noopener" style="flex:1 1 150px;height:52px;padding:0 14px;border-radius:14px;background:#14292F;color:#fff;display:flex;align-items:center;justify-content:center;gap:10px" data-hover="background:#0A4A40;color:#fff"><span class="ms" style="font-size:24px">android</span><span style="display:flex;flex-direction:column;line-height:1.15"><span style="font:400 10.5px Poppins;opacity:.8">Disponible sur</span><span style="font:600 14.5px Poppins">Google Play</span></span></a><a href="{{ config('rapidpharma.urls.client_appstore') }}" target="_blank" rel="noopener" style="flex:1 1 150px;height:52px;padding:0 14px;border-radius:14px;background:#14292F;color:#fff;display:flex;align-items:center;justify-content:center;gap:10px" data-hover="background:#0A4A40;color:#fff"><span class="ms" style="font-size:24px">phone_iphone</span><span style="display:flex;flex-direction:column;line-height:1.15"><span style="font:400 10.5px Poppins;opacity:.8">Télécharger dans</span><span style="font:600 14.5px Poppins">l'App Store</span></span></a></div>
        </div>
      </article>
    <article style="background:#fff;border:1px solid #E4EAE8;border-radius:28px;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 1px 2px rgba(20,41,47,.04)" data-hover="box-shadow:0 24px 48px -28px rgba(10,74,64,.35)">
        <div style="position:relative;height:clamp(240px,24vw,280px);overflow:hidden;background:linear-gradient(160deg,#EEF7F4 0%,#CFE9E1 100%);display:flex;justify-content:center"><img src="{{ asset('assets/img/screens/pharma-accueil.jpg') }}" width="600" height="1273" loading="lazy" decoding="async" alt="Application RapidPharma Pharmacie : accueil et requêtes" style="width:min(58%,220px);height:auto;align-self:flex-start;margin-top:28px;border-radius:15%/7%;box-shadow:0 24px 48px -20px rgba(10,74,64,.45)"></div>
        <div style="padding:24px 26px 26px;display:flex;flex-direction:column;gap:10px;flex:1">
          <span style="display:flex;align-items:center;gap:8px;flex-wrap:wrap"><span style="display:flex;align-items:center;gap:5px;padding:4px 10px;border-radius:10px;background:#E3F2EE;color:#0A6B5A;font:600 11.5px Poppins"><span class="ms" style="font-size:15px">smartphone</span>Mobile</span><span style="font:500 12.5px Poppins;color:#55676C">Pour les officines</span></span>
          <h3 style="margin:4px 0 0;font:600 22px Poppins;color:#0A4A40">RapidPharma Pharmacie</h3>
          <p style="margin:0;font:400 14.5px/1.6 Poppins;color:#3E5257;text-wrap:pretty">Remettez un code au comptoir ou par notification, répondez aux requêtes, validez les retraits et suivez votre box de collecte.</p>
          <div style="margin-top:auto;padding-top:14px;display:flex;gap:8px;flex-wrap:wrap"><a href="{{ config('rapidpharma.urls.pharma_play') }}" target="_blank" rel="noopener" style="flex:1 1 150px;height:52px;padding:0 14px;border-radius:14px;background:#14292F;color:#fff;display:flex;align-items:center;justify-content:center;gap:10px" data-hover="background:#0A4A40;color:#fff"><span class="ms" style="font-size:24px">android</span><span style="display:flex;flex-direction:column;line-height:1.15"><span style="font:400 10.5px Poppins;opacity:.8">Disponible sur</span><span style="font:600 14.5px Poppins">Google Play</span></span></a><a href="{{ config('rapidpharma.urls.pharma_appstore') }}" target="_blank" rel="noopener" style="flex:1 1 150px;height:52px;padding:0 14px;border-radius:14px;background:#14292F;color:#fff;display:flex;align-items:center;justify-content:center;gap:10px" data-hover="background:#0A4A40;color:#fff"><span class="ms" style="font-size:24px">phone_iphone</span><span style="display:flex;flex-direction:column;line-height:1.15"><span style="font:400 10.5px Poppins;opacity:.8">Télécharger dans</span><span style="font:600 14.5px Poppins">l'App Store</span></span></a></div>
        </div>
      </article>
    <article style="background:#fff;border:1px solid #E4EAE8;border-radius:28px;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 1px 2px rgba(20,41,47,.04)" data-hover="box-shadow:0 24px 48px -28px rgba(10,74,64,.35)">
        <div style="position:relative;height:clamp(240px,24vw,280px);overflow:hidden;background:linear-gradient(160deg,#0F5A4E 0%,#0A4A40 100%);display:flex;justify-content:center"><img src="{{ asset('assets/img/screens/web-dashboard.jpg') }}" width="1240" height="735" loading="lazy" decoding="async" alt="Espace Pharmacie web : tableau de bord" style="position:absolute;left:28px;top:32px;width:clamp(520px,60vw,620px);max-width:none;height:auto;border-radius:12px;border:5px solid #1C2A2E;box-shadow:0 24px 48px -16px rgba(0,0,0,.5)"></div>
        <div style="padding:24px 26px 26px;display:flex;flex-direction:column;gap:10px;flex:1">
          <span style="display:flex;align-items:center;gap:8px;flex-wrap:wrap"><span style="display:flex;align-items:center;gap:5px;padding:4px 10px;border-radius:10px;background:#E3F2EE;color:#0A4A40;font:600 11.5px Poppins"><span class="ms" style="font-size:15px">computer</span>Web</span><span style="font:500 12.5px Poppins;color:#55676C">Pour les officines, sur ordinateur</span></span>
          <h3 style="margin:4px 0 0;font:600 22px Poppins;color:#0A4A40">Espace Pharmacie</h3>
          <p style="margin:0;font:400 14.5px/1.6 Poppins;color:#3E5257;text-wrap:pretty">Tableau de bord, requêtes, mises de côté, équipe, profil et box sur grand écran. Synchronisé avec l'application mobile.</p>
          <div style="margin-top:auto;padding-top:14px;display:flex;gap:8px;flex-wrap:wrap"><a href="{{ config('rapidpharma.urls.web_app') }}" style="flex:1 1 200px;height:52px;padding:0 16px;border-radius:14px;background:#0B7A68;color:#fff;display:flex;align-items:center;justify-content:center;gap:8px;font:600 14.5px Poppins" data-hover="background:#0A4A40;color:#fff"><span class="ms" style="font-size:20px">login</span>Accéder à l'espace web</a></div>
        </div>
      </article>
  </div>
</section>

<div id="rp-contact-modal" @if (session('contact_ok') || $errors->any()) data-open="1" @endif role="dialog" aria-modal="true" aria-label="Contact" style="position:fixed;inset:0;z-index:50;display:none;align-items:center;justify-content:center;padding:clamp(10px,3vw,24px);background:rgba(8,28,25,.55);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);opacity:0;transition:opacity .25s ease">
<section id="contact-form" style="position:relative;width:100%;max-width:980px;max-height:calc(100vh - 32px);overflow-y:auto;background:#fff;border-radius:28px;box-shadow:0 40px 100px -30px rgba(0,0,0,.6);transform:translateY(16px) scale(.98);transition:transform .3s cubic-bezier(.2,.8,.2,1)">
  <button id="rp-contact-close" type="button" aria-label="Fermer" style="position:absolute;top:14px;right:14px;width:44px;height:44px;border-radius:22px;border:1px solid #E4EAE8;background:#fff;color:#14292F;box-shadow:0 6px 16px -8px rgba(0,0,0,.3);cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:2"><span class="ms" style="font-size:22px">close</span></button>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr))">
    <div style="position:relative;overflow:hidden;background:linear-gradient(155deg,#0F5A4E 0%,#0A4A40 55%,#083C34 100%);color:#fff;padding:clamp(28px,4vw,48px);display:flex;flex-direction:column;gap:18px;border-radius:28px 0 0 28px">
      <div style="position:absolute;right:-90px;top:-90px;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(242,138,30,.45),rgba(242,138,30,0) 70%)"></div>
      <div style="position:absolute;left:-60px;bottom:-80px;width:220px;height:220px;border-radius:50%;background:radial-gradient(circle,rgba(95,208,182,.35),rgba(95,208,182,0) 70%)"></div>
      <img src="{{ asset('assets/img/symbole.png') }}" width="192" height="192" loading="lazy" decoding="async" alt="" style="position:relative;width:48px;height:48px;border-radius:14px">
      <span style="position:relative;font:600 13px Poppins;letter-spacing:1.6px;color:#F7B266;text-transform:uppercase">Contact</span>
      <h2 style="position:relative;margin:0;font:600 clamp(26px,3.2vw,36px)/1.15 Poppins;letter-spacing:-.5px;text-wrap:balance">Une question ? Une officine à inscrire ?</h2>
      <p style="position:relative;margin:0;font:400 15px/1.6 Poppins;color:#C6E2DA">Écrivez-nous, l'équipe RapidPharma vous répond rapidement.</p>
      <div style="position:relative;display:flex;flex-direction:column;gap:10px;margin-top:4px">
        <a href="mailto:{{ config('rapidpharma.contact_email') }}" style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:16px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);color:#fff;font:600 14.5px Poppins" data-hover="background:rgba(255,255,255,.14);color:#fff"><span style="width:36px;height:36px;border-radius:12px;background:#F28A1E;display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:20px;color:#fff">mail</span></span>contact@rapidpharma.ci</a>
        <span style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:16px;background:rgba(255,255,255,.06);font:500 14px Poppins;color:#E3F2EE"><span style="width:36px;height:36px;border-radius:12px;background:rgba(95,208,182,.2);display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:20px;color:#5FD0B6">schedule</span></span>Réponse sous 24 h ouvrées</span>
        <span style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:16px;background:rgba(255,255,255,.06);font:500 14px Poppins;color:#E3F2EE"><span style="width:36px;height:36px;border-radius:12px;background:rgba(95,208,182,.2);display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:20px;color:#5FD0B6">location_on</span></span>Abidjan, Côte d'Ivoire</span>
      </div>
    </div>
    <form id="rp-contact" novalidate="" method="POST" action="{{ route('contact') }}" style="padding:clamp(28px,4vw,48px);display:flex;flex-direction:column;gap:16px;background:linear-gradient(180deg,#fff 0%,#F6F9F8 100%);border-radius:0 28px 28px 0">
      <div aria-hidden="true" style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden"><label>Ne pas remplir<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      @csrf
      <input type="hidden" name="_ts" value="{{ encrypt(now()->timestamp) }}">
      @if ($errors->any())
      <div role="alert" style="display:flex;gap:10px;padding:12px 14px;border-radius:14px;background:#FDECEA;color:#B42318;font:500 13.5px/1.5 Poppins"><span class="ms" style="font-size:20px">error</span><span>@foreach ($errors->all() as $e){{ $e }}<br>@endforeach</span></div>
      @endif
      <span style="font:600 18px Poppins;color:#0A4A40">Envoyez-nous un message</span>
      <div style="display:flex;flex-direction:column;gap:8px"><span style="font:500 13px Poppins;color:#3E5257">Vous êtes</span><div style="display:flex;flex-wrap:wrap;gap:8px"><label style="position:relative;cursor:pointer"><input type="radio" name="profil" value="Patient" @checked(old('profil', 'Patient') === 'Patient') style="position:absolute;opacity:0;pointer-events:none"><span class="rp-chip" style="display:flex;align-items:center;gap:6px;height:40px;padding:0 14px;border-radius:20px;border:1.5px solid #D5DCDA;background:#fff;font:500 13.5px Poppins;color:#14292F"><span class="ms" style="font-size:18px;color:#0B7A68">person</span>Patient</span></label><label style="position:relative;cursor:pointer"><input type="radio" name="profil" value="Pharmacie" @checked(old('profil') === 'Pharmacie') style="position:absolute;opacity:0;pointer-events:none"><span class="rp-chip" style="display:flex;align-items:center;gap:6px;height:40px;padding:0 14px;border-radius:20px;border:1.5px solid #D5DCDA;background:#fff;font:500 13.5px Poppins;color:#14292F"><span class="ms" style="font-size:18px;color:#0B7A68">local_pharmacy</span>Pharmacie</span></label><label style="position:relative;cursor:pointer"><input type="radio" name="profil" value="Partenaire" @checked(old('profil') === 'Partenaire') style="position:absolute;opacity:0;pointer-events:none"><span class="rp-chip" style="display:flex;align-items:center;gap:6px;height:40px;padding:0 14px;border-radius:20px;border:1.5px solid #D5DCDA;background:#fff;font:500 13.5px Poppins;color:#14292F"><span class="ms" style="font-size:18px;color:#0B7A68">handshake</span>Partenaire</span></label><label style="position:relative;cursor:pointer"><input type="radio" name="profil" value="Autre" @checked(old('profil') === 'Autre') style="position:absolute;opacity:0;pointer-events:none"><span class="rp-chip" style="display:flex;align-items:center;gap:6px;height:40px;padding:0 14px;border-radius:20px;border:1.5px solid #D5DCDA;background:#fff;font:500 13.5px Poppins;color:#14292F"><span class="ms" style="font-size:18px;color:#0B7A68">more_horiz</span>Autre</span></label></div></div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:12px">
        <label style="display:flex;flex-direction:column;gap:6px;font:500 13px Poppins;color:#3E5257">Nom<input name="nom" value="{{ old('nom') }}" maxlength="120" required placeholder="Votre nom" style="height:50px;border-radius:14px;border:1.5px solid #D5DCDA;padding:0 14px;font:400 15px Poppins;background:#fff;outline:none"></label>
        <label style="display:flex;flex-direction:column;gap:6px;font:500 13px Poppins;color:#3E5257">Téléphone ou e-mail<input name="contact" value="{{ old('contact') }}" maxlength="120" required placeholder="07 •• •• •• ••" style="height:50px;border-radius:14px;border:1.5px solid #D5DCDA;padding:0 14px;font:400 15px Poppins;background:#fff;outline:none"></label>
      </div>
      <label style="display:flex;flex-direction:column;gap:6px;font:500 13px Poppins;color:#3E5257">Message<textarea name="message" required rows="4" placeholder="Comment pouvons-nous vous aider ?" style="border-radius:14px;border:1.5px solid #D5DCDA;padding:12px 14px;font:400 15px/1.5 Poppins;background:#fff;outline:none;resize:vertical">{{ old('message') }}</textarea></label>
      @if (config('rapidpharma.turnstile.site_key'))
      <div class="cf-turnstile" data-sitekey="{{ config('rapidpharma.turnstile.site_key') }}" data-language="fr"></div>
      @endif
      <button type="submit" style="height:54px;border-radius:16px;border:0;background:#0B7A68;color:#fff;font:600 15.5px Poppins;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 14px 28px -14px rgba(11,122,104,.8)" data-hover="background:#0A4A40"><span class="ms" style="font-size:20px">send</span>Envoyer le message</button>
      <label style="display:flex;gap:10px;align-items:flex-start;font:400 13px/1.5 Poppins;color:#3E5257;cursor:pointer"><input type="checkbox" name="consent" required="" style="width:18px;height:18px;margin-top:2px;accent-color:#0B7A68;flex-shrink:0"><span>J'accepte que mes données soient utilisées pour répondre à ma demande. <a href="{{ route('legal') }}#confidentialite" target="_blank" style="color:#0B7A68;text-decoration:underline">Politique de confidentialité</a></span></label>
      <span class="rp-err" data-err="consent">Merci de cocher cette case pour envoyer votre message.</span>
      <span id="rp-contact-ok" style="display:{{ session('contact_ok') ? 'flex' : 'none' }};align-items:center;gap:8px;padding:12px 14px;border-radius:14px;background:#E3F2EE;font:500 14px Poppins;color:#0A6B5A"><span class="ms" style="font-size:20px">check_circle</span>Merci, votre message est envoyé.</span>
    </form>
  </div>
</section>
</div>

</main>

<footer id="contact" style="background:#0F1B1E;color:#B9CCC8">
  <div style="max-width:1200px;margin:0 auto;padding:clamp(40px,6vw,64px) clamp(16px,4vw,32px) 28px;display:flex;flex-direction:column;gap:36px">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:28px">
      <div style="display:flex;flex-direction:column;gap:12px;grid-column:span 1">
        <div style="display:flex;align-items:center;gap:10px"><img src="{{ asset('assets/img/symbole.png') }}" width="192" height="192" loading="lazy" decoding="async" alt="" style="width:36px;height:36px"><span style="font:600 19px Poppins;color:#fff">RapidPharma</span></div>
        <span style="font:400 14px/1.6 Poppins">Trouver, réserver et retirer ses médicaments à Abidjan.</span>
      </div>
      <div style="display:flex;flex-direction:column;gap:10px"><span style="font:600 14px Poppins;color:#fff">Produit</span><a href="#fonctionnement" style="font:400 14px Poppins;color:#B9CCC8" data-hover="color:#fff">Comment ça marche</a><a href="#tarifs" style="font:400 14px Poppins;color:#B9CCC8" data-hover="color:#fff">Tarifs</a><a href="#faq" style="font:400 14px Poppins;color:#B9CCC8" data-hover="color:#fff">FAQ</a></div>
      <div style="display:flex;flex-direction:column;gap:10px"><span style="font:600 14px Poppins;color:#fff">Pharmacies</span><a href="#pharmacies" style="font:400 14px Poppins;color:#B9CCC8" data-hover="color:#fff">Devenir partenaire</a><a href="{{ config('rapidpharma.urls.web_app') }}" style="font:400 14px Poppins;color:#B9CCC8" data-hover="color:#fff">Espace Pharmacie web</a></div>
      <div style="display:flex;flex-direction:column;gap:10px"><span style="font:600 14px Poppins;color:#fff">Contact</span><a href="mailto:{{ config('rapidpharma.contact_email') }}" style="font:400 14px Poppins;color:#B9CCC8" data-hover="color:#fff">contact@rapidpharma.ci</a><span style="font:400 14px Poppins">Abidjan, Côte d'Ivoire</span></div>
    </div>
    <div style="display:flex;gap:16px;flex-wrap:wrap;justify-content:space-between;padding-top:20px;border-top:1px solid rgba(255,255,255,.1);font:400 12.5px Poppins"><span>© 2026 SKATCHI SARL · RapidPharma</span><span style="display:flex;gap:16px;flex-wrap:wrap"><a href="{{ route('legal') }}#mentions" style="color:#B9CCC8" data-hover="color:#fff">Mentions légales</a><a href="{{ route('legal') }}#confidentialite" style="color:#B9CCC8" data-hover="color:#fff">Confidentialité</a><a href="{{ route('legal') }}#cgu" style="color:#B9CCC8" data-hover="color:#fff">CGU</a><a href="#" id="rp-cookie-prefs" style="color:#B9CCC8" data-hover="color:#fff">Cookies</a></span></div>
  </div>
</footer>
<div id="rp-cookies" role="dialog" aria-live="polite" aria-label="Cookies" style="position:fixed;left:clamp(10px,3vw,24px);bottom:clamp(10px,3vw,24px);z-index:40;width:min(420px,calc(100vw - 20px));display:none;flex-direction:column;gap:14px;padding:20px;border-radius:22px;background:#fff;border:1px solid #E4EAE8;box-shadow:0 30px 60px -24px rgba(10,74,64,.45)">
  <div style="display:flex;gap:12px;align-items:flex-start"><span style="width:40px;height:40px;border-radius:12px;background:#FDF0DE;display:flex;align-items:center;justify-content:center;flex-shrink:0"><span class="ms" style="font-size:22px;color:#9A5300">cookie</span></span><div style="display:flex;flex-direction:column;gap:4px"><span style="font:600 15px Poppins;color:#0A4A40">Votre vie privée</span><span style="font:400 13px/1.55 Poppins;color:#3E5257">Nous utilisons des cookies de mesure d'audience pour améliorer le site, uniquement avec votre accord. <a href="{{ route('legal') }}#cookies" style="color:#0B7A68;text-decoration:underline">En savoir plus</a></span></div></div>
  <div style="display:flex;gap:8px;flex-wrap:wrap"><button id="rp-cookie-no" style="flex:1 1 120px;height:44px;border-radius:12px;border:1.5px solid #D5DCDA;background:#fff;color:#14292F;font:600 13.5px Poppins;cursor:pointer" data-hover="border-color:#0B7A68">Refuser</button><button id="rp-cookie-yes" style="flex:1 1 120px;height:44px;border-radius:12px;border:0;background:#0B7A68;color:#fff;font:600 13.5px Poppins;cursor:pointer" data-hover="background:#0A4A40">Accepter</button></div>
</div>

<div style="position:fixed;right:clamp(14px,3vw,28px);bottom:clamp(14px,3vw,28px);z-index:30;display:flex;flex-direction:column;align-items:flex-end;gap:10px">
  <a id="rp-top" href="#top" aria-label="Remonter en haut de la page" style="width:48px;height:48px;border-radius:24px;background:#fff;border:1px solid #DCE6E3;color:#0A4A40;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 24px -10px rgba(20,41,47,.35);opacity:0;transform:translateY(8px);pointer-events:none;transition:opacity .25s,transform .25s" data-hover="background:#E3F2EE;color:#0A4A40"><span class="ms" style="font-size:24px">arrow_upward</span></a>
  <a id="rp-contact-open" href="#contact-form" style="height:52px;padding:0 20px 0 16px;border-radius:26px;background:#fff;border:1.5px solid #CFE0DB;color:#0A4A40;display:flex;align-items:center;gap:8px;font:600 14.5px Poppins;box-shadow:0 14px 30px -14px rgba(10,74,64,.5)" data-hover="border-color:#0B7A68;color:#0A4A40;transform:translateY(-2px)"><span class="ms" style="font-size:22px;color:#F28A1E">chat</span>Contact</a>
</div>

</div>
</body>
</html>
