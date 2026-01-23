<?php
/**
 * Template d'affichage des résultats
 */

if (!defined('ABSPATH')) {
    exit;
}

$results = DigiStorm_Survey::get_results($survey['id']);

if (!$results || empty($results['questions'])) {
    return;
}
?>

<?php foreach ($results['questions'] as $index => $question_result) : ?>
    <div class="digistorm-result-question">
        <div class="digistorm-result-question-header">
            <span class="digistorm-result-question-number"><?php echo esc_html($index + 1); ?>.</span>
            <h4 class="digistorm-result-question-text"><?php echo esc_html($question_result['question_text']); ?></h4>
        </div>

        <div class="digistorm-result-choices">
            <?php
            // Trouver le choix avec le plus de votes
            $max_votes = 0;
            foreach ($question_result['choices'] as $choice) {
                if ($choice['votes'] > $max_votes) {
                    $max_votes = $choice['votes'];
                }
            }
            ?>

            <?php foreach ($question_result['choices'] as $choice) : ?>
                <?php
                $is_leader = ($choice['votes'] === $max_votes && $max_votes > 0);
                $bar_width = $results['total_votes'] > 0
                    ? ($choice['votes'] / $results['total_votes']) * 100
                    : 0;
                ?>
                <div class="digistorm-result-choice <?php echo $is_leader ? 'digistorm-leader' : ''; ?>">
                    <div class="digistorm-result-choice-header">
                        <span class="digistorm-result-choice-text"><?php echo esc_html($choice['choice_text']); ?></span>
                        <span class="digistorm-result-choice-stats">
                            <span class="digistorm-result-votes"><?php echo esc_html($choice['votes']); ?></span>
                            <span class="digistorm-result-percentage">(<?php echo esc_html($choice['percentage']); ?>%)</span>
                        </span>
                    </div>
                    <div class="digistorm-result-bar-container">
                        <div class="digistorm-result-bar" style="width: <?php echo esc_attr($bar_width); ?>%;">
                            <div class="digistorm-result-bar-fill"></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>
