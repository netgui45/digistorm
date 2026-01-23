<?php
/**
 * Page d'administration principale - Liste des sondages
 */

if (!defined('ABSPATH')) {
    exit;
}

// Gérer les actions
if (isset($_GET['action']) && isset($_GET['survey_id']) && isset($_GET['_wpnonce'])) {
    $action = sanitize_text_field($_GET['action']);
    $survey_id = intval($_GET['survey_id']);

    if (wp_verify_nonce($_GET['_wpnonce'], 'digistorm_survey_action')) {
        switch ($action) {
            case 'delete':
                if (DigiStorm_Survey::delete_survey($survey_id)) {
                    echo '<div class="notice notice-success"><p>' . __('Sondage supprimé avec succès', 'digistorm-surveys') . '</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>' . __('Erreur lors de la suppression', 'digistorm-surveys') . '</p></div>';
                }
                break;

            case 'publish':
                if (DigiStorm_Survey::update_survey($survey_id, array('status' => 'published'))) {
                    echo '<div class="notice notice-success"><p>' . __('Sondage publié', 'digistorm-surveys') . '</p></div>';
                }
                break;

            case 'draft':
                if (DigiStorm_Survey::update_survey($survey_id, array('status' => 'draft'))) {
                    echo '<div class="notice notice-success"><p>' . __('Sondage mis en brouillon', 'digistorm-surveys') . '</p></div>';
                }
                break;
        }
    }
}

// Récupérer tous les sondages
$surveys = DigiStorm_Survey::get_all_surveys();
?>

<div class="wrap digistorm-admin-wrap">
    <h1 class="wp-heading-inline">
        <?php _e('Sondages DigiStorm', 'digistorm-surveys'); ?>
    </h1>
    <a href="<?php echo admin_url('admin.php?page=digistorm-surveys-add'); ?>" class="page-title-action">
        <?php _e('Ajouter un sondage', 'digistorm-surveys'); ?>
    </a>
    <a href="<?php echo admin_url('admin.php?page=digistorm-surveys-import'); ?>" class="page-title-action">
        <?php _e('Importer un sondage', 'digistorm-surveys'); ?>
    </a>
    <hr class="wp-header-end">

    <?php if (empty($surveys)) : ?>
        <div class="digistorm-empty-state">
            <div class="digistorm-empty-icon">
                <span class="dashicons dashicons-chart-bar"></span>
            </div>
            <h2><?php _e('Aucun sondage pour le moment', 'digistorm-surveys'); ?></h2>
            <p><?php _e('Créez votre premier sondage pour commencer à collecter des avis.', 'digistorm-surveys'); ?></p>
            <p>
                <a href="<?php echo admin_url('admin.php?page=digistorm-surveys-add'); ?>" class="button button-primary button-large">
                    <?php _e('Créer un sondage', 'digistorm-surveys'); ?>
                </a>
                <a href="<?php echo admin_url('admin.php?page=digistorm-surveys-import'); ?>" class="button button-secondary button-large">
                    <?php _e('Importer un sondage', 'digistorm-surveys'); ?>
                </a>
            </p>
        </div>
    <?php else : ?>
        <table class="wp-list-table widefat fixed striped digistorm-surveys-table">
            <thead>
                <tr>
                    <th scope="col" class="column-title column-primary"><?php _e('Titre', 'digistorm-surveys'); ?></th>
                    <th scope="col" class="column-questions"><?php _e('Questions', 'digistorm-surveys'); ?></th>
                    <th scope="col" class="column-votes"><?php _e('Votes', 'digistorm-surveys'); ?></th>
                    <th scope="col" class="column-status"><?php _e('Statut', 'digistorm-surveys'); ?></th>
                    <th scope="col" class="column-date"><?php _e('Date', 'digistorm-surveys'); ?></th>
                    <th scope="col" class="column-shortcode"><?php _e('Shortcode', 'digistorm-surveys'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($surveys as $survey) :
                    $results = DigiStorm_Survey::get_results($survey['id']);
                    $total_votes = $results ? $results['total_votes'] : 0;
                    $question_count = count($survey['questions']);
                    $edit_url = admin_url('admin.php?page=digistorm-surveys-add&survey_id=' . $survey['id']);
                    $delete_url = wp_nonce_url(
                        admin_url('admin.php?page=digistorm-surveys&action=delete&survey_id=' . $survey['id']),
                        'digistorm_survey_action'
                    );
                    $publish_url = wp_nonce_url(
                        admin_url('admin.php?page=digistorm-surveys&action=publish&survey_id=' . $survey['id']),
                        'digistorm_survey_action'
                    );
                    $draft_url = wp_nonce_url(
                        admin_url('admin.php?page=digistorm-surveys&action=draft&survey_id=' . $survey['id']),
                        'digistorm_survey_action'
                    );
                ?>
                    <tr>
                        <td class="column-title column-primary" data-colname="<?php _e('Titre', 'digistorm-surveys'); ?>">
                            <strong>
                                <a href="<?php echo esc_url($edit_url); ?>" class="row-title">
                                    <?php echo esc_html($survey['title']); ?>
                                </a>
                            </strong>
                            <div class="row-actions">
                                <span class="edit">
                                    <a href="<?php echo esc_url($edit_url); ?>"><?php _e('Modifier', 'digistorm-surveys'); ?></a> |
                                </span>
                                <span class="trash">
                                    <a href="<?php echo esc_url($delete_url); ?>"
                                       onclick="return confirm('<?php esc_attr_e('Êtes-vous sûr de vouloir supprimer ce sondage ?', 'digistorm-surveys'); ?>');">
                                        <?php _e('Supprimer', 'digistorm-surveys'); ?>
                                    </a> |
                                </span>
                                <?php if ($survey['status'] === 'published') : ?>
                                    <span class="draft">
                                        <a href="<?php echo esc_url($draft_url); ?>"><?php _e('Mettre en brouillon', 'digistorm-surveys'); ?></a>
                                    </span>
                                <?php else : ?>
                                    <span class="publish">
                                        <a href="<?php echo esc_url($publish_url); ?>"><?php _e('Publier', 'digistorm-surveys'); ?></a>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <button type="button" class="toggle-row"><span class="screen-reader-text"><?php _e('Afficher plus de détails', 'digistorm-surveys'); ?></span></button>
                        </td>
                        <td class="column-questions" data-colname="<?php _e('Questions', 'digistorm-surveys'); ?>">
                            <?php echo esc_html($question_count); ?>
                        </td>
                        <td class="column-votes" data-colname="<?php _e('Votes', 'digistorm-surveys'); ?>">
                            <strong><?php echo esc_html($total_votes); ?></strong>
                        </td>
                        <td class="column-status" data-colname="<?php _e('Statut', 'digistorm-surveys'); ?>">
                            <?php if ($survey['status'] === 'published') : ?>
                                <span class="digistorm-status digistorm-status-published">
                                    <?php _e('Publié', 'digistorm-surveys'); ?>
                                </span>
                            <?php else : ?>
                                <span class="digistorm-status digistorm-status-draft">
                                    <?php _e('Brouillon', 'digistorm-surveys'); ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="column-date" data-colname="<?php _e('Date', 'digistorm-surveys'); ?>">
                            <?php echo esc_html(date_i18n(get_option('date_format'), strtotime($survey['created_at']))); ?>
                        </td>
                        <td class="column-shortcode" data-colname="<?php _e('Shortcode', 'digistorm-surveys'); ?>">
                            <code class="digistorm-shortcode" onclick="this.select();" readonly>
                                [digistorm_survey id="<?php echo esc_attr($survey['id']); ?>"]
                            </code>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
