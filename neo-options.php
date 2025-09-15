<?php
// Control core classes for avoid errors
if( class_exists( 'CSF' ) ) {

    //
    // Set a unique slug-like ID
    $prefix = 'options';

    //
    // Create options
    CSF::createOptions( $prefix, array(
        'menu_title' => 'تنظیمات قالب',
        'menu_slug'  => 'neo-options',
        'framework_title' => 'تنظیمات پیشرو',
        'menu_icon' => 'dashicons-image-filter',
        'footer_text' => 'توسعه داده توسط رضاقادری'
    ) );


    CSF::createSection( $prefix, array(
        'id' => 'common_options',
        'title'  => 'تنظیمات عمومی',
        'icon' => 'fas fa-home',
    ) );
    CSF::createSection( $prefix, array(
        'title'  => 'همگانی',
        'parent' => 'common_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات عمومی ',
            ),
            array(
                'id'    => 'logo_width',
                'type'  => 'slider',
                'title' => 'بیشترین پهنای تصویر لوگو (px) ',
                'desc' => 'بیشترین عرض برای تصویر لوگو در سربرگ را تنظیم کنید. به پیکسل',
                'min' => 50,
                'max' => 500,
                'unit' => 'px',
                'default' => '130',
            ),
            array(
                'id'    => 'favicon_option',
                'type'  => 'media',
                'title' => 'تصویر فاوآیکون',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default' => array(
                    'url'=> get_template_directory_uri().'/img/fav.png',
                ),
                'preview_size' => 'full',
            ),
            array(
                'id'    => 'container_width',
                'type'  => 'slider',
                'title' => 'عرض محدوده محتوا - کانتینر (px) ',
                'desc' => 'بهترین سایز 1440 پیکسل میباشدل',
                'min' => 1000,
                'max' => 1600,
                'unit' => 'px',
                'default' => '1440',
            ),
            array(
                'id'      => 'main_color',
                'type'    => 'color',
                'title'   => 'رنگ اصلی قالب',
                'subtitle'   => 'رنگ اصلی قالب را انتخاب کنید',
                'default' => 'rgb(232,58,58)',
            ),
            array(
                'id'      => 'second_color',
                'type'    => 'color',
                'title'   => 'رنگ مکمل قالب',
                'subtitle'   => 'رنگ مکمل قالب را انتخاب کنید',
                'default' => 'rgb(232,58,58)',
            ),
            array(
                'id'    => 'bg_body',
                'type'  => 'background',
                'title' => 'پس زمینه سایت',
                'subtitle' => 'برای بک گراند سایت میتوانید یک رنگ یا تصویر انتخاب کنید - پیشفرض سفید است',
                'default' => array(
                    'background-color' => '#fff',
                ),
                'output' => array('body'),
            ),
        )
    ) );

    CSF::createSection( $prefix, array(
        'id' => 'header_options',
        'title'  => 'سربرگ',
        'icon' => 'fas fa-th-large',
    ) );
    

    CSF::createSection($prefix , array(
        'title'  => 'تنظیمات سربرگ',
        'parent' => 'header_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات سربرگ ',
            ),
            array(
                'id'          => 'select_header',
                'type'        => 'select',
                'title'       => 'انتخاب سربرگ',
                'subtitle' => 'انتخاب کنید کدام نوع سربرگ می خواهید نمایش داده شود',
                'options'     => array(
                    'one_header'  => 'سربرگ اول',
                    'two_header'  => 'سربرگ دوم',
                ),
                'default'     => 'one_header',
            ),
            array(
                'id'    => 'logo_option',
                'type'  => 'media',
                'title'    => 'تصویر لوگو',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default'  => array(
                    'url'=>get_template_directory_uri().'/img/logo.png'
                ),
                'preview_size'  => 'full',
            ),
            array(
                'id'    => 'logo_mobile_option',
                'type'  => 'media',
                'title'    => 'لوگو موبایل',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default'  => array(
                    'url'=>get_template_directory_uri().'/img/logo.png'
                ),
                'preview_size'  => 'full',
            ),
            array(
                'id'    => 'active_cart',
                'type'  => 'switcher',
                'title'    => 'نمایش دکمه سبدخرید',
                'subtitle' => 'نمایش/عدم نمایش نوار بالا',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'    => 'header_phone',
                'type'  => 'text',
                'title'    => 'شماره تماس سربرگ',
                'subtitle' => 'شماره تماس را با فرمت بین‌المللی وارد کنید (مثال: 989101234567)',
                'default'  => '',
            ),
            array(
                'id'    => 'active_megamenu',
                'type'  => 'switcher',
                'title'    => 'نمایش مگامنو',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'      => 'title_megamenu',
                'type'    => 'text',
                'title'    => 'عنوان مگامنو',
                'default'    => 'دسته بندی محصول',
                'dependency' => array( 'active_megamenu', '==', 'true' ),
            ),
            
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات زیر منوط به انتخاب سربرگ دوم هستند ',
                'dependency' => array( 'select_header', '==', 'two_header' ),
            ),
            array(
                'id'    => 'active_search',
                'type'  => 'switcher',
                'title'    => 'نمایش دکمه جستجو',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
                'dependency' => array( 'select_header', '==', 'two_header' ),
            ),
            array(
                'id'    => 'active_account',
                'type'  => 'switcher',
                'title'    => 'نمایش حساب کاربری',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
                'dependency' => array( 'select_header', '==', 'two_header' ),
            ),
            array(
                'id'    => 'bg_header_two',
                'type'  => 'background',
                'title'    => 'رنگ پس زمینه هدر' ,
                'subtitle' => 'پیشفرض سفید است',
                'default'                         => array(
                    'background-color'              => '#353535',
                ),
                'output'    => array('.header-two'),
                'background_size'               => false,
                'background_position'           => false,
                'background_repeat'             => false,
                'background_image'             => false,
                'background_attachment'             => false,
                'dependency' => array( 'select_header', '==', 'two_header' ),
            ),
            array(
                'id'    => 'main_colorcolor_header_two',
                'type'  => 'color',
                'title'    => 'رنگ متن های هدر' ,
                'subtitle' => 'پیشفرض تیره است',
                'default'  => '#fff',
                'output'    => array('.header-two .megamenu-box span.title-megamenu','.header-two .megamenu-box','.header-two .menu-header > ul > li > a','.header-two .m-h-left i','.header-two #hamberger','.header-two .account-btn label'),
                'dependency' => array( 'select_header', '==', 'two_header' ),
            ),
        )
    ));

    CSF::createSection($prefix , array(
        'title'  => 'تایپوگرافی',
        'icon'   => 'fas fa-font',
        'id'    => 'typography_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات تایپوگرافی ',
            ),
            array(
                'id'      => 'font_body',
                'type'    => 'typography',
                'title'          => 'فونت بدنه سایت',
                'subtitle'       => 'ترجیحا تغییر ندید چون الان در بهترین حالته',
                'output'      => array('body'),
                'default' => array(
                    'color'       => '#303030',
                    'font-family' => 'yekanbakh',
                    'font-size'   => '14',
                    'line-height' => '20',
                    'unit'        => 'px',

                ),
            ),
        )
    ));


    CSF::createSection($prefix , array(
        'title'  => 'نوشته ها',
        'icon'   => 'fas fa-pencil-alt',
        'id'    => 'blog_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات صفحه داخلی مقالات ',
            ),
            array(
                'id'        => 'sidebar_position_single',
                'type'      => 'image_select',
                'title'     => 'موقعیت سایدبار صفحه نوشته ها',
                'subtitle'     => 'میتوانید سایدبار را سمت چپ/راست قرار دهید یا مخفی کنید',
                'options'   => array(
                    'right' => get_template_directory_uri().'/img/panel/right.png',
                    'none' => get_template_directory_uri().'/img/panel/none.png',
                    'left' => get_template_directory_uri().'/img/panel/left.png',
                ),
                'default'   => 'left'
            ),
            array(
                'id'    => 'active_related_post',
                'type'  => 'switcher',
                'title'    => 'نمایش مطالب مرتبط',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
        )
    ));


    

    CSF::createSection($prefix,array(
        'title' => 'تنظیمات محصول',
        'icon'   => 'fas fa-dumpster',
        'id'    => 'product_options',
    ));

    CSF::createSection($prefix,array(
        'title' => 'صفحه محصول',
        'id'    => 'section_product_options',
        'parent' => 'product_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات صفحه داخلی محصول ',
            ),
            array(
                'id'    => 'free_shipping_min',
                'type'  => 'number',
                'title'    => 'حداقل مبلغ برای ارسال رایگان',
                'subtitle' => 'مبلغ حداقل برای فعال شدن ارسال رایگان را وارد کنید',
                'default'  => '150000',
                'desc' => 'لطفا این مبلغ را با مبلغ تعیین شده در تنظیمات ووکامرس > حمل و نقل > ارسال رایگان یکسان قرار دهید',
            ),
            array(
                'id'    => 'active_brand',
                'type'  => 'switcher',
                'title'    => 'نمایش برند محصول',
                'default'  => true,
                'text_on'  => 'فعال',
                'text_off' => 'غیرفعال',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_category',
                'type'  => 'switcher',
                'title'    => 'نمایش دسته بندی محصول',
                'default'  => true,
                'text_on'  => 'فعال',
                'text_off' => 'غیرفعال',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_stock',
                'type'  => 'switcher',
                'title'    => 'نمایش موجود در انبار',
                'default'  => true,
                'text_on'  => 'فعال',
                'text_off' => 'غیرفعال',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_excerpt_content',
                'type'  => 'switcher',
                'title'    => 'نمایش توضیحات کوتاه محصول',
                'default'  => false,
                'text_on'  => 'فعال',
                'text_off' => 'غیرفعال',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_attr',
                'type'  => 'switcher',
                'title'    => 'نمایش ویژگی های محصول',
                'default'  => true,
                'text_on'  => 'فعال',
                'text_off' => 'غیرفعال',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_related_product',
                'type'  => 'switcher',
                'title'    => 'نمایش محصولات مرتبط ',
                'default'  => true,
                'text_on'  => 'فعال',
                'text_off' => 'غیرفعال',
                'text_width' => 80,
            ),

            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات نظرات محصول ',
            ),
            array(
                'id'    => 'active_slider_reviews',
                'type'  => 'switcher',
                'title'    => 'نمایش آیتم های اسلایدر در نظرات ',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'      => 'review_but',
                'type'    => 'text',
                'title'    => 'عنوان آیتم اول',
                'default'    => 'زیبایی',
                'dependency' => array( 'active_slider_reviews', '==', 'true' ),
            ),
            array(
                'id'      => 'review_power',
                'type'    => 'text',
                'title'    => 'عنوان آیتم دوم',
                'default'    => 'قدرت',
                'dependency' => array( 'active_slider_reviews', '==', 'true' ),
            ),
            array(
                'id'      => 'review_quality',
                'type'    => 'text',
                'title'    => 'عنوان آیتم سوم',
                'default'    => 'کیفیت ساخت',
                'dependency' => array( 'active_slider_reviews', '==', 'true' ),
            ),
            array(
                'id'          => 'review_property',
                'type'        => 'text',
                'title'    => 'عنوان آیتم چهارم',
                'default'    => 'امکانات',
                'dependency' => array( 'active_slider_reviews', '==', 'true' ),
            ),
            array(
                'id'          => 'review_buy',
                'type'        => 'text',
                'title'    => 'عنوان آیتم پنجم',
                'default'    => 'ارزش خرید',
                'dependency' => array( 'active_slider_reviews', '==', 'true' ),
            ),
        )
    ));
    CSF::createSection($prefix , array(
        'title'  => 'فاکتور',
        'icon'   => 'dashicons dashicons-media-text',
        'id'    => 'instagram_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات صفحه فاکتور ',
            ),
            array(
                'id'    => 'invoice_logo_option',
                'type'  => 'media',
                'title'    => 'تصویر لوگو',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default'  => array(
                    'url'=>get_template_directory_uri().'/img/logo.png'
                ),
                'preview_size'  => 'full',
            ),
            array(
                'id'      => 'address-1',
                'type'    => 'text',
                'title'   => 'آدرس فروشگاه(استان)',
                'default' => 'فارس',
              ),
              array(
                'id'      => 'address-2',
                'type'    => 'text',
                'title'   => 'آدرس فروشگاه(شهر)',
                'default' => 'شیراز',
              ),
              array(
                'id'      => 'address-3',
                'type'    => 'text',
                'title'   => 'کد پستی فروشگاه',
                'default' => '7175651768',
              ),
              array(
                'id'      => 'address-4',
                'type'    => 'text',
                'title'   => 'شماره تلفن فروشگاه',
                'default' => '09010863153',
              ),
              array(
                'id'      => 'down-invoice',
                'type'    => 'text',
                'title'   => 'متن پایین فاکتور',
              ),

        
        )
    ));

    CSF::createSection($prefix,array(
        'title' => 'دکمه ارتباط باما',
        'icon'   => 'fas fa-headphones-alt',
        'id'    => 'contact_us',

        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'دکمه ارتباط با ما (شناور پایین سمت راست) ',
            ),
            array(
                'id'    => 'active_contact_us',
                'type'  => 'switcher',
                'title'    => 'نمایش دکمه در دسکتاپ',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_contact_us_mobile',
                'type'  => 'switcher',
                'title'    => 'نمایش دکمه در موبایل',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'    => 'background_contact_us',
                'type'  => 'background',
                'title'    => 'رنگ دکمه' ,
                'subtitle' => 'پیشفرض قرمز است',
                'default'                         => array(
                    'background-color'              => '#f93423',
                ),
                'output'    => array('.floating-contact .floating-button'),
                'background_size'               => false,
                'background_position'           => false,
                'background_repeat'             => false,
                'background_image'             => false,
                'background_attachment'             => false,
            ),
            array(
                'type'    => 'subheading',
                'content' => 'هرکدام از موارد زیر را پر کنید نمایش داده میشود',
            ),
            array(
                'id'      => 'contact_tell',
                'type'    => 'text',
                'title'    => 'شماره تماس',
                'default' => '#',
            ),
            array(
                'id'          => 'contact_telegram',
                'type'        => 'text',
                'title'    => 'آیدی تلگرام',
                'default' => '#',
            ),
            array(
                'id'          => 'contact_instagram',
                'type'        => 'text',
                'title'    => 'آیدی اینستاگرام',
                'default' => '#',
            ),
            array(
                'id'          => 'contact_whatsup',
                'type'        => 'text',
                'title'    => 'شماره واتساپ',
                'subtitle'    => 'شماره را در فرمت بین المللی بنویسید ( مثال : 989101234567',
                'default' => '#',
            ),
            array(
                'id'          => 'contact_bale',
                'type'        => 'text',
                'title'    => 'آدرس حساب پیام رسان بله',
                'default' => '#',
            ),
            array(
                'id'          => 'contact_rubika',
                'type'        => 'text',
                'title'    => 'آدرس حساب پیام رسان روبیکا',
                'default' => '#',
            ),
            array(
                'id'          => 'contact_soroush',
                'type'        => 'text',
                'title'    => 'آدرس حساب پیام رسان سروش',
                'default' => '#',
            ),
            array(
                'id'          => 'contact_email',
                'type'        => 'text',
                'title'    => 'ادرس ایمیل',
                'default' => '#',
            ),

        )
    ));

    CSF::createSection($prefix,array(
        'title' => 'تنظیمات فوتر',
        'icon'   => 'fas fa-pallet',
        'id'    => 'footer_options',
    ));
    CSF::createSection($prefix,array(
        'title' => ' فوتر',
        'id'    => 'footer',
        'parent' => 'footer_options',
        'fields' => array(
            array(
                'id'    => 'text_footer_line',
                'type'  => 'wp_editor',
                'title'    => 'محتوای دلخواه (بالای متن کپی رایت نمایش داده میشود)' ,
                'default'          => 'پاسخگویی تلفنی از شنبه تا پنجشنبه ساعت ۹ الی ۲۰     |     شماره تماس : 09010863153     |     reza.ghaderi1383@gmail.com',
                'height' => '80px',
            ),
            array(
                'id'    => 'text_copy_right',
                'type'  => 'wp_editor',
                'title'    => 'متن کپی رایت' ,
                'default'          => 'کلیه حقوق این وب سایت متعلق به نئوشاپ می باشد',
                'height' => '80px',
            ),
            array(
                'type'    => 'subheading',
                'content' => 'لینک صفحات اجتماعی  ',
            ),
            array(
                'id'        => 'social_group',
                'type'      => 'group',
                'title'     => 'افزودن شبکه اجتماعی',
                'button_title' => 'افزودن جدید',
                'fields'    => array(
                    array(
                        'id'    => 'text_social',
                        'type'  => 'text',
                        'title' => 'عنوان',
                    ),
                    array(
                        'id'    => 'icon_social',
                        'type'  => 'icon',
                        'title'    => 'آیکون',
                    ),
                    array(
                        'id'    => 'link_social',
                        'type'  => 'text',
                        'title' => 'لینک صفحه',
                    ),
                ),
            ),
        )
    ));
    CSF::createSection($prefix,array(
        'title' => 'اپلیکیشن',
        'id' => 'application',
        'parent' => 'footer_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات نمایش اپلیکیشن در فوتر ',
            ),
            array(
                'id'    => 'active_application',
                'type'  => 'switcher',
                'title'    => 'نمایش دانلود اپلیکیشن در فوتر ',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'    => 'background_application',
                'type'  => 'background',
                'title'    => 'رنگ پس زمینه' ,
                'subtitle' => 'پیشفرض طوسی است',
                'default'                         => array(
                    'background-color'              => '#f3f4f6',
                ),
                'output'    => array('.application'),
                'background_size'               => false,
                'background_position'           => false,
                'background_repeat'             => false,
                'background_image'             => false,
                'background_attachment'             => false,
                'dependency' => array( 'active_application', '==', 'true' ),
            ),
            array(
                'id'    => 'color_application_title',
                'type'  => 'color',
                'title' => 'رنگ متن ',
                'subtitle'    => 'پیشفرض تیره است' ,
                'default'  => '#303030',
                'output'    => array('.application .right'),
                'dependency' => array( 'active_application', '==', 'true' ),
            ),
            array(
                'id'    => 'icon_application',
                'type'  => 'media',
                'title'    => 'آیکون اپلیکیشن',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default'  => array(
                    'url'=>get_template_directory_uri().'/img/icon-application.png'
                ),
                'preview_size'  => 'full',
                'dependency' => array( 'active_application', '==', 'true' ),
            ),
            array(
                'type'    => 'subheading',
                'content' => 'هرکدام از موارد زیر را پر کنید نمایش داده میشود ',
            ),
            array(
                'id'          => 'application_play',
                'type'        => 'text',
                'title'    => 'لینک دانلود از گوگل پلی',
                'default'    => '#',
                'dependency' => array( 'active_application', '==', 'true' ),
            ),
            array(
                'id'          => 'application_bazar',
                'type'        => 'text',
                'title'    => 'لینک دانلود ار کافه بازار',
                'default'    => '#',
                'dependency' => array( 'active_application', '==', 'true' ),
            ),
            array(
                'id'          => 'application_myket',
                'type'        => 'text',
                'title'    => 'لینک دانلود از مایکت',
                'default'    => '#',
                'dependency' => array( 'active_application', '==', 'true' ),
            ),
            array(
                'id'          => 'application_sibapp',
                'type'        => 'text',
                'title'    => 'لینک دانلود از سیب اپ',
                'default'    => '#',
                'dependency' => array( 'active_application', '==', 'true' ),
            ),
        )
    ));


    CSF::createSection($prefix,array(
        'title' => 'حساب کاربری',
        'icon'   => 'fas fa-user',
        'id'    => 'myaccount_options',
    ));
    CSF::createSection($prefix,array(
        'title' => 'پیشخوان ووکامرس',
        'icon'   => 'el el-instagram',
        'id'    => 'panel_woocommerece',
        'parent' => 'myaccount_options',
        'fields' => array(
            array(
                'id'    => 'active_register_time',
                'type'  => 'switcher',
                'title'    => 'نمایش تاریخ عضویت',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_tital_orders',
                'type'  => 'switcher',
                'title'    => 'نمایش مجموع سفارشات',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'    => 'active_total_comments',
                'type'  => 'switcher',
                'title'    => 'نمایش مجموع دیدگاه ها',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'       => 'active_total_payment',
                'type'     => 'switcher',
                'title'    => 'نمایش مجموع پرداخت ها',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'       => 'active_order_pending',
                'type'     => 'switcher',
                'title'    => ' نمایش سفارشات در انتظار پرداخت',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'       => 'active_order_process',
                'type'     => 'switcher',
                'title'    => 'نمایش سفارشات درحال انجام',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'       => 'active_order_complete',
                'type'     => 'switcher',
                'title'    => 'نمایش سفارشات تحویل شده',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'       => 'active_order_return',
                'type'     => 'switcher',
                'title'    => 'نمایش سفارشات لغو شده',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'       => 'active_order_refunded',
                'type'     => 'switcher',
                'title'    => 'نمایش تب مرجوع شده در لیست سفارشات پنل کاربری',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'       => 'active_notif_myaccount',
                'type'     => 'switcher',
                'title'    => 'نمایش اطلاعیه',
                'default'  => true,
                'text_on'  => 'نمایش',
                'text_off' => 'مخفی',
                'text_width' => 80,
            ),
            array(
                'id'        => 'title_notif_myaccount',
                'type'             => 'text',
                'title'    => 'عنوان اطلاعیه' ,
                'placeholder'    => 'تخفیف خرید اول' ,
                'default'    => 'اطلاعیه',
                'dependency' => array( 'active_notif_myaccount', '==', 'true' ),
            ),
            array(
                'id'        => 'content_notif_myaccount',
                'type'  => 'wp_editor',
                'title'    => 'متن اطلاعیه' ,
                'height' => '80px',
                'dependency' => array( 'active_notif_myaccount', '==', 'true' ),
            ),

        )
    ));
    CSF::createSection($prefix,array(
        'title' => 'ثبت نام / ورود',
        'icon'   => 'el el-instagram',
        'id'    => 'register_login_options',
        'parent' => 'myaccount_options',
        
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات صفحه ورود و ثبت نام',
            ),
            array(
                'id'    => 'login_back',
                'type'  => 'background',
                'title'    => 'پس زمینه صفحه لاگین ' ,
                'output'    => array('.back-register-login'),
            ),
            array(
                'id'    => 'login_logo',
                'type'  => 'media',
                'title'    => 'لوگو فرم لاگین',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default'  => array(
                    'url'=>get_template_directory_uri().'/img/logo.png'
                ),
                'preview_size'  => 'full',
            ),
            array(
                'id'          => 'login_type',
                'type'        => 'select',
                'title'       => 'نوع سیستم ورود',
                'subtitle'    => 'انتخاب کنید کدام روش ورود فعال باشد',
                'options'     => array(
                    'email'     => 'ورود با ایمیل (معمولی)',
                    'otp'       => 'ورود با رمز یکبار مصرف',
                    'both'      => 'هر دو روش',
                ),
                'default'     => 'email',
            ),
            array(
                'id'    => 'email_otp_enabled',
                'type'  => 'switcher',
                'title' => 'فعالسازی OTP ایمیل',
                'subtitle' => 'ارسال و تایید کد یک‌بارمصرف از طریق ایمیل فعال شود',
                'default' => false,
                'text_on'  => 'فعال',
                'text_off' => 'غیرفعال',
                'text_width' => 90,
                'dependency' => array( 'login_type', 'any', 'email,both' ),
            ),
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات سرویس پیامک',
                'dependency' => array( 'login_type', 'any', 'otp,both' ),
            ),
            array(
                'id'          => 'sms_service',
                'type'        => 'select',
                'title'       => 'سرویس پیامک',
                'subtitle'    => 'انتخاب کنید از کدام سرویس پیامک استفاده می‌کنید',
                'options'     => array(
                    'melipayamak'  => 'ملی پیامک',
                    'kavenegar'    => 'کاوه نگار',
                    'smsir'        => 'SMS.ir',
                    'ippanel'      => 'IPPanel',
                ),
                'default'     => 'melipayamak',
                'dependency' => array( 'login_type', 'any', 'otp,both' ),
            ),
            array(
                'id'      => 'sms_username',
                'type'    => 'text',
                'title'   => 'نام کاربری سرویس پیامک',
                'dependency' => array( 'login_type', 'any', 'otp,both' ),
            ),
            array(
                'id'      => 'sms_password',
                'type'    => 'text',
                'title'   => 'رمز عبور سرویس پیامک',
                'attributes' => array(
                    'type' => 'password',
                ),
                'dependency' => array( 'login_type', 'any', 'otp,both' ),
            ),
            array(
                'id'      => 'sms_number',
                'type'    => 'text',
                'title'   => 'شماره ارسال کننده',
                'subtitle'=> 'شماره ای که پیامک‌ها از آن ارسال می‌شود',
                'dependency' => array( 'login_type', 'any', 'otp,both' ),
            ),
            array(
                'id'      => 'sms_template_id',
                'type'    => 'text',
                'title'   => 'شماره قالب پیامک',
                'subtitle'=> 'شماره قالب پیامک در سرویس ملی پیامک',
                'dependency' => array( 'sms_service', '==', 'melipayamak' ),
            ),
            array(
                'id'      => 'kavenegar_api_key',
                'type'    => 'text',
                'title'   => 'API Key کاوه نگار',
                'subtitle'=> 'کلید API سرویس کاوه نگار',
                'dependency' => array( 'sms_service', '==', 'kavenegar' ),
            ),
            array(
                'id'      => 'kavenegar_template_id',
                'type'    => 'text',
                'title'   => 'شماره قالب کاوه نگار',
                'subtitle'=> 'شماره قالب پیامک در سرویس کاوه نگار',
                'dependency' => array( 'sms_service', '==', 'kavenegar' ),
            ),
            array(
                'id'      => 'smsir_api_key',
                'type'    => 'text',
                'title'   => 'API Key SMS.ir',
                'subtitle'=> 'کلید API سرویس SMS.ir',
                'dependency' => array( 'sms_service', '==', 'smsir' ),
            ),
            array(
                'id'      => 'smsir_template_id',
                'type'    => 'text',
                'title'   => 'شماره قالب SMS.ir',
                'subtitle'=> 'شماره قالب پیامک در سرویس SMS.ir',
                'dependency' => array( 'sms_service', '==', 'smsir' ),
            ),
            array(
                'id'      => 'ippanel_username',
                'type'    => 'text',
                'title'   => 'نام کاربری IPPanel',
                'subtitle'=> 'نام کاربری سرویس IPPanel',
                'dependency' => array( 'sms_service', '==', 'ippanel' ),
            ),
            array(
                'id'      => 'ippanel_password',
                'type'    => 'text',
                'title'   => 'رمز عبور IPPanel',
                'subtitle'=> 'رمز عبور سرویس IPPanel',
                'attributes' => array(
                    'type' => 'password',
                ),
                'dependency' => array( 'sms_service', '==', 'ippanel' ),
            ),
            array(
                'id'      => 'ippanel_number',
                'type'    => 'text',
                'title'   => 'شماره ارسال کننده IPPanel',
                'subtitle'=> 'شماره ای که پیامک‌ها از آن ارسال می‌شود',
                'dependency' => array( 'sms_service', '==', 'ippanel' ),
            ),
            array(
                'id'      => 'ippanel_template_id',
                'type'    => 'text',
                'title'   => 'شماره قالب IPPanel',
                'subtitle'=> 'شماره قالب پیامک در سرویس IPPanel',
                'dependency' => array( 'sms_service', '==', 'ippanel' ),
            ),
            array(
                'id'      => 'otp_message',
                'type'    => 'text',
                'title'   => 'پیام ارسال کد تایید',
                'subtitle'=> 'متن پیامک ارسالی - از [code] برای نمایش کد استفاده کنید',
                'default' => 'کد تایید شما: [code]',
                'dependency' => array( 'login_type', 'any', 'otp,both' ),
            ),
        )
    ));

    CSF::createSection($prefix,array(
        'title' => 'صفحه ورود ادمین',
        'icon'   => 'fas fa-user-shield',
        'id'    => 'admin_login_options',
        'fields' => array(
            array(
                'id'          => 'admin_login_type',
                'type'        => 'select',
                'title'       => 'نوع صفحه ورود ادمین',
                'subtitle'    => 'انتخاب کنید کدام نوع صفحه ورود نمایش داده شود',
                'options'     => array(
                    'custom'   => 'اختصاصی قالب',
                    'default'  => 'پیش‌فرض وردپرس',
                ),
                'default'     => 'custom',
            ),
            array(
                'id'    => 'admin_login_logo',
                'type'  => 'media',
                'title' => 'لوگو صفحه ورود ادمین',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default'  => array(
                    'url'=>get_template_directory_uri().'/img/logo.png'
                ),
                'preview_size'  => 'full',
                'dependency' => array( 'admin_login_type', '==', 'custom' ),
            ),
            array(
                'id'    => 'admin_login_img',
                'type'  => 'media',
                'title' => 'تصویر صفحه ورود ادمین',
                'subtitle' => 'آپلود تصویر:png, jpg or gif file',
                'default'  => array(
                    'url'=>get_template_directory_uri().'/img/admin.jpg'
                ),
                'preview_size'  => 'full',
                'dependency' => array( 'admin_login_type', '==', 'custom' ),
            ),

            array(
                'id'      => 'admin_color',
                'type'    => 'color',
                'title'   => 'رنگ پس زمینه لاگین ادمین',
                'subtitle'   => 'رنگ پس زمینه لاگین ادمین را انتخاب کنید',
                'default' => '#e63946',
                'dependency' => array( 'admin_login_type', '==', 'custom' ),
            ),
            
        )
    ));

    // neo Support Settings
    CSF::createSection( $prefix, array(
        'id' => 'neo_support_options',
        'title'  => 'پشتیبانی و تیکت',
        'icon' => 'fas fa-headset',
    ) );

    // General Settings
    CSF::createSection( $prefix, array(
        'title'  => 'تنظیمات عمومی',
        'parent' => 'neo_support_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات عمومی پشتیبانی',
            ),
            array(
                'id'    => 'display_icon_send_ticket',
                'type'  => 'switcher',
                'title' => 'نمایش دکمه شناور تیکت',
                'subtitle' => 'نمایش دکمه شناور برای ارسال تیکت',
                'default' => false,
            ),
            array(
                'id'    => 'icon_neo_ticket_front',
                'type'  => 'media',
                'title' => 'آیکون دکمه شناور',
                'subtitle' => 'آپلود تصویر آیکون دکمه شناور',
                'preview_size' => 'full',
                'dependency' => array( 'display_icon_send_ticket', '==', 'true' ),
            ),
            array(
                'id'      => 'position_icon_neo_ticket_front',
                'type'    => 'select',
                'title'   => 'موقعیت دکمه شناور',
                'subtitle'   => 'انتخاب موقعیت دکمه شناور',
                'options' => array(
                    'left'  => 'چپ',
                    'right' => 'راست',
                ),
                'default' => 'right',
                'dependency' => array( 'display_icon_send_ticket', '==', 'true' ),
            ),
            array(
                'id'    => 'select_page_ticket',
                'type'  => 'select',
                'title' => 'صفحه تیکت (در صورت عدم نصب ووکامرس)',
                'subtitle' => 'انتخاب صفحه برای نمایش تیکت‌ها',
                'options' => 'pages',
                'placeholder' => 'لطفا یک صفحه انتخاب کنید',
            ),
            array(
                'id'    => 'template_send_ticket_email',
                'type'  => 'wp_editor',
                'title' => 'قالب ایمیل تیکت ارسالی توسط ادمین',
                'subtitle' => 'قالب ایمیل برای تیکت‌های ارسالی توسط ادمین',
                'settings' => array(
                    'textarea_rows' => 10,
                ),
            ),
        )
    ) );

    // Ticket Settings
    CSF::createSection( $prefix, array(
        'title'  => 'تنظیمات تیکت',
        'parent' => 'neo_support_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات تیکت',
            ),
            array(
                'id'    => 'require_procut_user_wpyar',
                'type'  => 'switcher',
                'title' => 'اجباری کردن انتخاب محصول',
                'subtitle' => 'انتخاب محصول را اجباری کنید',
                'default' => false,
            ),
            array(
                'id'    => 'text_top_send_mail_neo_ticket',
                'type'  => 'wp_editor',
                'title' => 'راهنمایی برای مشتریان قبل از ارسال تیکت',
                'subtitle' => 'متن راهنمایی که قبل از ارسال تیکت نمایش داده می‌شود',
                'settings' => array(
                    'textarea_rows' => 5,
                ),
            ),
        )
    ) );

    // File Settings
    CSF::createSection( $prefix, array(
        'title'  => 'تنظیمات فایل',
        'parent' => 'neo_support_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات آپلود فایل',
            ),
            array(
                'id'    => 'size_of_file_wpyartik',
                'type'  => 'text',
                'title' => 'حداکثر حجم آپلود (مگابایت)',
                'subtitle' => 'حداکثر حجم فایل قابل آپلود',
                'default' => '10',
            ),
            array(
                'id'    => 'mojaz_file_upload_user_wpyar',
                'type'  => 'text',
                'title' => 'پسوندهای مجاز فایل',
                'subtitle' => 'پسوندهای مجاز برای آپلود فایل',
                'default' => '.png,.jpg,.jpeg',
                'desc' => 'مثال: .png,.jpg,.jpeg',
            ),
        )
    ) );

    // Support Staff Notifications
    CSF::createSection( $prefix, array(
        'title'  => 'اطلاع‌رسانی به پشتیبان',
        'parent' => 'neo_support_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات اطلاع‌رسانی به پشتیبان',
            ),
            array(
                'id'    => 'active_send_mail_to_poshtiban',
                'type'  => 'switcher',
                'title' => 'فعال کردن ارسال ایمیل به پشتیبان',
                'subtitle' => 'ارسال ایمیل به پشتیبان را فعال کنید',
                'default' => true,
            ),
            array(
                'type'    => 'subheading',
                'content' => 'قالب ایمیل (زمان ارسال تیکت)',
            ),
            array(
                'id'    => 'subject_mail_poshtiban_new',
                'type'  => 'text',
                'title' => 'موضوع ایمیل',
                'subtitle' => 'موضوع ایمیل ارسالی به پشتیبان',
                'default' => 'تیکت جدید دریافت شد',
            ),
            array(
                'id'    => 'poshtiban_text_email_send',
                'type'  => 'wp_editor',
                'title' => 'متن ایمیل',
                'subtitle' => 'متن ایمیل ارسالی به پشتیبان',
                'settings' => array(
                    'textarea_rows' => 10,
                ),
            ),
            array(
                'type'    => 'subheading',
                'content' => 'قالب ایمیل (زمان پاسخ به تیکت)',
            ),
            array(
                'id'    => 'subject_mail_poshtiban_answer',
                'type'  => 'text',
                'title' => 'موضوع ایمیل پاسخ',
                'subtitle' => 'موضوع ایمیل پاسخ به تیکت',
                'default' => 'پاسخ به تیکت',
            ),
            array(
                'id'    => 'poshtiban_text_email_send_answer',
                'type'  => 'wp_editor',
                'title' => 'متن ایمیل پاسخ',
                'subtitle' => 'متن ایمیل پاسخ به تیکت',
                'settings' => array(
                    'textarea_rows' => 10,
                ),
            ),
        )
    ) );

    // User Notifications
    CSF::createSection( $prefix, array(
        'title'  => 'اطلاع‌رسانی به کاربر',
        'parent' => 'neo_support_options',
        'fields' => array(
            array(
                'type'    => 'subheading',
                'content' => 'تنظیمات اطلاع‌رسانی به کاربر',
            ),
            array(
                'id'    => 'active_send_mail_to_user',
                'type'  => 'switcher',
                'title' => 'فعال کردن ارسال ایمیل به کاربر',
                'subtitle' => 'ارسال ایمیل به کاربر را فعال کنید',
                'default' => true,
            ),
            array(
                'type'    => 'subheading',
                'content' => 'قالب ایمیل (بعد از ارسال تیکت)',
            ),
            array(
                'id'    => 'subject_mail_user_new',
                'type'  => 'text',
                'title' => 'موضوع ایمیل',
                'subtitle' => 'موضوع ایمیل ارسالی به کاربر',
                'default' => 'تیکت شما دریافت شد',
            ),
            array(
                'id'    => 'user_text_email_send',
                'type'  => 'wp_editor',
                'title' => 'متن ایمیل',
                'subtitle' => 'متن ایمیل ارسالی به کاربر',
                'settings' => array(
                    'textarea_rows' => 10,
                ),
            ),
            array(
                'type'    => 'subheading',
                'content' => 'قالب ایمیل (زمان پاسخ به تیکت)',
            ),
            array(
                'id'    => 'subject_mail_user_answer',
                'type'  => 'text',
                'title' => 'موضوع ایمیل پاسخ',
                'subtitle' => 'موضوع ایمیل پاسخ به تیکت',
                'default' => 'پاسخ به تیکت شما',
            ),
            array(
                'id'    => 'user_text_email_send_answer',
                'type'  => 'wp_editor',
                'title' => 'متن ایمیل پاسخ',
                'subtitle' => 'متن ایمیل پاسخ به تیکت',
                'settings' => array(
                    'textarea_rows' => 10,
                ),
            ),
        )
    ) );

}