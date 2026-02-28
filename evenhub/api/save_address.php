<?php
require_once '../config.php';
session_start();
header('Content-Type: application/json');
$resp=['ok'=>false,'msg'=>'Invalid data'];

$user_id=$_SESSION['user_id'];
$id   =(int)($_POST['id'] ?? 0);
$full =trim($_POST['fullname'] ?? '');
$mob  =trim($_POST['mobile'] ?? '');
$addr =trim($_POST['address'] ?? '');
$city =trim($_POST['city'] ?? '');
$state=trim($_POST['state'] ?? '');
$pin  =trim($_POST['pincode'] ?? '');
$def  =isset($_POST['is_default'])?1:0;

if(!$full||!$mob||!$addr||!$city||!$state||!$pin){ echo json_encode($resp); exit; }

/* if setting default, unset others */
if($def){
  $conn->query("UPDATE addresses SET is_default=0 WHERE user_id=$user_id");
}

if($id){
  /* update */
  $stmt=$conn->prepare("UPDATE addresses SET fullname=?,mobile=?,address=?,city=?,state=?,pincode=?,is_default=? WHERE id=? AND user_id=?");
  $stmt->bind_param('ssssssiii',$full,$mob,$addr,$city,$state,$pin,$def,$id,$user_id);
}else{
  /* insert */
  $stmt=$conn->prepare("INSERT INTO addresses(user_id,fullname,mobile,address,city,state,pincode,is_default) VALUES (?,?,?,?,?,?,?,?)");
  $stmt->bind_param('issssssi',$user_id,$full,$mob,$addr,$city,$state,$pin,$def);
}
if($stmt->execute()){ $resp=['ok'=>true,'msg'=>'Address saved']; }
else{ $resp['msg']='DB error'; }
echo json_encode($resp);
?>