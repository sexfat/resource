<?php
/**
 * Archive template - Category & Tag pages
 *
 * @package Nexayi_Blog
 */

get_header();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Archive Header -->
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <!-- Breadcrumb -->
            <nav class="mb-8">
                <ol class="flex items-center gap-2 text-sm text-gray-500">
                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-blue-600 transition-colors">
                            <?php _e('資源', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </li>
                    <li class="text-gray-900 font-medium">
                        <?php
                        if (is_category()) {
                            single_cat_title();
                        } elseif (is_tag()) {
                            single_tag_title('#');
                        } elseif (is_author()) {
                            the_author();
                        } elseif (is_date()) {
                            echo get_the_date('Y年n月');
                        } else {
                            _e('文章存檔', 'nexayi-blog');
                        }
                        ?>
                    </li>
                </ol>
            </nav>

            <div class="text-center max-w-3xl mx-auto">
                <?php if (is_category()) : ?>
                <span class="inline-block px-4 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-700 mb-4">
                    <?php _e('分類', 'nexayi-blog'); ?>
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    <?php single_cat_title(); ?>
                </h1>
                <?php if (category_description()) : ?>
                <p class="text-xl text-gray-600 leading-relaxed">
                    <?php echo category_description(); ?>
                </p>
                <?php endif; ?>

                <?php elseif (is_tag()) : ?>
                <span class="inline-block px-4 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700 mb-4">
                    <?php _e('標籤', 'nexayi-blog'); ?>
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    #<?php single_tag_title(); ?>
                </h1>
                <?php if (tag_description()) : ?>
                <p class="text-xl text-gray-600 leading-relaxed">
                    <?php echo tag_description(); ?>
                </p>
                <?php endif; ?>

                <?php elseif (is_author()) : ?>
                <div class="flex justify-center mb-6">
                    <?php echo get_avatar(get_the_author_meta('ID'), 120, '', '', array('class' => 'w-30 h-30 rounded-full')); ?>
                </div>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    <?php the_author(); ?>
                </h1>
                <?php if (get_the_author_meta('description')) : ?>
                <p class="text-xl text-gray-600 leading-relaxed">
                    <?php echo get_the_author_meta('description'); ?>
                </p>
                <?php endif; ?>

                <?php elseif (is_date()) : ?>
                <span class="inline-block px-4 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700 mb-4">
                    <?php _e('日期存檔', 'nexayi-blog'); ?>
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    <?php echo get_the_date('Y年n月'); ?>
                </h1>

                <?php else : ?>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    <?php _e('文章存檔', 'nexayi-blog'); ?>
                </h1>
                <?php endif; ?>

                <p class="text-gray-500 mt-4">
                    <?php
                    global $wp_query;
                    printf(
                        _n('共 %s 篇文章', '共 %s 篇文章', $wp_query->found_posts, 'nexayi-blog'),
                        number_format_i18n($wp_query->found_posts)
                    );
                    ?>
                </p>
            </div>

            <!-- Categories -->
            <?php
            $categories = nexayi_get_categories();
            if (!empty($categories) && is_category()) :
            ?>
            <div class="flex flex-wrap justify-center gap-3 mt-10">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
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
                    <?php _e('沒有找到相關文章', 'nexayi-blog'); ?>
                </h2>
                <p class="mt-2 text-gray-600">
                    <?php _e('請嘗試其他分類或回到首頁。', 'nexayi-blog'); ?>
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
