<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = 'Erweiterungen';
$_['text_success']         = 'Die Einstellungen von Growth contour wurden gespeichert.';
$_['text_edit']            = 'Einstellungen von Growth contour';
$_['text_enabled']         = 'Aktiviert';
$_['text_disabled']        = 'Deaktiviert';
$_['text_none']            = '--- Keine ---';
$_['text_ok']              = 'Fertig';
$_['text_never']           = 'Nie';

// Tabs
$_['tab_settings']         = 'Einstellungen';
$_['tab_orders']           = 'Bestellungen';
$_['tab_cart']             = 'Abgebrochene Warenkörbe';
$_['tab_catalog']          = 'Katalog';
$_['tab_support']          = 'Support';
$_['tab_logs']             = 'Protokoll';

// Buttons
$_['button_copy']          = 'Kopieren';
$_['button_regenerate']    = 'Neuen Schlüssel erstellen';
$_['button_revoke_old']    = 'Schlüsselwechsel abschließen';
$_['button_sync_statuses'] = 'Status aus dem System abrufen';
$_['button_sync_all']      = 'Alle Bestellungen an das System senden';
$_['button_refresh_logs']  = 'Aktualisieren';
$_['button_clear_logs']    = 'Protokoll leeren';
$_['button_cancel_sync']   = 'Abbrechen';

// ─── Settings ───
$_['entry_status']             = 'Modul';
$_['entry_domain']             = 'Systemadresse';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'Die Adresse Ihres Growth contour Systems, z. B. https://demo.growthcontour.com';
$_['entry_token']              = 'Zugriffstoken für das System';
$_['help_token']               = 'Das Token, das Growth contour für diesen Shop ausstellt (Einstellungen → API-Tokens). Damit sendet das Modul Bestellungen und Warenkörbe und startet den Katalogabgleich. Zum Starten des Abgleichs braucht das Token das Recht "Daten lesen".';
$_['entry_integration']        = 'Integrations-ID';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'Die ID der Integration dieses Shops in Growth contour (Einstellungen → Integrationen).';
$_['entry_inbound_token']      = 'Zugriffstoken des Systems für die Website';
$_['help_inbound_token']       = 'Mit diesem Token greift Growth contour auf Ihre Website zu und überträgt Statusänderungen und Katalogdaten. Kopieren Sie es in die Einstellungen der Integration in Growth contour (Feld für das Website-Token). Es wird bei der Installation des Moduls automatisch erstellt.';
$_['text_rotation_active']     = 'Der Schlüsselwechsel läuft: Der alte Schlüssel wird noch akzeptiert. Sobald der neue Schlüssel im System eingetragen ist, klicken Sie auf "Schlüsselwechsel abschließen".';
$_['text_confirm_regenerate']  = 'Neuen Schlüssel erstellen? Der alte funktioniert weiter, bis Sie den Wechsel abschließen, der neue muss aber in Growth contour eingetragen werden.';
$_['text_token_regenerated']   = 'Ein neuer Schlüssel wurde erstellt. Tragen Sie ihn in den Einstellungen der Integration in Growth contour ein.';
$_['text_confirm_revoke_old']  = 'Alten Schlüssel widerrufen? Danach wird nur noch der neue akzeptiert.';
$_['text_old_revoked']         = 'Der alte Schlüssel wurde widerrufen. Der Schlüsselwechsel ist abgeschlossen.';

// ─── Orders ───
$_['entry_send_status']     = 'Bestellungen an das System senden';
$_['help_send_status']      = 'Jede neue Bestellung und jede Statusänderung auf der Website wird sofort an Growth contour gesendet.';
$_['entry_sync_all']        = 'Vorhandene Bestellungen';
$_['help_sync_all']         = 'Sendet alle vorhandenen Bestellungen der Website in Paketen an das System. Erneutes Senden erzeugt keine Duplikate.';
$_['text_confirm_sync_all'] = 'Alle Bestellungen an Growth contour senden? Bei einer großen Datenbank kann das einige Zeit dauern.';
$_['text_sync_all_done']    = 'Fertig. Alle Bestellungen wurden gesendet.';
$_['entry_status_map']      = 'Status: Website → System';
$_['help_status_map']       = 'Klicken Sie auf "Status aus dem System abrufen" und wählen Sie dann für jeden Status der Website den passenden Status des Systems.';
$_['text_pull_success']     = 'Abgerufene Status: %s.';
$_['entry_status_map_in']   = 'Status: System → Website';
$_['help_status_map_in']    = 'Ändert sich der Status einer Bestellung in Growth contour, wird auf der Website der entsprechende Status aus dieser Tabelle gesetzt.';
$_['entry_paid_statuses']   = 'Status für bezahlt';
$_['help_paid_statuses']    = 'Wählen Sie die Status der Website, die eine bezahlte Bestellung bedeuten. Der Zahlungsstatus wird an das System übertragen.';
$_['column_oc_status']      = 'Status auf der Website';
$_['column_crm_status']     = 'Status im System';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'Abgebrochene Warenkörbe senden';
$_['help_cart_enabled']          = 'Abgebrochene Warenkörbe werden nach Zeitplan an Growth contour gesendet, um Kunden daran zu erinnern.';
$_['entry_cart_threshold']       = 'Warenkorb gilt als abgebrochen nach (Min.)';
$_['help_cart_threshold']        = 'Wie viele Minuten ohne Aktivität vergehen müssen, bis ein Warenkorb als abgebrochen gilt.';
$_['entry_cart_max_age']         = 'Höchstalter des Warenkorbs (Stunden)';
$_['help_cart_max_age']          = 'Ältere Warenkörbe werden nicht gesendet.';
$_['entry_cart_min_amount']      = 'Mindestbetrag des Warenkorbs';
$_['help_cart_min_amount']       = 'Warenkörbe mit geringerem Betrag werden nicht gesendet.';
$_['entry_cart_batch']           = 'Warenkörbe pro Durchlauf';
$_['help_cart_batch']            = 'Wie viele Warenkörbe pro Durchlauf des Zeitplaners verarbeitet werden (1-200).';
$_['entry_cart_guests']          = 'Warenkörbe von Gästen';
$_['help_cart_guests']           = 'Warenkörbe von Kunden ohne Konto senden, sofern Kontaktdaten angegeben wurden.';
$_['entry_cart_require_contact'] = 'Nur mit Kontaktdaten';
$_['help_cart_require_contact']  = 'Nur Warenkörbe senden, die eine E-Mail-Adresse oder Telefonnummer enthalten.';
$_['entry_cart_require_consent'] = 'Nur mit Werbeeinwilligung';
$_['help_cart_require_consent']  = 'Nur Warenkörbe senden, deren Kunden dem Empfang von Nachrichten zugestimmt haben.';
$_['entry_cart_cron']            = 'Adresse des Zeitplaners';
$_['help_cart_cron']             = 'Fügen Sie dem Zeitplaner Ihres Hostings (cron) einen Aufruf dieser Adresse mit dem Zugriffstoken des Systems für die Website hinzu. Das Beispiel unten läuft alle 10 Minuten.';
$_['stat_total']                 = 'Gesamt';
$_['stat_open']                  = 'Aktiv';
$_['stat_sent']                  = 'Gesendet';
$_['stat_recovered']             = 'Wiederhergestellt';
$_['stat_expired']               = 'Abgelaufen';
$_['stat_recovery_rate']         = 'Wiederherstellungsquote';

