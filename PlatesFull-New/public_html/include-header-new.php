<?php
/**
 * PlatesFull — Shared Header (New Frontend)
 * Pure HTML/CSS/JS version matching the React design.
 */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo isset($pageDescription) ? htmlspecialchars($pageDescription) : 'Platesfull — Book a Personal Chef for Your Next Event. Premium private chef services, curated menus, and personalized dining experiences.'; ?>">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Platesfull — Book a Personal Chef'; ?></title>
    <link rel="icon" href="/assets/img/logo/favicon.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/platesfull-app.css">
    <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="app-layout">
<header class="site-header">
    <div class="site-header-inner">
        <a href="/" class="logo">
            <span class="logo-text">Platesfull</span>
        </a>
        <nav id="main-nav" class="nav">
            <a href="/" class="nav-link">Home</a>
            <a href="/our-chefs" class="nav-link">Our Chefs</a>
            <a href="/our-menus" class="nav-link">Our Menus</a>
            <a href="/customer-enquiry" class="nav-link">Book Now</a>
            <a href="/pricing" class="nav-link">Pricing</a>
            <a href="/faq" class="nav-link">FAQ</a>
            <div class="nav-mobile-actions">
                <?php if (isset($_SESSION['pf-customerDetails'])): ?>
                    <a href="/my-account" class="nav-link">
                        Welcome, <?php echo htmlspecialchars($_SESSION['pf-customerDetails']['customerFirstName']); ?>
                    </a>
                    <a href="/user-login/logout/clear" class="btn btn-primary btn-sm">Logout</a>
                <?php else: ?>
                    <a href="/user-login" class="nav-link">Login</a>
                    <a href="/user-signup" class="btn btn-primary btn-sm">Sign Up</a>
                <?php endif; ?>
            </div>
        </nav>
        <div class="header-actions">
            <?php if (isset($_SESSION['pf-customerDetails'])): ?>
                <a href="/my-account" class="nav-link">
                    Welcome, <?php echo htmlspecialchars($_SESSION['pf-customerDetails']['customerFirstName']); ?>
                </a>
                <a href="/user-login/logout/clear" class="btn btn-primary btn-sm">Logout</a>
            <?php else: ?>
                <a href="/user-login" class="nav-link">Login</a>
                <a href="/user-signup" class="btn btn-primary btn-sm">Sign Up</a>
            <?php endif; ?>
        </div>
        <button type="button" class="header-menu-btn" aria-label="Toggle menu" aria-expanded="false" onclick="toggleMobileMenu()">
            <span class="header-menu-icon"></span>
        </button>
    </div>
</header>
<main class="main-content">
