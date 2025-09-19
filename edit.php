<?php
require 'functions.php';
if (!isset($_GET['id'])) { header('Location:index.php'); exit; }
$id = (int)$_GET['id'];
$post = get_post($id);
if (!$post) { echo '記事が見つかりません。'; exit; }
$all_tags = get_all_tags();
$current_tags = get_tags_for_post($id);
$current_tag_ids = array_column($current_tags,'id');
$errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');
    $tag_ids = $_POST['tags'] ?? [];
    if ($title==='') $errors[]='タイトルを入力してください。';
    if ($body==='') $errors[]='本文を入力してください。';
    if (empty($errors)) {
        try {
            update_post($id,$title,$body,$tag_ids);
            header('Location:view.php?id='.$id);
            exit;
        } catch(Exception $e){ $errors[]='更新に失敗しました: '.htmlspecialchars($e->getMessage()); }
    }
}
require 'header.php';
?>
<h2>記事編集</h2>
<?php if ($errors) echo '<ul class="errors"><li>'.implode('</li><li>', array_map('htmlspecialchars', $errors)).'</li></ul>'; ?>
<form method="post">
<label>タイトル<br><input type="text" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? $post['title']); ?>" required></label>
<label>本文<br><textarea name="body" rows="10" required><?php echo htmlspecialchars($_POST['body'] ?? $post['body']); ?></textarea></label>
<fieldset><legend>タグ（複数選択可）</legend>
<?php foreach ($all_tags as $t): 
    $checked = false;
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        if (!empty($_POST['tags']) && in_array($t['id'], $_POST['tags'])) $checked=true;
    } else {
        if (in_array($t['id'],$current_tag_ids)) $checked=true;
    }
?>
<label><input type="checkbox" name="tags[]" value="<?php echo $t['id']; ?>" <?php if($checked) echo 'checked'; ?>> <?php echo htmlspecialchars($t['name']); ?></label>
<?php endforeach; ?>
</fieldset>
<button type="submit">更新する</button>
</form>
<?php require 'footer.php'; ?>