// ─── Catalog ───
$_['tab_cat_products']             = 'Produkte';
$_['tab_cat_categories']           = 'Kategorien';
$_['tab_cat_attributes']           = 'Attribute';
$_['tab_cat_reviews']              = 'Bewertungen';
$_['tab_cat_customers']            = 'Kunden';

$_['button_sync_catalog_all']      = 'Alles abgleichen';
$_['button_sync_products']         = 'Produkte abgleichen';
$_['button_sync_categories']       = 'Kategorien abgleichen';
$_['button_sync_attributes']       = 'Attribute abgleichen';
$_['button_sync_reviews']          = 'Bewertungen abgleichen';
$_['button_sync_customers']        = 'Kunden abgleichen';

$_['entry_sync_enabled']           = 'Abgleich';
$_['entry_sync_match']             = 'Zuordnung';
$_['entry_sync_create']            = 'Neue anlegen';
$_['entry_sync_update']            = 'Vorhandene aktualisieren';
$_['entry_sync_missing']           = 'Im System nicht vorhanden';
$_['entry_sync_sku']               = 'Artikelnummernfeld der Website';
$_['entry_sync_fields']            = 'Felder, die bei vorhandenen Produkten aktualisiert werden';
$_['entry_sync_moderation']        = 'Moderation aus dem System';
$_['entry_sync_auto']              = 'Automatisch';
$_['entry_sync_manual']             = 'Manuell';
$_['entry_sync_batch']              = 'Paketgröße';
$_['entry_sync_cron']               = 'Zeitplaner für den Katalog';

$_['help_sync_products']           = 'Das System überträgt vollständige Produktdaten: Namen und Beschreibungen in allen Sprachen, SEO-Adressen, Preis, Bestand, Artikelnummer, EAN, Gewicht, Marke, Kategorien, Optionen, Attribute und alle Bilder.';
$_['help_sync_categories']         = 'Das System überträgt den Kategoriebaum mit Namen, H1-Überschriften, Beschreibungen, Meta-Tags, SEO-Adressen, Bildern, Status, Reihenfolge und Anzeige im Menü.';
$_['help_sync_attributes']         = 'Das System überträgt Attributgruppen und Attributnamen. Die Attributwerte werden zusammen mit den Produkten übertragen.';
$_['help_sync_reviews']            = 'Zuerst holt das System neue Bewertungen von der Website, dann sendet es die im System für diese Website ausgewählten Bewertungen (zur geplanten Zeit) ohne Duplikate. Eine im System zurückgezogene Bewertung wird von der Website gelöscht. Aktivieren Sie "Neue anlegen", damit Bewertungen des Systems auf der Website erscheinen.';
$_['help_sync_customers']          = 'Das System überträgt Namen, E-Mail-Adressen, Telefonnummern, Werbeeinwilligung und Adressen der Kunden. Passwörter werden nicht übertragen; Kunden können sich über "Passwort vergessen" anmelden.';
$_['help_sync_reviews_moderation'] = 'Das Freigeben, Ablehnen oder Löschen einer Bewertung im System aktiviert oder deaktiviert sie auf der Website.';
$_['help_sync_sku']                = 'Das Produktfeld der Website, in dem die Artikelnummer steht. Ist es leer, wird ein anderes Feld verwendet.';
$_['help_sync_fields']             = 'Gilt nur für vorhandene Produkte. Bei neuen Produkten und "Vollständig überschreiben" werden immer alle Daten geschrieben.';
$_['help_sync_match']              = 'Wie der Datensatz der Website zu einem Datensatz des Systems gefunden wird. "Nach System-ID" bedeutet, dass die ID der Website mit der ID des Systems übereinstimmen muss.';
$_['help_sync_missing']            = 'Was mit Datensätzen geschieht, die früher aus dem System kamen, dort aber nicht mehr vorhanden sind. Wird nur nach einem vollständigen Abgleich ohne Fehler ausgeführt.';
$_['help_sync_batch']              = 'Wie viele Datensätze das System pro Anfrage überträgt (10-500). Kleinerer Wert für schwächeres Hosting, größerer für schnelleren Abgleich.';
$_['help_sync_manual']             = 'Startet den Abgleich mit den gespeicherten Einstellungen. Klicken Sie nach Änderungen zuerst auf "Speichern".';
$_['help_sync_cron']               = 'Der automatische Abgleich funktioniert nur, wenn dieser Befehl im Zeitplaner Ihres Hostings (cron) eingetragen ist und alle 5 Minuten läuft. Das Intervall jedes Bereichs wird in seinen Einstellungen festgelegt.';

