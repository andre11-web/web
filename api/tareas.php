<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';
$action = $_GET['action'] ?? 'list';
if ($action === 'submit') {
  $task_id = intval($_POST['task_id'] ?? 0);
  $student_id = intval($_POST['student_id'] ?? 0);
  $content = $_POST['content'] ?? '';
  if (!$task_id || !$student_id || !$content) { echo json_encode(["status"=>"error","message"=>"Faltan datos"]); exit; }
  $st = $conn->prepare("INSERT INTO entregas (task_id, student_id, content) VALUES (?,?,?)");
  $st->bind_param("iis",$task_id,$student_id,$content);
  if ($st->execute()) echo json_encode(["status"=>"ok","message"=>"Entregado"]);
  else echo json_encode(["status"=>"error","message"=>$conn->error]);
  exit;
}
if ($action === 'list') {
  $res = $conn->query("SELECT t.*, u.username as author FROM tareas t LEFT JOIN usuarios u ON t.author_id=u.id ORDER BY t.id DESC");
  $out=[]; while($r=$res->fetch_assoc()) $out[]=$r;
  echo json_encode($out); exit;
}
echo json_encode([]);
