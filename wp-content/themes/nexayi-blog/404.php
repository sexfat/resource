<?php
/**
 * 404 Error page template
 *
 * @package Nexayi_Blog
 */

get_header();
?>

<div class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
        <div class="mb-8">
            <span class="text-8xl font-bold text-gray-200">404</span>
        </div>
        <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
            <?php _e('頁面不存在', 'nexayi-blog'); ?>
        </h1>
        <p class="text-lg text-gray-600 mb-8">
            <?php _e('抱歉，您要找的頁面可能已被移除或連結錯誤。', 'nexayi-blog'); ?>
        </p>

        <!-- Search Form -->
        <form role="search" method="get" class="mb-8" action="<?php echo esc_url(home_url('/')); ?>">
            <div class="relative max-w-md mx-auto">
                <input type="search" name="s" class="w-full px-6 py-4 pl-12 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all" placeholder="<?php esc_attr_e('搜尋文章...', 'nexayi-blog'); ?>">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </form>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center justify-center font-medium rounded-lg transition-colors duration-200 bg-blue-600 text-white hover:bg-blue-700 px-6 py-3">
                <?php _e('返回資源首頁', 'nexayi-blog'); ?>
            </a>
            <a href="<?php echo esc_url(nexayi_main_site_url('/')); ?>" class="inline-flex items-center justify-center font-medium rounded-lg transition-colors duration-200 border-2 border-gray-300 text-gray-700 hover:bg-gray-100 px-6 py-3">
                <?php _e('前往官網首頁', 'nexayi-blog'); ?>
            </a>
        </div>
    </div>
</div>

<?php
get_footer();
