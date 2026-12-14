<?php
ob_start();
?>
<h1>Modern Theme - Featured Content</h1>
<p style="color:#718096;">Content displayed as cards in a responsive grid.</p>
<div class="post-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;">
    <?php foreach ($contents as $content): ?>
        <div class="post-card" style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:16px;box-shadow:0 2px 4px rgba(0,0,0,0.05);">
            <h3 style="margin-top:0;color:#2c3e50;"><?php echo htmlspecialchars($content['title']); ?></h3>
            <p style="color:#4a5568;"><?php echo nl2br(htmlspecialchars($content['details'])); ?></p>
        </div>
    <?php endforeach; ?>
</div>
<?php
$body = ob_get_clean();
include __DIR__ . '/layout.php';
