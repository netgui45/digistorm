# DigiStorm Surveys - Plugin WordPress

Plugin WordPress élégant pour créer et intégrer des sondages interactifs dans votre site. Importez facilement des sondages depuis Claude, Grok ou toute autre IA générative.

## 🌟 Fonctionnalités

- ✅ **Création de sondages simple** : Interface intuitive pour créer des sondages avec plusieurs questions
- 📊 **Affichage des résultats en temps réel** : Visualisation élégante des votes avec barres de progression animées
- 🤖 **Import depuis IA** : Copiez-collez directement des sondages générés par Claude, Grok, ChatGPT, etc.
- 🎨 **Design sobre et élégant** : Interface moderne et responsive
- 📱 **Mobile-friendly** : Optimisé pour tous les appareils
- 🔒 **Anti-vote multiple** : Protection contre les votes multiples (cookies + IP + session)
- ⚡ **Shortcode facile** : Intégrez un sondage en une ligne de code
- 🌐 **API REST** : API complète pour intégrations avancées
- 🌙 **Mode sombre** : Support du mode sombre automatique

## 📦 Installation

### Méthode 1 : Installation manuelle

1. Téléchargez le plugin
2. Copiez le dossier `digistorm-surveys` dans `/wp-content/plugins/`
3. Activez le plugin dans WordPress (Extensions > Plugins installés)
4. Accédez au menu "Sondages" dans l'administration

### Méthode 2 : Via l'interface WordPress

1. Compressez le dossier `digistorm-surveys` en ZIP
2. Dans WordPress, allez dans Extensions > Ajouter
3. Cliquez sur "Téléverser une extension"
4. Sélectionnez le fichier ZIP et installez

## 🚀 Utilisation rapide

### 1. Créer un sondage manuellement

1. Allez dans **Sondages > Ajouter un sondage**
2. Remplissez le titre et la description
3. Ajoutez vos questions et choix de réponse
4. Cliquez sur "Créer le sondage"
5. Copiez le shortcode généré

### 2. Importer un sondage depuis une IA

#### Exemple avec Claude :

**Vous** : Crée-moi un sondage sur les habitudes alimentaires au format JSON avec 4 questions

**Claude** : Voici un sondage sur les habitudes alimentaires...

```json
{
  "title": "Sondage sur vos habitudes alimentaires",
  "description": "Aidez-nous à mieux comprendre vos préférences culinaires",
  "questions": [
    {
      "question_text": "Combien de repas prenez-vous par jour ?",
      "choices": ["1-2 repas", "3 repas", "4-5 repas", "Plus de 5 repas"]
    },
    {
      "question_text": "Quelle est votre cuisine préférée ?",
      "choices": ["Française", "Italienne", "Asiatique", "Américaine"]
    },
    {
      "question_text": "Êtes-vous végétarien/vegan ?",
      "choices": ["Oui, végétarien", "Oui, vegan", "Non", "Flexitarien"]
    },
    {
      "question_text": "À quelle fréquence cuisinez-vous ?",
      "choices": ["Tous les jours", "3-4 fois/semaine", "1-2 fois/semaine", "Jamais"]
    }
  ]
}
```

**Étapes** :
1. Copiez le JSON généré par l'IA
2. Allez dans **Sondages > Importer un sondage**
3. Collez le contenu dans le champ
4. Cliquez sur "Importer le sondage"
5. Votre sondage est créé automatiquement !

### 3. Intégrer un sondage dans une page/article

Utilisez le shortcode :

```
[digistorm_survey id="1"]
```

**Options disponibles** :

```
[digistorm_survey id="1" show_results="after_vote"]
```

- `id` (requis) : ID du sondage
- `show_results` (optionnel) :
  - `after_vote` (défaut) : Afficher les résultats après le vote
  - `always` : Toujours afficher les résultats
  - `never` : Ne jamais afficher les résultats (juste un message de remerciement)

## 📝 Formats d'import supportés

### Format JSON

```json
{
  "title": "Titre du sondage",
  "description": "Description optionnelle",
  "questions": [
    {
      "question_text": "Votre question ?",
      "choices": ["Choix 1", "Choix 2", "Choix 3"]
    }
  ]
}
```

