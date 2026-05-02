<?php
if ( ! function_exists( 'lucky_setup' ) ) :
	function lucky_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array(
			'comment-list', 'comment-form', 'search-form',
			'gallery', 'caption', 'style', 'script',
		) );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'custom-line-height' );
		add_theme_support( 'custom-spacing' );
	}
endif;
add_action( 'after_setup_theme', 'lucky_setup' );

if ( ! function_exists( 'lucky_enqueue_styles' ) ) :
	function lucky_enqueue_styles() {
		wp_enqueue_style(
			'lucky-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'lucky_enqueue_styles' );

if ( ! function_exists( 'lucky_pattern_categories' ) ) :
	function lucky_pattern_categories() {
		register_block_pattern_category(
			'lucky_blog',
			array(
				'label'       => __( 'Blog', 'lucky' ),
				'description' => __( 'Patterns for blog posts and archives.', 'lucky' ),
			)
		);
		register_block_pattern_category(
			'lucky_page',
			array(
				'label'       => __( 'Pages', 'lucky' ),
				'description' => __( 'Full page layout patterns.', 'lucky' ),
			)
		);
	}
endif;
add_action( 'init', 'lucky_pattern_categories' );

if ( ! function_exists( 'lucky_block_styles' ) ) :
	function lucky_block_styles() {
		register_block_style(
			'core/separator',
			array(
				'name'         => 'thick',
				'label'        => __( 'Thick', 'lucky' ),
				'inline_style' => '.wp-block-separator.is-style-thick { border-bottom-width: 4px; }',
			)
		);
		register_block_style(
			'core/quote',
			array(
				'name'         => 'pull',
				'label'        => __( 'Pull Quote', 'lucky' ),
				'inline_style' => '
					.wp-block-quote.is-style-pull {
						font-size: var(--wp--preset--font-size--x-large);
						font-weight: 300;
						border-left: 4px solid var(--wp--preset--color--accent-1);
						padding-left: 2rem;
						font-style: normal;
					}',
			)
		);
		register_block_style(
			'core/image',
			array(
				'name'         => 'rounded',
				'label'        => __( 'Rounded', 'lucky' ),
				'inline_style' => '.wp-block-image.is-style-rounded img { border-radius: 1rem; }',
			)
		);
	}
endif;
add_action( 'init', 'lucky_block_styles' );
