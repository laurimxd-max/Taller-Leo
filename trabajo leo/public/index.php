<?php
// Front controller mínimo
session_start();
$config = require __DIR__.'/../config/config.php';
// PDO
try{
    $dbconf = $config['db'];
    $pdo = new PDO("mysql:host={$dbconf['host']};dbname={$dbconf['dbname']};charset=utf8mb4", $dbconf['user'], $dbconf['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(Exception $e){ die('DB error: '.$e->getMessage()); }
// Simple router by 'r' param
$r = $_GET['r'] ?? 'home';
// load helpers
function view($path, $data=[]){ extract($data); require __DIR__.'/../app/views/'.$path; }
require_once __DIR__.'/../app/models/User.php';
require_once __DIR__.'/../app/models/Travel.php';
require_once __DIR__.'/../app/models/Reservation.php';
$userModel = new User($pdo);
$travelModel = new Travel($pdo);
$resModel = new Reservation($pdo);
// routes
if($r==='home'){
    $travels = $travelModel->all();
    view('home.php', ['travels'=>$travels]);
    exit;
}
if($r==='login' && $_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email']; $pass = $_POST['password'];
    $user = $userModel->findByEmail($email);
    if($user && password_verify($pass, $user['password'])){
        $_SESSION['user'] = ['id'=>$user['id'],'nombre'=>$user['nombre'],'rol'=>$user['rol']];
        header('Location: index.php'); exit;
    }else{ $error='Credenciales inválidas'; view('login.php',['error'=>$error]); exit; }
}
if($r==='login') { view('login.php'); exit; }
if($r==='logout'){ session_destroy(); header('Location: index.php'); exit; }
if($r==='reserve' && $_SERVER['REQUEST_METHOD']==='POST'){
    if(!isset($_SESSION['user'])){ header('Location: index.php?r=login'); exit; }
    $user_id = $_SESSION['user']['id'];
    $viaje_id = intval($_POST['viaje_id']);
    $asientos = intval($_POST['asientos']);
    $res = $resModel->create($user_id,$viaje_id,$asientos);
    if($res === true) { $msg='Reserva creada correctamente'; } else { $err = $res; }
    $travels = $travelModel->all(); view('home.php', ['travels'=>$travels,'msg'=>$msg ?? null,'err'=>$err ?? null]); exit;
}
// default
http_response_code(404); echo 'Ruta no encontrada.';
