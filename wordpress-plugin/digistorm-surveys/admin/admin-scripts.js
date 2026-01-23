/**
 * Scripts JavaScript pour l'administration
 */

(function($) {
    'use strict';

    let questionIndex = 0;

    $(document).ready(function() {
        // Initialiser l'index des questions
        questionIndex = $('#digistorm-questions-container .digistorm-question').length;

        // Ajouter une question
        $('#digistorm-add-question').on('click', function() {
            const template = $('#digistorm-question-template').html();
            const questionHtml = template
                .replace(/\{\{INDEX\}\}/g, questionIndex)
                .replace(/\{\{QUESTION_NUMBER\}\}/g, questionIndex + 1);
            $('#digistorm-questions-container').append(questionHtml);
            questionIndex++;
            updateQuestionNumbers();
        });

        // Supprimer une question
        $(document).on('click', '.digistorm-remove-question', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette question ?')) {
                $(this).closest('.digistorm-question').remove();
                updateQuestionNumbers();
            }
        });

        // Ajouter un choix
        $(document).on('click', '.digistorm-add-choice', function() {
            const questionContainer = $(this).closest('.digistorm-question');
            const questionIdx = questionContainer.data('index');
            const template = $('#digistorm-choice-template').html();
            const choiceHtml = template
                .replace(/\{\{QUESTION_INDEX\}\}/g, questionIdx)
                .replace(/\{\{CHOICE_TEXT\}\}/g, '');
            $(this).prev('.digistorm-choices-container').append(choiceHtml);
        });

        // Supprimer un choix
        $(document).on('click', '.digistorm-remove-choice', function() {
            const choicesContainer = $(this).closest('.digistorm-choices-container');
            if (choicesContainer.find('.digistorm-choice').length > 2) {
                $(this).closest('.digistorm-choice').remove();
            } else {
                alert('Une question doit avoir au moins 2 choix.');
            }
        });

        // Rendre les questions draggables
        if (typeof $.fn.sortable !== 'undefined') {
            $('#digistorm-questions-container').sortable({
                handle: '.digistorm-question-header .digistorm-drag-handle',
                axis: 'y',
                update: function() {
                    updateQuestionNumbers();
                }
            });

            // Rendre les choix draggables
            $(document).on('mouseenter', '.digistorm-choices-container', function() {
                if (!$(this).hasClass('ui-sortable')) {
                    $(this).sortable({
                        handle: '.digistorm-drag-handle',
                        axis: 'y'
                    });
                }
            });
        }

        // Copier le shortcode au clic
        $(document).on('click', '.digistorm-shortcode', function() {
            this.select();
            document.execCommand('copy');

            // Afficher un message temporaire
            const $this = $(this);
            const originalText = $this.text();
            $this.text('Copié !');
            setTimeout(function() {
                $this.text(originalText);
            }, 1000);
        });

        // Onglets de format (page d'import)
        $('.digistorm-format-tab').on('click', function() {
            const format = $(this).data('format');

            // Activer l'onglet
            $('.digistorm-format-tab').removeClass('active');
            $(this).addClass('active');

            // Afficher le bon exemple
            $('.digistorm-format-example').hide();
            $('.digistorm-format-example[data-format="' + format + '"]').show();
        });

        // Validation du formulaire
        $('.digistorm-survey-form').on('submit', function(e) {
            const questions = $('.digistorm-question');
            let valid = true;

            questions.each(function() {
                const questionText = $(this).find('input[name*="[question_text]"]').val();
                const choices = $(this).find('input[name*="[choices]"]');
                let validChoices = 0;

                choices.each(function() {
                    if ($(this).val().trim() !== '') {
                        validChoices++;
                    }
                });

                if (!questionText || questionText.trim() === '') {
                    alert('Veuillez remplir toutes les questions.');
                    valid = false;
                    return false;
                }

                if (validChoices < 2) {
                    alert('Chaque question doit avoir au moins 2 choix de réponse.');
                    valid = false;
                    return false;
                }
            });

            if (!valid) {
                e.preventDefault();
            }
        });
    });

    /**
     * Mettre à jour les numéros des questions
     */
    function updateQuestionNumbers() {
        $('#digistorm-questions-container .digistorm-question').each(function(index) {
            $(this).data('index', index);
            $(this).attr('data-index', index);
            $(this).find('.question-number').text(index + 1);

            // Mettre à jour les noms des champs
            $(this).find('input[name*="[question_text]"]').attr('name', 'questions[' + index + '][question_text]');
            $(this).find('input[name*="[choices]"]').attr('name', 'questions[' + index + '][choices][]');
        });
    }

})(jQuery);
