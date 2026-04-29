<?php
require_once 'config.php';

$items_query = "SELECT i.*, u.full_name as seller_name, c.name as category_name 
                FROM items i 
                LEFT JOIN users u ON i.user_id = u.id 
                LEFT JOIN categories c ON i.category_id = c.id 
                WHERE i.status = 'approved' ORDER BY i.created_at DESC LIMIT 6";
$items_result = $conn->query($items_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Souta.co — Thrift Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
  <div class="nav-container">
    <a href="index.php" class="logo">SOUTA.CO</a>
    <div class="nav-links">
      <a href="index.php" class="active">Home</a>
      <a href="shop.php">Shop</a>
      <a href="contact.php">Contact</a>
      <a href="login.php" class="btn btn-sm" style="margin-left:8px;">Login</a>
    </div>
  </div>
</nav>

<!-- Hero -->
<div class="hero">
  <div class="hero-inner">
    <h1>Pre-loved Finds,<br>Unbeatable Prices</h1>
    <p>Browse unique thrift items curated just for you</p>
    <a href="shop.php" class="hero-cta">Browse Shop</a>
  </div>
</div>

<!-- Features Strip -->
<div style="background:var(--off-white);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
  <div style="max-width:1280px;margin:0 auto;padding:24px 40px;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">
    <div style="text-align:center;">
      <div style="font-size:22px;margin-bottom:6px;">🎁</div>
      <div style="font-size:13px;font-weight:600;color:var(--black);">FREE Shipping</div>
      <div style="font-size:12px;color:var(--gray);margin-top:2px;">On every item, always</div>
    </div>
    <div style="text-align:center;">
      <div style="font-size:22px;margin-bottom:6px;">✅</div>
      <div style="font-size:13px;font-weight:600;color:var(--black);">Curated Quality</div>
      <div style="font-size:12px;color:var(--gray);margin-top:2px;">Every item reviewed by our team</div>
    </div>
    <div style="text-align:center;">
      <div style="font-size:22px;margin-bottom:6px;">💬</div>
      <div style="font-size:13px;font-weight:600;color:var(--black);">Easy Ordering</div>
      <div style="font-size:12px;color:var(--gray);margin-top:2px;">Just message us on Facebook</div>
    </div>
    <div style="text-align:center;">
      <div style="font-size:22px;margin-bottom:6px;">♻️</div>
      <div style="font-size:13px;font-weight:600;color:var(--black);">Sustainable Shopping</div>
      <div style="font-size:12px;color:var(--gray);margin-top:2px;">Give pre-loved items a new home</div>
    </div>
  </div>
</div>

<!-- Featured Items -->
<div class="container">
  <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:28px;">
    <div class="section-title" style="margin-bottom:0;">Featured Items</div>
    <a href="shop.php" style="font-size:13px;font-weight:600;color:var(--black);text-decoration:underline;text-underline-offset:3px;">View all →</a>
  </div>

  <div class="product-grid">
    <?php if ($items_result && $items_result->num_rows > 0): ?>
      <?php while($item = $items_result->fetch_assoc()): ?>
        <div class="product-card" onclick="openDetail(
            '<?php echo htmlspecialchars(addslashes($item['title'])); ?>',
            '<?php echo htmlspecialchars(addslashes($item['description'])); ?>',
            '<?php echo number_format($item['price'],2); ?>',
            '<?php echo htmlspecialchars(addslashes($item['category_name'])); ?>',
            '<?php echo htmlspecialchars(addslashes($item['condition_status'])); ?>',
            '<?php echo htmlspecialchars(addslashes($item['seller_name'])); ?>',
            '<?php echo htmlspecialchars(addslashes($item['image_url'])); ?>'
        )">
          <div class="product-image">
            <?php if (!empty($item['image_url'])): ?>
              <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
            <?php else: ?>
              <span style="color:var(--gray);font-size:13px;">No Image</span>
            <?php endif; ?>
            <span class="item-condition"><?php echo $item['condition_status']; ?></span>
          </div>
          <div class="product-info">
            <div class="product-category"><?php echo htmlspecialchars($item['category_name']); ?></div>
            <div class="product-title"><?php echo htmlspecialchars($item['title']); ?></div>
            <div class="item-footer">
              <div class="item-price">₱<?php echo number_format($item['price'],2); ?></div>
              <div class="item-seller">by <?php echo htmlspecialchars($item['seller_name']); ?></div>
            </div>
            <button class="btn-add-cart" onclick="event.stopPropagation();openDetail(
              '<?php echo htmlspecialchars(addslashes($item['title'])); ?>',
              '<?php echo htmlspecialchars(addslashes($item['description'])); ?>',
              '<?php echo number_format($item['price'],2); ?>',
              '<?php echo htmlspecialchars(addslashes($item['category_name'])); ?>',
              '<?php echo htmlspecialchars(addslashes($item['condition_status'])); ?>',
              '<?php echo htmlspecialchars(addslashes($item['seller_name'])); ?>',
              '<?php echo htmlspecialchars(addslashes($item['image_url'])); ?>'
            )">How to Order</button>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-items">
        <h3>No items yet</h3>
        <p>Check back soon for amazing thrift finds!</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- CTA Banner -->
