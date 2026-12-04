<?php
/**
 * @update 1.4.9 security fix: escape all outputs (stored XSS via attribute breakout)
 *               original_value_* divs are escaped and flagged data-falang-escaped (read with textContent)
 */

if ( ! defined( 'ABSPATH' ) ) {exit;} // Don't access directly
use Falang\Core\Falang_Core;
use Falang\Model\Falang_Model;
use Falang\Factory\TranslatorFactory;

//falang_id is the term_id
//TODO need to user term or taxo more clearly
$core_taxonomy = new \Falang\Core\Taxonomy($falang_id);
$original_term = get_term($falang_id);
$target_language = $this->model->get_language_by_locale($falang_target_language_locale);
?>
<html>
<head>
	<title><?php echo esc_html__('Term translation page', 'falang'); ?></title>

    <script type="text/javascript">

        // init namespace
        if ( typeof FALANG != 'object') var FALANG = {};

        FALANG.SetTermOptions = function () {
            var self = {};

            // this will be a public method
            var init = function () {
                self = this; // assign reference to current object to "self"

                // jobs window "close" button
                jQuery('#edit-term-translation .btn_close').click( function(event) {
                    tb_remove();
                }).hide();

            }
            var sendOptions = function(obj) {
                //console.log(obj);

                var params = jQuery('#edit-term-translation').serializeArray();

                var jqxhr = jQuery.post(ajaxurl, params,'json' )
                    .success(function (response) {

                        if (response.success) {
                            // request was successful
                            try {
                                //change the term row status
                                let elt = document.getElementById(response.id+'-'+response.locale);
                                elt.innerHTML = "";
                                let content;
                                let status;
                                if (response.published == 1){
                                    status = '<span class="dashicons dashicons-yes-alt" style="font-size: 13px;line-height: 1.5em;color:green"></span>';
                                } else {
                                    status = '<span class="dashicons dashicons-marker" style="font-size: 13px;line-height: 1.5em;color:grey"></span>';
                                }
                                if ((response.translated_name)&&(response.translated_name.trim()!='')){
                                    content = response.translated_name;
                                } else {
                                    content = '<i style="color: grey">'+response.original_name+'</i>';
                                }
                                elt.innerHTML = status+content;
                            } catch(err) {
                                console.log(err.message);
                            }
                            tb_remove();
                        } else {
                            //TODO display error for user
                            //var logMsg = '<div id="message" class="updated" style="display:block !important;"><p>' +
                            //    'Error during options save' +
                            //    '</p></div>';
                            //jQuery('#ajax-response').append( logMsg );
                            console.log("response", response);

                        }

                    })
                    .error(function (e, xhr, error) {
                        console.log("error", xhr, error);
                        console.log(e.responseText);
                        console.log("ajaxurl", ajaxurl);
                        //console.log("params", params);
                    });
            }

            return {
                // declare which properties and methods are supposed to be public
                init: init,
                sendOptions: sendOptions,
            }
        }();

        //add action-cancel action
        jQuery( document ).ready(function() {
            jQuery( ".action-cancel" ).on( "click", function() {
                tb_remove();
            });

            //update translator object to refer to popup windows
            if (typeof translator != "undefined") {
                translator.to = "<?php echo esc_js( $falang_target_language_locale ); ?>";
            }
        });

    </script>

