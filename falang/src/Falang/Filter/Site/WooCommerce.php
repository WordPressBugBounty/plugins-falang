<?php

namespace Falang\Filter\Site;


use Automattic\WooCommerce\Internal\Utilities\HtmlSanitizer;

class WooCommerce {

	/**
	 * Constructor
	 *
	 * @from 1.3.1
     * @update 1.3.28 add woocommerce_product_title filter
     * @update 1.3.44 add filter for widget product list name/title translation
     * @update 1.3.54 add filter for lost password submit redirection woocommerce_get_endpoint_url
     * @update 1.3.62 fix term&condition translation (in the checkout page)
     * @update 1.3.67 fix WooCommerce – Dashboard menu active class missing (Alexandre Froger fix)
	 *
	 */
	public function __construct( ) {
		//woocommerce attribute label support
		add_filter( 'woocommerce_attribute_label', array( $this,'translate_wc_attribute_label'), 10, 3 );
		//woocommerce the_excerpt short_description translation => wc don't use get_the_excerpt
		add_filter('woocommerce_short_description', array($this, 'translate_wc_post_excerpt'), 9);
		//translate product variation description
		add_filter( 'woocommerce_available_variation', array($this,'translate_variation_descriptions'),10,3) ;
        //transate cart title
        add_filter( 'woocommerce_cart_item_name', array($this,'translate_cart_item_name'),10,3) ;

        //transate cart/checkout page permalink
        add_filter('woocommerce_get_cart_page_permalink',array($this,'translate_woocommerce_get_page_page_permalink'));
        add_filter('woocommerce_get_checkout_page_permalink',array($this,'translate_woocommerce_get_page_page_permalink'));

        //translate cart title in thank-you page
        add_filter('woocommerce_order_item_name', array($this,'translate_woocommerce_order_item_name'),10,3);

        //translate product title and permalink during ajax call (aws-search)
        if ( isset( $_REQUEST['wc-ajax'] ) ) {
            add_filter('woocommerce_product_title', array($this, 'translate_woocommerce_product_title'), 10, 2);
        }
        //translate product title for $product->get_title()
        add_filter('woocommerce_product_title', array($this, 'translate_wc_product_title'), 10, 2);

        //translate product name for the widget  (For products title is the product name )
        add_filter('woocommerce_product_get_name', array($this, 'translate_wc_product_title'), 10, 2);

        //translate the endpoint url use for lost password
        add_filter('woocommerce_get_endpoint_url',array($this,'translate_woocommerce_get_endpoint_url'), 10, 4);

        //change wc_term_and_condition
        remove_action('woocommerce_checkout_terms_and_conditions','wc_terms_and_conditions_page_content',30);
        add_action('woocommerce_checkout_terms_and_conditions',array($this,'translate_woocommerce_checkout_terms_and_conditions'),30);

        // Fix the dashboard "My Account" active class:
        add_filter('woocommerce_account_menu_item_classes', array($this,'translate_woocommerce_account_menu_item_classes'),10,2);

    }

	/** Display the translated attribute label
	 *
	 * @since 1.2.1
	 */
	public function translate_wc_attribute_label( $label, $name, $product ) {
		//TODO put this in the constructor
		$falang_wc_options = get_option('falang_wc_attributes');

		//old version send name without pa_ key stored without pa_ in falang_wc_attributes
		if (strpos($name, 'pa_') === 0){
			$name = str_replace('pa_','',$name);
		}

		$key = $name.'_label_'.Falang()->get_current_language()->locale;
		if (isset( $falang_wc_options[$key])){
			$translated_label = $falang_wc_options[$key];
		}

		//return orginal or translated
		if (!empty($translated_label)){
			return $translated_label;
		} else {
			return $label;
		}

	}

