<?php
// admin/admin_dashboard.php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// handle actions (add/edit/delete) - same logic as sebelumnya
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    // copy-safe: minimal sanitization
    if ($action === 'add' || $action === 'edit') {
        $name = mysqli_real_escape_string($koneksi, trim($_POST['name'] ?? ''));
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name)));
        $description = mysqli_real_escape_string($koneksi, trim($_POST['description'] ?? ''));
        $location = mysqli_real_escape_string($koneksi, trim($_POST['location'] ?? ''));
        $category = mysqli_real_escape_string($koneksi, trim($_POST['category'] ?? ''));
        $rating_avg = isset($_POST['rating_avg']) ? (float)$_POST['rating_avg'] : 0.0;
        if ($rating_avg < 0) $rating_avg = 0;
        if ($rating_avg > 5) $rating_avg = 5;

        // avoid duplicate slug
        if ($action === 'add') {
            $check = mysqli_query($koneksi, "SELECT id FROM destinations WHERE slug = '$slug' LIMIT 1");
            if ($check && mysqli_num_rows($check) > 0) $slug .= '-' . rand(100,999);
        } else {
            $idEdit = (int)($_POST['id'] ?? 0);
            $check = mysqli_query($koneksi, "SELECT id FROM destinations WHERE slug = '$slug' AND id != $idEdit LIMIT 1");
            if ($check && mysqli_num_rows($check) > 0) $slug .= '-' . rand(100,999);
        }

        // handle image
        $image_url = trim($_POST['image_url'] ?? '');
        if (!empty($_FILES['image_file']['name']) && isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
            $allowed = ['jpg','jpeg','png','webp','gif'];
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                if (!is_dir(__DIR__ . '/../uploads')) mkdir(__DIR__ . '/../uploads', 0777, true);
                $newname = time() . '_' . uniqid() . '.' . $ext;
                $path = '../uploads/' . $newname;
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $path)) {
                    // store relative path from admin folder
                    $image_url = 'uploads/' . $newname;
                }
            }
        }

        if ($action === 'add') {
            mysqli_query($koneksi, "INSERT INTO destinations (name, slug, description, location, category, image_url, rating_avg, created_at, updated_at)
                VALUES ('$name','$slug','$description','$location','$category','$image_url',$rating_avg,NOW(),NOW())");
            $success = "Destinasi berhasil ditambahkan!";
        } else {
            $id = (int)($_POST['id'] ?? 0);
            $old = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT image_url FROM destinations WHERE id = $id"));
            if ($old && !empty($image_url) && strpos($old['image_url'], 'uploads/') === 0 && file_exists(__DIR__ . '/../' . $old['image_url'])) {
                @unlink(__DIR__ . '/../' . $old['image_url']);
            }
            mysqli_query($koneksi, "UPDATE destinations SET name='$name', slug='$slug', description='$description', location='$location', category='$category', image_url='$image_url', rating_avg=$rating_avg, updated_at=NOW() WHERE id=$id");
            $success = "Destinasi berhasil diperbarui!";
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT image_url FROM destinations WHERE id=$id"));
        if ($r && $r['image_url'] && strpos($r['image_url'],'uploads/')===0 && file_exists(__DIR__ . '/../' . $r['image_url'])) {
            @unlink(__DIR__ . '/../' . $r['image_url']);
        }
        mysqli_query($koneksi, "DELETE FROM destinations WHERE id=$id");
        $success = "Destinasi berhasil dihapus!";
    }
}

// fetch destinations
$res = mysqli_query($koneksi, "SELECT * FROM destinations ORDER BY id DESC");
$destinations = mysqli_fetch_all($res, MYSQLI_ASSOC);

