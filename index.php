<?php
require_once __DIR__ . '/common/functions.php';

// セッション開始
session_start();
if (isset($_SESSION['current_user'])) {
    $current_user = $_SESSION['current_user'];
}

$photos = find_photos_all()
?>
<!DOCTYPE html>
<html lang="ja">
<?php include_once __DIR__ . '/_head.php' ?>

<body>
    <?php include_once __DIR__ . '/_header.php' ?>

    <section class="article wrapper">
        <div class="grid" data-masonry='{"columnWidth": 270, "itemSelector": ".grid_item", "isFitWidth": true}'>
            <?php foreach ($photos as $photo) : ?>
                <div class="grid_item">
                    <a href="show.php?photo_id=<?= h($photo['id']) ?>">
                        <img src="images/<?= h($photo['image']) ?>">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (isset($current_user)) : ?>
            <a href="upload.php" class="add_button">
                <i class="fa-solid fa-plus"></i>
            </a>
        <?php endif; ?>
    </section>

    <?php include_once __DIR__ . '/_footer.php' ?>
    <script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
</body>

</html>
