<?php
require_once "../config/db.php";

try {
    $stmt = $pdo->query("SELECT * FROM notes ORDER BY date_creation DESC");
    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($notes);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Erreur serveur."]);
}
?>
