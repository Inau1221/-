<?php
require 'functions.php';
if (!isset($_GET['id'])) { header('Location:index.php'); exit; }
$post = get_post((int)$_GET['id']);
if (!$post) { echo '記事が見つかりません。'; exit; }
$tags = get_tags_for_post($post['id']);
require 'header.php';
?>
<article>
  <h2><?php echo htmlspecialchars($post['title']); ?></h2>
  <div class="meta">作成: <?php echo htmlspecialchars($post['created_at']); ?></div>
  <div class="body"><?php echo nl2br(htmlspecialchars($post['body'])); ?></div>
  <div class="tags"><?php foreach ($tags as $t) echo '<span class="tag">#' . htmlspecialchars($t['name']) . '</span>'; ?></div>
  <p><a href="edit.php?id=<?php echo $post['id']; ?>">編集</a> | <a href="index.php">一覧に戻る</a></p>
</article>
<?php require 'footer.php'; ?>