    /**
     * Display the wc short_description excerpt
     *
     * @since 1.2.2
     * @update 1.3.26 remove the is_product test (flatstone quickview don't work ajax call)
     * @update 1.3.27 add term test , category description use the same filter
     * @update 1.4.7 Fix warning if $Post->ID is null
     *
     */
    public function translate_wc_post_excerpt( $post_excerpt) {
        global $post;

        // $post peut être null hors boucle (REST, AJAX, hooks précoces...)
        if ( ! $post instanceof \WP_Post ) {
            return $post_excerpt;
        }

        $term = get_queried_object();
        if ( isset( $term->taxonomy ) && 'product_cat' === $term->taxonomy ) {
            return $post_excerpt;
        }

        $falang_post = new \Falang\Core\Post($post->ID);

        // need to check empty in other can be displayed several times
        if ( ! empty( $post_excerpt )
            && ! Falang()->is_default()
            && $falang_post->is_post_type_translatable( $post->post_type )
        ) {
            $post_excerpt = $falang_post->translate_post_field(
                $post,
                'post_excerpt',
                Falang()->get_current_language(),
                $post_excerpt
            );
        }
        return $post_excerpt;
    }

    /**
     * Display the wc variation description
     *
     * @since 1.3.2
     * @since 1.3.15 clean method
     */
    public function translate_variation_descriptions( $data, $product, $variation ) {
        if (!Falang()->is_default()) {
            $data['variation_description'] = !empty($variation->get_description())?$variation->get_description():$data['variation_description'];
        }
        return $data;
    }

    /**
     * Translate the product title in the cart
     *
     * @since 1.3.15
     */
    public function translate_cart_item_name( $product_get_name, $cart_item, $cart_item_key ) {
        if (!Falang()->is_default()) {
            $falang_post = new \Falang\Core\Post($cart_item['product_id']);
            $post = get_post($cart_item['product_id']);
            $translate = $falang_post->translate_post_field($post, 'post_title', Falang()->get_current_language(), $post->post_title);
            return str_replace($post->post_title, $translate, $product_get_name);
        }
        return $product_get_name;
    }

    /**
     * Translate the permalink when update cart quantity
     * necessary becasue the get_home_url don't have the language code
     * filter not translate_home_url not apply
     *
     * @since 1.3.15
     * @since 1.3.24 change method name (use for cart and checkout page)
     *               copy this function to Filter/Admin ajax use admin not front hook
     *               remove test on cart-update
     * @since 1.3.25 sometimes get_home_url as the slug
     */
    public function translate_woocommerce_get_page_page_permalink($permalink){
        if (!Falang()->is_default()) {
            if (get_option('permalink_structure')) {
                $home = get_home_url();
                $lang = '/' . Falang()->get_current_language()->slug .'/';
                if (strpos($home,$lang) === false){
                    $home = get_home_url() . '/' . Falang()->get_current_language()->slug;
                    $permalink = str_replace(home_url(), $home, $permalink);
                }
            } else {
                $permalink = add_query_arg(array('lang' => Falang()->get_current_language()->slug), $permalink);
            }
        }
        return $permalink;
    }

    /**
     * Translate the product title in the order details-item use in thank-you page
     *
     * @since 1.3.15
     */
    public function translate_woocommerce_order_item_name( $item_name, $item, $is_visible){
        if (!Falang()->is_default()) {
            $falang_post = new \Falang\Core\Post($item['product_id']);
            $post = get_post($item['product_id']);
            $translate = $falang_post->translate_post_field($post, 'post_title', Falang()->get_current_language(), $post->post_title);
            return str_replace($post->post_title, $translate, $item_name);
        }
        return $item_name;
    }

    /**
     * Translate the product title for aws_title_search_result
     * only use on Ajax call
     *
     * @since 1.3.19
     */
    public function translate_woocommerce_product_title( $title, $product){
        $lang = isset( $_REQUEST['lang'] ) ? sanitize_text_field( $_REQUEST['lang'] ) : '';
        $default = Falang()->is_default();
        if ($lang){
            if (!Falang()->is_default()) {
                $language = Falang()->get_model()->get_language_by_slug($lang);
                if ($language){
                    $falang_post = new \Falang\Core\Post($product->get_id());
                    $post = get_post($product->get_id());
                    $title = $falang_post->translate_post_field($post, 'post_title', $language);
                }
            }
        }
        return $title;
    }

