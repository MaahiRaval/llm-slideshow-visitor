
<?php

require_once "database.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    // Get photos belonging to visitors whose latest consent is active
    $sql = "
        SELECT
            photos.id,
            photos.filename,
            photos.uploaded_at,
            visitors.name
        FROM photos
        INNER JOIN visitors
            ON photos.visitor_id = visitors.id
        WHERE (
            SELECT permission
            FROM consents
            WHERE consents.visitor_id = visitors.id
            ORDER BY consents.id DESC
            LIMIT 1
        ) = 1
        ORDER BY photos.uploaded_at DESC
    ";

    $stmt = $pdo->query($sql);

    $photos = $stmt->fetchAll();

    $result = [];

    foreach ($photos as $photo) {

        $result[] = [
            "id" => $photo["id"],
            "name" => $photo["name"],
            "filename" => $photo["filename"],
            "url" => "uploads/" . rawurlencode($photo["filename"]),
            "uploaded_at" => $photo["uploaded_at"]
        ];
    }

    echo json_encode($result);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to load photos."
    ]);

    error_log($e->getMessage());
}

?>
