<?php
/**
 * Related Categories for WooCommerce - Admin screens
 *
 * @version 3.0.0
 * @since   3.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Related_Categories\Admin
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Related_Categories_Screens' ) ) :

	/**
	 * Alg_WC_Related_Categories_Screens class.
	 *
	 * @version 3.0.0
	 * @since   3.0.0
	 */
	class Alg_WC_Related_Categories_Screens {

		/**
		 * A GET value.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $key     Key.
		 * @param string $default Default.
		 *
		 * @return string
		 */
		public static function get( $key, $default = '' ) {
			return isset( $_GET[ $key ] ) && is_scalar( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : $default; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only screen state.
		}

		/**
		 * Tabs.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @return array
		 */
		public function tabs() {
			return array(
				'product'  => __( 'Product pages', 'related-categories-for-woocommerce' ),
				'category' => __( 'Category pages', 'related-categories-for-woocommerce' ),
				'preview'  => __( 'Preview', 'related-categories-for-woocommerce' ),
				'map'      => __( 'Link map', 'related-categories-for-woocommerce' ),
				'tools'    => __( 'Tools', 'related-categories-for-woocommerce' ),
			);
		}

		/**
		 * Render the screen.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public function render() {
			if ( ! current_user_can( Alg_WC_Related_Categories_Admin::cap() ) ) {
				wp_die( esc_html__( 'You cannot change related categories.', 'related-categories-for-woocommerce' ) );
			}
			$tab  = sanitize_key( self::get( 'tab', 'product' ) );
			$tab  = ( isset( $this->tabs()[ $tab ] ) ? $tab : 'product' );
			$free = ! Alg_WC_Related_Categories_Admin::pro_on();
			$this->header_bar( $tab, $free );
			echo '<div class="wrap wpf-rcat"><hr class="wp-header-end">';
			$flash = Alg_WC_Related_Categories_Admin::take_flash();
			if ( $flash ) {
				self::banner( $flash['type'], esc_html( $flash['text'] ) );
			}
			echo '<main class="wpf-rcat-layout' . ( $free ? ' has-pro-box' : '' ) . '">';
			if ( $free ) {
				$this->pro_box();
			}
			echo '<div class="wpf-rcat-main">';
			switch ( $tab ) {
				case 'category':
					$this->view_section( 'loop' );
					break;
				case 'preview':
					$this->view_preview();
					break;
				case 'map':
					if ( has_action( 'alg_wc_related_categories_view_map' ) ) {
						/**
						 * The link map (Pro).
						 *
						 * @since 3.0.0
						 */
						do_action( 'alg_wc_related_categories_view_map' );
					} else {
						$this->view_map_locked();
					}
					break;
				case 'tools':
					$this->view_tools();
					break;
				default:
					$this->view_section( 'single' );
			}
			echo '</div></main></div>';
		}

		/**
		 * White bar at the top: logo, name, version, links and the tabs.
		 *
		 * @version 3.0.1
		 * @since   3.0.1
		 *
		 * @param string $tab  Open tab.
		 * @param bool   $free Is this the free version?
		 */
		protected function header_bar( $tab, $free ) {
			echo '<div class="wpf-rcat-header"><div class="wpf-rcat-header-row">';
			echo '<img src="' . esc_url( alg_wc_related_categories()->plugin_url() . '/assets/icon.svg' ) . '" width="40" height="40" alt="">';
			echo '<div class="wpf-rcat-header-name"><strong>' . esc_html( $free ? __( 'Related Categories for WooCommerce', 'related-categories-for-woocommerce' ) : __( 'Related Categories for WooCommerce Pro', 'related-categories-for-woocommerce' ) ) . '</strong><span>' . esc_html(
				/* translators: %s: version number. */
				sprintf( __( 'Version %s', 'related-categories-for-woocommerce' ), ALG_WC_RELATED_CATEGORIES_VERSION )
			) . '</span></div><div class="wpf-rcat-header-links">';
			/**
			 * Right side of the header.
			 *
			 * @since 3.0.0
			 */
			do_action( 'alg_wc_related_categories_header' );
			echo '<a href="https://wpfactory.com/docs/related-categories/" target="_blank" rel="noopener">' . esc_html__( 'Documentation', 'related-categories-for-woocommerce' ) . '</a>';
			echo '<a href="https://wpfactory.com/contact-us/" target="_blank" rel="noopener">' . esc_html__( 'Support', 'related-categories-for-woocommerce' ) . '</a>';
			echo '</div></div><nav class="wpf-rcat-tabs" aria-label="' . esc_attr__( 'Related Categories sections', 'related-categories-for-woocommerce' ) . '">';
			foreach ( $this->tabs() as $key => $label ) {
				echo '<a href="' . esc_url( Alg_WC_Related_Categories_Admin::url( array( 'tab' => $key ) ) ) . '"' . ( $key === $tab ? ' class="on" aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';
			}
			echo '</nav></div>';
		}

		/**
		 * What Pro adds, next to the settings. Free version only.
		 *
		 * @version 3.0.1
		 * @since   3.0.1
		 */
		protected function pro_box() {
			echo '<aside class="wpf-rcat-card wpf-rcat-pro-box"><h2>' . esc_html__( 'Do more with Pro', 'related-categories-for-woocommerce' ) . '</h2><ul>';
			foreach (
				array(
					__( 'See and edit all your categories in one table', 'related-categories-for-woocommerce' ),
					__( 'Find empty pages, and categories nobody links to', 'related-categories-for-woocommerce' ),
					__( 'Let AI suggest links, and check them before you save', 'related-categories-for-woocommerce' ),
					__( 'Choose categories for each product', 'related-categories-for-woocommerce' ),
					__( 'Choose categories for each tag and brand', 'related-categories-for-woocommerce' ),
					__( 'Choose once for every language, with WPML or Polylang', 'related-categories-for-woocommerce' ),
				) as $line
			) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			echo '</ul><a class="button button-primary" target="_blank" rel="noopener" href="' . esc_url( Alg_WC_Related_Categories_Admin::PRO_URL ) . '">' . esc_html__( 'Get Pro', 'related-categories-for-woocommerce' ) . '</a></aside>';
		}

		/**
		 * "Pro" badge, a link to the Pro version.
		 *
		 * @version 3.0.1
		 * @since   3.0.1
		 *
		 * @return string
		 */
		public static function pro_badge() {
			return ' <a class="wpf-rcat-pro-badge" target="_blank" rel="noopener" href="' . esc_url( Alg_WC_Related_Categories_Admin::PRO_URL ) . '" title="' . esc_attr__( 'Get Pro', 'related-categories-for-woocommerce' ) . '">' . esc_html__( 'Pro', 'related-categories-for-woocommerce' ) . '</a>';
		}

		/**
		 * Banner.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type ok, info, warn or bad.
		 * @param string $html HTML.
		 */
		public static function banner( $type, $html ) {
			echo '<div class="wpf-rcat-banner ' . esc_attr( $type ) . '" role="' . ( 'bad' === $type ? 'alert' : 'status' ) . '">' . wp_kses_post( $html ) . '</div>';
		}

		/**
		 * Page head.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $title Title.
		 * @param string $lead  Lead.
		 */
		public static function head( $title, $lead ) {
			echo '<div class="wpf-rcat-head"><h1>' . esc_html( $title ) . '</h1><p>' . wp_kses_post( $lead ) . '</p></div>';
		}

		/**
		 * Start of a form.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $action Action without prefix.
		 */
		public static function form_open( $action ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="' . esc_attr( 'alg_wc_related_categories_' . $action ) . '">';
			wp_nonce_field( 'alg_wc_related_categories_' . $action );
		}

		/**
		 * Card start.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $title Title.
		 * @param string $lead  Lead (HTML allowed).
		 */
		public static function card( $title, $lead = '' ) {
			echo '<section class="wpf-rcat-card"><div class="wpf-rcat-card-head"><div><h2>' . esc_html( $title ) . '</h2>' . ( $lead ? '<p>' . wp_kses_post( $lead ) . '</p>' : '' ) . '</div></div><div class="wpf-rcat-card-body">';
		}

		/**
		 * Card end.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		public static function card_end() {
			echo '</div></section>';
		}

		/**
		 * A row with a switch.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $name  Field.
		 * @param bool   $on    State.
		 * @param string $label Label.
		 * @param string $help  Help (HTML allowed).
		 * @param array  $attrs Extra attributes (Pro lock).
		 */
		public static function switch_row( $name, $on, $label, $help = '', $attrs = array() ) {
			$id = 'rcat-' . $name;
			echo '<div class="wpf-rcat-row"><label class="wpf-rcat-label" for="' . esc_attr( $id ) . '">' . esc_html( $label );
			if ( $attrs ) {
				echo wp_kses_post( self::pro_badge() );
			}
			echo ( $help ? '<span id="' . esc_attr( $id ) . '-help">' . wp_kses_post( $help ) . '</span>' : '' ) . '</label>';
			echo '<label class="wpf-rcat-switch"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="yes"' . checked( $on, true, false ) . ( $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '' );
			foreach ( $attrs as $key => $value ) {
				echo ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
			}
			echo '><span class="track"></span><span class="state" aria-hidden="true" data-on="' . esc_attr__( 'On', 'related-categories-for-woocommerce' ) . '" data-off="' . esc_attr__( 'Off', 'related-categories-for-woocommerce' ) . '">' . esc_html( $on ? __( 'On', 'related-categories-for-woocommerce' ) : __( 'Off', 'related-categories-for-woocommerce' ) ) . '</span></label></div>';
		}

		/**
		 * A labelled field.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string       $name  Field.
		 * @param string|array $value Value.
		 * @param string       $label Label.
		 * @param array        $args  type (text, number, textarea, select), options, help, attrs.
		 */
		public static function field( $name, $value, $label, $args = array() ) {
			$type  = ( $args['type'] ?? 'text' );
			$id    = 'rcat-' . $name;
			$attrs = ' id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . ( ! empty( $args['help'] ) ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '' );
			foreach ( ( $args['attrs'] ?? array() ) as $key => $attr ) {
				$attrs .= ' ' . esc_attr( $key ) . '="' . esc_attr( $attr ) . '"';
			}
			echo '<div class="wpf-rcat-field"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>' . ( empty( $args['pro'] ) ? '' : wp_kses_post( self::pro_badge() ) );
			// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $attrs is escaped above.
			if ( 'select' === $type ) {
				echo '<select' . $attrs . '>';
				foreach ( $args['options'] as $key => $option ) {
					echo '<option value="' . esc_attr( $key ) . '"' . selected( (string) $key, (string) $value, false ) . '>' . esc_html( $option ) . '</option>';
				}
				echo '</select>';
			} elseif ( 'textarea' === $type ) {
				echo '<textarea rows="4" class="code"' . $attrs . '>' . esc_textarea( $value ) . '</textarea>';
			} else {
				echo '<input type="' . esc_attr( $type ) . '" value="' . esc_attr( $value ) . '"' . $attrs . '>';
			}
			// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
			if ( ! empty( $args['help'] ) ) {
				echo '<span class="wpf-rcat-sub" id="' . esc_attr( $id ) . '-help">' . wp_kses_post( $args['help'] ) . '</span>';
			}
			echo '</div>';
		}

		/**
		 * Product pages or Category pages.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type `single` or `loop`.
		 */
		protected function view_section( $type ) {
			$single = ( 'single' === $type );
			$o      = alg_wc_related_categories()->core->options[ $type ];
			$is     = fn( $key ) => 'yes' === ( $o[ $key ] ?? 'no' );
			$look   = ( 'custom' === $o['template_type'] ? 'custom' : ( in_array( $o['layout'], array( 'list', 'pills' ), true ) ? $o['layout'] : 'grid' ) );

			self::head(
				( $single ? __( 'Related categories on product pages', 'related-categories-for-woocommerce' ) : __( 'Related categories on category pages', 'related-categories-for-woocommerce' ) ),
				( $single ?
					__( 'Help shoppers who like a product find the categories around it.', 'related-categories-for-woocommerce' ) :
					__( 'Help shoppers move from one category to the next.', 'related-categories-for-woocommerce' )
				) . ' <a href="' . esc_url( Alg_WC_Related_Categories_Admin::url( array( 'tab' => 'preview' ) ) ) . '">' . esc_html__( 'See what a page shows', 'related-categories-for-woocommerce' ) . '</a>'
			);
			self::form_open( 'save' );
			echo '<input type="hidden" name="tab" value="' . esc_attr( $single ? 'product' : 'category' ) . '">';

			// Show.
			echo '<section class="wpf-rcat-card"><div class="wpf-rcat-card-body wpf-rcat-first">';
			self::switch_row( 'enabled', $is( 'enabled' ), ( $single ? __( 'Show on product pages', 'related-categories-for-woocommerce' ) : __( 'Show on category pages', 'related-categories-for-woocommerce' ) ) );
			$own_heading = ( false === strpos( $o['template_header'], '%title%' ) );
			echo '<div class="wpf-rcat-fields">';
			self::field(
				'title',
				$o['title'],
				__( 'Heading', 'related-categories-for-woocommerce' ),
				array(
					'attrs' => array( 'placeholder' => __( 'Related categories', 'related-categories-for-woocommerce' ) ) + ( $own_heading ? array( 'disabled' => 'disabled' ) : array() ),
					'help'  => ( $own_heading ? __( 'Your heading is written in "HTML before the section" under More options. Put %title% there to use this field.', 'related-categories-for-woocommerce' ) : '' ),
				)
			);
			self::field(
				'position',
				$o['position'],
				__( 'Where', 'related-categories-for-woocommerce' ),
				array(
					'type'    => 'select',
					'options' => Alg_WC_Related_Categories_Admin::positions( $type ),
				)
			);
			echo '</div></div></section>';

			// Which.
			self::card( __( 'Which categories', 'related-categories-for-woocommerce' ), __( 'Found through your category tree. Turn on as many as you like.', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_siblings', $is( 'relate_siblings' ), __( 'Categories next to it', 'related-categories-for-woocommerce' ), __( 'With the same parent. For Jackets: Shirts, Trousers.', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_children', $is( 'relate_children' ), __( 'Subcategories', 'related-categories-for-woocommerce' ), __( 'For Jackets: Rain jackets, Winter jackets.', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_parents', $is( 'relate_parents' ), __( 'Parent categories', 'related-categories-for-woocommerce' ), __( 'For Jackets: Men, Clothing.', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_current', $is( 'relate_current' ), ( $single ? __( "The product's own categories", 'related-categories-for-woocommerce' ) : __( 'The category itself', 'related-categories-for-woocommerce' ) ) );
			self::switch_row( 'fallback_top_level', $is( 'fallback_top_level' ), __( 'Main categories when nothing else fits', 'related-categories-for-woocommerce' ), __( 'For shops without subcategories: the section shows your main categories instead of staying empty.', 'related-categories-for-woocommerce' ) );
			echo '<h3>' . esc_html__( 'Chosen by you', 'related-categories-for-woocommerce' ) . '</h3>';
			self::switch_row(
				'relate_per_category',
				$is( 'relate_per_category' ),
				__( 'Per category', 'related-categories-for-woocommerce' ),
				sprintf(
					/* translators: %s: link to the product categories. */
					__( 'Adds a "Related categories" field to every category in %s.', 'related-categories-for-woocommerce' ),
					'<a href="' . esc_url( admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ) ) . '">' . esc_html__( 'Products > Categories', 'related-categories-for-woocommerce' ) . '</a>'
				)
			);
			$pro  = Alg_WC_Related_Categories_Admin::pro_attributes();
			$is_p = fn( $key ) => ( ! $pro && $is( $key ) );
			if ( $single ) {
				self::switch_row( 'relate_per_product', $is_p( 'relate_per_product' ), __( 'Per product', 'related-categories-for-woocommerce' ), __( 'Adds a "Related categories" box to every product.', 'related-categories-for-woocommerce' ), $pro );
				self::switch_row( 'relate_per_product_override', ( $pro ? true : $is( 'relate_per_product_override' ) ), __( 'Per product: show only those', 'related-categories-for-woocommerce' ), __( 'Off: they are added to the automatic ones.', 'related-categories-for-woocommerce' ), $pro );
			}
			self::switch_row( 'relate_per_tag', $is_p( 'relate_per_tag' ), __( 'Per tag', 'related-categories-for-woocommerce' ), __( 'Adds the field to every product tag, and shows the section on tag pages.', 'related-categories-for-woocommerce' ), $pro );
			$this->taxonomy_choice( $o, $pro );
			self::card_end();

			// Look.
			self::card( __( 'How it looks', 'related-categories-for-woocommerce' ) );
			echo '<div class="wpf-rcat-looks" role="radiogroup" aria-label="' . esc_attr__( 'Look', 'related-categories-for-woocommerce' ) . '">';
			foreach (
				array(
					'grid'   => __( 'Image grid', 'related-categories-for-woocommerce' ),
					'list'   => __( 'List', 'related-categories-for-woocommerce' ),
					'pills'  => __( 'Pills', 'related-categories-for-woocommerce' ),
					'custom' => __( 'My own template', 'related-categories-for-woocommerce' ),
				) as $key => $label
			) {
				echo '<label class="wpf-rcat-look"><input type="radio" name="look" value="' . esc_attr( $key ) . '"' . checked( $look, $key, false ) . '><span class="pic ' . esc_attr( $key ) . '" aria-hidden="true"><i></i><i></i><i></i></span><span>' . esc_html( $label ) . '</span></label>';
			}
			echo '</div><div class="wpf-rcat-fields">';
			self::field(
				'limit',
				$o['limit'],
				__( 'How many categories', 'related-categories-for-woocommerce' ),
				array(
					'type'  => 'number',
					'attrs' => array( 'min' => 1 ),
				)
			);
			self::field(
				'columns',
				$o['columns'],
				__( 'Columns (image grid)', 'related-categories-for-woocommerce' ),
				array(
					'type'  => 'number',
					'attrs' => array( 'min' => 1 ),
				)
			);
			self::field(
				'orderby',
				$o['orderby'],
				__( 'Order', 'related-categories-for-woocommerce' ),
				array(
					'type'    => 'select',
					'options' => Alg_WC_Related_Categories_Admin::orders(),
				)
			);
			echo '</div>';
			self::card_end();

			$this->more_options( $type, $o, $is, $look );
			echo '<div class="wpf-rcat-actions wpf-rcat-savebar"><button type="submit" class="button button-primary">' . esc_html__( 'Save', 'related-categories-for-woocommerce' ) . '</button></div></form>';
		}

		/**
		 * Brands and other taxonomies (Pro).
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param array  $o    Options.
		 * @param array  $pro  Lock attributes.
		 */
		protected function taxonomy_choice( $o, $pro ) {
			$stored  = ( $pro ? array() : array_filter( array_map( 'trim', explode( ',', (string) $o['relate_per_taxonomy'] ) ) ) );
			$choices = array();
			foreach ( get_object_taxonomies( 'product', 'objects' ) as $taxonomy ) {
				if ( in_array( $taxonomy->name, $stored, true ) || ( $taxonomy->public && $taxonomy->show_ui && ! in_array( $taxonomy->name, array( 'product_cat', 'product_tag', 'product_shipping_class' ), true ) && 0 !== strpos( $taxonomy->name, 'pa_' ) ) ) {
					$choices[ $taxonomy->name ] = $taxonomy->label;
				}
			}
			foreach ( $stored as $name ) {
				$choices += array( $name => $name );
			}
			if ( ! $choices ) {
				return;
			}
			echo '<fieldset class="wpf-rcat-row"><legend class="wpf-rcat-label">' . esc_html__( 'Per brand or other group', 'related-categories-for-woocommerce' ) . ( $pro ? wp_kses_post( self::pro_badge() ) : '' ) . '<span>' . esc_html__( 'Adds the field to each of them, and shows the section on their pages.', 'related-categories-for-woocommerce' ) . '</span></legend><div class="wpf-rcat-checks">';
			foreach ( $choices as $name => $label ) {
				echo '<label class="wpf-rcat-check"><input type="checkbox" name="relate_per_taxonomy[]" value="' . esc_attr( $name ) . '"' . checked( in_array( $name, $stored, true ), true, false ) . disabled( ! empty( $pro ), true, false ) . '> ' . esc_html( $label ) . '</label>';
			}
			echo '</div></fieldset>';
		}

		/**
		 * More options.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string   $type `single` or `loop`.
		 * @param array    $o    Options.
		 * @param callable $is   Whether an option is "yes".
		 * @param string   $look Current look.
		 */
		protected function more_options( $type, $o, $is, $look ) {
			$single = ( 'single' === $type );
			echo '<section class="wpf-rcat-card"><details' . ( 'custom' === $look ? ' open' : '' ) . '><summary><h2>' . esc_html__( 'More options', 'related-categories-for-woocommerce' ) . '</h2><span class="wpf-rcat-sub">' . esc_html__( 'Fine tuning, own template, images, widget', 'related-categories-for-woocommerce' ) . '</span></summary><div class="wpf-rcat-card-body">';

			echo '<h3>' . esc_html__( 'Which categories', 'related-categories-for-woocommerce' ) . '</h3>';
			self::switch_row( 'hide_empty', $is( 'hide_empty' ), __( 'Leave out categories without products', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_siblings_include_grandchildren', $is( 'relate_siblings_include_grandchildren' ), __( 'Next to it: with their subcategories', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_siblings_include_grandparents', $is( 'relate_siblings_include_grandparents' ), __( 'Next to it: also one level up and higher', 'related-categories-for-woocommerce' ), __( 'For Jackets in Men: everything in Clothing, so Women too.', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_siblings_include_top_level', $is( 'relate_siblings_include_top_level' ), __( 'Next to it: also between main categories', 'related-categories-for-woocommerce' ), __( 'For Books: Toys, Garden and your other main categories.', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_children_include_grandchildren', $is( 'relate_children_include_grandchildren' ), __( 'Subcategories: every level', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'relate_parents_include_grandparents', $is( 'relate_parents_include_grandparents' ), __( 'Parent categories: every level', 'related-categories-for-woocommerce' ) );
			if ( ! $single ) {
				self::switch_row( 'relate_current_always_first', $is( 'relate_current_always_first' ), __( 'The category itself: always first', 'related-categories-for-woocommerce' ), __( 'Works with your own template.', 'related-categories-for-woocommerce' ) );
				self::field(
					'visibility',
					$o['visibility'],
					__( 'Show the section on', 'related-categories-for-woocommerce' ),
					array(
						'type'    => 'select',
						'options' => array(
							'all'                => __( 'All categories', 'related-categories-for-woocommerce' ),
							'with_children_only' => __( 'Categories with subcategories', 'related-categories-for-woocommerce' ),
							'no_children_only'   => __( 'Categories without subcategories', 'related-categories-for-woocommerce' ),
						),
					)
				);
			}

			echo '<h3>' . esc_html__( 'Order and place', 'related-categories-for-woocommerce' ) . '</h3><div class="wpf-rcat-fields">';
			self::field(
				'order',
				$o['order'],
				__( 'Direction', 'related-categories-for-woocommerce' ),
				array(
					'type'    => 'select',
					'options' => array(
						'ASC'  => __( 'A to Z, low to high', 'related-categories-for-woocommerce' ),
						'DESC' => __( 'Z to A, high to low', 'related-categories-for-woocommerce' ),
					),
					'help'    => __( 'Not used with "Closest first".', 'related-categories-for-woocommerce' ),
				)
			);
			self::field(
				'position_priority',
				$o['position_priority'],
				__( 'Place number', 'related-categories-for-woocommerce' ),
				array(
					'type' => 'number',
					'help' => ( $single ? __( 'Lower is higher on the page. Below the description, related products have 20: use 19 to come before them, 21 to come after.', 'related-categories-for-woocommerce' ) : __( 'Lower is higher on the page.', 'related-categories-for-woocommerce' ) ),
				)
			);
			echo '</div>';
			if ( $single ) {
				self::switch_row( 'hide_related_products', $is( 'hide_related_products' ), __( 'Hide WooCommerce\'s "Related products"', 'related-categories-for-woocommerce' ) );
			}
			echo '<p class="wpf-rcat-mute">' . wp_kses_post(
				sprintf(
					/* translators: %s: shortcode. */
					__( 'To place it yourself, add the "Related Categories" block in the editor, or this shortcode: %s', 'related-categories-for-woocommerce' ),
					'<code>[alg_wc_related_categories_' . $type . ']</code>'
				)
			) . '</p>';

			echo '<h3>' . esc_html__( 'Images', 'related-categories-for-woocommerce' ) . '</h3>';
			self::switch_row( 'remove_image', $is( 'remove_image' ), __( 'Image grid without images', 'related-categories-for-woocommerce' ) );
			$sizes = get_intermediate_image_sizes();
			echo '<div class="wpf-rcat-fields">';
			self::field(
				'image_size',
				$o['image_size'],
				__( 'Image size', 'related-categories-for-woocommerce' ),
				array(
					'type'    => 'select',
					'options' => array_combine( $sizes, $sizes ),
				)
			);
			self::field( 'placeholder_image', $o['placeholder_image'], __( 'Image for categories without one', 'related-categories-for-woocommerce' ), array( 'help' => __( 'Address of an image, or its number in the Media library.', 'related-categories-for-woocommerce' ) ) );
			echo '</div>';

			echo '<h3>' . esc_html__( 'HTML', 'related-categories-for-woocommerce' ) . '</h3>';
			self::field( 'template_header', $o['template_header'], __( 'HTML before the section', 'related-categories-for-woocommerce' ), array( 'type' => 'textarea', 'help' => __( '%title% is the heading.', 'related-categories-for-woocommerce' ) ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
			self::field( 'template_footer', $o['template_footer'], __( 'HTML after the section', 'related-categories-for-woocommerce' ), array( 'type' => 'textarea' ) );
			$codes = array( '%category_name%', '%category_link%', '%category_image_link%', '%category_description%', '%category_count%', '%column_nr%', '%category_id%', '%category_slug%', '%category_image_id%' );
			if ( ! $single ) {
				$codes[] = '%is_active%';
			}
			self::field(
				'template_custom',
				$o['template_custom'],
				__( 'My own template, for one category', 'related-categories-for-woocommerce' ),
				array(
					'type'  => 'textarea',
					'attrs' => array( 'placeholder' => '<a href="%category_link%">%category_name%</a>' ),
					'help'  => __( 'Used when "My own template" is chosen above. You can use:', 'related-categories-for-woocommerce' ) . ' <code>' . implode( '</code> <code>', $codes ) . '</code>',
				)
			);
			self::field( 'template_custom_glue', $o['template_custom_glue'], __( 'Between two categories', 'related-categories-for-woocommerce' ), array( 'help' => __( 'For your own template. For example a comma and a space.', 'related-categories-for-woocommerce' ) ) );

			echo '<h3>' . esc_html__( 'Widget', 'related-categories-for-woocommerce' ) . '</h3>';
			self::switch_row( 'widget', $is( 'widget' ), __( 'Offer a sidebar widget', 'related-categories-for-woocommerce' ), '<a href="' . esc_url( admin_url( 'widgets.php' ) ) . '">' . esc_html__( 'Appearance > Widgets', 'related-categories-for-woocommerce' ) . '</a>' );
			self::switch_row( 'widget_override_relate_options', $is( 'widget_override_relate_options' ), __( 'Let each widget choose its own categories', 'related-categories-for-woocommerce' ) );
			echo '</div></details></section>';
		}

		/**
		 * Plain words for a relation.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $relation See Core::get_relation().
		 *
		 * @return string
		 */
		public static function relation_text( $relation ) {
			$texts = array(
				'linked'  => __( 'Chosen by you', 'related-categories-for-woocommerce' ),
				'current' => __( 'This category itself', 'related-categories-for-woocommerce' ),
				'child'   => __( 'Subcategory', 'related-categories-for-woocommerce' ),
				'sibling' => __( 'Next to it, same parent', 'related-categories-for-woocommerce' ),
				'parent'  => __( 'Parent category', 'related-categories-for-woocommerce' ),
				'near'    => __( 'Nearby in the same main category', 'related-categories-for-woocommerce' ),
				'other'   => __( 'Another main category or its subcategory', 'related-categories-for-woocommerce' ),
			);
			return ( $texts[ $relation ] ?? $texts['other'] );
		}

		/**
		 * Full name with the parents: "Clothing > Men > Jackets".
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param int $id Category id.
		 *
		 * @return string Plain text.
		 */
		public static function path( $id ) {
			$names = array();
			foreach ( array_reverse( array_merge( array( (int) $id ), get_ancestors( $id, 'product_cat', 'taxonomy' ) ) ) as $term_id ) {
				$term = get_term( $term_id, 'product_cat' );
				if ( $term && ! is_wp_error( $term ) ) {
					$names[] = wp_specialchars_decode( $term->name, ENT_QUOTES );
				}
			}
			return implode( ' > ', $names );
		}

		/**
		 * Preview: what one product or category shows, and why.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_preview() {
			$core    = alg_wc_related_categories()->core;
			$product = wc_get_product( absint( self::get( 'product' ) ) );
			$cat     = get_term( absint( self::get( 'cat' ) ), 'product_cat' );
			$cat     = ( $cat && ! is_wp_error( $cat ) ? $cat : null );
			if ( ! $product && ! $cat ) {
				$latest  = wc_get_products(
					array(
						'limit'  => 1,
						'status' => 'publish',
					)
				);
				$product = ( $latest ? $latest[0] : false );
			}
			self::head( __( 'Preview', 'related-categories-for-woocommerce' ), __( 'Pick a product or a category to see which categories its page shows, in order, and why. It uses your saved settings.', 'related-categories-for-woocommerce' ) );
			echo '<section class="wpf-rcat-card"><div class="wpf-rcat-card-body wpf-rcat-first wpf-rcat-fields">';
			foreach ( array( 'product', 'cat' ) as $what ) {
				$is_product = ( 'product' === $what );
				$label      = ( $is_product ? __( 'Product', 'related-categories-for-woocommerce' ) : __( 'Category', 'related-categories-for-woocommerce' ) );
				echo '<form method="get" action="' . esc_url( admin_url( 'admin.php' ) ) . '" class="wpf-rcat-pick"><input type="hidden" name="page" value="' . esc_attr( Alg_WC_Related_Categories_Admin::PAGE ) . '"><input type="hidden" name="tab" value="preview">';
				echo '<label for="rcat-pick-' . esc_attr( $what ) . '">' . esc_html( $label ) . '</label><div>';
				if ( $is_product ) {
					echo '<select class="wc-product-search" id="rcat-pick-product" name="product" data-placeholder="' . esc_attr__( 'Search for a product', 'related-categories-for-woocommerce' ) . '" data-action="woocommerce_json_search_products">';
					if ( $product && ! $cat ) {
						echo '<option value="' . esc_attr( $product->get_id() ) . '" selected>' . esc_html( wp_strip_all_tags( $product->get_name() ) ) . '</option>';
					}
				} else {
					echo '<select class="wc-category-search" id="rcat-pick-cat" name="cat" data-return_id="id" data-show_empty="1" data-placeholder="' . esc_attr__( 'Search for a category', 'related-categories-for-woocommerce' ) . '">';
					if ( $cat ) {
						echo '<option value="' . esc_attr( $cat->term_id ) . '" selected>' . esc_html( self::path( $cat->term_id ) ) . '</option>';
					}
				}
				echo '</select> <button class="button">' . esc_html__( 'Show', 'related-categories-for-woocommerce' ) . '</button></div></form>';
			}
			echo '</div></section>';
			if ( ! $product && ! $cat ) {
				echo '<section class="wpf-rcat-card"><div class="wpf-rcat-empty"><h2>' . esc_html__( 'No products yet', 'related-categories-for-woocommerce' ) . '</h2><p>' . esc_html__( 'Add a product with a category, then come back.', 'related-categories-for-woocommerce' ) . '</p></div></section>';
				return;
			}

			$type    = ( $cat ? 'loop' : 'single' );
			$object  = ( $cat ? $cat->term_id : $product );
			$options = $core->options[ $type ];
			$ids     = ( $cat ? $core->get_related_categories_loop( $object ) : $core->get_related_categories_single( $object ) );
			$context = $core->get_context( $type, $object );
			$args    = array();
			$total   = 0;
			$core->frontend->maybe_sort_closest( $ids, $type, $object, $args );
			$terms = $core->frontend->get_shown_terms( $ids, $type, $args, $total );
			$url   = ( $cat ? get_term_link( $cat ) : $product->get_permalink() );
			$name  = ( $cat ? self::path( $cat->term_id ) : wp_strip_all_tags( $product->get_name() ) );

			echo '<section class="wpf-rcat-card"><div class="wpf-rcat-card-head"><div><h2>' . esc_html( $name ) . '</h2><p>' . esc_html(
				$total > count( $terms ) ?
				/* translators: 1: number of categories shown, 2: number of categories that fit. */
				sprintf( _n( 'Shows %1$s of %2$s category that fits.', 'Shows %1$s of %2$s categories that fit.', $total, 'related-categories-for-woocommerce' ), number_format_i18n( count( $terms ) ), number_format_i18n( $total ) ) :
				/* translators: %s: number of categories shown. */
				sprintf( _n( 'Shows %s category.', 'Shows %s categories.', count( $terms ), 'related-categories-for-woocommerce' ), number_format_i18n( count( $terms ) ) )
			) . '</p></div>';
			if ( ! is_wp_error( $url ) ) {
				echo '<a class="button" target="_blank" rel="noopener" href="' . esc_url( $url ) . '">' . esc_html__( 'Open the page', 'related-categories-for-woocommerce' ) . '</a>';
			}
			echo '</div>';
			if ( 'yes' !== $options['enabled'] ) {
				echo '<div class="wpf-rcat-pad">';
				self::banner( 'warn', ( $cat ? esc_html__( 'The section is switched off for category pages, so shoppers do not see this yet.', 'related-categories-for-woocommerce' ) : esc_html__( 'The section is switched off for product pages, so shoppers do not see this yet.', 'related-categories-for-woocommerce' ) ) . ' <a href="' . esc_url( Alg_WC_Related_Categories_Admin::url( array( 'tab' => ( $cat ? 'category' : 'product' ) ) ) ) . '">' . esc_html__( 'Switch it on', 'related-categories-for-woocommerce' ) . '</a>' );
				echo '</div>';
			}
			if ( ! $terms ) {
				echo '<div class="wpf-rcat-empty"><h2>' . esc_html__( 'Nothing shows on this page', 'related-categories-for-woocommerce' ) . '</h2><p>' . esc_html( $this->empty_reason( $type, $context, $ids, $options ) ) . '</p></div></section>';
				return;
			}
			echo '<ol class="wpf-rcat-order">';
			foreach ( $terms as $term ) {
				$relation = $core->get_relation( $term->term_id, $context )[0];
				$image    = wp_get_attachment_image( (int) get_term_meta( $term->term_id, 'thumbnail_id', true ), array( 44, 44 ) );
				echo '<li><div class="wpf-rcat-item">' . ( $image ? wp_kses_post( $image ) : '<span class="wpf-rcat-noimg" aria-hidden="true"></span>' ) . '<div><strong>' . esc_html( wp_specialchars_decode( $term->name, ENT_QUOTES ) ) . '</strong><span class="wpf-rcat-sub">' . esc_html( self::path( $term->term_id ) ) . ', ' . esc_html(
					/* translators: %s: number of products. */
					sprintf( _n( '%s product', '%s products', $term->count, 'related-categories-for-woocommerce' ), number_format_i18n( $term->count ) )
				) . '</span></div></div><span class="wpf-rcat-state ' . ( 'linked' === $relation ? 'on' : '' ) . '">' . esc_html( self::relation_text( $relation ) ) . '</span></li>';
			}
			echo '</ol></section>';
		}

		/**
		 * Why a page shows nothing, and what to do.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 *
		 * @param string $type    `single` or `loop`.
		 * @param array  $context Context.
		 * @param array  $ids     Categories found.
		 * @param array  $options Options.
		 *
		 * @return string
		 */
		protected function empty_reason( $type, $context, $ids, $options ) {
			if ( $ids ) {
				return __( 'The categories that fit have no products, and categories without products are left out. You can change that under More options.', 'related-categories-for-woocommerce' );
			}
			if ( 'single' === $type && ! $context['sources'] ) {
				return __( 'This product has no category. Give it one first.', 'related-categories-for-woocommerce' );
			}
			if ( 'loop' === $type && 'all' !== $options['visibility'] ) {
				return __( 'The section is limited to some categories under More options, and this one may not be among them.', 'related-categories-for-woocommerce' );
			}
			if ( 'yes' !== $options['fallback_top_level'] ) {
				return __( 'No other category fits. Turn on "Main categories when nothing else fits", or choose categories yourself.', 'related-categories-for-woocommerce' );
			}
			return __( 'No other category fits, or the section is hidden for this page. Choose categories yourself to fill it.', 'related-categories-for-woocommerce' );
		}

		/**
		 * Link map in free: what Pro adds, with its fields locked.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_map_locked() {
			self::head( __( 'Link map', 'related-categories-for-woocommerce' ), __( 'One table of all your categories: what each page shows, which pages are empty, and which categories nobody links to.', 'related-categories-for-woocommerce' ) );
			echo '<section class="wpf-rcat-card is-pro"><div class="wpf-rcat-card-head"><div><h2>' . esc_html__( 'All your categories', 'related-categories-for-woocommerce' ) . wp_kses_post( self::pro_badge() ) . '</h2></div><a class="button button-primary" target="_blank" rel="noopener" href="' . esc_url( Alg_WC_Related_Categories_Admin::PRO_URL ) . '">' . esc_html__( 'Unlock with Pro', 'related-categories-for-woocommerce' ) . '</a></div><div class="wpf-rcat-table-wrap"><table class="wpf-rcat-table"><thead><tr><th scope="col">' . esc_html__( 'Category', 'related-categories-for-woocommerce' ) . '</th><th scope="col">' . esc_html__( 'Chosen by you', 'related-categories-for-woocommerce' ) . '</th></tr></thead><tbody>';
			$terms = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
					'number'     => 5,
				)
			);
			foreach ( ( is_wp_error( $terms ) ? array() : $terms ) as $term ) {
				echo '<tr><th scope="row">' . esc_html( self::path( $term->term_id ) ) . '</th><td><input type="text" disabled aria-label="' . esc_attr__( 'Chosen by you', 'related-categories-for-woocommerce' ) . '"></td></tr>';
			}
			echo '</tbody></table></div></section><p class="wpf-rcat-mute">' . wp_kses_post(
				sprintf(
					/* translators: %s: link to the product categories. */
					__( 'In this version you can choose related categories one category at a time, in %s.', 'related-categories-for-woocommerce' ),
					'<a href="' . esc_url( admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ) ) . '">' . esc_html__( 'Products > Categories', 'related-categories-for-woocommerce' ) . '</a>'
				)
			) . '</p>';
		}

		/**
		 * Tools.
		 *
		 * @version 3.0.0
		 * @since   3.0.0
		 */
		protected function view_tools() {
			$advanced = alg_wc_related_categories()->core->options['advanced'];
			self::head( __( 'Tools', 'related-categories-for-woocommerce' ), __( 'Speed, languages and reset.', 'related-categories-for-woocommerce' ) );
			self::form_open( 'tools' );
			self::card( __( 'Speed', 'related-categories-for-woocommerce' ) );
			self::switch_row( 'use_transients', $advanced['do_use_transients'], __( 'Remember the lists', 'related-categories-for-woocommerce' ), __( 'For shops with many categories. The lists refresh by themselves when you change a category, a product\'s categories or these settings.', 'related-categories-for-woocommerce' ) );
			echo '<div class="wpf-rcat-fields">';
			self::field(
				'hours',
				round( (int) $advanced['transient_expiration'] / HOUR_IN_SECONDS, 4 ),
				__( 'Remember for (hours)', 'related-categories-for-woocommerce' ),
				array(
					'type'  => 'number',
					'attrs' => array(
						'min'  => 0,
						'step' => 'any',
					),
					'help'  => __( '0 means until something changes.', 'related-categories-for-woocommerce' ),
				)
			);
			echo '</div>';
			self::card_end();

			self::card( __( 'Languages', 'related-categories-for-woocommerce' ), __( 'With WPML or Polylang, each language shows its own categories. This is only about the categories you choose by hand.', 'related-categories-for-woocommerce' ) );
			$pro = Alg_WC_Related_Categories_Admin::pro_attributes();
			self::field(
				'multi_language',
				( $pro ? 'no' : $advanced['multi_language'] ),
				__( 'Choose once, use in every language', 'related-categories-for-woocommerce' ),
				array(
					'type'    => 'select',
					'options' => array(
						'no'       => __( 'No, I choose in each language', 'related-categories-for-woocommerce' ),
						'wpml'     => __( 'Yes, with WPML: use the main language', 'related-categories-for-woocommerce' ),
						'polylang' => __( 'Yes, with Polylang: use the main language', 'related-categories-for-woocommerce' ),
					),
					'attrs'   => $pro,
					'pro'     => (bool) $pro,
				)
			);
			self::card_end();
			echo '<div class="wpf-rcat-actions wpf-rcat-savebar"><button class="button button-primary">' . esc_html__( 'Save', 'related-categories-for-woocommerce' ) . '</button><button class="button" name="do" value="clear">' . esc_html__( 'Clear remembered lists', 'related-categories-for-woocommerce' ) . '</button></div></form>';

			self::form_open( 'tools' );
			self::card( __( 'Reset', 'related-categories-for-woocommerce' ), __( 'Puts the settings of one tab back to the defaults. Categories chosen by hand are kept.', 'related-categories-for-woocommerce' ) );
			echo '<input type="hidden" name="do" value="reset"><div class="wpf-rcat-inline"><label class="screen-reader-text" for="rcat-what">' . esc_html__( 'Settings to reset', 'related-categories-for-woocommerce' ) . '</label><select name="what" id="rcat-what"><option value="single">' . esc_html__( 'Product pages', 'related-categories-for-woocommerce' ) . '</option><option value="loop">' . esc_html__( 'Category pages', 'related-categories-for-woocommerce' ) . '</option></select>';
			echo '<label class="wpf-rcat-check"><input type="checkbox" name="confirm" value="1"> ' . esc_html__( 'Yes, reset these settings', 'related-categories-for-woocommerce' ) . '</label><button class="button wpf-rcat-danger">' . esc_html__( 'Reset', 'related-categories-for-woocommerce' ) . '</button></div>';
			self::card_end();
			echo '</form>';
		}
	}

endif;
