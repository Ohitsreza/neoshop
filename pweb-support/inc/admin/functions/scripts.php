<?php

add_action(
	'admin_enqueue_scripts',
	function () {
		if ( is_rtl() ) {
			wp_enqueue_style( 'admin-css-wpyt', NIRWEB_SUPPORT_URL_CSS_TICKET . 'admin-rtl.css' );
		} else {
			wp_enqueue_style( 'admin-css-wpyt', NIRWEB_SUPPORT_URL_CSS_TICKET . 'admin.css' );
		}
		wp_enqueue_style( 'select-wpyt-tw.css', NIRWEB_SUPPORT_URL_CSS_TICKET . 'select.tw.css' );
		wp_enqueue_script( 'jquery' );
		wp_enqueue_script( 'select_2-js-wpyt', NIRWEB_SUPPORT_URL_TICKET . 'assets/js/select_2.js' );
		wp_enqueue_script( 'admin-js-file-wpyt', NIRWEB_SUPPORT_URL_TICKET . 'assets/js/admin.js' );
		wp_localize_script(
			'admin-js-file-wpyt',
			'wpyarticket',
			array(
				'ajax_url'         => admin_url( 'admin-ajax.php' ),
				'comp_sec'         => esc_html__( 'لطفا تمام بخش های ستاره دار را تکمیل کنید', 'pweb-support' ),
				'send_info'        => esc_html__( 'ارسال اطلاعات...', 'pweb-support' ),
				'add_file'         => esc_html__( 'افزودن فایل', 'pweb-support' ),
				'use_file'         => esc_html__( 'استفاده از فایل', 'pweb-support' ),
				'send_tik_success' => esc_html__( 'تیکت شما با موفقیت ارسال شد', 'pweb-support' ),
				'send_ans_success' => esc_html__( 'پاسخ شما با موفقیت ارسال شد', 'pweb-support' ),
				'send_ans_err'     => esc_html__( 'مشکلی در ارسال پاسخ وجود داشت', 'pweb-support' ),
				'ques'             => esc_html__( 'آیا مطمئن هستید؟', 'pweb-support' ),
				'subdel'           => esc_html__( 'پس از حذف دیگر اطلاعات در دسترس نمی باشد.', 'pweb-support' ),
				'ok'               => esc_html__( 'تایید', 'pweb-support' ),
				'cancel'           => esc_html__( 'صرف نظر', 'pweb-support' ),
				'add_dep'          => esc_html__( 'افزودن دپارتمان', 'pweb-support' ),
				'name_dep_err'     => esc_html__( 'لطفا نام دپارتمان را وارد کنید', 'pweb-support' ),
				'sup_dep_err'      => esc_html__( 'لطفا پشتیبانی دپارتمان را انتخاب کنید', 'pweb-support' ),
				'chenge_dep'       => esc_html__( 'دپارتمان با موفقیت تغییر کرد', 'pweb-support' ),
				'add_ques_err'     => esc_html__( 'لطفا یک سوال وارد کنید', 'pweb-support' ),
				'add_text_faq_err' => esc_html__( 'لطفا متن پاسخ را وارد کنید', 'pweb-support' ),
				'faq_ques_add'     => esc_html__( 'سوال اضافه شد', 'pweb-support' ),
			)
		);
		wp_localize_script(
			'sweetalert2-wpyt-min-js',
			'wpyarticketsw',
			array(
				'ok'     => esc_html__( 'Ok', 'pweb-support' ),
				'cancel' => esc_html__( 'Cancel', 'pweb-support' ),
			)
		);

	}
);
