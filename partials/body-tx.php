<div class="card-x"><div class="toolbar"><div class="inp"><i class="bi bi-search"></i><input id="q" placeholder="Search txn ID, service, retailer"></div>
<select id="fs"><option value="">All status</option><option>Success</option><option>Pending</option><option>Failed</option></select></div>
<div class="tbl-wrap"><table class="tbl" id="dt"><thead><tr><th>Txn ID</th><th>Date</th><th>Service</th><?php if($admin) echo '<th>Retailer</th>'; ?><th>Amount</th><th>Status</th></tr></thead><tbody>
<?php foreach($TX as $t): ?><tr><td><b><?= $t['id'] ?></b></td><td><?= $t['date'] ?></td><td><?= $t['svc'] ?></td><?php if($admin) echo "<td>{$t['agent']}</td>"; ?><td><?= inr($t['amt']) ?></td><td><?= badge($t['st']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
