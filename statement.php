<?php require 'config.php'; need(); $title='Account Statement'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>Account Statement</h1><small>Credits and debits on your wallet</small></div></div>
<?php include 'partials/body-stmt.php'; include 'partials/footer.php'; ?>
