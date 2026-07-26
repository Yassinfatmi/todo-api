<?php

 header("Content-type: application/json; charset=UTF-8");
 header("Access-Control-Allow-Origin: *");
 header("Access-Control-Allow-Methods: GET ,PUT, DELETE");
 header("Access-Control-Allow-Headers: Content-Type, Authorization");
 
 include_once '../../config/database.php';
$database=new Database();
$db=$database->getConnection();

$method=$_SERVER['REQUEST_METHOD'];

$id= $_GET['id'] ?? null;

if(!$id){
    http_response_code(400);
    echo json_encode(["error" => "ID is required"]);
    exit;
}

if($method === 'GET') {
    $query= "SELECT id, title, description, status, created_at FROM todos WHERE  id= :id";
    $stmt= $db->prepare($query);
    $stmt->bindParam(':id',$id);
    $stmt->execute();
    $todo = $stmt->fetch(PDO::FETCH_ASSOC);

    if($todo) {
        http_response_code(200); 
        echo json_encode(["data"=> $todo]);
    }else{
        http_response_code(404);
        echo json_encode(["error" => "Todo not found"]);
    }
}elseif($method === 'PUT'){
    $data= json_decode(file_get_contents("php://input"));


    $checkQuery = "SELECT id FROM todos WHERE id = :id";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(':id',$id);
    $checkStmt->execute();

    if(!$checkStmt->fetch()){
        http_response_code(404);
        echo json_encode(["error" => "Todos not found"]);
        exit;
    }

    $query = "UPDATE todos SET title = :title, description = :description, status = :status WHERE id= :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $data->title);
    $stmt->bindParam(':description' , $data->description);
    $stmt->bindParam(':status', $data->status);

    if($stmt->execute()) {
        http_response_code(200);
        echo json_encode(["message" =>"Todo updated"]);
    }else{
        http_response_code(500);
        echo json_encode(["message" =>"Failed to update todo"]);
    }
}elseif($method === 'DELETE'){
    $query = "DELETE FROM todos WHERE id = :id";
    $stmt= $db->prepare($query);
    $stmt->bindParam(':id', $id);
    
    if($stmt->execute() && $stmt->rowCount() > 0) {
        http_response_code(200);
        echo json_encode(["message" =>"Todo deleted"]);
    }else{
        http_response_code(404);
        echo json_encode(["message" =>"Todo not found"]);
    }
}
 ?>