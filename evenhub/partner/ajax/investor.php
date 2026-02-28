<?php
require_once '../../config.php';
$pid = $_POST['pid'] ?? $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

switch ($action) {
  case 'dashboard':
    $invested = $conn->query("SELECT SUM(amount) as s FROM investor_capital WHERE investor_id=$pid AND type='invest'")->fetch_assoc()['s'] ?: 0;
    $dividend = $conn->query("SELECT SUM(amount) as s FROM investor_capital WHERE investor_id=$pid AND type='dividend'")->fetch_assoc()['s'] ?: 0;
    $companyRevenue = $conn->query("SELECT SUM(total_price) as s FROM orders WHERE status='Delivered'")->fetch_assoc()['s'] ?: 0;
    $totalInvested = $conn->query("SELECT SUM(amount) as s FROM investor_capital WHERE type='invest'")->fetch_assoc()['s'] ?: 1;
    $myShare = ($invested / $totalInvested) * 100;
    $monthRev = $conn->query("SELECT DATE_FORMAT(created_at,'%Y-%m') as m,SUM(total_price) as r FROM orders WHERE status='Delivered' AND created_at>=DATE_SUB(CURDATE(),INTERVAL 12 MONTH) GROUP BY m ORDER BY m");
    $revChart = [];
    while ($r = $monthRev->fetch_assoc()) $revChart[$r['m']] = $r['r'];
    echo json_encode([
      'invested' => $invested,
      'dividend' => $dividend,
      'companyRevenue' => $companyRevenue,
      'myShare' => round($myShare, 2),
      'revChart' => $revChart
    ]);
    break;

  case 'addCapital':
    $amt = (float)$_POST['amount'];
    $conn->query("INSERT INTO investor_capital(investor_id,amount,type,note) VALUES ($pid,$amt,'invest','Added via dashboard')");
    echo json_encode(['ok' => true]);
    break;

  case 'withdraw':
    $amt = (float)$_POST['amount'];
    $conn->query("INSERT INTO investor_capital(investor_id,amount,type,note) VALUES ($pid,$amt,'dividend','Withdrawn via dashboard')");
    echo json_encode(['ok' => true]);
    break;

  case 'report':
    require_once '../../vendor/autoload.php'; // TCPDF
    $invested = $conn->query("SELECT SUM(amount) as s FROM investor_capital WHERE investor_id=$pid AND type='invest'")->fetch_assoc()['s'] ?: 0;
    $dividend = $conn->query("SELECT SUM(amount) as s FROM investor_capital WHERE investor_id=$pid AND type='dividend'")->fetch_assoc()['s'] ?: 0;
    $pdf = new \TCPDF();
    $pdf->AddPage();
    $html = "<h1>Investor Report</h1><p>Partner ID: $pid</p><p>Total Invested: ₹".number_format($invested,2)."</p><p>Total Dividend: ₹".number_format($dividend,2)."</p><p>Generated: ".date('d M Y H:i')."</p>";
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output("investor_$pid.pdf", 'D');
    break;

  default:
    echo json_encode(['ok' => false, 'msg' => 'Bad action']);
}
?>