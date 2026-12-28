<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = 'Extensions';
$_['text_success']         = 'Les paramètres de Growth contour ont été enregistrés.';
$_['text_edit']            = 'Paramètres de Growth contour';
$_['text_enabled']         = 'Activé';
$_['text_disabled']        = 'Désactivé';
$_['text_none']            = '--- Aucun ---';
$_['text_ok']              = 'Terminé';
$_['text_never']           = 'Jamais';

// Tabs
$_['tab_settings']         = 'Paramètres';
$_['tab_orders']           = 'Commandes';
$_['tab_cart']             = 'Paniers abandonnés';
$_['tab_catalog']          = 'Catalogue';
$_['tab_support']          = 'Assistance';
$_['tab_logs']             = 'Journal';

// Buttons
$_['button_copy']          = 'Copier';
$_['button_regenerate']    = 'Générer une nouvelle clé';
$_['button_revoke_old']    = 'Terminer le changement de clé';
$_['button_sync_statuses'] = 'Récupérer les statuts du système';
$_['button_sync_all']      = 'Envoyer toutes les commandes au système';
$_['button_refresh_logs']  = 'Actualiser';
$_['button_clear_logs']    = 'Vider le journal';
$_['button_cancel_sync']   = 'Annuler';

// ─── Settings ───
$_['entry_status']             = 'Module';
$_['entry_domain']             = 'Adresse du système';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'L\'adresse de votre système Growth contour, par exemple https://demo.growthcontour.com';
$_['entry_token']              = 'Jeton d\'accès au système';
$_['help_token']               = 'Le jeton émis par Growth contour pour cette boutique (Paramètres → Jetons API). Le module l\'utilise pour envoyer les commandes et les paniers et pour lancer la synchronisation du catalogue. Pour la lancer, le jeton doit avoir le droit "Lire les données".';
$_['entry_integration']        = 'ID d\'intégration';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'L\'ID de l\'intégration de cette boutique dans Growth contour (Paramètres → Intégrations).';
$_['entry_inbound_token']      = 'Jeton d\'accès du système au site';
$_['help_inbound_token']       = 'Avec ce jeton, Growth contour accède à votre site et transmet les changements de statut et les données du catalogue. Copiez-le dans les paramètres de l\'intégration dans Growth contour (champ du jeton du site). Il est généré automatiquement à l\'installation du module.';
$_['text_rotation_active']     = 'Changement de clé en cours : l\'ancienne clé est encore acceptée. Une fois la nouvelle clé saisie dans le système, cliquez sur "Terminer le changement de clé".';
$_['text_confirm_regenerate']  = 'Générer une nouvelle clé ? L\'ancienne fonctionnera jusqu\'à la fin du changement, mais la nouvelle doit être saisie dans Growth contour.';
$_['text_token_regenerated']   = 'Une nouvelle clé a été générée. Saisissez-la dans les paramètres de l\'intégration dans Growth contour.';
$_['text_confirm_revoke_old']  = 'Révoquer l\'ancienne clé ? Ensuite, seule la nouvelle sera acceptée.';
$_['text_old_revoked']         = 'L\'ancienne clé a été révoquée. Le changement de clé est terminé.';

// ─── Orders ───
$_['entry_send_status']     = 'Envoyer les commandes au système';
$_['help_send_status']      = 'Chaque nouvelle commande et chaque changement de son statut sur le site est envoyé immédiatement à Growth contour.';
$_['entry_sync_all']        = 'Commandes existantes';
$_['help_sync_all']         = 'Envoie par lots au système toutes les commandes existantes du site. Un nouvel envoi ne crée pas de doublons.';
$_['text_confirm_sync_all'] = 'Envoyer toutes les commandes à Growth contour ? Cela peut prendre du temps pour une grande base de données.';
$_['text_sync_all_done']    = 'Terminé. Toutes les commandes ont été envoyées.';
$_['entry_status_map']      = 'Statuts : site → système';
$_['help_status_map']       = 'Cliquez sur "Récupérer les statuts du système", puis choisissez pour chaque statut du site le statut correspondant du système.';
$_['text_pull_success']     = 'Statuts récupérés : %s.';
$_['entry_status_map_in']   = 'Statuts : système → site';
$_['help_status_map_in']    = 'Quand le statut d\'une commande change dans Growth contour, le statut correspondant de ce tableau est appliqué sur le site.';
$_['entry_paid_statuses']   = 'Statuts de paiement';
$_['help_paid_statuses']    = 'Choisissez les statuts du site qui signifient que la commande est payée. L\'état du paiement est envoyé au système.';
$_['column_oc_status']      = 'Statut sur le site';
$_['column_crm_status']     = 'Statut dans le système';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'Envoyer les paniers abandonnés';
$_['help_cart_enabled']          = 'Les paniers abandonnés sont envoyés à Growth contour selon un calendrier afin de les rappeler aux clients.';
$_['entry_cart_threshold']       = 'Panier considéré comme abandonné après (min)';
$_['help_cart_threshold']        = 'Nombre de minutes sans activité avant qu\'un panier soit considéré comme abandonné.';
$_['entry_cart_max_age']         = 'Âge maximal du panier (heures)';
$_['help_cart_max_age']          = 'Les paniers plus anciens ne sont pas envoyés.';
$_['entry_cart_min_amount']      = 'Montant minimal du panier';
$_['help_cart_min_amount']       = 'Les paniers d\'un montant inférieur ne sont pas envoyés.';
$_['entry_cart_batch']           = 'Paniers par exécution';
$_['help_cart_batch']            = 'Nombre de paniers à traiter à chaque exécution du planificateur (1-200).';
$_['entry_cart_guests']          = 'Paniers des invités';
$_['help_cart_guests']           = 'Envoyer les paniers des clients sans compte s\'ils ont laissé leurs coordonnées.';
$_['entry_cart_require_contact'] = 'Uniquement avec coordonnées';
$_['help_cart_require_contact']  = 'Envoyer uniquement les paniers contenant un e-mail ou un téléphone.';
$_['entry_cart_require_consent'] = 'Uniquement avec consentement marketing';
$_['help_cart_require_consent']  = 'Envoyer uniquement les paniers des clients ayant accepté de recevoir des messages.';
$_['entry_cart_cron']            = 'Adresse du planificateur';
$_['help_cart_cron']             = 'Ajoutez un appel à cette adresse dans le planificateur de votre hébergement (cron) avec le jeton d\'accès du système au site. L\'exemple ci-dessous s\'exécute toutes les 10 minutes.';
$_['stat_total']                 = 'Total';
$_['stat_open']                  = 'Actifs';
$_['stat_sent']                  = 'Envoyés';
$_['stat_recovered']             = 'Récupérés';
$_['stat_expired']               = 'Expirés';
$_['stat_recovery_rate']         = 'Taux de récupération';

