<?php
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$flashMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_article') {
        $slug = 'guide-' . time();
        $pdo->prepare("INSERT INTO medical_articles (slug, category_ar, category_en, title_ar, title_en, read_minutes, author_name, excerpt_ar, excerpt_en, tips_ar, tips_en, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute([
                $slug,
                trim($_POST['category_ar']),
                trim($_POST['category_en']),
                trim($_POST['title_ar']),
                trim($_POST['title_en']),
                (int)$_POST['read_minutes'],
                trim($_POST['author_name']),
                trim($_POST['excerpt_ar']),
                trim($_POST['excerpt_en']),
                trim($_POST['tips_ar']),
                trim($_POST['tips_en']),
                trim($_POST['image_url'])
            ]);
        $flashMsg = 'تم نشر المقال والنصائح الطبية بنجاح.';
    }
}

$appointments = $pdo->query("SELECT * FROM appointments ORDER BY id DESC LIMIT 15")->fetchAll();
$articles = $pdo->query("SELECT * FROM medical_articles ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MediCare Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <div class="brand">
        <strong style="font-size:1.3rem;">MediCare Admin</strong>
        <small><?= htmlspecialchars($_SESSION['admin_name']) ?></small>
      </div>
      <div class="header-actions">
        <a href="../index.php" target="_blank" class="btn btn-outline btn-sm">معاينة الموقع ↗</a>
        <a href="logout.php" class="btn btn-primary btn-sm">خروج</a>
      </div>
    </div>
  </header>

  <main class="container-ultra" style="padding:2.5rem 1.5rem; display:flex; flex-direction:column; gap:2rem;">
    <?php if ($flashMsg): ?><div class="alert-success"><?= htmlspecialchars($flashMsg) ?></div><?php endif; ?>

    <section class="clinical-panel">
      <h3 style="margin-bottom:1.25rem;">نشر نصائح وإرشادات طبية جديدة (عربي / English)</h3>
      <form method="POST" class="form-row-2">
        <input type="hidden" name="action" value="add_article" />
        <div class="form-group"><label>التصنيف بالعربية</label><input type="text" name="category_ar" required placeholder="الجراحة العامة" /></div>
        <div class="form-group"><label>Category (English)</label><input type="text" name="category_en" dir="ltr" required placeholder="General Surgery" /></div>
        <div class="form-group"><label>عنوان النصيحة بالعربية</label><input type="text" name="title_ar" required /></div>
        <div class="form-group"><label>Title (English)</label><input type="text" name="title_en" dir="ltr" required /></div>
        <div class="form-group"><label>اسم الطبيب الكاتب</label><input type="text" name="author_name" value="Prof. Dr. Tariq Al-Mansouri" /></div>
        <div class="form-group"><label>مدة القراءة (دقائق)</label><input type="number" name="read_minutes" value="5" /></div>
        <div class="form-group" style="grid-column:1/-1;"><label>رابط صورة طبية عالية الدقة</label><input type="url" name="image_url" dir="ltr" required placeholder="https://images.unsplash.com/..." /></div>
        <div class="form-group"><label>ملخص بالعربية</label><textarea name="excerpt_ar" rows="2"></textarea></div>
        <div class="form-group"><label>Excerpt (English)</label><textarea name="excerpt_en" dir="ltr" rows="2"></textarea></div>
        <div class="form-group"><label>النصائح التفصيلية بالعربية</label><textarea name="tips_ar" rows="4" required></textarea></div>
        <div class="form-group"><label>Detailed Tips (English)</label><textarea name="tips_en" dir="ltr" rows="4" required></textarea></div>
        <div style="grid-column:1/-1;"><button type="submit" class="btn btn-primary">نشر المقال الطبي</button></div>
      </form>
    </section>
  </main>
</body>
</html>
