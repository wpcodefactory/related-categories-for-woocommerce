<?php
/**
 * Related Categories for WooCommerce - "Related Categories" block
 *
 * Printed on the server with the same settings as the automatic section. No script in the shop.
 *
 * @version 3.0.0
 * @since   3.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Related_Categories
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Related_Categories_Block' ) ) :

	/**
	 * Alg_WC_Related_Categories_Block class.
	 *
	 * @version 3.0.0
	 * @since   3.0.0
	 */
	class Alg_WC_Related_Categories_Block {

		/**
		 * Constructor.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'register' ) );
		}

		/**
		 * Register the block.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function register() {
			$main = alg_wc_related_categories();
			wp_register_script(
				'alg-wc-related-categories-block',
				$main->plugin_url() . '/assets/block.js',
				array( 'wp-blocks', 'wp-element', 'wp-i18n', 'wp-components', 'wp-block-editor', 'wp-server-side-render' ),
				$main->version . '.' . filemtime( $main->plugin_path() . '/assets/block.js' ),
				true
			);
			wp_set_script_translations( 'alg-wc-related-categories-block', 'related-categories-for-woocommerce' );
			wp_register_style( 'alg-wc-related-categories', $main->plugin_url() . '/assets/front.css', array(), $main->version );
			register_block_type(
				'alg-wc/related-categories',
				array(
					'api_version'           => 3,
					'title'                 => __( 'Related Categories', 'related-categories-for-woocommerce' ),
					'description'           => __( 'Links from a product or a category to related product categories.', 'related-categories-for-woocommerce' ),
					'category'              => 'woocommerce',
					'icon'                  => 'category',
					'keywords'              => array( 'woocommerce', 'category', 'related' ),
					'editor_script_handles' => array( 'alg-wc-related-categories-block' ),
					'editor_style_handles'  => array( 'alg-wc-related-categories' ),
					'uses_context'          => array( 'postId', 'postType' ),
					'supports'              => array(
						'html'    => false,
						'align'   => array( 'wide', 'full' ),
						'spacing' => array(
							'margin'  => true,
							'padding' => true,
						),
					),
					'attributes'            => array(
						'title'   => array(
							'type'    => 'string',
							'default' => '',
						),
						'layout'  => array(
							'type'    => 'string',
							'default' => '',
						),
						'limit'   => array(
							'type'    => 'number',
							'default' => 0,
						),
						'columns' => array(
							'type'    => 'number',
							'default' => 0,
						),
					),
					'render_callback'       => array( $this, 'render' ),
				)
			);
		}

		/**
		 * Print the block.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array         $attributes Attributes.
		 * @param string        $content    Content (none).
		 * @param WP_Block|null $block      Block.
		 *
		 * @return string
		 */
		public function render( $attributes, $content = '', $block = null ) {
			$args = array();
			if ( ! empty( $attributes['title'] ) ) {
				$args['title'] = sanitize_text_field( $attributes['title'] );
			}
			if ( in_array( $attributes['layout'] ?? '', array( 'grid', 'list', 'pills' ), true ) ) {
				$args['layout'] = $attributes['layout'];
			}
			foreach ( array( 'limit', 'columns' ) as $key ) {
				if ( ! empty( $attributes[ $key ] ) ) {
					$args[ $key ] = max( 1, absint( $attributes[ $key ] ) );
				}
			}
			$frontend = alg_wc_related_categories()->core->frontend;
			$context  = ( $block ? $block->context : array() );
			$html     = '';
			if ( ! empty( $context['postId'] ) && 'product' === ( $context['postType'] ?? '' ) && ! is_tax() ) {
				$html = $this->capture( $frontend, 'single', (int) $context['postId'], $args );
			} elseif ( is_product() ) {
				$html = $this->capture( $frontend, 'single', false, $args );
			} elseif ( is_product_taxonomy() ) {
				$html = $this->capture( $frontend, 'loop', false, $args );
			} elseif ( defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ) {
				$html = $this->sample( $frontend, $args );
			}
			if ( '' === $html ) {
				return '';
			}
			return ( $block ? '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>' : $html );
		}

		/**
		 * Section markup of one page.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param Alg_WC_Related_Categories_Frontend $frontend Frontend.
		 * @param string                             $type     `single` or `loop`.
		 * @param int|false                          $id       Product or category id, false for the current page.
		 * @param array                              $args     Arguments.
		 *
		 * @return string
		 */
		protected function capture( $frontend, $type, $id, $args ) {
			ob_start();
			$frontend->{'output_related_categories_' . $type}( $id, $args );
			return (string) ob_get_clean();
		}

		/**
		 * In the editor there is no product yet: show the section of a recent product that has one, or a sample.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param Alg_WC_Related_Categories_Frontend $frontend Frontend.
		 * @param array                              $args     Arguments.
		 *
		 * @return string
		 */
		protected function sample( $frontend, $args ) {
			$ids = wc_get_products(
				array(
					'limit'  => 10,
					'status' => 'publish',
					'return' => 'ids',
				)
			);
			foreach ( $ids as $id ) {
				$html = $this->capture( $frontend, 'single', $id, $args );
				if ( '' !== $html ) {
					return $html;
				}
			}
			// None of them has any yet: show the look with the main categories.
			$args += array(
				'orderby' => 'name',
				'order'   => 'ASC',
			);
			ob_start();
			$frontend->output_related_categories( alg_wc_related_categories()->core->get_main_categories( array() ), 'single', $args );
			return (string) ob_get_clean();
		}
	}

endif;