$_['text_match_map']               = 'Nur gespeicherte Verknüpfungen';
$_['text_match_sku']               = 'Nach Artikelnummer (mit vorhandenen Datensätzen der Website verknüpfen)';
$_['text_match_name']              = 'Nach Name (mit vorhandenen Datensätzen der Website verknüpfen)';
$_['text_match_email']             = 'Nach E-Mail (mit vorhandenen Datensätzen der Website verknüpfen)';
$_['text_match_id']                = 'Nach System-ID (Website-ID = System-ID; vorhandene Datensätze mit dieser ID werden überschrieben)';
$_['text_missing_disable']         = 'Auf der Website deaktivieren';
$_['text_missing_delete']          = 'Von der Website löschen';
$_['text_missing_keep']            = 'Unverändert lassen';
$_['text_missing_out_of_stock']    = 'Nicht vorrätig (Menge 0, Produkt bleibt auf der Website)';
$_['text_sku_model']               = 'Modell (model)';
$_['text_sku_sku']                 = 'Artikelnummer (sku)';

$_['text_field_price']             = 'Preis';
$_['text_field_quantity']          = 'Bestand';
$_['text_field_status']            = 'Status (aktiviert/deaktiviert)';
$_['text_field_content']            = 'Name, Beschreibungen, SEO, Bilder, Marke';
$_['text_field_categories']         = 'Produktkategorien';
$_['text_field_options']            = 'Produktoptionen (Größe, Farbe usw.)';
$_['text_field_attributes']        = 'Produktattribute';

$_['text_opt_force']               = 'Vollständig überschreiben';
$_['text_opt_resume']              = 'Unterbrochenen Auftrag fortsetzen';
$_['text_opt_wipe']                = 'Alle Daten der Website vor dem Laden löschen';
$_['text_wipe_prompt']             = 'ACHTUNG! Alle Daten dieses Bereichs auf der Website werden endgültig gelöscht. Geben Sie zur Bestätigung DELETE ein:';
$_['text_confirm_sync_catalog_all']= 'Abgleich von Kategorien, Attributen, Produkten, Bewertungen und Kunden starten?';

$_['text_auto_off']                = 'Deaktiviert';
$_['text_auto_15']                 = 'Alle 15 Minuten';
$_['text_auto_60']                 = 'Stündlich';
$_['text_auto_360']                = 'Alle 6 Stunden';
$_['text_auto_1440']               = 'Einmal täglich';

$_['text_run_started']             = 'gestartet';
$_['text_run_busy']                = 'läuft bereits';
$_['text_run_not_supported']       = 'vom System nicht unterstützt';

$_['column_entity']                = 'Daten';
$_['column_in_shop']               = 'Auf der Website';
$_['column_status']                = 'Status';
$_['column_progress']              = 'Fortschritt';
$_['column_counters']              = 'Ergebnisse';
$_['column_speed']                 = 'Tempo / Restzeit';

$_['text_job_queued']              = 'in der Warteschlange';
$_['text_job_running']             = 'läuft';
$_['text_job_done']                = 'abgeschlossen';
$_['text_job_cancelled']           = 'abgebrochen';
$_['text_job_error']               = 'Fehler';
$_['text_job_stalled']             = 'angehalten (fortsetzen)';
$_['text_job_not_started']         = 'Der Abgleich wurde nicht gestartet: Das System konnte den Austausch mit der Website nicht beginnen. Prüfen Sie, ob der Bereich aktiviert ist und seine Einstellungen gespeichert sind.';

$_['text_cnt_created']             = 'angelegt';
$_['text_cnt_updated']             = 'aktualisiert';
$_['text_cnt_unchanged']           = 'unverändert';
$_['text_cnt_skipped']             = 'übersprungen';
$_['text_cnt_errors']              = 'Fehler';
$_['text_cnt_pruned']              = 'fehlende entfernt';
$_['text_per_sec']                 = 'Datens./s';
$_['text_unit_h']                  = 'Std.';
$_['text_unit_m']                  = 'Min.';
$_['text_unit_s']                  = 's';

// ─── Logs ───
$_['text_no_logs']         = 'Das Protokoll enthält noch keine Einträge.';
$_['text_clear_success']   = 'Protokoll geleert.';
$_['text_confirm_clear']   = 'Gesamtes Protokoll leeren?';
$_['column_time']          = 'Zeit';
$_['column_event']         = 'Ereignis';
$_['column_order']         = 'Bestellung';
$_['column_http']          = 'HTTP';
$_['column_result']        = 'Ergebnis';
$_['column_message']       = 'Meldung';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = 'DUPLIKAT';
$_['text_log_fail']        = 'FEHLER';

