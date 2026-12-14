<style>
    .sidebar {
        width: 260px;
        padding: 16px;
        background: #edf2f7;
        border-right: 1px solid #cbd5e0;
        box-sizing: border-box;
    }
    .sidebar h3 {
        font-size: 0.95rem;
        margin-top: 0;
        color: #2d3748;
        border-bottom: 1px solid #cbd5e0;
        padding-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 12px 0;
    }
    .sidebar li { margin: 6px 0; }
    .sidebar a { text-decoration: none; color: #3182ce; font-weight: 500; }
    .sidebar a:hover { text-decoration: underline; color: #2c5282; }
    .sidebar .tag { font-size: 0.75rem; background: #cbd5e0; padding: 2px 8px; border-radius: 4px; color: #2d3748; }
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
