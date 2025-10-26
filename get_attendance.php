<?php

header('Content-Type: application/json');
include 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['user_id']) || empty($data['status'])) {
  echo json_encode(["success"=>false,"message"=>"Missing fields"]);
  exit;
}

$user_id = intval($data['user_id']);
$status = $conn->real_escape_string($data['status']);
$date = isset($data['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/',$data['date']) ? $data['date'] : date('Y-m-d');

$onLeave = $status === 'On Leave' ? 1 : 0;
$absent = $status === 'Absent' ? 1 : 0;


$chk = $conn->prepare("SELECT id FROM attendance WHERE user_id=? AND date=?");
$chk->bind_param("is",$user_id,$date);
$chk->execute();
$res = $chk->get_result();
if ($res->num_rows > 0) {
  echo json_encode(["success"=>false,"message"=>"Already marked for this date"]);
  exit;
}

$stmt = $conn->prepare("INSERT INTO attendance (user_id, date, status, approved, on_leave, absent) VALUES (?, ?, ?, 0, ?, ?)");
$stmt->bind_param("issii",$user_id,$date,$status,$onLeave,$absent);
if ($stmt->execute()) {
  echo json_encode(["success"=>true,"message"=>"Attendance marked"]);
} else {
  echo json_encode(["success"=>false,"message"=>"DB error: ".$conn->error]);
}
?>