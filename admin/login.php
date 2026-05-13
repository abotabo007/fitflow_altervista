<?php
// admin/login.php  —  pagina ESTERNA al sito, solo per admin
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if (isAdmin()) { header('Location: ' . BASE_URL . '/fitflow_altervista/admin/dashboard.php'); exit; }

$errore = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $errore = 'Compila tutti i campi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Email non valida.';
    } else {
        $stmt = $conn->prepare("SELECT id, nome, password FROM utenti WHERE email=? AND ruolo='admin'");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['utente_id'] = $row['id'];
                $_SESSION['nome']      = $row['nome'];
                $_SESSION['email']     = $email;
                $_SESSION['ruolo']     = 'admin';
                header('Location: ' . BASE_URL . '/fitflow_altervista/admin/dashboard.php');
                exit;
            }
        }
        $errore = 'Credenziali non valide.';
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | FitFlow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --primary:#2e7d32; --accent:#ff9800; }
    body { background:#f4f4f4; display:flex; align-items:center; justify-content:center; min-height:100vh; }
    .admin-box { background:#fff; border-radius:8px; box-shadow:0 4px 20px rgba(0,0,0,.12);
                 padding:40px; width:100%; max-width:420px; border-top:6px solid var(--primary); }
    .admin-logo { font-size:22px; font-weight:700; color:var(--primary); }
    .btn-admin { background:var(--primary); color:#fff; border:none; width:100%;
                 padding:12px; border-radius:8px; font-size:16px; }
    .btn-admin:hover { background:#388e3c; }
    .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 .2rem rgba(46,125,50,.25); }
  </style>
</head>
<body>
  <div class="admin-box">
    <div class="text-center mb-4">
      <div class="admin-logo"> FitFlow Admin</div>
      <p class="text-muted small mt-1">Pannello di Amministrazione</p>
    </div>

    <?php if ($errore): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($errore) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Email Admin</label>
        <input type="email" class="form-control" name="email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <button type="submit" class="btn-admin">Accedi al Pannello</button>
    </form>

    <p class="text-center mt-3 small">
      <a href="/fitflow_altervista/index.php" style="color:var(--primary);">← Torna al sito</a>
    </p>
  </div>
</body>
</html>
