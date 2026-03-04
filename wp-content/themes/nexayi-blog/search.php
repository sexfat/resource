<?php
/**
 * Search results template
 *
 * @package Nexayi_Blog
 */

get_header();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Search Header -->
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-block px-4 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700 mb-4">
                    <?php _e('搜尋結果', 'nexayi-blog'); ?>
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    "<?php echo get_search_query(); ?>"
                </h1>
                <p class="text-gray-500">
                    <?php
                    global $wp_query;
                    printf(
                        _n('找到 %s 篇相關文章', '找到 %s 篇相關文章', $wp_query->found_posts, 'nexayi-blog'),
                        number_format_i18n($wp_query->found_posts)
                    );
                    ?>
                </p>

                <!-- Search Form -->
                <form role="search" method="get" class="mt-8 max-w-xl mx-auto" action="<?php echo esc_url(home_url('/')); ?>">
                    <div class="relative">
                        <input type="search" name="s" value="<?php echo get_search_query(); ?>" class="w-full px-6 py-4 pl-12 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all" placeholder="<?php esc_attr_e('搜尋文章...', 'nexayi-blog'); ?>">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Search Results -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if (have_posts()) : ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/content', 'card'); ?>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php nexayi_pagination(); ?>

            <?php else : ?>
            <div class="text-center py-16">
                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h2 class="mt-6 text-xl font-semibold text-gray-900">
                    <?php _e('沒有找到相關結果', 'nexayi-blog'); ?>
                </h2>
                <p class="mt-2 text-gray-600">
                    <?php _e('請嘗試使用其他關鍵字搜尋。', 'nexayi-blog'); ?>
                </p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center justify-center mt-6 font-medium rounded-lg transition-colors duration-200 bg-blue-600 text-white hover:bg-blue-700 px-6 py-3">
                    <?php _e('返回首頁', 'nexayi-blog'); ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php
get_footer();
