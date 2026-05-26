<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= esc($title ?? APP_NAME) ?></title>
  <meta name="description" content="<?= esc($description ?? 'GYMFIT, tu gimnasio ideal. Entrenamiento personal, clases grupales, musculación y nutrición.') ?>" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/gymfit/public/assets/css/styles.css">
</head>
<body class="<?= esc($bodyClass ?? '') ?>">