// ─── Support: Module Description ───
$_['text_about_title']   = 'Growth contour für OpenCart 3';
$_['text_about_intro']   = 'Das Modul verbindet Ihren Onlineshop mit dem System Growth contour. Bestellungen, Zahlungen und abgebrochene Warenkörbe werden automatisch an das System gesendet, Katalog, Bewertungen und Kunden vom System an die Website. Das System ist die führende Datenquelle, die Website erhält von dort aktuelle Informationen.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = 'Bestellungen';
$_['text_about_orders']        = '<ul><li>Jede neue Bestellung wird sofort an das System gesendet: Kunde, Kontaktdaten, Adresse, Versand, Zahlung, Produkte mit Optionen, Rabatte, Kommentare und UTM-Parameter.</li><li>Erneutes Senden einer Bestellung erzeugt keine Duplikate.</li><li>Vorhandene Bestellungen lassen sich mit einer Schaltfläche in Paketen senden.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = 'Statusabgleich in beide Richtungen';
$_['text_about_statuses']        = '<ul><li>Die Status der Website werden den Status des Systems zugeordnet.</li><li>Statusänderungen auf der Website werden an das System gesendet, Änderungen im System an die Website.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = 'Zahlungen';
$_['text_about_payments']        = '<ul><li>Ausgewählte Status gelten als "bezahlt", sodass das System sofort weiß, dass die Bestellung bezahlt ist.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'Abgebrochene Warenkörbe';
$_['text_about_cart']        = '<ul><li>Das Modul speichert Warenkörbe und die beim Bestellvorgang eingegebenen Kontaktdaten.</li><li>Abgebrochene Warenkörbe werden für Erinnerungen an das System gesendet. Einstellbar sind Inaktivitätszeit, Mindestbetrag, Warenkörbe von Gästen sowie Kontaktdaten und Werbeeinwilligung.</li><li>Der Link aus der Erinnerung stellt den Warenkorb auf der Website wieder her. Nach der Bestellung wird er automatisch als wiederhergestellt markiert.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'Katalog: System → Website';
$_['text_about_catalog']        = '<ul><li><b>Kategorien</b> - Baum, Namen, H1-Überschriften, Beschreibungen, Meta-Tags, SEO-Adressen, Bilder, Status, Reihenfolge und Menü.</li><li><b>Produkte</b> - Namen und Beschreibungen in allen Sprachen, SEO-Adressen, Preis, Bestand, Artikelnummer, EAN, Gewicht, Marke, Kategorien und alle Bilder.</li><li><b>Optionen</b> - Typ, Wert, Preis, Menge, Gewicht und Punkte; prozentuale Aufschläge werden in Beträge umgerechnet.</li><li><b>Attribute</b> - Gruppen, Namen und Produktwerte in jeder Sprache: Listen, Zahlen mit Einheiten, Datumsangaben und Text.</li><li><b>Bewertungen</b> - erscheinen ohne Duplikate auf der Website; die Moderation im System aktiviert oder deaktiviert sie.</li><li><b>Kunden</b> - Name, E-Mail, Telefon, Werbeeinwilligung und Adressen mit Land und Region. Die Kunden-ID der Website wird an das System zurückgegeben.</li><li>Bei ocStore werden H1-Überschriften und die Hauptkategorie des Produkts ausgefüllt.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = 'Abgleichsmodi';
$_['text_about_modes']        = '<ul><li><b>Zuordnung</b>: nach System-ID (Website-ID = System-ID), Artikelnummer, Name, E-Mail oder nur nach gespeicherten Verknüpfungen.</li><li><b>Neue anlegen</b> und <b>Vorhandene aktualisieren</b> werden für jeden Bereich einzeln eingestellt.</li><li><b>Im System nicht vorhanden</b> - deaktivieren, löschen oder unverändert lassen.</li><li><b>Vollständig überschreiben</b> - alle Daten schreiben, auch unveränderte.</li><li><b>Alle Daten der Website vor dem Laden löschen</b> - Demodaten vor dem ersten Abgleich entfernen.</li><li>Es werden nur geänderte Datensätze übertragen, weitere Abgleiche dauern daher Sekunden.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = 'Fortschritt, Abbruch und Fortsetzung';
$_['text_about_progress']        = '<ul><li>Der Abgleich läuft in Paketen und eignet sich für Millionen von Produkten.</li><li>Die Tabelle zeigt Fortschritt, angelegte, aktualisierte und übersprungene Datensätze, Fehler, Tempo und geschätzte Restzeit.</li><li>Der Abgleich lässt sich abbrechen und an derselben Stelle fortsetzen.</li><li>Unterbrochene Pakete werden automatisch wiederholt.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = 'Automatischer Zeitplan';
$_['text_about_auto']        = '<ul><li>Jeder Bereich hat sein eigenes Intervall: 15 Minuten, eine Stunde, sechs Stunden oder ein Tag.</li><li>Läuft über den Zeitplaner des Hostings.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'Sicherheit';
$_['text_about_security']        = '<ul><li>Der Austausch ist in beide Richtungen durch Zugriffstokens und digital signierte Anfragen mit Schutz vor Wiederholung gesichert.</li><li>Das Token lässt sich ohne Unterbrechung wechseln: Das alte gilt, bis Sie den Wechsel abschließen.</li><li>Bilder werden nur von der Adresse Ihres Systems geladen.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'Protokoll';
$_['text_about_logs']        = '<ul><li>Jede Übertragung einer Bestellung wird mit Ergebnis und Fehlermeldung protokolliert.</li></ul>';

