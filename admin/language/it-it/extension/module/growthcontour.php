<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = 'Estensioni';
$_['text_success']         = 'Le impostazioni di Growth contour sono state salvate.';
$_['text_edit']            = 'Impostazioni di Growth contour';
$_['text_enabled']         = 'Attivato';
$_['text_disabled']        = 'Disattivato';
$_['text_none']            = '--- Nessuno ---';
$_['text_ok']              = 'Fatto';
$_['text_never']           = 'Mai';

// Tabs
$_['tab_settings']         = 'Impostazioni';
$_['tab_orders']           = 'Ordini';
$_['tab_cart']             = 'Carrelli abbandonati';
$_['tab_catalog']          = 'Catalogo';
$_['tab_support']          = 'Assistenza';
$_['tab_logs']             = 'Registro';

// Buttons
$_['button_copy']          = 'Copia';
$_['button_regenerate']    = 'Genera nuova chiave';
$_['button_revoke_old']    = 'Completa il cambio della chiave';
$_['button_sync_statuses'] = 'Ottieni gli stati dal sistema';
$_['button_sync_all']      = 'Invia tutti gli ordini al sistema';
$_['button_refresh_logs']  = 'Aggiorna';
$_['button_clear_logs']    = 'Svuota registro';
$_['button_cancel_sync']   = 'Annulla';

// ─── Settings ───
$_['entry_status']             = 'Modulo';
$_['entry_domain']             = 'Indirizzo del sistema';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'L\'indirizzo del Suo sistema Growth contour, ad esempio https://demo.growthcontour.com';
$_['entry_token']              = 'Token di accesso al sistema';
$_['help_token']               = 'Il token rilasciato da Growth contour per questo negozio (Impostazioni → Token API). Il modulo lo usa per inviare ordini e carrelli e per avviare la sincronizzazione del catalogo. Per avviarla il token deve avere il permesso "Leggere dati".';
$_['entry_integration']        = 'ID integrazione';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'L\'ID dell\'integrazione di questo negozio in Growth contour (Impostazioni → Integrazioni).';
$_['entry_inbound_token']      = 'Token di accesso del sistema al sito';
$_['help_inbound_token']       = 'Con questo token Growth contour accede al Suo sito e trasmette le modifiche degli stati e i dati del catalogo. Copiarlo nelle impostazioni dell\'integrazione in Growth contour (campo del token del sito). Viene generato automaticamente all\'installazione del modulo.';
$_['text_rotation_active']     = 'Cambio della chiave in corso: la vecchia chiave è ancora accettata. Dopo aver inserito la nuova chiave nel sistema, premere "Completa il cambio della chiave".';
$_['text_confirm_regenerate']  = 'Generare una nuova chiave? La vecchia funzionerà finché non completa il cambio, ma la nuova va inserita in Growth contour.';
$_['text_token_regenerated']   = 'È stata generata una nuova chiave. Inserirla nelle impostazioni dell\'integrazione in Growth contour.';
$_['text_confirm_revoke_old']  = 'Revocare la vecchia chiave? Dopo sarà accettata solo quella nuova.';
$_['text_old_revoked']         = 'La vecchia chiave è stata revocata. Il cambio della chiave è completato.';

// ─── Orders ───
$_['entry_send_status']     = 'Invia gli ordini al sistema';
$_['help_send_status']      = 'Ogni nuovo ordine e ogni modifica del suo stato sul sito vengono inviati subito a Growth contour.';
$_['entry_sync_all']        = 'Ordini esistenti';
$_['help_sync_all']         = 'Invia al sistema a blocchi tutti gli ordini esistenti del sito. Un nuovo invio non crea duplicati.';
$_['text_confirm_sync_all'] = 'Inviare tutti gli ordini a Growth contour? Con un database grande può richiedere del tempo.';
$_['text_sync_all_done']    = 'Fatto. Tutti gli ordini sono stati inviati.';
$_['entry_status_map']      = 'Stati: sito → sistema';
$_['help_status_map']       = 'Premere "Ottieni gli stati dal sistema", poi scegliere per ogni stato del sito lo stato corrispondente del sistema.';
$_['text_pull_success']     = 'Stati ottenuti: %s.';
$_['entry_status_map_in']   = 'Stati: sistema → sito';
$_['help_status_map_in']    = 'Quando lo stato di un ordine cambia in Growth contour, sul sito viene impostato lo stato corrispondente di questa tabella.';
$_['entry_paid_statuses']   = 'Stati di pagamento';
$_['help_paid_statuses']    = 'Scegliere gli stati del sito che indicano che l\'ordine è pagato. Lo stato del pagamento viene inviato al sistema.';
$_['column_oc_status']      = 'Stato sul sito';
$_['column_crm_status']     = 'Stato nel sistema';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'Invia i carrelli abbandonati';
$_['help_cart_enabled']          = 'I carrelli abbandonati vengono inviati a Growth contour secondo un programma, per ricordarli ai clienti.';
$_['entry_cart_threshold']       = 'Carrello considerato abbandonato dopo (min)';
$_['help_cart_threshold']        = 'Quanti minuti senza attività devono passare perché un carrello sia considerato abbandonato.';
$_['entry_cart_max_age']         = 'Età massima del carrello (ore)';
$_['help_cart_max_age']          = 'I carrelli più vecchi non vengono inviati.';
$_['entry_cart_min_amount']      = 'Importo minimo del carrello';
$_['help_cart_min_amount']       = 'I carrelli con un importo inferiore non vengono inviati.';
$_['entry_cart_batch']           = 'Carrelli per esecuzione';
$_['help_cart_batch']            = 'Quanti carrelli elaborare a ogni esecuzione del pianificatore (1-200).';
$_['entry_cart_guests']          = 'Carrelli degli ospiti';
$_['help_cart_guests']           = 'Inviare i carrelli dei clienti senza account, se hanno lasciato i contatti.';
$_['entry_cart_require_contact'] = 'Solo con contatti';
$_['help_cart_require_contact']  = 'Inviare solo i carrelli che contengono e-mail o telefono.';
$_['entry_cart_require_consent'] = 'Solo con consenso marketing';
$_['help_cart_require_consent']  = 'Inviare solo i carrelli dei clienti che hanno accettato di ricevere messaggi.';
$_['entry_cart_cron']            = 'Indirizzo del pianificatore';
$_['help_cart_cron']             = 'Aggiungere una richiesta a questo indirizzo nel pianificatore dell\'hosting (cron) con il token di accesso del sistema al sito. L\'esempio qui sotto viene eseguito ogni 10 minuti.';
$_['stat_total']                 = 'Totale';
$_['stat_open']                  = 'Attivi';
$_['stat_sent']                  = 'Inviati';
$_['stat_recovered']             = 'Recuperati';
$_['stat_expired']               = 'Scaduti';
$_['stat_recovery_rate']         = 'Tasso di recupero';

