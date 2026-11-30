<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" id="favicon" href="{{ asset('assets/logo.png') }}"><title>GLAM Parfume — Sistem Pengelolaan Stok</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="app" id="app">
@include('partials.sidebar')
<main class="main">
@include('partials.topbar')
<div class="content" id="content"></div></main></div>
@include('partials.modal')
<div class="toast" id="toast"></div>
@include('partials.notification')
@include('partials.login')
<script>window.GLAM_CONFIG={LOGO:@json(asset('assets/logo.png')),BASE:@json(rtrim(url('/'),'/')),CSRF:@json(csrf_token()),LOGGED_IN:@json($loggedIn)};</script>
<script src="{{ asset('js/core/helpers.js') }}"></script>
<script src="{{ asset('js/core/api.js') }}"></script>
<script src="{{ asset('js/core/state.js') }}"></script>
<script src="{{ asset('js/core/auth.js') }}"></script>
<script src="{{ asset('js/core/navigation.js') }}"></script>
<script src="{{ asset('js/components/table.js') }}"></script>
<script src="{{ asset('js/components/modal.js') }}"></script>
<script src="{{ asset('js/components/notification.js') }}"></script>
<script src="{{ asset('js/pages/dashboard.js') }}"></script>
<script src="{{ asset('js/pages/barang.js') }}"></script>
<script src="{{ asset('js/pages/transaksi.js') }}"></script>
<script src="{{ asset('js/pages/rekap.js') }}"></script>
<script src="{{ asset('js/pages/laporan.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
</body></html>
