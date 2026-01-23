<?php
/**
 * Template pour une question
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="digistorm-question" data-index="<?php echo esc_attr($index); ?>">
    <div class="digistorm-question-header">
        <span class="dashicons dashicons-menu digistorm-drag-handle"></span>
        <h3><?php printf(__('Question %s', 'digistorm-surveys'), '<span class="question-number">' . ($index + 1) . '</span>'); ?></h3>
        <button type="button" class="button digistorm-remove-question">
            <span class="dashicons dashicons-trash"></span>
            <?php _e('Supprimer', 'digistorm-surveys'); ?>
        </button>
    </div>

    <div class="digistorm-question-content">
        <div class="digistorm-field">
            <label><?php _e('Texte de la question', 'digistorm-surveys'); ?> *</label>
            <input type="text"
                   name="questions[<?php echo esc_attr($index); ?>][question_text]"
                   class="large-text"
                   placeholder="<?php esc_attr_e('Entrez votre question...', 'digistorm-surveys'); ?>"
                   value="<?php echo $question ? esc_attr($question['question_text']) : ''; ?>"
                   required>
        </div>

        <div class="digistorm-field">
            <label><?php _e('Choix de réponse', 'digistorm-surveys'); ?></label>
            <div class="digistorm-choices-container">
                <?php
                if ($question && !empty($question['choices'])) {
                    foreach ($question['choices'] as $choice) {
                        ?>
                        <div class="digistorm-choice">
                            <span class="dashicons dashicons-menu digistorm-drag-handle"></span>
                            <input type="text"
                                   name="questions[<?php echo esc_attr($index); ?>][choices][]"
                                   class="regular-text"
                                   placeholder="<?php esc_attr_e('Texte du choix', 'digistorm-surveys'); ?>"
                                   value="<?php echo esc_attr($choice['choice_text']); ?>">
                            <button type="button" class="button digistorm-remove-choice">
                                <span class="dashicons dashicons-no-alt"></span>
                            </button>
                        </div>
                        <?php
                    }
                } else {
                    // Au moins 2 choix par défaut
                    for ($i = 0; $i < 2; $i++) {
                        ?>
                        <div class="digistorm-choice">
                            <span class="dashicons dashicons-menu digistorm-drag-handle"></span>
                            <input type="text"
                                   name="questions[<?php echo esc_attr($index); ?>][choices][]"
                                   class="regular-text"
                                   placeholder="<?php esc_attr_e('Texte du choix', 'digistorm-surveys'); ?>">
                            <button type="button" class="button digistorm-remove-choice">
                                <span class="dashicons dashicons-no-alt"></span>
                            </button>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
            <button type="button" class="button button-small digistorm-add-choice">
                <span class="dashicons dashicons-plus-alt"></span>
                <?php _e('Ajouter un choix', 'digistorm-surveys'); ?>
            </button>
        </div>
    </div>
</div>
