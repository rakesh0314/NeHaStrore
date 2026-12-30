<?php
require_once __DIR__.'/includes/bootstrap.php';
$where=["p.status='active'"]; $params=[];
if (!empty($_GET['category'])) {$where[]='p.category_id=?';$params[]=(int)$_GET['category'];}
if (!empty($_GET['q'])) {$where[]='(p.name LIKE ? OR p.description LIKE ?)';$params[]='%'.trim($_GET['q']).'%';$params[]='%'.trim($_GET['q']).'%';}
$sql="SELECT p.*,c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE ".implode(' AND ',$where)." ORDER BY p.is_featured DESC,p.id DESC";
$stmt=db()->prepare($sql);$stmt->execute($params);$products=$stmt->fetchAll();
$categories=db()->query("SELECT id,name FROM categories WHERE status='active' ORDER BY name")->fetchAll();
$pageTitle='Shop';require __DIR__.'/includes/header.php';?>
<div class="container py-5"><div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><div class="eyebrow">Find your favourites</div><h1 class="section-title">Shop collection</h1></div><form class="d-flex gap-2" method="get"><input class="form-control" name="q" value="<?= e($_GET['q']??'') ?>" placeholder="Search products..."><button class="btn btn-dark">Search</button></form></div>
<div class="d-flex flex-wrap gap-2 mb-4"><a class="btn btn-sm btn-outline-secondary" href="products.php">All</a><?php foreach($categories as $c): ?><a class="btn btn-sm btn-outline-secondary" href="?category=<?= (int)$c['id'] ?>"><?= e($c['name']) ?></a><?php endforeach; ?></div>
<?php if(!$products): ?><div class="text-center py-5"><h3>No products found</h3><a href="products.php">Clear filters</a></div><?php else: ?><div class="row row-cols-2 row-cols-lg-4 g-3"><?php foreach($products as $p) require __DIR__.'/includes/product-card.php'; ?></div><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>