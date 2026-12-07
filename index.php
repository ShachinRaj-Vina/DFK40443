<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
$flash  = $_SESSION['flash'] ?? '';
$kaedah = $_SESSION['kaedah'] ?? '';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['flash']);

function e($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }

// Ambil data yang telah disimpan
$data = null;
if ($kaedah === 'session') {
    $data = $_SESSION['data'] ?? null;
} elseif ($kaedah === 'cookies') {
    $data = isset($_COOKIE['data']) ? json_decode($_COOKIE['data'], true) : null;
} elseif ($kaedah === 'mysql') {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=permohonan_db;charset=utf8mb4", "root", "");
        $data = $pdo->query("SELECT * FROM permohonan ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) { $data = null; }
}

function err($errors, $k) {
    return isset($errors[$k]) ? '<div class="invalid-feedback d-block">'.e($errors[$k]).'</div>' : '';
}
function cls($errors, $k) { return isset($errors[$k]) ? ' is-invalid' : ''; }
?>
<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Borang Permohonan Wakil Pelajar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
<div class="row justify-content-center">
<div class="col-12 col-md-8 col-lg-6">

  <form action="proses.php" method="post" novalidate>

    <!-- Butang di atas -->
    <div class="text-end mb-3">
      <button type="submit" name="kaedah" value="session" class="btn btn-primary">Session</button>
      <button type="submit" name="kaedah" value="cookies" class="btn btn-warning">Cookies</button>
      <button type="submit" name="kaedah" value="mysql"   class="btn btn-success">MySQL</button>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white text-center py-3">
        <h3 class="mb-0">Borang Permohonan Wakil Pelajar</h3>
      </div>

      <div class="card-body">
        <?php if ($flash): ?>
          <div class="alert alert-success"><?= e($flash) ?></div>
        <?php endif; ?>

        <div class="mb-3">
          <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
          <input type="text" id="nama" name="nama" class="form-control<?= cls($errors,'nama') ?>" value="<?= e($old['nama'] ?? '') ?>">
          <?= err($errors,'nama') ?>
        </div>

        <div class="mb-3">
          <label for="telefon" class="form-label">No. Telefon <span class="text-danger">*</span></label>
          <input type="text" id="telefon" name="telefon" placeholder="cth: 012-3456789" class="form-control<?= cls($errors,'telefon') ?>" value="<?= e($old['telefon'] ?? '') ?>">
          <?= err($errors,'telefon') ?>
        </div>

        <div class="mb-3">
          <label for="emel" class="form-label">Emel <span class="text-danger">*</span></label>
          <input type="text" id="emel" name="emel" class="form-control<?= cls($errors,'emel') ?>" value="<?= e($old['emel'] ?? '') ?>">
          <?= err($errors,'emel') ?>
        </div>

        <button type="submit" class="btn btn-dark w-100 mt-2">Hantar</button>

        <hr>
        <div class="small text-muted">
          <div><b>Session:</b> data hilang selepas tutup browser</div>
          <div><b>Cookies:</b> data hilang selepas tamat tempoh</div>
          <div><b>MySQL:</b> data kekal</div>
        </div>
      </div>
    </div>
  </form>

  <?php if ($data): ?>
  <div class="card shadow-sm mt-4">
    <div class="card-header bg-primary text-white">Data Disimpan (<?= e(strtoupper($kaedah)) ?>)</div>
    <div class="card-body p-0">
      <table class="table mb-0">
        <tr><th class="w-25">Nama</th><td><?= e($data['nama']) ?></td></tr>
        <tr><th>No. Telefon</th><td><?= e($data['telefon']) ?></td></tr>
        <tr><th>Emel</th><td><?= e($data['emel']) ?></td></tr>
      </table>
    </div>
  </div>
  <?php endif; ?>

</div>
</div>
</div>
</body>
</html>