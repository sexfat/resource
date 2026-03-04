</main>

<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8">
            <!-- Company Info -->
            <div class="col-span-2">
                <a href="<?php echo esc_url(nexayi_main_site_url('/')); ?>" class="text-2xl font-bold text-white">
                    71NEXT
                </a>
                <p class="mt-4 text-sm leading-relaxed">
                    <?php _e('數位轉型顧問公司，專注於企業數位化轉型、系統開發與 UX/UI 設計，協助企業打造符合使用者需求的數位產品。', 'nexayi-blog'); ?>
                </p>
                <!-- Social Links -->
                <div class="flex gap-4 mt-6">
                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors" aria-label="LinkedIn">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors" aria-label="Facebook">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385h-3.047v-3.47h3.047v-2.642c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953h-1.514c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385c5.737-.9 10.126-5.864 10.126-11.854z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Solutions -->
            <div>
                <h3 class="text-white font-semibold mb-4"><?php _e('解決方案', 'nexayi-blog'); ?></h3>
                <ul class="space-y-2">
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/esg')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('ESG 永續報告系統', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/legacy')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('舊系統翻新改造', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/enterprise')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('企業應用系統', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/website')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('品牌形象官網', 'nexayi-blog'); ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h3 class="text-white font-semibold mb-4"><?php _e('服務項目', 'nexayi-blog'); ?></h3>
                <ul class="space-y-2">
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/services/research')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('研究與策略', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/services/design')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('UX/UI 設計', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/services/development')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('軟體開發', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/services/consulting')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('數位顧問', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/services/maintenance')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('維運服務', 'nexayi-blog'); ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Resources -->
            <div>
                <h3 class="text-white font-semibold mb-4"><?php _e('資源中心', 'nexayi-blog'); ?></h3>
                <ul class="space-y-2">
                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('部落格', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/cases')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('案例', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/approach')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('方法論', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/resources/faq')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('常見問題', 'nexayi-blog'); ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Legal -->
            <div>
                <h3 class="text-white font-semibold mb-4"><?php _e('法律條款', 'nexayi-blog'); ?></h3>
                <ul class="space-y-2">
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/privacy')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('隱私權政策', 'nexayi-blog'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(nexayi_main_site_url('/cookies')); ?>" class="text-sm hover:text-white transition-colors">
                            <?php _e('Cookie 政策', 'nexayi-blog'); ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-gray-800 mt-12 pt-8 text-sm text-center">
            <p>&copy; <?php echo date('Y'); ?> 71NEXT. <?php _e('保留所有權利。', 'nexayi-blog'); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
