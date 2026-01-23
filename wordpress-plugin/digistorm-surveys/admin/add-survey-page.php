<?php
/**
 * Page d'ajout/modification de sondage
 */

if (!defined('ABSPATH')) {
    exit;
}

// Gérer la soumission du formulaire
if (isset($_POST['digistorm_save_survey']) && check_admin_referer('digistorm_save_survey_nonce')) {
    $survey_id = isset($_POST['survey_id']) ? intval($_POST['survey_id']) : 0;
    $title = sanitize_text_field($_POST['survey_title']);
    $description = wp_kses_post($_POST['survey_description']);
    $status = sanitize_text_field($_POST['survey_status']);

    $survey_data = array(
        'title' => $title,
        'description' => $description,
        'status' => $status
    );

    if ($survey_id > 0) {
        // Mise à jour
        DigiStorm_Survey::update_survey($survey_id, $survey_data);

        // Supprimer les anciennes questions
        global $wpdb;
        $question_ids = $wpdb->get_col($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}digistorm_questions WHERE survey_id = %d",
            $survey_id
        ));

        foreach ($question_ids as $qid) {
            $wpdb->delete($wpdb->prefix . 'digistorm_choices', array('question_id' => $qid), array('%d'));
        }
        $wpdb->delete($wpdb->prefix . 'digistorm_questions', array('survey_id' => $survey_id), array('%d'));

        echo '<div class="notice notice-success"><p>' . __('Sondage mis à jour avec succès', 'digistorm-surveys') . '</p></div>';
    } else {
        // Création
        $survey_id = DigiStorm_Survey::create_survey($survey_data);
        if ($survey_id) {
            echo '<div class="notice notice-success"><p>' . __('Sondage créé avec succès', 'digistorm-surveys') . '</p></div>';
        }
    }

    // Ajouter les questions
    if ($survey_id && isset($_POST['questions']) && is_array($_POST['questions'])) {
        $question_order = 0;
        foreach ($_POST['questions'] as $question_data) {
            if (empty($question_data['question_text'])) {
                continue;
            }

            $question_id = DigiStorm_Survey::add_question($survey_id, array(
                'question_text' => sanitize_textarea_field($question_data['question_text']),
                'question_order' => $question_order++,
                'question_type' => 'radio'
            ));

            if ($question_id && isset($question_data['choices']) && is_array($question_data['choices'])) {
                $choice_order = 0;
                foreach ($question_data['choices'] as $choice_text) {
                    if (empty($choice_text)) {
                        continue;
                    }

                    DigiStorm_Survey::add_choice($question_id, array(
                        'choice_text' => sanitize_text_field($choice_text),
                        'choice_order' => $choice_order++
                    ));
                }
            }
        }
    }
}

// Charger le sondage existant si modification
$survey = null;
$is_edit = false;
if (isset($_GET['survey_id'])) {
    $survey_id = intval($_GET['survey_id']);
    $survey = DigiStorm_Survey::get_survey($survey_id);
    $is_edit = true;
}
?>

