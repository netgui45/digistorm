<?php
/**
 * Classe pour gérer les sondages
 */

if (!defined('ABSPATH')) {
    exit;
}

class DigiStorm_Survey {

    /**
     * Créer un nouveau sondage
     */
    public static function create_survey($data) {
        global $wpdb;
        $table_surveys = $wpdb->prefix . 'digistorm_surveys';

        $result = $wpdb->insert(
            $table_surveys,
            array(
                'title' => sanitize_text_field($data['title']),
                'description' => wp_kses_post($data['description']),
                'status' => isset($data['status']) ? sanitize_text_field($data['status']) : 'draft',
                'created_by' => get_current_user_id(),
                'options' => isset($data['options']) ? json_encode($data['options']) : json_encode(array())
            ),
            array('%s', '%s', '%s', '%d', '%s')
        );

        if ($result) {
            return $wpdb->insert_id;
        }

        return false;
    }

    /**
     * Mettre à jour un sondage
     */
    public static function update_survey($survey_id, $data) {
        global $wpdb;
        $table_surveys = $wpdb->prefix . 'digistorm_surveys';

        $update_data = array();
        $update_format = array();

        if (isset($data['title'])) {
            $update_data['title'] = sanitize_text_field($data['title']);
            $update_format[] = '%s';
        }

        if (isset($data['description'])) {
            $update_data['description'] = wp_kses_post($data['description']);
            $update_format[] = '%s';
        }

        if (isset($data['status'])) {
            $update_data['status'] = sanitize_text_field($data['status']);
            $update_format[] = '%s';
        }

        if (isset($data['options'])) {
            $update_data['options'] = json_encode($data['options']);
            $update_format[] = '%s';
        }

        if (empty($update_data)) {
            return false;
        }

        return $wpdb->update(
            $table_surveys,
            $update_data,
            array('id' => $survey_id),
            $update_format,
            array('%d')
        );
    }

    /**
     * Supprimer un sondage et toutes ses données associées
     */
    public static function delete_survey($survey_id) {
        global $wpdb;

        // Supprimer les réponses
        $wpdb->delete(
            $wpdb->prefix . 'digistorm_answers',
            array('vote_id' => $wpdb->get_col($wpdb->prepare(
                "SELECT id FROM {$wpdb->prefix}digistorm_votes WHERE survey_id = %d",
                $survey_id
            ))),
            array('%d')
        );

        // Supprimer les votes
        $wpdb->delete(
            $wpdb->prefix . 'digistorm_votes',
            array('survey_id' => $survey_id),
            array('%d')
        );

        // Supprimer les choix
        $wpdb->delete(
            $wpdb->prefix . 'digistorm_choices',
            array('question_id' => $wpdb->get_col($wpdb->prepare(
                "SELECT id FROM {$wpdb->prefix}digistorm_questions WHERE survey_id = %d",
                $survey_id
            ))),
            array('%d')
        );

        // Supprimer les questions
        $wpdb->delete(
            $wpdb->prefix . 'digistorm_questions',
            array('survey_id' => $survey_id),
            array('%d')
        );

        // Supprimer le sondage
        return $wpdb->delete(
            $wpdb->prefix . 'digistorm_surveys',
            array('id' => $survey_id),
            array('%d')
        );
    }

