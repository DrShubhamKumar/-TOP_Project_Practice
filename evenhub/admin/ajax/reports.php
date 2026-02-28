<?php
require_once '../../config.php';
if($_SESSION['role']!=='admin') die('Forbidden');

$range=$_POST['range'] ?? 'daily';
$interval= match($range){
  'daily'   => 'INTERVAL 7 DAY',
  'weekly'  => 'INTERVAL 4 WEEK',
  'monthly' => 'INTERVAL 12 MONTH'
};
$fmt      = match($range){
  'daily'   => '%Y-%m-%d',
  'weekly'  => '%Y-%m-%u',
  'monthly' => '%Y-%m'
};

/* sales + tax */
$data=$conn->query("SELECT DATE_FORMAT(created_at,'$fmt') as period,SUM(total_price) as sales,SUM(tax_amount) as tax FROM orders WHERE created_at>=DATE_SUB(CURDATE(),$interval) GROUP BY period ORDER BY period");
$sales=[]; $tax=[];
while($d=$data->fetch_assoc()){
  $sales[$d['period']]=$d['sales'];
  $tax[$d['period']]  =$d['tax'];
}
echo json_encode(['sales'=>$sales,'tax'=>$tax]);
?>