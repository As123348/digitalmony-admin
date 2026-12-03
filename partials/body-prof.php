<?php $u=$_SESSION['u']; ?><div class="card-x" style="max-width:640px"><form id="profForm" class="row g-3">
<div class="col-sm-6"><label class="lbl">Name</label><input class="form-control" value="<?= htmlspecialchars($u['name']) ?>"></div>
<div class="col-sm-6"><label class="lbl">Agent ID</label><input class="form-control" value="<?= $u['id'] ?>" disabled></div>
<div class="col-sm-6"><label class="lbl">Mobile</label><input class="form-control" value="9810000000"></div>
<div class="col-sm-6"><label class="lbl">Role</label><input class="form-control" value="<?= ucfirst($u['role']) ?>" disabled></div>
<div class="col-12"><button class="btn-brand">Save changes</button></div></form></div>