// ─── Catalog ───
$_['tab_cat_products']             = 'Produits';
$_['tab_cat_categories']           = 'Catégories';
$_['tab_cat_attributes']           = 'Attributs';
$_['tab_cat_reviews']              = 'Avis';
$_['tab_cat_customers']            = 'Clients';

$_['button_sync_catalog_all']      = 'Tout synchroniser';
$_['button_sync_products']         = 'Synchroniser les produits';
$_['button_sync_categories']       = 'Synchroniser les catégories';
$_['button_sync_attributes']       = 'Synchroniser les attributs';
$_['button_sync_reviews']          = 'Synchroniser les avis';
$_['button_sync_customers']        = 'Synchroniser les clients';

$_['entry_sync_enabled']           = 'Synchronisation';
$_['entry_sync_match']             = 'Correspondance';
$_['entry_sync_create']            = 'Créer les nouveaux';
$_['entry_sync_update']            = 'Mettre à jour les existants';
$_['entry_sync_missing']           = 'Absents du système';
$_['entry_sync_sku']               = 'Champ de référence du site';
$_['entry_sync_fields']            = 'Champs mis à jour dans les produits existants';
$_['entry_sync_moderation']        = 'Modération depuis le système';
$_['entry_sync_auto']              = 'Automatiquement';
$_['entry_sync_manual']             = 'Manuellement';
$_['entry_sync_batch']              = 'Taille du lot';
$_['entry_sync_cron']               = 'Planificateur du catalogue';

$_['help_sync_products']           = 'Le système transfère les données complètes du produit : noms et descriptions dans toutes les langues, URL SEO, prix, stock, référence, EAN, poids, marque, catégories, options, attributs et toutes les images.';
$_['help_sync_categories']         = 'Le système transfère l\'arborescence des catégories : noms, titres H1, descriptions, balises meta, URL SEO, images, statut, ordre et affichage dans le menu.';
$_['help_sync_attributes']         = 'Le système transfère les groupes et les noms des attributs. Leurs valeurs sont transférées avec les produits.';
$_['help_sync_reviews']            = 'Le système récupère d\'abord les nouveaux avis du site, puis envoie les avis choisis dans le système pour ce site (à l\'heure prévue), sans doublons. Un avis dépublié dans le système est supprimé du site. Activez "Créer les nouveaux" pour que les avis du système apparaissent sur le site.';
$_['help_sync_customers']          = 'Le système transfère les noms, e-mails, téléphones, consentements marketing et adresses des clients. Les mots de passe ne sont pas transférés ; le client peut se connecter via "Mot de passe oublié".';
$_['help_sync_reviews_moderation'] = 'L\'approbation, le refus ou la suppression d\'un avis dans le système l\'active ou le désactive sur le site.';
$_['help_sync_sku']                = 'Le champ du produit sur le site qui contient la référence. S\'il est vide, un autre champ est utilisé.';
$_['help_sync_fields']             = 'Concerne uniquement les produits existants. Pour les nouveaux produits et la "Réécriture complète", toutes les données sont toujours écrites.';
$_['help_sync_match']              = 'Comment trouver sur le site l\'enregistrement correspondant à celui du système. "Par ID du système" signifie que l\'ID du site doit être identique à celui du système.';
$_['help_sync_missing']            = 'Que faire des enregistrements reçus auparavant du système mais qui n\'y sont plus. Exécuté uniquement après une synchronisation complète sans erreur.';
$_['help_sync_batch']              = 'Nombre d\'enregistrements transférés par le système en une requête (10-500). Valeur plus faible pour un hébergement modeste, plus élevée pour une synchronisation plus rapide.';
$_['help_sync_manual']             = 'Lance la synchronisation avec les paramètres enregistrés. Après une modification, cliquez d\'abord sur "Enregistrer".';
$_['help_sync_cron']               = 'La synchronisation automatique ne fonctionne que si cette commande est ajoutée au planificateur de votre hébergement (cron) et s\'exécute toutes les 5 minutes. L\'intervalle de chaque section se règle dans ses paramètres.';

