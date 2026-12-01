<?php
$pageTitle = $pageTitle ?? 'Road To Success (RTS) — Scientific Career Assessment & Personalised Career Mapping';
$pageDescription = $pageDescription ?? 'Road to Success (RTS) — Education & Career Services. Empowering Aspirations. Creating Pathways. Shaping Futures through Scientific Career Assessment & Personalised Career Mapping.';
$pageKeywords = '';
$pageSchemaJson = '';
$pageOgImage = '';

if (function_exists('getPageSeo')) {
    $currentFile = basename((string)($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
    $seoRow = getPageSeo($currentFile);
    if ($seoRow) {
        if (trim((string)($seoRow['meta_title'] ?? '')) !== '') {
            $pageTitle = (string)$seoRow['meta_title'];
        }
        if (trim((string)($seoRow['meta_description'] ?? '')) !== '') {
            $pageDescription = (string)$seoRow['meta_description'];
        }
        $pageKeywords = trim((string)($seoRow['primary_keyword'] ?? ''));
        $pageSchemaJson = trim((string)($seoRow['schema_json'] ?? ''));
        $pageOgImage = trim((string)($seoRow['image_url'] ?? ''));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
  <?php if ($pageKeywords !== ''): ?>
    <meta name="keywords" content="<?= htmlspecialchars($pageKeywords, ENT_QUOTES, 'UTF-8') ?>">
  <?php endif; ?>
  <?php if ($pageOgImage !== ''): ?>
    <meta property="og:image" content="<?= htmlspecialchars($pageOgImage, ENT_QUOTES, 'UTF-8') ?>">
  <?php endif; ?>
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" type="image/png" sizes="64x64" href="assets/images/favicon.png">
  <link rel="shortcut icon" type="image/png" href="assets/images/favicon.png">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
  <?php if ($pageSchemaJson !== ''): ?>
    <script type="application/ld+json"><?= $pageSchemaJson ?></script>
  <?php endif; ?>
</head>
<body>
