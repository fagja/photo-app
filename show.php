<?php
require_once __DIR__ . '/common/functions.php';

// セッション開始
session_start();

// パラメータが渡されていなけらば一覧画面に戻す
$photo_id = filter_input(INPUT_GET, 'photo_id');
if (empty($photo_id)) {
    header('Location: index.php');
    exit;
}

if (isset($_SESSION['current_user'])) {
    $current_user = $_SESSION['current_user'];
}

// idを基にデータを取得
$photo = find_photo($photo_id);
?>
<!DOCTYPE html>
<html lang="ja">
<?php include_once __DIR__ . '/_head.php' ?>

<body>
    <?php include_once __DIR__ . '/_header.php' ?>

    <section class="main_content wrapper">
        <div class="content">
            <img src="images/<?= h($photo['image']); ?>">
            <p>
                <?= h($photo['description']); ?>
            </p>
            <?php if (isset($current_user) && $current_user['id'] == $photo['user_id']) : ?>
                <div class="button">
                    <a href="edit.php" class="edit_button">編 集</a>
                    <button class="delete_button">削 除</button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include_once __DIR__ . '/_footer.php' ?>
</body>

</html>
