<?php
defined( 'ABSPATH' ) || exit;

// ════════════════════════════════════════════════════════════
//  CF7 — Server-side custom field validation
// ════════════════════════════════════════════════════════════

// ── fullname / fname / lname: letters + spaces only, 2–50 chars ─
add_filter( 'wpcf7_validate_text',  'baraya_cf7_validate_name_fields', 50, 2 );
add_filter( 'wpcf7_validate_text*', 'baraya_cf7_validate_name_fields', 50, 2 );

function baraya_cf7_validate_name_fields( $result, $tag ) {
    $name_fields = [
        'fullname' => [ 'label' => 'Name',       'min' => 2, 'max' => 50 ],
        'fname'    => [ 'label' => 'First name',  'min' => 2, 'max' => 50 ],
        'lname'    => [ 'label' => 'Last name',   'min' => 2, 'max' => 50 ],
    ];

    if ( ! isset( $name_fields[ $tag->name ] ) ) {
        return $result;
    }

    $config = $name_fields[ $tag->name ];
    $label  = $config['label'];
    $value  = trim( wp_unslash( isset( $_POST[ $tag->name ] ) ? $_POST[ $tag->name ] : '' ) );

    if ( $value === '' ) {
        $result->invalidate( $tag, "{$label} is required." );
    } elseif ( ! preg_match( '/^[A-Za-z ]+$/', $value ) ) {
        $result->invalidate( $tag, "{$label} must contain only letters and spaces." );
    } elseif ( strlen( $value ) < $config['min'] || strlen( $value ) > $config['max'] ) {
        $result->invalidate( $tag, "{$label} must be between {$config['min']} and {$config['max']} characters." );
    }

    return $result;
}

// ── message: block special chars, max 500 chars ──────────────
add_filter( 'wpcf7_validate_textarea',  'baraya_cf7_validate_message', 50, 2 );
add_filter( 'wpcf7_validate_textarea*', 'baraya_cf7_validate_message', 50, 2 );

function baraya_cf7_validate_message( $result, $tag ) {
    if ( $tag->name !== 'message' ) {
        return $result;
    }
    $value           = trim( wp_unslash( isset( $_POST['message'] ) ? $_POST['message'] : '' ) );
    $invalid_pattern = '/[#$%()^=+;<>]|<script\b[^>]*>(.*?)<\/script>/i';

    if ( preg_match( $invalid_pattern, $value ) ) {
        $result->invalidate( $tag, 'Please enter a valid message.' );
    } elseif ( strlen( $value ) > 500 ) {
        $result->invalidate( $tag, 'Message must not exceed 500 characters.' );
    }

    return $result;
}

// ── subject: block special chars, max 70 chars ───────────────
add_filter( 'wpcf7_validate_text',  'baraya_cf7_validate_subject', 50, 2 );
add_filter( 'wpcf7_validate_text*', 'baraya_cf7_validate_subject', 50, 2 );

function baraya_cf7_validate_subject( $result, $tag ) {
    if ( $tag->name !== 'subject' ) {
        return $result;
    }
    $value           = trim( wp_unslash( isset( $_POST['subject'] ) ? $_POST['subject'] : '' ) );
    $invalid_pattern = '/[#$%()^=+;<>]|<script\b[^>]*>(.*?)<\/script>/i';

    if ( preg_match( $invalid_pattern, $value ) ) {
        $result->invalidate( $tag, 'Please enter a valid subject.' );
    } elseif ( strlen( $value ) > 70 ) {
        $result->invalidate( $tag, 'Subject must not exceed 70 characters.' );
    }

    return $result;
}

// // ── phone: digits only, 7–15 chars, optional leading + ───────
// add_filter( 'wpcf7_validate_text',  'baraya_cf7_validate_phone', 10, 2 );
// add_filter( 'wpcf7_validate_text*', 'baraya_cf7_validate_phone', 10, 2 );
// add_filter( 'wpcf7_validate_tel',   'baraya_cf7_validate_phone', 10, 2 );
// add_filter( 'wpcf7_validate_tel*',  'baraya_cf7_validate_phone', 10, 2 );

// function baraya_cf7_validate_phone( $result, $tag ) {
//     if ( $tag->name !== 'phone' ) {
//         return $result;
//     }
//     $value = isset( $_POST['phone'] ) ? trim( $_POST['phone'] ) : '';

//     if ( ! preg_match( '/^\+?\d{7,15}$/', $value ) ) {
//         $result->invalidate( $tag, 'Enter a valid phone number (7–15 digits).' );
//     }

