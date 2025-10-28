<?php
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $stmt = $pdo->prepare("DELETE FROM notes WHERE id = :id");
    $stmt->execute([
        ':id' => intval($data->id)
    ]);
    echo json_encode(["message" => "Note supprimée."]);
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID manquant."]);
}
?>
