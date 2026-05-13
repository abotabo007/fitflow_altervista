<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireLogin();

$userId  = $_SESSION['utente_id'];
$errore  = '';
$success = '';

// Modifica dati utente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$nome || !$email) {
        $errore = 'Nome ed email sono obbligatori.';
    } elseif (!preg_match('/^[A-Z][a-z]+(?:\s[A-Z][a-z]+)+$/', $nome)) {
        $errore = 'Formato nome non valido.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Email non valida.';
    } else {
        $conn->begin_transaction();
        try {
            if ($password) {
                if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password)) {
                    throw new Exception('Password non valida.');
                }
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                $stmt = $conn->prepare("UPDATE utenti SET nome=?, email=?, password=? WHERE id=?");
                $stmt->bind_param('sssi', $nome, $email, $hash, $userId);
            } else {
                $stmt = $conn->prepare("UPDATE utenti SET nome=?, email=? WHERE id=?");
                $stmt->bind_param('ssi', $nome, $email, $userId);
            }
            $stmt->execute();
            $conn->commit();
            $_SESSION['nome']  = $nome;
            $_SESSION['email'] = $email;
            $success = 'Profilo aggiornato con successo!';
            $stmt->close();
        } catch (Exception $e) {
            $conn->rollback();
            $errore = $e->getMessage();
        }
    }
}

// Dati utente aggiornati
$stmt = $conn->prepare("SELECT nome, email FROM utenti WHERE id=?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$utente = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Acquisti dell'utente
$stmt = $conn->prepare(
    "SELECT a.id, a.acquistato_il, a.quantita, p.nome, p.prezzo, p.immagine_url, p.istruttore
     FROM acquisti a JOIN prodotti p ON a.prodotto_id = p.id
     WHERE a.utente_id = ?
     ORDER BY a.acquistato_il DESC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$acquisti = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pageTitle = 'La mia Area';
$active    = 'area_riservata';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/navbar.php';
?>

<main>
  <section>
    <div class="container">
      <!-- Intestazione profilo -->
      <div class="profile-header mb-4">
        <h2 class="mb-1">👤 Ciao, <?= htmlspecialchars($utente['nome']) ?>!</h2>
        <p class="mb-0 opacity-75"><?= htmlspecialchars($utente['email']) ?></p>
      </div>

      <?php if ($errore): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($errore) ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <div class="row g-4">
        <!-- Colonna sinistra: modifica profilo -->
        <div class="col-lg-4">
          <div class="form-box h-100" style="border-top:5px solid var(--primary-color);max-width:100%;">
            <h5 class="mb-4" style="color:var(--primary-color);">Modifica Profilo</h5>
            <form method="POST">
              <input type="hidden" name="action" value="update_profile">
              <div class="mb-3">
                <label class="form-label fw-semibold">Nome Completo</label>
                <input type="text" class="form-control" name="nome"
                       value="<?= htmlspecialchars($utente['nome']) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" name="email"
                       value="<?= htmlspecialchars($utente['email']) ?>" required>
              </div>
              <div class="mb-4">
                <label class="form-label fw-semibold">Nuova Password <small class="text-muted">(lascia vuoto per non cambiare)</small></label>
                <input type="password" class="form-control" name="password">
              </div>
              <button type="submit" class="ff-btn w-100">Salva Modifiche</button>
            </form>
          </div>
        </div>

        <!-- Colonna destra: corsi acquistati -->
        <div class="col-lg-8">
          <h4 style="color:var(--primary-color);" class="mb-3">📋 I Miei Corsi Acquistati</h4>
          <?php if (empty($acquisti)): ?>
            <div class="alert alert-fitflow">
              Non hai ancora acquistato nessun corso.
              <a href="/fitflow_altervista/servizi.php">Scopri i nostri corsi →</a>
            </div>
          <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 g-3">
              <?php foreach ($acquisti as $a): ?>
              <div class="col">
                <div class="ff-card card">
                  <div class="card-body d-flex gap-3 align-items-start">
                    <img src="<?= htmlspecialchars($a['immagine_url']) ?>"
                         class="cart-item-img" alt="<?= htmlspecialchars($a['nome']) ?>">
                    <div>
                      <h6 class="mb-1"><?= htmlspecialchars($a['nome']) ?></h6>
                      <p class="small text-muted mb-1">👤 <?= htmlspecialchars($a['istruttore']) ?></p>
                      <p class="small text-muted mb-1">Quantità: <?= (int)$a['quantita'] ?></p>
                      <p class="small text-muted mb-0">
                        🗓 <?= date('d/m/Y H:i', strtotime($a['acquistato_il'])) ?>
                      </p>
                      <div class="ff-price mt-1">€ <?= number_format($a['prezzo'], 2, ',', '.') ?></div>
                    </div>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
