<div class="card-x"><div class="toolbar"><div class="inp"><i class="bi bi-search"></i><input id="q" placeholder="Search name, city, phone"></div>
<select id="fs"><option value="">All status</option><option>Active</option><option>Blocked</option></select></div>
<div class="tbl-wrap"><table class="tbl" id="dt"><thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>City</th><th>Wallet</th><th>Status</th></tr></thead><tbody>
<?php foreach($AGENTS as $a): ?><tr><td>#<?= $a['id'] ?></td><td><b><?= $a['name'] ?></b></td><td><?= $a['phone'] ?></td><td><?= $a['city'] ?></td><td><?= inr($a['bal']) ?></td><td><?= badge($a['st']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
