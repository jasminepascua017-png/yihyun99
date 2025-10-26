<?php
// backend
header('Content-Type: application/json');
include 'db_connect.php';

$res = $conn->query("SELECT id, username FROM users ORDER BY username");
$out = [];
while ($r = $res->fetch_assoc()) $out[] = $r;
echo json_encode($out);
?>