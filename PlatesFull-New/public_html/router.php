<?php
/**
 * PlatesFull — Local Development Router
 * 
 * Usage: php -S localhost:8080 router.php
 * 
 * This script mimics the .htaccess rewrite rules so clean URLs
 * (e.g. /our-chefs, /faq) work with PHP's built-in dev server.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');

// If the URI points to an existing file, serve it directly
// (CSS, JS, images, direct .php access, etc.)
if ($uri !== '' && $uri !== '/' && file_exists(__DIR__ . $uri)) {
    // Let PHP serve static files with correct MIME types
    $ext = pathinfo($uri, PATHINFO_EXTENSION);
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'webp' => 'image/webp',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
        'eot'  => 'application/vnd.ms-fontobject',
        'json' => 'application/json',
        'xml'  => 'application/xml',
        'pdf'  => 'application/pdf',
        'mp4'  => 'video/mp4',
    ];

    if ($ext === 'php') {
        // PHP files are executed, not served as static
        return false;
    }

    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
        readfile(__DIR__ . $uri);
        return true;
    }

    // For other file types, let PHP's built-in server handle it
    return false;
}

// ── Clean URL Rewrites (mirrors .htaccess) ───────────────────

// Homepage
if ($uri === '' || $uri === '/' || $uri === '/index') {
    require __DIR__ . '/index.php';
    return true;
}

// Simple page rewrites (no parameters)
$simpleRewrites = [
    '/our-chefs'            => 'our-chefs.php',
    '/our-menus'            => 'our-menus.php',
    '/faq'                  => 'faq.php',
    '/pricing'              => 'pricing.php',
    '/privacy'              => 'privacy.php',
    '/terms'                => 'terms.php',
    '/our-story'            => 'our-story.php',
    '/user-signup'          => 'user-signup.php',
    '/user-login'           => 'user-login.php',
    '/user-forgot-password' => 'user-forgot-password.php',
    '/user-reset-password'  => 'user-reset-password.php',
    '/verify-email'         => 'verify-email.php',
    '/my-account'           => 'my-account.php',
    '/my-booking-details'   => 'my-booking-details.php',
    '/my-order-details'     => 'my-order-details.php',
    '/chef-signup'          => 'chef-signup.php',
    '/chef-register'        => 'chef-register.php',
    '/customer-enquiry'     => 'customer-enquiry.php',
    '/party-helper'         => 'party-helper.php',
    '/blog'                 => 'blog.php',
    '/profile'              => 'profile.php',
    '/course-menu'          => 'course-menu.php',
    '/set-menu'             => 'set-menu.php',
    '/party-menu'           => 'party-menu.php',
    '/event-booking'        => 'event-booking.php',
    '/chef-booking'         => 'chef-booking.php',
    '/find-my-local-chefs'  => 'find-my-local-chefs.php',
];

if (isset($simpleRewrites[$uri])) {
    $target = __DIR__ . '/' . $simpleRewrites[$uri];
    if (file_exists($target)) {
        require $target;
        return true;
    }
}

// ── Parameterised rewrites ───────────────────────────────────

// Profile: /profile/{chefname}/{chefuid} or /profile/{chefname}/{chefuid}/{msg}
if (preg_match('#^/profile/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)(?:/([a-zA-Z0-9-]+))?$#', $uri, $m)) {
    $_GET['chefname'] = $m[1];
    $_GET['chefuid']  = $m[2];
    if (isset($m[3])) $_GET['msg'] = $m[3];
    require __DIR__ . '/profile.php';
    return true;
}

// Our Chefs with cuisine filter: /our-chefs/{cuisinename}/{cuisineid}
if (preg_match('#^/our-chefs/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['cuisinename'] = $m[1];
    $_GET['cuisineid']   = $m[2];
    require __DIR__ . '/our-chefs.php';
    return true;
}

// Our Menus with cuisine filter: /our-menus/{cuisinename}/{cuisineid}
if (preg_match('#^/our-menus/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['cuisinename'] = $m[1];
    $_GET['cuisineid']   = $m[2];
    require __DIR__ . '/our-menus.php';
    return true;
}

// Customer enquiry with message: /customer-enquiry/{msg}
if (preg_match('#^/customer-enquiry/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['msg'] = $m[1];
    require __DIR__ . '/customer-enquiry.php';
    return true;
}

// User login with params: /user-login/{msg} or /user-login/{action}/{clear}
if (preg_match('#^/user-login/([a-zA-Z0-9-]+)/([a-zA-Z&0-9-]+)$#', $uri, $m)) {
    $_GET['action'] = $m[1]; $_GET['clear'] = $m[2];
    require __DIR__ . '/user-login.php';
    return true;
}
if (preg_match('#^/user-login/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['msg'] = $m[1];
    require __DIR__ . '/user-login.php';
    return true;
}

// User signup with message
if (preg_match('#^/user-signup/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['msg'] = $m[1];
    require __DIR__ . '/user-signup.php';
    return true;
}

// Course menu: /course-menu/{chefname}/{menuname}/{menuid}/{msg?}
if (preg_match('#^/course-menu/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)(?:/([a-zA-Z0-9-]+))?$#', $uri, $m)) {
    $_GET['chefname'] = $m[1]; $_GET['menuname'] = $m[2]; $_GET['menuid'] = $m[3];
    if (isset($m[4])) $_GET['msg'] = $m[4];
    require __DIR__ . '/course-menu.php';
    return true;
}

// Set menu: /set-menu/{chefname}/{chefuid}/{msg?}
if (preg_match('#^/set-menu/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)(?:/([a-zA-Z0-9-]+))?$#', $uri, $m)) {
    $_GET['chefname'] = $m[1]; $_GET['chefuid'] = $m[2];
    if (isset($m[3])) $_GET['msg'] = $m[3];
    require __DIR__ . '/set-menu.php';
    return true;
}

// Party menu: /party-menu/{chefname}/{partymenuname}/{chefuid}/{menuid}
if (preg_match('#^/party-menu/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['chefname'] = $m[1]; $_GET['partymenuname'] = $m[2];
    $_GET['chefuid'] = $m[3]; $_GET['menuid'] = $m[4];
    require __DIR__ . '/party-menu.php';
    return true;
}

// Personal chef by city: /personal-chef/{city}
if (preg_match('#^/personal-chef/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['city'] = $m[1];
    require __DIR__ . '/personal-chef.php';
    return true;
}

// Private chef by city: /private-chef/{city}
if (preg_match('#^/private-chef/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['city'] = $m[1];
    require __DIR__ . '/private-chef.php';
    return true;
}

// My account with params
if (preg_match('#^/my-account/([a-zA-Z0-9-]+)(?:/([a-zA-Z0-9-]+))?$#', $uri, $m)) {
    $_GET['msg'] = $m[1];
    if (isset($m[2])) $_GET['brequid'] = $m[2];
    require __DIR__ . '/my-account.php';
    return true;
}

// Booking confirmation: /booking-confirmation/{buid}/{msg?}
if (preg_match('#^/booking-confirmation/([a-zA-Z0-9-]+)(?:/([a-zA-Z0-9-]+))?$#', $uri, $m)) {
    $_GET['buid'] = $m[1];
    if (isset($m[2])) $_GET['msg'] = $m[2];
    require __DIR__ . '/booking-confirmation.php';
    return true;
}

// Blog article: /article/{btitle}/{bloguid}
if (preg_match('#^/article/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['btitle'] = $m[1]; $_GET['bloguid'] = $m[2];
    require __DIR__ . '/article.php';
    return true;
}

// Blog category: /blog/{blogcategoryname}/{blogcategoryid}
if (preg_match('#^/blog/([a-zA-Z0-9-]+)/([a-zA-Z0-9-]+)$#', $uri, $m)) {
    $_GET['blogcategoryname'] = $m[1]; $_GET['blogcategoryid'] = $m[2];
    require __DIR__ . '/blog.php';
    return true;
}

// API routes — pass through to PHP files
if (preg_match('#^/api/(.+\.php)#', $uri, $m)) {
    $apiFile = __DIR__ . '/api/' . $m[1];
    if (file_exists($apiFile)) {
        require $apiFile;
        return true;
    }
}

// ── Fallback: 404 ────────────────────────────────────────────
http_response_code(404);
echo '<!DOCTYPE html><html><head><title>404 Not Found</title>';
echo '<link rel="stylesheet" href="/css/platesfull-app.css">';
echo '<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">';
echo '</head><body style="background:var(--color-bg,#faf8f5);font-family:DM Sans,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0">';
echo '<div style="text-align:center;padding:2rem">';
echo '<h1 style="font-family:Playfair Display,serif;font-size:4rem;color:#2d2926;margin:0">404</h1>';
echo '<p style="color:#7a736e;font-size:1.1rem;margin:1rem 0 2rem">The page you\'re looking for doesn\'t exist.</p>';
echo '<a href="/" style="color:#c45c3e;font-weight:600;text-decoration:none">← Back to Home</a>';
echo '</div></body></html>';
return true;
