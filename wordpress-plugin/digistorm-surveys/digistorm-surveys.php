<?php
/**
 * Plugin Name: DigiStorm Surveys
 * Plugin URI: https://digistorm.app
 * Description: Créez et intégrez des sondages élégants dans votre site WordPress. Importez facilement des sondages depuis Claude ou Grok.
 * Version: 1.0.0
 * Author: DigiStorm
 * Author URI: https://digistorm.app
 * License: GPL v2 or later
 * Text Domain: digistorm-surveys
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

// Définir les constantes
define('DIGISTORM_SURVEYS_VERSION', '1.0.0');
define('DIGISTORM_SURVEYS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('DIGISTORM_SURVEYS_PLUGIN_URL', plugin_dir_url(__FILE__));

// Inclure les classes nécessaires
require_once DIGISTORM_SURVEYS_PLUGIN_DIR . 'includes/class-database.php';
require_once DIGISTORM_SURVEYS_PLUGIN_DIR . 'includes/class-survey.php';
require_once DIGISTORM_SURVEYS_PLUGIN_DIR . 'includes/class-importer.php';

/**
 * Classe principale du plugin
 */
class DigiStorm_Surveys {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Activation et désactivation
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        // Initialisation
        add_action('plugins_loaded', array($this, 'init'));

        // Menu admin
        add_action('admin_menu', array($this, 'add_admin_menu'));

