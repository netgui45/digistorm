<?php
/**
 * Désinstallation du plugin
 *
 * Ce fichier est exécuté lorsque le plugin est désinstallé via WordPress
 */

// Si uninstall n'est pas appelé par WordPress, on arrête
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Inclure la classe de base de données
require_once plugin_dir_path(__FILE__) . 'includes/class-database.php';

// Supprimer toutes les tables
DigiStorm_Database::drop_tables();

// Supprimer les options
delete_option('digistorm_surveys_db_version');
delete_option('digistorm_surveys_settings');

// Nettoyer les métadonnées si nécessaire
global $wpdb;

// Supprimer toutes les métadonnées liées au plugin
$wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE 'digistorm_%'");
$wpdb->query("DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE 'digistorm_%'");

// Nettoyer le cache
wp_cache_flush();
