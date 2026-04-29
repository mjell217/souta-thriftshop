<?php
session_start();
require_once '../config.php';
require_once '../admin_helper.php';
requireAdmin();

// Handle search/filter
$search   = trim($_GET['search'] ?? '');
$category = intval($_GET['category'] ?? 0);

$where = "WHERE i.status = 'approved'";
$params = [];
$types  = '';

if ($search !== '') {
    $where .= " AND (i.title LIKE ? OR u.full_name LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s;
    $types .= 'ss';
}
if ($category > 0) {
    $where .= " AND i.category_id = ?";
    $params[] = $category;
    $types .= 'i';
}

$sql = "SELECT i.*, u.full_name as seller_name, c.name as category_name
        FROM items i
        LEFT JOIN users u ON i.user_id = u.id
        LEFT JOIN categories c ON i.category_id = c.id
        $where ORDER BY i.created_at DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$items_result = $stmt->get_result();

$total = $items_result->num_rows;
$categories_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Approved Items — Admin — Souta.co</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .toolbar { background:var(--white); border:1px solid var(--border); border-radius:var(--radius-lg); padding:16px 20px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; }
    .toolbar-left { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
    .results-count { font-size:13px; color:var(--gray); }
    .item-thumb { width:52px; height:52px; border-radius:var(--radius); background:var(--light-gray); overflow:hidden; flex-shrink:0; }
    .item-thumb img { width:100%;height:100%;object-fit:cover; }
    .btn-del { padding:6px 14px; background:transparent; color:#991b1b; border:1px solid #fecaca; border-radius:var(--radius); font-size:12px; font-weight:600; font-family:var(--font-body); cursor:pointer; transition:.15s; }
    .btn-del:hover { background:#fef2f2; border-color:#991b1b; }
    .no-data { padding:48px; text-align:center; color:var(--gray); font-size:14px; }
    .no-data h3 { font-family:var(--font-display); font-size:20px; color:var(--black); margin-bottom:8px; }
    .toast { position:fixed; bottom:28px; right:28px; background:var(--black); color:var(--white); padding:13px 20px; border-radius:var(--radius); font-size:14px; font-weight:500; z-index:9999; opacity:0; transform:translateY(10px); transition:.3s; pointer-events:none; }
    .toast.show { opacity:1; transform:translateY(0); }
  </style>
</head>
<body>

<nav>
  <div class="nav-container">
    <a href="../index.php" class="logo">SOUTA.CO <span style="font-size:11px;background:var(--black);color:var(--white);padding:2px 8px;border-radius:20px;letter-spacing:.06em;font-family:var(--font-body);">ADMIN</span></a>
    <div class="nav-links">
      <a href="dashboard.php">Dashboard</a>
      <a href="approved_items.php" class="active">Approved Items</a>
      <a href="users.php">Users</a>
      <a href="post_item_admin.php">Post Item</a>
      <a href="../shop.php">Shop</a>
      <a href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <h1>Approved Items</h1>
  <p>Manage all live items in the shop</p>
</div>

<div class="container">
  <!-- Toolbar -->
  <form method="GET" action="">
    <div class="toolbar">
      <div class="toolbar-left">
        <input type="text" name="search" placeholder="Search title or seller…" value="<?php echo htmlspecialchars($search); ?>" style="width:220px;">
        <select name="category" style="width:auto;">
          <option value="0">All Categories</option>
          <?php $categories_result->data_seek(0); while($cat=$categories_result->fetch_assoc()): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo $category==$cat['id']?'selected':''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
          <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-sm">Filter</button>
        <?php if($search||$category): ?>
          <a href="approved_items.php" class="btn btn-outline btn-sm">Clear</a>
        <?php endif; ?>
      </div>
      <span class="results-count"><?php echo $total; ?> item<?php echo $total!==1?'s':''; ?> found</span>
    </div>
  </form>

  <!-- Table -->
  <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;">
    <?php if ($total > 0): ?>
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>Item</th>
              <th>Seller</th>
              <th>Category</th>
              <th>Condition</th>
              <th>Price</th>
              <th>Posted</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while($item=$items_result->fetch_assoc()): ?>
              <tr id="row-<?php echo $item['id']; ?>">
                <td>
                  <div style="display:flex;align-items:center;gap:14px;">
                    <div class="item-thumb">
                      <?php if(!empty($item['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="">
                      <?php endif; ?>
                    </div>
                    <div>
                      <strong style="font-size:14px;color:var(--black);"><?php echo htmlspecialchars($item['title']); ?></strong><br>
                      <small style="color:var(--gray);"><?php echo htmlspecialchars(substr($item['description'],0,55)); ?>…</small>
                    </div>
                  </div>
                </td>
                <td style="font-size:14px;"><?php echo htmlspecialchars($item['seller_name']); ?></td>
                <td style="font-size:13px;color:var(--gray);"><?php echo htmlspecialchars($item['category_name']); ?></td>
                <td style="font-size:13px;"><?php echo htmlspecialchars($item['condition_status']); ?></td>
                <td><strong>₱<?php echo number_format($item['price'],2); ?></strong></td>
                <td style="font-size:13px;color:var(--gray);"><?php echo date('M d, Y',strtotime($item['created_at'])); ?></td>
                <td>
                  <button class="btn-del" onclick="deleteItem(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars(addslashes($item['title'])); ?>')">Delete</button>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="no-data">
        <h3>No approved items found</h3>
        <p><?php echo ($search||$category) ? 'Try adjusting your filters.' : 'No items have been approved yet.'; ?></p>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="toast" id="toast"></div>
<footer>© <?php echo date('Y'); ?> Souta.co Admin Panel</footer>

<script>
function showToast(msg){
  const t=document.getElementById('toast'); t.textContent=msg; t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),2800);
}

async function deleteItem(id, title){
  if(!confirm('Delete "'+title+'"?\n\nThis will permanently remove it from the shop and cannot be undone.')) return;
  try{
    const r=await fetch('delete_item_admin.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({item_id:id})});
    const d=await r.json();
    if(d.success){
      const row=document.getElementById('row-'+id);
      row.style.opacity='0'; row.style.transition='.3s';
      setTimeout(()=>{ row.remove(); showToast('"'+title+'" deleted.'); },300);
    } else alert('Error: '+d.message);
  }catch{ alert('An error occurred.'); }
}
</script>
</body>
</html>
