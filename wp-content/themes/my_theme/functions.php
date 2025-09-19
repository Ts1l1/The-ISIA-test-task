<?php

add_action( 'wp_enqueue_scripts', function() {
	// подключаем стили и скрипты
	wp_enqueue_style( 'css', get_stylesheet_directory_uri() . '/assets/css/main.min.css', array(), time() );

	wp_enqueue_script( 'webpack', get_stylesheet_directory_uri() . '/assets/js/scripts.min.js', array( 'jquery' ), null, true );
} );

function register_my_menu() {
  register_nav_menus( array(
    'header-menu' => __( 'Меню в шапке', 'my-theme' ),
  ) );
}
add_action( 'after_setup_theme', 'register_my_menu' );


function mytheme_setup() {
  add_theme_support('post-thumbnails');

  register_nav_menus(array(
    'footer_menu' => __('Меню в подвале', 'my-theme'),
  ));
}
add_action('after_setup_theme', 'mytheme_setup');

function redirect_from_nonexistent_page() {
  if (is_404()) {
    $request_uri = trim($_SERVER['REQUEST_URI'], '/');

    // Проверка по пути, без учета домена
    if ($request_uri === 'hello-world') {
        wp_safe_redirect(home_url());
        exit;
    }
  }
}
add_action('template_redirect', 'redirect_from_nonexistent_page');
