<?php
/**
 * The main template file - Blog homepage
 *
 * @package Nexayi_Blog
 */

get_header();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    <?php _e('資源中心', 'nexayi-blog'); ?>
                </h1>
                <p class="text-xl text-gray-600 leading-relaxed">
                    <?php _e('分享數位轉型、UX/UI 設計、軟體開發的專業見解與最佳實踐', 'nexayi-blog'); ?>
                </p>
            </div>

            <!-- Categories -->
            <?php
            $categories = nexayi_get_categories();
            if (!empty($categories)) :
            ?>
            <div class="flex flex-wrap justify-center gap-3 mt-10">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="px-4 py-2 rounded-full text-sm font-medium <?php echo !is_category() ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> transition-colors">
                    <?php _e('全部', 'nexayi-blog'); ?>
                </a>
                <?php foreach ($categories as $category) : ?>
                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="px-4 py-2 rounded-full text-sm font-medium <?php echo is_category($category->term_id) ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> transition-colors">
                    <?php echo esc_html($category->name); ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Blog Posts Grid -->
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2 class="mt-6 text-xl font-semibold text-gray-900">
                    <?php _e('目前沒有文章', 'nexayi-blog'); ?>
                </h2>
                <p class="mt-2 text-gray-600">
                    <?php _e('我們正在努力撰寫內容，請稍後再來。', 'nexayi-blog'); ?>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="text-center max-w-3xl mx-auto">
                <h2 class="text-3xl lg:text-4xl font-bold mb-6">
                    <?php _e('準備開始您的數位轉型之旅？', 'nexayi-blog'); ?>
                </h2>
                <p class="text-xl text-gray-300 mb-8">
                    <?php _e('讓我們的專家團隊協助您打造符合商業目標的數位產品', 'nexayi-blog'); ?>
                </p>
                <a href="<?php echo esc_url(nexayi_main_site_url('/contact')); ?>" class="inline-flex items-center justify-center font-medium rounded-lg transition-colors duration-200 bg-blue-600 text-white hover:bg-blue-700 px-8 py-4 text-lg">
                    <?php _e('預約免費諮詢', 'nexayi-blog'); ?>
                </a>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