// ─── Catalog ───
$_['tab_cat_products']             = 'Prodotti';
$_['tab_cat_categories']           = 'Categorie';
$_['tab_cat_attributes']           = 'Attributi';
$_['tab_cat_reviews']              = 'Recensioni';
$_['tab_cat_customers']            = 'Clienti';

$_['button_sync_catalog_all']      = 'Sincronizza tutto';
$_['button_sync_products']         = 'Sincronizza prodotti';
$_['button_sync_categories']       = 'Sincronizza categorie';
$_['button_sync_attributes']       = 'Sincronizza attributi';
$_['button_sync_reviews']          = 'Sincronizza recensioni';
$_['button_sync_customers']        = 'Sincronizza clienti';

$_['entry_sync_enabled']           = 'Sincronizzazione';
$_['entry_sync_match']             = 'Corrispondenza';
$_['entry_sync_create']            = 'Crea nuovi';
$_['entry_sync_update']            = 'Aggiorna esistenti';
$_['entry_sync_missing']           = 'Assenti nel sistema';
$_['entry_sync_sku']               = 'Campo SKU del sito';
$_['entry_sync_fields']            = 'Campi da aggiornare nei prodotti esistenti';
$_['entry_sync_moderation']        = 'Moderazione dal sistema';
$_['entry_sync_auto']              = 'Automaticamente';
$_['entry_sync_manual']             = 'Manualmente';
$_['entry_sync_batch']              = 'Dimensione del blocco';
$_['entry_sync_cron']               = 'Pianificatore del catalogo';

$_['help_sync_products']           = 'Il sistema trasferisce i dati completi del prodotto: nomi e descrizioni in tutte le lingue, URL SEO, prezzo, giacenza, SKU, EAN, peso, marca, categorie, opzioni, attributi e tutte le immagini.';
$_['help_sync_categories']         = 'Il sistema trasferisce l\'albero delle categorie: nomi, titoli H1, descrizioni, meta tag, URL SEO, immagini, stato, ordine e visibilità nel menu.';
$_['help_sync_attributes']         = 'Il sistema trasferisce i gruppi e i nomi degli attributi. I valori vengono trasferiti insieme ai prodotti.';
$_['help_sync_reviews']            = 'Prima il sistema preleva le nuove recensioni dal sito, poi invia le recensioni scelte nel sistema per questo sito (all\'orario programmato), senza duplicati. Una recensione ritirata nel sistema viene eliminata dal sito. Attivare "Crea nuovi" perché le recensioni del sistema compaiano sul sito.';
$_['help_sync_customers']          = 'Il sistema trasferisce nomi, e-mail, telefoni, consenso marketing e indirizzi dei clienti. Le password non vengono trasferite; il cliente può accedere con "Password dimenticata".';
$_['help_sync_reviews_moderation'] = 'L\'approvazione, il rifiuto o l\'eliminazione di una recensione nel sistema la attiva o disattiva sul sito.';
$_['help_sync_sku']                = 'Il campo del prodotto sul sito che contiene lo SKU. Se è vuoto, viene usato un altro campo.';
$_['help_sync_fields']             = 'Vale solo per i prodotti esistenti. Per i nuovi prodotti e con "Sovrascrittura completa" vengono sempre scritti tutti i dati.';
$_['help_sync_match']              = 'Come trovare sul sito il record corrispondente a quello del sistema. "Per ID del sistema" significa che l\'ID del sito deve coincidere con quello del sistema.';
$_['help_sync_missing']            = 'Cosa fare con i record ricevuti in precedenza dal sistema che ora non ci sono più. Viene eseguito solo dopo una sincronizzazione completa senza errori.';
$_['help_sync_batch']              = 'Quanti record trasferisce il sistema in una richiesta (10-500). Un valore minore per un hosting debole, maggiore per una sincronizzazione più veloce.';
$_['help_sync_manual']             = 'Avvia la sincronizzazione con le impostazioni salvate. Dopo le modifiche premere prima "Salva".';
$_['help_sync_cron']               = 'La sincronizzazione automatica funziona solo se questo comando è nel pianificatore dell\'hosting (cron) e viene eseguito ogni 5 minuti. L\'intervallo di ogni sezione si imposta nelle sue impostazioni.';