### Format YAML

```yaml
title: Titre du sondage
description: Description optionnelle

questions:
  - question: Votre question ?
    choices:
      - Choix 1
      - Choix 2
      - Choix 3
```

## 🎯 Exemples de prompts pour IA

### Sondage général
```
Crée-moi un sondage de satisfaction client au format JSON avec 5 questions variées
```

### Sondage thématique
```
Génère un sondage YAML sur les préférences de voyage avec 4 questions pertinentes
```

### Sondage d'opinion
```
Crée un sondage JSON pour connaître l'avis sur le télétravail avec 6 questions
```

### Sondage marketing
```
Génère un sondage de satisfaction produit en JSON avec des questions sur la qualité, le prix et l'expérience client
```

## 🔧 API REST

Le plugin fournit une API REST complète :

### Récupérer tous les sondages
```
GET /wp-json/digistorm/v1/surveys
```

### Récupérer un sondage spécifique
```
GET /wp-json/digistorm/v1/surveys/{id}
```

### Soumettre un vote
```
POST /wp-json/digistorm/v1/surveys/{id}/vote
Content-Type: application/json

{
  "1": "3",  // question_id: choice_id
  "2": "7"
}
```

### Récupérer les résultats
```
GET /wp-json/digistorm/v1/surveys/{id}/results
```

## 🎨 Personnalisation CSS

Le plugin utilise des variables CSS pour faciliter la personnalisation :

```css
/* Changer la couleur principale */
.digistorm-survey-container {
  --primary-color: #667eea;
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Personnaliser les boutons */
.digistorm-submit-button {
  background: your-custom-gradient;
  border-radius: 16px;
}

/* Personnaliser les barres de résultats */
.digistorm-result-bar-fill {
  background: your-custom-color;
}
```

## 📊 Structure de la base de données

Le plugin crée 5 tables :

- `wp_digistorm_surveys` : Sondages
- `wp_digistorm_questions` : Questions
- `wp_digistorm_choices` : Choix de réponse
- `wp_digistorm_votes` : Votes des utilisateurs
- `wp_digistorm_answers` : Réponses individuelles

## 🔒 Sécurité

- ✅ Validation et sanitization de toutes les entrées
- ✅ Utilisation de nonces WordPress
- ✅ Protection CSRF
- ✅ Prévention des injections SQL (prepared statements)
- ✅ Anti-vote multiple (cookies + session + IP)
- ✅ Échappement des sorties (XSS prevention)

## 🌐 Compatibilité

- **WordPress** : 5.0+
- **PHP** : 7.4+
- **MySQL** : 5.6+
- **Navigateurs** : Tous les navigateurs modernes

## 🐛 Dépannage

### Le shortcode ne s'affiche pas
- Vérifiez que le plugin est activé
- Vérifiez que l'ID du sondage est correct
- Vérifiez que le sondage est publié (status = "published")

### Les résultats ne s'actualisent pas
- Videz le cache de votre site
- Vérifiez que JavaScript est activé
- Vérifiez la console du navigateur pour les erreurs

### Impossible de voter plusieurs fois (test)
- C'est normal ! Pour tester, utilisez le mode navigation privée
- Ou supprimez les cookies du site
- Ou utilisez l'outil de développement pour effacer le localStorage

## 📄 Licence

GPL v2 or later

## 👨‍💻 Support

Pour toute question ou problème :
- Créez une issue sur GitHub
- Contactez-nous à support@digistorm.app

## 🎉 Contribuer

Les contributions sont les bienvenues !

1. Fork le projet
2. Créez votre branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📝 Changelog

### Version 1.0.0 (2026-01-23)
- 🎉 Version initiale
- ✨ Création de sondages avec questions multiples
- 📊 Affichage des résultats en temps réel
- 🤖 Import depuis IA (JSON/YAML)
- 🎨 Design sobre et élégant
- 📱 Interface responsive
- 🔒 Protection anti-vote multiple
- ⚡ API REST complète

---

Créé avec ❤️ par DigiStorm
