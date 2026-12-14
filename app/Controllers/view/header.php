<style>
    ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: inline-block;
    }

    ul li {
        display: inline-block;
        border: 1px solid;
        padding: 10px;
    }

    .brand {
        display: inline-block;
        border: 1px solid;
        padding: 10px;
        border-radius: 5px;
        background-color: aquamarine;
    }
    .content-card {
        border: 1px solid #ccc;
        padding: 16px;
        margin-top: 16px;
        border-radius: 8px;
        max-width: 600px;
        font-family: system-ui, sans-serif;
    }
    .content-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
    .content-title {
        margin: 0;
        font-size: 1.25rem;
    }
    .content-type {
        font-size: 0.75rem;
        background: #eee;
        padding: 2px 8px;
        border-radius: 4px;
    }
    .content-body {
        margin-bottom: 12px;
        line-height: 1.5;
    }
    .content-meta {
        font-size: 0.85rem;
        color: #555;
    }
    .content-status {
        font-weight: bold;
    }
</style>
<h3 class="brand">
    <?php echo APP_NAME; ?>
</h3>
<ul>
    <li><a href="/">Home</a></li>
    <li><a href="/about">About</a></li>
    <li><a href="/service">Service</a></li>
    <li><a href="/where-in">whereIn</a></li>
    <li><a href="/where-between">whereBetween</a></li>
    <li><a href="/create-content">Create Content</a></li>
    <li><a href="/group-by">GroupBy</a></li>
    <li><a href="/pagination">Pagination</a></li>
    <li><a href="/join">Join</a></li>
    <li><a href="/aggregate">Aggregate</a></li>
</ul>
<hr>