<div style="background:var(--black);color:var(--white);text-align:center;padding:72px 40px;margin-top:40px;">
  <div style="font-family:var(--font-display);font-size:clamp(24px,4vw,40px);font-weight:600;margin-bottom:14px;letter-spacing:-0.02em;">Ready to find your next treasure?</div>
  <p style="color:rgba(255,255,255,.5);font-size:15px;margin-bottom:30px;">Browse our full collection of pre-loved items</p>
  <a href="shop.php" class="hero-cta">Shop Now</a>
</div>

<!-- Item Detail Modal -->
<div class="modal" id="detailModal">
  <div class="modal-content detail-modal">
    <button class="close-detail" onclick="closeDetail()">×</button>
    <div class="detail-layout">
      <div class="detail-images">
        <img id="dImg" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;">
        <div id="dNoImg" style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--gray);font-size:14px;">No Image</div>
      </div>
      <div class="detail-info">
        <div class="detail-category" id="dCat"></div>
        <div class="detail-title" id="dTitle"></div>
        <div class="detail-price" id="dPrice"></div>
        <div class="detail-divider"></div>
        <div class="detail-meta">
          <div class="detail-meta-row"><span class="lbl">Condition</span><span class="val" id="dCond"></span></div>
          <div class="detail-meta-row"><span class="lbl">Seller</span><span class="val" id="dSeller"></span></div>
        </div>
        <p class="detail-desc" id="dDesc"></p>
        <div class="how-to-order">
          <div class="how-to-order-heading">How to Order</div>
          <div class="hto-steps">
            <div class="hto-step"><span class="hto-num">1</span><span>Screenshot the item you want.</span></div>
            <div class="hto-step"><span class="hto-num">2</span><span>Send the screenshot to our official Facebook page <a href="https://www.facebook.com/suota.co" target="_blank" rel="noopener">Souta.co</a>.</span></div>
            <div class="hto-step"><span class="hto-num">3</span><span>Our team will assist you with the next steps to get your chosen items.</span></div>
          </div>
          <div class="free-ship">🎁 Bonus: FREE shipping on every item!</div>
        </div>
        <a href="https://www.facebook.com/suota.co" target="_blank" rel="noopener" class="btn btn-full" style="text-align:center;margin-top:4px;">Order via Facebook →</a>
      </div>
    </div>
  </div>
</div>

<footer style="margin-top:0;">© <?php echo date('Y'); ?> Souta.co — Pre-loved treasures, unbeatable prices.</footer>

<script>
function openDetail(title,desc,price,cat,cond,seller,img){
  document.getElementById('dCat').textContent    = cat;
  document.getElementById('dTitle').textContent  = title;
  document.getElementById('dPrice').textContent  = '₱'+price;
  document.getElementById('dCond').textContent   = cond;
  document.getElementById('dSeller').textContent = seller;
  document.getElementById('dDesc').textContent   = desc;
  const i=document.getElementById('dImg'), n=document.getElementById('dNoImg');
  if(img){ i.src=img; i.alt=title; i.style.display='block'; n.style.display='none'; }
  else   { i.style.display='none'; n.style.display='flex'; }
  document.getElementById('detailModal').classList.add('active');
}
function closeDetail(){ document.getElementById('detailModal').classList.remove('active'); }
document.getElementById('detailModal').addEventListener('click',function(e){ if(e.target===this)closeDetail(); });
</script>
</body>
</html>
