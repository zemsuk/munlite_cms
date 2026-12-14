<?php
ob_start();
?>
<script src="https://unpkg.com/htmx.org@1.9.10"></script>
<div>
    <h3>Featured Content (id=1) via htmx:</h3>
    <div hx-get="/content/1" hx-trigger="load">
        Loading...
    </div>
    <h3>Featured Content (id=2) via htmx:</h3>
    <div hx-get="/content/2" hx-trigger="load">
        Loading...
    </div>
</div>
<div>
    <h3>Featured User (id=1) via htmx:</h3>
    <div hx-get="/user/1" hx-trigger="load">
        Loading...
    </div>
</div>
<?php
$body = ob_get_clean();
include \Zems\Theme::path() . '/views/layout.php';
