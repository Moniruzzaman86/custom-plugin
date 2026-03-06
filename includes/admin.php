<?php





add_action('admin_enqueue_scripts', 'lswd_custom_register_and_enqueue_assets');

function lswd_custom_register_and_enqueue_assets()
{

        wp_enqueue_style('select2-css-min', SPDP_PLUGINS_DIR_URL . 'assets/css/select2.min.css');
        wp_enqueue_style('style-css', SPDP_PLUGINS_DIR_URL . 'assets/css/admin-style.css');

        wp_enqueue_script('select2-min-js', SPDP_PLUGINS_DIR_URL . 'assets/js/select2.min.js', array('jquery'), '1.0.0', true);
        wp_enqueue_script('admin-script-js', SPDP_PLUGINS_DIR_URL . 'assets/js/admin-script.js', array('jquery'), '1.0.0', true);
    
}




// Add a custom dashboard page to the admin menu
function single_product_dimensional_menu_page()
{
    add_menu_page(
        'Single Product Dimensional Dashboard',
        'Single Product Dimensional Dashboard',
        'manage_options',
        'single_product_dimensional_dashboard_page',
        'render_single_product_dimensional_dashboard_page'
    );
}
add_action('admin_menu', 'single_product_dimensional_menu_page');

// Render the custom dashboard page
function render_single_product_dimensional_dashboard_page() {
    // Save the selected categories if the form is submitted
    if (isset($_POST['selected_categories'])) {
        $selected_categories = array_map('sanitize_text_field', $_POST['selected_categories']);
        update_option('custom_selected_categories', $selected_categories);
        echo '<div class="updated"><p>Categories saved successfully!</p></div>';
    }

    // Retrieve all WooCommerce product categories
    $product_categories = get_terms(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
    ));

    // Retrieve the saved selected categories from the database
    $saved_categories = get_option('custom_selected_categories', []);

    ?>
    <div class="wrap">
        <h2>Custom Dashboard</h2>
        <form method="POST">
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Skip Categories </th>
                    <td>
                        <select name="selected_categories[]" class="select2" multiple="multiple" style="width: 100%;">
                            <?php foreach ($product_categories as $category) : ?>
                                <option value="<?php echo esc_attr($category->term_id); ?>" 
                                    <?php echo in_array($category->term_id, $saved_categories) ? 'selected' : ''; ?>>
                                    <?php echo esc_html($category->name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
            </table>
            <?php submit_button('Save Selected Categories'); ?>
        </form>

     
    </div>
    <?php
}


