<?php
session_start();
// Demo logins — replace with DB (password_hash + prepared statements) in production
$USERS = [
  'admin'    => ['pass'=>'admin123',    'role'=>'admin',    'name'=>'Admin',        'id'=>1],
  'retailer' => ['pass'=>'retailer123', 'role'=>'retailer', 'name'=>'Rohit Sharma', 'id'=>1042],
];
function need($role=null){
  if(empty($_SESSION['u'])){ header('Location: login.php'); exit; }
  if($role && $_SESSION['u']['role']!==$role){ header('Location: dashboard.php'); exit; }
}
function inr($n){ return '₹'.number_format($n); }
function badge($s){ $c=['Success'=>'ok','Pending'=>'wait','Failed'=>'bad','Approved'=>'ok','Rejected'=>'bad','Active'=>'ok','Blocked'=>'bad','Open'=>'wait','Resolved'=>'ok'][$s]??'wait'; return "<span class='st st-$c'>$s</span>"; }
$SERVICES = [ // name, icon, success, pending, failed, amount
  ['AePS','bi-fingerprint',552,3,768,13000],
  ['Bill Payment','bi-receipt',41,2,5,18450],
  ['Money Transfer','bi-arrow-left-right',96,4,9,52300],
  ['Recharge','bi-phone',7,8,29,860],
  ['UTI PAN Card','bi-person-vcard',12,0,1,3600],
  ['Micro ATM','bi-credit-card-2-front',23,1,4,27800],
];
$TX = [];
$names=['AePS Withdrawal','Money Transfer','Mobile Recharge','Electricity Bill','PAN Application','Micro ATM'];
$sts=['Success','Success','Pending','Success','Failed','Success'];
for($i=0;$i<24;$i++){
  $TX[]=['id'=>'DMG'.(780120+$i*7),'date'=>date('d M Y, h:i A',strtotime("-".($i*47)." minutes")),
   'svc'=>$names[$i%6],'agent'=>['Rohit Sharma','Anita Verma','Imran Khan','Pooja Singh'][$i%4],
   'amt'=>[500,2000,199,1840,107,3000][$i%6]+$i*10,'st'=>$sts[($i*5)%6]];
}
$AGENTS=[];
$an=['Rohit Sharma','Anita Verma','Imran Khan','Pooja Singh','Vikas Yadav','Sunita Devi','Arjun Mishra','Neha Gupta'];
$ci=['Lucknow','Kanpur','Varanasi','Agra','Prayagraj','Meerut','Noida','Gorakhpur'];
foreach($an as $k=>$n) $AGENTS[]=['id'=>1042+$k,'name'=>$n,'phone'=>'98'.(10000000+$k*1234567),'city'=>$ci[$k],'bal'=>3200+$k*1875,'st'=>$k==5?'Blocked':'Active'];
