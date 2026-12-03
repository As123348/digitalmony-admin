<?php require 'config.php'; need('retailer'); $title='Load Wallet'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>Load Wallet</h1><small>Add money to your utility wallet</small></div></div>
<?php include 'partials/body-load.php'; include 'partials/footer.php'; ?>
