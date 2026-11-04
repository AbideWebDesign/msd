<?php 	

add_action('acf/init', 'msd_acf_init');

function msd_acf_init() {
	
	if ( function_exists( 'acf_register_block' ) ) {
		
		acf_register_block( array (
			'name'				=> 'hero-banner',
			'title'				=> __('Hero Banner'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'align-full-width',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		
		acf_register_block( array (
			'name'				=> 'quick-links',
			'title'				=> __('Quick Links'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'admin-links',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		
		acf_register_block( array (
			'name'				=> 'news-calendar',
			'title'				=> __('News/Calendar'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'megaphone',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		
		acf_register_block( array (
			'name'				=> 'cta',
			'title'				=> __('Call To Action'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'plus-alt',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );		
		
		acf_register_block( array (
			'name'				=> 'cards',
			'title'				=> __('Cards'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'columns',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );	
		
		acf_register_block( array (
			'name'				=> 'call-out',
			'title'				=> __('Call Out'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'awards',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );

		acf_register_block( array (
			'name'				=> 'gallery',
			'title'				=> __('Image Gallery'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'format-gallery',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );	
		
		acf_register_block( array (
			'name'				=> 'gallery-small',
			'title'				=> __('Image Gallery Small'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'format-gallery',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );	
	
		acf_register_block( array (
			'name'				=> 'text',
			'title'				=> __('Text'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'welcome-write-blog',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		
		acf_register_block( array (
			'name'				=> 'staff',
			'title'				=> __('Staff'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'admin-users',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		acf_register_block( array (
			'name'				=> 'bilingual-staff',
			'title'				=> __('Bilingual Staff'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'admin-users',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );		
		acf_register_block( array (
			'name'				=> 'posts',
			'title'				=> __('Posts'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'category',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		
		acf_register_block( array (
			'name'				=> 'google-doc',
			'title'				=> __('Google Document'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'google',
			'mode'				=> 'edit',
			'supports'			=> ['mode'=>false, 'align' => false],
			'acf_block_version' => 3,
		) );
		
		acf_register_block( array (
			'name'				=> 'page-links',
			'title'				=> __('Page Links'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'editor-ul',
			'mode'				=> 'auto',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		acf_register_block( array (
			'name'				=> 'form',
			'title'				=> __('Form'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'welcome-write-blog',
			'mode'				=> 'edit',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
		
		acf_register_block( array (
			'name'				=> 'shortcode',
			'title'				=> __('Shortcode'),
			'description'		=> __(''),
			'render_callback'	=> 'msd_acf_block_render_callback',
			'category'			=> 'formatting',
			'icon'				=> 'shortcode',
			'mode'				=> 'edit',
			'supports' 			=> ['align' => false],
			'acf_block_version' => 3,
		) );
				
	}
}

function msd_acf_block_render_callback( $block ) {
	
	$slug = str_replace( 'acf/', '', $block['name'] );
	
	if ( file_exists( get_theme_file_path( "/template-parts/blocks/content-{$slug}.php" ) ) ) {
		
		include( get_theme_file_path( "/template-parts/blocks/content-{$slug}.php" ) );
	
	}
}

add_filter( 'allowed_block_types_all', 'msd_allowed_block_types', 10, 2 );
 
function msd_allowed_block_types( $allowed_blocks, $editor_context ) {

	return array(
		'acf/hero-banner',
		'acf/quick-links',
		'acf/news-calendar',
		'acf/cta',
		'acf/cards',
		'acf/call-out',
		'acf/gallery',
		'acf/gallery-small',
		'acf/text',
		'acf/staff',
		'acf/bilingual-staff',
		'acf/posts',
		'acf/google-doc',
		'acf/page-links',
		'acf/form',
		'acf/shortcode',
	);
 
}

add_filter('acf/load_field/name=gallery', 'acf_load_gallery_field_choices');

function acf_load_gallery_field_choices( $field ) {

    // reset choices
    $field['choices'] = array();
    
	$galleries = get_terms( 'wpmf-category' );

	foreach ( $galleries as $gallery ) {

		$field['choices'][ $gallery->term_id ] = $gallery->name;
        
    }
    
    // return the field
    return $field;
    
}

/**
 * The newest $count posts in News (category 1) that may show on the home page: hide_on_home is 0, and
 * remove_from_home is unset, empty or still to come. The home page's news block used to ask for these with a
 * meta query that joined postmeta five times and took 6-9 s on every uncached render. The same rules checked
 * here, over the newest posts 30 at a time with their meta already loaded, take a few milliseconds.
 */
function msd_home_news_ids( $count ) {

	$now = new DateTime( 'now', new DateTimeZone( 'America/Los_Angeles' ) );

	$now = $now->format( 'Y-m-d H:i:s' );

	$ids = array();

	$page = 1;

	do {

		$batch = new WP_Query( array( 'post_type' => 'post', 'category__in' => '1', 'posts_per_page' => 30, 'paged' => $page, 'no_found_rows' => true ) );

		foreach ( $batch->posts as $post ) {

			if ( '0' !== get_post_meta( $post->ID, 'hide_on_home', true ) ) {
				continue;
			}

			$remove = get_post_meta( $post->ID, 'remove_from_home', true );

			// Stored as '' or Y-m-d H:i:s, so a string comparison orders them like the old DATETIME cast.
			if ( '' === $remove || $remove >= $now ) {
				$ids[] = $post->ID;
			}

			if ( count( $ids ) >= $count ) {
				return $ids;
			}

		}

		$page++;

	} while ( 30 === count( $batch->posts ) );

	return $ids;

}