$_['text_match_map']               = 'Solo collegamenti salvati';
$_['text_match_sku']               = 'Per SKU (collega ai record esistenti del sito)';
$_['text_match_name']              = 'Per nome (collega ai record esistenti del sito)';
$_['text_match_email']             = 'Per e-mail (collega ai record esistenti del sito)';
$_['text_match_id']                = 'Per ID del sistema (ID del sito = ID del sistema; i record esistenti con questo ID vengono sovrascritti)';
$_['text_missing_disable']         = 'Disattiva sul sito';
$_['text_missing_delete']          = 'Elimina dal sito';
$_['text_missing_keep']            = 'Lascia invariato';
$_['text_missing_out_of_stock']    = 'Non disponibile (quantità 0, il prodotto resta sul sito)';
$_['text_sku_model']               = 'Modello (model)';
$_['text_sku_sku']                 = 'SKU (sku)';

$_['text_field_price']             = 'Prezzo';
$_['text_field_quantity']          = 'Giacenza';
$_['text_field_status']            = 'Stato (attivato/disattivato)';
$_['text_field_content']            = 'Nome, descrizioni, SEO, immagini, marca';
$_['text_field_categories']         = 'Categorie del prodotto';
$_['text_field_options']            = 'Opzioni del prodotto (taglia, colore ecc.)';
$_['text_field_attributes']        = 'Attributi del prodotto';

$_['text_opt_force']               = 'Sovrascrittura completa';
$_['text_opt_resume']              = 'Riprendi l\'attività interrotta';
$_['text_opt_wipe']                = 'Elimina tutti i dati del sito prima del caricamento';
$_['text_wipe_prompt']             = 'ATTENZIONE! Tutti i dati di questa sezione sul sito verranno eliminati definitivamente. Per confermare digitare DELETE:';
$_['text_confirm_sync_catalog_all']= 'Avviare la sincronizzazione di categorie, attributi, prodotti, recensioni e clienti?';

$_['text_auto_off']                = 'Disattivato';
$_['text_auto_15']                 = 'Ogni 15 minuti';
$_['text_auto_60']                 = 'Ogni ora';
$_['text_auto_360']                = 'Ogni 6 ore';
$_['text_auto_1440']               = 'Una volta al giorno';

$_['text_run_started']             = 'avviato';
$_['text_run_busy']                = 'già in esecuzione';
$_['text_run_not_supported']       = 'non supportato dal sistema';

$_['column_entity']                = 'Dati';
$_['column_in_shop']               = 'Sul sito';
$_['column_status']                = 'Stato';
$_['column_progress']              = 'Avanzamento';
$_['column_counters']              = 'Risultati';
$_['column_speed']                 = 'Velocità / tempo rimanente';

$_['text_job_queued']              = 'in coda';
$_['text_job_running']             = 'in esecuzione';
$_['text_job_done']                = 'completato';
$_['text_job_cancelled']           = 'annullato';
$_['text_job_error']               = 'errore';
$_['text_job_stalled']             = 'fermo (riprendere)';
$_['text_job_not_started']         = 'La sincronizzazione non è partita: il sistema non ha potuto avviare lo scambio con il sito. Verificare che la sezione sia attiva e le sue impostazioni salvate.';

$_['text_cnt_created']             = 'creati';
$_['text_cnt_updated']             = 'aggiornati';
$_['text_cnt_unchanged']           = 'invariati';
$_['text_cnt_skipped']             = 'saltati';
$_['text_cnt_errors']              = 'errori';
$_['text_cnt_pruned']              = 'assenti rimossi';
$_['text_per_sec']                 = 'rec./s';
$_['text_unit_h']                  = 'h';
$_['text_unit_m']                  = 'min';
$_['text_unit_s']                  = 's';

// ─── Logs ───
$_['text_no_logs']         = 'Il registro non contiene ancora voci.';
$_['text_clear_success']   = 'Registro svuotato.';
$_['text_confirm_clear']   = 'Svuotare tutto il registro?';
$_['column_time']          = 'Ora';
$_['column_event']         = 'Evento';
$_['column_order']         = 'Ordine';
$_['column_http']          = 'HTTP';
$_['column_result']        = 'Risultato';
$_['column_message']       = 'Messaggio';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = 'DUPLICATO';
$_['text_log_fail']        = 'ERRORE';

