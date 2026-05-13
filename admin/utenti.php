<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireAdmin();

$pageTitle = 'Gestione Utenti';
$active    = 'utenti';
$msg = $err = '';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id     = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

// DELETE
if ($action === 'delete' && $id) {
    if ($id === (int)$_SESSION['utente_id']) {
        $err = 'Non puoi eliminare te stesso.';
    } else {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("DELETE FROM utenti WHERE id=? AND ruolo='utente'");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $conn->commit();
            $msg = 'Utente eliminato.';
        } catch (Exception $e) { $conn->rollback(); $err = $e->getMessage(); }
    }
}

// SAVE (add/edit)
if ($action === 'save') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$nome || !$email) { $err = 'Nome ed email sono obbligatori.'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $err = 'Email non valida.'; }
    else {
        $conn->begin_transaction();
        try {
            if ($id) {
                if ($password) {
                    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password))
                        throw new Exception('Password non valida.');
                    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost'=>12]);
                    $stmt = $conn->prepare("UPDATE utenti SET nome=?,email=?,password=? WHERE id=? AND ruolo='utente'");
                    $stmt->bind_param('sssi', $nome,$email,$hash,$id);
                } else {
                    $stmt = $conn->prepare("UPDATE utenti SET nome=?,email=? WHERE id=? AND ruolo='utente'");
                    $stmt->bind_param('ssi', $nome,$email,$id);
                }
            } else {
                if (!$password) throw new Exception('Password obbligatoria per nuovo utente.');
                if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password))
                    throw new Exception('Password non valida.');
                $hash = password_hash($password, PASSWORD_BCRYPT, ['cost'=>12]);
                $stmt = $conn->prepare("INSERT INTO utenti (nome,email,password,ruolo) VALUES (?,?,?,'utente')");
                $stmt->bind_param('sss', $nome,$email,$hash);
            }
            $stmt->execute();
            $conn->commit();
            $msg = $id ? 'Utente aggiornato.' : 'Utente inserito.';
            $id = 0;
        } catch (Exception $e) { $conn->rollback(); $err = $e->getMessage(); }
    }
}

$editing = null;
if ($id && $action === 'edit') {
    $stmt = $conn->prepare("SELECT * FROM utenti WHERE id=? AND ruolo='utente'");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$utenti = $conn->query("SELECT u.*, COUNT(a.id) AS tot_acquisti
    FROM utenti u LEFT JOIN acquisti a ON u.id=a.utente_id
    WHERE u.ruolo='utente' GROUP BY u.id ORDER BY u.creato_il DESC")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
  <h5 class="mb-3" style="color:var(--primary);"><?= $editing ? 'Modifica Utente' : 'Aggiungi Utente' ?></h5>
  <form method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editing['id'] ?? 0 ?>">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-semibold">Nome Completo *</label>
        <input type="text" name="nome" class="form-control" required
               value="<?= htmlspecialchars($editing['nome'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold">Email *</label>
        <input type="email" name="email" class="form-control" required
               value="<?= htmlspecialchars($editing['email'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold">Password <?= $editing ? '<small class="text-muted">(vuoto=invariata)</small>' : '*' ?></label>
        <input type="password" name="password" class="form-control">
      </div>
      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-ff px-4"><?= $editing ? 'Aggiorna' : 'Inserisci' ?></button>
        <?php if ($editing): ?>
          <a href="/admin/utenti.php" class="btn btn-secondary">Annulla</a>
        <?php endif; ?>
      </div>
    </div>
  </form>
</div>

<div class="bg-white rounded-3 shadow-sm p-4">
  <h5 class="mb-3" style="color:var(--primary);">Tutti gli Utenti</h5>
  <div class="table-responsive">
    <table class="table table-fitflow table-hover align-middle">
      <thead><tr><th>#</th><th>Nome</th><th>Email</th><th>Registrato il</th><th>Acquisti</th><th>Azioni</th></tr></thead>
      <tbody>
        <?php foreach ($utenti as $u): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['nome']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= date('d/m/Y', strtotime($u['creato_il'])) ?></td>
          <td><span class="badge bg-secondary"><?= $u['tot_acquisti'] ?></span></td>
          <td class="d-flex gap-1">
            <a href="?action=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-ff">✏️</a>
            <form method="POST" onsubmit="return confirm('Eliminare utente?')">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $u['id'] ?>">
              <button class="btn btn-sm btn-danger">🗑️</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
