<?php
$posts = $pdo->query(
    'SELECT title, description, author, date, type, image
     FROM posts
     ORDER BY date DESC'
)->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="latest-news">
    <h2>Latest News</h2>

    <?php foreach ($posts as $post): ?>
        <?php
        $isCareer = $post['type'] === 'Careers';
        $cardClass = $isCareer ? 'career' : 'news';
        $categoryClass = $isCareer ? 'category category-careers' : 'category';
        ?>

        <div class="news-card">
            <a class="<?= $categoryClass ?>" href="#">
                <?= htmlspecialchars(strtoupper($post['type']), ENT_QUOTES, 'UTF-8') ?>
            </a>
            <a href="#">
                <div class="<?= $cardClass ?>">
                    <img
                        src="<?= htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <h3><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($post['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <span class="read-more">READ MORE</span>
                    <div class="posts">
                        <img class="avatar" src="img/netmatters-avatar.png" alt="avatar of netmatters">
                        <p class="posted">Posted by <?= htmlspecialchars($post['author'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="date"><?= date('jS F Y', strtotime($post['date'])) ?></p>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>

    <a id="view-all" href="#">View All<svg class="arrow" aria-hidden="true" viewBox="0 0 32 32"><use href="SVG/symbol-defs.svg#icon-arrow-right2"></use></svg></a>
</section>