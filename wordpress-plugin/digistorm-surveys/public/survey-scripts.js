/**
 * Scripts JavaScript pour le frontend
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Soumettre le vote
        $('.digistorm-survey-form').on('submit', function(e) {
            e.preventDefault();

            const $form = $(this);
            const $container = $form.closest('.digistorm-survey-container');
            const $submitButton = $form.find('.digistorm-submit-button');
            const $buttonText = $submitButton.find('.digistorm-button-text');
            const $buttonLoader = $submitButton.find('.digistorm-button-loader');
            const $message = $form.find('.digistorm-message');
            const surveyId = $form.data('survey-id');
            const showResults = $container.data('show-results');

            // Récupérer les réponses
            const answers = {};
            $form.find('.digistorm-question-block').each(function() {
                const questionId = $(this).data('question-id');
                const selectedChoice = $(this).find('input:checked').val();

                if (selectedChoice) {
                    answers[questionId] = selectedChoice;
                }
            });

            // Valider que toutes les questions ont une réponse
            const totalQuestions = $form.find('.digistorm-question-block').length;
            if (Object.keys(answers).length < totalQuestions) {
                showMessage($message, 'error', digiStorm.i18n.pleaseAnswerAll || 'Veuillez répondre à toutes les questions.');
                return;
            }

            // Désactiver le bouton et afficher le loader
            $submitButton.prop('disabled', true);
            $buttonText.hide();
            $buttonLoader.show();
            $message.hide();

            // Envoyer le vote via AJAX
            $.ajax({
                url: digiStorm.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'digistorm_submit_vote',
                    nonce: digiStorm.nonce,
                    survey_id: surveyId,
                    answers: answers
                },
                success: function(response) {
                    if (response.success) {
                        // Masquer le formulaire
                        $form.slideUp(400, function() {
                            // Afficher les résultats ou un message de remerciement selon la config
                            if (showResults === 'after_vote' || showResults === 'always') {
                                if (response.data.results) {
                                    displayResults($container, response.data.results);
                                }
                            } else {
                                // Afficher un message de remerciement
                                displayThankYou($container);
                            }
                        });
                    } else {
                        showMessage($message, 'error', response.data.message || digiStorm.i18n.voteError || 'Erreur lors de l\'enregistrement du vote.');
                        $submitButton.prop('disabled', false);
                        $buttonText.show();
                        $buttonLoader.hide();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    showMessage($message, 'error', digiStorm.i18n.networkError || 'Erreur réseau. Veuillez réessayer.');
                    $submitButton.prop('disabled', false);
                    $buttonText.show();
                    $buttonLoader.hide();
                }
            });
        });

        // Actualiser les résultats périodiquement (si visible)
        if ($('.digistorm-results-container').length > 0) {
            setInterval(function() {
                $('.digistorm-results-container').each(function() {
                    const $container = $(this).closest('.digistorm-survey-container');
                    const surveyId = $container.data('survey-id');

                    if (surveyId) {
                        refreshResults(surveyId, $(this));
                    }
                });
            }, 10000); // Actualiser toutes les 10 secondes
        }
    });

    /**
     * Afficher un message
     */
    function showMessage($element, type, message) {
        $element
            .removeClass('digistorm-message-success digistorm-message-error')
            .addClass('digistorm-message-' + type)
            .html(message)
            .slideDown();
    }

    /**
     * Afficher les résultats
     */
    function displayResults($container, results) {
        const $resultsContainer = $('<div class="digistorm-results-container"></div>');

        // En-tête des résultats
        const totalVotes = results.total_votes || 0;
        const votesText = totalVotes === 1 ? 'vote' : 'votes';
        const $header = $('<div class="digistorm-results-header"></div>');
        $header.append('<h3>' + (digiStorm.i18n.results || 'Résultats du sondage') + '</h3>');
        $header.append('<p class="digistorm-total-votes"><strong>' + totalVotes + '</strong> ' + votesText + '</p>');

        $resultsContainer.append($header);

        // Questions et résultats
        const $questions = $('<div class="digistorm-results-questions"></div>');

        if (results.questions && results.questions.length > 0) {
            results.questions.forEach(function(question, qIndex) {
                const $question = $('<div class="digistorm-result-question"></div>');

                // En-tête de la question
                const $questionHeader = $('<div class="digistorm-result-question-header"></div>');
                $questionHeader.append('<span class="digistorm-result-question-number">' + (qIndex + 1) + '.</span>');
                $questionHeader.append('<h4 class="digistorm-result-question-text">' + escapeHtml(question.question_text) + '</h4>');
                $question.append($questionHeader);

                // Trouver le max de votes
                let maxVotes = 0;
                if (question.choices && question.choices.length > 0) {
                    question.choices.forEach(function(choice) {
                        if (choice.votes > maxVotes) {
                            maxVotes = choice.votes;
                        }
                    });
                }

                // Choix et barres
                const $choices = $('<div class="digistorm-result-choices"></div>');
                if (question.choices && question.choices.length > 0) {
                    question.choices.forEach(function(choice) {
                        const isLeader = (choice.votes === maxVotes && maxVotes > 0);
                        const barWidth = totalVotes > 0 ? (choice.votes / totalVotes) * 100 : 0;

                        const $choice = $('<div class="digistorm-result-choice' + (isLeader ? ' digistorm-leader' : '') + '"></div>');

                        const $choiceHeader = $('<div class="digistorm-result-choice-header"></div>');
                        $choiceHeader.append('<span class="digistorm-result-choice-text">' + escapeHtml(choice.choice_text) + '</span>');
                        const $stats = $('<span class="digistorm-result-choice-stats"></span>');
                        $stats.append('<span class="digistorm-result-votes">' + choice.votes + '</span>');
                        $stats.append('<span class="digistorm-result-percentage">(' + choice.percentage + '%)</span>');
                        $choiceHeader.append($stats);
                        $choice.append($choiceHeader);

                        const $barContainer = $('<div class="digistorm-result-bar-container"></div>');
                        const $bar = $('<div class="digistorm-result-bar"></div>').css('width', '0%');
                        const $barFill = $('<div class="digistorm-result-bar-fill"></div>');
                        $bar.append($barFill);
                        $barContainer.append($bar);
                        $choice.append($barContainer);

                        $choices.append($choice);

                        // Animer la barre après un court délai
                        setTimeout(function() {
                            $bar.css('width', barWidth + '%');
                        }, 100);
                    });
                }

                $question.append($choices);
                $questions.append($question);
            });
        }

        $resultsContainer.append($questions);
        $container.append($resultsContainer);

        // Animation d'apparition
        $resultsContainer.hide().slideDown(400);
    }

    /**
     * Afficher un message de remerciement
     */
    function displayThankYou($container) {
        const $thankYou = $('<div class="digistorm-thank-you"></div>');

        const $icon = $('<div class="digistorm-thank-you-icon"></div>');
        $icon.html('<svg width="48" height="48" viewBox="0 0 48 48" fill="none">' +
            '<circle cx="24" cy="24" r="22" stroke="currentColor" stroke-width="3"/>' +
            '<path d="M14 24l8 8 16-16" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>' +
            '</svg>');
        $thankYou.append($icon);

        $thankYou.append('<h3>' + (digiStorm.i18n.thankYou || 'Merci pour votre participation !') + '</h3>');
        $thankYou.append('<p>' + (digiStorm.i18n.voteRecorded || 'Votre vote a bien été enregistré.') + '</p>');

        $container.append($thankYou);
        $thankYou.hide().slideDown(400);
    }

    /**
     * Actualiser les résultats
     */
    function refreshResults(surveyId, $container) {
        $.ajax({
            url: digiStorm.ajaxUrl,
            type: 'POST',
            data: {
                action: 'digistorm_get_results',
                nonce: digiStorm.nonce,
                survey_id: surveyId
            },
            success: function(response) {
                if (response.success && response.data) {
                    updateResults($container, response.data);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error refreshing results:', status, error);
            }
        });
    }

    /**
     * Mettre à jour les résultats affichés
     */
    function updateResults($container, results) {
        // Mettre à jour le nombre total de votes
        const totalVotes = results.total_votes || 0;
        const votesText = totalVotes === 1 ? 'vote' : 'votes';
        $container.find('.digistorm-total-votes').html('<strong>' + totalVotes + '</strong> ' + votesText);

        // Mettre à jour chaque question
        if (results.questions && results.questions.length > 0) {
            results.questions.forEach(function(question, qIndex) {
                const $question = $container.find('.digistorm-result-question').eq(qIndex);

                if (question.choices && question.choices.length > 0) {
                    question.choices.forEach(function(choice, cIndex) {
                        const $choice = $question.find('.digistorm-result-choice').eq(cIndex);
                        const barWidth = totalVotes > 0 ? (choice.votes / totalVotes) * 100 : 0;

                        // Mettre à jour les stats
                        $choice.find('.digistorm-result-votes').text(choice.votes);
                        $choice.find('.digistorm-result-percentage').text('(' + choice.percentage + '%)');

                        // Animer la barre
                        $choice.find('.digistorm-result-bar').css({
                            'transition': 'width 0.5s ease',
                            'width': barWidth + '%'
                        });
                    });
                }
            });
        }
    }

    /**
     * Échapper le HTML
     */
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }

})(jQuery);
