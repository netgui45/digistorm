# Guide d'installation - DigiStorm Surveys

Ce guide vous accompagne pas à pas pour installer et configurer le plugin DigiStorm Surveys sur votre site WordPress.

## 📋 Prérequis

Avant de commencer, assurez-vous que votre environnement répond aux exigences suivantes :

- **WordPress** : Version 5.0 ou supérieure
- **PHP** : Version 7.4 ou supérieure
- **MySQL** : Version 5.6 ou supérieure
- **Accès administrateur** : Vous devez avoir les droits d'administrateur WordPress

## 🚀 Installation

### Méthode 1 : Installation via l'interface WordPress (Recommandée)

1. **Créer l'archive ZIP**
   ```bash
   cd wordpress-plugin
   zip -r digistorm-surveys.zip digistorm-surveys/
   ```

2. **Se connecter à WordPress**
   - Accédez à l'administration de votre site : `https://votre-site.com/wp-admin`
   - Identifiez-vous avec vos identifiants administrateur

3. **Installer le plugin**
   - Allez dans **Extensions** → **Ajouter**
   - Cliquez sur **Téléverser une extension**
   - Cliquez sur **Choisir un fichier**
   - Sélectionnez le fichier `digistorm-surveys.zip`
   - Cliquez sur **Installer maintenant**

4. **Activer le plugin**
   - Une fois l'installation terminée, cliquez sur **Activer l'extension**
   - Vous verrez apparaître un nouveau menu "Sondages" dans la barre latérale

### Méthode 2 : Installation manuelle via FTP

1. **Télécharger le plugin**
   - Téléchargez le dossier `digistorm-surveys` complet

2. **Se connecter via FTP**
   - Utilisez un client FTP (FileZilla, Cyberduck, etc.)
   - Connectez-vous à votre serveur avec vos identifiants FTP

3. **Transférer les fichiers**
   - Naviguez vers `/wp-content/plugins/`
   - Uploadez le dossier `digistorm-surveys` complet dans ce répertoire

4. **Activer le plugin**
   - Retournez dans l'administration WordPress
   - Allez dans **Extensions** → **Extensions installées**
   - Trouvez "DigiStorm Surveys" et cliquez sur **Activer**

### Méthode 3 : Installation via SSH/Terminal

Si vous avez un accès SSH à votre serveur :

```bash
# Se connecter au serveur
ssh utilisateur@votre-serveur.com

# Naviguer vers le dossier plugins
cd /chemin/vers/wordpress/wp-content/plugins/

# Cloner ou copier le plugin
# Option A : Via Git (si disponible)
git clone [url-du-repo] digistorm-surveys

# Option B : Via SCP depuis votre machine locale
# (depuis votre machine locale)
scp -r digistorm-surveys utilisateur@serveur:/path/to/wp-content/plugins/

# Définir les permissions appropriées
chmod -R 755 digistorm-surveys
chown -R www-data:www-data digistorm-surveys
```

Ensuite, activez le plugin via l'interface WordPress.

## ⚙️ Configuration

### Après l'activation

1. **Vérification de l'installation**
   - Un nouveau menu "Sondages" devrait apparaître dans la barre latérale
   - Cliquez dessus pour accéder à l'interface de gestion

2. **Création de la base de données**
   - Les tables sont créées automatiquement lors de l'activation
   - Aucune action manuelle n'est requise

3. **Permissions**
   - Par défaut, seuls les administrateurs peuvent gérer les sondages
   - Pour donner l'accès à d'autres rôles, utilisez un plugin de gestion des rôles

### Paramètres recommandés

#### Permaliens
Pour que l'API REST fonctionne correctement :
1. Allez dans **Réglages** → **Permaliens**
2. Assurez-vous que l'option n'est pas sur "Simple"
3. Utilisez "Titre de la publication" ou une structure personnalisée
4. Cliquez sur **Enregistrer les modifications**

#### Performances
Pour optimiser les performances :
1. Installez un plugin de cache (WP Super Cache, W3 Total Cache, etc.)
2. Excluez les URLs suivantes du cache :
   - `/wp-json/digistorm/v1/*`
   - `/wp-admin/admin-ajax.php?action=digistorm_*`

#### Sécurité
Pour renforcer la sécurité :
1. Installez un plugin de sécurité (Wordfence, iThemes Security, etc.)
2. Activez la limitation du taux de requêtes (rate limiting)
3. Activez un pare-feu applicatif (WAF) si disponible

## 🎨 Premier sondage

### Créer votre premier sondage manuellement

1. **Accéder à l'interface**
   - Cliquez sur **Sondages** → **Ajouter un sondage**

2. **Remplir les informations**
   - **Titre** : "Mon premier sondage"
   - **Description** : "Ceci est un test"
   - **Statut** : "Publié"

3. **Ajouter une question**
   - **Question** : "Quelle est votre couleur préférée ?"
   - **Choix** :
     - Rouge
     - Bleu
     - Vert
     - Jaune

4. **Enregistrer**
   - Cliquez sur **Créer le sondage**
   - Copiez le shortcode généré

5. **Intégrer dans une page**
   - Créez une nouvelle page ou éditez une page existante
   - Collez le shortcode : `[digistorm_survey id="1"]`
   - Publiez la page
   - Visitez la page pour voir votre sondage en action

