<?php
session_start();
require_once '../config.php';
require_once '../admin_helper.php';
requireAdmin();

$search = trim($_GET['search'] ?? '');
$where  = "WHERE is_admin = 0";
$params = [];
$types  = '';

if ($search !== '') {
    $where .= " AND (full_name LIKE ? OR email LIKE ? OR contact_number LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s; $params[] = $s;
    $types .= 'sss';
}

$sql  = "SELECT u.*,
           (SELECT COUNT(*) FROM items WHERE user_id=u.id) as total_items,
           (SELECT COUNT(*) FROM items WHERE user_id=u.id AND status='approved') as approved_items
         FROM users u $where ORDER BY u.created_at DESC";
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$users_result = $stmt->get_result();
$total = $users_result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users — Admin — Souta.co</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .toolbar { background:var(--white); border:1px solid var(--border); border-radius:var(--radius-lg); padding:16px 20px; margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; }
    .toolbar-left { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
    .results-count { font-size:13px; color:var(--gray); }
    .user-avatar { width:40px; height:40px; border-radius:50%; background:var(--black); color:var(--white); display:flex; align-items:center; justify-content:center; font-size:15px; font-weight:700; font-family:var(--font-display); flex-shrink:0; }
    .verified-badge { display:inline-block; padding:2px 8px; background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; border-radius:20px; font-size:10px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
    .unverified-badge { display:inline-block; padding:2px 8px; background:var(--light-gray); color:var(--gray); border:1px solid var(--border); border-radius:20px; font-size:10px; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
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
      <a href="approved_items.php">Approved Items</a>
      <a href="users.php" class="active">Users</a>
      <a href="post_item_admin.php">Post Item</a>
      <a href="../shop.php">Shop</a>
      <a href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <h1>All Users</h1>
  <p>Manage registered members</p>
</div>

<div class="container">
  <!-- Toolbar -->
  <form method="GET" action="">
    <div class="toolbar">
      <div class="toolbar-left">
        <input type="text" name="search" placeholder="Search name, email, or contact…" value="<?php echo htmlspecialchars($search); ?>" style="width:280px;">
        <button type="submit" class="btn btn-sm">Search</button>
        <?php if($search): ?>
          <a href="users.php" class="btn btn-outline btn-sm">Clear</a>
        <?php endif; ?>
      </div>
      <span class="results-count"><?php echo $total; ?> user<?php echo $total!==1?'s':''; ?> found</span>
    </div>
  </form>

  <!-- Table -->
  <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;">
    <?php if ($total > 0): ?>
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Contact</th>
              <th>Status</th>
              <th>Items Posted</th>
              <th>Items Approved</th>
              <th>Joined</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while($user=$users_result->fetch_assoc()): ?>
              <tr id="urow-<?php echo $user['id']; ?>">
                <td>
                  <div style="display:flex;align-items:center;gap:14px;">
                    <div class="user-avatar"><?php echo strtoupper(substr($user['full_name'],0,1)); ?></div>
                    <div>
                      <strong style="font-size:14px;color:var(--black);"><?php echo htmlspecialchars($user['full_name']); ?></strong><br>
                      <small style="color:var(--gray);"><?php echo htmlspecialchars($user['email']); ?></small>
                    </div>
                  </div>
                </td>
                <td style="font-size:13px;color:var(--dark-gray);"><?php echo htmlspecialchars($user['contact_number'] ?? '—'); ?></td>
                <td>
                  <?php if(!empty($user['is_verified']) && $user['is_verified']): ?>
                    <span class="verified-badge">Verified</span>
                  <?php else: ?>
                    <span class="unverified-badge">Unverified</span>
                  <?php endif; ?>
                </td>
                <td style="text-align:center;font-weight:600;"><?php echo $user['total_items']; ?></td>
                <td style="text-align:center;font-weight:600;color:var(--dark-gray);"><?php echo $user['approved_items']; ?></td>
                <td style="font-size:13px;color:var(--gray);"><?php echo date('M d, Y',strtotime($user['created_at'])); ?></td>
                <td>
                  <button class="btn-del" onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars(addslashes($user['full_name'])); ?>')">Delete</button>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="no-data">
        <h3>No users found</h3>
        <p><?php echo $search ? 'Try a different search term.' : 'No registered users yet.'; ?></p>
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

async function deleteUser(id, name){
  if(!confirm('Delete user "'+name+'"?\n\nThis will also delete all their posted items and cannot be undone.')) return;
  try{
    const r=await fetch('delete_user.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({user_id:id})});
    const d=await r.json();
    if(d.success){
      const row=document.getElementById('urow-'+id);
      row.style.opacity='0'; row.style.transition='.3s';
      setTimeout(()=>{ row.remove(); showToast('"'+name+'" deleted.'); },300);
    } else alert('Error: '+d.message);
  }catch{ alert('An error occurred.'); }
}
</script>
</body>
</html>
