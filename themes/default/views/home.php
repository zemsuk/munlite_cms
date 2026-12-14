<?php
ob_start();
?>
<h1>Default Theme - Homepage</h1>
<p>Simple list layout showing all content.</p>
<div class="content-list">
    <?php foreach ($contents as $content): ?>
        <article style="border-bottom:1px solid #eee;padding:16px 0;">
            <h2 style="margin-top:0;"><?php echo htmlspecialchars($content['title']); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($content['details'])); ?></p>
        </article>
    <?php endforeach; ?>
</div>
<?php
$body = ob_get_clean();
include __DIR__ . '/layout.php';