### Importer un sondage depuis une IA

1. **Générer le sondage**
   - Ouvrez Claude, ChatGPT ou Grok
   - Demandez : "Crée-moi un sondage de satisfaction en JSON avec 5 questions"

2. **Copier le résultat**
   - Copiez le JSON généré

3. **Importer**
   - Allez dans **Sondages** → **Importer un sondage**
   - Collez le JSON dans le champ
   - Cliquez sur **Importer le sondage**

4. **Vérifier et publier**
   - Le sondage est créé automatiquement
   - Vérifiez-le et modifiez si nécessaire
   - Publiez-le avec le shortcode

## 🔧 Dépannage

### Le menu "Sondages" n'apparaît pas

**Cause** : Le plugin n'est pas activé ou il y a une erreur PHP

**Solution** :
```bash
# Vérifier les logs d'erreur PHP
tail -f /var/log/apache2/error.log
# ou
tail -f /var/log/nginx/error.log

# Vérifier le log WordPress
tail -f /path/to/wordpress/wp-content/debug.log
```

### Les tables de base de données ne sont pas créées

**Cause** : Problème de permissions ou erreur SQL

**Solution** :
```php
// Ajouter dans wp-config.php pour activer le debug
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);

// Désactiver puis réactiver le plugin
// Ou exécuter manuellement :
```

```sql
-- Se connecter à MySQL
mysql -u utilisateur -p

USE nom_de_la_base_wordpress;

-- Vérifier si les tables existent
SHOW TABLES LIKE 'wp_digistorm_%';

-- Si elles n'existent pas, les créer manuellement
-- (voir le fichier includes/class-database.php pour les requêtes CREATE TABLE)
```

### Les votes ne sont pas enregistrés

**Cause** : Problème avec AJAX ou nonce invalide

**Solution** :
1. Vider le cache du navigateur
2. Vérifier la console JavaScript (F12) pour les erreurs
3. Vérifier que jQuery est bien chargé
4. Tester avec un autre navigateur

### Les styles ne s'appliquent pas

**Cause** : Conflit avec le thème ou plugin de cache

**Solution** :
```php
// Forcer le rechargement des styles (temporaire)
// Ajouter dans functions.php du thème :
function force_digistorm_styles() {
    wp_dequeue_style('digistorm-surveys-frontend');
    wp_enqueue_style(
        'digistorm-surveys-frontend',
        plugins_url('public/survey-styles.css', __FILE__),
        array(),
        time() // Force le rechargement
    );
}
add_action('wp_enqueue_scripts', 'force_digistorm_styles', 999);
```

### L'API REST ne fonctionne pas

**Cause** : Permaliens mal configurés

**Solution** :
1. Allez dans **Réglages** → **Permaliens**
2. Cliquez simplement sur **Enregistrer** (sans rien changer)
3. Testez l'API : `https://votre-site.com/wp-json/digistorm/v1/surveys`

## 🗑️ Désinstallation

### Désinstallation propre

1. **Via WordPress**
   - Allez dans **Extensions**
   - Désactivez d'abord le plugin
   - Cliquez sur **Supprimer**
   - Confirmez la suppression

2. **Données supprimées automatiquement**
   - Toutes les tables de base de données
   - Toutes les options WordPress
   - Toutes les métadonnées

### Désinstallation manuelle

Si la désinstallation automatique échoue :

```sql
-- Se connecter à MySQL
mysql -u utilisateur -p
USE nom_de_la_base_wordpress;

-- Supprimer les tables
DROP TABLE IF EXISTS wp_digistorm_answers;
DROP TABLE IF EXISTS wp_digistorm_votes;
DROP TABLE IF EXISTS wp_digistorm_choices;
DROP TABLE IF EXISTS wp_digistorm_questions;
DROP TABLE IF EXISTS wp_digistorm_surveys;

-- Supprimer les options
DELETE FROM wp_options WHERE option_name LIKE 'digistorm_%';

-- Supprimer les métadonnées
DELETE FROM wp_postmeta WHERE meta_key LIKE 'digistorm_%';
DELETE FROM wp_usermeta WHERE meta_key LIKE 'digistorm_%';
```

Puis supprimez le dossier du plugin :
```bash
rm -rf /path/to/wordpress/wp-content/plugins/digistorm-surveys
```

## 📚 Ressources supplémentaires

- **Documentation complète** : Voir [README.md](README.md)
- **Exemples de sondages** : Voir [examples.md](examples.md)
- **Support** : support@digistorm.app
- **GitHub** : [Créer une issue](https://github.com/votre-repo/digistorm-surveys/issues)

## ✅ Checklist d'installation

- [ ] WordPress 5.0+ installé
- [ ] PHP 7.4+ configuré
- [ ] Plugin téléchargé/uploadé
- [ ] Plugin activé
- [ ] Menu "Sondages" visible
- [ ] Tables créées (vérifier en base de données)
- [ ] Premier sondage créé
- [ ] Shortcode testé sur une page
- [ ] Vote testé (mode navigation privée)
- [ ] Résultats affichés correctement
- [ ] Cache configuré (si applicable)

---

**Félicitations ! 🎉** Votre installation de DigiStorm Surveys est complète et fonctionnelle.

Pour toute question, n'hésitez pas à consulter la documentation ou à nous contacter.

Bon sondage ! 📊
