<?php
/**
 * Template part for displaying posts in card layout
 *
 * @package Nexayi_Blog
 */
?>

<article class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300">
    <!-- Thumbnail -->
    <a href="<?php the_permalink(); ?>" class="block aspect-video overflow-hidden">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('nexayi-card', array(
                'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300',
                'loading' => 'lazy'
            )); ?>
        <?php else : ?>
            <div class="w-full h-full bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                <svg class="w-16 h-16 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        <?php endif; ?>
    </a>

    <!-- Content -->
    <div class="p-6">
        <!-- Category & Date -->
        <div class="flex items-center gap-3 text-sm mb-3">
            <?php
            $categories = get_the_category();
            if (!empty($categories)) :
            ?>
            <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors">
                <?php echo esc_html($categories[0]->name); ?>
            </a>
            <?php endif; ?>
            <time datetime="<?php echo get_the_date('c'); ?>" class="text-gray-500">
                <?php echo get_the_date(); ?>
            </time>
        </div>

        <!-- Title -->
        <h2 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h2>

        <!-- Excerpt -->
        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3 mb-4">
            <?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?>
        </p>

        <!-- Read More -->
        <a href="<?php the_permalink(); ?>" class="inline-flex items-center text-blue-600 font-medium text-sm hover:text-blue-700 transition-colors group/link">
            <?php _e('閱讀更多', 'nexayi-blog'); ?>
            <svg class="w-4 h-4 ml-1 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</article>
