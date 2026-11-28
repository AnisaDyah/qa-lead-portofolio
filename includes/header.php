<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="QA Lead portfolio — experience, projects, quality management, technical skills, and documentation.">
  <title><?= e($pageTitle) ?> · QA Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/v4.css">
  <link rel="stylesheet" href="assets/css/style.css">
<?php if (($page ?? '') === 'experience'): ?>
    <link rel="stylesheet" href="assets/css/experience-timeline.css">
<?php endif; ?>
<?php if (($page ?? '') === 'documentation'): ?>
    <link rel="stylesheet" href="assets/css/documentation.css">
<?php endif; ?>
<?php if (($page ?? '') === 'contact'): ?>
    <link rel="stylesheet" href="assets/css/contact.css">
<?php endif; ?>
<?php if (($page ?? '') === 'guestbook'): ?>
    <link rel="stylesheet" href="assets/css/guestbook.css">
<?php endif; ?>
</head>
<body>
<div class="site-frame">
