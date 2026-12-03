<?php require 'config.php'; need(); $title='Transactions'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>Transactions</h1><small>Search and filter every transaction</small></div></div>
<?php include 'partials/body-tx.php'; include 'partials/footer.php'; ?>
