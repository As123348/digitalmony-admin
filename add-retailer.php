<?php require 'config.php'; need('admin'); $title='Add Retailer'; $admin=true;
include 'partials/header.php'; ?>
<div class="pagehead"><div><h1>Add Retailer</h1><small>Naya retailer account banayein</small></div></div>
<div class="card-x" style="max-width:760px"><form class="row g-3" onsubmit="event.preventDefault();toast('Retailer added successfully');this.reset()">
<div class="col-sm-6"><label class="lbl">Full name</label><input class="form-control" required></div>
<div class="col-sm-6"><label class="lbl">Mobile</label><input class="form-control" pattern="[0-9]{10}" maxlength="10" required></div>
<div class="col-sm-6"><label class="lbl">Email</label><input type="email" class="form-control"></div>
<div class="col-sm-6"><label class="lbl">City</label><input class="form-control"></div>
<div class="col-sm-6"><label class="lbl">Scheme</label><select class="form-select"><option>Standard</option><option>Premium</option></select></div>
<div class="col-sm-6"><label class="lbl">Opening wallet (₹)</label><input type="number" class="form-control" value="0"></div>
<div class="col-12"><button class="btn-brand">Create retailer</button></div></form></div>
<?php include 'partials/footer.php'; ?>
