<?php if (!empty($user)): ?>
    <article class="content-card" id="user-<?php echo $user['id']; ?>">
        <header class="content-header">
            <h1 class="content-title"><?php echo htmlspecialchars($user['name']); ?></h1>
        </header>
        <div class="content-body">
            <?php echo htmlspecialchars($user['email']); ?>
        </div>
    </article>
<?php else: ?>
    <p class="content-error">User not found.</p>
<?php endif; ?>
