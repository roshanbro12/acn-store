<?php
require_once __DIR__ . '/includes/functions.php';
verify_csrf();
$id=(int)($_GET['product'] ?? $_POST['product_id'] ?? 0);
$q=db()->prepare('SELECT * FROM products WHERE id=? AND is_active=1');$q->execute([$id]);$product=$q->fetch();
if(!$product){http_response_code(404);exit('Product not found.');}
$error='';$success='';$createdRef='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $player=trim($_POST['player_id']??'');$zone=trim($_POST['zone_id']??'');$contact=trim($_POST['contact']??'');
  if($player===''||$contact==='') $error='Please enter your Player ID and contact number.';
  else {
    $ref='ACN'.date('ymd').strtoupper(bin2hex(random_bytes(3)));
    $ins=db()->prepare("INSERT INTO orders(order_ref,product_id,product_name,unit_price,player_id,zone_id,customer_contact,status) VALUES(?,?,?,?,?,?,?,'pending')");
    $ins->execute([$ref,$product['id'],$product['name'],$product['price'],$player,$zone,$contact]);
    $createdRef=$ref;$success="Order request created. Your reference is {$ref}.";
  }
}
$pageTitle='Order '.$product['name'];require __DIR__.'/includes/header.php';
?>
<div class="section-head"><div><div class="eyebrow">CHECKOUT</div><h2><?= e($product['name']) ?></h2></div><span class="price"><?= money($product['price']) ?></span></div>
<div class="panel" style="max-width:680px"><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="notice"><?=e($success)?></div><?php if(env_value('ESEWA_PRODUCT_CODE')!==''&&env_value('ESEWA_SECRET_KEY')!==''||env_value('KHALTI_SECRET_KEY')!==''):?><h3>Choose a payment method</h3><form method="post" action="<?=APP_URL?>/payments/start.php"><?=csrf_field()?><input type="hidden" name="order_ref" value="<?=e($createdRef)?>"><?php if(env_value('ESEWA_PRODUCT_CODE')!==''&&env_value('ESEWA_SECRET_KEY')!==''):?><label class="payment-choice"><input type="radio" name="gateway" value="esewa" required> Pay with eSewa</label><?php endif;?><?php if(env_value('KHALTI_SECRET_KEY')!==''):?><label class="payment-choice"><input type="radio" name="gateway" value="khalti" required> Pay with Khalti</label><?php endif;?><p><button class="btn">Continue to secure payment</button></p></form><?php else:?><p class="muted">Online payment is not configured yet. ACN STORE will confirm payment instructions separately.</p><?php endif;?><a class="btn secondary" href="<?=APP_URL?>/track.php">Track order</a><?php else:?><p class="muted">Enter the correct in-game details. Do not share your game password or OTP.</p><form method="post"><?=csrf_field()?><input type="hidden" name="product_id" value="<?=$id?>"><div class="field"><label>Player ID *</label><input name="player_id" required></div><div class="field"><label>Zone ID (if required)</label><input name="zone_id"></div><div class="field"><label>WhatsApp / contact number *</label><input name="contact" required></div><button class="btn">Submit order request</button></form><?php endif;?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
