<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireAdmin();

$pageTitle = 'Gestione Prodotti';
$active    = 'prodotti';
$msg = $err = '';

/* ---- CRUD ACTIONS ---- */
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$id     = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

// DELETE
if ($action === 'delete' && $id) {
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("DELETE FROM prodotti WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $conn->commit();
        $msg = 'Prodotto eliminato.';
    } catch (Exception $e) { $conn->rollback(); $err = 'Errore: ' . $e->getMessage(); }
}

// TOGGLE DISPONIBILITA
if ($action === 'toggle' && $id) {
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("UPDATE prodotti SET disponibile = 1 - disponibile WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $conn->commit();
        $msg = 'Disponibilità aggiornata.';
    } catch (Exception $e) { $conn->rollback(); $err = 'Errore: ' . $e->getMessage(); }
}

// INSERT / UPDATE
if ($action === 'save') {
    $nome        = trim($_POST['nome']        ?? '');
    $descrizione = trim($_POST['descrizione'] ?? '');
    $prezzo      = str_replace(',', '.', $_POST['prezzo'] ?? '0');
    $istruttore  = trim($_POST['istruttore']  ?? '');
    $orari       = trim($_POST['orari']       ?? '');
    $intensita   = $_POST['intensita']        ?? 'media';
    $img         = trim($_POST['immagine_url'] ?? '');
    $disponibile = isset($_POST['disponibile']) ? 1 : 0;

    if (!$nome || !$prezzo) {
        $err = 'Nome e prezzo sono obbligatori.';
    } elseif (!in_array($intensita, ['bassa','media','alta'])) {
        $err = 'Intensità non valida.';
    } else {
        $conn->begin_transaction();
        try {
            if ($id) {
                $stmt = $conn->prepare(
                    "UPDATE prodotti SET nome=?,descrizione=?,prezzo=?,istruttore=?,orari=?,
                     intensita=?,immagine_url=?,disponibile=? WHERE id=?"
                );
                $stmt->bind_param('ssdssssi i', $nome,$descrizione,$prezzo,$istruttore,$orari,$intensita,$img,$disponibile,$id);
                // fix bind
                $stmt->bind_param('ssdssssii', $nome,$descrizione,$prezzo,$istruttore,$orari,$intensita,$img,$disponibile,$id);
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO prodotti (nome,descrizione,prezzo,istruttore,orari,intensita,immagine_url,disponibile)
                     VALUES (?,?,?,?,?,?,?,?)"
                );
                $stmt->bind_param('ssdssssi', $nome,$descrizione,$prezzo,$istruttore,$orari,$intensita,$img,$disponibile);
            }
            $stmt->execute();
            $conn->commit();
            $msg = $id ? 'Prodotto aggiornato.' : 'Prodotto inserito.';
            $id = 0; // reset form
        } catch (Exception $e) { $conn->rollback(); $err = 'Errore: ' . $e->getMessage(); }
    }
}

// Carica prodotto da modificare
$editing = null;
if ($id && $action === 'edit') {
    $stmt = $conn->prepare("SELECT * FROM prodotti WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Lista prodotti
$prodotti = $conn->query("SELECT * FROM prodotti ORDER BY id")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/admin_header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<!-- Form inserimento / modifica -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
  <h5 class="mb-3" style="color:var(--primary);"><?= $editing ? 'Modifica Prodotto' : 'Aggiungi Prodotto' ?></h5>
  <form method="POST">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= $editing['id'] ?? 0 ?>">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold">Nome *</label>
        <input type="text" name="nome" class="form-control" required
               value="<?= htmlspecialchars($editing['nome'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Prezzo (€) *</label>
        <input type="number" name="prezzo" class="form-control" step="0.01" min="0" required
               value="<?= htmlspecialchars($editing['prezzo'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Intensità</label>
        <select name="intensita" class="form-select">
          <?php foreach(['bassa','media','alta'] as $i): ?>
          <option value="<?= $i ?>" <?= ($editing['intensita'] ?? 'media') === $i ? 'selected':'' ?>><?= ucfirst($i) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold">Istruttore</label>
        <input type="text" name="istruttore" class="form-control"
               value="<?= htmlspecialchars($editing['istruttore'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold">Orari</label>
        <input type="text" name="orari" class="form-control"
               value="<?= htmlspecialchars($editing['orari'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold">URL Immagine</label>
        <input type="url" name="immagine_url" class="form-control"
               value="<?= htmlspecialchars($editing['immagine_url'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label fw-semibold">Descrizione</label>
        <textarea name="descrizione" class="form-control" rows="3"><?= htmlspecialchars($editing['descrizione'] ?? '') ?></textarea>
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="disponibile" id="disp"
                 <?= ($editing['disponibile'] ?? 1) ? 'checked':'' ?>>
          <label class="form-check-label" for="disp">Disponibile</label>
        </div>
      </div>
      <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-ff px-4"><?= $editing ? 'Aggiorna' : 'Inserisci' ?></button>
        <?php if ($editing): ?>
          <a href="/fitflow_altervista/admin/prodotti.php" class="btn btn-secondary">Annulla</a>
        <?php endif; ?>
      </div>
    </div>
  </form>
</div>

<!-- Lista prodotti -->
<div class="bg-white rounded-3 shadow-sm p-4">
  <h5 class="mb-3" style="color:var(--primary);">Tutti i Prodotti</h5>
  <div class="table-responsive">
    <table class="table table-fitflow table-hover align-middle">
      <thead><tr><th>#</th><th>Nome</th><th>Prezzo</th><th>Istruttore</th><th>Intensità</th><th>Disp.</th><th>Azioni</th></tr></thead>
      <tbody>
        <?php foreach ($prodotti as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['nome']) ?></td>
          <td>€ <?= number_format($p['prezzo'],2,',','.') ?></td>
          <td><?= htmlspecialchars($p['istruttore']) ?></td>
          <td><span class="intensity <?= $p['intensita'] ?>"><?= ucfirst($p['intensita']) ?></span></td>
          <td><?= $p['disponibile'] ? '✅':'❌' ?></td>
          <td class="d-flex gap-1 flex-wrap">
            <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-ff">✏️</a>
            <form method="POST" class="d-inline">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button class="btn btn-sm btn-secondary" title="Toggle disponibilità">🔄</button>
            </form>
            <form method="POST" class="d-inline"
                  onsubmit="return confirm('Eliminare il prodotto?')">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button class="btn btn-sm btn-danger">🗑️</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/fitflow_altervista/includes/admin_footer.php'; ?>
