<?php
 header("Content-type: application/json; charset=UTF-8");
 header("Access-Control-Allow-Origin: *");
 header("Access-Control-Allow-Methods: GET ,POST");
 header("Access-Control-Allow-Headers: Content-Type, Authorization");
 
 include_once '../../config/database.php';

 $database=new Database();
 $db=$database->getConnection();

 $method= $_SERVER['REQUEST_METHOD'];

 if($method ==='GET'){
    $query="SELECT id,title, description, status, created_at FROM todos ORDER BY created_at DESC";
    $stmt= $db->prepare($query);
    $stmt->execute();
    $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode(["data"=> $todos]);
 }elseif($method ==='POST'){
    $data= json_decode(file_get_contents("php://input"));

    if(empty($data->title))  {
        http_response_code(400);
        echo json_encode(["error" => "Title is required"]);
        exit;
    }
    $query = "INSERT INTO todos (user_id,title, description, status) VALUES (:user_id, :title, :description, :status)";
    $stmt= $db->prepare($query);

    $user_id=1;
    $status= $data->status ?? 'pending';

    $stmt->bindParam(':user_id' , $user_id);
    $stmt->bindParam(':title' , $data->title);
    $stmt->bindParam(':description' , $data->description);
    $stmt->bindParam(':status' , $status);

    if($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Todo created", "id" =>$db->lastInsertId()]);
    }else{
        http_response_code(500);
        echo json_encode(["error" =>"Failed to create todo"]);
    }
 }

?>