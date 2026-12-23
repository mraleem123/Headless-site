<?php
/**
 * Aleem Heritage Farm theme functions and definitions.
 *
 * @package Aleem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALEEM_THEME_VERSION', '1.0.0' );

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function aleem_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_image_size( 'aleem-hero', 1600, 900, true );
	add_image_size( 'aleem-banner', 1600, 640, true );
	add_image_size( 'aleem-card', 800, 560, true );
}
add_action( 'after_setup_theme', 'aleem_setup' );

/**
 * Flushes rewrite rules once so custom post type permalinks resolve immediately.
 */
function aleem_maybe_flush_rewrites() {
	if ( ! get_option( 'aleem_rewrites_flushed_v1' ) && post_type_exists( 'events' ) ) {
		flush_rewrite_rules( false );
		update_option( 'aleem_rewrites_flushed_v1', '1' );
	}
}
add_action( 'init', 'aleem_maybe_flush_rewrites', 99 );

/**
 * Enqueues theme fonts, styles, GSAP, Three.js, and theme scripts.
 */
function aleem_enqueue_assets() {
	wp_enqueue_style(
		'aleem-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	$css_path = get_template_directory() . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : ALEEM_THEME_VERSION;
	wp_enqueue_style(
		'aleem-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'aleem-google-fonts' ),
		$css_ver
	);

	wp_enqueue_script(
		'gsap',
		'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
		array(),
		'3.12.5',
		true
	);

	wp_enqueue_script(
		'gsap-scrolltrigger',
		'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
		array( 'gsap' ),
		'3.12.5',
		true
	);

	$main_js_path = get_template_directory() . '/assets/js/main.js';
	$main_js_ver  = file_exists( $main_js_path ) ? (string) filemtime( $main_js_path ) : ALEEM_THEME_VERSION;
	wp_enqueue_script(
		'aleem-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array( 'gsap', 'gsap-scrolltrigger' ),
		$main_js_ver,
		true
	);

	if ( is_front_page() || is_page( 'about-us' ) || is_page( 'our-vision' ) ) {
		wp_enqueue_script(
			'threejs',
			'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js',
			array(),
			'r128',
			true
		);

		$scene_js_path = get_template_directory() . '/assets/js/farm-scene.js';
		$scene_js_ver  = file_exists( $scene_js_path ) ? (string) filemtime( $scene_js_path ) : ALEEM_THEME_VERSION;
		wp_enqueue_script(
			'aleem-farm-scene',
			get_template_directory_uri() . '/assets/js/farm-scene.js',
			array( 'threejs' ),
			$scene_js_ver,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aleem_enqueue_assets' );

/**
 * Returns hardcoded top navigation items as required by the theme specification.
 *
 * @return array<int, array<string, mixed>>
 */
function aleem_get_nav_items() {
	$about_page    = get_page_by_path( 'about-us' );
	$location_page = get_page_by_path( 'location' );
	$news_page_id  = (int) get_option( 'page_for_posts' );
	$news_url      = $news_page_id ? get_permalink( $news_page_id ) : home_url( '/news/' );
	$events_url    = get_post_type_archive_link( 'events' );
	if ( ! $events_url ) {
		$events_url = home_url( '/events/' );
	}

	$is_about_section = false;
	if ( is_page() ) {
		$current_id = get_queried_object_id();
		$ancestors  = get_post_ancestors( $current_id );
		if ( is_page( 'about-us' ) || ( $about_page && in_array( (int) $about_page->ID, $ancestors, true ) ) ) {
			$is_about_section = true;
		}
	}

	return array(
		array(
			'label'  => 'Home',
			'url'    => home_url( '/' ),
			'active' => is_front_page(),
		),
		array(
			'label'  => 'About Us',
			'url'    => $about_page ? get_permalink( $about_page ) : home_url( '/about-us/' ),
			'active' => $is_about_section,
		),
		array(
			'label'  => 'Events',
			'url'    => $events_url,
			'active' => is_post_type_archive( 'events' ) || is_singular( 'events' ),
		),
		array(
			'label'  => 'News',
			'url'    => $news_url,
			'active' => ( is_home() && ! is_front_page() ) || is_singular( 'post' ) || is_category() || is_tag() || is_date(),
		),
		array(
			'label'  => 'Location',
			'url'    => $location_page ? get_permalink( $location_page ) : home_url( '/location/' ),
			'active' => is_page( 'location' ),
		),
	);
}

/**
 * Safely retrieves an SCF/ACF field value with post meta fallback.
 *
 * @param string   $field_name Field key/name.
 * @param int|null $post_id    Post ID. Defaults to current queried/global post.
 * @return mixed
 */
function aleem_get_field( $field_name, $post_id = null ) {
	$target_id = $post_id ? (int) $post_id : get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		return get_field( $field_name, $target_id );
	}
	return $target_id ? get_post_meta( $target_id, $field_name, true ) : null;
}

/**
 * Extracts an image URL and alt text from an SCF image field value (array, ID, or URL).
 *
 * @param mixed  $image Field value.
 * @param string $size  WordPress image size.
 * @return array{url: string, alt: string}|null
 */
function aleem_extract_image( $image, $size = 'full' ) {
	if ( empty( $image ) ) {
		return null;
	}

	if ( is_array( $image ) ) {
		$url = '';
		if ( ! empty( $image['sizes'][ $size ] ) ) {
			$url = $image['sizes'][ $size ];
		} elseif ( ! empty( $image['url'] ) ) {
			$url = $image['url'];
		}
		if ( $url ) {
			return array(
				'url' => $url,
				'alt' => ! empty( $image['alt'] ) ? $image['alt'] : ( ! empty( $image['title'] ) ? $image['title'] : '' ),
			);
		}
	}

	if ( is_numeric( $image ) ) {
		$src = wp_get_attachment_image_src( (int) $image, $size );
		if ( $src ) {
			return array(
				'url' => $src[0],
				'alt' => (string) get_post_meta( (int) $image, '_wp_attachment_image_alt', true ),
			);
		}
	}

	if ( is_string( $image ) && filter_var( $image, FILTER_VALIDATE_URL ) ) {
		return array(
			'url' => $image,
			'alt' => '',
		);
	}

	return null;
}

/**
 * Resolves banner title, subtitle, and background image (with theme fallback) for interior views.
 *
 * @return array{title: string, subtitle: string, image_url: string, image_alt: string}
 */
function aleem_get_banner_data() {
	$fallback_url = get_template_directory_uri() . '/images/v2osk-1Z2niiBPg5A-unsplash.webp';
	$data         = array(
		'title'     => get_bloginfo( 'name' ),
		'subtitle'  => '',
		'image_url' => $fallback_url,
		'image_alt' => 'Misty green valley at Aleem Heritage Farm',
	);

	if ( is_page() ) {
		$post_id          = get_queried_object_id();
		$data['title']    = get_the_title( $post_id );
		$custom_subtitle  = aleem_get_field( 'page_banner_subtitle', $post_id );
		$data['subtitle'] = is_string( $custom_subtitle ) ? $custom_subtitle : '';

		$banner_field = aleem_extract_image( aleem_get_field( 'page_banner_image', $post_id ), 'aleem-banner' );
		if ( $banner_field ) {
			$data['image_url'] = $banner_field['url'];
			$data['image_alt'] = $banner_field['alt'] ? $banner_field['alt'] : $data['title'];
		} elseif ( has_post_thumbnail( $post_id ) ) {
			$thumb = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'aleem-banner' );
			if ( $thumb ) {
				$data['image_url'] = $thumb[0];
				$data['image_alt'] = $data['title'];
			}
		}
		return $data;
	}

	if ( is_home() && ! is_front_page() ) {
		$news_id          = (int) get_option( 'page_for_posts' );
		$data['title']    = $news_id ? get_the_title( $news_id ) : 'Farm News';
		$custom_subtitle  = $news_id ? aleem_get_field( 'page_banner_subtitle', $news_id ) : '';
		$data['subtitle'] = $custom_subtitle ? $custom_subtitle : 'Seasonal dispatches, harvest notes, and stories from our pastures.';
		if ( $news_id ) {
			$banner_field = aleem_extract_image( aleem_get_field( 'page_banner_image', $news_id ), 'aleem-banner' );
			if ( $banner_field ) {
				$data['image_url'] = $banner_field['url'];
				$data['image_alt'] = $banner_field['alt'] ? $banner_field['alt'] : $data['title'];
			} elseif ( has_post_thumbnail( $news_id ) ) {
				$thumb = wp_get_attachment_image_src( get_post_thumbnail_id( $news_id ), 'aleem-banner' );
				if ( $thumb ) {
					$data['image_url'] = $thumb[0];
				}
			}
		}
		return $data;
	}

	if ( is_post_type_archive( 'events' ) ) {
		$data['title']     = 'Farm Events';
		$data['subtitle']  = 'Open pasture walks, seasonal harvest gatherings, and hands-on workshops.';
		$data['image_url'] = get_template_directory_uri() . '/images/akbar-nemati-AoemK7m1LDc-unsplash.webp';
		$data['image_alt'] = 'Flock of sheep grazing on green hillside pastures';
		return $data;
	}

	if ( is_singular() ) {
		$post_id          = get_queried_object_id();
		$data['title']    = get_the_title( $post_id );
		$data['subtitle'] = is_singular( 'events' )
			? (string) aleem_get_field( 'event_location', $post_id )
			: get_the_date( 'F j, Y', $post_id );
		if ( has_post_thumbnail( $post_id ) ) {
			$thumb = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'aleem-banner' );
			if ( $thumb ) {
				$data['image_url'] = $thumb[0];
				$data['image_alt'] = $data['title'];
			}
		}
		return $data;
	}

	if ( is_archive() ) {
		$data['title']    = get_the_archive_title();
		$data['subtitle'] = wp_strip_all_tags( get_the_archive_description() );
		return $data;
	}

	if ( is_404() ) {
		$data['title']    = 'Pasture Not Found';
		$data['subtitle'] = 'The trail you followed does not lead to a page here.';
		return $data;
	}

	return $data;
}

/**
 * Outputs accessible breadcrumb links for the interior page banner.
 */
function aleem_render_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$crumbs   = array();
	$crumbs[] = array(
		'label' => 'Home',
		'url'   => home_url( '/' ),
	);

	if ( is_page() ) {
		$post_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$crumbs[] = array(
				'label' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$crumbs[] = array(
			'label' => get_the_title( $post_id ),
			'url'   => '',
		);
	} elseif ( is_home() ) {
		$news_id  = (int) get_option( 'page_for_posts' );
		$crumbs[] = array(
			'label' => $news_id ? get_the_title( $news_id ) : 'News',
			'url'   => '',
		);
	} elseif ( is_post_type_archive( 'events' ) ) {
		$crumbs[] = array(
			'label' => 'Events',
			'url'   => '',
		);
	} elseif ( is_singular( 'events' ) ) {
		$crumbs[] = array(
			'label' => 'Events',
			'url'   => get_post_type_archive_link( 'events' ) ? get_post_type_archive_link( 'events' ) : home_url( '/events/' ),
		);
		$crumbs[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	} elseif ( is_singular( 'post' ) ) {
		$news_id  = (int) get_option( 'page_for_posts' );
		$crumbs[] = array(
			'label' => $news_id ? get_the_title( $news_id ) : 'News',
			'url'   => $news_id ? get_permalink( $news_id ) : home_url( '/news/' ),
		);
		$crumbs[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	} elseif ( is_archive() ) {
		$news_id  = (int) get_option( 'page_for_posts' );
		$crumbs[] = array(
			'label' => $news_id ? get_the_title( $news_id ) : 'News',
			'url'   => $news_id ? get_permalink( $news_id ) : home_url( '/news/' ),
		);
		$crumbs[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
	} elseif ( is_404() ) {
		$crumbs[] = array(
			'label' => 'Not Found',
			'url'   => '',
		);
	}

	echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>';
	$total = count( $crumbs );
	foreach ( $crumbs as $index => $crumb ) {
		$is_last = ( $index === $total - 1 );
		echo '<li>';
		if ( ! $is_last && ! empty( $crumb['url'] ) ) {
			echo '<a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['label'] ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $crumb['label'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Returns hierarchical section pages (parent + children) if the current page is a parent with children or a child page.
 *
 * @param int $post_id Current page ID.
 * @return array{root: WP_Post, children: WP_Post[]}|null
 */
function aleem_get_section_sidebar_pages( $post_id ) {
	$ancestors = get_post_ancestors( $post_id );
	$root_id   = ! empty( $ancestors ) ? (int) end( $ancestors ) : (int) $post_id;

	$children = get_pages(
		array(
			'child_of'    => $root_id,
			'parent'      => $root_id,
			'sort_column' => 'menu_order,post_title',
			'sort_order'  => 'ASC',
			'post_status' => 'publish',
		)
	);

	if ( empty( $children ) ) {
		return null;
	}

	$root = get_post( $root_id );
	if ( ! $root ) {
		return null;
	}

	return array(
		'root'     => $root,
		'children' => $children,
	);
}

/**
 * Queries upcoming events ordered by event_date ascending.
 *
 * @param int $limit Maximum number of events to return.
 * @return WP_Query
 */
function aleem_get_upcoming_events( $limit = 3 ) {
	$today = current_time( 'Y-m-d' );
	$query = new WP_Query(
		array(
			'post_type'      => 'events',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'meta_key'       => 'event_date',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array(
				array(
					'key'     => 'event_date',
					'value'   => $today,
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
		)
	);

	if ( ! $query->have_posts() ) {
		$query = new WP_Query(
			array(
				'post_type'      => 'events',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'meta_key'       => 'event_date',
				'orderby'        => 'meta_value',
				'order'          => 'DESC',
			)
		);
	}

	return $query;
}

/**
 * Formats an event_date string (Y-m-d or Ymd) into month, day, and readable label.
 *
 * @param string $raw_date Raw date string from SCF/meta.
 * @return array{month: string, day: string, full: string}
 */
function aleem_format_event_date( $raw_date ) {
	if ( empty( $raw_date ) ) {
		return array(
			'month' => 'TBA',
			'day'   => '--',
			'full'  => 'Date to be announced',
		);
	}

	$timestamp = strtotime( (string) $raw_date );
	if ( ! $timestamp ) {
		return array(
			'month' => 'TBA',
			'day'   => '--',
			'full'  => (string) $raw_date,
		);
	}

	return array(
		'month' => wp_date( 'M', $timestamp ),
		'day'   => wp_date( 'd', $timestamp ),
		'full'  => wp_date( 'F j, Y', $timestamp ),
	);
}

/**
 * Returns hero slides from SCF repeater, or sensible fallback slides from theme images.
 *
 * @param int $page_id Front page ID.
 * @return array<int, array{image_url: string, image_alt: string, headline: string, subtext: string, link_url: string, cta_label: string}>
 */
function aleem_get_hero_slides( $page_id ) {
	$slides     = array();
	$scf_slides = aleem_get_field( 'hero_slides', $page_id );

	if ( is_array( $scf_slides ) && ! empty( $scf_slides ) ) {
		foreach ( $scf_slides as $row ) {
			$img = aleem_extract_image( isset( $row['slide_image'] ) ? $row['slide_image'] : null, 'aleem-hero' );
			if ( ! $img ) {
				continue;
			}

			$link_url = '';
			if ( ! empty( $row['slide_link'] ) ) {
				$linked_id = is_object( $row['slide_link'] ) ? $row['slide_link']->ID : (int) $row['slide_link'];
				if ( $linked_id ) {
					$link_url = get_permalink( $linked_id );
				}
			}

			$slides[] = array(
				'image_url' => $img['url'],
				'image_alt' => $img['alt'] ? $img['alt'] : ( isset( $row['slide_headline'] ) ? $row['slide_headline'] : '' ),
				'headline'  => isset( $row['slide_headline'] ) ? (string) $row['slide_headline'] : '',
				'subtext'   => isset( $row['slide_subtext'] ) ? (string) $row['slide_subtext'] : '',
				'link_url'  => $link_url ? $link_url : home_url( '/about-us/' ),
				'cta_label' => ! empty( $row['slide_cta_label'] ) ? (string) $row['slide_cta_label'] : 'Learn More',
			);
		}
	}

	if ( empty( $slides ) ) {
		$base_uri = get_template_directory_uri() . '/images/';
		$slides   = array(
			array(
				'image_url' => $base_uri . 'akbar-nemati-AoemK7m1LDc-unsplash.webp',
				'image_alt' => 'Sheep grazing across green hillside pastures under a shade tree',
				'headline'  => 'Morning Light Across the Open Pastures',
				'subtext'   => 'Walk our rolling hillside meadows, meet our heritage flocks, and breathe in the stillness of Aleem Heritage Farm.',
				'link_url'  => home_url( '/about-us/' ),
				'cta_label' => 'Discover Our Story',
			),
			array(
				'image_url' => $base_uri . 'graphic-node-dm-9lIgr_K0-unsplash.webp',
				'image_alt' => 'Golden grain stalks swaying in warm sunlight',
				'headline'  => 'Rooted in Regenerative Soil & Harvest',
				'subtext'   => 'Every season brings heirloom grains, orchard harvests, and community tables gathered straight from our fields.',
				'link_url'  => home_url( '/events/' ),
				'cta_label' => 'Upcoming Gatherings',
			),
			array(
				'image_url' => $base_uri . 'v2osk-1Z2niiBPg5A-unsplash.webp',
				'image_alt' => 'Misty green valley at sunrise with winding country lane',
				'headline'  => 'Come Visit the Valley This Season',
				'subtext'   => 'Open Thursdays through Sundays for guided farm walks, wildlife trails, and slow mornings in nature.',
				'link_url'  => home_url( '/location/' ),
				'cta_label' => 'Plan Your Visit',
			),
		);
	}

	return $slides;
}