$_['text_match_map']               = 'Uniquement les liens enregistrés';
$_['text_match_sku']               = 'Par référence (lier aux enregistrements existants du site)';
$_['text_match_name']              = 'Par nom (lier aux enregistrements existants du site)';
$_['text_match_email']             = 'Par e-mail (lier aux enregistrements existants du site)';
$_['text_match_id']                = 'Par ID du système (ID du site = ID du système ; les enregistrements existants ayant cet ID sont écrasés)';
$_['text_missing_disable']         = 'Désactiver sur le site';
$_['text_missing_delete']          = 'Supprimer du site';
$_['text_missing_keep']            = 'Laisser inchangé';
$_['text_missing_out_of_stock']    = 'En rupture de stock (quantité 0, le produit reste sur le site)';
$_['text_sku_model']               = 'Modèle (model)';
$_['text_sku_sku']                 = 'Référence (sku)';

$_['text_field_price']             = 'Prix';
$_['text_field_quantity']          = 'Stock';
$_['text_field_status']            = 'Statut (activé/désactivé)';
$_['text_field_content']            = 'Nom, descriptions, SEO, images, marque';
$_['text_field_categories']         = 'Catégories du produit';
$_['text_field_options']            = 'Options du produit (taille, couleur, etc.)';
$_['text_field_attributes']        = 'Attributs du produit';

$_['text_opt_force']               = 'Réécriture complète';
$_['text_opt_resume']              = 'Reprendre la tâche interrompue';
$_['text_opt_wipe']                = 'Supprimer toutes les données du site avant le chargement';
$_['text_wipe_prompt']             = 'ATTENTION ! Toutes les données de cette section sur le site seront définitivement supprimées. Pour confirmer, saisissez DELETE :';
$_['text_confirm_sync_catalog_all']= 'Lancer la synchronisation des catégories, attributs, produits, avis et clients ?';

$_['text_auto_off']                = 'Désactivé';
$_['text_auto_15']                 = 'Toutes les 15 minutes';
$_['text_auto_60']                 = 'Toutes les heures';
$_['text_auto_360']                = 'Toutes les 6 heures';
$_['text_auto_1440']               = 'Une fois par jour';

$_['text_run_started']             = 'lancé';
$_['text_run_busy']                = 'déjà en cours';
$_['text_run_not_supported']       = 'non pris en charge par le système';

$_['column_entity']                = 'Données';
$_['column_in_shop']               = 'Sur le site';
$_['column_status']                = 'Statut';
$_['column_progress']              = 'Progression';
$_['column_counters']              = 'Résultats';
$_['column_speed']                 = 'Vitesse / temps restant';

$_['text_job_queued']              = 'en file d\'attente';
$_['text_job_running']             = 'en cours';
$_['text_job_done']                = 'terminé';
$_['text_job_cancelled']           = 'annulé';
$_['text_job_error']               = 'erreur';
$_['text_job_stalled']             = 'arrêté (reprendre)';
$_['text_job_not_started']         = 'La synchronisation n\'a pas démarré : le système n\'a pas pu lancer l\'échange avec le site. Vérifiez que la section est activée et que ses paramètres sont enregistrés.';

$_['text_cnt_created']             = 'créés';
$_['text_cnt_updated']             = 'mis à jour';
$_['text_cnt_unchanged']           = 'inchangés';
$_['text_cnt_skipped']             = 'ignorés';
$_['text_cnt_errors']              = 'erreurs';
$_['text_cnt_pruned']              = 'absents retirés';
$_['text_per_sec']                 = 'enr./s';
$_['text_unit_h']                  = 'h';
$_['text_unit_m']                  = 'min';
$_['text_unit_s']                  = 's';

// ─── Logs ───
$_['text_no_logs']         = 'Le journal ne contient encore aucune entrée.';
$_['text_clear_success']   = 'Journal vidé.';
$_['text_confirm_clear']   = 'Vider tout le journal ?';
$_['column_time']          = 'Heure';
$_['column_event']         = 'Événement';
$_['column_order']         = 'Commande';
$_['column_http']          = 'HTTP';
$_['column_result']        = 'Résultat';
$_['column_message']       = 'Message';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = 'DOUBLON';
$_['text_log_fail']        = 'ERREUR';