// ─── Support: Module Description ───
$_['text_about_title']   = 'Growth contour per OpenCart 3';
$_['text_about_intro']   = 'Il modulo collega il Suo negozio online al sistema Growth contour. Ordini, pagamenti e carrelli abbandonati vengono inviati automaticamente al sistema; catalogo, recensioni e clienti passano dal sistema al sito. Il sistema è la fonte principale dei dati e il sito riceve da esso le informazioni aggiornate.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = 'Ordini';
$_['text_about_orders']        = '<ul><li>Ogni nuovo ordine viene inviato subito al sistema: cliente, contatti, indirizzo, spedizione, pagamento, prodotti con opzioni, sconti, commenti e tag UTM.</li><li>Un nuovo invio dell\'ordine non crea duplicati.</li><li>Gli ordini esistenti si inviano a blocchi con un solo pulsante.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = 'Sincronizzazione degli stati in entrambe le direzioni';
$_['text_about_statuses']        = '<ul><li>Gli stati del sito vengono associati a quelli del sistema.</li><li>Le modifiche degli stati sul sito vengono inviate al sistema, quelle del sistema al sito.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = 'Pagamenti';
$_['text_about_payments']        = '<ul><li>Gli stati scelti valgono come "pagato", così il sistema sa subito che l\'ordine è pagato.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'Carrelli abbandonati';
$_['text_about_cart']        = '<ul><li>Il modulo memorizza i carrelli e i contatti inseriti durante l\'acquisto.</li><li>I carrelli abbandonati vengono inviati al sistema per i promemoria. Si impostano il tempo di inattività, l\'importo minimo, i carrelli degli ospiti e l\'obbligo di contatti o consenso.</li><li>Il link del promemoria ripristina il carrello sul sito. Dopo l\'ordine il carrello viene segnato automaticamente come recuperato.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'Catalogo: sistema → sito';
$_['text_about_catalog']        = '<ul><li><b>Categorie</b> - albero, nomi, titoli H1, descrizioni, meta tag, URL SEO, immagini, stato, ordine e menu.</li><li><b>Prodotti</b> - nomi e descrizioni in tutte le lingue, URL SEO, prezzo, giacenza, SKU, EAN, peso, marca, categorie e tutte le immagini.</li><li><b>Opzioni</b> - tipo, valore, prezzo, quantità, peso e punti; i ricarichi percentuali vengono convertiti in importi.</li><li><b>Attributi</b> - gruppi, nomi e valori dei prodotti in ogni lingua: elenchi, numeri con unità, date e testo.</li><li><b>Recensioni</b> - compaiono sul sito senza duplicati; la moderazione nel sistema le attiva o disattiva.</li><li><b>Clienti</b> - nome, e-mail, telefono, consenso marketing e indirizzi con paese e regione. L\'ID del cliente sul sito viene restituito al sistema.</li><li>Per ocStore vengono compilati i titoli H1 e la categoria principale del prodotto.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = 'Modalità di sincronizzazione';
$_['text_about_modes']        = '<ul><li><b>Corrispondenza</b>: per ID del sistema (ID del sito = ID del sistema), SKU, nome, e-mail o solo per collegamenti salvati.</li><li><b>Crea nuovi</b> e <b>Aggiorna esistenti</b> si impostano separatamente per ogni sezione.</li><li><b>Assenti nel sistema</b> - disattivare, eliminare o lasciare invariato.</li><li><b>Sovrascrittura completa</b> - scrivere tutti i dati, anche se non sono cambiati.</li><li><b>Elimina tutti i dati del sito prima del caricamento</b> - rimuovere i dati dimostrativi prima del primo caricamento.</li><li>Vengono trasferiti solo i record modificati, quindi le sincronizzazioni successive durano pochi secondi.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = 'Avanzamento, annullamento e ripresa';
$_['text_about_progress']        = '<ul><li>La sincronizzazione avviene a blocchi ed è adatta a milioni di prodotti.</li><li>La tabella mostra avanzamento, record creati, aggiornati e saltati, errori, velocità e tempo rimanente stimato.</li><li>La sincronizzazione si può annullare e riprendere dallo stesso punto.</li><li>I blocchi interrotti vengono ripetuti automaticamente.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = 'Programmazione automatica';
$_['text_about_auto']        = '<ul><li>Ogni sezione ha il proprio intervallo: 15 minuti, un\'ora, sei ore o un giorno.</li><li>Funziona tramite il pianificatore dell\'hosting.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'Sicurezza';
$_['text_about_security']        = '<ul><li>Lo scambio è protetto in entrambe le direzioni da token di accesso e richieste con firma digitale e protezione dalla ripetizione.</li><li>Il token si può cambiare senza interruzioni: il vecchio resta valido finché non completa il cambio.</li><li>Le immagini vengono scaricate solo dall\'indirizzo del Suo sistema.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'Registro';
$_['text_about_logs']        = '<ul><li>Ogni invio di un ordine viene annotato nel registro con il risultato e il messaggio di errore.</li></ul>';

$_['text_start_title']  = 'Avvio rapido';
$_['text_start_steps']  = '<ol><li>In Growth contour creare un\'integrazione per la piattaforma OpenCart e indicare l\'indirizzo del sito.</li><li>Copiare dal modulo il "Token di accesso del sistema al sito" e incollarlo nelle impostazioni dell\'integrazione in Growth contour.</li><li>Nel sistema creare un token per questa integrazione e incollarlo nel campo "Token di accesso al sistema" del modulo. Indicare l\'indirizzo del sistema e l\'ID integrazione.</li><li>Nella scheda "Ordini" attivare l\'invio degli ordini e associare gli stati.</li><li>Nella scheda "Catalogo" attivare le sezioni necessarie, scegliere le modalità di sincronizzazione e premere "Sincronizza tutto".</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'Contatti';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'Incarichi e collaborazioni';
$_['text_contact_sales_text']      = 'Configurazione, sviluppo, collaborazioni e richieste generali.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'Assistenza';
$_['text_contact_support_text']    = 'Domande sull\'uso e la configurazione del sistema.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = 'Segnala un errore';
$_['text_contact_bugs_text']       = 'Qualcosa non funziona? Scriva direttamente ai nostri sviluppatori.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'Sicurezza';
$_['text_contact_security_text']   = 'Ha trovato una vulnerabilità? Ce la segnali in modo riservato prima di renderla pubblica.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'Non dispone dell\'autorizzazione per modificare le impostazioni di Growth contour.';
$_['error_credentials']    = 'Prima compilare "Indirizzo del sistema" e "Token di accesso al sistema" nella scheda "Impostazioni" e salvare.';
$_['error_pull']           = 'Impossibile ottenere gli stati (HTTP %s): %s';
$_['error_wipe_confirm']   = 'L\'eliminazione non è stata confermata.';
$_['error_connection']     = 'Impossibile connettersi al server.';
$_['error_generic']        = 'Errore.';

