<?php
require_once '../../config.php';
if($_SESSION['role']!=='admin') die('Forbidden');

$action=$_POST['action'] ?? '';

/* Add / Edit */
if($action==='add' || $action==='edit'){
  $name =$conn->real_escape_string($_POST['name']);
  $brand=$conn->real_escape_string($_POST['brand']);
  $price=(float)$_POST['price'];
  $disc=(float)$_POST['discount'];
  $desc =$conn->real_escape_string($_POST['description']);
  $cat  =$conn->real_escape_string($_POST['category']);
  $qty  =(int)$_POST['quantity'];
  $del  =(float)$_POST['delivery_charge'];
  $emi  =isset($_POST['emi_available'])?1:0;

  /* image upload */
  $img='';
  if(!empty($_FILES['image']['name'])){
    $img=time().'_'.basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'],"../uploads/products/$img");
  }

  if($action==='add'){
    $stmt=$conn->prepare("INSERT INTO products(name,brand,price,discount,description,image,category,quantity,delivery_charge,emi_available) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('ssddsssidb',$name,$brand,$price,$disc,$desc,$img,$cat,$qty,$del,$emi);
  }else{
    $id=(int)$_POST['id'];
    $imgSet=$img?",image='$img'":'';
    $conn->query("UPDATE products SET name='$name',brand='$brand',price=$price,discount=$disc,description='$desc',category='$cat',quantity=$qty,delivery_charge=$del,emi_available=$emi $imgSet WHERE id=$id");
    echo json_encode(['ok'=>true]); exit;
  }
  $stmt->execute();
  echo json_encode(['ok'=>true]);
}

/* Delete */
if($action==='delete'){
  $id=(int)$_POST['id'];
  $conn->query("DELETE FROM products WHERE id=$id");
  echo json_encode(['ok'=>true]);
}
?>