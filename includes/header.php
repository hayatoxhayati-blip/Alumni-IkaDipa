<?php
$page_title = $page_title ?? 'IKADIPA';
$base = $base ?? '';
$page_description = $page_description ?? ($page_title . ' — IKADIPA, Ikatan Alumni STMIK Dipanegara. Direktori alumni, blog, agenda, pengumuman, galeri, info lowker, dan kabar komunitas alumni.');
$scheme = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$uri = explode('?', $_SERVER['REQUEST_URI'] ?? '/')[0];
$canonical = $scheme . '://' . $host . $uri;
$fonts = 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> | IKADIPA</title>
<meta name="description" content="<?= e($page_description) ?>">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="IKADIPA">
<meta property="og:title" content="<?= e($page_title) ?> | IKADIPA">
<meta property="og:description" content="<?= e($page_description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta name="twitter:card" content="summary">
<link rel="icon" type="image/png" href="<?= e($base) ?>assets/images/logo-ikadipa.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="<?= $fonts ?>">
<link rel="stylesheet" href="<?= $fonts ?>" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="<?= $fonts ?>"></noscript>
<link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css?v=20261206a">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization","name":"IKADIPA - Ikatan Alumni STMIK Dipanegara","url":"<?= e($scheme.'://'.$host.$base) ?>","description":"Komunitas alumni STMIK Dipanegara"}</script>
</head><body>