// ─── Support: Module Description ───
$_['text_about_title']   = 'Growth contour pour OpenCart 3';
$_['text_about_intro']   = 'Le module relie votre boutique en ligne au système Growth contour. Les commandes, les paiements et les paniers abandonnés sont envoyés automatiquement au système ; le catalogue, les avis et les clients passent du système au site. Le système est la source principale des données, et le site en reçoit les informations à jour.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = 'Commandes';
$_['text_about_orders']        = '<ul><li>Chaque nouvelle commande est envoyée immédiatement au système : client, coordonnées, adresse, livraison, paiement, produits avec options, remises, commentaires et balises UTM.</li><li>Un nouvel envoi de la commande ne crée pas de doublons.</li><li>Les commandes existantes s\'envoient par lots d\'un seul bouton.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = 'Synchronisation des statuts dans les deux sens';
$_['text_about_statuses']        = '<ul><li>Les statuts du site sont associés à ceux du système.</li><li>Les changements de statut sur le site sont envoyés au système, et ceux du système au site.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = 'Paiements';
$_['text_about_payments']        = '<ul><li>Les statuts choisis sont considérés comme "payé" : le système sait aussitôt que la commande est payée.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'Paniers abandonnés';
$_['text_about_cart']        = '<ul><li>Le module conserve les paniers et les coordonnées saisies lors de la commande.</li><li>Les paniers abandonnés sont envoyés au système pour les rappels. Vous réglez la durée d\'inactivité, le montant minimal, les paniers des invités et l\'exigence de coordonnées ou de consentement.</li><li>Le lien du rappel restaure le panier sur le site. Après la commande, le panier est automatiquement marqué comme récupéré.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'Catalogue : système → site';
$_['text_about_catalog']        = '<ul><li><b>Catégories</b> - arborescence, noms, titres H1, descriptions, balises meta, URL SEO, images, statut, ordre et menu.</li><li><b>Produits</b> - noms et descriptions dans toutes les langues, URL SEO, prix, stock, référence, EAN, poids, marque, catégories et toutes les images.</li><li><b>Options</b> - type, valeur, prix, quantité, poids et points ; les majorations en pourcentage sont converties en montants.</li><li><b>Attributs</b> - groupes, noms et valeurs des produits dans chaque langue : listes, nombres avec unités, dates et texte.</li><li><b>Avis</b> - apparaissent sur le site sans doublons ; la modération dans le système les active ou les désactive.</li><li><b>Clients</b> - nom, e-mail, téléphone, consentement marketing et adresses avec pays et région. L\'ID du client sur le site est renvoyé au système.</li><li>Pour ocStore, les titres H1 et la catégorie principale du produit sont renseignés.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = 'Modes de synchronisation';
$_['text_about_modes']        = '<ul><li><b>Correspondance</b> : par ID du système (ID du site = ID du système), référence, nom, e-mail ou uniquement par liens enregistrés.</li><li><b>Créer les nouveaux</b> et <b>Mettre à jour les existants</b> se règlent séparément pour chaque section.</li><li><b>Absents du système</b> - désactiver, supprimer ou laisser inchangé.</li><li><b>Réécriture complète</b> - écrire toutes les données, même inchangées.</li><li><b>Supprimer toutes les données du site avant le chargement</b> - retirer les données de démonstration avant le premier chargement.</li><li>Seuls les enregistrements modifiés sont transférés, les synchronisations suivantes ne prennent donc que quelques secondes.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = 'Progression, annulation et reprise';
$_['text_about_progress']        = '<ul><li>La synchronisation se fait par lots et convient à des millions de produits.</li><li>Le tableau affiche la progression, les enregistrements créés, mis à jour et ignorés, les erreurs, la vitesse et le temps restant estimé.</li><li>La synchronisation peut être annulée puis reprise au même endroit.</li><li>Les lots interrompus sont relancés automatiquement.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = 'Planification automatique';
$_['text_about_auto']        = '<ul><li>Chaque section a son propre intervalle : 15 minutes, une heure, six heures ou un jour.</li><li>Fonctionne avec le planificateur de l\'hébergement.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'Sécurité';
$_['text_about_security']        = '<ul><li>L\'échange est protégé dans les deux sens par des jetons d\'accès et des requêtes signées numériquement, avec protection contre la répétition.</li><li>Le jeton peut être changé sans interruption : l\'ancien reste valable jusqu\'à la fin du changement.</li><li>Les images sont téléchargées uniquement depuis l\'adresse de votre système.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'Journal';
$_['text_about_logs']        = '<ul><li>Chaque envoi de commande est inscrit au journal avec son résultat et le message d\'erreur.</li></ul>';

$_['text_start_title']  = 'Démarrage rapide';
$_['text_start_steps']  = '<ol><li>Dans Growth contour, créez une intégration pour la plateforme OpenCart et indiquez l\'adresse du site.</li><li>Copiez depuis le module le "Jeton d\'accès du système au site" et collez-le dans les paramètres de l\'intégration dans Growth contour.</li><li>Dans le système, créez un jeton pour cette intégration et collez-le dans le champ "Jeton d\'accès au système" du module. Indiquez l\'adresse du système et l\'ID d\'intégration.</li><li>Dans l\'onglet "Commandes", activez l\'envoi des commandes et associez les statuts.</li><li>Dans l\'onglet "Catalogue", activez les sections voulues, choisissez les modes de synchronisation et cliquez sur "Tout synchroniser".</li></ol>';