<div class="wrap digistorm-admin-wrap">
    <h1>
        <?php echo $is_edit ? __('Modifier le sondage', 'digistorm-surveys') : __('Ajouter un sondage', 'digistorm-surveys'); ?>
    </h1>

    <form method="post" action="" class="digistorm-survey-form">
        <?php wp_nonce_field('digistorm_save_survey_nonce'); ?>
        <input type="hidden" name="digistorm_save_survey" value="1">
        <?php if ($is_edit) : ?>
            <input type="hidden" name="survey_id" value="<?php echo esc_attr($survey['id']); ?>">
        <?php endif; ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="survey_title"><?php _e('Titre du sondage', 'digistorm-surveys'); ?> *</label>
                </th>
                <td>
                    <input type="text"
                           id="survey_title"
                           name="survey_title"
                           class="regular-text"
                           value="<?php echo $survey ? esc_attr($survey['title']) : ''; ?>"
                           required>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="survey_description"><?php _e('Description', 'digistorm-surveys'); ?></label>
                </th>
                <td>
                    <textarea id="survey_description"
                              name="survey_description"
                              rows="3"
                              class="large-text"><?php echo $survey ? esc_textarea($survey['description']) : ''; ?></textarea>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="survey_status"><?php _e('Statut', 'digistorm-surveys'); ?></label>
                </th>
                <td>
                    <select id="survey_status" name="survey_status">
                        <option value="draft" <?php selected($survey ? $survey['status'] : 'draft', 'draft'); ?>>
                            <?php _e('Brouillon', 'digistorm-surveys'); ?>
                        </option>
                        <option value="published" <?php selected($survey ? $survey['status'] : '', 'published'); ?>>
                            <?php _e('Publié', 'digistorm-surveys'); ?>
                        </option>
                    </select>
                </td>
            </tr>
        </table>

        <h2><?php _e('Questions', 'digistorm-surveys'); ?></h2>
        <div id="digistorm-questions-container">
            <?php
            if ($survey && !empty($survey['questions'])) {
                foreach ($survey['questions'] as $index => $question) {
                    include DIGISTORM_SURVEYS_PLUGIN_DIR . 'admin/partials/question-template.php';
                }
            } else {
                $index = 0;
                $question = null;
                include DIGISTORM_SURVEYS_PLUGIN_DIR . 'admin/partials/question-template.php';
            }
            ?>
        </div>

        <p>
            <button type="button" id="digistorm-add-question" class="button button-secondary">
                <span class="dashicons dashicons-plus-alt"></span>
                <?php _e('Ajouter une question', 'digistorm-surveys'); ?>
            </button>
        </p>

        <p class="submit">
            <input type="submit" class="button button-primary button-large" value="<?php echo $is_edit ? __('Mettre à jour', 'digistorm-surveys') : __('Créer le sondage', 'digistorm-surveys'); ?>">
            <a href="<?php echo admin_url('admin.php?page=digistorm-surveys'); ?>" class="button button-secondary button-large">
                <?php _e('Annuler', 'digistorm-surveys'); ?>
            </a>
        </p>
    </form>
</div>

<script type="text/template" id="digistorm-question-template">
<div class="digistorm-question" data-index="{{INDEX}}">
    <div class="digistorm-question-header">
        <span class="dashicons dashicons-menu digistorm-drag-handle"></span>
        <h3><?php _e('Question', 'digistorm-surveys'); ?> <span class="question-number">{{QUESTION_NUMBER}}</span></h3>
        <button type="button" class="button digistorm-remove-question">
            <span class="dashicons dashicons-trash"></span>
            <?php _e('Supprimer', 'digistorm-surveys'); ?>
        </button>
    </div>

    <div class="digistorm-question-content">
        <div class="digistorm-field">
            <label><?php _e('Texte de la question', 'digistorm-surveys'); ?> *</label>
            <input type="text"
                   name="questions[{{INDEX}}][question_text]"
                   class="large-text"
                   placeholder="<?php esc_attr_e('Entrez votre question...', 'digistorm-surveys'); ?>"
                   value=""
                   required>
        </div>

        <div class="digistorm-field">
            <label><?php _e('Choix de réponse', 'digistorm-surveys'); ?></label>
            <div class="digistorm-choices-container">
                <div class="digistorm-choice">
                    <span class="dashicons dashicons-menu digistorm-drag-handle"></span>
                    <input type="text"
                           name="questions[{{INDEX}}][choices][]"
                           class="regular-text"
                           placeholder="<?php esc_attr_e('Texte du choix', 'digistorm-surveys'); ?>">
                    <button type="button" class="button digistorm-remove-choice">
                        <span class="dashicons dashicons-no-alt"></span>
                    </button>
                </div>
                <div class="digistorm-choice">
                    <span class="dashicons dashicons-menu digistorm-drag-handle"></span>
                    <input type="text"
                           name="questions[{{INDEX}}][choices][]"
                           class="regular-text"
                           placeholder="<?php esc_attr_e('Texte du choix', 'digistorm-surveys'); ?>">
                    <button type="button" class="button digistorm-remove-choice">
                        <span class="dashicons dashicons-no-alt"></span>
                    </button>
                </div>
            </div>
            <button type="button" class="button button-small digistorm-add-choice">
                <span class="dashicons dashicons-plus-alt"></span>
                <?php _e('Ajouter un choix', 'digistorm-surveys'); ?>
            </button>
        </div>
    </div>
</div>
</script>

<script type="text/template" id="digistorm-choice-template">
    <div class="digistorm-choice">
        <span class="dashicons dashicons-menu digistorm-drag-handle"></span>
        <input type="text"
               name="questions[{{QUESTION_INDEX}}][choices][]"
               class="regular-text"
               placeholder="<?php esc_attr_e('Texte du choix', 'digistorm-surveys'); ?>"
               value="{{CHOICE_TEXT}}">
        <button type="button" class="button digistorm-remove-choice">
            <span class="dashicons dashicons-no-alt"></span>
        </button>
    </div>
</script>
