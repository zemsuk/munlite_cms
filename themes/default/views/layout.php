<?php include __DIR__ . '/header.php'; ?>
<div class="layout" style="display:flex;max-width:1100px;margin:24px auto;padding:0 16px;gap:24px;">
    <div class="sidebar-wrap" style="flex:0 0 260px;">
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>
    <main class="main" style="flex:1;">
        <?php echo $body ?? ''; ?>
    </main>
</div>
<?php include __DIR__ . '/footer.php'; ?>