$_['text_about_version'] = 'Growth contour 2.6.0, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'Nous contacter';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'Commandes et partenariats';
$_['text_contact_sales_text']      = 'Configuration, développement, partenariat et questions générales.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'Assistance';
$_['text_contact_support_text']    = 'Questions sur l\'utilisation et la configuration du système.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = 'Signaler une erreur';
$_['text_contact_bugs_text']       = 'Quelque chose ne fonctionne pas ? Écrivez directement à nos développeurs.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'Sécurité';
$_['text_contact_security_text']   = 'Vous avez trouvé une vulnérabilité ? Signalez-la-nous de façon confidentielle avant toute divulgation publique.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'Vous n\'êtes pas autorisé à modifier les paramètres de Growth contour.';
$_['error_credentials']    = 'Renseignez d\'abord "Adresse du système" et "Jeton d\'accès au système" dans l\'onglet "Paramètres", puis enregistrez.';
$_['error_pull']           = 'Impossible de récupérer les statuts (HTTP %s) : %s';
$_['error_wipe_confirm']   = 'La suppression n\'a pas été confirmée.';
$_['error_connection']     = 'Impossible de se connecter au serveur.';
$_['error_generic']        = 'Erreur.';

// ─── Import to System ───
$_['tab_import']                 = 'Importer dans le système';
$_['text_imp_intro']             = 'Importation des produits de ce site dans Growth contour. Commencez par la "Simulation" : elle montre exactement ce qui sera transféré et comment. Effectuez ensuite une importation "D\'essai" de quelques produits (elle peut être entièrement annulée), puis seulement l\'importation "Complète".';
$_['text_imp_settings']          = 'Quoi importer et comment';
$_['entry_imp_mode']             = 'Mode';
$_['text_imp_mode_dry']          = 'Simulation';
$_['text_imp_mode_trial']        = 'D\'essai (N produits)';
$_['text_imp_mode_full']         = 'Complète';
$_['help_imp_mode']              = 'La simulation n\'écrit aucune donnée : elle recherche les correspondances, vérifie les produits selon toutes les règles et affiche le résultat. L\'importation d\'essai transfère réellement le nombre de produits indiqué et peut être annulée d\'un seul bouton après vérification.';
$_['entry_imp_limit']            = 'Quantité / ID';
$_['placeholder_imp_ids']        = 'ID des produits du site séparés par des virgules (facultatif)';
$_['help_imp_limit']             = 'Nombre de produits à traiter (0 = tous). Si des ID sont indiqués, seuls ces produits du site sont traités.';
$_['entry_imp_match']            = 'Rechercher le produit dans le système';
$_['column_imp_site_field']      = 'Champ du site';
$_['column_imp_crm_field']       = 'Champ du système';
$_['button_imp_add_rule']        = 'Ajouter une règle';
$_['text_imp_rule_link']         = 'Lien existant';
$_['help_imp_match']             = 'Les règles sont vérifiées de haut en bas. La première qui trouve exactement un produit est appliquée. Si plusieurs produits sont trouvés, la ligne est marquée en erreur et le produit n\'est pas modifié. Ainsi, un second site avec les mêmes produits est lié aux enregistrements existants au lieu de créer des doublons.';
$_['error_imp_rules']            = 'Ajoutez au moins une règle de recherche.';
$_['entry_imp_new']              = 'Introuvable dans le système';
$_['text_imp_new_create']        = 'Créer de nouveaux produits';
$_['text_imp_new_skip']          = 'Ignorer';
$_['text_imp_status_draft']      = 'Statut : brouillon';
$_['text_imp_status_active']     = 'Statut : actif';
$_['text_imp_status_site']       = 'Statut : comme sur le site';
$_['text_imp_sku_sku']           = 'Référence du système = référence du site';
$_['text_imp_sku_model']         = 'Référence du système = modèle du site';
$_['text_imp_sku_none']          = 'Référence : selon les paramètres du système';
$_['entry_imp_match_found']      = 'Trouvé dans le système';
$_['text_imp_match_link']        = 'Lier uniquement';
$_['text_imp_match_update']      = 'Lier et mettre à jour';
$_['text_imp_upd_price']         = 'prix';
$_['text_imp_upd_stock']         = 'stock';
$_['text_imp_upd_status']        = 'statut';
$_['text_imp_upd_content']       = 'Contenu du produit :';
$_['text_imp_upd_names']         = 'noms, descriptions, SEO';
$_['text_imp_upd_codes']         = 'codes (modèle, EAN, etc.)';
$_['text_imp_upd_brand']         = 'fabricant';
$_['text_imp_upd_categories']    = 'catégories';
$_['text_imp_upd_images']        = 'images';
$_['text_imp_upd_attributes']    = 'attributs';
$_['text_imp_upd_options']       = 'options';
$_['text_imp_content_fill']      = 'Remplir uniquement les champs vides';
$_['text_imp_content_overwrite'] = 'Remplacer par les données du site (les catégories sont ajoutées)';
$_['entry_imp_content']          = 'Listes de référence et images';
$_['text_imp_cat_path']          = 'Catégories : rechercher par chemin ou créer';
$_['text_imp_cat_match']         = 'Catégories : rechercher uniquement les existantes';
$_['text_imp_cat_none']          = 'Catégories : ne pas importer';
$_['text_imp_brand_create']      = 'Fabricants : rechercher ou créer';
$_['text_imp_brand_match']       = 'Fabricants : rechercher uniquement les existants';
$_['text_imp_brand_none']        = 'Fabricants : ne pas importer';
$_['text_imp_images']            = 'Télécharger les images';
$_['text_imp_link_site']         = 'Enregistrer les liens sur le site';
$_['entry_imp_dict']             = 'Attributs et options';
$_['text_imp_attr_create']       = 'Attributs : rechercher par nom ou créer';
$_['text_imp_attr_match']        = 'Attributs : rechercher uniquement les existants';
$_['text_imp_attr_none']         = 'Attributs : ne pas importer';
$_['text_imp_opt_create']        = 'Options : rechercher par nom ou créer';
$_['text_imp_opt_match']         = 'Options : rechercher uniquement les existantes';
$_['text_imp_opt_none']          = 'Options : ne pas importer';
$_['text_imp_related']           = 'Produits apparentés';
$_['entry_imp_warehouse']        = 'Entrepôt du stock';
$_['text_imp_no_warehouse']      = '- Ne pas importer le stock -';
$_['entry_imp_langs']            = 'Langues';
$_['entry_imp_groups']           = 'Groupes de clients';
$_['help_imp_groups']            = 'Pour les promotions, les remises sur quantité et les points de fidélité. * indique le groupe par défaut du site (généralement "Tous les clients").';
$_['text_imp_auto']              = 'Automatiquement';
$_['text_imp_group_all']         = 'Tous les clients';
$_['text_imp_group_skip']        = '- Ne pas importer -';
$_['button_imp_start']           = 'Lancer';
$_['button_imp_save']            = 'Enregistrer les paramètres';
$_['text_imp_saved']             = 'Les paramètres d\'importation ont été enregistrés.';
$_['text_imp_started']           = 'Lancé, tâche n° %s';
$_['text_imp_confirm_full']      = 'Lancer l\'importation complète de tous les produits du site dans le système ?';
$_['text_imp_confirm_rollback']  = 'Annuler les effets de cette tâche ? Les produits créés iront à la corbeille, les prix, stocks et statuts modifiés seront rétablis, et les nouveaux liens ainsi que les catégories et fabricants vides créés lors de l\'importation seront supprimés.';
$_['text_imp_progress']          = 'Progression et historique';
$_['button_imp_cancel']           = 'Arrêter';
$_['button_imp_resume']           = 'Reprendre';
$_['button_imp_rollback']         = 'Rétablir l\'état précédent';
$_['button_imp_report']           = 'Rapport';
$_['button_imp_refresh']          = 'Actualiser';
$_['column_imp_mode']             = 'Mode';
$_['column_imp_status']           = 'Statut';
$_['column_imp_processed']        = 'Traités';
$_['column_imp_result']           = 'Résultat';
$_['column_imp_date']             = 'Créé';
$_['text_imp_st_queued']          = 'en file d\'attente';
$_['text_imp_st_running']         = 'en cours';
$_['text_imp_st_done']             = 'terminé';
$_['text_imp_st_failed']           = 'échec';
$_['text_imp_st_cancelled']        = 'arrêté';
$_['text_imp_st_interrupted']      = 'interrompu';
$_['text_imp_st_rolling_back']     = 'rétablissement…';
$_['text_imp_st_rolled_back']      = 'état rétabli';
$_['text_imp_cnt_created']         = 'créés';
$_['text_imp_cnt_linked']          = 'liés';
$_['text_imp_cnt_updated']         = 'mis à jour';
$_['text_imp_cnt_skipped']         = 'ignorés';
$_['text_imp_cnt_errors']          = 'erreurs';
$_['text_imp_cnt_warnings']        = 'avec avertissements';
$_['text_imp_report']              = 'Rapport par produit';
$_['text_imp_all']                 = 'Tous';
$_['text_imp_act_create']          = 'Nouveau';
$_['text_imp_act_link']            = 'Lien';
$_['text_imp_act_update']          = 'Mise à jour';
$_['text_imp_act_skip']            = 'Ignorer';
$_['text_imp_act_error']           = 'Erreur';
$_['text_imp_warnings']            = 'Avertissements';
$_['placeholder_imp_search']      = 'ID, référence ou nom';
$_['column_imp_site_id']          = 'ID sur le site';
$_['column_imp_sku']              = 'Référence';
$_['column_imp_name']             = 'Nom';
$_['column_imp_action']           = 'Action';
$_['column_imp_matched']          = 'Trouvé par';
$_['column_imp_crm_id']           = 'Produit dans le système';
$_['column_imp_message']          = 'Détails';
$_['text_imp_preview']            = 'Aperçu dans le système';
$_['text_imp_none']               = 'Aucune donnée';
$_['error_imp_scope']             = 'Le jeton d\'accès n\'a pas le droit "Importer les produits du site dans le système". Activez-le dans le système : Paramètres → Jetons API.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = 'Démarrage sans risque';
$_['text_about_safe']            = '<ul><li>Après l\'installation, tout est désactivé : commandes, paniers et échange du catalogue ne fonctionnent pas et rien ne change sur le site.</li><li>Activez les sections voulues et cliquez sur "Enregistrer" en haut de la page : tous les onglets sont enregistrés en une fois, sans rechargement.</li><li>"Absents du système" est réglé par défaut sur "Laisser inchangé" : les produits du site ne sont ni désactivés ni supprimés.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'Importation des produits du site dans le système';
$_['text_about_import']          = '<ul><li>Transfère dans le système les produits existants du site : noms, descriptions, SEO, prix, stock, codes, fabricants, catégories, images, attributs, options et produits apparentés.</li><li>Les produits sont recherchés dans le système selon des règles (lien, référence, modèle, EAN…) : un second site avec les mêmes produits est lié aux enregistrements existants, sans doublons.</li><li>La "Simulation" montre le résultat à l\'avance ; l\'importation "D\'essai" de quelques produits s\'annule d\'un seul bouton.</li><li>Rapport pour chaque produit : ce qui a été créé, lié, mis à jour ou ignoré, et pourquoi.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = 'Livraison';
$_['text_about_delivery']        = '<ul><li>Lors de la commande, le module enregistre un instantané de la livraison : champs de la commande, de la session et du formulaire, même si le module de livraison (y compris chiffré) ne les écrit pas dans la commande.</li><li>Les règles d\'analyse déterminent le transporteur, le type de service, la ville, l\'agence ou la consigne. Pour Nova Poshta, la ref est recherchée dans les tables du module Nova Poshta du site.</li><li>Les règles peuvent être testées sur n\'importe quelle commande et les commandes existantes analysées à nouveau.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'Connexion au système';
$_['button_check_connection']  = 'Vérifier la connexion';
$_['help_check_connection']    = 'Vérifie l\'adresse du système et le jeton d\'accès des champs ci-dessus (fonctionne avant l\'enregistrement) : si le système répond, si le jeton est accepté et si ce site est autorisé.';
$_['text_check_ok']            = 'Connecté : le système a répondu en %s ms, le jeton est accepté. Statuts de commande dans le système : %s.';
$_['error_check_empty']        = 'Renseignez "Adresse du système" et "Jeton d\'accès au système".';
$_['error_check_domain']       = 'L\'adresse du système doit commencer par https:// (par exemple https://demo.growthcontour.com).';
$_['error_check_network']      = 'Connexion impossible à %s : %s. Vérifiez l\'adresse du système et si le serveur du site a accès à Internet (pare-feu, certificat SSL).';
$_['error_check_auth']         = 'Le système a refusé la requête (HTTP %s) : %s. Vérifiez le jeton d\'accès, ses droits et que l\'adresse de ce site figure parmi les domaines autorisés du jeton.';
$_['error_check_404']          = 'Aucun système trouvé à l\'adresse %s (HTTP 404). Vérifiez l\'adresse : elle ne doit pas contenir de chemin à la fin.';
$_['error_check_http']         = 'Le système a renvoyé l\'erreur HTTP %s : %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = 'Une seule commande';
$_['placeholder_send_order']   = 'ID de la commande';
$_['button_send_order']        = 'Envoyer';
$_['help_send_order']          = 'Envoie au système la commande du site portant cet ID : nouvelle ou à nouveau (après correction d\'une erreur). Aucun doublon n\'est créé.';
$_['text_send_order_ok']       = 'La commande n° %s a été envoyée et acceptée par le système.';
$_['text_send_order_dup']      = 'La commande n° %s existe déjà dans le système : données mises à jour, aucun doublon créé.';
$_['error_send_order_missing'] = 'La commande n° %s est introuvable sur le site.';
$_['error_send_order_push']    = 'Le site n\'a pas pu lancer l\'envoi (HTTP %s). Détails : %s. HTTP 401 - le "Jeton d\'accès du système au site" ne correspond pas ; HTTP 0 - le serveur ne peut pas se joindre lui-même (DNS, Cloudflare, pare-feu, SSL) : transmettez les détails à votre hébergeur.';
$_['error_send_order_nolog']   = 'La commande n° %s n\'a pas été envoyée : le module n\'a pas contacté le système. Consultez ci-dessus les points de "Vérification de l\'envoi des commandes".';
$_['error_send_order_failed']  = 'La commande n° %s n\'a pas été acceptée (HTTP %s) : %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = 'Vérification de l\'envoi des commandes';
$_['diag_module_ok']       = 'Le module est activé.';
$_['diag_module_bad']      = 'Le module est désactivé : activez-le dans l\'onglet "Paramètres" et cliquez sur "Enregistrer".';
$_['diag_orders_ok']       = 'L\'envoi des commandes est activé.';
$_['diag_orders_bad']      = 'L\'envoi des commandes est désactivé : activez-le ci-dessus et cliquez sur "Enregistrer".';
$_['diag_creds_ok']        = 'L\'adresse du système et le jeton d\'accès au système sont renseignés.';
$_['diag_creds_bad']       = '"Adresse du système" ou "Jeton d\'accès au système" n\'est pas renseigné (onglet "Paramètres").';
$_['diag_events_ok']       = 'Les événements de commande d\'OpenCart sont enregistrés et activés.';
$_['diag_events_bad']      = 'Des événements OpenCart manquent ou sont désactivés : %s. Sans eux, les commandes ne sont pas envoyées. Cliquez sur "Enregistrer", le module les rétablira.';
$_['diag_files_ok']        = 'Les fichiers du module sont présents sur le site et proviennent du même paquet.';
$_['diag_files_missing']   = 'Des fichiers du module manquent sur le site : %s. Téléversez-les depuis le paquet du module.';
$_['diag_files_mismatch']  = 'Les fichiers du module proviennent de paquets différents : le contrôleur du site (catalog/controller/extension/module/growthcontour.php) appelle l\'instantané de livraison, mais le modèle du site (catalog/model/extension/module/growthcontour.php) ne possède pas cette méthode. La commande échoue donc au moment de l\'envoi. Téléversez le modèle du même paquet.';
$_['diag_last_none']       = 'Aucune commande n\'a encore été envoyée. Passez une commande de test sur le site et cliquez sur "Enregistrer" ou rechargez la page : le résultat s\'affichera ici.';
$_['diag_last_ok']         = 'Dernier envoi : %s, commande n° %s - acceptée par le système.';
$_['diag_last_bad']        = 'Dernier envoi : %s, commande n° %s - erreur : %s. Détails dans l\'onglet "Journal".';