$_['text_start_title']  = 'Schnellstart';
$_['text_start_steps']  = '<ol><li>Legen Sie in Growth contour eine Integration für die Plattform OpenCart an und geben Sie die Adresse der Website ein.</li><li>Kopieren Sie das "Zugriffstoken des Systems für die Website" aus dem Modul in die Einstellungen der Integration in Growth contour.</li><li>Erstellen Sie im System ein Token für diese Integration und fügen Sie es in das Feld "Zugriffstoken für das System" des Moduls ein. Geben Sie Systemadresse und Integrations-ID an.</li><li>Aktivieren Sie auf der Registerkarte "Bestellungen" die Übertragung und ordnen Sie die Status zu.</li><li>Aktivieren Sie auf der Registerkarte "Katalog" die gewünschten Bereiche, wählen Sie die Abgleichsmodi und klicken Sie auf "Alles abgleichen".</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'Kontakt';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'Aufträge und Partnerschaft';
$_['text_contact_sales_text']      = 'Einrichtung, Entwicklung, Partnerschaft und allgemeine Anfragen.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'Support';
$_['text_contact_support_text']    = 'Fragen zur Nutzung und Einrichtung des Systems.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = 'Fehler melden';
$_['text_contact_bugs_text']       = 'Etwas funktioniert nicht? Schreiben Sie direkt an unsere Entwickler.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'Sicherheit';
$_['text_contact_security_text']   = 'Eine Sicherheitslücke gefunden? Bitte melden Sie sie uns vertraulich, bevor Sie sie veröffentlichen.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'Sie haben keine Berechtigung, die Einstellungen von Growth contour zu ändern.';
$_['error_credentials']    = 'Füllen Sie zuerst "Systemadresse" und "Zugriffstoken für das System" auf der Registerkarte "Einstellungen" aus und speichern Sie.';
$_['error_pull']           = 'Status konnten nicht abgerufen werden (HTTP %s): %s';
$_['error_wipe_confirm']   = 'Das Löschen wurde nicht bestätigt.';
$_['error_connection']     = 'Keine Verbindung zum Server.';
$_['error_generic']        = 'Fehler.';

