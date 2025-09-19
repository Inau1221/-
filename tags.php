<?php
require 'functions.php';
$errors = [];

// 新規タグ作成
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_tag'])) {
    $new_tag = trim($_POST['new_tag']);
    if ($new_tag === '') {
        $errors[] = 'タグ名を入力してください。';
    } else {
        try {
            add_tag($new_tag);
        } catch (Exception $e) {
            $errors[] = 'タグの作成に失敗しました: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// タグ削除
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    try {
        delete_tag($delete_id);
    } catch (Exception $e) {
        $errors[] = 'タグの削除に失敗しました: ' . htmlspecialchars($e->getMessage());
    }
}

$tags = get_all_tags();
require 'header.php';
?>

<h2>タグ管理</h2>

<?php if ($errors) echo '<ul class="errors"><li>'.implode('</li><li>', array_map('htmlspecialchars', $errors)).'</li></ul>'; ?>

<h3>既存のタグ</h3>
<ul>
<?php foreach ($tags as $t): ?>
    <li><?php echo htmlspecialchars($t['name']); ?> 
        <a href="tags.php?delete_id=<?php echo $t['id']; ?>" onclick="return confirm('本当に削除しますか？');">削除</a>
    </li>
<?php endforeach; ?>
</ul>

<h3>新しいタグを作成</h3>
<form method="post">
    <input type="text" name="new_tag" required>
    <button type="submit">作成</button>
</form>

<?php require 'footer.php'; ?>
