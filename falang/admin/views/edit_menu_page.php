<?php
/**
 * Displays the translations page for posts
 *
 * @update 1.4.9 security fix: stored XSS via post_title (attribute breakout) in Translate Menus editor
 *               escape every output (titles, term name, url, excerpt, content, classes, hidden fields)
 *               original_value_* div flagged data-falang-escaped (read with textContent)
 *               popup: keep the global ajaxurl, set translator.to (translator loaded by the parent page)
 */

use Falang\Core\Falang_Core;
use Falang\Factory\TranslatorFactory;
use Falang\Model\Falang_Model;

if ( ! defined( 'ABSPATH' ) ) {exit;} // Don't access directly

//todo put this in the call of the page
$falang_model = new Falang_Model();
$translate_language_prefix = Falang_Core::get_prefix($falang_target_language_locale);
$target_language = $falang_model->get_language_by_locale($falang_target_language_locale);

add_thickbox();

$popup = isset($falang_popup)?$falang_popup:false;

if ($popup){
    ?>
    <script>
        //1.4.9 don't override the global WordPress ajaxurl (the action falang_save_menu is in the form data)
        function ajax_save_menu(element){
            jQuery(element).css("cursor", "wait");
            jQuery.ajax({
                type: 'post',
                url: ajaxurl,
                data: jQuery("#edit-translation").serialize(),
                success: function (response) {
                    jQuery(element).css("cursor", "auto");
                    if (response.success) {
                        console.log(response.success);
                        if (element.getAttribute("name") == 'save'){
                            tb_remove();
                        }
                    } else {
                        console.log("response", response);
                    }
                },
                error: function (e, xhr, error) {
                    jQuery(element).css("cursor", "auto");
                    console.log("error", xhr, error);
                    console.log(e.responseText);
                    console.log("ajaxurl", ajaxurl);
                }
            });
        }
        //1.4.9 translator is loaded by the parent page (Appearance > Menus), set the popup target language
        if (typeof translator != "undefined") {
            translator.to = "<?php echo esc_js( $falang_target_language_locale ); ?>";
        }
        //replace cancel action
        jQuery('a.button-cancel').click(function(event) {
            tb_remove();
            return false;
        });
        jQuery('input[name="submit"]').click(function(event) {
            ajax_save_menu(this);
            tb_remove();
            return false;
        });
    </script>
    <?php
}

if ($falang_model->get_option('enable_service')){
	TranslatorFactory::getTranslator($falang_target_language_locale);
}


$type = get_post_meta($falang_original_post_id, '_menu_item_type', true);
$hide = get_post_meta($falang_original_post_id, $translate_language_prefix.'falang_hide', true);

$_menu_item_type = get_post_meta($falang_original_post_id, '_menu_item_type', true);
$post = get_post($falang_original_post_id);

$orginal_post_title = $post->post_title;


$falang_model = new \Falang\Model\Falang_Model();
$target_language = $this->model->get_language_by_locale($falang_target_language_locale);//local in the url

if ($_menu_item_type === 'post_type') {


	$_menu_item_object_id = get_post_meta($falang_original_post_id, '_menu_item_object_id', true);
	$object_post = get_post($_menu_item_object_id);
	$post_object = $falang_post->translate_post_field($object_post, 'post_title',$target_language);
    $edit_link = esc_url( admin_url( 'admin.php?page=falang-translation&amp;action=edit&amp;post_id=' . $_menu_item_object_id . '&amp;language=' . $falang_target_language_locale ) );
    //use for copy/translate
	$orginal_post_title = $object_post->post_title;

} else if ($_menu_item_type === 'taxonomy') {

    $falang_taxo = new \Falang\Core\Taxonomy();

	$_menu_item_object_id = get_post_meta($falang_original_post_id, '_menu_item_object_id', true);
	$_menu_item_object = get_post_meta($falang_original_post_id, '_menu_item_object', true);
	$object_term = get_term_by('id', $_menu_item_object_id, $_menu_item_object);
	$term_object = $falang_taxo->get_term_field_translation($object_term,null,'name',$target_language);
	$edit_link = esc_url( admin_url( 'admin-ajax.php?action=falang_term_translation&width=800&height=400&Context='.$object_term->taxonomy.'&taxonomy='.$object_term->taxonomy.'&id=' . $_menu_item_object_id . '&amp;language=' . $falang_target_language_locale ) );
	//use for copy/translate
	$orginal_post_title = $object_term->name;


} else if ($_menu_item_type === 'custom') {
    $url = $falang_post->translate_post_field($post, '_menu_item_url',$target_language);
}

