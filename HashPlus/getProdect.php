<?php

include 'db.php';


header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {

    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);

    $products = [];

    if ($result && $result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }


    echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {

    echo json_encode(["error" => $e->getMessage()]);
}


$conn->close();
?>