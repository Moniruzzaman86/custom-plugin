<?php



function display_custom_fields_on_product_page()
{
    global $product;

    // Get the saved categories from the option
    $saved_categories = get_option('custom_selected_categories', []);

    // Get the product's categories
    $product_categories = wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'ids'));

    // Check if the product belongs to one of the saved categories
    if (array_intersect($saved_categories, $product_categories)) {

?>

        <style>
            .cart .quantity {
                display: block !important;
            }
        </style>

    <?php
        // If a match is found, do not display the custom fields
        return;
    }

    if ($product->is_type('simple')) {

        // Get Length and Price per Square Meter from product meta
        $product_length = get_post_meta($product->get_id(), '_product_length', true);
        $price_per_m2 = get_post_meta($product->get_id(), '_price_per_m2', true);
        $price_0_30m2 = get_post_meta($product->get_id(), '_price_0_30m2', true);
        $price_31_50m2 = get_post_meta($product->get_id(), '_price_31_50m2', true);
        $price_51_200m2 = get_post_meta($product->get_id(), '_price_51_200m2', true);
        $price_201_500m2 = get_post_meta($product->get_id(), '_price_201_500m2', true);

        echo '<div class="product-custom-fields">';

        // Width Field
        echo '<p class="form-row form-row-wide">';
        echo '<label for="product_width">' . __('Dachbreite (in Meter)', 'woocommerce') . '</label>';
        echo '<input type="number" class="input-text" name="product_width" id="product_width" step="any" min="0" placeholder="Breite eingeben">';
        echo '</p>';

        // Height Field
        echo '<p class="form-row form-row-wide">';
        echo '<label for="product_height">' . __('Dachlänge (in Meter)', 'woocommerce') . '</label>';
        echo '<input type="number" class="input-text" name="product_height" id="product_height" step="any" min="0" placeholder="Höhe eingeben">';
        echo '</p>';

        // Length Field (Disabled)
        echo '<p class="form-row form-row-wide">';
        echo '<label for="product_length">' . __('Plattenbreite (in Meter)', 'woocommerce') . '</label>';
        echo '<input type="number" class="input-text" name="product_length" id="product_length" step="any" min="0" value="' . esc_attr($product_length) . '" disabled>';
        echo '</p>';



        // Hidden fields to store price per square meter and other price ranges
        echo '<input type="hidden" id="price_per_m2" value="' . esc_attr($price_per_m2) . '">';
        echo '<input type="hidden" id="price_0_30m2" value="' . esc_attr($price_0_30m2) . '">';
        echo '<input type="hidden" id="price_31_50m2" value="' . esc_attr($price_31_50m2) . '">';
        echo '<input type="hidden" id="price_51_200m2" value="' . esc_attr($price_51_200m2) . '">';
        echo '<input type="hidden" id="price_201_500m2" value="' . esc_attr($price_201_500m2) . '">';

        // Total Price Field (Read Only)
        echo '<p class="form-row form-row-wide">';
        echo '<input type="hidden" class="input-text" name="total_plate" id="total_plate" step="any" min="0" readonly>';
        echo '<input type="hidden" class="input-text" name="per_m2_price" id="per_m2_price" step="any" min="0" readonly>';
        echo '<input type="hidden" class="input-text" name="total_price" id="total_price" step="any" min="0" readonly>';
        echo '<h4 class="total-plate-count"> </h4>';
        echo '<h4 class="total-square-feet"> </h4>';
        echo '<h4 id="display-per-plate-price-val"> </h4>';
        echo '<h4 id="display-price-val"> </h4>';
        echo '</p>';

        echo '</div>';
    }
}

add_action('woocommerce_before_add_to_cart_button', 'display_custom_fields_on_product_page');