    /**
     * Récupérer un sondage par ID
     */
    public static function get_survey($survey_id) {
        global $wpdb;
        $table_surveys = $wpdb->prefix . 'digistorm_surveys';

        $survey = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_surveys WHERE id = %d",
            $survey_id
        ), ARRAY_A);

        if (!$survey) {
            return false;
        }

        // Décoder les options
        $survey['options'] = json_decode($survey['options'], true);

        // Récupérer les questions
        $survey['questions'] = self::get_questions($survey_id);

        return $survey;
    }

    /**
     * Récupérer tous les sondages
     */
    public static function get_all_surveys($args = array()) {
        global $wpdb;
        $table_surveys = $wpdb->prefix . 'digistorm_surveys';

        $defaults = array(
            'status' => '',
            'orderby' => 'created_at',
            'order' => 'DESC',
            'limit' => 100,
            'offset' => 0
        );

        $args = wp_parse_args($args, $defaults);

        $where = '';
        if (!empty($args['status'])) {
            $where = $wpdb->prepare(" WHERE status = %s", $args['status']);
        }

        $order = sprintf(
            " ORDER BY %s %s",
            sanitize_sql_orderby($args['orderby']),
            $args['order'] === 'ASC' ? 'ASC' : 'DESC'
        );

        $limit = sprintf(" LIMIT %d OFFSET %d", $args['limit'], $args['offset']);

        $surveys = $wpdb->get_results(
            "SELECT * FROM $table_surveys" . $where . $order . $limit,
            ARRAY_A
        );

        foreach ($surveys as &$survey) {
            $survey['options'] = json_decode($survey['options'], true);
            $survey['questions'] = self::get_questions($survey['id']);
        }

        return $surveys;
    }

    /**
     * Récupérer les questions d'un sondage
     */
    public static function get_questions($survey_id) {
        global $wpdb;
        $table_questions = $wpdb->prefix . 'digistorm_questions';

        $questions = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_questions WHERE survey_id = %d ORDER BY question_order ASC",
            $survey_id
        ), ARRAY_A);

        foreach ($questions as &$question) {
            $question['choices'] = self::get_choices($question['id']);
        }

        return $questions;
    }

    /**
     * Ajouter une question à un sondage
     */
    public static function add_question($survey_id, $question_data) {
        global $wpdb;
        $table_questions = $wpdb->prefix . 'digistorm_questions';

        $result = $wpdb->insert(
            $table_questions,
            array(
                'survey_id' => $survey_id,
                'question_text' => sanitize_textarea_field($question_data['question_text']),
                'question_order' => isset($question_data['question_order']) ? intval($question_data['question_order']) : 0,
                'question_type' => isset($question_data['question_type']) ? sanitize_text_field($question_data['question_type']) : 'radio'
            ),
            array('%d', '%s', '%d', '%s')
        );

        if ($result) {
            return $wpdb->insert_id;
        }

        return false;
    }

    /**
     * Récupérer les choix d'une question
     */
    public static function get_choices($question_id) {
        global $wpdb;
        $table_choices = $wpdb->prefix . 'digistorm_choices';

        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_choices WHERE question_id = %d ORDER BY choice_order ASC",
            $question_id
        ), ARRAY_A);
    }

    /**
     * Ajouter un choix à une question
     */
    public static function add_choice($question_id, $choice_data) {
        global $wpdb;
        $table_choices = $wpdb->prefix . 'digistorm_choices';

        $result = $wpdb->insert(
            $table_choices,
            array(
                'question_id' => $question_id,
                'choice_text' => sanitize_text_field($choice_data['choice_text']),
                'choice_order' => isset($choice_data['choice_order']) ? intval($choice_data['choice_order']) : 0
            ),
            array('%d', '%s', '%d')
        );

        if ($result) {
            return $wpdb->insert_id;
        }

        return false;
    }

    /**
     * Soumettre un vote
     */
    public static function submit_vote($survey_id, $answers) {
        global $wpdb;

        // Vérifier si l'utilisateur a déjà voté
        if (self::has_user_voted($survey_id)) {
            return false;
        }

        $table_votes = $wpdb->prefix . 'digistorm_votes';
        $table_answers = $wpdb->prefix . 'digistorm_answers';

        // Créer un enregistrement de vote
        $session_id = self::get_session_id();
        $user_id = get_current_user_id();
        $user_ip = self::get_user_ip();
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field($_SERVER['HTTP_USER_AGENT']) : '';

        $result = $wpdb->insert(
            $table_votes,
            array(
                'survey_id' => $survey_id,
                'user_id' => $user_id > 0 ? $user_id : null,
                'user_ip' => $user_ip,
                'user_agent' => $user_agent,
                'session_id' => $session_id
            ),
            array('%d', '%d', '%s', '%s', '%s')
        );

        if (!$result) {
            return false;
        }

        $vote_id = $wpdb->insert_id;

        // Enregistrer les réponses
        foreach ($answers as $question_id => $answer) {
            if (is_array($answer)) {
                // Réponses multiples
                foreach ($answer as $choice_id) {
                    $wpdb->insert(
                        $table_answers,
                        array(
                            'vote_id' => $vote_id,
                            'question_id' => intval($question_id),
                            'choice_id' => intval($choice_id)
                        ),
                        array('%d', '%d', '%d')
                    );
                }
            } else {
                // Réponse unique
                $wpdb->insert(
                    $table_answers,
                    array(
                        'vote_id' => $vote_id,
                        'question_id' => intval($question_id),
                        'choice_id' => intval($answer)
                    ),
                    array('%d', '%d', '%d')
                );
            }
        }

        // Sauvegarder dans le cookie/session que l'utilisateur a voté
        self::mark_user_voted($survey_id);

        return true;
    }

    /**
     * Récupérer les résultats d'un sondage
     */
    public static function get_results($survey_id) {
        global $wpdb;

        $survey = self::get_survey($survey_id);
        if (!$survey) {
            return false;
        }

        $results = array(
            'total_votes' => 0,
            'questions' => array()
        );

        // Compter le nombre total de votes
        $table_votes = $wpdb->prefix . 'digistorm_votes';
        $results['total_votes'] = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_votes WHERE survey_id = %d",
            $survey_id
        ));

        // Pour chaque question, compter les votes par choix
        foreach ($survey['questions'] as $question) {
            $question_results = array(
                'question_id' => $question['id'],
                'question_text' => $question['question_text'],
                'choices' => array()
            );

            foreach ($question['choices'] as $choice) {
                $table_answers = $wpdb->prefix . 'digistorm_answers';
                $count = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM $table_answers
                    WHERE question_id = %d AND choice_id = %d",
                    $question['id'],
                    $choice['id']
                ));

                $percentage = $results['total_votes'] > 0
                    ? round(($count / $results['total_votes']) * 100, 1)
                    : 0;

                $question_results['choices'][] = array(
                    'choice_id' => $choice['id'],
                    'choice_text' => $choice['choice_text'],
                    'votes' => intval($count),
                    'percentage' => $percentage
                );
            }

            $results['questions'][] = $question_results;
        }

        return $results;
    }

    /**
     * Vérifier si l'utilisateur a déjà voté
     */
    public static function has_user_voted($survey_id) {
        // Vérifier dans les cookies
        $cookie_name = 'digistorm_voted_' . $survey_id;
        if (isset($_COOKIE[$cookie_name])) {
            return true;
        }

        // Vérifier dans la base de données pour les utilisateurs connectés
        if (is_user_logged_in()) {
            global $wpdb;
            $table_votes = $wpdb->prefix . 'digistorm_votes';
            $count = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table_votes WHERE survey_id = %d AND user_id = %d",
                $survey_id,
                get_current_user_id()
            ));
            return $count > 0;
        }

        // Vérifier par IP et session
        global $wpdb;
        $table_votes = $wpdb->prefix . 'digistorm_votes';
        $session_id = self::get_session_id();
        $count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_votes WHERE survey_id = %d AND session_id = %s",
            $survey_id,
            $session_id
        ));

        return $count > 0;
    }

    /**
     * Marquer que l'utilisateur a voté
     */
    private static function mark_user_voted($survey_id) {
        $cookie_name = 'digistorm_voted_' . $survey_id;
        setcookie($cookie_name, '1', time() + (365 * 24 * 60 * 60), '/'); // 1 an
    }

    /**
     * Obtenir l'ID de session de l'utilisateur
     */
    private static function get_session_id() {
        if (!session_id()) {
            session_start();
        }
        return session_id();
    }

    /**
     * Obtenir l'IP de l'utilisateur
     */
    private static function get_user_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return sanitize_text_field($_SERVER['HTTP_CLIENT_IP']);
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return sanitize_text_field($_SERVER['HTTP_X_FORWARDED_FOR']);
        } else {
            return sanitize_text_field($_SERVER['REMOTE_ADDR']);
        }
    }

    /**
     * API REST - Récupérer tous les sondages
     */
    public static function get_all_surveys_api($request) {
        $surveys = self::get_all_surveys(array(
            'status' => 'published'
        ));
        return rest_ensure_response($surveys);
    }

    /**
     * API REST - Récupérer un sondage
     */
    public static function get_survey_api($request) {
        $survey_id = $request->get_param('id');
        $survey = self::get_survey($survey_id);

        if (!$survey) {
            return new WP_Error('not_found', __('Sondage introuvable', 'digistorm-surveys'), array('status' => 404));
        }

        return rest_ensure_response($survey);
    }

    /**
     * API REST - Soumettre un vote
     */
    public static function submit_vote_api($request) {
        $survey_id = $request->get_param('id');
        $answers = $request->get_json_params();

        $result = self::submit_vote($survey_id, $answers);

        if ($result) {
            return rest_ensure_response(array(
                'success' => true,
                'message' => __('Vote enregistré avec succès', 'digistorm-surveys'),
                'results' => self::get_results($survey_id)
            ));
        }

        return new WP_Error('vote_failed', __('Impossible d\'enregistrer le vote', 'digistorm-surveys'), array('status' => 400));
    }

    /**
     * API REST - Récupérer les résultats
     */
    public static function get_results_api($request) {
        $survey_id = $request->get_param('id');
        $results = self::get_results($survey_id);

        if ($results === false) {
            return new WP_Error('not_found', __('Sondage introuvable', 'digistorm-surveys'), array('status' => 404));
        }

        return rest_ensure_response($results);
    }
}
