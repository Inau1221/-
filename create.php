<?php
require 'functions.php';
$all_tags = get_all_tags();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');
    $tag_ids = $_POST['tags'] ?? [];
    if ($title === '') $errors[] = 'タイトルを入力してください。';
    if ($body === '') $errors[] = '本文を入力してください。';
    if (empty($errors)) {
        try {
            $post_id = create_post($title, $body, $tag_ids);
            header('Location:view.php?id='.$post_id);
            exit;
        } catch (Exception $e) {
            $errors[] = '投稿に失敗しました: ' . htmlspecialchars($e->getMessage());
        }
    }
}
require 'header.php';
?>
<h2>新規投稿</h2>
<?php if ($errors) echo '<ul class="errors"><li>'.implode('</li><li>', array_map('htmlspecialchars', $errors)).'</li></ul>'; ?>
<form method="post">
<label>タイトル<br><input type="text" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required></label>
<label>本文<br><textarea name="body" rows="10" required><?php echo htmlspecialchars($_POST['body'] ?? ''); ?></textarea></label>
<fieldset><legend>タグ（複数選択可）</legend>
<?php foreach ($all_tags as $t): ?>
<label><input type="checkbox" name="tags[]" value="<?php echo $t['id']; ?>" <?php if (!empty($_POST['tags']) && in_array($t['id'], $_POST['tags'])) echo 'checked'; ?>> <?php echo htmlspecialchars($t['name']); ?></label>
<?php endforeach; ?>
</fieldset>
<button type="submit">投稿する</button>
</form>
<?php require 'footer.php'; ?>
