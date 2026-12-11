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

// All converted content pages (slug => app/Views/pages/{slug}.php)
$pages = [
    'about-us',
    'alopecia-areata',
    'anagen-effluvium',
    'androgenetic-alopecia',
    'beard-transplant',
    'body-hair-transplant',
    'causes-of-hair-loss',
    'cicatricial-alopecia',
    'contact-us',
    'dandruff',
    'dr-aman-dua',
    'dr-kapil-dua',
    'eyebrow-hair-transplant',
    'faqs',
    'female-hair-transplant',
    'fue-hair-transplant',
    'fut-hair-transplant',
    'gfc-hair-treatment',
    'gfc-hair-treatment-in-bangalore',
    'gfc-hair-treatment-in-delhi',
    'gfc-hair-treatment-in-ludhiana',
    'hair-loss',
    'hair-loss-assessment',
    'hair-loss-in-men',
    'hair-loss-in-women',
    'hair-transplant',
    'hair-transplant-cost',
    'hair-transplant-cost-calculator',
    'hair-transplant-in-agra',
    'hair-transplant-in-amritsar',
    'hair-transplant-in-bangalore',
    'hair-transplant-in-bathinda',
    'hair-transplant-in-chandigarh',
    'hair-transplant-in-delhi',
    'hair-transplant-in-fazilka',
    'hair-transplant-in-gurgaon',
    'hair-transplant-in-hanumangarh',
    'hair-transplant-in-jaipur',
    'hair-transplant-in-jalandhar',
    'hair-transplant-in-kota',
    'hair-transplant-in-ludhiana',
    'hair-transplant-in-meerut',
    'hair-transplant-in-mohali',
    'hair-transplant-in-morinda',
    'hair-transplant-in-noida',
    'hair-transplant-in-panchkula',
    'hair-transplant-in-patiala',
    'hair-transplant-in-shri-muktsar-sahib',
    'hair-transplant-in-sri-ganganagar',
    'hair-transplant-in-zirakpur',
    'hair-transplant-safety-and-recovery',
    'hair-transplant-side-effects',
    'low-level-laser-therapy',
    'male-hair-transplant',
    'minoxidil-for-hair-loss',
    'moustache-transplant',
    'privacy-policy',
    'prp-hair-treatment',
    'prp-hair-treatment-in-bangalore',
    'prp-hair-treatment-in-delhi',
    'prp-hair-treatment-in-ludhiana',
    'scalp-folliculitis',
    'scalp-psoriasis',
    'seborrheic-dermatitis',
    'sitemap',
    'telogen-effluvium',
    'terms-and-conditions',
    'traction-alopecia',
    'unshaven-hair-transplant',
];

foreach ($pages as $slug) {
    $routes->match(['GET', 'HEAD'], $slug, 'PageController::show/' . $slug);
}
