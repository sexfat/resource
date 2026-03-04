<?php
/**
 * Sidebar template
 *
 * @package Nexayi_Blog
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside class="sidebar space-y-6">
    <?php dynamic_sidebar('sidebar-1'); ?>
</aside>
