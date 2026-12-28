<?php
/**
 * Related Categories for WooCommerce - Main Class
 *
 * @version 3.0.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Related_Categories
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Related_Categories' ) ) :

	/**
	 * Alg_WC_Related_Categories main class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	final class Alg_WC_Related_Categories {

		/**
		 * Plugin version.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @var string
		 */
		public $version = ALG_WC_RELATED_CATEGORIES_VERSION;

		/**
		 * The single instance of the class.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @var Alg_WC_Related_Categories
		 */
		protected static $instance = null;

		/**
		 * Core.
		 *
		 * @version 1.9.8
		 * @since   1.9.8
		 *
		 * @var Alg_WC_Related_Categories_Core
		 */
		public $core;

		/**
		 * Admin screens.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @var Alg_WC_Related_Categories_Admin
		 */
		public $admin;

		/**
		 * Main Alg_WC_Related_Categories Instance.
		 *
		 * Ensures only one instance of Alg_WC_Related_Categories is loaded or can be loaded.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @static
		 *
		 * @return Alg_WC_Related_Categories
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Alg_WC_Related_Categories Constructor.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @access public
		 */
		public function __construct() {
			// Check for active WooCommerce plugin.
			if ( ! function_exists( 'WC' ) ) {
				return;
			}

			// Load libs.
			if ( is_admin() ) {
				require_once plugin_dir_path( ALG_WC_RELATED_CATEGORIES_FILE ) . 'vendor/autoload.php';
			}

			// Declare compatibility with custom order tables for WooCommerce.
			add_action( 'before_woocommerce_init', array( $this, 'wc_declare_compatibility' ) );

			// Pro.
			if ( 'related-categories-for-woocommerce-pro.php' === basename( ALG_WC_RELATED_CATEGORIES_FILE ) ) {
				require_once plugin_dir_path( __FILE__ ) . 'pro/class-alg-wc-related-categories-pro.php';
			}

			// Include required files.
			$this->includes();

			// Admin.
			if ( is_admin() ) {
				$this->admin();
			}
		}

		/**
		 * WC declare compatibility.
		 *
		 * @version 2.0.0
		 * @since   1.9.5
		 *
		 * @see https://developer.woocommerce.com/docs/hpos-extension-recipe-book/
		 */
		public function wc_declare_compatibility() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				$files = (
					defined( 'ALG_WC_RELATED_CATEGORIES_FILE_FREE' ) ?
					array( ALG_WC_RELATED_CATEGORIES_FILE, ALG_WC_RELATED_CATEGORIES_FILE_FREE ) :
					array( ALG_WC_RELATED_CATEGORIES_FILE )
				);
				foreach ( $files as $file ) {
					\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
						'custom_order_tables',
						$file,
						true
					);
				}
			}
		}

		/**
		 * Includes.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		public function includes() {
			$this->core = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-related-categories-core.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-related-categories-block.php';
			new Alg_WC_Related_Categories_Block();
		}

		/**
		 * Admin.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		public function admin() {
			// Action links.
			add_filter( 'plugin_action_links_' . plugin_basename( ALG_WC_RELATED_CATEGORIES_FILE ), array( $this, 'action_links' ) );

			// "Recommendations" page.
			add_action( 'init', array( $this, 'add_cross_selling_library' ) );

			// Screens.
			require_once plugin_dir_path( __FILE__ ) . 'admin/class-alg-wc-related-categories-admin.php';
			$this->admin = new Alg_WC_Related_Categories_Admin();

			// "Related categories" field on category screens.
			if ( in_array( 'yes', array( $this->core->options['single']['relate_per_category'], $this->core->options['loop']['relate_per_category'] ), true ) ) {
				require_once plugin_dir_path( __FILE__ ) . 'admin/class-alg-wc-related-categories-term-fields.php';
				new Alg_WC_Related_Categories_Term_Fields( array( 'product_cat' ) );
			}

			// Version update.
			if ( get_option( 'alg_wc_related_categories_version', '' ) !== $this->version ) {
				add_action( 'admin_init', array( $this, 'version_updated' ) );
			}
		}

		/**
		 * Action links.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @param mixed $links Plugin action links.
		 *
		 * @return array
		 */
		public function action_links( $links ) {
			$custom_links = array();

			$custom_links[] = '<a href="' . esc_url( Alg_WC_Related_Categories_Admin::url() ) . '">' .
				__( 'Settings', 'related-categories-for-woocommerce' ) .
			'</a>';

			if ( 'related-categories-for-woocommerce.php' === basename( ALG_WC_RELATED_CATEGORIES_FILE ) ) {
				$custom_links[] = '<a target="_blank" href="https://wpfactory.com/item/related-categories-for-woocommerce/">' .
					__( 'Get Pro', 'related-categories-for-woocommerce' ) .
				'</a>';
			}

			return array_merge( $custom_links, $links );
		}

		/**
		 * Add cross selling library.
		 *
		 * @version 2.0.0
		 * @since   1.9.8
		 */
		public function add_cross_selling_library() {
			if ( ! class_exists( '\WPFactory\WPFactory_Cross_Selling\WPFactory_Cross_Selling' ) ) {
				return;
			}

			$cross_selling = new \WPFactory\WPFactory_Cross_Selling\WPFactory_Cross_Selling();
			$cross_selling->setup( array( 'plugin_file_path' => ALG_WC_RELATED_CATEGORIES_FILE ) );
			$cross_selling->init();
		}

		/**
		 * Version updated.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function version_updated() {
			$from = (string) get_option( 'alg_wc_related_categories_version', '' );
			if ( '' !== $from && version_compare( $from, '3.0.0', '<' ) ) {
				// Tell the owner once where the settings moved.
				update_option( 'alg_wc_related_categories_moved_notice', 'yes', false );
			}
			if ( '' !== $from ) {
				// Drop lists cached by the old version.
				$this->core->transients->delete_all();
			}
			update_option( 'alg_wc_related_categories_version', $this->version );
		}

		/**
		 * Plugin URL.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_url() {
			return untrailingslashit( plugin_dir_url( ALG_WC_RELATED_CATEGORIES_FILE ) );
		}

		/**
		 * Plugin path.
		 *
		 * @version 1.9.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_path() {
			return untrailingslashit( plugin_dir_path( ALG_WC_RELATED_CATEGORIES_FILE ) );
		}
	}

endif;
