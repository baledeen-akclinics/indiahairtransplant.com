<?php
/**
 * Blog index — /blog/
 * Post and category data live in blog/_data.php; layout lives in blog/_journal.php.
 */
?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&display=swap">
<link rel="stylesheet" href="<?= base_url('assets/blog-journal.css?v=1') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$j_active  = null;
$j_eyebrow = 'IHT Patient Knowledge Library';
$j_heading = 'Hair Loss &amp; Hair Transplant Blog';
$j_sub     = 'Practical, patient-first articles on hair loss, treatments, hair transplant planning, recovery and cost, written by the IHT Medical Team and medically reviewed by our surgeons.';
include APPPATH . 'Views/blog/_journal.php';
?>
<?= $this->endSection() ?>
