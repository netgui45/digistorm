<?php
/**
 * Template d'affichage d'un sondage (frontend)
 */

if (!defined('ABSPATH')) {
    exit;
}

$show_results = $atts['show_results'];
$has_voted = DigiStorm_Survey::has_user_voted($survey['id']);
?>

<div class="digistorm-survey-container" data-survey-id="<?php echo esc_attr($survey['id']); ?>" data-show-results="<?php echo esc_attr($show_results); ?>">
    <div class="digistorm-survey-header">
        <h2 class="digistorm-survey-title"><?php echo esc_html($survey['title']); ?></h2>
        <?php if (!empty($survey['description'])) : ?>
            <div class="digistorm-survey-description">
                <?php echo wp_kses_post($survey['description']); ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!$has_voted || $show_results === 'never') : ?>
        <!-- Formulaire de vote -->
        <form class="digistorm-survey-form" data-survey-id="<?php echo esc_attr($survey['id']); ?>">
            <?php foreach ($survey['questions'] as $index => $question) : ?>
                <div class="digistorm-question-block" data-question-id="<?php echo esc_attr($question['id']); ?>">
                    <div class="digistorm-question-header">
                        <span class="digistorm-question-number"><?php echo esc_html($index + 1); ?>.</span>
                        <h3 class="digistorm-question-text"><?php echo esc_html($question['question_text']); ?></h3>
                    </div>

                    <div class="digistorm-choices">
                        <?php foreach ($question['choices'] as $choice) : ?>
                            <label class="digistorm-choice-label">
                                <input type="radio"
                                       name="question_<?php echo esc_attr($question['id']); ?>"
                                       value="<?php echo esc_attr($choice['id']); ?>"
                                       class="digistorm-choice-input"
                                       required>
                                <span class="digistorm-choice-text"><?php echo esc_html($choice['choice_text']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="digistorm-survey-footer">
                <button type="submit" class="digistorm-submit-button">
                    <span class="digistorm-button-text"><?php _e('Voter', 'digistorm-surveys'); ?></span>
                    <span class="digistorm-button-loader" style="display: none;">
                        <span class="digistorm-spinner"></span>
                        <?php _e('Envoi...', 'digistorm-surveys'); ?>
                    </span>
                </button>
            </div>

            <div class="digistorm-message" style="display: none;"></div>
        </form>
    <?php endif; ?>

    <?php if ($has_voted && ($show_results === 'always' || $show_results === 'after_vote')) : ?>
        <!-- Affichage des résultats -->
        <div class="digistorm-results-container">
            <div class="digistorm-results-header">
                <h3><?php _e('Résultats du sondage', 'digistorm-surveys'); ?></h3>
                <p class="digistorm-total-votes">
                    <?php
                    $results = DigiStorm_Survey::get_results($survey['id']);
                    printf(
                        _n('%s vote', '%s votes', $results['total_votes'], 'digistorm-surveys'),
                        '<strong>' . number_format_i18n($results['total_votes']) . '</strong>'
                    );
                    ?>
                </p>
            </div>

            <div class="digistorm-results-questions">
                <?php include DIGISTORM_SURVEYS_PLUGIN_DIR . 'public/survey-results.php'; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($has_voted && $show_results === 'never') : ?>
        <div class="digistorm-thank-you">
            <div class="digistorm-thank-you-icon">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                    <circle cx="24" cy="24" r="22" stroke="currentColor" stroke-width="3"/>
                    <path d="M14 24l8 8 16-16" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3><?php _e('Merci pour votre participation !', 'digistorm-surveys'); ?></h3>
            <p><?php _e('Votre vote a bien été enregistré.', 'digistorm-surveys'); ?></p>
        </div>
    <?php endif; ?>
</div>