// ─── Import to System ───
$_['tab_import']                 = 'Import ins System';
$_['text_imp_intro']             = 'Import der Produkte dieser Website in Growth contour. Beginnen Sie mit dem "Testlauf": Er zeigt, was genau und wie übertragen wird. Führen Sie dann einen "Probeimport" weniger Produkte durch (er lässt sich vollständig rückgängig machen) und erst danach den "Vollständigen" Import.';
$_['text_imp_settings']          = 'Was und wie importiert wird';
$_['entry_imp_mode']             = 'Modus';
$_['text_imp_mode_dry']          = 'Testlauf';
$_['text_imp_mode_trial']        = 'Probeimport (N Produkte)';
$_['text_imp_mode_full']         = 'Vollständig';
$_['help_imp_mode']              = 'Der Testlauf schreibt keine Daten: Er ordnet Produkte zu, prüft sie nach allen Produktregeln und zeigt das Ergebnis. Der Probeimport überträgt die angegebene Anzahl Produkte tatsächlich und lässt sich nach der Prüfung mit einer Schaltfläche rückgängig machen.';
$_['entry_imp_limit']            = 'Anzahl / IDs';
$_['placeholder_imp_ids']        = 'Produkt-IDs der Website, durch Komma getrennt (optional)';
$_['help_imp_limit']             = 'Wie viele Produkte verarbeitet werden (0 = alle). Sind IDs angegeben, werden nur diese Produkte der Website verarbeitet.';
$_['entry_imp_match']            = 'Produkt im System suchen';
$_['column_imp_site_field']      = 'Feld der Website';
$_['column_imp_crm_field']       = 'Feld des Systems';
$_['button_imp_add_rule']        = 'Regel hinzufügen';
$_['text_imp_rule_link']         = 'Vorhandene Verknüpfung';
$_['help_imp_match']             = 'Die Regeln werden von oben nach unten geprüft. Angewendet wird die erste, die genau ein Produkt findet. Werden mehrere gefunden, wird die Zeile als Fehler markiert und das Produkt nicht geändert. So wird eine zweite Website mit denselben Produkten mit vorhandenen Datensätzen verknüpft, statt Duplikate anzulegen.';
$_['error_imp_rules']            = 'Fügen Sie mindestens eine Suchregel hinzu.';
$_['entry_imp_new']              = 'Im System nicht gefunden';
$_['text_imp_new_create']        = 'Neue Produkte anlegen';
$_['text_imp_new_skip']          = 'Überspringen';
$_['text_imp_status_draft']      = 'Status: Entwurf';
$_['text_imp_status_active']     = 'Status: aktiv';
$_['text_imp_status_site']       = 'Status: wie auf der Website';
$_['text_imp_sku_sku']           = 'Artikelnummer im System = Artikelnummer der Website';
$_['text_imp_sku_model']         = 'Artikelnummer im System = Modell der Website';
$_['text_imp_sku_none']          = 'Artikelnummer: nach Systemeinstellungen';
$_['entry_imp_match_found']      = 'Im System gefunden';
$_['text_imp_match_link']        = 'Nur verknüpfen';
$_['text_imp_match_update']      = 'Verknüpfen und aktualisieren';
$_['text_imp_upd_price']         = 'Preis';
$_['text_imp_upd_stock']         = 'Bestand';
$_['text_imp_upd_status']        = 'Status';
$_['text_imp_upd_content']       = 'Produktinhalt:';
$_['text_imp_upd_names']         = 'Namen, Beschreibungen, SEO';
$_['text_imp_upd_codes']         = 'Codes (Modell, EAN usw.)';
$_['text_imp_upd_brand']         = 'Hersteller';
$_['text_imp_upd_categories']    = 'Kategorien';
$_['text_imp_upd_images']        = 'Bilder';
$_['text_imp_upd_attributes']    = 'Attribute';
$_['text_imp_upd_options']       = 'Optionen';
$_['text_imp_content_fill']      = 'Nur leere Felder ausfüllen';
$_['text_imp_content_overwrite'] = 'Durch Daten der Website ersetzen (Kategorien werden ergänzt)';
$_['entry_imp_content']          = 'Verzeichnisse und Bilder';
$_['text_imp_cat_path']          = 'Kategorien: nach Pfad suchen oder anlegen';
$_['text_imp_cat_match']         = 'Kategorien: nur vorhandene suchen';
$_['text_imp_cat_none']          = 'Kategorien: nicht importieren';
$_['text_imp_brand_create']      = 'Hersteller: suchen oder anlegen';
$_['text_imp_brand_match']       = 'Hersteller: nur vorhandene suchen';
$_['text_imp_brand_none']        = 'Hersteller: nicht importieren';
$_['text_imp_images']            = 'Bilder herunterladen';
$_['text_imp_link_site']         = 'Verknüpfungen auf der Website speichern';
$_['entry_imp_dict']             = 'Attribute und Optionen';
$_['text_imp_attr_create']       = 'Attribute: nach Name suchen oder anlegen';
$_['text_imp_attr_match']        = 'Attribute: nur vorhandene suchen';
$_['text_imp_attr_none']         = 'Attribute: nicht importieren';
$_['text_imp_opt_create']        = 'Optionen: nach Name suchen oder anlegen';
$_['text_imp_opt_match']         = 'Optionen: nur vorhandene suchen';
$_['text_imp_opt_none']          = 'Optionen: nicht importieren';
$_['text_imp_related']           = 'Ähnliche Produkte';
$_['entry_imp_warehouse']        = 'Lager für Bestände';
$_['text_imp_no_warehouse']      = '- Bestände nicht importieren -';
$_['entry_imp_langs']            = 'Sprachen';
$_['entry_imp_groups']           = 'Kundengruppen';
$_['help_imp_groups']            = 'Für Aktionen, Mengenrabatte und Bonuspunkte. * kennzeichnet die Standardgruppe der Website (meist "Alle Kunden").';
$_['text_imp_auto']              = 'Automatisch';
$_['text_imp_group_all']         = 'Alle Kunden';
$_['text_imp_group_skip']        = '- Nicht importieren -';
$_['button_imp_start']           = 'Starten';
$_['button_imp_save']            = 'Einstellungen speichern';
$_['text_imp_saved']             = 'Die Importeinstellungen wurden gespeichert.';
$_['text_imp_started']           = 'Gestartet, Auftrag Nr. %s';
$_['text_imp_confirm_full']      = 'Vollständigen Import aller Produkte der Website in das System starten?';
$_['text_imp_confirm_rollback']  = 'Diesen Auftrag rückgängig machen? Angelegte Produkte werden in den Papierkorb verschoben, geänderte Preise, Bestände und Status wiederhergestellt, neue Verknüpfungen sowie beim Import angelegte leere Kategorien und Hersteller gelöscht.';
$_['text_imp_progress']          = 'Fortschritt und Verlauf';
$_['button_imp_cancel']           = 'Anhalten';
$_['button_imp_resume']           = 'Fortsetzen';
$_['button_imp_rollback']         = 'Rückgängig machen';
$_['button_imp_report']           = 'Bericht';
$_['button_imp_refresh']          = 'Aktualisieren';
$_['column_imp_mode']             = 'Modus';
$_['column_imp_status']           = 'Status';
$_['column_imp_processed']        = 'Verarbeitet';
$_['column_imp_result']           = 'Ergebnis';
$_['column_imp_date']             = 'Angelegt';
$_['text_imp_st_queued']          = 'in der Warteschlange';
$_['text_imp_st_running']         = 'läuft';
$_['text_imp_st_done']             = 'abgeschlossen';
$_['text_imp_st_failed']           = 'fehlgeschlagen';
$_['text_imp_st_cancelled']        = 'angehalten';
$_['text_imp_st_interrupted']      = 'unterbrochen';
$_['text_imp_st_rolling_back']     = 'wird rückgängig gemacht…';
$_['text_imp_st_rolled_back']      = 'rückgängig gemacht';
$_['text_imp_cnt_created']         = 'angelegt';
$_['text_imp_cnt_linked']          = 'verknüpft';
$_['text_imp_cnt_updated']         = 'aktualisiert';
$_['text_imp_cnt_skipped']         = 'übersprungen';
$_['text_imp_cnt_errors']          = 'Fehler';
$_['text_imp_cnt_warnings']        = 'mit Warnungen';
$_['text_imp_report']              = 'Produktbericht';
$_['text_imp_all']                 = 'Alle';
$_['text_imp_act_create']          = 'Neu';
$_['text_imp_act_link']            = 'Verknüpfung';
$_['text_imp_act_update']          = 'Aktualisierung';
$_['text_imp_act_skip']            = 'Überspringen';
$_['text_imp_act_error']           = 'Fehler';
$_['text_imp_warnings']            = 'Warnungen';
$_['placeholder_imp_search']      = 'ID, Artikelnummer oder Name';
$_['column_imp_site_id']          = 'Website-ID';
$_['column_imp_sku']              = 'Artikelnummer';
$_['column_imp_name']             = 'Name';
$_['column_imp_action']           = 'Aktion';
$_['column_imp_matched']          = 'Gefunden über';
$_['column_imp_crm_id']           = 'Produkt im System';
$_['column_imp_message']          = 'Details';
$_['text_imp_preview']            = 'So wird es im System aussehen';
$_['text_imp_none']               = 'Keine Daten';
$_['error_imp_scope']             = 'Dem Zugriffstoken fehlt das Recht "Produkte von der Website ins System importieren". Aktivieren Sie es im System unter Einstellungen → API-Tokens.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = 'Sicherer Start';
$_['text_about_safe']            = '<ul><li>Nach der Installation ist alles deaktiviert: Bestellungen, Warenkörbe und Katalogabgleich arbeiten nicht, auf der Website ändert sich nichts.</li><li>Aktivieren Sie die gewünschten Bereiche und klicken Sie oben auf der Seite auf "Speichern": Alle Registerkarten werden gemeinsam ohne Neuladen gespeichert.</li><li>"Im System nicht vorhanden" steht standardmäßig auf "Unverändert lassen": Produkte der Website werden weder deaktiviert noch gelöscht.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'Import der Website-Produkte ins System';
$_['text_about_import']          = '<ul><li>Überträgt vorhandene Produkte der Website ins System: Namen, Beschreibungen, SEO, Preise, Bestände, Codes, Hersteller, Kategorien, Bilder, Attribute, Optionen und ähnliche Produkte.</li><li>Produkte werden im System nach Regeln gesucht (Verknüpfung, Artikelnummer, Modell, EAN…): Eine zweite Website mit denselben Produkten wird mit vorhandenen Datensätzen verknüpft, ohne Duplikate.</li><li>Der "Testlauf" zeigt das Ergebnis vorab; der "Probeimport" weniger Produkte lässt sich mit einer Schaltfläche rückgängig machen.</li><li>Bericht zu jedem Produkt: was angelegt, verknüpft, aktualisiert oder übersprungen wurde und warum.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = 'Lieferung';
$_['text_about_delivery']        = '<ul><li>Beim Bestellvorgang speichert das Modul eine Momentaufnahme der Lieferung: Felder der Bestellung, der Sitzung und des Formulars, auch wenn das Versandmodul (auch ein verschlüsseltes) sie nicht in die Bestellung schreibt.</li><li>Auswertungsregeln bestimmen Versanddienst, Art der Leistung, Stadt, Filiale oder Paketautomat. Für Nova Poshta wird die ref in den Tabellen des Nova-Poshta-Moduls der Website gesucht.</li><li>Regeln lassen sich an jeder Bestellung testen, vorhandene Bestellungen erneut auswerten.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'Verbindung zum System';
$_['button_check_connection']  = 'Verbindung prüfen';
$_['help_check_connection']    = 'Prüft Systemadresse und Zugriffstoken aus den Feldern oben (auch vor dem Speichern): ob das System antwortet, das Token akzeptiert wird und diese Website erlaubt ist.';
$_['text_check_ok']            = 'Verbunden: Das System antwortete in %s ms, das Token wurde akzeptiert. Bestellstatus im System: %s.';
$_['error_check_empty']        = 'Füllen Sie "Systemadresse" und "Zugriffstoken für das System" aus.';
$_['error_check_domain']       = 'Die Systemadresse muss mit https:// beginnen (z. B. https://demo.growthcontour.com).';
$_['error_check_network']      = 'Keine Verbindung zu %s: %s. Prüfen Sie die Systemadresse und ob der Server der Website Zugang zum Internet hat (Firewall, SSL-Zertifikat).';
$_['error_check_auth']         = 'Das System hat die Anfrage abgelehnt (HTTP %s): %s. Prüfen Sie das Zugriffstoken, seine Rechte und ob die Adresse dieser Website zu den erlaubten Domains des Tokens gehört.';
$_['error_check_404']          = 'Unter %s wurde kein System gefunden (HTTP 404). Prüfen Sie die Adresse: Am Ende darf kein Pfad stehen.';
$_['error_check_http']         = 'Das System meldete den HTTP-Fehler %s: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = 'Einzelne Bestellung';
$_['placeholder_send_order']   = 'Bestell-ID';
$_['button_send_order']        = 'Senden';
$_['help_send_order']          = 'Sendet die Bestellung der Website mit dieser ID an das System: neu oder erneut (nach Behebung eines Fehlers). Es entstehen keine Duplikate.';
$_['text_send_order_ok']       = 'Bestellung Nr. %s wurde gesendet und vom System angenommen.';
$_['text_send_order_dup']      = 'Bestellung Nr. %s ist bereits im System: Die Daten wurden aktualisiert, kein Duplikat angelegt.';
$_['error_send_order_missing'] = 'Bestellung Nr. %s wurde auf der Website nicht gefunden.';
$_['error_send_order_push']    = 'Die Website konnte die Übertragung nicht starten (HTTP %s). Details: %s. HTTP 401 - das "Zugriffstoken des Systems für die Website" stimmt nicht überein; HTTP 0 - der Server erreicht sich selbst nicht (DNS, Cloudflare, Firewall, SSL): Senden Sie die Details an Ihren Hosting-Anbieter.';
$_['error_send_order_nolog']   = 'Bestellung Nr. %s wurde nicht gesendet: Das Modul hat das System nicht angesprochen. Prüfen Sie oben die Punkte unter "Prüfung der Bestellübertragung".';
$_['error_send_order_failed']  = 'Bestellung Nr. %s wurde nicht angenommen (HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = 'Prüfung der Bestellübertragung';
$_['diag_module_ok']       = 'Das Modul ist aktiviert.';
$_['diag_module_bad']      = 'Das Modul ist deaktiviert: Aktivieren Sie es auf der Registerkarte "Einstellungen" und klicken Sie auf "Speichern".';
$_['diag_orders_ok']       = 'Die Bestellübertragung ist aktiviert.';
$_['diag_orders_bad']      = 'Die Bestellübertragung ist deaktiviert: Aktivieren Sie sie oben und klicken Sie auf "Speichern".';
$_['diag_creds_ok']        = 'Systemadresse und Zugriffstoken für das System sind angegeben.';
$_['diag_creds_bad']       = '"Systemadresse" oder "Zugriffstoken für das System" fehlt (Registerkarte "Einstellungen").';
$_['diag_events_ok']       = 'Die Bestellereignisse von OpenCart sind registriert und aktiviert.';
$_['diag_events_bad']      = 'OpenCart-Ereignisse fehlen oder sind deaktiviert: %s. Ohne sie werden keine Bestellungen gesendet. Klicken Sie auf "Speichern", das Modul stellt sie wieder her.';
$_['diag_files_ok']        = 'Die Moduldateien sind auf der Website vorhanden und stammen aus demselben Paket.';
$_['diag_files_missing']   = 'Auf der Website fehlen Moduldateien: %s. Laden Sie sie aus dem Modulpaket hoch.';
$_['diag_files_mismatch']  = 'Die Moduldateien stammen aus verschiedenen Paketen: Der Controller der Website (catalog/controller/extension/module/growthcontour.php) ruft die Momentaufnahme der Lieferung auf, das Modell der Website (catalog/model/extension/module/growthcontour.php) hat diese Methode aber nicht. Dadurch bricht der Bestellvorgang beim Senden der Bestellung ab. Laden Sie das Modell aus demselben Paket hoch.';
$_['diag_last_none']       = 'Es wurden noch keine Bestellungen gesendet. Geben Sie auf der Website eine Testbestellung auf und klicken Sie auf "Speichern" oder laden Sie die Seite neu: Das Ergebnis erscheint hier.';
$_['diag_last_ok']         = 'Letzte Übertragung: %s, Bestellung Nr. %s - vom System angenommen.';
$_['diag_last_bad']        = 'Letzte Übertragung: %s, Bestellung Nr. %s - Fehler: %s. Details auf der Registerkarte "Protokoll".';

