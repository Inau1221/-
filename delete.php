<?php
require 'functions.php';
if (!isset($_GET['id'])) { header('Location:index.php'); exit; }
$id = (int)$_GET['id'];
if (delete_post($id)) {
    header('Location:index.php');
    exit;
} else {
    echo '削除に失敗しました。';
}