</head>
<body>
<form id="edit-term-translation" action="#" method="POST">
	<?php wp_nonce_field('falang_action', 'falang_term_nonce', true, true); ?>

	<input type="hidden" name="action" value="falang_term_update_translation"/>
    <input type="hidden" name="target_language" value="<?php echo esc_attr( $falang_target_language_locale ); ?>"/>
    <input type="hidden" name="term_id" value="<?php echo esc_attr( $falang_id ); ?>">
    <input type="hidden" name="context" value="<?php echo esc_attr( $falang_context ); ?>">
    <input type="hidden" name="taxonomy" value="<?php echo esc_attr( $falang_taxonomy ); ?>">

    <!-- Put message is the Term is not set as translatable -->
    <?php if (!$core_taxonomy->is_taxonomy_translatable($falang_taxonomy)){?>
        <div class="alert alert-warning"><?php echo esc_html__('Term is not enabled for translation in the Falang settings, translation will not be visible in front-end', 'falang'); ?></div>
    <?php }?>
    <div class="info">
		<?php echo esc_html__('Published', 'falang'); ?>
        <!-- value not submited when unchecked-->
        <label class="falang-switch">
            <input type="checkbox" name="published"  id="published" value="1" <?php echo $core_taxonomy->is_published($falang_target_language_locale) ? ' checked' : ''; ?>/>
            <span class="slider"></span>
        </label>
    </div>

    <div id="col-container">
        <div class="col-label">
            &nbsp;
        </div>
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
    </div>
            <!-- fields translation -->
            <?php foreach ($falang_taxonomy_fields as $field ) { ?>
                <div class="row">
                    <?php $search_metakey = Falang_Core::get_prefix($falang_target_language_locale).$field?>
                    <?php $previous_value = isset($core_taxonomy->metakey[$search_metakey])?$core_taxonomy->metakey[$search_metakey][0]:''; ?>

                    <div class="col-label">
                        <label><?php echo esc_html__($field, 'falang');?></label>
                    </div>
                    <div class="col-source">
                        <div id="original_value_<?php echo esc_attr( $field ); ?>" name="original_value_<?php echo esc_attr( $field ); ?>" style="display: none" data-falang-escaped="1">
			                <?php echo esc_html( $original_term->$field ); ?>
                        </div>
		                <?php if ($field == 'description') { ?>
                            <textarea name="fake_original_value_<?php echo esc_attr( $field ); ?>" id="fake_original_value_<?php echo esc_attr( $field ); ?>"  cols="22" rows="4" readonly><?php echo esc_textarea( $original_term->$field ); ?></textarea>
		                <?php } else { ?>
                            <input type="text" name="fake_original_value_<?php echo esc_attr( $field ); ?>" id="fake_original_value_<?php echo esc_attr( $field ); ?>" value="<?php echo esc_attr( $original_term->$field ); ?>" readonly class="falang">
		                <?php } ?>
                    </div>
                    <div class="col-action">
                        <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $field ); ?>','copy');return false;" title="<?php echo esc_attr__( 'Copy', 'falang' ) ?>"><i class="icon-copy"></i></button>
                        <!-- add yandex/azure button -->
                        <?php if ($this->model->get_option('enable_service') == '1') { ?>
                            <?php if ($this->model->get_option('service_name') == 'chatgpt') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $field ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with ChatGPT', 'falang' ) ?>"><i class="icon-globe"></i></button>
                            <?php } ?>
                            <?php if ($this->model->get_option('service_name') == 'deepl') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $field ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with DeepL', 'falang' ) ?>"><i class="icon-globe"></i></button>
                            <?php } ?>
                            <?php if ($this->model->get_option('service_name') == 'google') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $field ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Google', 'falang' ) ?>"><i class="icon-google"></i></button>
                            <?php } ?>
                            <?php if ($this->model->get_option('service_name') == 'yandex') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $field ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Yandex', 'falang' ) ?>"><i class="icon-yandex"></i></button>
                            <?php } ?>
                            <?php if ($this->model->get_option('service_name') == 'azure') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $field ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Azure', 'falang' ) ?>"><i class="icon-windows"></i></button>
                            <?php } ?>
                            <?php if ($this->model->get_option('service_name') == 'lingvanex') { ?>
                                <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $field ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Lingvanex', 'falang' ) ?>"><i class="icon-globe"></i></button>
                            <?php } ?>
                        <?php } else { ?>
                            <button class="button-secondary button-copy" disabled title="<?php echo esc_attr__( 'No Translate Service enabled', 'falang' ) ?>"><i class="icon-language"></i></button>
                        <?php }  ?>

                    </div>
                    <div class="col-target">
		                <?php if ($field == 'description') { ?>
                            <textarea name="<?php echo esc_attr( $field ); ?>" id="<?php echo esc_attr( $field ); ?>"  cols="22" rows="4"><?php echo esc_textarea($previous_value);?></textarea>
		                <?php } else { ?>
                            <input type="text" name="<?php echo esc_attr( $field ); ?>" id="<?php echo esc_attr( $field ); ?>" value="<?php echo esc_attr( $previous_value ); ?>" class="falang">
		                <?php } ?>
                    </div>
                </div>
            <?php } ?>
    <!-- meta fields translation -->
    <?php foreach ($falang_taxonomy_meta_fields as $metafield ) { ?>
    <div class="row">
        <?php $search_metakey = Falang_Core::get_prefix($falang_target_language_locale).$metafield?>
        <?php $previous_value = isset($core_taxonomy->metakey[$search_metakey])?$core_taxonomy->metakey[$search_metakey][0]:''; ?>

        <div class="col-label">
            <label><?php echo esc_html__($metafield, 'falang');?></label>
        </div>
        <div class="col-source">
            <div id="original_value_<?php echo esc_attr( $metafield ); ?>" name="original_value_<?php echo esc_attr( $metafield ); ?>" style="display: none" data-falang-escaped="1">
                <?php echo esc_html( get_term_meta( $falang_id, $metafield, true ) ); ?>
            </div>
                <input type="text" name="fake_original_value_<?php echo esc_attr( $metafield ); ?>" id="fake_original_value_<?php echo esc_attr( $metafield ); ?>" value="<?php echo esc_attr( get_term_meta( $falang_id, $metafield, true ) ); ?>" readonly class="falang">
        </div>
        <div class="col-action">
            <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $metafield ); ?>','copy');return false;" title="<?php echo esc_attr__( 'Copy', 'falang' ) ?>"><i class="icon-copy"></i></button>
            <!-- add yandex/azure button -->
            <?php if ($this->model->get_option('enable_service') == '1') { ?>
                <?php if ($this->model->get_option('service_name') == 'chatgpt') { ?>
                    <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $metafield ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with ChatGPT', 'falang' ) ?>"><i class="icon-globe"></i></button>
                <?php } ?>
                <?php if ($this->model->get_option('service_name') == 'deepl') { ?>
                    <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $metafield ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with DeepL', 'falang' ) ?>"><i class="icon-globe"></i></button>
                <?php } ?>
                <?php if ($this->model->get_option('service_name') == 'google') { ?>
                    <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $metafield ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Google', 'falang' ) ?>"><i class="icon-google"></i></button>
                <?php } ?>
                <?php if ($this->model->get_option('service_name') == 'yandex') { ?>
                    <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $metafield ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Yandex', 'falang' ) ?>"><i class="icon-yandex"></i></button>
                <?php } ?>
                <?php if ($this->model->get_option('service_name') == 'azure') { ?>
                    <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $metafield ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Azure', 'falang' ) ?>"><i class="icon-windows"></i></button>
                <?php } ?>
                <?php if ($this->model->get_option('service_name') == 'lingvanex') { ?>
                    <button class="button-secondary button-copy" onclick="copyToTranslation('<?php echo esc_js( $metafield ); ?>','translate');return false;" title="<?php echo esc_attr__( 'Translate with Lingvanex', 'falang' ) ?>"><i class="icon-globe"></i></button>
                <?php } ?>
            <?php } ?>

        </div>
        <div class="col-target">
                <input type="text" name="<?php echo esc_attr( $metafield ); ?>" id="<?php echo esc_attr( $metafield ); ?>" value="<?php echo esc_attr( $previous_value ); ?>" class="falang">
        </div>
    </div>
    <?php } ?>


    <div class="row action">
        <a href="#" class="button button-primary action-cancel"><?php echo esc_html__( 'Cancel', 'falang' );?> </a>
        <a href="#" onclick="FALANG.SetTermOptions.sendOptions(this);return false;" class="button button-primary action-save"><?php echo esc_html__('Save', 'falang'); ?></a>
    </div>
</form>
</body>
</html>