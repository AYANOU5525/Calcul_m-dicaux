<?php
session_start();
require 'db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = intval($_GET['id']);
    $userId = $_SESSION['user_id'];

    // Vérifier que l'enregistrement appartient à l'utilisateur connecté
    $stmt = $pdo->prepare("SELECT * FROM imc_results WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);

    if ($stmt->rowCount() > 0) {
        // Supprimer l'enregistrement
        $deleteStmt = $pdo->prepare("DELETE FROM imc_results WHERE id = ?");
        if ($deleteStmt->execute([$id])) {
            $_SESSION['success'] = "Enregistrement supprimé avec succès.";
        } else {
            $_SESSION['error'] = "Une erreur s'est produite lors de la suppression.";
        }
    } else {
        $_SESSION['error'] = "Vous n'êtes pas autorisé à supprimer cet enregistrement.";
    }
}

header("Location: Index.php");
exit;
?>