// Save custom fields to cart item and override product price
function save_custom_fields_to_cart_item($cart_item_data, $product_id)
{
    if (isset($_POST['product_width'])) {
        $cart_item_data['product_width'] = sanitize_text_field($_POST['product_width']);
    }

    if (isset($_POST['product_height'])) {
        $cart_item_data['product_height'] = sanitize_text_field($_POST['product_height']);
    }

    if (isset($_POST['product_length'])) {
        $cart_item_data['product_length'] = sanitize_text_field($_POST['product_length']);
    }

    if (isset($_POST['custom_total_price'])) {
        $cart_item_data['custom_total_price'] = sanitize_text_field($_POST['custom_total_price']);
    }


    if (isset($_POST['per_m2_price'])) {
        $cart_item_data['per_m2_price'] = sanitize_text_field($_POST['per_m2_price']);
    }

    if (isset($_POST['total_plate'])) {
        $cart_item_data['total_plate'] = sanitize_text_field($_POST['total_plate']);
    }

    if (isset($_POST['var_price_per_m2'])) {
        $cart_item_data['var_price_per_m2'] = sanitize_text_field($_POST['var_price_per_m2']);
    }



    // Generate a unique key to prevent merging of cart items
    $cart_item_data['unique_key'] = md5(microtime() . rand());

    return $cart_item_data;
}
add_filter('woocommerce_add_cart_item_data', 'save_custom_fields_to_cart_item', 10, 2);

// Override the cart item price with the calculated price
function override_cart_item_price($cart_object)
{
    foreach ($cart_object->get_cart() as $cart_item_key => $cart_item) {
        if (isset($cart_item['custom_total_price'])) {
            $cart_item['data']->set_price($cart_item['custom_total_price']);
        }
    }
}
add_action('woocommerce_before_calculate_totals', 'override_cart_item_price', 10, 1);

// Display custom fields in cart
function display_custom_fields_in_cart($item_data, $cart_item)
{
    if (isset($cart_item['product_width'])) {
        $item_data[] = array(
            'key'     => __('Width', 'woocommerce'),
            'value'   => wc_clean($cart_item['product_width']) . ' meters',
        );
    }

    if (isset($cart_item['product_height'])) {
        $item_data[] = array(
            'key'     => __('Height', 'woocommerce'),
            'value'   => wc_clean($cart_item['product_height']) . ' meters',
        );
    }




    if (isset($cart_item['variation_width'])) {
        $item_data[] = array(
            'key'     => __('Width', 'woocommerce'),
            'value'   => wc_clean($cart_item['variation_width']) . ' meters',
        );
    }

    if (isset($cart_item['variation_height'])) {
        $item_data[] = array(
            'key'     => __('Height', 'woocommerce'),
            'value'   => wc_clean($cart_item['variation_height']) . ' meters',
        );
    }

    if (isset($cart_item['total_plate'])) {
        $item_data[] = array(
            'key'     => __('Total Plate', 'woocommerce'),
            'value'   => wc_clean($cart_item['total_plate']),
        );
    }
    if (isset($cart_item['var_price_per_m2'])) {
        $item_data[] = array(
            'key'     => __('Total Plates', 'woocommerce'),
            'value'   => wc_clean($cart_item['var_price_per_m2']),
        );
    }

    if (isset($cart_item['per_m2_price'])) {
        $item_data[] = array(
            'key'     => __('Per Sq Meter Price', 'woocommerce'),
            'value'   => get_woocommerce_currency_symbol() . wc_clean($cart_item['per_m2_price']),
        );
    }
    // if (isset($cart_item['custom_total_price'])) {
    //     $item_data[] = array(
    //         'key'     => __('Total Price', 'woocommerce'),
    //         'value'   => wc_price($cart_item['custom_total_price']),
    //     );
    // }

    return $item_data;
}
add_filter('woocommerce_get_item_data', 'display_custom_fields_in_cart', 10, 2);

// Save custom fields to order
function save_custom_fields_to_order($item, $cart_item_key, $values, $order)
{
    if (isset($values['product_width'])) {
        $item->add_meta_data(__('Width', 'woocommerce'), $values['product_width'], true);
    }

    if (isset($values['product_height'])) {
        $item->add_meta_data(__('Height', 'woocommerce'), $values['product_height'], true);
    }

    if (isset($values['product_length'])) {
        $item->add_meta_data(__('Length', 'woocommerce'), $values['product_length'], true);
    }

    if (isset($values['custom_total_price'])) {
        $item->add_meta_data(__('Total Price', 'woocommerce'), $values['custom_total_price'], true);
    }
}
add_action('woocommerce_checkout_create_order_line_item', 'save_custom_fields_to_order', 10, 4);


