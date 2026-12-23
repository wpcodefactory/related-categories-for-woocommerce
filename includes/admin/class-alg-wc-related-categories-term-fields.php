<?php
/**
 * Related Categories for WooCommerce - "Related categories" field on category (and, with Pro, tag and brand) screens
 *
 * @version 3.0.0
 * @since   1.2.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Related_Categories\Admin
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Related_Categories_Term_Fields' ) ) :

	/**
	 * Alg_WC_Related_Categories_Term_Fields class.
	 *
	 * @version 2.1.0
	 * @since   1.2.0
	 */
	class Alg_WC_Related_Categories_Term_Fields {

		/**
		 * Constructor.
		 *
		 * @version 1.7.0
		 * @since   1.2.0
		 *
		 * @param array $taxonomies Array of taxonomies to add related categories settings for.
		 */
		public function __construct( $taxonomies ) {
			foreach ( $taxonomies as $taxonomy ) {
				add_action( $taxonomy . '_edit_form_fields', array( $this, 'add_fields' ), PHP_INT_MAX );
				add_action( 'edit_' . $taxonomy, array( $this, 'save_fields' ), PHP_INT_MAX );
			}
		}

		/**
		 * Add fields.
		 *
		 * @version 2.1.0
		 * @since   1.2.0
		 *
		 * @param WP_Term $term The term object for the current taxonomy term.
		 *
		 * @todo (dev) `_alg_wc_related_categories_enabled` (similar to `Alg_WC_Related_Categories_Settings_Per_Product::display_per_product_meta_box()`)?
		 * @todo (dev) `$select . '<span class="description">' . '</span>'`.
		 */
		public function add_fields( $term ) {
			$value = get_term_meta( $term->term_id, '_alg_wc_related_categories_ids', true );
			if ( empty( $value ) ) {
				$value = array();
			}
			$value = array_map(
				'intval',
				(array) $value
			);

			$terms = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);

			$options = '';

			if ( $terms && ! is_wp_error( $terms ) ) {
				foreach ( $terms as $_term ) {
					$options .= sprintf(
						'<option value="%d" %s>%s</option>',
						$_term->term_id,
						selected( in_array( (int) $_term->term_id, $value, true ), true, false ),
						esc_html( Alg_WC_Related_Categories_Screens::path( $_term->term_id ) )
					);
				}
			}

			echo '<tr class="form-field">' .
				'<th scope="row" valign="top">' .
					'<label for="alg_wc_related_categories_ids">' .
						esc_html__( 'Related categories', 'related-categories-for-woocommerce' ) .
					'</label>' .
				'</th>' .
				'<td>' .
					'<select
						multiple
						class="chosen_select"
						name="alg_wc_related_categories_ids[]"
						id="alg_wc_related_categories_ids"
						style="width:95%;"
					>' .
						wp_kses(
							$options,
							array(
								'option' => array(
									'value'    => true,
									'selected' => true,
								),
							)
						) .
					'</select>' .
					'<input type="hidden" name="alg_wc_related_categories_edit_terms" value="1">' .
					'<p class="description">' .
						esc_html__( 'These categories are added to the related categories section of this page and of its products. Leave it empty to use the automatic ones only.', 'related-categories-for-woocommerce' ) .
					'</p>' .
				'</td>' .
			'</tr>';
		}

		/**
		 * Save fields.
		 *
		 * @version 2.1.0
		 * @since   1.2.0
		 *
		 * @param int $term_id The ID of the term being saved.
		 */
		public function save_fields( $term_id ) {
			if ( isset( $_POST['alg_wc_related_categories_edit_terms'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress verifies the taxonomy edit nonce before firing this hook
				if ( ! current_user_can( 'manage_product_terms' ) ) { // phpcs:ignore WordPress.WP.Capabilities.Unknown
					return;
				}
				$value = (
					isset( $_POST['alg_wc_related_categories_ids'] ) ? // phpcs:ignore WordPress.Security.NonceVerification.Missing
					array_values( array_map( 'strval', array_filter( array_map( 'absint', (array) wp_unslash( $_POST['alg_wc_related_categories_ids'] ) ) ) ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Missing
					array()
				);
				update_term_meta(
					$term_id,
					'_alg_wc_related_categories_ids',
					$value
				);
			}
		}
	}

endif;
