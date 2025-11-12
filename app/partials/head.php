<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../functions/helpers.php';

$pageTitle = $pageTitle ?? APP_NAME;
$pageStyles = $pageStyles ?? [];
?>
<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>" />
  <?php foreach ($pageStyles as $href): ?>
    <?php
    $isExternal = preg_match('~^https?://~', $href) === 1;
    $hrefAttr = $isExternal ? $href : asset($href);
    ?>
    <link rel="stylesheet" href="<?= e($hrefAttr) ?>" />
  <?php endforeach; ?>
</head>