<div class="col"><article class="product-card h-100">
<a href="<?= APP_URL ?>/product.php?id=<?= (int)$p['id'] ?>" class="product-photo"><img src="<?= e(product_image($p['image'] ?? null)) ?>" alt="<?= e($p['name']) ?>" loading="lazy"></a>
<div class="p-3"><div class="small text-muted"><?= e($p['category_name'] ?? '') ?></div>
<h3 class="h6 mt-1"><a class="text-decoration-none text-dark" href="<?= APP_URL ?>/product.php?id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></h3>
<div class="d-flex align-items-center justify-content-between"><strong><?= money($p['price']) ?></strong><?php if ((float)$p['compare_price'] > (float)$p['price']): ?><del class="small text-muted"><?= money($p['compare_price']) ?></del><?php endif; ?></div>
<form method="post" action="<?= APP_URL ?>/cart.php" class="mt-3"><?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-outline-dark w-100" <?= (int)$p['stock'] < 1 ? 'disabled' : '' ?>><?= (int)$p['stock'] < 1 ? 'Out of stock' : 'Add to cart' ?></button></form>
</div></article></div>
