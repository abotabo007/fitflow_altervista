<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

// Redirect se già loggato
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/fitflow_altervista/area_riservata.php');
    exit;
}

$errore  = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $errore = 'Compila tutti i campi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Email non valida.';
    } else {
        // Prepared statement
        $stmt = $conn->prepare("SELECT id, nome, password, ruolo FROM utenti WHERE email = ? AND ruolo = 'utente'");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['utente_id'] = $row['id'];
                $_SESSION['nome']      = $row['nome'];
                $_SESSION['email']     = $email;
                $_SESSION['ruolo']     = $row['ruolo'];
                $redirect = $_GET['redirect'] ?? '/fitflow_altervista/area_riservata.php';
                header('Location: ' . $redirect);
                exit;
            }
        }
        $errore = 'Credenziali non valide.';
        $stmt->close();
    }
}

$pageTitle = 'Accedi';
$active    = '';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <section id="login">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="section-title">Area Riservata</h2>
        <p>Accedi per prenotare i tuoi corsi e gestire il profilo.</p>
      </div>

      <div class="form-box" style="border-top:5px solid var(--accent-color);">
        <?php if ($errore): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($errore) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <div class="mb-3">
            <label for="email" class="form-label fw-500">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="mb-4">
            <label for="password" class="form-label fw-500">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          <button type="submit" class="ff-btn ff-btn-accent w-100">Accedi</button>
          <p class="text-center mt-3" style="font-size:15px;">
            Non hai un account?
            <a href="/fitflow_altervista/registrazione.php" style="color:var(--accent-color);">Registrati qui</a>
          </p>
        </form>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
