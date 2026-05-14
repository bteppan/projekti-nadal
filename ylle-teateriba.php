
<?php
/**
 * Plugin Name: Ylle Teateriba
 * Description: Kuvab lehe ülaosas teadete riba. Loodud IT25 projekti raames.
 * Verison: 1.0
 * Author: Ylle
 */

// 1. Loome admin menüüsse lingi
add_action('admin_menu', 'yt_admin_menu');
function yt_admin_menu(){
   add_menu_page(
	'Ylle teateriba',
	'Ylle teateriba',
	'manage_options',
	'ylle_teateriba',
	'yt_admin_page',
	'dashicons-megaphone',
	100);
}

// 2. Admin lehe vaade ja seadete salvestamine (Vorm ja lisapunktid)
function yt_admin_page() {
    // Kui vorm on esitatud, salvestame andmed
    if (isset($_POST['yt_sumbit'])) {

	check_admin_referer('yt_save_settings');
        update_option('yt_text', sanitize_text_field($_POST['yt_text']));
        update_option('yt_bg_color', sanitize_hex_color($_POST['yt_bg_color']));
        update_option('yt_text_color', sanitize_hex_color($_POST['yt_text_color']));
        // Lisapunktid: sisse/välja ja ainult avalehel
        update_option('yt_enable', isset($_POST['yt_enable']) ? '1' : '0');
        update_option('yt_home_only', isset($_POST['yt_home_only']) ? '1' : '0');

        echo '<div class="updated"><p>Seaded salvestatud!</p></div>';
    }

    // Loeme andmebaasist hetke seaded (või anname vaikimisi väärtused)
    $text = get_option('yt_text', 'Tere tulemast minu uuele lehele!');
    $bg_color = get_option('yt_bg_color', '#0073aa');
    $text_color = get_option('yt_text_color', '#ffffff');
    $enable = get_option('yt_enable', '1');
    $home_only = get_option('yt_home_only', '0');
    ?>
    <div class="wrap">
        <h1>Ylle teateriba seaded</h1>
        <form method="post" action="">
            <?php wp_nonce_field('yt_save_settings'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="yt_enable">Lülita teateriba sisse (Enable)</label></th>
                    <td><input type="checkbox" name="yt_enable" id="yt_enable" value="1" <?php checked('1', $enable); ?> /></td>
                </tr>
                <tr>
                    <th><label for="yt_text">Teateriba tekst</label></th>
                    <td><input type="text" name="yt_text" id="yt_text" value="<?php echo esc_attr($text); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="yt_bg_color">Taustavärv</label></th>
                    <td><input type="color" name="yt_bg_color" id="yt_bg_color" value="<?php echo esc_attr($bg_color); ?>" /></td>
                </tr>
                <tr>
                    <th><label for="yt_text_color">Teksti värv</label></th>
                    <td><input type="color" name="yt_text_color" id="yt_text_color" value="<?php echo esc_attr($text_color); ?>" /></td>
                </tr>
                <tr>
                    <th><label for="yt_home_only">Näita ainult avalehel</label></th>
                    <td><input type="checkbox" name="yt_home_only" id="yt_home_only" value="1" <?php checked('1', $home_only); ?> /></td>
                </tr>
            </table>
            <p class="sumbit">
                <input type="sumbit" name="yt_sumbit" class="button button-primary" value="Salvesta muudatused" />
            </p>
        </form>
    </div>
    <?php
}

// 3. Kuvame teateriba veebilehe ülaosas (Front-end)
add_action('wp_body_open', 'yt_display_bar');
// Igaks juhuks lisame ka wp_head külge, kui teema ei toeta wp_body_open
add_action('wp_head', 'yt_display_bar_fallback');

function yt_display_bar_fallback() {
    // Kui teema ei kasuta wp_body_open funktsiooni, siis prindime koodi headis.
    // Eelistatud on wp_body_open, seega kontrollime, kas see on olemas.
    if (!did_action('wp_body_open')) {
        return;
    }
    yt_display_bar();
}

function yt_display_bar() {
    // Kontrollime, kas on sisse lülitatud
    if (get_option('yt_enable', '1') !== '1') return;

    // Kontrollime lisapunkti: kas on valitud "ainult avalehel"
    if (get_option('yt_home_only', '0') === '1' && !is_front_page()) return;

    $text = get_option('yt_text', 'Tere tulemast minu uuele lehele!');
    if (empty($text)) return;

    $bg_color = get_option('yt_bg_color', '#0073aa');
    $text_color = get_option('yt_text_color', '#ffffff');

    // Lisame vajaliku CSS kujunduse ja JS koodi sulgemise nupule
    ?>
    <style>
        #yt-notice-bar {
	    background-color: <?php echo esc_attr($bg_color); ?>;
	    color: <?php echo esc_attr($text_color); ?>;
	    text-align: center;
   	    padding: 12px 40px; /* Jätame ruumi sulgemise nupule */
	    position: relative;
	    width: 100%;
	    z-index: 99999;
	    font-size: 16px;
  	    font-family: sans-serif;
	    box-sizing: border-box;
	}
	#yt-close-btn {
	    position: absolute;
	    right: 15px;
	    top: 50%;
	   8 transform: translateY(-50%);
	    cursor: pointer;
	    font-weight: bold;
	    font-size: 20px;
	    line-height: 1;
	}
	#yt-close-btn:hover {
	    opacity: 0.7;
	}
    </style>
    <div id="yt-notice-bar">
	<span><?php echo esc_html($text); ?></span>
	<span id="yt-close-btn" onclick="document.getElementById('yt-notice-bar').style.display='none'" title="Sulge">&times;</spn>
    </div>
    <?php
}
8?>