// ─── Import to System ───
$_['tab_import']                 = 'Importa nel sistema';
$_['text_imp_intro']             = 'Importazione dei prodotti di questo sito in Growth contour. Iniziare con la "Simulazione": mostra esattamente che cosa verrà trasferito e come. Poi eseguire un\'importazione "Di prova" di pochi prodotti (si può annullare del tutto) e solo dopo avviare quella "Completa".';
$_['text_imp_settings']          = 'Cosa importare e come';
$_['entry_imp_mode']             = 'Modalità';
$_['text_imp_mode_dry']          = 'Simulazione';
$_['text_imp_mode_trial']        = 'Di prova (N prodotti)';
$_['text_imp_mode_full']         = 'Completa';
$_['help_imp_mode']              = 'La simulazione non scrive dati: cerca le corrispondenze dei prodotti, li verifica secondo tutte le regole e mostra il risultato. L\'importazione di prova trasferisce davvero il numero indicato di prodotti e, dopo la verifica, si può annullare con un solo pulsante.';
$_['entry_imp_limit']            = 'Quantità / ID';
$_['placeholder_imp_ids']        = 'ID dei prodotti del sito separati da virgola (facoltativo)';
$_['help_imp_limit']             = 'Quanti prodotti elaborare (0 = tutti). Se sono indicati degli ID, vengono elaborati solo quei prodotti del sito.';
$_['entry_imp_match']            = 'Cerca il prodotto nel sistema';
$_['column_imp_site_field']      = 'Campo del sito';
$_['column_imp_crm_field']       = 'Campo del sistema';
$_['button_imp_add_rule']        = 'Aggiungi regola';
$_['text_imp_rule_link']         = 'Collegamento esistente';
$_['help_imp_match']             = 'Le regole vengono verificate dall\'alto in basso. Si applica la prima che trova esattamente un prodotto. Se ne vengono trovati diversi, la riga viene segnata come errore e il prodotto non viene modificato. Così un secondo sito con gli stessi prodotti si collega ai record esistenti invece di creare duplicati.';
$_['error_imp_rules']            = 'Aggiungere almeno una regola di ricerca.';
$_['entry_imp_new']              = 'Non trovato nel sistema';
$_['text_imp_new_create']        = 'Crea nuovi prodotti';
$_['text_imp_new_skip']          = 'Salta';
$_['text_imp_status_draft']      = 'Stato: bozza';
$_['text_imp_status_active']     = 'Stato: attivo';
$_['text_imp_status_site']       = 'Stato: come sul sito';
$_['text_imp_sku_sku']           = 'SKU del sistema = SKU del sito';
$_['text_imp_sku_model']         = 'SKU del sistema = modello del sito';
$_['text_imp_sku_none']          = 'SKU: secondo le impostazioni del sistema';
$_['entry_imp_match_found']      = 'Trovato nel sistema';
$_['text_imp_match_link']        = 'Solo collegare';
$_['text_imp_match_update']      = 'Collegare e aggiornare';
$_['text_imp_upd_price']         = 'prezzo';
$_['text_imp_upd_stock']         = 'giacenza';
$_['text_imp_upd_status']        = 'stato';
$_['text_imp_upd_content']       = 'Contenuto del prodotto:';
$_['text_imp_upd_names']         = 'nomi, descrizioni, SEO';
$_['text_imp_upd_codes']         = 'codici (modello, EAN ecc.)';
$_['text_imp_upd_brand']         = 'produttore';
$_['text_imp_upd_categories']    = 'categorie';
$_['text_imp_upd_images']        = 'immagini';
$_['text_imp_upd_attributes']    = 'attributi';
$_['text_imp_upd_options']       = 'opzioni';
$_['text_imp_content_fill']      = 'Compila solo i campi vuoti';
$_['text_imp_content_overwrite'] = 'Sostituisci con i dati del sito (le categorie vengono aggiunte)';
$_['entry_imp_content']          = 'Anagrafiche e immagini';
$_['text_imp_cat_path']          = 'Categorie: cerca per percorso o crea';
$_['text_imp_cat_match']         = 'Categorie: cerca solo le esistenti';
$_['text_imp_cat_none']          = 'Categorie: non importare';
$_['text_imp_brand_create']      = 'Produttori: cerca o crea';
$_['text_imp_brand_match']       = 'Produttori: cerca solo gli esistenti';
$_['text_imp_brand_none']        = 'Produttori: non importare';
$_['text_imp_images']            = 'Scarica le immagini';
$_['text_imp_link_site']         = 'Salva i collegamenti sul sito';
$_['entry_imp_dict']             = 'Attributi e opzioni';
$_['text_imp_attr_create']       = 'Attributi: cerca per nome o crea';
$_['text_imp_attr_match']        = 'Attributi: cerca solo gli esistenti';
$_['text_imp_attr_none']         = 'Attributi: non importare';
$_['text_imp_opt_create']        = 'Opzioni: cerca per nome o crea';
$_['text_imp_opt_match']         = 'Opzioni: cerca solo le esistenti';
$_['text_imp_opt_none']          = 'Opzioni: non importare';
$_['text_imp_related']           = 'Prodotti correlati';
$_['entry_imp_warehouse']        = 'Magazzino delle giacenze';
$_['text_imp_no_warehouse']      = '- Non importare le giacenze -';
$_['entry_imp_langs']            = 'Lingue';
$_['entry_imp_groups']           = 'Gruppi di clienti';
$_['help_imp_groups']            = 'Per promozioni, sconti per quantità e punti premio. * indica il gruppo predefinito del sito (di solito "Tutti i clienti").';
$_['text_imp_auto']              = 'Automaticamente';
$_['text_imp_group_all']         = 'Tutti i clienti';
$_['text_imp_group_skip']        = '- Non importare -';
$_['button_imp_start']           = 'Avvia';
$_['button_imp_save']            = 'Salva impostazioni';
$_['text_imp_saved']             = 'Le impostazioni di importazione sono state salvate.';
$_['text_imp_started']           = 'Avviato, attività n. %s';
$_['text_imp_confirm_full']      = 'Avviare l\'importazione completa di tutti i prodotti del sito nel sistema?';
$_['text_imp_confirm_rollback']  = 'Annullare gli effetti di questa attività? I prodotti creati andranno nel cestino, prezzi, giacenze e stati modificati saranno ripristinati, i nuovi collegamenti e le categorie e i produttori vuoti creati durante l\'importazione saranno eliminati.';
$_['text_imp_progress']          = 'Avanzamento e cronologia';
$_['button_imp_cancel']           = 'Ferma';
$_['button_imp_resume']           = 'Riprendi';
$_['button_imp_rollback']         = 'Ripristina';
$_['button_imp_report']           = 'Rapporto';
$_['button_imp_refresh']          = 'Aggiorna';
$_['column_imp_mode']             = 'Modalità';
$_['column_imp_status']           = 'Stato';
$_['column_imp_processed']        = 'Elaborati';
$_['column_imp_result']           = 'Risultato';
$_['column_imp_date']             = 'Creato';
$_['text_imp_st_queued']          = 'in coda';
$_['text_imp_st_running']         = 'in esecuzione';
$_['text_imp_st_done']             = 'completato';
$_['text_imp_st_failed']           = 'non riuscito';
$_['text_imp_st_cancelled']        = 'fermato';
$_['text_imp_st_interrupted']      = 'interrotto';
$_['text_imp_st_rolling_back']     = 'ripristino in corso…';
$_['text_imp_st_rolled_back']      = 'ripristinato';
$_['text_imp_cnt_created']         = 'creati';
$_['text_imp_cnt_linked']          = 'collegati';
$_['text_imp_cnt_updated']         = 'aggiornati';
$_['text_imp_cnt_skipped']         = 'saltati';
$_['text_imp_cnt_errors']          = 'errori';
$_['text_imp_cnt_warnings']        = 'con avvisi';
$_['text_imp_report']              = 'Rapporto per prodotto';
$_['text_imp_all']                 = 'Tutti';
$_['text_imp_act_create']          = 'Nuovo';
$_['text_imp_act_link']            = 'Collegamento';
$_['text_imp_act_update']          = 'Aggiornamento';
$_['text_imp_act_skip']            = 'Salta';
$_['text_imp_act_error']           = 'Errore';
$_['text_imp_warnings']            = 'Avvisi';
$_['placeholder_imp_search']      = 'ID, SKU o nome';
$_['column_imp_site_id']          = 'ID sul sito';
$_['column_imp_sku']              = 'SKU';
$_['column_imp_name']             = 'Nome';
$_['column_imp_action']           = 'Azione';
$_['column_imp_matched']          = 'Trovato per';
$_['column_imp_crm_id']           = 'Prodotto nel sistema';
$_['column_imp_message']          = 'Dettagli';
$_['text_imp_preview']            = 'Come apparirà nel sistema';
$_['text_imp_none']               = 'Nessun dato';
$_['error_imp_scope']             = 'Il token di accesso non ha il permesso "Importare prodotti dal sito nel sistema". Attivarlo nel sistema: Impostazioni → Token API.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = 'Avvio sicuro';
$_['text_about_safe']            = '<ul><li>Dopo l\'installazione tutto è disattivato: ordini, carrelli e scambio del catalogo non funzionano e sul sito non cambia nulla.</li><li>Attivare le sezioni necessarie e premere "Salva" in alto nella pagina: tutte le schede vengono salvate insieme, senza ricaricare.</li><li>"Assenti nel sistema" è impostato su "Lascia invariato": i prodotti del sito non vengono disattivati né eliminati.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'Importazione dei prodotti del sito nel sistema';
$_['text_about_import']          = '<ul><li>Trasferisce nel sistema i prodotti esistenti del sito: nomi, descrizioni, SEO, prezzi, giacenze, codici, produttori, categorie, immagini, attributi, opzioni e prodotti correlati.</li><li>I prodotti vengono cercati nel sistema secondo regole (collegamento, SKU, modello, EAN…): un secondo sito con gli stessi prodotti si collega ai record esistenti senza creare duplicati.</li><li>La "Simulazione" mostra il risultato in anticipo; l\'importazione "Di prova" di pochi prodotti si annulla con un pulsante.</li><li>Rapporto per ogni prodotto: che cosa è stato creato, collegato, aggiornato o saltato e perché.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = 'Consegna';
$_['text_about_delivery']        = '<ul><li>Durante l\'acquisto il modulo salva un\'istantanea della consegna: campi dell\'ordine, della sessione e del modulo compilato, anche se il modulo di spedizione (anche cifrato) non li scrive nell\'ordine.</li><li>Le regole di analisi determinano corriere, tipo di servizio, città, filiale o armadietto. Per Nova Poshta la ref viene cercata nelle tabelle del modulo Nova Poshta del sito.</li><li>Le regole si possono provare su qualsiasi ordine e gli ordini esistenti si possono analizzare di nuovo.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'Connessione al sistema';
$_['button_check_connection']  = 'Verifica connessione';
$_['help_check_connection']    = 'Verifica l\'indirizzo del sistema e il token di accesso dei campi sopra (funziona prima del salvataggio): se il sistema risponde, se accetta il token e se questo sito è consentito.';
$_['text_check_ok']            = 'Connesso: il sistema ha risposto in %s ms, il token è stato accettato. Stati degli ordini nel sistema: %s.';
$_['error_check_empty']        = 'Compilare "Indirizzo del sistema" e "Token di accesso al sistema".';
$_['error_check_domain']       = 'L\'indirizzo del sistema deve iniziare con https:// (ad esempio https://demo.growthcontour.com).';
$_['error_check_network']      = 'Impossibile connettersi a %s: %s. Verificare l\'indirizzo del sistema e se il server del sito ha accesso a Internet (firewall, certificato SSL).';
$_['error_check_auth']         = 'Il sistema ha rifiutato la richiesta (HTTP %s): %s. Verificare il token di accesso, i suoi permessi e che l\'indirizzo di questo sito sia tra i domini consentiti del token.';
$_['error_check_404']          = 'Nessun sistema trovato all\'indirizzo %s (HTTP 404). Verificare l\'indirizzo: alla fine non deve esserci un percorso.';
$_['error_check_http']         = 'Il sistema ha restituito l\'errore HTTP %s: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = 'Singolo ordine';
$_['placeholder_send_order']   = 'ID ordine';
$_['button_send_order']        = 'Invia';
$_['help_send_order']          = 'Invia al sistema l\'ordine del sito con questo ID: nuovo o di nuovo (dopo aver corretto un errore). Non vengono creati duplicati.';
$_['text_send_order_ok']       = 'L\'ordine n. %s è stato inviato e accettato dal sistema.';
$_['text_send_order_dup']      = 'L\'ordine n. %s esiste già nel sistema: dati aggiornati, nessun duplicato creato.';
$_['error_send_order_missing'] = 'L\'ordine n. %s non è stato trovato sul sito.';
$_['error_send_order_push']    = 'Il sito non ha potuto avviare l\'invio (HTTP %s). Dettagli: %s. HTTP 401 - il "Token di accesso del sistema al sito" non corrisponde; HTTP 0 - il server non riesce a raggiungere sé stesso (DNS, Cloudflare, firewall, SSL): inviare i dettagli al fornitore dell\'hosting.';
$_['error_send_order_nolog']   = 'L\'ordine n. %s non è stato inviato: il modulo non ha contattato il sistema. Vedere sopra i punti di "Verifica dell\'invio degli ordini".';
$_['error_send_order_failed']  = 'L\'ordine n. %s non è stato accettato (HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = 'Verifica dell\'invio degli ordini';
$_['diag_module_ok']       = 'Il modulo è attivo.';
$_['diag_module_bad']      = 'Il modulo è disattivato: attivarlo nella scheda "Impostazioni" e premere "Salva".';
$_['diag_orders_ok']       = 'L\'invio degli ordini è attivo.';
$_['diag_orders_bad']      = 'L\'invio degli ordini è disattivato: attivarlo sopra e premere "Salva".';
$_['diag_creds_ok']        = 'L\'indirizzo del sistema e il token di accesso al sistema sono indicati.';
$_['diag_creds_bad']       = 'Manca "Indirizzo del sistema" o "Token di accesso al sistema" (scheda "Impostazioni").';
$_['diag_events_ok']       = 'Gli eventi degli ordini di OpenCart sono registrati e attivi.';
$_['diag_events_bad']      = 'Gli eventi di OpenCart mancano o sono disattivati: %s. Senza di essi gli ordini non vengono inviati. Premere "Salva" e il modulo li ripristinerà.';
$_['diag_files_ok']        = 'I file del modulo sono presenti sul sito e provengono dallo stesso pacchetto.';
$_['diag_files_missing']   = 'Sul sito mancano file del modulo: %s. Caricarli dal pacchetto del modulo.';
$_['diag_files_mismatch']  = 'I file del modulo provengono da pacchetti diversi: il controller del sito (catalog/controller/extension/module/growthcontour.php) richiama l\'istantanea della consegna, ma il modello del sito (catalog/model/extension/module/growthcontour.php) non ha questo metodo. Per questo l\'acquisto si blocca durante l\'invio dell\'ordine. Caricare il modello dello stesso pacchetto.';
$_['diag_last_none']       = 'Nessun ordine è stato ancora inviato. Effettuare un ordine di prova sul sito e premere "Salva" o ricaricare la pagina: il risultato comparirà qui.';
$_['diag_last_ok']         = 'Ultimo invio: %s, ordine n. %s - accettato dal sistema.';
$_['diag_last_bad']        = 'Ultimo invio: %s, ordine n. %s - errore: %s. Dettagli nella scheda "Registro".';

