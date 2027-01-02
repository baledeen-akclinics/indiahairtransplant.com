<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public pages also answer HEAD requests (link checkers, monitors, social preview bots)
$routes->match(['GET', 'HEAD'], '/', 'HomeController::index');

// Lead form endpoint (legacy: /form-handler.php)
$routes->post('form-handler', 'FormController::handle');
$routes->options('form-handler', 'FormController::handle');

$routes->get('procedure-categories', 'ContactController::procedureCategories');
$routes->post('contact-submit', 'PopupFormController::submit');
$routes->options('contact-submit', 'PopupFormController::submit');
$routes->post('contact-form-submit', 'ContactController::submit');
$routes->match(['GET', 'HEAD'], 'blog', 'BlogController::index');
$routes->match(['GET', 'HEAD'], 'blog/', 'BlogController::index');
$routes->match(['GET', 'HEAD'], 'blog-sitemap.xml', 'BlogController::sitemap');
$routes->match(['GET', 'HEAD'], 'blog/(:segment)', 'BlogController::resolve/$1');
$routes->match(['GET', 'HEAD'], 'blog/(:segment)/', 'BlogController::resolve/$1');

// All converted content pages are listed in app/Config/SitePages.php
// (slug => app/Views/pages/{slug}.php); sitemap.xml is built from the same list
$routes->match(['GET', 'HEAD'], 'sitemap.xml', 'SitemapController::index');

$pages = \Config\SitePages::$pages;

foreach ($pages as $slug) {
    $routes->match(['GET', 'HEAD'], $slug, 'PageController::show/' . $slug);
}
