<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0A4A40">
    <title>Hors ligne · RapidPharma</title>
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">
</head>
<body style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;text-align:center">
    <div style="max-width:420px;display:flex;flex-direction:column;gap:16px;align-items:center">
        <img src="{{ asset('assets/img/symbole.png') }}" alt="" style="width:72px">
        <h1 style="margin:0;font:600 26px Poppins,system-ui;color:#0A4A40">Vous êtes hors ligne</h1>
        <p style="margin:0;font:400 15px/1.6 Poppins,system-ui;color:#3E5257">Vérifiez votre connexion internet puis réessayez.</p>
        <button onclick="location.reload()" style="height:50px;padding:0 22px;border-radius:14px;border:0;background:#0B7A68;color:#fff;font:600 15px Poppins,system-ui;cursor:pointer">Réessayer</button>
    </div>
</body>
</html>
