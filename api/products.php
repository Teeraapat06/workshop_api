<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    case 'GET':

        $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode($data);
        break;


    case 'POST':

        $input = json_decode(file_get_contents("php://input"), true);

        if (!isset($input['product_name']) || !isset($input['price'])) {
            echo json_encode(["error" => "Invalid input"]);
            exit;
        }

        $name = $input['product_name'];
        $price = floatval($input['price']);

        $stmt = $conn->prepare("INSERT INTO products (product_name, price) VALUES (?, ?)");
        $stmt->bind_param("sd", $name, $price);

        if ($stmt->execute()) {
            echo json_encode(["status" => 201, "message" => "Created"]);
        } else {
            echo json_encode(["error" => $stmt->error]);
        }

        break;


    case 'PUT':

        $input = json_decode(file_get_contents("php://input"), true);

        $id = intval($input['id']);
        $name = $input['product_name'];
        $price = floatval($input['price']);

        $stmt = $conn->prepare("UPDATE products SET product_name=?, price=? WHERE id=?");
        $stmt->bind_param("sdi", $name, $price, $id);

        if ($stmt->execute()) {
            echo json_encode(["status" => 200, "message" => "Updated"]);
        } else {
            echo json_encode(["error" => $stmt->error]);
        }

        break;


    case 'DELETE':

        $input = json_decode(file_get_contents("php://input"), true);

        $id = intval($input['id']);

        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["status" => 200, "message" => "Deleted"]);
        } else {
            echo json_encode(["error" => $stmt->error]);
        }

        break;


    default:
        echo json_encode(["error" => "Invalid request"]);
}
?>
