<?php
/*
Plugin Name: AB course pages
Description: Serves static course landing pages under /digital-marketing-training/ (added 27 Dec 2026).
*/
add_action('template_redirect', function () {
    $path = strtolower(rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'));
    $pages = array(
        '/digital-marketing-training/introduction-to-digital-marketing' => 'course-introduction-to-digital-marketing.html',
    );
    if (!isset($pages[$path])) return;
    $file = WP_CONTENT_DIR . '/ab-pages/' . $pages[$path];
    if (!is_readable($file)) return;
    global $wp_query;
    if ($wp_query) { $wp_query->is_404 = false; }
    status_header(200);
    nocache_headers();
    header('Content-Type: text/html; charset=utf-8');
    readfile($file);
    exit;
}, 0);
