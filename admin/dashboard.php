<?php
session_start();
require_once '../config.php';
require_once '../admin_helper.php';
requireAdmin();

$week_start = date('Y-m-d', strtotime('monday this week'));
$week_end   = date('Y-m-d', strtotime('sunday this week'));
$weekly_items  = $conn->query("SELECT COUNT(*) as count FROM items WHERE DATE(created_at) >= '$week_start' AND DATE(created_at) <= '$week_end'")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) as count FROM items WHERE status = 'pending'")->fetch_assoc()['count'];
$approved_count= $conn->query("SELECT COUNT(*) as count FROM items WHERE status = 'approved'")->fetch_assoc()['count'];
$users_count   = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_admin = 0")->fetch_assoc()['count'];

$daily_data = [];
for($i=0;$i<7;$i++) $daily_data[date('Y-m-d',strtotime($week_start." +$i days"))]=0;
$dr = $conn->query("SELECT DATE(created_at) as date, COUNT(*) as count FROM items WHERE DATE(created_at) >= '$week_start' GROUP BY DATE(created_at) ORDER BY date ASC");
while($row=$dr->fetch_assoc()) $daily_data[$row['date']]=$row['count'];

$pending_items_result = $conn->query("SELECT i.*, u.full_name as seller_name, c.name as category_name FROM items i LEFT JOIN users u ON i.user_id=u.id LEFT JOIN categories c ON i.category_id=c.id WHERE i.status='pending' ORDER BY i.created_at DESC");
$messages_result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — Souta.co</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .admin-stats { display:grid; grid-template-columns:repeat(auto-fill,minmax(190px,1fr)); gap:16px; margin-bottom:36px; }
    .admin-stat { background:var(--white); border:1px solid var(--border); border-radius:var(--radius-lg); padding:24px; cursor:pointer; transition:.2s; text-decoration:none; display:block; }
    .admin-stat:hover { border-color:var(--black); transform:translateY(-2px); box-shadow:var(--shadow-lg); }
    .admin-stat .icon { font-size:22px; margin-bottom:10px; }
    .admin-stat .num { font-family:var(--font-display); font-size:34px; font-weight:700; color:var(--black); }
    .admin-stat .lbl { font-size:12px; color:var(--gray); margin-top:4px; text-transform:uppercase; letter-spacing:.06em; font-weight:600; }
    .section { background:var(--white); border:1px solid var(--border); border-radius:var(--radius-lg); padding:28px; margin-bottom:24px; }
    .section-hdr { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:16px; border-bottom:1px solid var(--border); }
    .section-hdr h2 { font-family:var(--font-display); font-size:18px; color:var(--black); }
    .bar-chart { display:flex; align-items:flex-end; gap:12px; height:120px; }
    .bar-item { flex:1; display:flex; flex-direction:column; align-items:center; gap:6px; height:100%; justify-content:flex-end; }
    .bar { background:var(--black); border-radius:3px 3px 0 0; width:100%; min-height:6px; position:relative; display:flex; align-items:flex-start; justify-content:center; }
    .bar-val { font-size:11px; color:var(--white); font-weight:700; padding-top:3px; }
    .bar-lbl { font-size:11px; color:var(--gray); font-weight:600; }
    .item-thumb { width:44px; height:44px; border-radius:var(--radius); background:var(--light-gray); overflow:hidden; flex-shrink:0; }
    .item-thumb img { width:100%;height:100%;object-fit:cover; }
    .action-btns { display:flex; gap:8px; }
    .btn-approve { padding:6px 12px; background:var(--black); color:var(--white); border:none; border-radius:var(--radius); font-size:12px; font-weight:600; font-family:var(--font-body); cursor:pointer; transition:.15s; }
    .btn-approve:hover { background:var(--dark-gray); }
    .btn-reject { padding:6px 12px; background:transparent; color:var(--dark-gray); border:1px solid var(--border); border-radius:var(--radius); font-size:12px; font-weight:600; font-family:var(--font-body); cursor:pointer; transition:.15s; }
    .btn-reject:hover { border-color:var(--black); color:var(--black); }
    .no-data { padding:32px; text-align:center; color:var(--gray); font-size:14px; }
    .msg-item { padding:16px 0; border-bottom:1px solid var(--border); }
    .msg-item:last-child { border-bottom:none; }
    .msg-subj { font-weight:600; font-size:14px; color:var(--black); margin-bottom:2px; }
    .msg-from { font-size:12px; color:var(--gray); margin-bottom:6px; }
    .msg-preview { font-size:13px; color:var(--dark-gray); line-height:1.5; }
    .msg-date { font-size:11px; color:var(--gray); float:right; }
  </style>
</head>
<body>

<nav>
  <div class="nav-container">
    <a href="../index.php" class="logo">SOUTA.CO <span style="font-size:11px;background:var(--black);color:var(--white);padding:2px 8px;border-radius:20px;letter-spacing:.06em;font-family:var(--font-body);">ADMIN</span></a>
    <div class="nav-links">
      <a href="dashboard.php" class="active">Dashboard</a>
      <a href="approved_items.php">Approved Items</a>
      <a href="users.php">Users</a>
      <a href="post_item_admin.php">Post Item</a>
      <a href="../shop.php">Shop</a>
      <a href="../logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="page-header">
  <h1>Admin Dashboard</h1>
  <p>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
