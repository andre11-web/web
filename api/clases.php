<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';
$action = $_GET['action'] ?? 'list';
if ($action === 'add') {
  $title = $_POST['title'] ?? '';
  $content = $_POST['content'] ?? '';
  $author_id = intval($_POST['author_id'] ?? 0);
  $filename = null;
  if (!empty($_FILES['file']) && $_FILES['file']['error']===0) {
    $target = __DIR__ . '/../uploads/'.time().'_'.basename($_FILES['file']['name']);
    if (move_uploaded_file($_FILES['file']['tmp_name'],$target)) $filename = 'uploads/'.basename($target);
  }
  if (!$content || !$author_id) { echo json_encode(["status"=>"error","message"=>"Faltan datos"]); exit; }
  $st = $conn->prepare("INSERT INTO clases (title,content,filename,author_id) VALUES (?,?,?,?)");
  $st->bind_param("sssi",$title,$content,$filename,$author_id);
  if ($st->execute()) echo json_encode(["status"=>"ok","message"=>"Clase añadida"]);
  else echo json_encode(["status"=>"error","message"=>$conn->error]);
  exit;
}
if ($action === 'list') {
  $res = $conn->query("SELECT c.*, u.username AS author FROM clases c LEFT JOIN usuarios u ON c.author_id=u.id ORDER BY c.id DESC");
  $out = []; while($r=$res->fetch_assoc()) $out[] = $r;
  echo json_encode($out); exit;
}
echo json_encode([]);
