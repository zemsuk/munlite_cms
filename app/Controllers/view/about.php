<?php
ob_start();
?>
<h1>About Us</h1>
<p>Welcome to <?php echo APP_NAME; ?> — a lightweight PHP MVC CMS.</p>
<p>This page lists the latest news content:</p>
<div class="content-list">
    <?php foreach ($contents as $content): ?>
        <article style="border-bottom:1px solid #eee;padding:12px 0;">
            <h2 style="margin-top:0;"><?php echo htmlspecialchars($content['title']); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($content['details'])); ?></p>
        </article>
    <?php endforeach; ?>
</div>
<?php
$body = ob_get_clean();
include \Zems\Theme::path() . '/views/layout.php';
