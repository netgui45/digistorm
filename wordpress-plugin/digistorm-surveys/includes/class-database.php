<?php
/**
 * Gestion de la base de données pour DigiStorm Surveys
 */

if (!defined('ABSPATH')) {
    exit;
}

class DigiStorm_Database {

    /**
     * Créer les tables nécessaires
     */
    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        // Table des sondages
        $table_surveys = $wpdb->prefix . 'digistorm_surveys';
        $sql_surveys = "CREATE TABLE IF NOT EXISTS $table_surveys (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL,
            description text,
            status varchar(20) DEFAULT 'draft',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            created_by bigint(20) unsigned,
            options longtext,
            PRIMARY KEY (id),
            KEY created_by (created_by),
            KEY status (status)
        ) $charset_collate;";

        // Table des questions
        $table_questions = $wpdb->prefix . 'digistorm_questions';
        $sql_questions = "CREATE TABLE IF NOT EXISTS $table_questions (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            survey_id bigint(20) unsigned NOT NULL,
            question_text text NOT NULL,
            question_order int(11) DEFAULT 0,
            question_type varchar(50) DEFAULT 'radio',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY survey_id (survey_id),
            KEY question_order (question_order)
        ) $charset_collate;";

        // Table des choix de réponse
        $table_choices = $wpdb->prefix . 'digistorm_choices';
        $sql_choices = "CREATE TABLE IF NOT EXISTS $table_choices (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            question_id bigint(20) unsigned NOT NULL,
            choice_text text NOT NULL,
            choice_order int(11) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY question_id (question_id),
            KEY choice_order (choice_order)
        ) $charset_collate;";

        // Table des votes
        $table_votes = $wpdb->prefix . 'digistorm_votes';
        $sql_votes = "CREATE TABLE IF NOT EXISTS $table_votes (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            survey_id bigint(20) unsigned NOT NULL,
            user_id bigint(20) unsigned DEFAULT NULL,
            user_ip varchar(45),
            user_agent text,
            voted_at datetime DEFAULT CURRENT_TIMESTAMP,
            session_id varchar(255),
            PRIMARY KEY (id),
            KEY survey_id (survey_id),
            KEY user_id (user_id),
            KEY session_id (session_id)
        ) $charset_collate;";

        // Table des réponses
        $table_answers = $wpdb->prefix . 'digistorm_answers';
        $sql_answers = "CREATE TABLE IF NOT EXISTS $table_answers (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            vote_id bigint(20) unsigned NOT NULL,
            question_id bigint(20) unsigned NOT NULL,
            choice_id bigint(20) unsigned DEFAULT NULL,
            answer_text text,
            answered_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY vote_id (vote_id),
            KEY question_id (question_id),
            KEY choice_id (choice_id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_surveys);
        dbDelta($sql_questions);
        dbDelta($sql_choices);
        dbDelta($sql_votes);
        dbDelta($sql_answers);

        // Mettre à jour la version de la base de données
        update_option('digistorm_surveys_db_version', DIGISTORM_SURVEYS_VERSION);
    }

    /**
     * Supprimer les tables (désinstallation complète)
     */
    public static function drop_tables() {
        global $wpdb;

        $tables = array(
            $wpdb->prefix . 'digistorm_answers',
            $wpdb->prefix . 'digistorm_votes',
            $wpdb->prefix . 'digistorm_choices',
            $wpdb->prefix . 'digistorm_questions',
            $wpdb->prefix . 'digistorm_surveys'
        );

        foreach ($tables as $table) {
            $wpdb->query("DROP TABLE IF EXISTS $table");
        }

        delete_option('digistorm_surveys_db_version');
    }
}