// ─── Delivery ───
$_['tab_delivery']               = 'Lieferung';
$_['text_delivery_intro']        = 'Beim Bestellvorgang speichert das Modul eine Momentaufnahme der Lieferung: Felder der Bestellung sowie lieferbezogene Daten der Sitzung und des Formulars. So gehen keine Daten verloren, auch wenn das Versandmodul (auch ein verschlüsseltes) sie nicht in die Bestellung schreibt. Danach wird die Momentaufnahme nach den Regeln unten ausgewertet: Versanddienst, Art der Leistung, Stadt, Filiale oder Paketautomat mit ref. Für Nova Poshta wird die ref automatisch in den Tabellen des Nova-Poshta-Moduls der Website gefunden: über eine UUID in der Momentaufnahme oder über die Nummer "№123" und die Stadt.';
$_['text_delivery_rules']        = 'Auswertungsregeln (JSON)';
$_['help_delivery_rules']        = 'Ein Array von Regeln; angewendet wird die erste, die zum Versandcode (<code>shipping_code</code>) passt.<br><code>match</code> - genauer Code (<code>novaposhta.poshtomat</code>) oder regulärer Ausdruck (<code>/^novaposhta\\./</code>);<br><code>carrier</code> - Versanddienst (<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - woher die Werte stammen: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. Quelle: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; mit regulärem Ausdruck - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1. Gruppe); mehrere - getrennt durch <code>||</code> (erster nicht leerer Wert); fester Wert - <code>=text</code>.<br><code>auto: false</code> - automatische Suche der ref in den Nova-Poshta-Tabellen abschalten. Die Pfade für <code>session</code> / <code>post</code> zeigt die Schaltfläche "Momentaufnahme" in der Liste unten.';
$_['help_delivery_save']         = 'Die Regeln werden mit "Speichern" oben auf der Seite zusammen mit den übrigen Einstellungen gespeichert.';
$_['entry_delivery_test']        = 'An Bestellung testen, Nr.';
$_['button_delivery_test']       = 'Testen';
$_['entry_delivery_reparse']     = 'Letzte erneut auswerten';
$_['button_delivery_reparse']    = 'Erneut auswerten';
$_['text_delivery_recent']       = 'Letzte Bestellungen';
$_['text_delivery_all']          = 'Alle';
$_['text_delivery_st_ok']        = 'Vollständig';
$_['text_delivery_st_partial']   = 'Teilweise';
$_['text_delivery_st_empty']     = 'Leer';
$_['text_delivery_st_none']      = 'Kein Versanddienst';
$_['text_delivery_empty_list']   = 'Keine Daten';
$_['button_delivery_raw']        = 'Momentaufnahme';
$_['column_delivery_method']     = 'Versandart';
$_['column_delivery_status']     = 'Zustand';
$_['column_delivery_city']       = 'Stadt';
$_['column_delivery_point']      = 'Filiale / Adresse';
$_['column_delivery_found']      = 'Gefunden über';
$_['text_delivery_saved']        = 'Regeln gespeichert. Klicken Sie auf "Erneut auswerten", um sie auf vorhandene Bestellungen anzuwenden.';
$_['text_delivery_reparsed']     = 'Erneut ausgewertete Bestellungen: %s';
$_['error_delivery_rules']       = 'Fehler in den Regeln: %s';
$_['error_delivery_order']       = 'Bestellung nicht gefunden.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'Die Importeinstellungen werden mit "Speichern" oben auf der Seite zusammen mit den übrigen gespeichert, außerdem automatisch beim Start des Imports.';