$classes = get_post_meta($falang_original_post_id, '_menu_item_classes', true);
$classes_string = (is_array($classes)) ? implode(' ', $classes) : $classes;

?>

<h2><?php echo sprintf('%1$s : %2$s', esc_html__( 'Translations Menu', 'falang' ), esc_html( $orginal_post_title ) ); ?></h2>
<?php
    //add message for custom link if _menu_item_url is not enabled
    if ($_menu_item_type === 'custom'){
        $post_types = $falang_model->get_option('post_type');
        if (isset($post_types['nav_menu_item']) && isset($post_types['nav_menu_item']['meta_keys'])){
            if (!in_array('_menu_item_url',$post_types['nav_menu_item']['meta_keys'] )){
                ?>
                    <div class="falang-message"">
                        <p>
                            <?php echo esc_html__( 'To save Custom URL, _menu_item_url needs to be enabled in Falang &gt; Settings &gt; Translate Options &gt; Navigation Menu Items &gt; Options', 'falang' ); ?>
                        </p>
                    </div>
                <?php
            }
        }
    }
?>

<form id="edit-translation" method="post" action="<?php echo esc_url($falang_form_action); ?>" class="validate">

<?php wp_nonce_field( 'falang', 'falang_extra_cpt_nonce', false, true ); ?>

    <div class="action-btn">
        <div class="cancel-edit">
            <a class="button button-primary button-cancel" href="<?php echo esc_url( $falang_cancel_action ); ?>"><?php echo esc_html__( 'Cancel', 'falang' );?> </a>
        </div>
        <?php submit_button( __( 'Save', 'falang' ) ); ?>
    </div>
    <div class="info">
        <?php echo esc_html__('Published', 'falang'); ?>
        <label class="falang-switch">
            <input type="checkbox" name="published"  id="published" value="1" <?php echo $falang_post->is_published($falang_target_language_locale) ? ' checked' : ''; ?>/>
            <span class="slider"></span>
        </label>
    </div>
