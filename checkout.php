<?php
require_once __DIR__.'/includes/bootstrap.php';require_login();
$cart=$_SESSION['cart']??[];if(!$cart)redirect('cart.php');
$ids=array_keys($cart);$in=implode(',',array_fill(0,count($ids),'?'));$s=db()->prepare("SELECT * FROM products WHERE id IN ($in) AND status='active'");$s->execute($ids);$products=$s->fetchAll();$total=0;foreach($products as $p)$total+=(float)$p['price']*(int)$cart[$p['id']];
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$phone=trim($_POST['phone']??'');$address=trim($_POST['address']??'');$city=trim($_POST['city']??'');$state=trim($_POST['state']??'');$pin=trim($_POST['pincode']??'');
 if(!$name||!preg_match('/^[0-9+\-\s]{10,15}$/',$phone)||!$address||!$city||!$state||!preg_match('/^\d{6}$/',$pin))$error='Please enter valid contact and delivery details.';
 else try{$pdo=db();$pdo->beginTransaction();foreach($products as $p){if((int)$p['stock']<(int)$cart[$p['id']])throw new RuntimeException('Insufficient stock for '.$p['name']);}
 $ins=$pdo->prepare("INSERT INTO orders(user_id,order_number,customer_name,phone,address,city,state,pincode,subtotal,total,payment_method,status) VALUES(?,?,?,?,?,?,?,?,?,?,'cod','pending')");
 $number='NHS'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
 $ins->execute([current_user()['id'],$number,$name,$phone,$address,$city,$state,$pin,$total,$total]);$orderId=(int)$pdo->lastInsertId();
 $oi=$pdo->prepare("INSERT INTO order_items(order_id,product_id,product_name,sku,price,quantity,line_total) VALUES(?,?,?,?,?,?,?)");
 $up=$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=?");
 foreach($products as $p){$q=(int)$cart[$p['id']];$oi->execute([$orderId,$p['id'],$p['name'],$p['sku'],$p['price'],$q,$p['price']*$q]);$up->execute([$q,$p['id']]);}
 $pdo->commit();unset($_SESSION['cart']);redirect('orders.php?placed='.$number);
 }catch(Throwable $ex){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();$error=APP_DEBUG?$ex->getMessage():'Could not place order. Please try again.';}
}
$pageTitle='Checkout';require __DIR__.'/includes/header.php';?>
<div class="container py-5"><h1 class="section-title mb-4">Checkout</h1><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><div class="row g-4"><div class="col-lg-7"><form method="post" class="stat"><?= csrf_field() ?><h4>Delivery details</h4><div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name" required value="<?= e(current_user()['name']) ?>"></div><div class="mb-3"><label class="form-label">Phone number</label><input class="form-control" name="phone" required></div><div class="mb-3"><label class="form-label">Full address</label><textarea class="form-control" name="address" rows="3" required></textarea></div><div class="row"><div class="col-md-6 mb-3"><label class="form-label">City</label><input class="form-control" name="city" required></div><div class="col-md-6 mb-3"><label class="form-label">State</label><input class="form-control" name="state" required></div><div class="col-md-6 mb-3"><label class="form-label">PIN code</label><input class="form-control" name="pincode" inputmode="numeric" pattern="[0-9]{6}" required></div></div><div class="alert alert-light border">Payment: <strong>Cash on Delivery</strong></div><button class="btn btn-accent btn-lg w-100">Place COD order</button></form></div><div class="col-lg-5"><div class="stat"><h4>Order summary</h4><?php foreach($products as $p): ?><div class="d-flex justify-content-between py-2"><span><?= e($p['name']) ?> × <?= (int)$cart[$p['id']] ?></span><strong><?= money($p['price']*$cart[$p['id']]) ?></strong></div><?php endforeach; ?><hr><div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong><?= money($total) ?></strong></div></div></div></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>