// Orders queue
$_['diag_queue_bad'] = 'Abgelehnte Bestellungen: %d (%s). Den Grund finden Sie im Protokoll, senden Sie sie danach über die Nummer erneut';
$_['diag_queue_wait'] = 'Bestellungen, die auf einen neuen Versuch warten: %d. Sie werden automatisch gesendet';
$_['diag_queue_ok'] = 'Keine Bestellungen in der Warteschlange';
$_['text_sync_all_waiting'] = 'Vom System noch nicht angenommene Bestellungen: %d. Der Grund steht im Protokoll. Sie bleiben in der Warteschlange und werden automatisch erneut gesendet.';

// Order state from the system
$_['entry_show_info'] = 'Dem Kunden in der Bestellung anzeigen';
$_['help_show_info'] = 'Das System sendet Zahlungsstatus, Sendungsnummern und Seriennummern (IMEI) der Bestellung. Die markierten Angaben erscheinen auf der Bestellseite im Kundenkonto. Im Adminbereich ist auf der Bestellseite immer alles sichtbar. Aktivieren Sie im System in den Einstellungen der Integration das Senden von Bestelländerungen an die Website.';
$_['text_show_payment'] = 'Zahlungsstatus';
$_['text_show_shipments'] = 'Sendungsnummer und Paketstatus';
$_['text_show_serials'] = 'Seriennummern, IMEI';
