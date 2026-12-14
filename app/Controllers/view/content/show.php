<?php if (!empty($content)): ?>
    <article class="content-card" id="content-<?php echo $content['id']; ?>">
        <header class="content-header">
            <h1 class="content-title">T1 = <?php echo htmlspecialchars($content['title']); ?></h1>
            <span class="content-type"><?php echo htmlspecialchars($content['type']); ?></span>
        </header>
        <div class="content-body">
            <?php echo nl2br(htmlspecialchars($content['details'])); ?>
        </div>
        <footer class="content-meta">
            <span class="content-status"><?php echo $content['status'] ? 'Published' : 'Draft'; ?></span>
        </footer>
    </article>
<?php else: ?>
    <p class="content-error">Content not found.</p>
<?php endif; ?>
