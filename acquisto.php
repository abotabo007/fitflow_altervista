<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/fitflow_altervista/servizi.php');
    exit;
}

$prodottoId = (int)($_POST['prodotto_id'] ?? 0);
$userId     = $_SESSION['utente_id'];

if (!$prodottoId) {
    header('Location: ' . BASE_URL . '/fitflow_altervista/servizi.php?err=Prodotto+non+valido');
    exit;
}

$conn->begin_transaction();
try {
    // Verifica disponibilità
    $stmt = $conn->prepare("SELECT id, nome FROM prodotti WHERE id=? AND disponibile=1");
    $stmt->bind_param('i', $prodottoId);
    $stmt->execute();
    $res = $stmt->get_result();
    if (!$row = $res->fetch_assoc()) {
        throw new Exception('Prodotto non disponibile.');
    }
    $stmt->close();

    // Inserisci acquisto
    $stmt = $conn->prepare("INSERT INTO acquisti (utente_id, prodotto_id, quantita) VALUES (?,?,1)");
    $stmt->bind_param('ii', $userId, $prodottoId);
    $stmt->execute();
    $stmt->close();

    $conn->commit();
    header('Location: ' . BASE_URL . '/fitflow_altervista/area_riservata.php?msg=Acquisto+completato+con+successo');
    exit;
} catch (Exception $e) {
    $conn->rollback();
    $msg = urlencode($e->getMessage());
    header('Location: ' . BASE_URL . "/fitflow_altervista/servizi.php?err=$msg");
    exit;
}
