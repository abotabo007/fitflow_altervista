<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

if (isLoggedIn()) { header('Location: ' . BASE_URL . '/fitflow_altervista/area_riservata.php'); exit; }

$errore  = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    // Validazione server-side
    if (!$nome || !$email || !$password || !$confirm) {
        $errore = 'Compila tutti i campi.';
    } elseif (!preg_match('/^[A-Z][a-z]+(?:\s[A-Z][a-z]+)+$/', $nome)) {
        $errore = 'Nome non valido. Usa formato: Nome Cognome (iniziali maiuscole).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Email non valida.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password)) {
        $errore = 'La password deve avere almeno 8 caratteri, una maiuscola, una minuscola, un numero e un carattere speciale.';
    } elseif ($password !== $confirm) {
        $errore = 'Le password non coincidono.';
    } else {
        // Check email duplicata
        $stmt = $conn->prepare("SELECT id FROM utenti WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errore = 'Email già registrata.';
        } else {
            $stmt->close();
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $conn->prepare("INSERT INTO utenti (nome, email, password, ruolo) VALUES (?, ?, ?, 'utente')");
            $stmt->bind_param('sss', $nome, $email, $hash);
            if ($stmt->execute()) {
                $success = 'Registrazione completata! Ora puoi <a href="/fitflow_altervista/login.php">accedere</a>.';
            } else {
                $errore = 'Errore durante la registrazione. Riprova.';
            }
        }
        $stmt->close();
    }
}

$pageTitle = 'Registrazione';
$active    = '';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <section id="register">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="section-title">Crea un Account</h2>
        <p>Unisciti alla community di FitFlow.</p>
      </div>

      <div class="form-box" style="border-top:5px solid var(--primary-color);">
        <?php if ($errore): ?>
          <div class="alert alert-danger"><?= $errore ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" novalidate>
          <div class="mb-3">
            <label class="form-label fw-semibold">Nome Completo</label>
            <input type="text" class="form-control" name="nome" placeholder="Mario Rossi"
                   value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" class="form-control" name="email" placeholder="esempio@email.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control" name="password" required>
            <div class="form-text">Min. 8 caratteri, 1 maiuscola, 1 numero, 1 speciale (@$!%*?&)</div>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold">Conferma Password</label>
            <input type="password" class="form-control" name="confirm" required>
          </div>
          <button type="submit" class="ff-btn w-100">Registrati</button>
          <p class="text-center mt-3 small">
            Hai già un account? <a href="/fitflow_altervista/login.php" style="color:var(--primary-color);">Accedi qui</a>
          </p>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
