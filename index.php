<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'ACN STORE | Gaming Top-Ups';
$products = [];
try { $products = db()->query("SELECT * FROM products WHERE is_active=1 ORDER BY sort_order,id DESC")->fetchAll(); } catch(Throwable $e) {}
require __DIR__ . '/includes/header.php';
?>
<section class="hero"><div class="eyebrow">OFFICIALLY REGISTERED • ACCOUNT CHEAP NEPAL</div><h1>Power up your<br><span style="color:var(--accent)">gaming experience.</span></h1><p>Fast, simple and reliable game top-ups and digital subscriptions. Choose your package and place an order with ACN STORE.</p><a class="btn" href="#products">Explore products →</a> <a class="btn secondary" href="<?= APP_URL ?>/track.php">Track an order</a></section>
<div class="section-head" id="products"><div><div class="eyebrow">ACN DIGITAL STORE</div><h2>Popular products</h2></div><span class="muted">Prices in NPR</span></div>
<?php if (!$products): ?><div class="notice">Products will appear here after the database is installed and products are added from the admin panel.</div><?php else: ?><div class="grid"><?php foreach($products as $p): ?><article class="product"><div class="game-icon"><?= e(mb_substr($p['name'],0,2)) ?></div><h3><?= e($p['name']) ?></h3><p class="muted"><?= e($p['description']) ?></p><div class="price"><?= money($p['price']) ?></div><a class="btn" href="<?= APP_URL ?>/order.php?product=<?= (int)$p['id'] ?>">Order now</a></article><?php endforeach; ?></div><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
