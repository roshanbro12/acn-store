<?php
require_once dirname(__DIR__).'/includes/functions.php';admin_required();verify_csrf();
$message='';
$allowed=['store_tagline','whatsapp_number','support_email','payment_instructions','announcement'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='settings'){
  foreach($allowed as $key){$value=trim((string)($_POST[$key]??''));$q=db()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');$q->execute([$key,$value]);}
  admin_log('content.settings.update');header('Location: content.php?saved=1');exit;
 }
 if($action==='banner'){
  $id=(int)($_POST['id']??0);$title=trim((string)($_POST['title']??''));$subtitle=trim((string)($_POST['subtitle']??''));$image=trim((string)($_POST['image_url']??''));$link=trim((string)($_POST['link_url']??''));$active=isset($_POST['is_active'])?1:0;
  if($id){$existing=db()->prepare('SELECT image_url FROM banners WHERE id=?');$existing->execute([$id]);$existingImage=(string)($existing->fetchColumn()?:'');if($image===''&&$existingImage!=='')$image=$existingImage;}
  $uploadError='';$file=$_FILES['banner_file']??null;
  if(is_array($file)&&($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
   if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||($file['size']??0)>5*1024*1024){$uploadError='Banner upload failed or exceeds the 5 MB limit.';}
   else{$tmp=(string)$file['tmp_name'];$info=@getimagesize($tmp);$mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);$extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if(!$info||!isset($extensions[$mime])){$uploadError='Only valid JPG, PNG, and WebP image files are allowed.';}
    else{$dir=dirname(__DIR__).'/uploads/banners';if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))$uploadError='Could not create the banner upload folder.';
     else{$filename=bin2hex(random_bytes(16)).'.'.$extensions[$mime];if(move_uploaded_file($tmp,$dir.'/'.$filename))$image=rtrim((string)(parse_url(APP_URL,PHP_URL_PATH)?:''),'/').'/uploads/banners/'.$filename;else $uploadError='Could not save the uploaded banner.';}
    }
   }
  }
  $localPrefix=rtrim((string)(parse_url(APP_URL,PHP_URL_PATH)?:''),'/').'/uploads/banners/';$validImage=(str_starts_with($image,$localPrefix)&&!str_contains($image,'..'))||(filter_var($image,FILTER_VALIDATE_URL)&&str_starts_with(strtolower($image),'https://'));
  $validLink=$link===''||(filter_var($link,FILTER_VALIDATE_URL)&&str_starts_with(strtolower($link),'https://'))||(str_starts_with($link,'/')&&!str_starts_with($link,'//'));
  if($uploadError===''){$message=$title!==''&&$validImage&&$validLink?'': 'Please enter a title, a valid image URL or upload, and a valid link.';}
  else $message=$uploadError;
  if($message===''&&$title!==''){if($id){$q=db()->prepare('UPDATE banners SET title=?,subtitle=?,image_url=?,link_url=?,is_active=? WHERE id=?');$q->execute([$title,$subtitle,$image,$link,$active,$id]);}else{$q=db()->prepare('INSERT INTO banners(title,subtitle,image_url,link_url,is_active) VALUES(?,?,?,?,?)');$q->execute([$title,$subtitle,$image,$link,$active]);}admin_log('content.banner.save',$title);}
  if($message===''){header('Location: content.php');exit;}
 }
 if($action==='delete_banner'){$q=db()->prepare('DELETE FROM banners WHERE id=?');$q->execute([(int)($_POST['id']??0)]);admin_log('content.banner.delete',(string)($_POST['id']??''));header('Location: content.php');exit;}
}
$edit=null;if(isset($_GET['edit_banner'])){$q=db()->prepare('SELECT * FROM banners WHERE id=?');$q->execute([(int)$_GET['edit_banner']]);$edit=$q->fetch();}
$banners=db()->query('SELECT * FROM banners ORDER BY sort_order,id DESC')->fetchAll();
$pageTitle='Store content';require dirname(__DIR__).'/includes/header.php';
?>
<div class="section-head"><div><div class="eyebrow">STORE CONTENT</div><h2>Banners & store settings</h2></div></div>
<div class="admin-layout"><aside class="sidebar"><a href="dashboard.php">Dashboard</a><a href="products.php">Products & prices</a><a href="orders.php">Orders</a><a href="content.php">Banners & settings</a><a href="../developer/index.php">Developer mode</a><a href="logout.php">Logout</a></aside><section>
<?php if(isset($_GET['saved'])):?><div class="notice">Store settings saved.</div><?php endif;?><?php if($message!==''):?><div class="notice error"><?=e($message)?></div><?php endif;?>
<div class="panel"><h3>Store information</h3><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="settings">
<?php foreach(['store_tagline'=>'Store tagline','whatsapp_number'=>'WhatsApp number (international format)','support_email'=>'Support email','payment_instructions'=>'Payment instructions','announcement'=>'Homepage announcement'] as $key=>$label):?><div class="field"><label><?=e($label)?></label><?php if(in_array($key,['payment_instructions','announcement'],true)):?><textarea name="<?=e($key)?>" rows="3"><?=e(setting($key))?></textarea><?php else:?><input name="<?=e($key)?>" value="<?=e(setting($key))?>"><?php endif;?></div><?php endforeach;?>
<button class="btn">Save store settings</button></form></div>
<div class="panel" style="margin-top:18px"><h3><?=$edit?'Edit banner':'Add homepage banner'?></h3><p class="muted small">Use a public HTTPS image URL. Recommended banner ratio: 8:3 (1600 × 600).</p><form method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="action" value="banner"><input type="hidden" name="id" value="<?=e($edit['id']??'')?>"><div class="field"><label>Banner title</label><input name="title" required value="<?=e($edit['title']??'')?>"></div><div class="field"><label>Subtitle</label><input name="subtitle" value="<?=e($edit['subtitle']??'')?>"></div><div class="field"><label>Upload banner image (JPG, PNG, WebP; max 5 MB)</label><input type="file" name="banner_file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div><div class="field"><label>Or image URL (HTTPS)</label><input type="text" name="image_url" placeholder="https://..." value="<?=e($edit['image_url']??'')?>"></div><div class="field"><label>Click-through link (optional)</label><input name="link_url" value="<?=e($edit['link_url']??'')?>"></div><label><input type="checkbox" name="is_active" <?=(!isset($edit['is_active'])||(int)$edit['is_active']===1)?'checked':''?>> Show on homepage</label><p><button class="btn">Save banner</button> <a class="btn secondary" href="content.php">Clear</a></p></form></div>
<div class="panel" style="margin-top:18px"><h3>Homepage banners</h3><?php if(!$banners):?><p class="muted">No banners added yet.</p><?php else:?><div class="table-wrap"><table><tr><th>Preview</th><th>Title</th><th>Visible</th><th>Actions</th></tr><?php foreach($banners as $b):?><tr><td><img src="<?=e($b['image_url'])?>" alt="" style="width:110px;height:42px;object-fit:cover;border-radius:6px"></td><td><?=e($b['title'])?></td><td><?=$b['is_active']?'Yes':'No'?></td><td><a href="?edit_banner=<?=$b['id']?>">Edit</a> <form method="post" style="display:inline" onsubmit="return confirm('Delete this banner?')"><?=csrf_field()?><input type="hidden" name="action" value="delete_banner"><input type="hidden" name="id" value="<?=$b['id']?>"><button class="danger" style="background:none;border:0;cursor:pointer">Delete</button></form></td></tr><?php endforeach;?></table></div><?php endif;?></div>
</section></div><?php require dirname(__DIR__).'/includes/footer.php';?>