        // Scripts et styles admin
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));

        // Scripts et styles frontend
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));

        // Shortcode
        add_shortcode('digistorm_survey', array($this, 'survey_shortcode'));

        // API REST
        add_action('rest_api_init', array($this, 'register_rest_routes'));

        // AJAX handlers
        add_action('wp_ajax_digistorm_submit_vote', array($this, 'handle_submit_vote'));
        add_action('wp_ajax_nopriv_digistorm_submit_vote', array($this, 'handle_submit_vote'));
        add_action('wp_ajax_digistorm_get_results', array($this, 'handle_get_results'));
        add_action('wp_ajax_nopriv_digistorm_get_results', array($this, 'handle_get_results'));
    }

    /**
     * Activation du plugin
     */
    public function activate() {
        DigiStorm_Database::create_tables();
        flush_rewrite_rules();
    }

    /**
     * Désactivation du plugin
     */
    public function deactivate() {
        flush_rewrite_rules();
    }

    /**
     * Initialisation
     */
    public function init() {
        load_plugin_textdomain('digistorm-surveys', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    /**
     * Ajouter le menu admin
     */
    public function add_admin_menu() {
        add_menu_page(
            __('DigiStorm Surveys', 'digistorm-surveys'),
            __('Sondages', 'digistorm-surveys'),
            'manage_options',
            'digistorm-surveys',
            array($this, 'render_admin_page'),
            'dashicons-chart-bar',
            30
        );

        add_submenu_page(
            'digistorm-surveys',
            __('Tous les sondages', 'digistorm-surveys'),
            __('Tous les sondages', 'digistorm-surveys'),
            'manage_options',
            'digistorm-surveys',
            array($this, 'render_admin_page')
        );

        add_submenu_page(
            'digistorm-surveys',
            __('Ajouter un sondage', 'digistorm-surveys'),
            __('Ajouter un sondage', 'digistorm-surveys'),
            'manage_options',
            'digistorm-surveys-add',
            array($this, 'render_add_survey_page')
        );

        add_submenu_page(
            'digistorm-surveys',
            __('Importer un sondage', 'digistorm-surveys'),
            __('Importer un sondage', 'digistorm-surveys'),
            'manage_options',
            'digistorm-surveys-import',
            array($this, 'render_import_page')
        );
    }

    /**
     * Charger les assets admin
     */
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'digistorm-surveys') === false) {
            return;
        }

        wp_enqueue_style(
            'digistorm-surveys-admin',
            DIGISTORM_SURVEYS_PLUGIN_URL . 'admin/admin-styles.css',
            array(),
            DIGISTORM_SURVEYS_VERSION
        );

        wp_enqueue_script(
            'digistorm-surveys-admin',
            DIGISTORM_SURVEYS_PLUGIN_URL . 'admin/admin-scripts.js',
            array('jquery'),
            DIGISTORM_SURVEYS_VERSION,
            true
        );

        wp_localize_script('digistorm-surveys-admin', 'digiStormAdmin', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('digistorm_admin_nonce')
        ));
    }

    /**
     * Charger les assets frontend
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'digistorm-surveys-frontend',
            DIGISTORM_SURVEYS_PLUGIN_URL . 'public/survey-styles.css',
            array(),
            DIGISTORM_SURVEYS_VERSION
        );

        wp_enqueue_script(
            'digistorm-surveys-frontend',
            DIGISTORM_SURVEYS_PLUGIN_URL . 'public/survey-scripts.js',
            array('jquery'),
            DIGISTORM_SURVEYS_VERSION,
            true
        );

        wp_localize_script('digistorm-surveys-frontend', 'digiStorm', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('digistorm_vote_nonce'),
            'restUrl' => rest_url('digistorm/v1/'),
            'restNonce' => wp_create_nonce('wp_rest'),
            'i18n' => array(
                'pleaseAnswerAll' => __('Veuillez répondre à toutes les questions.', 'digistorm-surveys'),
                'voteSuccess' => __('Vote enregistré avec succès !', 'digistorm-surveys'),
                'voteError' => __('Erreur lors de l\'enregistrement du vote.', 'digistorm-surveys'),
                'networkError' => __('Erreur réseau. Veuillez réessayer.', 'digistorm-surveys'),
                'results' => __('Résultats du sondage', 'digistorm-surveys'),
                'thankYou' => __('Merci pour votre participation !', 'digistorm-surveys'),
                'voteRecorded' => __('Votre vote a bien été enregistré.', 'digistorm-surveys')
            )
        ));
    }

    /**
     * Shortcode pour afficher un sondage
     */
    public function survey_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
            'show_results' => 'after_vote', // 'always', 'after_vote', 'never'
        ), $atts);

        $survey_id = intval($atts['id']);
        if ($survey_id <= 0) {
            return '<p>' . __('ID de sondage invalide', 'digistorm-surveys') . '</p>';
        }

        $survey = DigiStorm_Survey::get_survey($survey_id);
        if (!$survey) {
            return '<p>' . __('Sondage introuvable', 'digistorm-surveys') . '</p>';
        }

        // Passer les paramètres au JavaScript
        wp_localize_script('digistorm-surveys-frontend', 'digiStormSurvey_' . $survey_id, array(
            'showResults' => $atts['show_results']
        ));

        ob_start();
        include DIGISTORM_SURVEYS_PLUGIN_DIR . 'public/survey-display.php';
        return ob_get_clean();
    }

    /**
     * Enregistrer les routes REST API
     */
    public function register_rest_routes() {
        register_rest_route('digistorm/v1', '/surveys', array(
            'methods' => 'GET',
            'callback' => array('DigiStorm_Survey', 'get_all_surveys_api'),
            'permission_callback' => '__return_true'
        ));

        register_rest_route('digistorm/v1', '/surveys/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array('DigiStorm_Survey', 'get_survey_api'),
            'permission_callback' => '__return_true'
        ));

        register_rest_route('digistorm/v1', '/surveys/(?P<id>\d+)/vote', array(
            'methods' => 'POST',
            'callback' => array('DigiStorm_Survey', 'submit_vote_api'),
            'permission_callback' => '__return_true'
        ));

        register_rest_route('digistorm/v1', '/surveys/(?P<id>\d+)/results', array(
            'methods' => 'GET',
            'callback' => array('DigiStorm_Survey', 'get_results_api'),
            'permission_callback' => '__return_true'
        ));
    }

    /**
     * Handler AJAX pour soumettre un vote
     */
    public function handle_submit_vote() {
        check_ajax_referer('digistorm_vote_nonce', 'nonce');

        $survey_id = isset($_POST['survey_id']) ? intval($_POST['survey_id']) : 0;
        $answers = isset($_POST['answers']) ? $_POST['answers'] : array();

        $result = DigiStorm_Survey::submit_vote($survey_id, $answers);

        if ($result) {
            wp_send_json_success(array(
                'message' => __('Vote enregistré avec succès', 'digistorm-surveys'),
                'results' => DigiStorm_Survey::get_results($survey_id)
            ));
        } else {
            wp_send_json_error(array(
                'message' => __('Erreur lors de l\'enregistrement du vote', 'digistorm-surveys')
            ));
        }
    }

    /**
     * Handler AJAX pour récupérer les résultats
     */
    public function handle_get_results() {
        check_ajax_referer('digistorm_vote_nonce', 'nonce');

        $survey_id = isset($_POST['survey_id']) ? intval($_POST['survey_id']) : 0;
        $results = DigiStorm_Survey::get_results($survey_id);

        if ($results !== false) {
            wp_send_json_success($results);
        } else {
            wp_send_json_error(array(
                'message' => __('Impossible de récupérer les résultats', 'digistorm-surveys')
            ));
        }
    }

    /**
     * Afficher la page admin principale
     */
    public function render_admin_page() {
        include DIGISTORM_SURVEYS_PLUGIN_DIR . 'admin/admin-page.php';
    }

    /**
     * Afficher la page d'ajout de sondage
     */
    public function render_add_survey_page() {
        include DIGISTORM_SURVEYS_PLUGIN_DIR . 'admin/add-survey-page.php';
    }

    /**
     * Afficher la page d'import
     */
    public function render_import_page() {
        include DIGISTORM_SURVEYS_PLUGIN_DIR . 'admin/import-page.php';
    }
}

// Initialiser le plugin
DigiStorm_Surveys::get_instance();
