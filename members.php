<?php require 'config.php'; need('admin'); $title='Retailers'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>Retailers</h1><small>Manage all retailer accounts</small></div></div>
<?php include 'partials/body-members.php'; include 'partials/footer.php'; ?>
