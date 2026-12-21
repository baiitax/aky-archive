<?php
function display_breadcrumbs($breadcrumbs = []) {
    // Don't show breadcrumbs on the homepage if it's the only item
    if (empty($breadcrumbs) || (count($breadcrumbs) <= 1 && (basename($_SERVER['PHP_SELF']) == 'index.php' || basename($_SERVER['PHP_SELF']) == 'index'))) {
        return;
    }

    // Get the page title from the last breadcrumb item
    $last_breadcrumb = end($breadcrumbs);
    $page_title = htmlspecialchars($last_breadcrumb['text']);
?>
<div class="page-title" data-aos="fade">
    <div class="container">
        <nav class="breadcrumbs">
            <ol>
                <?php
                $count = count($breadcrumbs);
                foreach ($breadcrumbs as $i => $breadcrumb) {
                    if ($i < $count - 1 && !empty($breadcrumb['link'])) {
                        echo '<li><a href="' . htmlspecialchars($breadcrumb['link']) . '">' . htmlspecialchars($breadcrumb['text']) . '</a></li>';
                    } else {
                        // Last item is active and not a link
                        echo '<li class="active">' . htmlspecialchars($breadcrumb['text']) . '</li>';
                    }
                }
                ?>
            </ol>
        </nav>
        <h1><?= $page_title ?></h1>
    </div>
</div><!-- End Page Title -->
<?php
}
?>