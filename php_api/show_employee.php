<?php

include 'condb.php';

try {

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == 'GET') {
        $stmt = $conn->prepare("SELECT * FROM employees");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $data]);
    }else {
        echo json_encode(["success" => false, "message" => "Invalid request method"]);
      }

}catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
}
?>
