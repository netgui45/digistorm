<?php
/**
 * Page d'import de sondages
 */

if (!defined('ABSPATH')) {
    exit;
}

// Gérer l'import
if (isset($_POST['digistorm_import_survey']) && check_admin_referer('digistorm_import_survey_nonce')) {
    $import_content = wp_unslash($_POST['import_content']);

    if (!empty($import_content)) {
        $result = DigiStorm_Importer::import_auto($import_content);

        if (is_wp_error($result)) {
            echo '<div class="notice notice-error"><p>' . esc_html($result->get_error_message()) . '</p></div>';
        } else {
            $edit_url = admin_url('admin.php?page=digistorm-surveys-add&survey_id=' . $result);
            echo '<div class="notice notice-success"><p>' .
                 sprintf(__('Sondage importé avec succès ! <a href="%s">Modifier le sondage</a>', 'digistorm-surveys'), esc_url($edit_url)) .
                 '</p></div>';
        }
    } else {
        echo '<div class="notice notice-error"><p>' . __('Veuillez coller le contenu du sondage', 'digistorm-surveys') . '</p></div>';
    }
}
?>

<div class="wrap digistorm-admin-wrap">
    <h1><?php _e('Importer un sondage', 'digistorm-surveys'); ?></h1>

    <div class="digistorm-import-instructions">
        <h2><?php _e('Comment importer un sondage ?', 'digistorm-surveys'); ?></h2>
        <ol>
            <li><?php _e('Demandez à Claude, Grok ou tout autre IA générative de créer un sondage au format JSON ou YAML', 'digistorm-surveys'); ?></li>
            <li><?php _e('Copiez le contenu généré', 'digistorm-surveys'); ?></li>
            <li><?php _e('Collez-le dans le champ ci-dessous', 'digistorm-surveys'); ?></li>
            <li><?php _e('Cliquez sur "Importer"', 'digistorm-surveys'); ?></li>
        </ol>
    </div>

    <div class="digistorm-import-examples">
        <h2><?php _e('Formats supportés', 'digistorm-surveys'); ?></h2>

        <div class="digistorm-format-tabs">
            <button class="digistorm-format-tab active" data-format="json">JSON</button>
            <button class="digistorm-format-tab" data-format="yaml">YAML</button>
        </div>

        <div class="digistorm-format-example" data-format="json">
            <h3><?php _e('Exemple de format JSON', 'digistorm-surveys'); ?></h3>
            <p><?php _e('Vous pouvez demander à votre IA :', 'digistorm-surveys'); ?></p>
            <blockquote>
                <em>"Crée-moi un sondage sur les habitudes alimentaires au format JSON avec au moins 3 questions"</em>
            </blockquote>
            <pre><code><?php echo esc_html(DigiStorm_Importer::get_json_example()); ?></code></pre>
        </div>

        <div class="digistorm-format-example" data-format="yaml" style="display: none;">
            <h3><?php _e('Exemple de format YAML', 'digistorm-surveys'); ?></h3>
            <p><?php _e('Vous pouvez demander à votre IA :', 'digistorm-surveys'); ?></p>
            <blockquote>
                <em>"Crée-moi un sondage sur les habitudes alimentaires au format YAML avec au moins 3 questions"</em>
            </blockquote>
            <pre><code><?php echo esc_html(DigiStorm_Importer::get_yaml_example()); ?></code></pre>
        </div>
    </div>

    <form method="post" action="" class="digistorm-import-form">
        <?php wp_nonce_field('digistorm_import_survey_nonce'); ?>
        <input type="hidden" name="digistorm_import_survey" value="1">

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="import_content"><?php _e('Contenu du sondage', 'digistorm-surveys'); ?> *</label>
                </th>
                <td>
                    <textarea id="import_content"
                              name="import_content"
                              rows="15"
                              class="large-text code"
                              placeholder="<?php esc_attr_e('Collez ici le contenu JSON ou YAML de votre sondage...', 'digistorm-surveys'); ?>"
                              required></textarea>
                    <p class="description">
                        <?php _e('Le format sera détecté automatiquement (JSON ou YAML)', 'digistorm-surveys'); ?>
                    </p>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" class="button button-primary button-large" value="<?php esc_attr_e('Importer le sondage', 'digistorm-surveys'); ?>">
            <a href="<?php echo admin_url('admin.php?page=digistorm-surveys'); ?>" class="button button-secondary button-large">
                <?php _e('Annuler', 'digistorm-surveys'); ?>
            </a>
        </p>
    </form>

    <div class="digistorm-prompt-examples">
        <h2><?php _e('Exemples de prompts pour votre IA', 'digistorm-surveys'); ?></h2>
        <div class="digistorm-prompt-list">
            <div class="digistorm-prompt-item">
                <strong><?php _e('Sondage général', 'digistorm-surveys'); ?>:</strong>
                <p>"Crée-moi un sondage de satisfaction client au format JSON avec 5 questions variées"</p>
            </div>
            <div class="digistorm-prompt-item">
                <strong><?php _e('Sondage thématique', 'digistorm-surveys'); ?>:</strong>
                <p>"Génère un sondage YAML sur les préférences de voyage avec 4 questions pertinentes"</p>
            </div>
            <div class="digistorm-prompt-item">
                <strong><?php _e('Sondage d\'opinion', 'digistorm-surveys'); ?>:</strong>
                <p>"Crée un sondage JSON pour connaître l'avis sur le télétravail avec 6 questions"</p>
            </div>
        </div>
    </div>
</div>