//     return $result;
// }

// ── email: regex pattern validation ──────────────────────────
// add_filter( 'wpcf7_validate_email',  'baraya_cf7_validate_email', 50, 2 );
// add_filter( 'wpcf7_validate_email*', 'baraya_cf7_validate_email', 50, 2 );

// function baraya_cf7_validate_email( $result, $tag ) {
//     if ( $tag->name !== 'email' ) {
//         return $result;
//     }
//     $value = trim( wp_unslash( isset( $_POST['email'] ) ? $_POST['email'] : '' ) );

//     if ( ! preg_match( '/^(?!.*\.\.)[a-zA-Z0-9_.]+@\S+\.[a-zA-Z]+$/', $value ) ) {
//         $result->invalidate( $tag, 'Please enter a valid email.' );
//     }

//     return $result;
// }

// ── file: required file field check ──────────────────────────
add_filter( 'wpcf7_validate_file',  'baraya_cf7_validate_file', 10, 2 );
add_filter( 'wpcf7_validate_file*', 'baraya_cf7_validate_file', 10, 2 );

function baraya_cf7_validate_file( $result, $tag ) {
    if ( $tag['name'] !== 'file' ) {
        return $result;
    }
    $files = isset( $_FILES[ $tag['name'] ] ) ? $_FILES[ $tag['name'] ] : null;

    if ( empty( $files['name'] ) ) {
        $result->invalidate( $tag, 'The file field is required.' );
    }

    return $result;
}


// ════════════════════════════════════════════════════════════
//  CF7 — Frontend JS: prevent double-submit + phone sanitize
// ════════════════════════════════════════════════════════════

add_action( 'wp_footer', function () { ?>
<script>
(function($) {
    $(document).ready(function() {

        // Prevent double form submission
        $('button.wpcf7-submit[type="submit"], input.wpcf7-submit[type="submit"]').on('click', function() {
            var disabled = $(this).attr('data-disabled');
            if ( disabled && disabled === 'disabled' ) {
                return false;
            }
            $(this).attr('data-disabled', 'disabled');
            return true;
        });

        $('.wpcf7').on('wpcf7submit', function() {
            $(this).find('button.wpcf7-submit[type="submit"], input.wpcf7-submit[type="submit"]')
                .attr('data-disabled', 'enabled');
        });

        // Reset all custom-select dropdowns (real <select> + custom UI) after successful submission
        function resetAllCustomSelects(wrapper) {
            wrapper.querySelectorAll('.custom-select').forEach(function(customWrap) {
                var select = customWrap.querySelector('select');
                if (!select) return;

                // Reset the real <select>
                select.value = '';
                select.selectedIndex = 0;

                // Reset displayed label back to first option text
                var selectedDiv = customWrap.querySelector('.select-selected');
                if (selectedDiv) {
                    selectedDiv.textContent = select.options[0] ? select.options[0].text : '';
                    selectedDiv.classList.remove('select-arrow-active');
                }

                // Remove highlight from all custom option divs
                customWrap.querySelectorAll('.select-items div').forEach(function(div) {
                    div.classList.remove('same-as-selected');
                });
            });
        }

        // Reset intl-tel-input phone field back to default country (UAE)
        function resetItiField(wrapper) {
            var phoneInput = wrapper.querySelector('input[name="phone"]');
            if (!phoneInput) return;
            // Clear the text value
            phoneInput.value = '';
            // Reset the ITI country selector back to UAE (+971)
            if (window.intlTelInputGlobals) {
                var iti = window.intlTelInputGlobals.getInstance(phoneInput);
                if (iti) { iti.setCountry('ae'); }
            }
        }

        document.addEventListener('wpcf7mailsent', function(e) {
            var wrapper = e.target;
            setTimeout(function() {
                resetAllCustomSelects(wrapper);
                resetItiField(wrapper);
            }, 100);
        }, false);


                // Allow only letters and spaces in name fields
        $('input[name="fullname"], input[name="fname"], input[name="lname"]').on('input', function() {
            var val       = $(this).val();
            var sanitized = val.replace(/[^A-Za-z\s]/g, '');
            if ( val !== sanitized ) {
                $(this).val(sanitized);
            }
        });

        
        // Allow only numbers in phone field
        $('input[name="phone"]').on('input', function() {
            var val       = $(this).val();
            var sanitized = val.replace(/[^0-9]/g, '');
            if ( val !== sanitized ) {
                $(this).val(sanitized);
            }
        });

    });
})(jQuery);
</script>
<?php } );