// ─── Delivery ───
$_['tab_delivery']               = 'Livraison';
$_['text_delivery_intro']        = 'Lors de la commande, le module enregistre un instantané de la livraison : les champs de la commande ainsi que les données de session et de formulaire liées à la livraison. Ainsi, rien n\'est perdu même si le module de livraison (y compris chiffré) ne les écrit pas dans la commande. L\'instantané est ensuite analysé selon les règles ci-dessous : transporteur, type de service, ville, agence ou consigne avec ref. Pour Nova Poshta, la ref est trouvée automatiquement dans les tables du module Nova Poshta du site : par un UUID de l\'instantané ou par le numéro "№123" et la ville.';
$_['text_delivery_rules']        = 'Règles d\'analyse (JSON)';
$_['help_delivery_rules']        = 'Un tableau de règles ; la première qui correspond au code de livraison (<code>shipping_code</code>) est appliquée.<br><code>match</code> - code exact (<code>novaposhta.poshtomat</code>) ou expression régulière (<code>/^novaposhta\\./</code>) ;<br><code>carrier</code> - transporteur (<code>novaposhta</code>) ; <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code> ;<br><code>fields</code> - d\'où prendre les valeurs : <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. Source : <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code> ; avec une expression régulière - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1er groupe) ; plusieurs - séparées par <code>||</code> (la première non vide) ; constante - <code>=text</code>.<br><code>auto: false</code> - désactiver la recherche automatique de la ref dans les tables Nova Poshta. Les chemins de <code>session</code> / <code>post</code> s\'affichent avec le bouton "Instantané" dans la liste ci-dessous.';
$_['help_delivery_save']         = 'Les règles sont enregistrées avec le bouton "Enregistrer" en haut de la page, en même temps que les autres paramètres.';
$_['entry_delivery_test']        = 'Tester sur la commande n°';
$_['button_delivery_test']       = 'Tester';
$_['entry_delivery_reparse']     = 'Analyser à nouveau les dernières';
$_['button_delivery_reparse']    = 'Analyser à nouveau';
$_['text_delivery_recent']       = 'Dernières commandes';
$_['text_delivery_all']          = 'Tous';
$_['text_delivery_st_ok']        = 'Complet';
$_['text_delivery_st_partial']   = 'Partiel';
$_['text_delivery_st_empty']     = 'Vide';
$_['text_delivery_st_none']      = 'Pas un service de livraison';
$_['text_delivery_empty_list']   = 'Aucune donnée';
$_['button_delivery_raw']        = 'Instantané';
$_['column_delivery_method']     = 'Mode';
$_['column_delivery_status']     = 'État';
$_['column_delivery_city']       = 'Ville';
$_['column_delivery_point']      = 'Agence / adresse';
$_['column_delivery_found']      = 'Trouvé par';
$_['text_delivery_saved']        = 'Règles enregistrées. Cliquez sur "Analyser à nouveau" pour les appliquer aux commandes existantes.';
$_['text_delivery_reparsed']     = 'Commandes analysées à nouveau : %s';
$_['error_delivery_rules']       = 'Erreur dans les règles : %s';
$_['error_delivery_order']       = 'Commande introuvable.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'Les paramètres d\'importation sont enregistrés avec le bouton "Enregistrer" en haut de la page, en même temps que les autres, et automatiquement au lancement de l\'importation.';

// Orders queue
$_['diag_queue_bad'] = 'Commandes refusées : %d (%s). Consultez le motif dans le journal, puis renvoyez-les par leur numéro';
$_['diag_queue_wait'] = 'Commandes en attente d\'une nouvelle tentative : %d. Elles sont envoyées automatiquement';
$_['diag_queue_ok'] = 'Aucune commande dans la file d\'attente';
$_['text_sync_all_waiting'] = 'Commandes pas encore acceptées par le système : %d. Le motif est dans le journal. Elles restent dans la file d\'attente et seront renvoyées automatiquement.';

// Order state from the system
$_['entry_show_info'] = 'Afficher au client dans la commande';
$_['help_show_info'] = 'Le système envoie l\'état du paiement, les numéros de suivi et les numéros de série (IMEI) de la commande. Les éléments cochés apparaissent sur la page de la commande dans le compte du client. Dans l\'administration, la page de la commande affiche toujours tout. Dans le système, activez l\'envoi des modifications de commandes vers le site dans les paramètres de l\'intégration.';
$_['text_show_payment'] = 'État du paiement';
$_['text_show_shipments'] = 'Numéro de suivi et état du colis';
$_['text_show_serials'] = 'Numéros de série, IMEI';
