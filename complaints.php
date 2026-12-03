<?php require 'config.php'; need(); $title='Complaints'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>Complaints</h1><small>Raise and track complaints</small></div></div>
<?php include 'partials/body-comp.php'; include 'partials/footer.php'; ?>
