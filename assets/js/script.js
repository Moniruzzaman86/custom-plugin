jQuery(document).ready(function ($) {


    $('button.single_add_to_cart_button').attr('disabled', true);

    // Function to calculate the total price
    function calculateTotalPrice() {

        var woo_currency = single_product_dimension.currency_symbol;


        var width = parseFloat($('#product_width').val());
        var height = parseFloat($('#product_height').val());
        var length = parseFloat($('#product_length').val());



        var plate_count = parseInt(Math.ceil(width / length)) || 1;

        var pricePerM2 = parseFloat($('#price_per_m2').val());

        var price_0_30m2 = parseFloat($('#price_0_30m2').val()) || 0;
        var price_31_50m2 = parseFloat($('#price_31_50m2').val()) || 0;
        var price_51_200m2 = parseFloat($('#price_51_200m2').val()) || 0;
        var price_201_500m2 = parseFloat($('#price_201_500m2').val()) || 0;

        $('.total-plate-count').text('Gesamtplatte: ' + plate_count);
    

        if (isNaN(width) || isNaN(height) || isNaN(length) || isNaN(pricePerM2)) {
            $('button.single_add_to_cart_button').attr('disabled', true);
            return;
        }


        $('button.single_add_to_cart_button').attr('disabled', false);

        var totalMeterSq = width * height * length;

        $('.total-square-feet').text('Total Size:' + totalMeterSq + 'm2 (Gesamtplatte)');
        if (totalMeterSq > 0 && totalMeterSq <= 30) {
            pricePerM2 = (pricePerM2 - price_0_30m2);
        } else if (totalMeterSq > 30 && totalMeterSq <= 50) {
            pricePerM2 = (pricePerM2 - price_31_50m2) ;
        } else if (totalMeterSq > 50 && totalMeterSq <= 200) {
            pricePerM2 = (pricePerM2 - price_51_200m2) ;
        } else if (totalMeterSq > 200 && totalMeterSq <= 500) {
            pricePerM2 = (pricePerM2 - price_201_500m2) ;
        }

        

        // console.log(pricePerM2);


        var totalPrice = (totalMeterSq * pricePerM2);
        // var perPlatePrice = totalPrice / pricePerM2;


        $('#per_m2_price').val(pricePerM2.toFixed(2));
        $('#total_plate').val(plate_count);
        $('#display-per-plate-price-val').text('Preis pro Quadratmeter: ' + woo_currency + pricePerM2.toFixed(2));
        $('#display-price-val').text('Total Price: ' + woo_currency + totalPrice.toFixed(2));
        $('#total_price').val(totalPrice.toFixed(2));
        $('.single_add_to_cart_button').attr('data-custom-total-price', totalPrice.toFixed(2));
        $('.single_add_to_cart_button').data('custom-total-price', totalPrice.toFixed(2)); // ensure data attribute is set
    }

    // Event listeners for width and height inputs
    $('#product_width, #product_height').on('input', function () {
        calculateTotalPrice();
    });



    // Function to calculate the total price
    function calculateVariableTotalPrice() {
        var width = parseFloat($('#variation_width').val());
        var height = parseFloat($('#variation_height').val());
        var length = parseFloat($('#variation_length').val());
        var plate_count = parseInt(Math.ceil(width / length)) || 1;

        var pricePerM2 = parseFloat($('#variation_price_per_m2').val());


        var price_0_30m2 = parseFloat($('#price_0_30m2').val()) || 0;
        var price_31_50m2 = parseFloat($('#price_31_50m2').val()) || 0;
        var price_51_200m2 = parseFloat($('#price_51_200m2').val()) || 0;
        var price_201_500m2 = parseFloat($('#price_201_500m2').val()) || 0;

        $('.total-plate-count').text('Gesamtplatte: ' + plate_count);

        if (isNaN(width) || isNaN(height) || isNaN(length) || isNaN(pricePerM2)) {
            $('button.single_add_to_cart_button').attr('disabled', true);
            return;
        }

        $('button.single_add_to_cart_button').attr('disabled', false);

        var totalMeterSq = width * height * length;

        $('.total-square-feet').text('Gesamtfläche :' + totalMeterSq.toFixed(2) + 'm2');

        if (totalMeterSq > 0 && totalMeterSq <= 30) {
            pricePerM2 = (pricePerM2 - price_0_30m2) ;
        } else if (totalMeterSq > 30 && totalMeterSq <= 50) {
            pricePerM2 = (pricePerM2 - price_31_50m2) ;
        } else if (totalMeterSq > 50 && totalMeterSq <= 200) {
            pricePerM2 = (pricePerM2 - price_51_200m2);
        } else if (totalMeterSq > 200 && totalMeterSq <= 500) {
            pricePerM2 = (pricePerM2 - price_201_500m2);
        }

        var totalPrice = (totalMeterSq * pricePerM2);
      
        

        $('#var_price_per_m2').val(plate_count); // plate
        $('#per_m2_price').val( pricePerM2);
        $('#display-per-plate-price-val').text('Preis pro Quadratmeter: ' +  single_product_dimension.currency_symbol + pricePerM2.toFixed(2));
        $('#total_price').text('Gesamtpreis: ' + single_product_dimension.currency_symbol + totalPrice.toFixed(2));
        $('.single_add_to_cart_button').attr('data-custom-total-price', totalPrice.toFixed(2));
        $('.single_add_to_cart_button').data('custom-total-price', totalPrice.toFixed(1)); // ensure data attribute is set
        $('#custom_total_price').val(totalPrice.toFixed(2)); // ensure data attribute is set
    }

    // Event listeners for width and height inputs
    $('#variation_width, #variation_height').on('input', function () {
        var width = $('#variation_width').val();
        var height = $('#variation_height').val();

        // console.log(width);
        if (width || height) {
      
            calculateVariableTotalPrice();
        }
    });

    // Update custom fields on variation change
    $('form.variations_form').on('show_variation', function (event, variation) {

        $('#variation_width').val('');
        $('#variation_height').val('');
        // console.log(variation);

        var length = variation._product_length;
        var pricePerM2 = variation._price_per_m2;


        $('#variation_length').val(length);
        $('#variation_price_per_m2').val(pricePerM2);

        $('#price_0_30m2').val(variation._price_0_30m2);
        $('#price_31_50m2').val(variation._price_31_50m2);
        $('#price_51_200m2').val(variation._price_51_200m2);
        $('#price_201_500m2').val(variation._price_201_500m2);


        $('.variation-custom-fields').show();

        calculateVariableTotalPrice();
    });

    // Hide custom fields when no variation is selected
    $('form.variations_form').on('hide_variation', function () {
        $('.variation-custom-fields').hide();
        $('#total_price').text('');
    });




});