// ─── Delivery ───
$_['tab_delivery']               = 'Consegna';
$_['text_delivery_intro']        = 'Durante l\'acquisto il modulo salva un\'istantanea della consegna: i campi dell\'ordine e i dati della sessione e del modulo compilato che riguardano la consegna. Così i dati non vanno persi anche se il modulo di spedizione (anche cifrato) non li scrive nell\'ordine. L\'istantanea viene poi analizzata con le regole qui sotto: corriere, tipo di servizio, città, filiale o armadietto con ref. Per Nova Poshta la ref viene trovata automaticamente nelle tabelle del modulo Nova Poshta del sito: tramite un UUID nell\'istantanea o tramite il numero "№123" e la città.';
$_['text_delivery_rules']        = 'Regole di analisi (JSON)';
$_['help_delivery_rules']        = 'Un array di regole; si applica la prima che corrisponde al codice di spedizione (<code>shipping_code</code>).<br><code>match</code> - codice esatto (<code>novaposhta.poshtomat</code>) o espressione regolare (<code>/^novaposhta\\./</code>);<br><code>carrier</code> - corriere (<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - da dove prendere i valori: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. Origine: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; con espressione regolare - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1° gruppo); più valori - separati da <code>||</code> (il primo non vuoto); costante - <code>=text</code>.<br><code>auto: false</code> - disattiva la ricerca automatica della ref nelle tabelle di Nova Poshta. I percorsi per <code>session</code> / <code>post</code> si vedono con il pulsante "Istantanea" nell\'elenco qui sotto.';
$_['help_delivery_save']         = 'Le regole si salvano con il pulsante "Salva" in alto nella pagina insieme alle altre impostazioni.';
$_['entry_delivery_test']        = 'Prova sull\'ordine n.';
$_['button_delivery_test']       = 'Prova';
$_['entry_delivery_reparse']     = 'Analizza di nuovo gli ultimi';
$_['button_delivery_reparse']    = 'Analizza di nuovo';
$_['text_delivery_recent']       = 'Ultimi ordini';
$_['text_delivery_all']          = 'Tutti';
$_['text_delivery_st_ok']        = 'Completo';
$_['text_delivery_st_partial']   = 'Parziale';
$_['text_delivery_st_empty']     = 'Vuoto';
$_['text_delivery_st_none']      = 'Non è un servizio di consegna';
$_['text_delivery_empty_list']   = 'Nessun dato';
$_['button_delivery_raw']        = 'Istantanea';
$_['column_delivery_method']     = 'Metodo';
$_['column_delivery_status']     = 'Situazione';
$_['column_delivery_city']       = 'Città';
$_['column_delivery_point']      = 'Filiale / indirizzo';
$_['column_delivery_found']      = 'Trovato per';
$_['text_delivery_saved']        = 'Regole salvate. Premere "Analizza di nuovo" per applicarle agli ordini esistenti.';
$_['text_delivery_reparsed']     = 'Ordini analizzati di nuovo: %s';
$_['error_delivery_rules']       = 'Errore nelle regole: %s';
$_['error_delivery_order']       = 'Ordine non trovato.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'Le impostazioni di importazione si salvano con il pulsante "Salva" in alto nella pagina insieme alle altre, e automaticamente all\'avvio dell\'importazione.';

