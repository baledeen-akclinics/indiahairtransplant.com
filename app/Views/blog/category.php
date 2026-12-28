<?php
/**
 * Blog category — /blog/{category}/
 * Post and category data live in blog/_data.php; layout lives in blog/_journal.php.
 */
$cat   = $iht_categories[$slug];
$total = count(iht_posts_by_category($slug, $iht_posts));
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<?php if ($total === 0): ?>
<!-- Empty category: keep out of the index until it has posts (avoids thin pages competing with service pages) -->
<meta name="robots" content="noindex, follow">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&display=swap">
<link rel="stylesheet" href="<?= base_url('assets/blog-journal.css?v=1') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$j_active  = $slug;
$j_eyebrow = 'IHT Blog Category';
$j_heading = $cat['heading'];
$j_sub     = $cat['subheading'];
include APPPATH . 'Views/blog/_journal.php';
?>
<?= $this->endSection() ?>
