<?php
require_once 'config.php';
header('Content-Type: application/json');
$resp=['success'=>false,'msg'=>'Invalid OTP'];

$otp_post = $_POST['otp'] ?? '';
if(!isset($_SESSION['otp']) || $otp_post!=$_SESSION['otp']){
  echo json_encode($resp); exit;
}

/* Retrieve payload */
$p = $_SESSION['otp_payload'];
$type = $p['type'];

/* Common fields */
$uid   = $p['uid'];
$pwd   = password_hash($p['pwd'],PASSWORD_BCRYPT);
$email = $p['email'];
$mob   = $p['mobile'];

/* Role specific */
$role='user';
$name=$p['name'] ?? '';
$dob=$p['dob'] ?? NULL;
$gender=$p['gender'] ?? '';
$married=$p['married'] ?? '';
$extra='';

if($type=='admin'){ $role='admin'; $name=$p['role']; $extra=$p['role']; $dob=NULL; }
if($type=='partner'){ $role='partner'; $extra=$p['type']; }

/* Insert */
$stmt=$conn->prepare("INSERT INTO users (name,mobile,email,dob,gender,married_status,user_id,password,role,extra) VALUES (?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param('ssssssssss',$name,$mob,$email,$dob,$gender,$married,$uid,$pwd,$role,$extra);
if($stmt->execute()){
  $resp=['success'=>true,'msg'=>'Registration successful! Redirecting…','goto'=>'login.php'];
  unset($_SESSION['otp'],$_SESSION['otp_email'],$_SESSION['otp_payload']);
}else{
  $resp['msg']='DB error: '.$stmt->error;
}
echo json_encode($resp);
?>