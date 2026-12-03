<?php require 'config.php'; need('admin'); $title='Fund Requests'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>Fund Requests</h1><small>Approve or reject wallet top-ups</small></div></div>
<?php include 'partials/body-funds.php'; include 'partials/footer.php'; ?>
