<style>
    .sidebar {
        width: 260px;
        padding: 16px;
        background: #fafafa;
        border-right: 1px solid #ccc;
        box-sizing: border-box;
    }
    .sidebar h3 {
        font-size: 1rem;
        margin-top: 0;
        color: #2c3e50;
        border-bottom: 1px solid #ccc;
        padding-bottom: 8px;
    }
    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 12px 0;
    }
    .sidebar li { margin: 6px 0; }
    .sidebar a { text-decoration: none; color: #3498db; }
    .sidebar a:hover { text-decoration: underline; }
    .sidebar .tag { font-size: 0.8rem; background: #eee; padding: 2px 8px; border-radius: 4px; }
</style>
<aside class="sidebar">
    <h3>Menu</h3>
    <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/about">About</a></li>
        <li><a href="/service">Service</a></li>
        <li><a href="/where-in">Where In</a></li>
        <li><a href="/create-content">Create Content</a></li>
    </ul>
    <h3>Themes</h3>
    <ul>
        <li><a href="?theme=default">Default</a></li>
        <li><a href="?theme=modern">Modern</a></li>
    </ul>
    <h3>Info</h3>
    <ul>
        <li><span class="tag">DB: <?php echo DB_DATABASE ?? 'munlite_cms'; ?></span></li>
        <li><span class="tag">Theme: <?php echo \Zems\Theme::get(); ?></span></li>
    </ul>
</aside>
