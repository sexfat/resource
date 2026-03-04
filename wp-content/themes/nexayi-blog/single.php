<?php
/**
 * Single post template
 *
 * @package Nexayi_Blog
 */

get_header();

while (have_posts()) : the_post();
?>

<article class="bg-white">
    <!-- Article Header -->
    <header class="bg-gray-50 border-b border-gray-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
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
                    <?php
                    $categories = get_the_category();
                    if (!empty($categories)) :
                    ?>
                    <li>
                        <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="hover:text-blue-600 transition-colors">
                            <?php echo esc_html($categories[0]->name); ?>
                        </a>
                    </li>
                    <li>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </li>
                    <?php endif; ?>
                    <li class="text-gray-900 font-medium truncate max-w-[200px]">
                        <?php the_title(); ?>
                    </li>
                </ol>
            </nav>

            <!-- Category Badge -->
            <?php if (!empty($categories)) : ?>
            <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 mb-4 hover:bg-blue-200 transition-colors">
                <?php echo esc_html($categories[0]->name); ?>
            </a>
            <?php endif; ?>

            <!-- Title -->
            <h1 class="text-3xl lg:text-4xl xl:text-5xl font-bold text-gray-900 leading-tight mb-6">
                <?php the_title(); ?>
            </h1>

            <!-- Meta -->
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
                <div class="flex items-center gap-2">
                    <?php echo get_avatar(get_the_author_meta('ID'), 40, '', '', array('class' => 'w-10 h-10 rounded-full')); ?>
                    <span class="font-medium text-gray-900"><?php the_author(); ?></span>
                </div>
                <span>&middot;</span>
                <time datetime="<?php echo get_the_date('c'); ?>">
                    <?php echo get_the_date(); ?>
                </time>
                <span>&middot;</span>
                <span><?php echo nexayi_reading_time(); ?> <?php _e('分鐘閱讀', 'nexayi-blog'); ?></span>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    <?php if (has_post_thumbnail()) : ?>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <figure class="rounded-2xl overflow-hidden shadow-xl">
            <?php the_post_thumbnail('nexayi-hero', array('class' => 'w-full h-auto')); ?>
        </figure>
    </div>
    <?php endif; ?>

    <!-- Article Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="prose prose-lg prose-gray max-w-none
            prose-headings:font-bold prose-headings:text-gray-900
            prose-h2:text-2xl prose-h2:mt-12 prose-h2:mb-6
            prose-h3:text-xl prose-h3:mt-8 prose-h3:mb-4
            prose-p:text-gray-700 prose-p:leading-relaxed
            prose-a:text-blue-600 prose-a:no-underline hover:prose-a:underline
            prose-strong:text-gray-900
            prose-ul:list-disc prose-ul:pl-6
            prose-ol:list-decimal prose-ol:pl-6
            prose-li:text-gray-700
            prose-blockquote:border-l-4 prose-blockquote:border-blue-600 prose-blockquote:pl-6 prose-blockquote:italic prose-blockquote:text-gray-600
            prose-code:bg-gray-100 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-code:text-sm
            prose-pre:bg-gray-900 prose-pre:text-gray-100 prose-pre:rounded-lg prose-pre:overflow-x-auto
            prose-img:rounded-xl prose-img:shadow-lg
        ">
            <?php the_content(); ?>
        </div>

        <!-- Tags -->
        <?php
        $tags = get_the_tags();
        if (!empty($tags)) :
        ?>
        <div class="mt-12 pt-8 border-t border-gray-200">
            <div class="flex flex-wrap gap-2">
                <?php foreach ($tags as $tag) : ?>
                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                    #<?php echo esc_html($tag->name); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Author Box -->
        <div class="mt-12 p-8 bg-gray-50 rounded-2xl">
            <div class="flex items-start gap-6">
                <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', array('class' => 'w-20 h-20 rounded-full')); ?>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                        <?php the_author(); ?>
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?php echo get_the_author_meta('description') ?: __('71NEXT 團隊成員，專注於數位轉型與創新解決方案。', 'nexayi-blog'); ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Share -->
        <div class="mt-8 flex items-center justify-center gap-4">
            <span class="text-gray-500"><?php _e('分享文章：', 'nexayi-blog'); ?></span>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(get_permalink()); ?>&title=<?php echo urlencode(get_the_title()); ?>" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-gray-100 text-gray-600 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                </svg>
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-gray-100 text-gray-600 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385h-3.047v-3.47h3.047v-2.642c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953h-1.514c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385c5.737-.9 10.126-5.864 10.126-11.854z"/>
                </svg>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-gray-100 text-gray-600 hover:bg-blue-100 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                </svg>
            </a>
        </div>
    </div>
</article>

<!-- Related Posts -->
<?php
$related_posts = nexayi_related_posts(get_the_ID(), 3);
if ($related_posts->have_posts()) :
?>
<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">
            <?php _e('相關文章', 'nexayi-blog'); ?>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
                <?php get_template_part('template-parts/content', 'card'); ?>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl lg:text-4xl font-bold mb-6">
                <?php _e('需要專業的數位轉型協助？', 'nexayi-blog'); ?>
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

<?php
endwhile;
get_footer();
