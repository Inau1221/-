<?php
require 'functions.php';
$posts = get_posts();
require 'header.php';
?>
<h2>記事一覧</h2>
<?php if (empty($posts)): ?>
  <p>投稿はまだありません。</p>
<?php else: ?>
  <ul class="posts">
  <?php foreach ($posts as $p): ?>
    <?php $tags = get_tags_for_post($p['id']); ?>
    <li>
      <h3><a href="view.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['title']); ?></a></h3>
      <div class="meta">作成: <?php echo htmlspecialchars($p['created_at']); ?></div>
      <p><?php echo nl2br(htmlspecialchars(mb_strimwidth($p['body'], 0, 200, '...'))); ?></p>
      <div class="tags"><?php foreach ($tags as $t) echo '<span class="tag">#' . htmlspecialchars($t['name']) . '</span>'; ?></div>
      <div class="actions">
        <a href="edit.php?id=<?php echo $p['id']; ?>">編集</a> |
        <a href="delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('本当に削除しますか？');">削除</a>
      </div>
    </li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php require 'footer.php'; ?>
