<?php
require_once 'config.php';

$items_query = "SELECT i.*, u.full_name as seller_name, c.name as category_name 
                FROM items i 
                LEFT JOIN users u ON i.user_id = u.id 
                LEFT JOIN categories c ON i.category_id = c.id 
                WHERE i.status = 'approved' ORDER BY i.created_at DESC";
$items_result = $conn->query($items_query);

$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories_result = $conn->query($categories_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop — Souta.co</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
  <div class="nav-container">
    <a href="index.php" class="logo">SOUTA.CO</a>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="shop.php" class="active">Shop</a>
      <a href="contact.php">Contact</a>
      <a href="login.php" class="btn btn-sm" style="margin-left:8px;">Login</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <h1>Shop Thrift Items</h1>
  <p>Discover unique pre-loved treasures</p>
</div>

<div class="container">
  <!-- Filter Bar -->
  <div class="action-bar">
    <div class="filter-section">
      <select id="categoryFilter" onchange="filterItems()" style="width:auto;">
        <option value="">All Categories</option>
        <?php while($cat=$categories_result->fetch_assoc()): ?>
          <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
        <?php endwhile; ?>
      </select>
      <input type="text" id="searchInput" placeholder="Search items…" onkeyup="searchItems()" style="width:220px;">
    </div>
    <span id="countLabel" style="font-size:13px;color:var(--gray);"></span>
  </div>

  <!-- Grid -->
  <div class="items-grid" id="itemsGrid">
    <?php 
    $total = $items_result->num_rows;
    if ($total > 0): ?>
      <?php while($item = $items_result->fetch_assoc()): ?>
        <div class="item-card"
             data-category="<?php echo $item['category_id']; ?>"
             data-title="<?php echo htmlspecialchars(strtolower($item['title'])); ?>"
             onclick="openDetail(
               '<?php echo htmlspecialchars(addslashes($item['title'])); ?>',
               '<?php echo htmlspecialchars(addslashes($item['description'])); ?>',
               '<?php echo number_format($item['price'],2); ?>',
               '<?php echo htmlspecialchars(addslashes($item['category_name'])); ?>',
               '<?php echo htmlspecialchars(addslashes($item['condition_status'])); ?>',
               '<?php echo htmlspecialchars(addslashes($item['seller_name'])); ?>',
               '<?php echo htmlspecialchars(addslashes($item['image_url'])); ?>'
             )">
          <div class="item-image">
            <?php if (!empty($item['image_url'])): ?>
              <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
            <?php else: ?>
              <span style="color:var(--gray);font-size:13px;">No Image</span>
            <?php endif; ?>
            <span class="item-condition"><?php echo $item['condition_status']; ?></span>
          </div>
          <div class="item-info">
            <div class="item-category"><?php echo htmlspecialchars($item['category_name']); ?></div>
            <h3 class="item-title"><?php echo htmlspecialchars($item['title']); ?></h3>
            <p class="item-description"><?php echo htmlspecialchars($item['description']); ?></p>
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
        <h3>No items available yet</h3>
        <p>Check back soon!</p>
      </div>
    <?php endif; ?>
  </div>

  <div id="noResults" style="display:none;text-align:center;padding:60px 20px;color:var(--gray);">
    <h3 style="font-family:var(--font-display);font-size:20px;color:var(--black);margin-bottom:8px;">No items match your search</h3>
    <p>Try a different keyword or category.</p>
  </div>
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

<footer>© <?php echo date('Y'); ?> Souta.co — Pre-loved treasures, unbeatable prices.</footer>

<script>
const totalItems = <?php echo $total; ?>;
updateCount(totalItems);

function updateCount(n){
  document.getElementById('countLabel').textContent = n + ' item' + (n!==1?'s':'') + ' found';
}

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

function applyFilters(){
  const cat = document.getElementById('categoryFilter').value;
  const q   = document.getElementById('searchInput').value.toLowerCase().trim();
  const cards = document.querySelectorAll('.item-card');
  let visible = 0;
  cards.forEach(c=>{
    const matchCat = cat==='' || c.dataset.category===cat;
    const matchQ   = q==='' || c.dataset.title.includes(q);
    const show = matchCat && matchQ;
    c.style.display = show ? '' : 'none';
    if(show) visible++;
  });
  updateCount(visible);
  document.getElementById('noResults').style.display = visible===0 ? 'block' : 'none';
  document.getElementById('itemsGrid').style.display = visible===0 ? 'none' : '';
}

function filterItems(){ applyFilters(); }
function searchItems(){ applyFilters(); }
</script>
</body>
</html>