// Display custom fields on single product page for variable products
function display_custom_fields_on_variation_change()
{
    global $product;

    // Get the saved categories from the option
    $saved_categories = get_option('custom_selected_categories', []);

    // Get the product's categories
    $product_categories = wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'ids'));

    // Check if the product belongs to one of the saved categories
    if (array_intersect($saved_categories, $product_categories)) {
        // If a match is found, do not display the custom fields
        return;
    }


    if ($product->is_type('variable')) {
        echo '<div class="variation-custom-fields" style="display:none;">';

        // Width Field
        echo '<p class="form-row form-row-wide">';
        echo '<label for="variation_width">' . __('Dachbreite (in Metern)', 'woocommerce') . '</label>';
        echo '<input type="number" class="input-text" name="variation_width" id="variation_width" step="any" min="0" placeholder="Breite eingeben">';
        echo '</p>';

        // Height Field
        echo '<p class="form-row form-row-wide">';
        echo '<label for="variation_height">' . __('Dachlänge (in Metern)', 'woocommerce') . '</label>';
        echo '<input type="number" class="input-text" name="variation_height" id="variation_height" step="any" min="0" placeholder="Höhe eingeben">';
        echo '</p>';

        // Length Field (Read Only)
        echo '<p class="form-row form-row-wide">';
        echo '<label for="variation_length">' . __('Plattenbreite (in Meter)', 'woocommerce') . '</label>';
        echo '<input type="number" class="input-text" name="variation_length" id="variation_length" step="any" min="0" value="" readonly>';
        echo '</p>';

        // Hidden fields to store custom prices
        echo '<input type="hidden" id="variation_price_per_m2" value="">';
        echo '<input type="hidden" id="price_0_30m2" value="">';
        echo '<input type="hidden" id="price_31_50m2" value="">';
        echo '<input type="hidden" id="price_51_200m2" value="">';
        echo '<input type="hidden" id="price_201_500m2" value="">';
        echo '<input type="hidden" name="custom_total_price" id="custom_total_price" value="">';

        echo '</div>';

        // Placeholder for the total price
        echo '<input type="hidden" class="input-text" name="var_price_per_m2" id="var_price_per_m2" step="any" min="0" readonly>';
        echo '<input type="hidden" class="input-text" name="per_m2_price" id="per_m2_price" step="any" min="0" readonly>';
        echo '<p class="form-row form-row-wide">';
        echo '<h4 class="total-plate-count"> </h4>';
        echo '<h4 class="total-square-feet"> </h4>';
        echo '<h4 id="display-per-plate-price-val"> </h4>';
        echo '<h4 class="" id="total_price"> </h4>';
        echo '</p>';
    }
}
add_action('woocommerce_before_add_to_cart_button', 'display_custom_fields_on_variation_change', 250);

// Add custom fields to variation data
function add_custom_fields_to_variation_data($variation_data, $product, $variation)
{
    // Fetch the custom field values
    $product_length = get_post_meta($variation_data['variation_id'], '_product_length', true);
    $price_per_m2 = get_post_meta($variation_data['variation_id'], '_price_per_m2', true);
    $price_0_30m2 = get_post_meta($variation_data['variation_id'], '_price_0_30m2', true);
    $price_31_50m2 = get_post_meta($variation_data['variation_id'], '_price_31_50m2', true);
    $price_51_200m2 = get_post_meta($variation_data['variation_id'], '_price_51_200m2', true);
    $price_201_500m2 = get_post_meta($variation_data['variation_id'], '_price_201_500m2', true);



    // Add custom fields to variation data
    $variation_data['_product_length'] = $product_length;
    $variation_data['_price_per_m2'] = $price_per_m2;
    $variation_data['_price_0_30m2'] = $price_0_30m2;
    $variation_data['_price_31_50m2'] = $price_31_50m2;
    $variation_data['_price_51_200m2'] = $price_51_200m2;
    $variation_data['_price_201_500m2'] = $price_201_500m2;

    return $variation_data;
}
add_filter('woocommerce_available_variation', 'add_custom_fields_to_variation_data', 10, 3);




