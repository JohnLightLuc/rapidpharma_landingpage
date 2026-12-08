<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Page introuvable · RapidPharma</title>
<meta name="robots" content="noindex">
<meta name="theme-color" content="#0A4A40">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0..1,0&icon_names=arrow_back,help,mail,travel_explore&display=block" rel="stylesheet">
<style>
body{margin:0;background:#F6F9F8;color:#14292F;font-family:Poppins,system-ui,sans-serif;-webkit-font-smoothing:antialiased}
a{color:#0B7A68}
a:hover{color:#0A4A40}
:focus-visible{outline:3px solid #F28A1E;outline-offset:3px;border-radius:6px}
.ms{text-transform:none;letter-spacing:normal;font-family:'Material Symbols Rounded';font-weight:normal;font-style:normal;line-height:1;display:inline-block;font-feature-settings:'liga'}
</style>
</head>
<body>
<div style="min-height:100vh;display:flex;flex-direction:column">
  <header style="max-width:1100px;width:100%;box-sizing:border-box;margin:0 auto;padding:18px clamp(16px,4vw,32px)">
    <a href="{{ route('landing') }}" aria-label="Accueil RapidPharma"><img src="{{ asset('assets/img/logo-horizontal.png') }}" alt="RapidPharma" width="420" height="81" style="height:30px;width:auto;display:block"></a>
  </header>
  <main style="flex:1;display:flex;align-items:center;justify-content:center;padding:clamp(16px,4vw,32px)">
    <div style="width:100%;max-width:640px;position:relative;overflow:hidden;border-radius:32px;background:linear-gradient(155deg,#0F5A4E 0%,#0A4A40 55%,#083C34 100%);color:#fff;padding:clamp(32px,6vw,56px);display:flex;flex-direction:column;align-items:center;text-align:center;gap:16px">
      <div style="position:absolute;right:-80px;top:-80px;width:240px;height:240px;border-radius:50%;background:radial-gradient(circle,rgba(242,138,30,.45),rgba(242,138,30,0) 70%)"></div>
      <span style="position:relative;width:72px;height:72px;border-radius:22px;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center"><span class="ms" style="font-size:38px;color:#F7B266">travel_explore</span></span>
      <span style="position:relative;padding:10px 22px;border-radius:16px;border:2.5px solid #F28A1E;font:700 clamp(32px,6vw,44px) Poppins;letter-spacing:8px">404</span>
      <h1 style="position:relative;margin:0;font:600 clamp(24px,3.6vw,32px)/1.2 Poppins;text-wrap:balance">Cette page est introuvable.</h1>
      <p style="position:relative;margin:0;max-width:440px;font:400 15.5px/1.6 Poppins;color:#C6E2DA;text-wrap:pretty">Comme un produit en rupture, elle n'est pas ici. Le lien est peut-être erroné ou la page a été déplacée.</p>
      <div style="position:relative;display:flex;gap:10px;flex-wrap:wrap;justify-content:center;padding-top:8px">
        <a href="{{ route('landing') }}" style="height:52px;padding:0 20px;border-radius:16px;background:#F28A1E;color:#14292F;font:600 15px Poppins;display:flex;align-items:center;gap:8px;text-decoration:none" data-hover="background:#E07A10;color:#14292F"><span class="ms" style="font-size:20px">arrow_back</span>Retour à l'accueil</a>
        <a href="{{ route('landing') }}#faq" style="height:52px;padding:0 16px;border-radius:16px;color:#fff;font:600 15px Poppins;display:flex;align-items:center;gap:8px;text-decoration:none" data-hover="color:#F7B266"><span class="ms" style="font-size:20px">help</span>Questions fréquentes</a>
      </div>
    </div>
  </main>
</div>
<script>document.querySelectorAll('[data-hover]').forEach(function(el){var b=el.getAttribute('style')||'',h=el.dataset.hover;el.addEventListener('mouseenter',function(){el.setAttribute('style',b+';'+h)});el.addEventListener('mouseleave',function(){el.setAttribute('style',b)})});</script>
</body>
</html>