    /**
     * filter: woocommerce_product_title
     * Translate the product title when $product->get_title() is used.
     * fix for mymedi theme but used in other theme
     *
     * @since 1.3.28
     * @since 1.3.30 fix notice and use the same way with translate_woocommerce_product_title
     */
    public function translate_wc_product_title($title, $product){
        if (!Falang()->is_default()) {
            $falang_post = new \Falang\Core\Post($product->get_id());
            $post = get_post($product->get_id());
            $translated_product_title = $falang_post->translate_post_field($post, 'post_title', Falang()->get_current_language(), $title);
            return $translated_product_title;

        }
        return $title;
    }

    /**
     * @since 1.3.54
     * @update 1.4.8 security fix: validate _wp_http_referer (open redirect / reset key leak)
     */
    public function translate_woocommerce_get_endpoint_url( $url, $endpoint, $value, $permalink ) {

        if ( 'lost-password' !== $endpoint || empty( $_POST['_wp_http_referer'] ) || ! is_string( $_POST['_wp_http_referer'] ) ) {
            return $url;
        }

        $referer = wp_unslash( $_POST['_wp_http_referer'] );
        $path    = wp_parse_url( $referer, PHP_URL_PATH );
        $query   = wp_parse_url( $referer, PHP_URL_QUERY );

        // Only a root-relative path is accepted: must start with a single "/", no "//" or backslash
        if ( ! is_string( $path ) || '' === $path || '/' !== $path[0]
            || 0 === strpos( $path, '//' ) || false !== strpos( $path, '\\' ) ) {
            return $url;
        }
        // No scheme/host allowed in the referer
        if ( wp_parse_url( $referer, PHP_URL_HOST ) || wp_parse_url( $referer, PHP_URL_SCHEME ) ) {
            return $url;
        }

        // Rebuild with the site's own scheme/host (fix subfolder install too)
        $home      = wp_parse_url( home_url() );
        $candidate = $home['scheme'] . '://' . $home['host']
            . ( isset( $home['port'] ) ? ':' . $home['port'] : '' )
            . $path
            . ( $query ? '?' . $query : '' );

        // Final safety net: host must be allowed, otherwise keep WooCommerce's URL
        $safe = wp_validate_redirect( esc_url_raw( $candidate ), '' );

        return $safe ? $safe : $url;
    }

    /**
     * Translate the in line term and condition page
     * the default code is removed with the remove_action
     * need to be done for the default language too (the action is removed)
     *
     * @since 1.3.62
     */
    function translate_woocommerce_checkout_terms_and_conditions() {
            $terms_page_id = wc_terms_and_conditions_page_id();

            if ( ! $terms_page_id ) {
                return;
            }

            $sanitizer = wc_get_container()->get( HtmlSanitizer::class );
            $page = get_post( $terms_page_id );

            $falang_post = new \Falang\Core\Post($terms_page_id);
            $translated_content = $falang_post->translate_post_field($page, 'post_content', Falang()->get_current_language(), $page->post_content);

            if ( $page && 'publish' === $page->post_status && $page->post_content && ! has_shortcode( $page->post_content, 'woocommerce_checkout' ) ) {
                echo '<div class="woocommerce-terms-and-conditions" style="display: none; max-height: 200px; overflow: auto;">' . wc_format_content( $sanitizer->styled_post_content($translated_content) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            }

    }

    /**
     * Fix the dashboard "My Account" active class:
     * Setting the current flag on the Dashboard page expects wp->query_vars to be empty or to contain a page key.
     * The page key is NOT present when Falang is activated.
     *
     * @since 1.3.67
     */

    public function translate_woocommerce_account_menu_item_classes($classes, $endpoint){
        global $post, $wp;

        if (
            'dashboard' === $endpoint &&
            ( isset( $post ) && wc_get_page_id( 'myaccount' ) === (int) $post->ID ) &&
            ( isset( $wp->query_vars['pagename'] ) && $post->post_name === $wp->query_vars['pagename'] ) &&
            2 === count( $wp->query_vars )
        ) {
            $classes[] = 'is-active';
        }

        return $classes;
    }

}