// Add custom fields to the product data tab for simple products
function add_custom_product_fields()
{
    global $post;
    $product = wc_get_product($post->ID);

    if ($product->is_type('simple')) {
        echo '<div class="options_group">';

        // Length Field
        woocommerce_wp_text_input(
            array(
                'id' => '_product_length',
                'label' => __('Length', 'woocommerce'),
                'placeholder' => 'Enter length',
                'desc_tip' => 'true',
                'description' => __('Enter the product length in meters.', 'woocommerce'),
                'type' => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );

        // Per Square Meter Price Field
        woocommerce_wp_text_input(
            array(
                'id' => '_price_per_m2',
                'label' => __('Price per Square Meter', 'woocommerce'),
                'placeholder' => 'Enter price per square meter',
                'desc_tip' => 'true',
                'description' => __('Enter the price per square meter.', 'woocommerce'),
                'type' => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );

        // 0 - 30m2 Price Field
        woocommerce_wp_text_input(
            array(
                'id' => '_price_0_30m2',
                'label' => __('0 - 30m2 Price', 'woocommerce'),
                'placeholder' => 'Enter price 0 - 30m2',
                'desc_tip' => 'true',
                'description' => __('Enter the price 0 - 30m2.', 'woocommerce'),
                'type' => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );

        // 31 - 50m2 Price Field
        woocommerce_wp_text_input(
            array(
                'id' => '_price_31_50m2',
                'label' => __('31 - 50m2 Price', 'woocommerce'),
                'placeholder' => 'Enter price 31 - 50m2',
                'desc_tip' => 'true',
                'description' => __('Enter the price 31 - 50m2.', 'woocommerce'),
                'type' => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );

        // 51 - 200m2 Price Field
        woocommerce_wp_text_input(
            array(
                'id' => '_price_51_200m2',
                'label' => __('51 - 200m2 Price', 'woocommerce'),
                'placeholder' => 'Enter price 51 - 200m2',
                'desc_tip' => 'true',
                'description' => __('Enter the price 51 - 200m2.', 'woocommerce'),
                'type' => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );

        // 201 - 500m2 Price Field
        woocommerce_wp_text_input(
            array(
                'id' => '_price_201_500m2',
                'label' => __('201 - 500m2 Price', 'woocommerce'),
                'placeholder' => 'Enter price 201 - 500m2',
                'desc_tip' => 'true',
                'description' => __('Enter the price 201 - 500m2.', 'woocommerce'),
                'type' => 'number',
                'custom_attributes' => array(
                    'step' => 'any',
                    'min' => '0'
                )
            )
        );

        echo '</div>';
    }
}

add_action('woocommerce_product_options_general_product_data', 'add_custom_product_fields');

// Save custom fields values only for simple products
function save_custom_product_fields($post_id)
{
    $product = wc_get_product($post_id);

    if ($product->is_type('simple')) {
        // Save Length
        $product_length = isset($_POST['_product_length']) ? sanitize_text_field($_POST['_product_length']) : '0';
        update_post_meta($post_id, '_product_length', $product_length);

        // Save Price per Square Meter
        $price_per_m2 = isset($_POST['_price_per_m2']) ? sanitize_text_field($_POST['_price_per_m2']) : '0';
        update_post_meta($post_id, '_price_per_m2', $price_per_m2);

        // Save 0 - 30m2 Price
        $price_0_30m2 = isset($_POST['_price_0_30m2']) ? sanitize_text_field($_POST['_price_0_30m2']) : '0';
        update_post_meta($post_id, '_price_0_30m2', $price_0_30m2);

        // Save 31 - 50m2 Price
        $price_31_50m2 = isset($_POST['_price_31_50m2']) ? sanitize_text_field($_POST['_price_31_50m2']) : '0';
        update_post_meta($post_id, '_price_31_50m2', $price_31_50m2);

        // Save 51 - 200m2 Price
        $price_51_200m2 = isset($_POST['_price_51_200m2']) ? sanitize_text_field($_POST['_price_51_200m2']) : '0';
        update_post_meta($post_id, '_price_51_200m2', $price_51_200m2);

        // Save 201 - 500m2 Price
        $price_201_500m2 = isset($_POST['_price_201_500m2']) ? sanitize_text_field($_POST['_price_201_500m2']) : '0';
        update_post_meta($post_id, '_price_201_500m2', $price_201_500m2);
    }
}
add_action('woocommerce_process_product_meta', 'save_custom_product_fields');



// Variations

// Add custom fields to variations
function add_custom_fields_to_variations($loop, $variation_data, $variation)
{
    // Length Field
    woocommerce_wp_text_input(
        array(
            'id' => '_product_length[' . $variation->ID . ']',
            'label' => __('Length', 'woocommerce'),
            'placeholder' => 'Enter length',
            'desc_tip' => 'true',
            'description' => __('Enter the product length in meters.', 'woocommerce'),
            'type' => 'number',
            'value' => get_post_meta($variation->ID, '_product_length', true),
            'custom_attributes' => array(
                'step' => 'any',
                'min' => '0'
            )
        )
    );

    // Per Square Meter Price Field
    woocommerce_wp_text_input(
        array(
            'id' => '_price_per_m2[' . $variation->ID . ']',
            'label' => __('Price per Square Meter', 'woocommerce'),
            'placeholder' => 'Enter price per square meter',
            'desc_tip' => 'true',
            'description' => __('Enter the price per square meter.', 'woocommerce'),
            'type' => 'number',
            'value' => get_post_meta($variation->ID, '_price_per_m2', true),
            'custom_attributes' => array(
                'step' => 'any',
                'min' => '0'
            )
        )
    );

    // 0 - 30m2 Price Field
    woocommerce_wp_text_input(
        array(
            'id' => '_price_0_30m2[' . $variation->ID . ']',
            'label' => __('0 - 30m2 Price', 'woocommerce'),
            'placeholder' => 'Enter price 0 - 30m2',
            'desc_tip' => 'true',
            'description' => __('Enter the price 0 - 30m2.', 'woocommerce'),
            'type' => 'number',
            'value' => get_post_meta($variation->ID, '_price_0_30m2', true),
            'custom_attributes' => array(
                'step' => 'any',
                'min' => '0'
            )
        )
    );

    // 31 - 50m2 Price Field
    woocommerce_wp_text_input(
        array(
            'id' => '_price_31_50m2[' . $variation->ID . ']',
            'label' => __('31 - 50m2 Price', 'woocommerce'),
            'placeholder' => 'Enter price 31 - 50m2',
            'desc_tip' => 'true',
            'description' => __('Enter the price 31 - 50m2.', 'woocommerce'),
            'type' => 'number',
            'value' => get_post_meta($variation->ID, '_price_31_50m2', true),
            'custom_attributes' => array(
                'step' => 'any',
                'min' => '0'
            )
        )
    );

    // 51 - 200m2 Price Field
    woocommerce_wp_text_input(
        array(
            'id' => '_price_51_200m2[' . $variation->ID . ']',
            'label' => __('51 - 200m2 Price', 'woocommerce'),
            'placeholder' => 'Enter price 51 - 200m2',
            'desc_tip' => 'true',
            'description' => __('Enter the price 51 - 200m2.', 'woocommerce'),
            'type' => 'number',
            'value' => get_post_meta($variation->ID, '_price_51_200m2', true),
            'custom_attributes' => array(
                'step' => 'any',
                'min' => '0'
            )
        )
    );

    // 201 - 500m2 Price Field
    woocommerce_wp_text_input(
        array(
            'id' => '_price_201_500m2[' . $variation->ID . ']',
            'label' => __('201 - 500m2 Price', 'woocommerce'),
            'placeholder' => 'Enter price 201 - 500m2',
            'desc_tip' => 'true',
            'description' => __('Enter the price 201 - 500m2.', 'woocommerce'),
            'type' => 'number',
            'value' => get_post_meta($variation->ID, '_price_201_500m2', true),
            'custom_attributes' => array(
                'step' => 'any',
                'min' => '0'
            )
        )
    );
}
add_action('woocommerce_variation_options_pricing', 'add_custom_fields_to_variations', 10, 3);

// Save custom fields for variations
function save_custom_fields_for_variations($variation_id)
{
    // Save Length
    $product_length = isset($_POST['_product_length'][$variation_id]) ? sanitize_text_field($_POST['_product_length'][$variation_id]) : '';
    update_post_meta($variation_id, '_product_length', $product_length);

    // Save Price per Square Meter
    $price_per_m2 = isset($_POST['_price_per_m2'][$variation_id]) ? sanitize_text_field($_POST['_price_per_m2'][$variation_id]) : '';
    update_post_meta($variation_id, '_price_per_m2', $price_per_m2);

    // Save 0 - 30m2 Price
    $price_0_30m2 = isset($_POST['_price_0_30m2'][$variation_id]) ? sanitize_text_field($_POST['_price_0_30m2'][$variation_id]) : '';
    update_post_meta($variation_id, '_price_0_30m2', $price_0_30m2);

    // Save 31 - 50m2 Price
    $price_31_50m2 = isset($_POST['_price_31_50m2'][$variation_id]) ? sanitize_text_field($_POST['_price_31_50m2'][$variation_id]) : '';
    update_post_meta($variation_id, '_price_31_50m2', $price_31_50m2);

    // Save 51 - 200m2 Price
    $price_51_200m2 = isset($_POST['_price_51_200m2'][$variation_id]) ? sanitize_text_field($_POST['_price_51_200m2'][$variation_id]) : '';
    update_post_meta($variation_id, '_price_51_200m2', $price_51_200m2);

    // Save 201 - 500m2 Price
    $price_201_500m2 = isset($_POST['_price_201_500m2'][$variation_id]) ? sanitize_text_field($_POST['_price_201_500m2'][$variation_id]) : '';
    update_post_meta($variation_id, '_price_201_500m2', $price_201_500m2);
}
add_action('woocommerce_save_product_variation', 'save_custom_fields_for_variations', 10, 2);



// Add JavaScript to dynamically show/hide custom fields
function custom_product_fields_js()
{
?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('#product-type').change(function() {


                if ($(this).val() === 'simple') {
                    $('.general_tab').show();
                    $('#general_product_data').show();
                } else if ($(this).val() == 'variable') {
                    $('.general_tab').hide();
                    $('#general_product_data').hide();
                    $('#inventory_product_data').show();
                    $('.general_tab').removeClass('active');
                    $('.inventory_tab').addClass('active');
                }
            }).change();
        });
    </script>
<?php
}
add_action('admin_footer', 'custom_product_fields_js');


add_action('add_meta_boxes', 'custom_size_chart_metabox');
function custom_size_chart_metabox()
{
    add_meta_box(
        'custom_size_chart',
        __('Custom Size Chart', 'woocommerce'),
        'custom_size_chart_metabox_callback',
        'product',
        'side',
        'low'
    );
}



function custom_size_chart_metabox_callback($post)
{
    wp_nonce_field('custom_size_chart_nonce', 'custom_size_chart_nonce');

    $image_id = get_post_meta($post->ID, '_custom_size_chart_id', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';

?>
    <div id="custom_size_chart_wrapper">
        <img id="custom_size_chart_preview" src="<?php echo esc_url($image_url); ?>" style="max-width:100%;" />
        <input type="hidden" id="custom_size_charts" name="custom_size_chart" value="<?php echo esc_attr($image_id); ?>" />
        <button type="button" class="upload_image_button button"><?php _e('Upload Image', 'woocommerce'); ?></button>
        <button type="button" class="remove_image_button button"><?php _e('Remove Image', 'woocommerce'); ?></button>
    </div>
    <script>
        jQuery(document).ready(function($) {
            var frame;
            $('#custom_size_chart_wrapper').on('click', '.upload_image_button', function(event) {
                event.preventDefault();
                if (frame) {
                    frame.open();
                    return;
                }
                frame = wp.media({
                    title: '<?php _e('Select or Upload an Image', 'woocommerce'); ?>',
                    button: {
                        text: '<?php _e('Use this image', 'woocommerce'); ?>'
                    },
                    multiple: false
                });
                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#custom_size_charts').val(attachment.id);
                    $('#custom_size_chart_preview').attr('src', attachment.url);
                });
                frame.open();
            });
            $('#custom_size_chart_wrapper').on('click', '.remove_image_button', function(event) {
                event.preventDefault();
                $('#custom_size_charts').val('');
                $('#custom_size_chart_preview').attr('src', '');
            });
        });
    </script>
<?php
}


add_action('save_post', 'save_custom_size_chart');
function save_custom_size_chart($post_id) {
    // Check if our nonce is set.
    if (!isset($_POST['custom_size_chart_nonce'])) {
        return;
    }

    // Verify that the nonce is valid.
    if (!wp_verify_nonce($_POST['custom_size_chart_nonce'], 'custom_size_chart_nonce')) {
        return;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check the user's permissions.
    if (isset($_POST['post_type']) && 'page' === $_POST['post_type']) {
        if (!current_user_can('edit_page', $post_id)) {
            return;
        }
    } else {
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
    }

    if (isset($_POST['custom_size_chart'])) {
        update_post_meta($post_id, '_custom_size_chart_id', sanitize_text_field($_POST['custom_size_chart']));
    } else {
        delete_post_meta($post_id, '_custom_size_chart_id');
    }
}
