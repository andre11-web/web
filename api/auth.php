<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';
$action = $_GET['action'] ?? '';
if ($action === 'register') {
  $u = $_POST['username'] ?? ''; $p = $_POST['password'] ?? ''; $role = $_POST['role'] ?? 'estudiante';
  if (!$u||!$p) { echo json_encode(["status"=>"error","message"=>"Campos faltantes"]); exit; }
  // check exists
  $st = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
  $st->bind_param("s",$u); $st->execute(); $r = $st->get_result();
  if ($r->fetch_assoc()) { echo json_encode(["status"=>"error","message"=>"Usuario existe"]); exit; }
  $hash = password_hash($p, PASSWORD_DEFAULT);
  $ins = $conn->prepare("INSERT INTO usuarios (username,password,role) VALUES (?,?,?)");
  $ins->bind_param("sss",$u,$hash,$role);
  if ($ins->execute()) echo json_encode(["status"=>"ok","message"=>"Registrado"]);
  else echo json_encode(["status"=>"error","message"=>$conn->error]);
  exit;
}
if ($action === 'login') {
  $u = $_POST['username'] ?? ''; $p = $_POST['password'] ?? '';
  if (!$u||!$p) { echo json_encode(["status"=>"error","message"=>"Credenciales"]); exit; }
  $st = $conn->prepare("SELECT id,username,password,role FROM usuarios WHERE username = ? LIMIT 1");
  $st->bind_param("s",$u); $st->execute(); $res = $st->get_result();
  if ($row = $res->fetch_assoc()) {
    if (password_verify($p, $row['password'])) {
      echo json_encode(["status"=>"ok","user"=>["id"=>$row['id'],"username"=>$row['username'],"role"=>$row['role']]]);
    } else echo json_encode(["status"=>"error","message"=>"Credenciales inválidas"]);
  } else echo json_encode(["status"=>"error","message"=>"Usuario no encontrado"]);
  exit;
}
echo json_encode(["status"=>"error","message"=>"Acción desconocida"]);
