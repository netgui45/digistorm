# Exemples de sondages

Ce fichier contient des exemples de sondages prêts à l'emploi que vous pouvez importer directement dans le plugin.

## 📋 Table des matières

1. [Sondage de satisfaction client](#sondage-de-satisfaction-client)
2. [Sondage sur le télétravail](#sondage-sur-le-télétravail)
3. [Préférences de voyage](#préférences-de-voyage)
4. [Habitudes alimentaires](#habitudes-alimentaires)
5. [Satisfaction produit](#satisfaction-produit)
6. [Préférences musicales](#préférences-musicales)

---

## Sondage de satisfaction client

### Format JSON

```json
{
  "title": "Sondage de satisfaction client",
  "description": "Aidez-nous à améliorer nos services en partageant votre expérience",
  "questions": [
    {
      "question_text": "Comment évaluez-vous notre service client ?",
      "choices": ["Excellent", "Bon", "Moyen", "Médiocre", "Mauvais"]
    },
    {
      "question_text": "Recommanderiez-vous nos services à un ami ?",
      "choices": ["Certainement", "Probablement", "Peut-être", "Probablement pas", "Certainement pas"]
    },
    {
      "question_text": "Quelle est la probabilité que vous utilisiez à nouveau nos services ?",
      "choices": ["Très probable", "Probable", "Neutre", "Peu probable", "Pas du tout probable"]
    },
    {
      "question_text": "Qu'est-ce qui vous a le plus plu ?",
      "choices": ["La rapidité", "La qualité", "Le prix", "L'accueil", "Tout"]
    },
    {
      "question_text": "Dans quel domaine devons-nous nous améliorer en priorité ?",
      "choices": ["Service client", "Délais", "Prix", "Qualité des produits", "Communication"]
    }
  ]
}
```

### Format YAML

```yaml
title: Sondage de satisfaction client
description: Aidez-nous à améliorer nos services en partageant votre expérience

questions:
  - question: Comment évaluez-vous notre service client ?
    choices:
      - Excellent
      - Bon
      - Moyen
      - Médiocre
      - Mauvais

  - question: Recommanderiez-vous nos services à un ami ?
    choices:
      - Certainement
      - Probablement
      - Peut-être
      - Probablement pas
      - Certainement pas

  - question: Quelle est la probabilité que vous utilisiez à nouveau nos services ?
    choices:
      - Très probable
      - Probable
      - Neutre
      - Peu probable
      - Pas du tout probable

  - question: Qu'est-ce qui vous a le plus plu ?
    choices:
      - La rapidité
      - La qualité
      - Le prix
      - L'accueil
      - Tout

  - question: Dans quel domaine devons-nous nous améliorer en priorité ?
    choices:
      - Service client
      - Délais
      - Prix
      - Qualité des produits
      - Communication
```

---

## Sondage sur le télétravail

```json
{
  "title": "Votre avis sur le télétravail",
  "description": "Partagez votre expérience du travail à distance",
  "questions": [
    {
      "question_text": "À quelle fréquence télétravaillez-vous ?",
      "choices": ["Jamais", "1 jour/semaine", "2-3 jours/semaine", "4-5 jours/semaine", "100% télétravail"]
    },
    {
      "question_text": "Êtes-vous plus productif en télétravail ?",
      "choices": ["Beaucoup plus", "Un peu plus", "Pareil", "Un peu moins", "Beaucoup moins"]
    },
    {
      "question_text": "Quel est votre principal avantage du télétravail ?",
      "choices": ["Pas de trajet", "Flexibilité horaire", "Confort", "Économies", "Autonomie"]
    },
    {
      "question_text": "Quelle est votre principale difficulté en télétravail ?",
      "choices": ["Isolement", "Distractions", "Frontière vie pro/perso", "Équipement", "Communication"]
    },
    {
      "question_text": "Quel serait votre rythme idéal ?",
      "choices": ["100% bureau", "Majoritairement bureau", "Hybride 50/50", "Majoritairement télétravail", "100% télétravail"]
    },
    {
      "question_text": "Votre entreprise fournit-elle un bon support pour le télétravail ?",
      "choices": ["Excellent", "Bon", "Moyen", "Insuffisant", "Aucun support"]
    }
  ]
}
```

---

## Préférences de voyage

```json
{
  "title": "Vos préférences de voyage",
  "description": "Découvrons ensemble vos habitudes et envies de voyages",
  "questions": [
    {
      "question_text": "Quel type de destination préférez-vous ?",
      "choices": ["Plage", "Montagne", "Ville", "Campagne", "Aventure exotique"]
    },
    {
      "question_text": "Combien de fois voyagez-vous par an ?",
      "choices": ["Jamais", "1 fois", "2-3 fois", "4-5 fois", "Plus de 5 fois"]
    },
    {
      "question_text": "Quel est votre budget moyen par voyage ?",
      "choices": ["Moins de 500€", "500-1000€", "1000-2000€", "2000-5000€", "Plus de 5000€"]
    },
    {
      "question_text": "Comment préférez-vous voyager ?",
      "choices": ["En solo", "En couple", "En famille", "Entre amis", "En groupe organisé"]
    },
    {
      "question_text": "Quelle durée pour vos vacances idéales ?",
      "choices": ["Week-end (2-3 jours)", "Courtes (4-7 jours)", "Moyennes (8-14 jours)", "Longues (15-21 jours)", "Très longues (1 mois+)"]
    },
    {
      "question_text": "Qu'est-ce qui est le plus important pour vous ?",
      "choices": ["Découverte culturelle", "Repos et détente", "Gastronomie", "Activités sportives", "Shopping"]
    }
  ]
}
```

---

## Habitudes alimentaires

```json
{
  "title": "Sondage sur vos habitudes alimentaires",
  "description": "Aidez-nous à mieux comprendre vos préférences culinaires",
  "questions": [
    {
      "question_text": "Combien de repas prenez-vous par jour ?",
      "choices": ["1-2 repas", "3 repas", "4-5 repas", "Plus de 5 repas", "Grignotage constant"]
    },
    {
      "question_text": "Quelle est votre cuisine préférée ?",
      "choices": ["Française", "Italienne", "Asiatique", "Américaine", "Méditerranéenne"]
    },
    {
      "question_text": "Êtes-vous végétarien/vegan ?",
      "choices": ["Oui, végétarien", "Oui, vegan", "Non", "Flexitarien", "Pescatarien"]
    },
    {
      "question_text": "À quelle fréquence cuisinez-vous ?",
      "choices": ["Tous les jours", "3-4 fois/semaine", "1-2 fois/semaine", "Rarement", "Jamais"]
    },
    {
      "question_text": "Où prenez-vous la plupart de vos repas ?",
      "choices": ["À la maison", "Au restaurant", "Au bureau/cantine", "Fast-food", "Livraison"]
    },
    {
      "question_text": "Quelle importance accordez-vous à l'alimentation bio ?",
      "choices": ["Très importante", "Importante", "Moyennement importante", "Peu importante", "Pas importante"]
    }
  ]
}
```

---

## Satisfaction produit

```json
{
  "title": "Votre avis sur notre produit",
  "description": "Votre feedback nous aide à améliorer constamment nos produits",
  "questions": [
    {
      "question_text": "Comment évaluez-vous la qualité du produit ?",
      "choices": ["Excellente", "Très bonne", "Bonne", "Moyenne", "Médiocre"]
    },
    {
      "question_text": "Le produit répond-il à vos attentes ?",
      "choices": ["Dépasse mes attentes", "Répond parfaitement", "Répond partiellement", "Ne répond pas vraiment", "Déçu"]
    },
    {
      "question_text": "Comment trouvez-vous le rapport qualité/prix ?",
      "choices": ["Excellent", "Bon", "Correct", "Un peu cher", "Trop cher"]
    },
    {
      "question_text": "La facilité d'utilisation est-elle satisfaisante ?",
      "choices": ["Très facile", "Facile", "Moyennement facile", "Difficile", "Très difficile"]
    },
    {
      "question_text": "Allez-vous racheter ce produit ?",
      "choices": ["Certainement", "Probablement", "Peut-être", "Probablement pas", "Certainement pas"]
    }
  ]
}
```

---

## Préférences musicales

```json
{
  "title": "Vos goûts musicaux",
  "description": "Partagez vos préférences et habitudes d'écoute musicale",
  "questions": [
    {
      "question_text": "Quel est votre genre musical préféré ?",
      "choices": ["Pop", "Rock", "Hip-hop/Rap", "Électro", "Classique", "Jazz"]
    },
    {
      "question_text": "Combien d'heures de musique écoutez-vous par jour ?",
      "choices": ["Moins d'1h", "1-2h", "3-4h", "5-6h", "Plus de 6h"]
    },
    {
      "question_text": "Comment écoutez-vous principalement la musique ?",
      "choices": ["Streaming (Spotify, etc.)", "Radio", "CD/Vinyles", "YouTube", "Concerts"]
    },
    {
      "question_text": "Payez-vous un abonnement musical ?",
      "choices": ["Oui, premium", "Oui, familial", "Non, version gratuite", "Non, je n'utilise pas de streaming", "J'hésite"]
    },
    {
      "question_text": "Qu'est-ce qui influence le plus vos découvertes musicales ?",
      "choices": ["Algorithmes de recommandation", "Amis et famille", "Réseaux sociaux", "Radio", "Playlists éditorialisées"]
    }
  ]
}
```

---

## 🎯 Comment utiliser ces exemples ?

1. **Copiez** l'exemple qui vous intéresse (JSON ou YAML)
2. Allez dans **WordPress Admin > Sondages > Importer un sondage**
3. **Collez** le contenu dans le champ texte
4. Cliquez sur **"Importer le sondage"**
5. Le sondage est créé automatiquement !
6. **Personnalisez-le** si besoin dans la page d'édition
7. **Intégrez-le** dans votre site avec le shortcode

## 💡 Conseils

- Vous pouvez modifier ces exemples selon vos besoins
- Ajoutez ou supprimez des questions
- Adaptez les choix de réponse à votre audience
- Combinez plusieurs exemples pour créer votre sondage parfait

## 🤖 Prompt pour générer vos propres sondages

Utilisez ce prompt avec Claude, ChatGPT, Grok, etc. :

```
Crée-moi un sondage au format JSON sur [THÈME] avec [NOMBRE] questions.
Le sondage doit avoir :
- Un titre accrocheur
- Une description courte
- Des questions pertinentes avec 4-5 choix de réponse chacune
Format de sortie : JSON compatible avec le plugin DigiStorm Surveys
```

Remplacez [THÈME] et [NOMBRE] par vos valeurs, par exemple :
- "la cybersécurité avec 5 questions"
- "les habitudes de lecture avec 6 questions"
- "l'écologie au quotidien avec 8 questions"

---

✨ **Bon sondage !**
