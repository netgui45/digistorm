<?php
/**
 * Classe pour importer des sondages depuis Claude/Grok
 */

if (!defined('ABSPATH')) {
    exit;
}

class DigiStorm_Importer {

    /**
     * Importer un sondage depuis JSON
     */
    public static function import_from_json($json_string) {
        $data = json_decode($json_string, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return new WP_Error('invalid_json', __('Format JSON invalide', 'digistorm-surveys'));
        }

        return self::import_survey_data($data);
    }

    /**
     * Importer un sondage depuis YAML (nécessite une bibliothèque YAML)
     */
    public static function import_from_yaml($yaml_string) {
        // Pour simplifier, on peut convertir YAML en JSON manuellement
        // ou utiliser une bibliothèque comme symfony/yaml

        // Conversion basique YAML vers tableau
        $data = self::parse_simple_yaml($yaml_string);

        if (is_wp_error($data)) {
            return $data;
        }

        return self::import_survey_data($data);
    }

    /**
     * Parser YAML simple (questions et réponses)
     */
    private static function parse_simple_yaml($yaml_string) {
        $lines = explode("\n", $yaml_string);
        $data = array(
            'title' => '',
            'description' => '',
            'questions' => array()
        );

        $current_question = null;
        $in_choices = false;

        foreach ($lines as $line) {
            $line = trim($line);

            if (empty($line) || $line[0] === '#') {
                continue;
            }

            // Titre du sondage
            if (preg_match('/^(?:title|titre):\s*(.+)$/i', $line, $matches)) {
                $data['title'] = trim($matches[1], '"\'');
                continue;
            }

            // Description
            if (preg_match('/^(?:description):\s*(.+)$/i', $line, $matches)) {
                $data['description'] = trim($matches[1], '"\'');
                continue;
            }

            // Question
            if (preg_match('/^-\s+(?:question|q):\s*(.+)$/i', $line, $matches)) {
                if ($current_question !== null) {
                    $data['questions'][] = $current_question;
                }
                $current_question = array(
                    'question_text' => trim($matches[1], '"\''),
                    'question_type' => 'radio',
                    'choices' => array()
                );
                $in_choices = false;
                continue;
            }

            // Début des choix
            if (preg_match('/^\s+(?:choices|réponses|reponses):\s*$/i', $line)) {
                $in_choices = true;
                continue;
            }

            // Choix de réponse
            if ($in_choices && preg_match('/^\s+-\s*(.+)$/i', $line, $matches)) {
                if ($current_question !== null) {
                    $current_question['choices'][] = array(
                        'choice_text' => trim($matches[1], '"\'')
                    );
                }
                continue;
            }
        }

        // Ajouter la dernière question
        if ($current_question !== null) {
            $data['questions'][] = $current_question;
        }

        if (empty($data['title']) || empty($data['questions'])) {
            return new WP_Error('invalid_format', __('Format de sondage invalide', 'digistorm-surveys'));
        }

        return $data;
    }

    /**
     * Importer les données du sondage
     */
    private static function import_survey_data($data) {
        // Valider les données
        if (!isset($data['title']) || empty($data['title'])) {
            return new WP_Error('missing_title', __('Le titre du sondage est requis', 'digistorm-surveys'));
        }

        if (!isset($data['questions']) || !is_array($data['questions']) || empty($data['questions'])) {
            return new WP_Error('missing_questions', __('Le sondage doit contenir au moins une question', 'digistorm-surveys'));
        }

        // Créer le sondage
        $survey_data = array(
            'title' => $data['title'],
            'description' => isset($data['description']) ? $data['description'] : '',
            'status' => 'draft',
            'options' => isset($data['options']) ? $data['options'] : array()
        );

        $survey_id = DigiStorm_Survey::create_survey($survey_data);

        if (!$survey_id) {
            return new WP_Error('create_failed', __('Impossible de créer le sondage', 'digistorm-surveys'));
        }

        // Ajouter les questions
        $question_order = 0;
        foreach ($data['questions'] as $question_data) {
            if (!isset($question_data['question_text']) || empty($question_data['question_text'])) {
                continue;
            }

            $question_data['question_order'] = $question_order++;
            $question_data['question_type'] = isset($question_data['question_type']) ? $question_data['question_type'] : 'radio';

            $question_id = DigiStorm_Survey::add_question($survey_id, $question_data);

            if (!$question_id) {
                continue;
            }

            // Ajouter les choix
            if (isset($question_data['choices']) && is_array($question_data['choices'])) {
                $choice_order = 0;
                foreach ($question_data['choices'] as $choice_data) {
                    if (is_string($choice_data)) {
                        $choice_data = array('choice_text' => $choice_data);
                    }

                    if (!isset($choice_data['choice_text']) || empty($choice_data['choice_text'])) {
                        continue;
                    }

                    $choice_data['choice_order'] = $choice_order++;
                    DigiStorm_Survey::add_choice($question_id, $choice_data);
                }
            }
        }

        return $survey_id;
    }

    /**
     * Obtenir un exemple de format JSON
     */
    public static function get_json_example() {
        return json_encode(array(
            'title' => 'Titre du sondage',
            'description' => 'Description optionnelle du sondage',
            'questions' => array(
                array(
                    'question_text' => 'Quelle est votre couleur préférée ?',
                    'question_type' => 'radio',
                    'choices' => array(
                        array('choice_text' => 'Rouge'),
                        array('choice_text' => 'Bleu'),
                        array('choice_text' => 'Vert'),
                        array('choice_text' => 'Jaune')
                    )
                ),
                array(
                    'question_text' => 'Quel est votre animal préféré ?',
                    'question_type' => 'radio',
                    'choices' => array(
                        array('choice_text' => 'Chat'),
                        array('choice_text' => 'Chien'),
                        array('choice_text' => 'Oiseau'),
                        array('choice_text' => 'Poisson')
                    )
                )
            )
        ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Obtenir un exemple de format YAML
     */
    public static function get_yaml_example() {
        return <<<YAML
title: Titre du sondage
description: Description optionnelle du sondage

questions:
  - question: Quelle est votre couleur préférée ?
    choices:
      - Rouge
      - Bleu
      - Vert
      - Jaune

  - question: Quel est votre animal préféré ?
    choices:
      - Chat
      - Chien
      - Oiseau
      - Poisson
YAML;
    }

    /**
     * Détecter le format automatiquement
     */
    public static function detect_format($content) {
        $content = trim($content);

        // Vérifier JSON
        if ($content[0] === '{' || $content[0] === '[') {
            $decoded = json_decode($content, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return 'json';
            }
        }

        // Vérifier YAML
        if (preg_match('/^(title|titre|questions?):/i', $content)) {
            return 'yaml';
        }

        return 'unknown';
    }

    /**
     * Importer automatiquement en détectant le format
     */
    public static function import_auto($content) {
        $format = self::detect_format($content);

        switch ($format) {
            case 'json':
                return self::import_from_json($content);
            case 'yaml':
                return self::import_from_yaml($content);
            default:
                return new WP_Error('unknown_format', __('Format non reconnu. Utilisez JSON ou YAML.', 'digistorm-surveys'));
        }
    }
}
