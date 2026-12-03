<?php
$u=$_SESSION['u']; $role=$u['role']; $cur=basename($_SERVER['PHP_SELF']);
// [link, icon, label, badge|children]
$menu = $role==='admin' ? [
 ['dashboard.php','bi-speedometer2','Dashboard'],
 ['#','bi-people','Retailers',[['members.php','All Retailers'],['add-retailer.php','Add Retailer']]],
 ['fund-requests.php','bi-wallet2','Fund Requests','2'],
 ['#','bi-bar-chart-line','Reports',[['transactions.php','Transactions'],['statement.php','Account Statement']]],
 ['complaints.php','bi-chat-left-text','Complaints'],
] : [
 ['dashboard.php','bi-speedometer2','Dashboard'],
 ['#','bi-grid-1x2','Services',[['#','AePS'],['#','Bill Payment'],['#','Money Transfer'],['#','Recharge'],['#','UTI PAN Card']]],
 ['#','bi-wallet2','Wallet',[['load-wallet.php','Load Wallet'],['statement.php','Account Statement']]],
 ['transactions.php','bi-clock-history','Transactions'],
 ['complaints.php','bi-chat-left-text','Complaints'],
];
function isOpen($ch,$cur){ foreach($ch as $c) if($c[0]===$cur) return true; return false; }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $title ?? 'Dashboard' ?> | Digital Mony Global</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"><script>try{if(localStorage.getItem("sbMini")==="1")document.documentElement.classList.add("sb-mini")}catch(e){}</script></head><body>
<aside class="sidebar" id="sidebar">
  <button class="collapse-btn" id="collapseBtn" aria-label="Collapse or expand sidebar" title="Collapse / expand"><i class="bi bi-chevron-left"></i></button>
  <div class="brand"><img class="brand-full" src="assets/img/logo.png" alt="Digital Mony Global"><span class="brand-mini"><i class="bi bi-currency-rupee"></i></span></div>
  <nav class="nav-scroll"><div class="nav-title"><span><?= $role==='admin'?'ADMIN PANEL':'RETAILER PANEL' ?></span></div>
  <?php foreach($menu as $m): $sub=(isset($m[3])&&is_array($m[3])); $open=$sub&&isOpen($m[3],$cur); ?>
    <?php if($sub): ?>
    <div class="grp">
      <a href="#" class="has-sub <?= $open?'open':'' ?>"><i class="bi <?= $m[1] ?>"></i><span class="t"><?= $m[2] ?></span><span class="pm"><i class="bi <?= $open?'bi-dash':'bi-plus' ?>"></i></span></a>
      <div class="submenu" <?= $open?'style="display:block"':'' ?>><div class="fly-t"><?= $m[2] ?></div>
        <?php foreach($m[3] as $c): ?><a href="<?= $c[0] ?>" class="<?= $c[0]!=='#'&&$cur===$c[0]?'active':'' ?> <?= $c[0]==='#'?'qa':'' ?>" data-n="<?= $c[1] ?>"><?= $c[1] ?></a><?php endforeach; ?>
      </div>
    </div>
    <?php else: ?>
      <a href="<?= $m[0] ?>" class="<?= $cur===$m[0]?'active':'' ?>"><i class="bi <?= $m[1] ?>"></i><span class="t"><?= $m[2] ?></span><?php if(!empty($m[3])): ?><span class="cnt"><?= $m[3] ?></span><?php endif; ?></a>
    <?php endif; ?>
  <?php endforeach; ?>
  <div class="nav-title"><span>ACCOUNT</span></div>
  <a href="profile.php" class="<?= $cur==='profile.php'?'active':'' ?>"><i class="bi bi-person-gear"></i><span class="t">My Profile</span></a>
  <a href="logout.php"><i class="bi bi-power"></i><span class="t">Logout</span></a></nav>
  <div class="side-foot"><i class="bi bi-headset"></i><span class="t"> Support 10 AM – 7 PM<br><b>+91 72250 27662</b></span></div>
</aside><div class="overlay" id="overlay"></div>
<div class="main">
<header class="topbar">
  <button class="burger" id="burger" aria-label="Menu"><i class="bi bi-list"></i></button>
  <a href="<?= $role==='admin'?'fund-requests.php':'load-wallet.php' ?>" class="btn-brand py-2 px-3" style="font-size:.82rem"><i class="bi bi-wallet2"></i><span class="d-none d-sm-inline ms-1">LOAD WALLET</span></a>
  <div class="tb-right">
    <div class="chip hide-sm"><i class="bi bi-wallet2"></i>Utility: <b><?= $role==='admin'?'₹9,921':'₹4,350' ?></b></div>
    <div class="chip hide-sm"><i class="bi bi-fingerprint"></i>AePS: <b><?= $role==='admin'?'₹0':'₹1,280' ?></b></div>
    <div class="dropdown"><button class="icon-btn" data-bs-toggle="dropdown" aria-label="Notifications"><i class="bi bi-bell"></i><span class="dot"></span></button>
      <div class="dropdown-menu dropdown-menu-end dd-notif p-0"><div class="dd-head">Notifications<span>3 new</span></div>
        <a class="dd-n" href="transactions.php"><i class="bi bi-check-circle-fill ok"></i><div><b>AePS txn successful</b><small>₹2,000 · 5 min ago</small></div></a>
        <a class="dd-n" href="complaints.php"><i class="bi bi-chat-dots-fill wait"></i><div><b>Complaint T-901 updated</b><small>1 hour ago</small></div></a>
        <a class="dd-n" href="<?= $role==='admin'?'fund-requests.php':'load-wallet.php' ?>"><i class="bi bi-wallet-fill" style="color:#ff5a00"></i><div><b><?= $role==='admin'?'New fund request':'Wallet credited ₹5,000' ?></b><small>Today</small></div></a></div></div>
    <div class="dropdown"><a class="profile-btn" href="#" data-bs-toggle="dropdown">
      <span class="avatar"><?= strtoupper($u['name'][0]) ?></span><span class="d-none d-sm-block"><b><?= htmlspecialchars($u['name']) ?></b><small>ID <?= $u['id'] ?> · <?= ucfirst($role) ?></small></span><i class="bi bi-chevron-down small"></i></a>
      <div class="dropdown-menu dropdown-menu-end dd-prof p-0">
        <div class="dd-top"><span class="avatar lg"><?= strtoupper($u['name'][0]) ?></span><div><b><?= htmlspecialchars($u['name']) ?></b><small>Agent ID : <?= $u['id'] ?></small><em><?= ucfirst($role) ?></em></div></div>
        <div class="p-2"><a class="dropdown-item" href="profile.php"><i class="bi bi-person-circle"></i>My profile</a>
        <a class="dropdown-item" href="<?= $role==='admin'?'members.php':'statement.php' ?>"><i class="bi bi-<?= $role==='admin'?'people':'journal-text' ?>"></i><?= $role==='admin'?'Retailers':'Account statement' ?></a>
        <a class="dropdown-item" href="complaints.php"><i class="bi bi-headset"></i>Help &amp; support</a><hr class="my-1">
        <a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-power"></i>Logout</a></div></div></div>
  </div>
</header><div class="content">
