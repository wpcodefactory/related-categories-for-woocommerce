<?php
/**
 * Related Categories for WooCommerce - Transients Class
 *
 * @version 3.0.0
 * @since   1.8.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Related_Categories
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Related_Categories_Transients' ) ) :

	/**
	 * Alg_WC_Related_Categories_Transients class.
	 *
	 * @version 2.1.0
	 * @since   1.8.0
	 */
	class Alg_WC_Related_Categories_Transients {

		/**
		 * Constructor.
		 *
		 * @version 1.8.0
		 * @since   1.8.0
		 */
		public function __construct() {
			add_action(
				'alg_wc_related_categories_after_save_settings',
				array( $this, 'delete_all' )
			);
			// Anything that can change a list: categories, tags and brands, the terms of a product, links chosen by hand.
			foreach ( array( 'created_term', 'edited_term', 'delete_term' ) as $hook ) {
				add_action( $hook, array( $this, 'term_changed' ), 10, 3 );
			}
			add_action( 'set_object_terms', array( $this, 'object_terms_changed' ), 10, 6 );
			foreach ( array( 'added', 'updated', 'deleted' ) as $verb ) {
				add_action( "{$verb}_post_meta", array( $this, 'meta_changed' ), 10, 3 );
				add_action( "{$verb}_term_meta", array( $this, 'meta_changed' ), 10, 3 );
			}
		}

		/**
		 * Get name.
		 *
		 * @version 1.8.0
		 * @since   1.8.0
		 *
		 * @param string $single_or_loop                 Single or loop context.
		 * @param array  $relate_options                 Relate options.
		 * @param int    $product_or_product_category_id Product or product category ID.
		 */
		public function get_name( $single_or_loop, $relate_options, $product_or_product_category_id ) {
			$core = alg_wc_related_categories()->core;
			$key  = array(
				$this->get_version(),
				$relate_options,
				$core->options[ $single_or_loop ],
				$product_or_product_category_id,
				( 'loop' === $single_or_loop && ( is_tax() || is_product_tag() ) ? get_queried_object_id() : 0 ),
				$this->get_language(),
			);
			return 'alg_wc_related_categories_' . $single_or_loop . '_' . md5( serialize( $key ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_serialize -- Cache name only, never unserialized.
		}

		/**
		 * Visitor's language (WPML, Polylang, or the site language).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public function get_language() {
			if ( function_exists( 'pll_current_language' ) ) {
				return (string) pll_current_language();
			}
			return (string) apply_filters( 'wpml_current_language', get_locale() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML's own filter.
		}

		/**
		 * Cache version: part of every name, so changing it drops all lists at once, also with Redis or Memcached.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public function get_version() {
			return (string) get_option( 'alg_wc_related_categories_cache_version', '1' );
		}

		/**
		 * A term changed.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param int    $term_id  Term id.
		 * @param int    $tt_id    Term taxonomy id.
		 * @param string $taxonomy Taxonomy.
		 */
		public function term_changed( $term_id, $tt_id, $taxonomy ) {
			if ( is_object_in_taxonomy( 'product', $taxonomy ) ) {
				$this->maybe_delete_all();
			}
		}

		/**
		 * The categories, tags or brands of a product changed.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param int    $object_id  Object id.
		 * @param array  $terms      Terms.
		 * @param array  $tt_ids     Term taxonomy ids.
		 * @param string $taxonomy   Taxonomy.
		 * @param bool   $append     Append.
		 * @param array  $old_tt_ids Old term taxonomy ids.
		 */
		public function object_terms_changed( $object_id, $terms, $tt_ids, $taxonomy, $append, $old_tt_ids ) {
			if ( ! in_array( $taxonomy, array( 'product_type', 'product_visibility', 'product_shipping_class' ), true ) && is_object_in_taxonomy( 'product', $taxonomy ) ) {
				$new = array_map( 'intval', (array) $tt_ids );
				$old = array_map( 'intval', (array) $old_tt_ids );
				if ( array_diff( $new, $old ) || ( ! $append && array_diff( $old, $new ) ) ) {
					$this->maybe_delete_all();
				}
			}
		}

		/**
		 * Links chosen by hand changed.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param int|array $meta_id   Meta id(s).
		 * @param int       $object_id Object id.
		 * @param string    $meta_key  Meta key.
		 */
		public function meta_changed( $meta_id, $object_id, $meta_key ) {
			if ( in_array( $meta_key, array( '_alg_wc_related_categories_ids', '_alg_wc_related_categories_enabled' ), true ) ) {
				$this->maybe_delete_all();
			}
		}

		/**
		 * Clear the cache when it is in use.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function maybe_delete_all() {
			if ( 'yes' === get_option( 'alg_wc_related_categories_use_transients', 'no' ) ) {
				$this->delete_all();
			}
		}

		/**
		 * Maybe get.
		 *
		 * @version 1.8.0
		 * @since   1.8.0
		 *
		 * @param string $single_or_loop                 Single or loop context.
		 * @param array  $relate_options                 Relate options.
		 * @param int    $product_or_product_category_id Product or product category ID.
		 *
		 * @see https://developer.wordpress.org/reference/functions/get_transient/
		 */
		public function maybe_get( $single_or_loop, $relate_options, $product_or_product_category_id ) {
			if ( alg_wc_related_categories()->core->options['advanced']['do_use_transients'] ) {
				return get_transient(
					$this->get_name( $single_or_loop, $relate_options, $product_or_product_category_id )
				);
			}
			return false;
		}

		/**
		 * Maybe set.
		 *
		 * @version 1.8.0
		 * @since   1.8.0
		 *
		 * @param string $single_or_loop                 Single or loop context.
		 * @param array  $relate_options                 Relate options.
		 * @param int    $product_or_product_category_id Product or product category ID.
		 * @param array  $related_categories             Related categories.
		 *
		 * @see https://developer.wordpress.org/reference/functions/set_transient/
		 */
		public function maybe_set( $single_or_loop, $relate_options, $product_or_product_category_id, $related_categories ) {
			if ( alg_wc_related_categories()->core->options['advanced']['do_use_transients'] ) {
				set_transient(
					$this->get_name( $single_or_loop, $relate_options, $product_or_product_category_id ),
					$related_categories,
					alg_wc_related_categories()->core->options['advanced']['transient_expiration']
				);
			}
		}

		/**
		 * Clear the cache: every list gets a new name, old ones expire or are removed below.
		 *
		 * @version 3.0.0
		 * @since   1.8.0
		 */
		public function delete_all() {
			global $wpdb;
			update_option( 'alg_wc_related_categories_cache_version', uniqid() );
			if ( ! wp_using_ext_object_cache() ) {
				// Lists stored by this version and by 2.x (which used a doubled prefix).
				foreach ( array( '_transient_', '_transient_timeout_', '_transient_transient_', '_transient_timeout_transient_' ) as $prefix ) {
					$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( $prefix . 'alg_wc_related_categories_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- WordPress has no function to delete transients by prefix.
				}
			}
		}
	}

endif;

return new Alg_WC_Related_Categories_Transients();