</div>

<div class="container">
  <div class="admin-stats">
    <div class="admin-stat"><div class="icon">📊</div><div class="num"><?php echo $weekly_items; ?></div><div class="lbl">This Week</div></div>
    <a href="dashboard.php#pending" class="admin-stat"><div class="icon">⏳</div><div class="num"><?php echo $pending_count; ?></div><div class="lbl">Pending</div></a>
    <a href="approved_items.php" class="admin-stat"><div class="icon">✅</div><div class="num"><?php echo $approved_count; ?></div><div class="lbl">Approved</div></a>
    <a href="users.php" class="admin-stat"><div class="icon">👥</div><div class="num"><?php echo $users_count; ?></div><div class="lbl">Users</div></a>
  </div>

  <!-- Chart -->
  <div class="section">
    <div class="section-hdr"><h2>Weekly Posts Activity</h2></div>
    <div class="bar-chart">
      <?php $max=max($daily_data)?:1; $days=['Mon','Tue','Wed','Thu','Fri','Sat','Sun']; $i=0;
      foreach($daily_data as $date=>$count):
        $h=($count/$max)*100; ?>
        <div class="bar-item">
          <div class="bar" style="height:<?php echo max($h,5); ?>%">
            <?php if($count>0): ?><span class="bar-val"><?php echo $count; ?></span><?php endif; ?>
          </div>
          <div class="bar-lbl"><?php echo $days[$i]; ?></div>
        </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>

  <!-- Pending Items -->
  <div class="section" id="pending">
    <div class="section-hdr">
      <h2>Pending Approvals</h2>
      <span class="badge badge-pending"><?php echo $pending_count; ?> pending</span>
    </div>
    <?php if ($pending_items_result->num_rows > 0): ?>
      <div style="overflow-x:auto;">
        <table class="data-table">
          <thead>
            <tr><th>Item</th><th>Seller</th><th>Category</th><th>Price</th><th>Posted</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php while($item=$pending_items_result->fetch_assoc()): ?>
              <tr>
                <td>
                  <div style="display:flex;align-items:center;gap:12px;">
                    <div class="item-thumb"><?php if(!empty($item['image_url'])): ?><img src="<?php echo htmlspecialchars($item['image_url']); ?>"><?php endif; ?></div>
                    <div>
                      <strong style="font-size:14px;"><?php echo htmlspecialchars($item['title']); ?></strong><br>
                      <small style="color:var(--gray);"><?php echo htmlspecialchars(substr($item['description'],0,50)); ?>…</small>
                    </div>
                  </div>
                </td>
                <td><?php echo htmlspecialchars($item['seller_name']); ?></td>
                <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                <td><strong>₱<?php echo number_format($item['price'],2); ?></strong></td>
                <td><?php echo date('M d, Y',strtotime($item['created_at'])); ?></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-approve" onclick="approveItem(<?php echo $item['id']; ?>)">Approve</button>
                    <button class="btn-reject" onclick="rejectItem(<?php echo $item['id']; ?>)">Reject</button>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="no-data">All caught up — no pending items!</div>
    <?php endif; ?>
  </div>

  <!-- Messages -->
  <div class="section">
    <div class="section-hdr"><h2>Recent Messages</h2></div>
    <?php if ($messages_result && $messages_result->num_rows > 0): ?>
      <?php while($msg=$messages_result->fetch_assoc()): ?>
        <div class="msg-item">
          <span class="msg-date"><?php echo date('M d, Y',strtotime($msg['created_at'])); ?></span>
          <div class="msg-subj"><?php echo htmlspecialchars($msg['subject']); ?></div>
          <div class="msg-from">From: <?php echo htmlspecialchars($msg['name']); ?> (<?php echo htmlspecialchars($msg['email']); ?>)</div>
          <div class="msg-preview"><?php echo htmlspecialchars(substr($msg['message'],0,150)); ?></div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-data">No messages yet.</div>
    <?php endif; ?>
  </div>
</div>

<footer>© <?php echo date('Y'); ?> Souta.co Admin Panel</footer>

<script>
async function approveItem(id){
  if(!confirm('Approve this item?')) return;
  try{
    const r=await fetch('approve_item.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({item_id:id,action:'approve'})});
    const d=await r.json();
    if(d.success){ location.reload(); } else alert('Error: '+d.message);
  }catch{ alert('An error occurred.'); }
}
async function rejectItem(id){
  const reason=prompt('Reason for rejection (optional):'); if(reason===null) return;
  try{
    const r=await fetch('approve_item.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({item_id:id,action:'reject',reason:reason})});
    const d=await r.json();
    if(d.success){ location.reload(); } else alert('Error: '+d.message);
  }catch{ alert('An error occurred.'); }
}
</script>
</body>
</html>
