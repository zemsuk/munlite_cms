<style>
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; background: #f7fafc; color: #2d3748; line-height: 1.6; }
    .site-header { background: #2c3e50; color: #fff; padding: 20px 0; text-align: center; }
    .site-brand { font-size: 2rem; font-weight: 700; letter-spacing: 1px; }
    nav { margin-top: 8px; }
    nav a { color: #3498db; margin: 0 12px; text-decoration: none; font-size: 0.9rem; }
    nav a:hover { text-decoration: underline; }
    .theme-switch { margin-top: 8px; font-size: 0.8rem; color: #bdc3c7; }
    .theme-switch a { color: #3498db; text-decoration: underline; }
    .container { max-width: 900px; margin: 32px auto; padding: 0 20px; }
</style>
<header class="site-header">
    <div class="site-brand"><?php echo APP_NAME; ?></div>
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/service">Service</a>
    </nav>
    <div class="theme-switch">
        <a href="?theme=default">Default</a> | <a href="?theme=modern">Modern</a>
    </div>
</header>
