<?php
session_start();
require_once '../config.php';
require_once '../admin_helper.php';
requireAdmin();
$categories_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post Item — Admin — Souta.co</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<nav>
  <div class="nav-container">
    <a href="../index.php" class="logo">SOUTA.CO <span style="font-size:11px;background:var(--black);color:var(--white);padding:2px 8px;border-radius:20px;letter-spacing:.06em;font-family:var(--font-body);">ADMIN</span></a>
    <div class="nav-links">
      <a href="dashboard.php">Dashboard</a>
      <a href="post_item_admin.php" class="active">Post Item</a>
      <a href="../shop.php">Shop</a>
      <a href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <h1>Post New Item</h1>
  <p>Items posted by admin are automatically approved</p>
</div>

<div class="container" style="max-width:640px;">
  <div class="settings-card">
    <div class="alert alert-success" style="margin-bottom:20px;">Admin posts appear in the shop immediately without review.</div>
    <div id="message"></div>
    <form id="postForm" enctype="multipart/form-data">
      <div class="form-group">
        <label>Item Title *</label>
        <input type="text" name="title" required placeholder="e.g., Vintage Leather Jacket">
      </div>
      <div class="form-group">
        <label>Category *</label>
        <select name="category_id" required>
          <option value="">Select a category</option>
          <?php while($cat=$categories_result->fetch_assoc()): ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Description *</label>
        <textarea name="description" required placeholder="Describe the item in detail…" style="min-height:120px;"></textarea>
      </div>
      <div class="form-group">
        <label>Price (₱) *</label>
        <input type="number" name="price" required min="0" step="0.01" placeholder="0.00">
      </div>
      <div class="form-group">
        <label>Condition *</label>
        <select name="condition_status" required>
          <option value="Excellent">Excellent — Like new</option>
          <option value="Good" selected>Good — Light wear</option>
          <option value="Fair">Fair — Noticeable wear</option>
          <option value="Poor">Poor — Significant wear</option>
        </select>
      </div>
      <div class="form-group">
        <label>Item Photo</label>
        <input type="file" id="item_image" name="item_image" accept="image/*" style="display:none;">
        <div class="image-upload-area" onclick="document.getElementById('item_image').click()">
          <div id="prevWrap">
            <div class="upload-placeholder">
              <div class="upload-icon">📷</div>
              <p>Click to upload photo</p>
              <small>JPG, PNG, WebP · Max 5MB</small>
            </div>
            <img id="imgPrev" style="display:none;max-width:100%;border-radius:4px;">
          </div>
        </div>
      </div>
      <button type="submit" class="btn btn-full" style="margin-top:8px;">Post Item Now</button>
    </form>
  </div>
</div>

<footer>© <?php echo date('Y'); ?> Souta.co Admin Panel</footer>

<script>
document.getElementById('item_image').addEventListener('change',function(e){
  const f=e.target.files[0]; if(!f)return;
  const r=new FileReader();
  r.onload=function(ev){
    const p=document.getElementById('imgPrev'), ph=document.querySelector('.upload-placeholder');
    p.src=ev.target.result; p.style.display='block'; if(ph)ph.style.display='none';
  };
  r.readAsDataURL(f);
});

document.getElementById('postForm').addEventListener('submit',async function(e){
  e.preventDefault();
  const fd=new FormData(this); const msg=document.getElementById('message');
  try{
    const r=await fetch('../post_item.php',{method:'POST',body:fd});
    const d=await r.json();
    if(d.success){ msg.innerHTML='<div class="alert alert-success">'+d.message+' Redirecting…</div>'; setTimeout(()=>window.location.href='../shop.php',2000); }
    else msg.innerHTML='<div class="alert alert-error">'+d.message+'</div>';
  }catch{ msg.innerHTML='<div class="alert alert-error">An error occurred.</div>'; }
});
</script>
</body>
</html>