// Orders queue
$_['diag_queue_bad'] = 'Ordini rifiutati: %d (%s). Il motivo è nel registro; poi inviarli di nuovo per numero';
$_['diag_queue_wait'] = 'Ordini in attesa di un nuovo tentativo: %d. Vengono inviati automaticamente';
$_['diag_queue_ok'] = 'Nessun ordine in coda';
$_['text_sync_all_waiting'] = 'Ordini non ancora accettati dal sistema: %d. Il motivo è nel registro. Restano in coda e verranno inviati di nuovo automaticamente.';

// Order state from the system
$_['entry_show_info'] = 'Mostra al cliente nell\'ordine';
$_['help_show_info'] = 'Il sistema invia lo stato del pagamento, i numeri di spedizione e i numeri di serie (IMEI) dell\'ordine. Le voci selezionate compaiono nella pagina dell\'ordine nell\'account del cliente. Nell\'amministrazione la pagina dell\'ordine mostra sempre tutto. Nel sistema attivare, nelle impostazioni dell\'integrazione, l\'invio delle modifiche degli ordini al sito.';
$_['text_show_payment'] = 'Stato del pagamento';
$_['text_show_shipments'] = 'Numero di spedizione e stato del pacco';
$_['text_show_serials'] = 'Numeri di serie, IMEI';