// helper stars
function render_stars_html($rating) {
    $r = (float)$rating;
    $full = floor($r);
    $half = ($r - $full) >= 0.5 ? 1 : 0;
    $empty = 5 - $full - $half;
    $html = '';
    for ($i=0;$i<$full;$i++) $html .= '⭐';
    if ($half) $html .= '✩';
    for ($i=0;$i<$empty;$i++) $html .= '☆';
    return $html;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  :root{--primary:#667eea;--accent:#764ba2}
  body{font-family:Segoe UI, Tahoma, Arial;margin:0;background:#f3f6ff;padding:24px}
  .top{display:flex;justify-content:space-between;align-items:center;gap:12px;background:#fff;padding:18px;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,.06);margin-bottom:18px}
  .top h1{font-size:18px;margin:0}
  .btn{padding:8px 12px;border-radius:8px;border:0;cursor:pointer;font-weight:600}
  .btn-primary{background:var(--primary);color:#fff}
  .btn-logout{background:#ff6b6b;color:#fff}
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px}
  .card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 8px 30px rgba(0,0,0,.06);display:flex;flex-direction:column}
  .card img{width:100%;height:160px;object-fit:cover;background:#eee}
  .card-body{padding:12px;display:flex;flex-direction:column;gap:8px}
  .title{font-weight:700}
  .meta{color:#666;font-size:13px}
  .badge{display:inline-block;padding:6px 10px;border-radius:999px;font-weight:700;font-size:12px}
  .mount{background:#e8f0ff;color:#325fea}
  .beach{background:#fff5db;color:#d89b00}
  .row-actions{display:flex;gap:8px;margin-top:8px}
  .small-btn{padding:6px 8px;border-radius:8px;border:1px solid #ddd;background:#fff;cursor:pointer}
  .rating-block{display:flex;align-items:center;gap:8px}
  .rating-num{background:#fff;padding:4px 8px;border-radius:8px;border:1px solid #eee;color:var(--primary)}
  .note{color:#666;font-size:13px}
  .modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);align-items:center;justify-content:center;padding:18px;z-index:99}
  .modal.show{display:flex}
  .box{background:#fff;border-radius:12px;padding:16px;width:100%;max-width:760px;max-height:90vh;overflow:auto}
  .form-row{margin-bottom:12px}
  label{display:block;font-weight:600;margin-bottom:6px}
  input[type=text], input[type=url], input[type=number], select, textarea{width:100%;padding:8px;border:1px solid #e6e6e6;border-radius:8px}
  textarea{min-height:120px;resize:vertical}
  .flex-right{display:flex;justify-content:flex-end;gap:8px;margin-top:8px}
  @media(max-width:640px){ .top{flex-direction:column;align-items:flex-start} }
</style>
</head>
<body>
  <div class="top">
    <div>
      <h1>📍 Dashboard Admin</h1>
      <div class="note">Halo, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
    </div>
    <div>
      <button class="btn btn-primary" onclick="openModal('add')">+ Tambah Destinasi</button>
      <a href="logout.php"><button class="btn btn-logout">Logout</button></a>
    </div>
  </div>

  <?php if(isset($success)): ?>
    <div style="background:#e6ffed;padding:12px;border-radius:8px;margin-bottom:12px;color:#1b7a3a"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <div class="grid">
    <?php foreach($destinations as $d):
      $img = !empty($d['image_url']) ? ('../' . ltrim($d['image_url'],'/')) : '../images/placeholder.jpg'; // optional placeholder path
      $rating = number_format((float)($d['rating_avg'] ?? 0), 1);
      $stars = render_stars_html($rating);
    ?>
    <div class="card" data-id="<?= (int)$d['id'] ?>">
      <img src="<?= htmlspecialchars($img) ?>" alt="">
      <div class="card-body">
        <div style="display:flex;justify-content:space-between;align-items:flex-start">
          <div>
            <div class="title"><?= htmlspecialchars($d['name']) ?></div>
            <div class="meta">📍 <?= htmlspecialchars($d['location']) ?></div>
          </div>
          <div style="text-align:right">
            <div class="note">Rating</div>
            <div class="rating-num"><?= $rating ?></div>
          </div>
        </div>

        <div>
          <span class="badge <?= $d['category'] === 'mountain' ? 'mount' : 'beach' ?>">
            <?= $d['category'] === 'mountain' ? '🏔️ Pegunungan' : '🏖️ Pantai' ?>
          </span>
        </div>

        <div class="rating-block">
          <div><?= $stars ?></div>
          <div class="note"><?= $rating ?>/5</div>
        </div>

        <div class="row-actions">
          <button class="small-btn" onclick='edit(<?= json_encode($d, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT) ?>)'>✏️ Edit</button>
          <form method="post" style="display:inline" onsubmit="return confirm('Hapus destinasi ini?')">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
            <button type="submit" class="small-btn">🗑️ Hapus</button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- MODAL -->
  <div class="modal" id="modal">
    <div class="box">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h3 id="modalTitle">Tambah Destinasi</h3>
        <button onclick="closeModal()" class="small-btn">×</button>
      </div>

      <form method="post" enctype="multipart/form-data" id="form">
        <input type="hidden" name="action" id="actionField" value="add">
        <input type="hidden" name="id" id="idField" value="">
        <div class="form-row">
          <label>Nama</label>
          <input type="text" name="name" id="f_name" required>
        </div>
        <div class="form-row">
          <label>Lokasi</label>
          <input type="text" name="location" id="f_location" required>
        </div>
        <div class="form-row">
          <label>Kategori</label>
          <select name="category" id="f_category" required>
            <option value="">Pilih</option>
            <option value="mountain">Pegunungan</option>
            <option value="beach">Pantai</option>
          </select>
        </div>
        <div class="form-row">
          <label>URL Gambar (opsional)</label>
          <input type="url" name="image_url" id="f_image_url" placeholder="uploads/... atau https://...">
          <div class="note">Jika upload file, kosongkan URL.</div>
        </div>
        <div class="form-row">
          <label>Upload Gambar (opsional)</label>
          <input type="file" name="image_file" id="f_image_file" accept="image/*">
        </div>
        <div class="form-row">
          <label>Rating (0.0 - 5.0)</label>
          <input type="number" name="rating_avg" id="f_rating" step="0.1" min="0" max="5" value="0.0">
        </div>
        <div class="form-row">
          <label>Deskripsi</label>
          <textarea name="description" id="f_desc" required></textarea>
        </div>

        <div class="flex-right">
          <button type="button" class="small-btn" onclick="closeModal()">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>

<script>
  const modal = document.getElementById('modal');
  const form = document.getElementById('form');

  function openModal(mode='add'){
    document.getElementById('actionField').value = mode;
    document.getElementById('idField').value = '';
    form.reset();
    document.getElementById('modalTitle').innerText = mode === 'add' ? 'Tambah Destinasi' : 'Edit Destinasi';
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
  function closeModal(){
    modal.classList.remove('show');
    document.body.style.overflow = '';
  }
  function edit(obj){
    openModal('edit');
    document.getElementById('idField').value = obj.id || '';
    document.getElementById('f_name').value = obj.name || '';
    document.getElementById('f_location').value = obj.location || '';
    document.getElementById('f_category').value = obj.category || '';
    document.getElementById('f_image_url').value = obj.image_url || '';
    document.getElementById('f_rating').value = typeof obj.rating_avg !== 'undefined' && obj.rating_avg !== null ? parseFloat(obj.rating_avg).toFixed(1) : '0.0';
    document.getElementById('f_desc').value = obj.description || '';
    const file = document.getElementById('f_image_file'); if(file) file.value = '';
    // scroll modal to top
    const box = document.querySelector('.box'); if(box) box.scrollTop = 0;
  }

  // close on outside click
  modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>