<div id="col-container">
    <div class="col-title">
        <div class="col-source">
            <h3><?php echo esc_html__( 'Source', 'falang' ); ?></h3>
        </div><!-- col-source -->
        <div class="col-action">
            &nbsp;
        </div><!-- col-action -->
        <div class="col-target">
            <h3><?php echo esc_html__( 'Target', 'falang' ).' '.$target_language->get_flag(); ?></h3>
        </div><!-- col-target -->
    </div>

		<?php foreach ($falang_post->fields as $key) { ?>
			<?php $search_metakey = $translate_language_prefix.$key?>
			<?php $previous_value = isset($falang_post->metakey[$search_metakey])?$falang_post->metakey[$search_metakey]:array(''); ?>

			<div class="row">
				<!-- post_title -->
				<?php if('post_title' == $key) {?>
                    <h2><?php echo esc_html( $falang_post->get_keyname_from_field( $key ) ); ?></h2>
                    <div class="col-source">
                        <div id="original_value_<?php echo esc_attr( $key );?>" name="original_value_<?php echo esc_attr( $key );?>" style="display:none" data-falang-escaped="1">
							<?php echo esc_html( $orginal_post_title ); ?>
                        </div>
                        <input type="text" name="fake_original_value_<?php echo esc_attr( $key );?>" id="fake_original_value_<?php echo esc_attr( $key );?>" readonly value="<?php echo esc_attr($orginal_post_title); ?>" class="falang">
                    </div><!-- col-source -->
					<div class="col-action">
                        <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $key );?>','copy');return false;" title="<?php echo esc_attr__( 'Copy', 'falang' ) ?>"><i class="icon-copy"></i></button>
                        <!-- add yandex/azure button -->
                        <?php if ($falang_model->get_option('enable_service') == '1') { ?>
                            <?php if ($falang_model->get_option('service_name') == 'chatgpt') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $key );?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with ChatGPT', 'falang' ) ?>"><i class="icon-globe"></i></button>
                            <?php } ?>
                            <?php if ($falang_model->get_option('service_name') == 'deepl') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $key );?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with DeepL', 'falang' ) ?>"><i class="icon-globe"></i></button>
                            <?php } ?>
                            <?php if ($falang_model->get_option('service_name') == 'google') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $key );?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Google', 'falang' ) ?>"><i class="icon-google"></i></button>
                            <?php } ?>
                            <?php if ($falang_model->get_option('service_name') == 'yandex') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $key );?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Yandex', 'falang' ) ?>"><i class="icon-yandex"></i></button>
                            <?php } ?>
                            <?php if ($falang_model->get_option('service_name') == 'azure') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $key );?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Azure', 'falang' ) ?>"><i class="icon-windows"></i></button>
                            <?php } ?>
                            <?php if ($falang_model->get_option('service_name') == 'lingvanex') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $key );?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Lingvanex', 'falang' ) ?>"><i class="icon-globe"></i></button>
                            <?php } ?>
                        <?php } else { ?>
                            <button class="button-secondary button-copy" disabled title="<?php echo esc_attr__( 'No Translate Service enabled', 'falang' ) ?>"><i class="icon-language"></i></button>
                        <?php }  ?>
					</div><!-- col-action -->
                    <div class="col-target">
                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr($previous_value[0]); ?>" class="falang">
                    </div><!-- col-target -->
				<?php }//post_title?>
			</div><!-- row -->
		<?php }//foreach ?>

        <h2><?php echo esc_html__( 'Parameters', 'falang' ); ?></h2>
        <table class="menu-param">
            <tbody>
			<?php if (isset($post_object)) { ?>
                <tr><td><label><?php echo esc_html__('Page Title', 'falang'); ?></label></td><td><input type="text" value="<?php echo esc_attr( $post_object ); ?>" readonly/> (<a target="_blank" href="<?php echo esc_url( $edit_link ); ?>"><?php echo esc_html__('edit', 'falang'); ?></a>)</td></tr>
			<?php } else if (isset($term_object)) { ?>
                <tr><td><label><?php echo esc_html__('Term Name', 'falang'); ?></label></td><td><input type="text" value="<?php echo esc_attr( $term_object ); ?>" readonly/>(<a target="_blank" class="thickbox" href="<?php echo esc_url( $edit_link ); ?>"><?php echo esc_html__('edit', 'falang'); ?></a>)</td></tr>
			<?php } else if (isset($url)) { ?>
                <tr><td><label><?php echo esc_html__('URL', 'falang'); ?></label></td><td><input type="text" name="falang_extra_cpt[_menu_item_url]" value="<?php echo esc_attr( $url ); ?>"/></td></tr>
			<?php } ?>
            <tr><td><label><?php echo esc_html__('Title Attribute', 'falang'); ?></label></td><td><input type="text" name="post_excerpt" value="<?php echo esc_attr( $falang_post->get_post_field_translation($post,'post_excerpt',$target_language) ); ?>"/></td></tr>
            <tr><td><label><?php echo esc_html__('Description', 'falang'); ?></label></td><td><input type="text" name="post_content" value="<?php echo esc_attr( $falang_post->get_post_field_translation($post,'post_content',$target_language) ); ?>"/></td></tr>
			<?php if (in_array('_menu_item_classes', $falang_post->get_post_type_metakeys($post->post_type))) { ?>
                <tr><td><label><?php echo esc_html__('Classes', 'falang'); ?></label></td><td><input type="text" name="_menu_item_classes" value="<?php echo esc_attr( $classes_string ); ?>"/></td></tr>
			<?php } ?>
<!-- Hide menu item not yet working -->
<!--            <tr><td><label>--><?php //echo esc_html__('Hide', 'falang'); ?><!--</label></td><td><input type="hidden" id="falang_nav_menu_hide" name="falang_extra_cpt[falang_hide]" value="--><?php //echo $hide; ?><!--"/><label><input type="checkbox" value="1" --><?php //if ($hide) echo ' checked'; ?><!-- onchange="document.getElementById('falang_nav_menu_hide').value=this.checked ? '1' : '';"/>--><?php //echo esc_html__('Hide this menu item in this language', 'falang'); ?><!--</label></td></tr>-->
            </tbody>
        </table>

        <div class="action-btn">
            <div class="cancel-edit">
                <a class="button button-primary button-cancel" href="<?php echo esc_url( $falang_cancel_action ); ?>"><?php echo esc_html__( 'Cancel', 'falang' );?> </a>
            </div>
            <?php submit_button( __( 'Save', 'falang' ) ); ?>
        </div>

			<input type="hidden" name="action" value="falang_save_menu" />
			<input type="hidden" name="target_language" value="<?php echo esc_attr( $falang_target_language_locale ); ?>">
			<input type="hidden" name="post_id" value="<?php echo absint( $falang_original_post_id ); ?>">


</div><!-- col-container -->
</form>

<?php display_free_message(); ?>



