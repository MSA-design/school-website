<?php

include_once "../connect.php";
$conect = new Conect();
$request = $_SERVER['REQUEST_METHOD'];

if ($request == "GET") {
    $studends = $conect->select(('student_info'));
    if (count($studends) > 0) {
        print json_encode($studends);
    } else {
        print json_encode(['message' => "errors"]);
    }
}
if ($request == "POST") {
    if ($conect->insert($_POST, 'student_info')) {
        print json_encode(['message' => "student add success"]);
    } else {
        print json_encode(['message' => "errors"]);
    }
}
if ($request == "DELETE") {
   $data=json_decode(file_get_contents("php://input"),true);
   $id=$data['id'];
   if($conect->delete('student_info',$id)){
      print json_encode(['message' => "student delete success"]);
    } else {
        print json_encode(['message' => "errors"]);
    }
   
}
