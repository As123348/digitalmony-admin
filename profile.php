<?php require 'config.php'; need(); $title='My Profile'; $admin=$_SESSION['u']['role']==='admin';
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>My Profile</h1><small>Your account details</small></div></div>
<?php include 'partials/body-prof.php'; include 'partials/footer.php'; ?>