// Add custom data to the cart item
add_filter('woocommerce_add_cart_item_data', 'add_custom_price_to_cart_item', 10, 2);
function add_custom_price_to_cart_item($cart_item_data, $product_id)
{
    if (isset($_POST['variation_width'])) {
        $cart_item_data['variation_width'] = sanitize_text_field($_POST['variation_width']);
    }

    if (isset($_POST['variation_height'])) {
        $cart_item_data['variation_height'] = sanitize_text_field($_POST['variation_height']);
    }

    if (isset($_POST['variation_length'])) {
        $cart_item_data['variation_length'] = sanitize_text_field($_POST['variation_length']);
    }

    if (isset($_POST['total_price'])) {
        $cart_item_data['custom_total_price'] = sanitize_text_field($_POST['total_price']);
    }

    // print_r($cart_item_data);
    return $cart_item_data;
}

// Modify the price in the cart
add_action('woocommerce_before_calculate_totals', 'set_custom_price_for_cart_item', 20, 1);
function set_custom_price_for_cart_item($cart)
{
    if (is_admin() && !defined('DOING_AJAX')) return;

    // Iterating through each cart item
    foreach ($cart->get_cart() as $cart_item) {
        if (isset($cart_item['custom_total_price'])) {
            $cart_item['data']->set_price($cart_item['custom_total_price']);
        }
    }
}


add_action('woocommerce_after_add_to_cart_button', 'add_size_chart_button');

function add_size_chart_button()
{
    $product_id = get_the_ID();
    $custom_size_chart_image_id = get_post_meta($product_id, '_custom_size_chart_id', true);
    $size_chart_image_url = wp_get_attachment_url($custom_size_chart_image_id);

    if ($size_chart_image_url) {
        echo '<button type="button" class="button size-chart-button" data-bs-toggle="modal" data-bs-target="#sizeChartModal">Size Chart</button>';

        // Add the Bootstrap modal
        echo '
        <div class="modal fade" id="sizeChartModal" tabindex="-1" aria-labelledby="sizeChartModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="sizeChartModalLabel">Size Chart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <img src="' . esc_url($size_chart_image_url) . '" alt="Size Chart" class="img-fluid">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>';
    }
}
function remove_disabled_add_to_cart_button()
{
    if (is_product()) {
    ?>
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                // Function to update the button state
                function updateAddToCartButton() {
                    // Retrieve product categories assigned to the current product
                    var productCategories = <?php echo json_encode(wp_get_post_terms(get_the_ID(), 'product_cat', array('fields' => 'ids'))); ?>;
                    var savedCategories = <?php echo json_encode(get_option('custom_selected_categories', [])); ?>;

                    console.log('Product Categories:', productCategories);
                    console.log('Saved Categories:', savedCategories);

                    // Convert both arrays to strings to ensure the comparison works
                    productCategories = productCategories.map(String);
                    savedCategories = savedCategories.map(String);

                    // Check if any product category is in the saved categories
                    var isAllowed = !productCategories.some(function(category) {
                        return savedCategories.includes(category);
                    });

                    console.log('Is Allowed:', isAllowed);

                    if (isAllowed) {
                        $('.single_add_to_cart_button').attr('disabled', 'disabled'); // Add the disabled attribute
                        $('.summary.entry-summary .price').addClass('remove-price'); // Add class to show price
                    } else {
                        $('.single_add_to_cart_button').removeAttr('disabled'); // Remove the disabled attribute
                        $('.summary.entry-summary .price').addClass('show-price'); // Add class to show price


                    }


                }

                // Update the button state on page load
                updateAddToCartButton();

                // Update button state when variation changes for variable products
                $(document).on('woocommerce_variation_has_changed', function() {
                    updateAddToCartButton();
                });
            });
        </script>
<?php
    }
}
add_action('wp_footer', 'remove_disabled_add_to_cart_button', 999);
