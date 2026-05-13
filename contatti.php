<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
$pageTitle = 'Contatti';
$active    = 'contatti';
$success   = '';
$errore    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome    = trim($_POST['nome']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $msg_txt = trim($_POST['message'] ?? '');
    if (!$nome || !$email || !$msg_txt) {
        $errore = 'Compila tutti i campi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Email non valida.';
    } else {
        // Qui si potrebbe salvare sul DB o inviare email
        $success = 'Messaggio inviato! Ti risponderemo al più presto.';
    }
}

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <section id="contatti">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Contatti</h2>
        <p>Scrivici, saremo felici di rispondere.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-5">
          <h4 style="color:var(--primary-color);">Trovaci qui</h4>
          <p>📍 Via della Meditazione 12, 20100 Milano</p>
          <p>📞 +39 02 1234 5678</p>
          <p>✉️ info@fitflow.it</p>
          <p>🕐 Lun–Ven: 07:00–21:00 | Sab: 09:00–17:00</p>
        </div>
        <div class="col-md-7">
          <div class="form-box" style="border-top:5px solid var(--primary-color);max-width:100%;">
            <?php if ($errore): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($errore) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
              <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <form method="POST">
              <div class="mb-3">
                <label class="form-label fw-semibold">Nome</label>
                <input type="text" name="nome" class="form-control"
                       value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
              </div>
              <div class="mb-4">
                <label class="form-label fw-semibold">Messaggio</label>
                <textarea name="message" class="form-control" rows="4" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
              </div>
              <button type="submit" class="ff-btn w-100">Invia Messaggio</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
