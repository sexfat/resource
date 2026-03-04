<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-white text-gray-900 font-sans antialiased'); ?>>
<?php wp_body_open(); ?>

<header class="sticky top-0 z-50 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <!-- Logo -->
            <a href="<?php echo esc_url(nexayi_main_site_url('/')); ?>" class="flex items-center gap-2">
                <svg width="40" height="38" viewBox="0 0 115 111" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50.7968 0.815995C49.8448 1.564 49.7088 3.73999 49.5048 17.136C49.3008 30.396 49.1648 32.776 48.2128 33.728C47.4648 34.408 46.7168 34.612 46.0368 34.272C45.4928 33.932 40.2568 29.036 34.4088 23.46C28.5608 17.816 23.1208 13.124 22.3048 13.056C20.4688 12.716 12.2408 20.74 12.2408 22.78C12.2408 23.732 15.6408 27.608 22.1688 34.068C33.1848 44.948 34.6128 46.92 32.9128 48.552C32.0288 49.504 29.5808 49.64 17.0008 49.64C4.42081 49.64 1.97281 49.776 1.08881 50.728C0.272809 51.544 0.000809042 53.244 0.000809042 57.8C0.000809042 66.3 -0.339191 66.096 12.9208 65.824L23.5968 65.62L30.6688 58.412C36.4488 52.496 38.6928 50.728 42.8408 48.756C49.7768 45.356 56.3728 44.404 63.0368 45.832C70.9928 47.464 74.9368 49.844 83.7768 58.276L91.7328 65.96H102.273C110.909 65.96 112.949 65.756 113.833 64.872C115.397 63.376 115.397 52.224 113.833 50.728C112.949 49.776 110.501 49.64 97.9888 49.64C81.1928 49.64 79.9688 49.368 81.8048 45.832C82.4168 44.744 87.3128 39.44 92.7528 34.068C98.1928 28.628 102.681 23.732 102.681 23.12C102.681 21.76 93.8408 12.92 92.4128 12.92C91.8688 12.92 86.5648 17.612 80.6488 23.256C74.7328 28.968 69.4288 33.932 68.8848 34.272C68.2048 34.612 67.4568 34.408 66.7088 33.728C65.7568 32.776 65.6208 30.396 65.4168 17.136C65.2808 3.73999 65.0768 1.564 64.1248 0.815995C63.4448 0.339995 60.7928 -4.90248e-06 57.4608 -4.90248e-06C54.0608 -4.90248e-06 51.4768 0.339995 50.7968 0.815995Z" fill="black"/>
                    <path d="M51.0688 55.828C46.4448 57.256 42.7728 60.384 26.7248 76.704L10.2688 93.5L15.8448 99.076C18.9048 102.204 21.6928 104.72 22.1008 104.72C22.5088 104.72 30.1248 97.376 39.1008 88.4C53.1768 74.324 55.6928 72.08 57.4608 72.08C59.2288 72.08 61.7448 74.324 75.8208 88.4C84.7968 97.376 92.4128 104.72 92.8208 104.72C93.2288 104.72 96.1528 102.136 99.2808 98.94L105.061 93.092L87.7208 75.956C68.0688 56.508 66.8448 55.624 58.4808 55.352C55.6928 55.216 52.3608 55.42 51.0688 55.828Z" fill="black"/>
                    <ellipse cx="57.1208" cy="98.6" rx="11.56" ry="11.56" fill="black"/>
                </svg>
                <div class="flex flex-col leading-tight">
                    <span class="text-[20px] font-semibold text-gray-900"><?php _e('秦毅數位科技', 'nexayi-blog'); ?></span>
                    <span class="text-[12px] text-gray-500">Nexayi Digital</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-8">
                <div class="relative group">
                    <a href="<?php echo esc_url(nexayi_main_site_url('/solutions')); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                        <?php _e('解決方案', 'nexayi-blog'); ?>
                    </a>
                    <div class="absolute top-full left-0 pt-2 hidden group-hover:block z-50">
                        <div class="bg-white rounded-lg shadow-lg border border-gray-100 py-2 min-w-[200px]">
                            <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/esg')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('ESG 永續報告系統', 'nexayi-blog'); ?>
                            </a>
                            <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/legacy')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('舊系統翻新改造', 'nexayi-blog'); ?>
                            </a>
                            <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/enterprise')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('企業應用系統', 'nexayi-blog'); ?>
                            </a>
                            <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/website')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('品牌形象官網', 'nexayi-blog'); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="relative group">
                    <a href="<?php echo esc_url(nexayi_main_site_url('/services')); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                        <?php _e('服務項目', 'nexayi-blog'); ?>
                    </a>
                    <div class="absolute top-full left-0 pt-2 hidden group-hover:block z-50">
                        <div class="bg-white rounded-lg shadow-lg border border-gray-100 py-2 min-w-[200px]">
                            <a href="<?php echo esc_url(nexayi_main_site_url('/services/research')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('研究與策略', 'nexayi-blog'); ?>
                            </a>
                            <a href="<?php echo esc_url(nexayi_main_site_url('/services/design')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('UX/UI 設計', 'nexayi-blog'); ?>
                            </a>
                            <a href="<?php echo esc_url(nexayi_main_site_url('/services/development')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('軟體開發', 'nexayi-blog'); ?>
                            </a>
                            <a href="<?php echo esc_url(nexayi_main_site_url('/services/consulting')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('數位顧問', 'nexayi-blog'); ?>
                            </a>
                            <a href="<?php echo esc_url(nexayi_main_site_url('/services/maintenance')); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                <?php _e('維運服務', 'nexayi-blog'); ?>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="<?php echo esc_url(nexayi_main_site_url('/cases')); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                    <?php _e('案例', 'nexayi-blog'); ?>
                </a>

                <a href="<?php echo esc_url(nexayi_main_site_url('/approach')); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                    <?php _e('方法論', 'nexayi-blog'); ?>
                </a>

                <a href="<?php echo esc_url(home_url('/')); ?>" class="text-blue-600 font-medium transition-colors">
                    <?php _e('資源', 'nexayi-blog'); ?>
                </a>

                <a href="<?php echo esc_url(nexayi_main_site_url('/about')); ?>" class="text-gray-700 hover:text-blue-600 font-medium transition-colors">
                    <?php _e('關於我們', 'nexayi-blog'); ?>
                </a>
            </nav>

            <!-- CTA Button -->
            <div class="hidden lg:flex items-center gap-4">
                <a href="<?php echo esc_url(nexayi_main_site_url('/contact')); ?>" class="inline-flex items-center justify-center font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500 px-6 py-3 text-base">
                    <?php _e('預約諮詢', 'nexayi-blog'); ?>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden p-2" aria-label="Toggle menu">
                <svg class="w-6 h-6 menu-open-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg class="w-6 h-6 menu-close-icon hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden overflow-hidden transition-all duration-300 max-h-0">
            <nav class="flex flex-col gap-2 pb-4">
                <a href="<?php echo esc_url(nexayi_main_site_url('/solutions')); ?>" class="block py-2 text-gray-700 hover:text-blue-600 font-medium">
                    <?php _e('解決方案', 'nexayi-blog'); ?>
                </a>
                <div class="pl-4 border-l-2 border-gray-100 ml-2">
                    <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/esg')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('ESG 永續報告系統', 'nexayi-blog'); ?>
                    </a>
                    <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/legacy')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('舊系統翻新改造', 'nexayi-blog'); ?>
                    </a>
                    <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/enterprise')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('企業應用系統', 'nexayi-blog'); ?>
                    </a>
                    <a href="<?php echo esc_url(nexayi_main_site_url('/solutions/website')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('品牌形象官網', 'nexayi-blog'); ?>
                    </a>
                </div>

                <a href="<?php echo esc_url(nexayi_main_site_url('/services')); ?>" class="block py-2 text-gray-700 hover:text-blue-600 font-medium">
                    <?php _e('服務項目', 'nexayi-blog'); ?>
                </a>
                <div class="pl-4 border-l-2 border-gray-100 ml-2">
                    <a href="<?php echo esc_url(nexayi_main_site_url('/services/research')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('研究與策略', 'nexayi-blog'); ?>
                    </a>
                    <a href="<?php echo esc_url(nexayi_main_site_url('/services/design')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('UX/UI 設計', 'nexayi-blog'); ?>
                    </a>
                    <a href="<?php echo esc_url(nexayi_main_site_url('/services/development')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('軟體開發', 'nexayi-blog'); ?>
                    </a>
                    <a href="<?php echo esc_url(nexayi_main_site_url('/services/consulting')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('數位顧問', 'nexayi-blog'); ?>
                    </a>
                    <a href="<?php echo esc_url(nexayi_main_site_url('/services/maintenance')); ?>" class="block py-2 text-gray-600 hover:text-blue-600 text-sm">
                        <?php _e('維運服務', 'nexayi-blog'); ?>
                    </a>
                </div>

                <a href="<?php echo esc_url(nexayi_main_site_url('/cases')); ?>" class="block py-2 text-gray-700 hover:text-blue-600 font-medium">
                    <?php _e('案例', 'nexayi-blog'); ?>
                </a>

                <a href="<?php echo esc_url(nexayi_main_site_url('/approach')); ?>" class="block py-2 text-gray-700 hover:text-blue-600 font-medium">
                    <?php _e('方法論', 'nexayi-blog'); ?>
                </a>

                <a href="<?php echo esc_url(home_url('/')); ?>" class="block py-2 text-blue-600 font-medium">
                    <?php _e('資源', 'nexayi-blog'); ?>
                </a>

                <a href="<?php echo esc_url(nexayi_main_site_url('/about')); ?>" class="block py-2 text-gray-700 hover:text-blue-600 font-medium">
                    <?php _e('關於我們', 'nexayi-blog'); ?>
                </a>

                <div class="pt-4">
                    <a href="<?php echo esc_url(nexayi_main_site_url('/contact')); ?>" class="inline-flex items-center justify-center w-full font-medium rounded-lg transition-colors duration-200 bg-blue-600 text-white hover:bg-blue-700 px-6 py-3 text-base">
                        <?php _e('預約諮詢', 'nexayi-blog'); ?>
                    </a>
                </div>
            </nav>
        </div>
    </div>
</header>

<main>
