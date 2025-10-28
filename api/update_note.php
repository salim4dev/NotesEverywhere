<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id) && !empty($data->titre) && !empty($data->contenu)) {
    $stmt = $pdo->prepare("UPDATE notes SET titre = :titre, contenu = :contenu WHERE id = :id");
    $stmt->execute([
        ':titre' => htmlspecialchars($data->titre),
        ':contenu' => htmlspecialchars($data->contenu),
        ':id' => intval($data->id)
    ]);
    echo json_encode(["message" => "Note mise à jour."]);
} else {
    http_response_code(400);
    echo json_encode(["message" => "Champs manquants."]);
}
?>
