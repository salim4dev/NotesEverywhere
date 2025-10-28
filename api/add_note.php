<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->titre) && !empty($data->contenu)) {
    $stmt = $pdo->prepare("INSERT INTO notes (titre, contenu, location) VALUES (:titre, :contenu, :location)");
    $stmt->execute([
        ':titre' => htmlspecialchars($data->titre),
        ':contenu' => htmlspecialchars($data->contenu),
        ':location' => isset($data->location) ? htmlspecialchars($data->location) : null
    ]);
    echo json_encode(["message" => "Note ajoutée avec succès."]);
} else {
    http_response_code(400);
    echo json_encode(["message" => "Champs manquants."]);
}
?>
