<?php
/**
 * Related Categories for WooCommerce - Admin: menu, requests, assets
 *
 * One screen under WPFactory > Related Categories. It reads and writes the same option keys as 2.x, so nothing is
 * migrated. The 2.x screen (WooCommerce settings tab) redirects here.
 *
 * @version 3.0.0
 * @since   3.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Related_Categories\Admin
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Related_Categories_Admin' ) ) :

	/**
	 * Alg_WC_Related_Categories_Admin class.
	 *
	 * @version 3.0.0
	 * @since   3.0.0
	 */
	class Alg_WC_Related_Categories_Admin {

		/**
		 * Page slug.
		 */
		const PAGE = 'alg-wc-related-categories';

		/**
		 * Pro page.
		 */
		const PRO_URL = 'https://wpfactory.com/item/related-categories-for-woocommerce/';

		/**
		 * Screens.
		 *
		 * @var Alg_WC_Related_Categories_Screens
		 */
		public $screens;

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function __construct() {
			require_once __DIR__ . '/class-alg-wc-related-categories-screens.php';
			$this->screens = new Alg_WC_Related_Categories_Screens();

			add_action( 'admin_menu', array( $this, 'menu' ), 20 );
			add_action( 'admin_init', array( $this, 'redirect_old_screen' ) );
			add_filter( 'admin_body_class', array( $this, 'body_class' ) );
			add_action( 'admin_head', array( $this, 'quiet_notices' ), 1 );
			add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
			add_action( 'admin_notices', array( $this, 'moved_notice' ) );
			add_action( 'admin_post_alg_wc_related_categories_save', array( $this, 'handle_save' ) );
			add_action( 'admin_post_alg_wc_related_categories_tools', array( $this, 'handle_tools' ) );
		}

		/**
		 * Capability to change the settings.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return string
		 */
		public static function cap() {
			return (string) apply_filters( 'alg_wc_related_categories_capability', 'manage_woocommerce' );
		}

		/**
		 * Screen address.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array $args Query args.
		 *
		 * @return string
		 */
		public static function url( $args = array() ) {
			return add_query_arg( array_merge( array( 'page' => self::PAGE ), $args ), admin_url( 'admin.php' ) );
		}

		/**
		 * Attributes of a Pro field: disabled in free, none in Pro.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public static function pro_attributes() {
			return (array) apply_filters( 'alg_wc_related_categories_settings', array( 'disabled' => 'disabled' ) );
		}

		/**
		 * Whether Pro fields are unlocked.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public static function pro_on() {
			return empty( self::pro_attributes() );
		}

		/**
		 * Menu.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function menu() {
			$title = __( 'Related Categories', 'related-categories-for-woocommerce' );
			$page  = __( 'Related Categories for WooCommerce', 'related-categories-for-woocommerce' );
			if ( class_exists( '\WPFactory\WPFactory_Admin_Menu\WPFactory_Admin_Menu' ) ) {
				$menu = \WPFactory\WPFactory_Admin_Menu\WPFactory_Admin_Menu::get_instance();
				if ( method_exists( $menu, 'add_submenu_page' ) ) {
					$menu->add_submenu_page( $page, $title, self::cap(), self::PAGE, array( $this->screens, 'render' ) );
					return;
				}
			}
			add_submenu_page( 'woocommerce', $page, $title, self::cap(), self::PAGE, array( $this->screens, 'render' ) );
		}

		/**
		 * Is this our screen?
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return bool
		 */
		public function is_screen() {
			return ( isset( $_GET['page'] ) && self::PAGE === $_GET['page'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Screen check only.
		}

		/**
		 * Body class.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $classes Classes.
		 *
		 * @return string
		 */
		public function body_class( $classes ) {
			return ( $this->is_screen() ? $classes . ' wpf-rcat-screen' : $classes );
		}

		/**
		 * Only our notices on our screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function quiet_notices() {
			if ( $this->is_screen() ) {
				remove_all_actions( 'admin_notices' );
				remove_all_actions( 'all_admin_notices' );
			}
		}

		/**
		 * Assets.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function assets() {
			if ( ! $this->is_screen() ) {
				return;
			}
			$dir  = alg_wc_related_categories()->plugin_path() . '/assets/';
			$base = alg_wc_related_categories()->plugin_url() . '/assets/';
			$ver  = fn( $file ) => ALG_WC_RELATED_CATEGORIES_VERSION . '.' . ( file_exists( $dir . $file ) ? filemtime( $dir . $file ) : 0 );
			wp_enqueue_style( 'woocommerce_admin_styles' );
			wp_enqueue_script( 'wc-enhanced-select' );
			wp_enqueue_style( 'alg-wc-related-categories-admin', $base . 'admin.css', array( 'woocommerce_admin_styles' ), $ver( 'admin.css' ) );
			wp_enqueue_script( 'alg-wc-related-categories-admin', $base . 'admin.js', array( 'jquery' ), $ver( 'admin.js' ), true );
		}

		/**
		 * The 2.x screen (a WooCommerce settings tab with sections) opens the new one.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function redirect_old_screen() {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only redirect of an old address.
			if ( ! isset( $_GET['page'], $_GET['tab'] ) || 'wc-settings' !== $_GET['page'] || 'alg_wc_related_categories' !== $_GET['tab'] || wp_doing_ajax() ) {
				return;
			}
			$section = isset( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : '';
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
			$map = array(
				'loop'     => 'category',
				'advanced' => 'tools',
			);
			wp_safe_redirect( self::url( array( 'tab' => ( $map[ $section ] ?? 'product' ) ) ) );
			exit;
		}

		/**
		 * Once after the update from 2.x: where the settings moved.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function moved_notice() {
			if ( ! current_user_can( self::cap() ) || 'yes' !== get_option( 'alg_wc_related_categories_moved_notice', 'no' ) ) {
				return;
			}
			$screen = get_current_screen();
			if ( ! $screen || 'plugins' !== $screen->id ) {
				return;
			}
			delete_option( 'alg_wc_related_categories_moved_notice' );
			echo '<div class="notice notice-info is-dismissible"><p>' . wp_kses_post(
				sprintf(
					/* translators: %s: link to the settings screen. */
					__( 'Related Categories has a new settings screen with a preview: %s. Your settings and your shop pages did not change.', 'related-categories-for-woocommerce' ),
					'<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'WPFactory > Related Categories', 'related-categories-for-woocommerce' ) . '</a>'
				)
			) . '</p></div>';
		}

		/**
		 * Check nonce and capability of a request.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $action Action without prefix.
		 */
		public static function guard( $action ) {
			if ( ! current_user_can( self::cap() ) ) {
				wp_die( esc_html__( 'You cannot change related categories.', 'related-categories-for-woocommerce' ), 403 );
			}
			check_admin_referer( 'alg_wc_related_categories_' . $action );
		}

		/**
		 * Message for the next screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type ok, warn or bad.
		 * @param string $text Message.
		 */
		public static function flash( $type, $text ) {
			set_transient(
				'alg_wc_rcat_flash_' . get_current_user_id(),
				array(
					'type' => $type,
					'text' => $text,
				),
				60
			);
		}

		/**
		 * Read and clear the message.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array|false
		 */
		public static function take_flash() {
			$key   = 'alg_wc_rcat_flash_' . get_current_user_id();
			$flash = get_transient( $key );
			if ( $flash ) {
				delete_transient( $key );
			}
			return $flash;
		}

		/**
		 * Positions of the section: hook => plain name.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type `single` or `loop`.
		 *
		 * @return array
		 */
		public static function positions( $type ) {
			$positions = ( 'single' === $type ?
				array(
					'woocommerce_after_single_product_summary' => __( 'Below the description and tabs', 'related-categories-for-woocommerce' ),
					'woocommerce_single_product_summary'       => __( 'Next to the photo, with the price', 'related-categories-for-woocommerce' ),
					'woocommerce_before_single_product_summary' => __( 'Above the photo', 'related-categories-for-woocommerce' ),
					'woocommerce_before_single_product'        => __( 'Top of the page', 'related-categories-for-woocommerce' ),
					'woocommerce_after_single_product'         => __( 'Bottom of the page', 'related-categories-for-woocommerce' ),
				) :
				array(
					'woocommerce_after_shop_loop'     => __( 'Below the products', 'related-categories-for-woocommerce' ),
					'woocommerce_before_shop_loop'    => __( 'Above the products', 'related-categories-for-woocommerce' ),
					'woocommerce_before_main_content' => __( 'Top of the page', 'related-categories-for-woocommerce' ),
					'woocommerce_after_main_content'  => __( 'Bottom of the page', 'related-categories-for-woocommerce' ),
				)
			);
			$positions['disable'] = __( 'I place it myself (block, shortcode or widget)', 'related-categories-for-woocommerce' );
			return $positions;
		}

		/**
		 * Orders: key => plain name.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public static function orders() {
			return array(
				'closest'    => __( 'Closest first (chosen by you, then nearest in the category tree)', 'related-categories-for-woocommerce' ),
				'name'       => __( 'Name', 'related-categories-for-woocommerce' ),
				'menu_order' => __( 'As on Products > Categories', 'related-categories-for-woocommerce' ),
				'count'      => __( 'Number of products', 'related-categories-for-woocommerce' ),
				'random'     => __( 'Random', 'related-categories-for-woocommerce' ),
				'id'         => __( 'ID', 'related-categories-for-woocommerce' ),
				'slug'       => __( 'Slug', 'related-categories-for-woocommerce' ),
				'include'    => __( 'As found, no sorting', 'related-categories-for-woocommerce' ),
			);
		}

		/**
		 * Switches of the settings screen (free).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type `single` or `loop`.
		 *
		 * @return array
		 */
		public static function switch_fields( $type ) {
			$fields = array(
				'enabled',
				'relate_siblings',
				'relate_siblings_include_grandparents',
				'relate_siblings_include_grandchildren',
				'relate_siblings_include_top_level',
				'relate_parents',
				'relate_parents_include_grandparents',
				'relate_children',
				'relate_children_include_grandchildren',
				'relate_current',
				'relate_per_category',
				'fallback_top_level',
				'hide_empty',
				'remove_image',
				'widget',
				'widget_override_relate_options',
			);
			$fields[] = ( 'single' === $type ? 'hide_related_products' : 'relate_current_always_first' );
			return $fields;
		}

		/**
		 * Save Product pages or Category pages. Pro fields are saved by Pro only, so free never changes them.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function handle_save() {
			self::guard( 'save' );
			$post    = wp_unslash( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce and capability checked in guard(); each field is cleaned below.
			$tab     = ( 'category' === ( $post['tab'] ?? '' ) ? 'category' : 'product' );
			$type    = ( 'category' === $tab ? 'loop' : 'single' );
			$core    = alg_wc_related_categories()->core;
			$options = $core->options[ $type ];

			foreach ( self::switch_fields( $type ) as $field ) {
				$options[ $field ] = ( empty( $post[ $field ] ) ? 'no' : 'yes' );
			}
			foreach ( array( 'limit', 'columns' ) as $field ) {
				$options[ $field ] = max( 1, absint( $post[ $field ] ?? 4 ) );
			}
			$options['position_priority'] = (int) ( $post['position_priority'] ?? $options['position_priority'] );
			$choices                      = array(
				'position'   => self::positions( $type ),
				'orderby'    => self::orders(),
				'order'      => array(
					'ASC'  => 1,
					'DESC' => 1,
				),
				'image_size' => array_flip( get_intermediate_image_sizes() ),
			);
			if ( 'loop' === $type ) {
				$choices['visibility'] = array(
					'all'                => 1,
					'with_children_only' => 1,
					'no_children_only'   => 1,
				);
			}
			foreach ( $choices as $field => $allowed ) {
				if ( isset( $post[ $field ] ) && isset( $allowed[ (string) $post[ $field ] ] ) ) {
					$options[ $field ] = (string) $post[ $field ];
				}
			}
			$look = (string) ( $post['look'] ?? 'grid' );
			if ( in_array( $look, array( 'list', 'pills' ), true ) ) {
				$options['layout']        = $look;
				$options['template_type'] = 'default';
			} else {
				$options['layout']        = '';
				$options['template_type'] = ( 'custom' === $look ? 'custom' : 'default' );
			}
			if ( isset( $post['title'] ) ) {
				$options['title'] = sanitize_text_field( $post['title'] );
			}
			$options['placeholder_image'] = sanitize_text_field( $post['placeholder_image'] ?? '' );
			$allowed_html                 = $core->frontend->get_allowed_html();
			foreach ( array( 'template_header', 'template_footer', 'template_custom', 'template_custom_glue' ) as $field ) {
				if ( isset( $post[ $field ] ) ) {
					// Spaces around the separator are part of it, so nothing is trimmed.
					$options[ $field ] = wp_kses( str_replace( "\r\n", "\n", (string) $post[ $field ] ), $allowed_html );
				}
			}

			/**
			 * Save fields added by Pro.
			 *
			 * @since 3.0.0
			 */
			$options = apply_filters( 'alg_wc_related_categories_save_options', $options, $type, $post );
			update_option( 'alg_wc_related_categories_options_' . $type, $options );
			do_action( 'alg_wc_related_categories_after_save_settings' );
			self::flash( 'ok', __( 'Saved.', 'related-categories-for-woocommerce' ) );
			wp_safe_redirect( self::url( array( 'tab' => $tab ) ) );
			exit;
		}

		/**
		 * Tools: cache, languages (Pro) and reset.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function handle_tools() {
			self::guard( 'tools' );
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability checked in guard().
			$do = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : 'save';
			if ( 'clear' === $do ) {
				alg_wc_related_categories()->core->transients->delete_all();
				self::flash( 'ok', __( 'Saved lists cleared.', 'related-categories-for-woocommerce' ) );
			} elseif ( 'reset' === $do ) {
				$what = isset( $_POST['what'] ) ? sanitize_key( wp_unslash( $_POST['what'] ) ) : '';
				if ( empty( $_POST['confirm'] ) || ! in_array( $what, array( 'single', 'loop' ), true ) ) {
					self::flash( 'warn', __( 'Tick the box to confirm the reset. Nothing changed.', 'related-categories-for-woocommerce' ) );
				} else {
					delete_option( 'alg_wc_related_categories_options_' . $what );
					do_action( 'alg_wc_related_categories_after_save_settings' );
					self::flash( 'ok', __( 'Those settings are back to the defaults. Categories you chose by hand are kept.', 'related-categories-for-woocommerce' ) );
				}
			} else {
				update_option( 'alg_wc_related_categories_use_transients', ( empty( $_POST['use_transients'] ) ? 'no' : 'yes' ) );
				$hours = isset( $_POST['hours'] ) ? (float) str_replace( ',', '.', sanitize_text_field( wp_unslash( $_POST['hours'] ) ) ) : 24;
				update_option( 'alg_wc_related_categories_transient_expiration', (int) max( 0, round( $hours * HOUR_IN_SECONDS ) ) );

				/**
				 * Save tools added by Pro.
				 *
				 * @since 3.0.0
				 */
				do_action( 'alg_wc_related_categories_save_tools' );
				do_action( 'alg_wc_related_categories_after_save_settings' );
				self::flash( 'ok', __( 'Saved.', 'related-categories-for-woocommerce' ) );
			}
			// phpcs:enable WordPress.Security.NonceVerification.Missing
			wp_safe_redirect( self::url( array( 'tab' => 'tools' ) ) );
			exit;
		}
	}

endif;
