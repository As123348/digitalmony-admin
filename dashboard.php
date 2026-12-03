<?php require 'config.php'; need(); $title='Dashboard'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="hero"><div class="streaks"><i></i><i></i><i></i><i></i><i></i></div>
  <h2>Welcome, <?= htmlspecialchars($_SESSION['u']['name']) ?></h2>
  <p><?= $admin ? 'Monitor your retailers, wallet funds and transactions in real time, all in one place.' : 'Track your wallet balance, services and daily earnings at a glance.' ?></p></div>

<div class="row g-3 mb-3">
<?php $stats = $admin ? [['bi-people','Total Retailers','1,248'],['bi-graph-up-arrow','Today Volume','₹1,15,810'],['bi-hourglass-split','Pending Funds','2'],['bi-x-octagon','Failed Today','816']]
 : [['bi-wallet2','Utility Wallet','₹4,350'],['bi-fingerprint','AePS Wallet','₹1,280'],['bi-cash-coin','Today Commission','₹312'],['bi-receipt','Today Txns','86']];
 foreach($stats as $k=>$s): ?>
 <div class="col-6 col-xl-3"><div class="card-x hv"><div class="stat <?= $k%2?'dark':'' ?>"><span class="ic"><i class="bi <?= $s[0] ?>"></i></span><div><small><?= $s[1] ?></small><strong><?= $s[2] ?></strong></div></div></div></div>
<?php endforeach; ?></div>

<?php if(!$admin): ?>
<div class="card-x mb-3"><h3>Services</h3><div class="row g-3 row-cols-3 row-cols-md-6">
<?php foreach($SERVICES as $s): ?><div class="col"><a href="#" class="tile qa" data-n="<?= $s[0] ?>"><i class="bi <?= $s[1] ?>"></i><?= $s[0] ?></a></div><?php endforeach; ?></div></div>
<?php endif; ?>

<h3 class="h6 fw-bold mb-2">Sales today</h3>
<div class="row g-3 mb-3">
<?php foreach($SERVICES as $s): ?>
 <div class="col-12 col-md-6 col-xl-4"><div class="card-x svc hv"><div class="svc-top"><span class="ic"><i class="bi <?= $s[1] ?>"></i></span><h4><?= $s[0] ?></h4></div>
  <div class="amt"><?= inr($s[5]) ?></div><small class="text-muted">Today</small>
  <div class="row-s"><span class="ok"><i class="bi bi-check-circle-fill"></i> <?= $s[2] ?> Success</span><span class="wait"><i class="bi bi-question-circle"></i> <?= $s[3] ?> Pending</span><span class="bad"><i class="bi bi-x-circle-fill"></i> <?= $s[4] ?> Failed</span></div></div></div>
<?php endforeach; ?></div>

<div class="row g-3">
 <div class="col-12 col-xl-8"><div class="card-x"><h3>Sales graph — last 7 days</h3><div style="height:290px"><canvas id="sg"></canvas></div></div></div>
 <div class="col-12 col-xl-4"><div class="card-x"><h3>Balances</h3>
  <?php foreach([['Utility wallet',$admin?'₹9,921':'₹4,350'],['AePS wallet',$admin?'₹0':'₹1,280'],['MicroATM wallet','₹0'],['Commission earned',$admin?'₹48,210':'₹6,940']] as $b): ?>
  <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted fw-semibold"><?= $b[0] ?></span><b><?= $b[1] ?></b></div><?php endforeach; ?>
  <div class="mt-3 p-3 rounded-4" style="background:#fff3e6"><b>Support</b><div class="small text-muted">10 AM to 7 PM<br>+91 72250 27662 · care@digitalmonyglobal.com</div></div></div></div>
</div>

<div class="card-x mt-3"><div class="d-flex justify-content-between align-items-center mb-2"><h3 class="mb-0">Recent transactions</h3><a href="transactions.php" class="btn-ghost">View all</a></div>
 <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Txn ID</th><th>Date</th><th>Service</th><?= $admin?'<th>Retailer</th>':'' ?><th>Amount</th><th>Status</th></tr></thead><tbody>
 <?php foreach(array_slice($TX,0,6) as $t): ?><tr><td><b><?= $t['id'] ?></b></td><td><?= $t['date'] ?></td><td><?= $t['svc'] ?></td><?= $admin?"<td>{$t['agent']}</td>":'' ?><td><?= inr($t['amt']) ?></td><td><?= badge($t['st']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php $extraJs='<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>
var c=document.getElementById("sg").getContext("2d"),g=c.createLinearGradient(0,0,0,290);g.addColorStop(0,"rgba(255,122,0,.35)");g.addColorStop(1,"rgba(255,122,0,0)");
new Chart(c,{type:"line",data:{labels:["Mon","Tue","Wed","Thu","Fri","Sat","Sun"],datasets:[{label:"Sales (₹)",data:[42000,58000,51000,73000,68000,91000,115810],borderColor:"#ff5a00",backgroundColor:g,fill:true,tension:.4,borderWidth:3,pointBackgroundColor:"#0c0c0c",pointRadius:4}]},options:{maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{grid:{color:"#eee"},ticks:{callback:function(v){return "₹"+v/1000+"k"}}},x:{grid:{display:false}}}}});
</script>'; include 'partials/footer.php'; ?>
