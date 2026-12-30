<?php
require_once __DIR__.'/_layout.php';
$stats=[];foreach(['products'=>'SELECT COUNT(*) FROM products','categories'=>'SELECT COUNT(*) FROM categories','orders'=>'SELECT COUNT(*) FROM orders','customers'=>"SELECT COUNT(*) FROM users WHERE role='customer'"] as $key=>$sql)$stats[$key]=(int)db()->query($sql)->fetchColumn();
$recent=db()->query("SELECT order_number,customer_name,total,status,created_at FROM orders ORDER BY id DESC LIMIT 8")->fetchAll();
admin_header('Dashboard');?>
<div class="row g-3 mb-4"><?php foreach($stats as $label=>$value): ?><div class="col-6 col-lg-3"><div class="stat"><div class="small text-muted text-capitalize"><?= e($label) ?></div><div class="display-6 fw-semibold"><?= $value ?></div></div></div><?php endforeach; ?></div>
<h2 class="h4">Recent orders</h2><div class="table-responsive"><table class="table"><thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead><tbody><?php foreach($recent as $o): ?><tr><td><?= e($o['order_number']) ?></td><td><?= e($o['customer_name']) ?></td><td><?= money($o['total']) ?></td><td><?= e(ucfirst($o['status'])) ?></td><td><?= e(date('d M Y',strtotime($o['created_at']))) ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php admin_footer(); ?>