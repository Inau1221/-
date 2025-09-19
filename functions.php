<?php
require_once 'db.php';

function get_posts($limit = 20, $offset = 0) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM posts ORDER BY created_at DESC LIMIT ? OFFSET ?');
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_post($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function get_all_tags() {
    global $pdo;
    $stmt = $pdo->query('SELECT id, name FROM tags ORDER BY name');
    return $stmt->fetchAll();
}

function get_tags_for_post($post_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT t.id, t.name FROM tags t JOIN post_tags pt ON t.id = pt.tag_id WHERE pt.post_id = ?');
    $stmt->execute([$post_id]);
    return $stmt->fetchAll();
}

function create_post($title, $body, $tag_ids) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO posts (title, body) VALUES (?, ?)');
        $stmt->execute([$title, $body]);
        $post_id = $pdo->lastInsertId();

        if (!empty($tag_ids)) {
            $stmt2 = $pdo->prepare('INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)');
            foreach ($tag_ids as $tag_id) {
                $stmt2->execute([$post_id, $tag_id]);
            }
        }

        $pdo->commit();
        return $post_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function update_post($post_id, $title, $body, $tag_ids) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE posts SET title = ?, body = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([$title, $body, $post_id]);

        $stmt = $pdo->prepare('DELETE FROM post_tags WHERE post_id = ?');
        $stmt->execute([$post_id]);

        if (!empty($tag_ids)) {
            $stmt2 = $pdo->prepare('INSERT INTO post_tags (post_id, tag_id) VALUES (?, ?)');
            foreach ($tag_ids as $tag_id) {
                $stmt2->execute([$post_id, $tag_id]);
            }
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function delete_post($post_id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
    return $stmt->execute([$post_id]);
}

// ------------------ タグ管理用関数 ------------------

function add_tag($name) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO tags (name) VALUES (?)');
    $stmt->execute([$name]);
}

function delete_tag($id) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('DELETE FROM post_tags WHERE tag_id = ?');
        $stmt->execute([$id]);

        $stmt2 = $pdo->prepare('DELETE FROM tags WHERE id = ?');
        $stmt2->execute([$id]);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}
