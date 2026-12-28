<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = 'Extensies';
$_['text_success']         = 'De instellingen van Growth contour zijn opgeslagen.';
$_['text_edit']            = 'Instellingen van Growth contour';
$_['text_enabled']         = 'Ingeschakeld';
$_['text_disabled']        = 'Uitgeschakeld';
$_['text_none']            = '--- Geen ---';
$_['text_ok']              = 'Klaar';
$_['text_never']           = 'Nooit';

// Tabs
$_['tab_settings']         = 'Instellingen';
$_['tab_orders']           = 'Bestellingen';
$_['tab_cart']             = 'Verlaten winkelwagens';
$_['tab_catalog']          = 'Catalogus';
$_['tab_support']          = 'Ondersteuning';
$_['tab_logs']             = 'Logboek';

// Buttons
$_['button_copy']          = 'Kopiëren';
$_['button_regenerate']    = 'Nieuwe sleutel maken';
$_['button_revoke_old']    = 'Sleutelwissel voltooien';
$_['button_sync_statuses'] = 'Statussen uit het systeem ophalen';
$_['button_sync_all']      = 'Alle bestellingen naar het systeem verzenden';
$_['button_refresh_logs']  = 'Vernieuwen';
$_['button_clear_logs']    = 'Logboek wissen';
$_['button_cancel_sync']   = 'Annuleren';

// ─── Settings ───
$_['entry_status']             = 'Module';
$_['entry_domain']             = 'Systeemadres';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'Het adres van uw Growth contour-systeem, bijvoorbeeld https://demo.growthcontour.com';
$_['entry_token']              = 'Toegangstoken voor het systeem';
$_['help_token']               = 'Het token dat Growth contour voor deze winkel uitgeeft (Instellingen → API-tokens). Hiermee verzendt de module bestellingen en winkelwagens en start zij de synchronisatie van de catalogus. Om die te starten heeft het token het recht "Gegevens lezen" nodig.';
$_['entry_integration']        = 'Integratie-ID';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'Het ID van de integratie van deze winkel in Growth contour (Instellingen → Integraties).';
$_['entry_inbound_token']      = 'Toegangstoken van het systeem voor de website';
$_['help_inbound_token']       = 'Met dit token benadert Growth contour uw website en geeft het statuswijzigingen en catalogusgegevens door. Kopieer het naar de instellingen van de integratie in Growth contour (veld voor het websitetoken). Het wordt automatisch gemaakt bij de installatie van de module.';
$_['text_rotation_active']     = 'De sleutelwissel loopt: de oude sleutel wordt nog geaccepteerd. Klik op "Sleutelwissel voltooien" zodra de nieuwe sleutel in het systeem is ingevoerd.';
$_['text_confirm_regenerate']  = 'Nieuwe sleutel maken? De oude blijft werken tot u de wissel voltooit, maar de nieuwe moet in Growth contour worden ingevoerd.';
$_['text_token_regenerated']   = 'Er is een nieuwe sleutel gemaakt. Voer die in bij de instellingen van de integratie in Growth contour.';
$_['text_confirm_revoke_old']  = 'Oude sleutel intrekken? Daarna wordt alleen de nieuwe geaccepteerd.';
$_['text_old_revoked']         = 'De oude sleutel is ingetrokken. De sleutelwissel is voltooid.';

// ─── Orders ───
$_['entry_send_status']     = 'Bestellingen naar het systeem verzenden';
$_['help_send_status']      = 'Elke nieuwe bestelling en elke statuswijziging op de website wordt direct naar Growth contour verzonden.';
$_['entry_sync_all']        = 'Bestaande bestellingen';
$_['help_sync_all']         = 'Verzendt alle bestaande bestellingen van de website in delen naar het systeem. Opnieuw verzenden maakt geen dubbele bestellingen.';
$_['text_confirm_sync_all'] = 'Alle bestellingen naar Growth contour verzenden? Bij een grote database kan dit even duren.';
$_['text_sync_all_done']    = 'Klaar. Alle bestellingen zijn verzonden.';
$_['entry_status_map']      = 'Statussen: website → systeem';
$_['help_status_map']       = 'Klik op "Statussen uit het systeem ophalen" en kies dan voor elke status van de website de bijbehorende status van het systeem.';
$_['text_pull_success']     = 'Opgehaalde statussen: %s.';
$_['entry_status_map_in']   = 'Statussen: systeem → website';
$_['help_status_map_in']    = 'Als de status van een bestelling in Growth contour verandert, krijgt de bestelling op de website de bijbehorende status uit deze tabel.';
$_['entry_paid_statuses']   = 'Statussen voor betaald';
$_['help_paid_statuses']    = 'Kies de statussen van de website die betekenen dat een bestelling is betaald. De betaalstatus wordt naar het systeem verzonden.';
$_['column_oc_status']      = 'Status op de website';
$_['column_crm_status']     = 'Status in het systeem';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'Verlaten winkelwagens verzenden';
$_['help_cart_enabled']          = 'Verlaten winkelwagens worden volgens een schema naar Growth contour verzonden om klanten eraan te herinneren.';
$_['entry_cart_threshold']       = 'Winkelwagen geldt als verlaten na (min)';
$_['help_cart_threshold']        = 'Hoeveel minuten zonder activiteit er moeten verstrijken voordat een winkelwagen als verlaten geldt.';
$_['entry_cart_max_age']         = 'Maximale leeftijd van de winkelwagen (uur)';
$_['help_cart_max_age']          = 'Oudere winkelwagens worden niet verzonden.';
$_['entry_cart_min_amount']      = 'Minimumbedrag van de winkelwagen';
$_['help_cart_min_amount']       = 'Winkelwagens met een lager bedrag worden niet verzonden.';
$_['entry_cart_batch']           = 'Winkelwagens per keer';
$_['help_cart_batch']            = 'Hoeveel winkelwagens per uitvoering van de planner worden verwerkt (1-200).';
$_['entry_cart_guests']          = 'Winkelwagens van gasten';
$_['help_cart_guests']           = 'Winkelwagens van klanten zonder account verzenden als zij contactgegevens hebben ingevuld.';
$_['entry_cart_require_contact'] = 'Alleen met contactgegevens';
$_['help_cart_require_contact']  = 'Alleen winkelwagens met een e-mailadres of telefoonnummer verzenden.';
$_['entry_cart_require_consent'] = 'Alleen met marketingtoestemming';
$_['help_cart_require_consent']  = 'Alleen winkelwagens verzenden van klanten die berichten willen ontvangen.';
$_['entry_cart_cron']            = 'Adres van de planner';
$_['help_cart_cron']             = 'Voeg een aanroep van dit adres toe aan de planner van uw hosting (cron) met het toegangstoken van het systeem voor de website. Het voorbeeld hieronder wordt elke 10 minuten uitgevoerd.';
$_['stat_total']                 = 'Totaal';
$_['stat_open']                  = 'Actief';
$_['stat_sent']                  = 'Verzonden';
$_['stat_recovered']             = 'Hersteld';
$_['stat_expired']               = 'Verlopen';
$_['stat_recovery_rate']         = 'Herstelpercentage';

// ─── Catalog ───
$_['tab_cat_products']             = 'Producten';
$_['tab_cat_categories']           = 'Categorieën';
$_['tab_cat_attributes']           = 'Kenmerken';
$_['tab_cat_reviews']              = 'Beoordelingen';
$_['tab_cat_customers']            = 'Klanten';

$_['button_sync_catalog_all']      = 'Alles synchroniseren';
$_['button_sync_products']         = 'Producten synchroniseren';
$_['button_sync_categories']       = 'Categorieën synchroniseren';
$_['button_sync_attributes']       = 'Kenmerken synchroniseren';
$_['button_sync_reviews']          = 'Beoordelingen synchroniseren';
$_['button_sync_customers']        = 'Klanten synchroniseren';

$_['entry_sync_enabled']           = 'Synchronisatie';
$_['entry_sync_match']             = 'Koppeling';
$_['entry_sync_create']            = 'Nieuwe aanmaken';
$_['entry_sync_update']            = 'Bestaande bijwerken';
$_['entry_sync_missing']           = 'Niet in het systeem aanwezig';
$_['entry_sync_sku']               = 'SKU-veld van de website';
$_['entry_sync_fields']            = 'Velden die bij bestaande producten worden bijgewerkt';
$_['entry_sync_moderation']        = 'Moderatie vanuit het systeem';
$_['entry_sync_auto']              = 'Automatisch';
$_['entry_sync_manual']             = 'Handmatig';
$_['entry_sync_batch']              = 'Grootte per deel';
$_['entry_sync_cron']               = 'Planner voor de catalogus';

$_['help_sync_products']           = 'Het systeem draagt volledige productgegevens over: namen en beschrijvingen in alle talen, SEO-adressen, prijs, voorraad, SKU, EAN, gewicht, merk, categorieën, opties, kenmerken en alle afbeeldingen.';
$_['help_sync_categories']         = 'Het systeem draagt de categorieboom over: namen, H1-koppen, beschrijvingen, metatags, SEO-adressen, afbeeldingen, status, volgorde en zichtbaarheid in het menu.';
$_['help_sync_attributes']         = 'Het systeem draagt groepen en namen van kenmerken over. De waarden gaan mee met de producten.';
$_['help_sync_reviews']            = 'Eerst haalt het systeem nieuwe beoordelingen van de website op, daarna verzendt het de beoordelingen die in het systeem voor deze website zijn gekozen (op het geplande tijdstip), zonder dubbele. Een in het systeem ingetrokken beoordeling wordt van de website verwijderd. Schakel "Nieuwe aanmaken" in om beoordelingen uit het systeem op de website te tonen.';
$_['help_sync_customers']          = 'Het systeem draagt namen, e-mailadressen, telefoonnummers, marketingtoestemming en adressen van klanten over. Wachtwoorden worden niet overgedragen; klanten kunnen inloggen via "Wachtwoord vergeten".';
$_['help_sync_reviews_moderation'] = 'Een beoordeling goedkeuren, afwijzen of verwijderen in het systeem schakelt die op de website in of uit.';
$_['help_sync_sku']                = 'Het productveld op de website waarin de SKU staat. Als het leeg is, wordt een ander veld gebruikt.';
$_['help_sync_fields']             = 'Geldt alleen voor bestaande producten. Bij nieuwe producten en "Volledig overschrijven" worden altijd alle gegevens geschreven.';
$_['help_sync_match']              = 'Hoe op de website het record wordt gevonden dat bij een record van het systeem hoort. "Op systeem-ID" betekent dat het ID op de website gelijk moet zijn aan dat in het systeem.';
$_['help_sync_missing']            = 'Wat er gebeurt met records die eerder uit het systeem kwamen maar daar niet meer zijn. Dit gebeurt alleen na een volledige synchronisatie zonder fouten.';
$_['help_sync_batch']              = 'Hoeveel records het systeem per verzoek overdraagt (10-500). Een lagere waarde voor zwakkere hosting, een hogere voor snellere synchronisatie.';
$_['help_sync_manual']             = 'Start de synchronisatie met de opgeslagen instellingen. Klik na wijzigingen eerst op "Opslaan".';
$_['help_sync_cron']               = 'Automatische synchronisatie werkt alleen als deze opdracht in de planner van uw hosting (cron) staat en elke 5 minuten wordt uitgevoerd. De interval van elk onderdeel stelt u in bij de instellingen ervan.';

$_['text_match_map']               = 'Alleen opgeslagen koppelingen';
$_['text_match_sku']               = 'Op SKU (koppelen aan bestaande records van de website)';
$_['text_match_name']              = 'Op naam (koppelen aan bestaande records van de website)';
$_['text_match_email']             = 'Op e-mail (koppelen aan bestaande records van de website)';
$_['text_match_id']                = 'Op systeem-ID (website-ID = systeem-ID; bestaande records met dit ID worden overschreven)';
$_['text_missing_disable']         = 'Uitschakelen op de website';
$_['text_missing_delete']          = 'Verwijderen van de website';
$_['text_missing_keep']            = 'Ongewijzigd laten';
$_['text_missing_out_of_stock']    = 'Niet op voorraad (aantal 0, product blijft op de website)';
$_['text_sku_model']               = 'Model (model)';
$_['text_sku_sku']                 = 'SKU (sku)';

$_['text_field_price']             = 'Prijs';
$_['text_field_quantity']          = 'Voorraad';
$_['text_field_status']            = 'Status (ingeschakeld/uitgeschakeld)';
$_['text_field_content']            = 'Naam, beschrijvingen, SEO, afbeeldingen, merk';
$_['text_field_categories']         = 'Productcategorieën';
$_['text_field_options']            = 'Productopties (maat, kleur enz.)';
$_['text_field_attributes']        = 'Productkenmerken';

$_['text_opt_force']               = 'Volledig overschrijven';
$_['text_opt_resume']              = 'Onderbroken taak hervatten';
$_['text_opt_wipe']                = 'Alle gegevens van de website verwijderen vóór het laden';
$_['text_wipe_prompt']             = 'LET OP! Alle gegevens van dit onderdeel op de website worden definitief verwijderd. Typ DELETE om te bevestigen:';
$_['text_confirm_sync_catalog_all']= 'Synchronisatie van categorieën, kenmerken, producten, beoordelingen en klanten starten?';

$_['text_auto_off']                = 'Uitgeschakeld';
$_['text_auto_15']                 = 'Elke 15 minuten';
$_['text_auto_60']                 = 'Elk uur';
$_['text_auto_360']                = 'Elke 6 uur';
$_['text_auto_1440']               = 'Eenmaal per dag';

$_['text_run_started']             = 'gestart';
$_['text_run_busy']                = 'wordt al uitgevoerd';
$_['text_run_not_supported']       = 'niet ondersteund door het systeem';

$_['column_entity']                = 'Gegevens';
$_['column_in_shop']               = 'Op de website';
$_['column_status']                = 'Status';
$_['column_progress']              = 'Voortgang';
$_['column_counters']              = 'Resultaten';
$_['column_speed']                 = 'Snelheid / resterende tijd';

$_['text_job_queued']              = 'in de wachtrij';
$_['text_job_running']             = 'bezig';
$_['text_job_done']                = 'voltooid';
$_['text_job_cancelled']           = 'geannuleerd';
$_['text_job_error']               = 'fout';
$_['text_job_stalled']             = 'gestopt (hervatten)';
$_['text_job_not_started']         = 'De synchronisatie is niet gestart: het systeem kon de uitwisseling met de website niet beginnen. Controleer of het onderdeel is ingeschakeld en de instellingen zijn opgeslagen.';

$_['text_cnt_created']             = 'aangemaakt';
$_['text_cnt_updated']             = 'bijgewerkt';
$_['text_cnt_unchanged']           = 'ongewijzigd';
$_['text_cnt_skipped']             = 'overgeslagen';
$_['text_cnt_errors']              = 'fouten';
$_['text_cnt_pruned']              = 'ontbrekende verwijderd';
$_['text_per_sec']                 = 'rec./s';
$_['text_unit_h']                  = 'u';
$_['text_unit_m']                  = 'min';
$_['text_unit_s']                  = 's';

// ─── Logs ───
$_['text_no_logs']         = 'Het logboek bevat nog geen regels.';
$_['text_clear_success']   = 'Logboek gewist.';
$_['text_confirm_clear']   = 'Het hele logboek wissen?';
$_['column_time']          = 'Tijd';
$_['column_event']         = 'Gebeurtenis';
$_['column_order']         = 'Bestelling';
$_['column_http']          = 'HTTP';
$_['column_result']        = 'Resultaat';
$_['column_message']       = 'Bericht';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = 'DUBBEL';
$_['text_log_fail']        = 'FOUT';

// ─── Support: Module Description ───
$_['text_about_title']   = 'Growth contour voor OpenCart 3';
$_['text_about_intro']   = 'De module verbindt uw webwinkel met het systeem Growth contour. Bestellingen, betalingen en verlaten winkelwagens gaan automatisch naar het systeem; de catalogus, beoordelingen en klanten gaan van het systeem naar de website. Het systeem is de hoofdbron van de gegevens en de website krijgt daaruit actuele informatie.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = 'Bestellingen';
$_['text_about_orders']        = '<ul><li>Elke nieuwe bestelling wordt direct naar het systeem verzonden: klant, contactgegevens, adres, verzending, betaling, producten met opties, kortingen, opmerkingen en UTM-tags.</li><li>Een bestelling opnieuw verzenden maakt geen dubbele bestelling.</li><li>Bestaande bestellingen verzendt u in delen met één knop.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = 'Statussynchronisatie in twee richtingen';
$_['text_about_statuses']        = '<ul><li>Statussen van de website worden gekoppeld aan statussen van het systeem.</li><li>Statuswijzigingen op de website gaan naar het systeem, wijzigingen in het systeem naar de website.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = 'Betalingen';
$_['text_about_payments']        = '<ul><li>De gekozen statussen gelden als "betaald", zodat het systeem meteen weet dat de bestelling is betaald.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'Verlaten winkelwagens';
$_['text_about_cart']        = '<ul><li>De module bewaart winkelwagens en de contactgegevens die bij het afrekenen zijn ingevuld.</li><li>Verlaten winkelwagens gaan naar het systeem voor herinneringen. Instelbaar zijn de tijd zonder activiteit, het minimumbedrag, winkelwagens van gasten en de eis van contactgegevens of toestemming.</li><li>De link in de herinnering herstelt de winkelwagen op de website. Na de bestelling wordt de winkelwagen automatisch als hersteld gemarkeerd.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'Catalogus: systeem → website';
$_['text_about_catalog']        = '<ul><li><b>Categorieën</b> - boom, namen, H1-koppen, beschrijvingen, metatags, SEO-adressen, afbeeldingen, status, volgorde en menu.</li><li><b>Producten</b> - namen en beschrijvingen in alle talen, SEO-adressen, prijs, voorraad, SKU, EAN, gewicht, merk, categorieën en alle afbeeldingen.</li><li><b>Opties</b> - type, waarde, prijs, aantal, gewicht en punten; procentuele toeslagen worden omgerekend naar bedragen.</li><li><b>Kenmerken</b> - groepen, namen en productwaarden in elke taal: lijsten, getallen met eenheden, datums en tekst.</li><li><b>Beoordelingen</b> - verschijnen zonder dubbele op de website; moderatie in het systeem schakelt ze in of uit.</li><li><b>Klanten</b> - naam, e-mail, telefoon, marketingtoestemming en adressen met land en regio. Het klant-ID van de website gaat terug naar het systeem.</li><li>Voor ocStore worden H1-koppen en de hoofdcategorie van het product ingevuld.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = 'Synchronisatiemodi';
$_['text_about_modes']        = '<ul><li><b>Koppeling</b>: op systeem-ID (website-ID = systeem-ID), SKU, naam, e-mail of alleen op opgeslagen koppelingen.</li><li><b>Nieuwe aanmaken</b> en <b>Bestaande bijwerken</b> stelt u per onderdeel in.</li><li><b>Niet in het systeem aanwezig</b> - uitschakelen, verwijderen of ongewijzigd laten.</li><li><b>Volledig overschrijven</b> - alle gegevens schrijven, ook als ze niet zijn gewijzigd.</li><li><b>Alle gegevens van de website verwijderen vóór het laden</b> - demogegevens verwijderen vóór de eerste keer laden.</li><li>Alleen gewijzigde records worden overgedragen, dus volgende synchronisaties duren seconden.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = 'Voortgang, annuleren en hervatten';
$_['text_about_progress']        = '<ul><li>De synchronisatie verloopt in delen en is geschikt voor miljoenen producten.</li><li>De tabel toont de voortgang, aangemaakte, bijgewerkte en overgeslagen records, fouten, snelheid en geschatte resterende tijd.</li><li>U kunt de synchronisatie annuleren en op dezelfde plek hervatten.</li><li>Onderbroken delen worden automatisch herhaald.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = 'Automatische planning';
$_['text_about_auto']        = '<ul><li>Elk onderdeel heeft een eigen interval: 15 minuten, een uur, zes uur of een dag.</li><li>Werkt via de planner van de hosting.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'Beveiliging';
$_['text_about_security']        = '<ul><li>De uitwisseling is in beide richtingen beveiligd met toegangstokens en digitaal ondertekende verzoeken met bescherming tegen herhaling.</li><li>Het token kan zonder onderbreking worden gewisseld: het oude blijft geldig tot u de wissel voltooit.</li><li>Afbeeldingen worden alleen van het adres van uw systeem gedownload.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'Logboek';
$_['text_about_logs']        = '<ul><li>Elke verzending van een bestelling staat in het logboek met het resultaat en de foutmelding.</li></ul>';

$_['text_start_title']  = 'Snel aan de slag';
$_['text_start_steps']  = '<ol><li>Maak in Growth contour een integratie voor het platform OpenCart en vul het adres van de website in.</li><li>Kopieer uit de module het "Toegangstoken van het systeem voor de website" en plak het in de instellingen van de integratie in Growth contour.</li><li>Maak in het systeem een token voor deze integratie en plak het in het veld "Toegangstoken voor het systeem" van de module. Vul het systeemadres en het integratie-ID in.</li><li>Schakel op het tabblad "Bestellingen" het verzenden in en koppel de statussen.</li><li>Schakel op het tabblad "Catalogus" de gewenste onderdelen in, kies de synchronisatiemodi en klik op "Alles synchroniseren".</li></ol>';

$_['text_about_version'] = 'Growth contour 2.6.0, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'Contact';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'Opdrachten en samenwerking';
$_['text_contact_sales_text']      = 'Configuratie, ontwikkeling, samenwerking en algemene vragen.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'Ondersteuning';
$_['text_contact_support_text']    = 'Vragen over het gebruik en de configuratie van het systeem.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = 'Een fout melden';
$_['text_contact_bugs_text']       = 'Werkt er iets niet? Schrijf rechtstreeks naar onze ontwikkelaars.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'Beveiliging';
$_['text_contact_security_text']   = 'Een kwetsbaarheid gevonden? Meld die vertrouwelijk aan ons voordat u die openbaar maakt.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'U hebt geen toestemming om de instellingen van Growth contour te wijzigen.';
$_['error_credentials']    = 'Vul eerst "Systeemadres" en "Toegangstoken voor het systeem" in op het tabblad "Instellingen" en sla de wijzigingen op.';
$_['error_pull']           = 'Statussen ophalen mislukt (HTTP %s): %s';
$_['error_wipe_confirm']   = 'Het verwijderen is niet bevestigd.';
$_['error_connection']     = 'Kan geen verbinding maken met de server.';
$_['error_generic']        = 'Fout.';

// ─── Import to System ───
$_['tab_import']                 = 'Importeren in het systeem';
$_['text_imp_intro']             = 'Import van producten van deze website in Growth contour. Begin met de "Simulatie": die laat precies zien wat en hoe er wordt overgedragen. Doe daarna een "Proefimport" van enkele producten (die is volledig terug te draaien) en start pas dan de "Volledige" import.';
$_['text_imp_settings']          = 'Wat en hoe importeren';
$_['entry_imp_mode']             = 'Modus';
$_['text_imp_mode_dry']          = 'Simulatie';
$_['text_imp_mode_trial']        = 'Proefimport (N producten)';
$_['text_imp_mode_full']         = 'Volledig';
$_['help_imp_mode']              = 'De simulatie schrijft geen gegevens: zij koppelt producten, controleert ze volgens alle regels en toont het resultaat. De proefimport draagt het opgegeven aantal producten echt over en is na controle met één knop terug te draaien.';
$_['entry_imp_limit']            = 'Aantal / ID\'s';
$_['placeholder_imp_ids']        = 'Product-ID\'s van de website, gescheiden door komma\'s (optioneel)';
$_['help_imp_limit']             = 'Hoeveel producten worden verwerkt (0 = alle). Als er ID\'s zijn opgegeven, worden alleen die producten van de website verwerkt.';
$_['entry_imp_match']            = 'Product in het systeem zoeken';
$_['column_imp_site_field']      = 'Veld van de website';
$_['column_imp_crm_field']       = 'Veld van het systeem';
$_['button_imp_add_rule']        = 'Regel toevoegen';
$_['text_imp_rule_link']         = 'Bestaande koppeling';
$_['help_imp_match']             = 'De regels worden van boven naar beneden gecontroleerd. De eerste die precies één product vindt, wordt toegepast. Als er meerdere worden gevonden, wordt de rij als fout gemarkeerd en het product niet gewijzigd. Zo wordt een tweede website met dezelfde producten aan bestaande records gekoppeld in plaats van dubbele aan te maken.';
$_['error_imp_rules']            = 'Voeg ten minste één zoekregel toe.';
$_['entry_imp_new']              = 'Niet gevonden in het systeem';
$_['text_imp_new_create']        = 'Nieuwe producten aanmaken';
$_['text_imp_new_skip']          = 'Overslaan';
$_['text_imp_status_draft']      = 'Status: concept';
$_['text_imp_status_active']     = 'Status: actief';
$_['text_imp_status_site']       = 'Status: zoals op de website';
$_['text_imp_sku_sku']           = 'SKU in het systeem = SKU van de website';
$_['text_imp_sku_model']         = 'SKU in het systeem = model van de website';
$_['text_imp_sku_none']          = 'SKU: volgens de systeeminstellingen';
$_['entry_imp_match_found']      = 'Gevonden in het systeem';
$_['text_imp_match_link']        = 'Alleen koppelen';
$_['text_imp_match_update']      = 'Koppelen en bijwerken';
$_['text_imp_upd_price']         = 'prijs';
$_['text_imp_upd_stock']         = 'voorraad';
$_['text_imp_upd_status']        = 'status';
$_['text_imp_upd_content']       = 'Productinhoud:';
$_['text_imp_upd_names']         = 'namen, beschrijvingen, SEO';
$_['text_imp_upd_codes']         = 'codes (model, EAN enz.)';
$_['text_imp_upd_brand']         = 'fabrikant';
$_['text_imp_upd_categories']    = 'categorieën';
$_['text_imp_upd_images']        = 'afbeeldingen';
$_['text_imp_upd_attributes']    = 'kenmerken';
$_['text_imp_upd_options']       = 'opties';
$_['text_imp_content_fill']      = 'Alleen lege velden invullen';
$_['text_imp_content_overwrite'] = 'Vervangen door gegevens van de website (categorieën worden toegevoegd)';
$_['entry_imp_content']          = 'Naslaglijsten en afbeeldingen';
$_['text_imp_cat_path']          = 'Categorieën: zoeken op pad of aanmaken';
$_['text_imp_cat_match']         = 'Categorieën: alleen bestaande zoeken';
$_['text_imp_cat_none']          = 'Categorieën: niet importeren';
$_['text_imp_brand_create']      = 'Fabrikanten: zoeken of aanmaken';
$_['text_imp_brand_match']       = 'Fabrikanten: alleen bestaande zoeken';
$_['text_imp_brand_none']        = 'Fabrikanten: niet importeren';
$_['text_imp_images']            = 'Afbeeldingen downloaden';
$_['text_imp_link_site']         = 'Koppelingen op de website opslaan';
$_['entry_imp_dict']             = 'Kenmerken en opties';
$_['text_imp_attr_create']       = 'Kenmerken: zoeken op naam of aanmaken';
$_['text_imp_attr_match']        = 'Kenmerken: alleen bestaande zoeken';
$_['text_imp_attr_none']         = 'Kenmerken: niet importeren';
$_['text_imp_opt_create']        = 'Opties: zoeken op naam of aanmaken';
$_['text_imp_opt_match']         = 'Opties: alleen bestaande zoeken';
$_['text_imp_opt_none']          = 'Opties: niet importeren';
$_['text_imp_related']           = 'Gerelateerde producten';
$_['entry_imp_warehouse']        = 'Magazijn voor de voorraad';
$_['text_imp_no_warehouse']      = '- Voorraad niet importeren -';
$_['entry_imp_langs']            = 'Talen';
$_['entry_imp_groups']           = 'Klantgroepen';
$_['help_imp_groups']            = 'Voor acties, staffelkortingen en spaarpunten. * is de standaardgroep van de website (meestal "Alle klanten").';
$_['text_imp_auto']              = 'Automatisch';
$_['text_imp_group_all']         = 'Alle klanten';
$_['text_imp_group_skip']        = '- Niet importeren -';
$_['button_imp_start']           = 'Starten';
$_['button_imp_save']            = 'Instellingen opslaan';
$_['text_imp_saved']             = 'De importinstellingen zijn opgeslagen.';
$_['text_imp_started']           = 'Gestart, taak nr. %s';
$_['text_imp_confirm_full']      = 'Volledige import van alle producten van de website in het systeem starten?';
$_['text_imp_confirm_rollback']  = 'Deze taak terugdraaien? Aangemaakte producten gaan naar de prullenbak, gewijzigde prijzen, voorraden en statussen worden hersteld, en nieuwe koppelingen en lege categorieën en fabrikanten die tijdens de import zijn aangemaakt, worden verwijderd.';
$_['text_imp_progress']          = 'Voortgang en geschiedenis';
$_['button_imp_cancel']           = 'Stoppen';
$_['button_imp_resume']           = 'Hervatten';
$_['button_imp_rollback']         = 'Terugdraaien';
$_['button_imp_report']           = 'Rapport';
$_['button_imp_refresh']          = 'Vernieuwen';
$_['column_imp_mode']             = 'Modus';
$_['column_imp_status']           = 'Status';
$_['column_imp_processed']        = 'Verwerkt';
$_['column_imp_result']           = 'Resultaat';
$_['column_imp_date']             = 'Aangemaakt';
$_['text_imp_st_queued']          = 'in de wachtrij';
$_['text_imp_st_running']         = 'bezig';
$_['text_imp_st_done']             = 'voltooid';
$_['text_imp_st_failed']           = 'mislukt';
$_['text_imp_st_cancelled']        = 'gestopt';
$_['text_imp_st_interrupted']      = 'onderbroken';
$_['text_imp_st_rolling_back']     = 'wordt teruggedraaid…';
$_['text_imp_st_rolled_back']      = 'teruggedraaid';
$_['text_imp_cnt_created']         = 'aangemaakt';
$_['text_imp_cnt_linked']          = 'gekoppeld';
$_['text_imp_cnt_updated']         = 'bijgewerkt';
$_['text_imp_cnt_skipped']         = 'overgeslagen';
$_['text_imp_cnt_errors']          = 'fouten';
$_['text_imp_cnt_warnings']        = 'met waarschuwingen';
$_['text_imp_report']              = 'Productrapport';
$_['text_imp_all']                 = 'Alle';
$_['text_imp_act_create']          = 'Nieuw';
$_['text_imp_act_link']            = 'Koppeling';
$_['text_imp_act_update']          = 'Bijwerking';
$_['text_imp_act_skip']            = 'Overslaan';
$_['text_imp_act_error']           = 'Fout';
$_['text_imp_warnings']            = 'Waarschuwingen';
$_['placeholder_imp_search']      = 'ID, SKU of naam';
$_['column_imp_site_id']          = 'Website-ID';
$_['column_imp_sku']              = 'SKU';
$_['column_imp_name']             = 'Naam';
$_['column_imp_action']           = 'Actie';
$_['column_imp_matched']          = 'Gevonden op';
$_['column_imp_crm_id']           = 'Product in het systeem';
$_['column_imp_message']          = 'Details';
$_['text_imp_preview']            = 'Zo komt het er in het systeem uit te zien';
$_['text_imp_none']               = 'Geen gegevens';
$_['error_imp_scope']             = 'Het toegangstoken heeft niet het recht "Producten van de website in het systeem importeren". Schakel dit in het systeem in: Instellingen → API-tokens.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = 'Veilige start';
$_['text_about_safe']            = '<ul><li>Na de installatie staat alles uit: bestellingen, winkelwagens en catalogusuitwisseling werken niet en op de website verandert niets.</li><li>Schakel de gewenste onderdelen in en klik boven aan de pagina op "Opslaan": alle tabbladen worden samen opgeslagen, zonder herladen.</li><li>"Niet in het systeem aanwezig" staat standaard op "Ongewijzigd laten": producten van de website worden niet uitgeschakeld of verwijderd.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'Producten van de website in het systeem importeren';
$_['text_about_import']          = '<ul><li>Draagt bestaande producten van de website over naar het systeem: namen, beschrijvingen, SEO, prijzen, voorraden, codes, fabrikanten, categorieën, afbeeldingen, kenmerken, opties en gerelateerde producten.</li><li>Producten worden in het systeem gezocht volgens regels (koppeling, SKU, model, EAN…): een tweede website met dezelfde producten wordt aan bestaande records gekoppeld, zonder dubbele.</li><li>De "Simulatie" toont het resultaat vooraf; een "Proefimport" van enkele producten draait u met één knop terug.</li><li>Rapport per product: wat is aangemaakt, gekoppeld, bijgewerkt of overgeslagen en waarom.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = 'Levering';
$_['text_about_delivery']        = '<ul><li>Bij het afrekenen bewaart de module een momentopname van de levering: velden van de bestelling, de sessie en het formulier, ook als de verzendmodule (ook een versleutelde) ze niet in de bestelling schrijft.</li><li>Ontleedregels bepalen de vervoerder, het type dienst, de plaats, het filiaal of de pakketautomaat. Voor Nova Poshta wordt de ref gezocht in de tabellen van de Nova Poshta-module van de website.</li><li>Regels zijn op elke bestelling te testen en bestaande bestellingen zijn opnieuw te ontleden.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'Verbinding met het systeem';
$_['button_check_connection']  = 'Verbinding controleren';
$_['help_check_connection']    = 'Controleert het systeemadres en het toegangstoken uit de velden hierboven (werkt vóór het opslaan): of het systeem antwoordt, het token accepteert en deze website toestaat.';
$_['text_check_ok']            = 'Verbonden: het systeem antwoordde in %s ms, het token is geaccepteerd. Bestelstatussen in het systeem: %s.';
$_['error_check_empty']        = 'Vul "Systeemadres" en "Toegangstoken voor het systeem" in.';
$_['error_check_domain']       = 'Het systeemadres moet beginnen met https:// (bijvoorbeeld https://demo.growthcontour.com).';
$_['error_check_network']      = 'Kan geen verbinding maken met %s: %s. Controleer het systeemadres en of de server van de website toegang heeft tot internet (firewall, SSL-certificaat).';
$_['error_check_auth']         = 'Het systeem heeft het verzoek geweigerd (HTTP %s): %s. Controleer het toegangstoken, de rechten ervan en of het adres van deze website bij de toegestane domeinen van het token staat.';
$_['error_check_404']          = 'Geen systeem gevonden op %s (HTTP 404). Controleer het adres: er mag geen pad aan het einde staan.';
$_['error_check_http']         = 'Het systeem gaf HTTP-fout %s: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = 'Eén bestelling';
$_['placeholder_send_order']   = 'Bestel-ID';
$_['button_send_order']        = 'Verzenden';
$_['help_send_order']          = 'Verzendt de bestelling van de website met dit ID naar het systeem: nieuw of opnieuw (na het oplossen van een fout). Er ontstaan geen dubbele.';
$_['text_send_order_ok']       = 'Bestelling nr. %s is verzonden en door het systeem geaccepteerd.';
$_['text_send_order_dup']      = 'Bestelling nr. %s staat al in het systeem: gegevens bijgewerkt, geen dubbele aangemaakt.';
$_['error_send_order_missing'] = 'Bestelling nr. %s is niet gevonden op de website.';
$_['error_send_order_push']    = 'De website kon de verzending niet starten (HTTP %s). Details: %s. HTTP 401 - het "Toegangstoken van het systeem voor de website" komt niet overeen; HTTP 0 - de server kan zichzelf niet bereiken (DNS, Cloudflare, firewall, SSL): stuur de details naar uw hostingprovider.';
$_['error_send_order_nolog']   = 'Bestelling nr. %s is niet verzonden: de module heeft geen contact gehad met het systeem. Bekijk hierboven de punten bij "Controle van het verzenden van bestellingen".';
$_['error_send_order_failed']  = 'Bestelling nr. %s is niet geaccepteerd (HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = 'Controle van het verzenden van bestellingen';
$_['diag_module_ok']       = 'De module is ingeschakeld.';
$_['diag_module_bad']      = 'De module is uitgeschakeld: schakel haar in op het tabblad "Instellingen" en klik op "Opslaan".';
$_['diag_orders_ok']       = 'Het verzenden van bestellingen is ingeschakeld.';
$_['diag_orders_bad']      = 'Het verzenden van bestellingen is uitgeschakeld: schakel het hierboven in en klik op "Opslaan".';
$_['diag_creds_ok']        = 'Het systeemadres en het toegangstoken voor het systeem zijn ingevuld.';
$_['diag_creds_bad']       = '"Systeemadres" of "Toegangstoken voor het systeem" ontbreekt (tabblad "Instellingen").';
$_['diag_events_ok']       = 'De bestelgebeurtenissen van OpenCart zijn geregistreerd en ingeschakeld.';
$_['diag_events_bad']      = 'OpenCart-gebeurtenissen ontbreken of zijn uitgeschakeld: %s. Zonder deze worden bestellingen niet verzonden. Klik op "Opslaan", dan herstelt de module ze.';
$_['diag_files_ok']        = 'De modulebestanden staan op de website en komen uit hetzelfde pakket.';
$_['diag_files_missing']   = 'Op de website ontbreken modulebestanden: %s. Upload ze uit het modulepakket.';
$_['diag_files_mismatch']  = 'De modulebestanden komen uit verschillende pakketten: de controller van de website (catalog/controller/extension/module/growthcontour.php) roept de momentopname van de levering aan, maar het model van de website (catalog/model/extension/module/growthcontour.php) heeft deze methode niet. Daardoor loopt het afrekenen vast bij het verzenden van de bestelling. Upload het model uit hetzelfde pakket.';
$_['diag_last_none']       = 'Er zijn nog geen bestellingen verzonden. Plaats een testbestelling op de website en klik op "Opslaan" of herlaad de pagina: het resultaat verschijnt hier.';
$_['diag_last_ok']         = 'Laatste verzending: %s, bestelling nr. %s - door het systeem geaccepteerd.';
$_['diag_last_bad']        = 'Laatste verzending: %s, bestelling nr. %s - fout: %s. Details op het tabblad "Logboek".';

// ─── Delivery ───
$_['tab_delivery']               = 'Levering';
$_['text_delivery_intro']        = 'Bij het afrekenen bewaart de module een momentopname van de levering: velden van de bestelling en gegevens van de sessie en het formulier die met de levering te maken hebben. Zo gaan er geen gegevens verloren, ook als de verzendmodule (ook een versleutelde) ze niet in de bestelling schrijft. Daarna wordt de momentopname volgens de regels hieronder ontleed: vervoerder, type dienst, plaats, filiaal of pakketautomaat met ref. Voor Nova Poshta wordt de ref automatisch gevonden in de tabellen van de Nova Poshta-module van de website: via een UUID in de momentopname of via het nummer "№123" en de plaats.';
$_['text_delivery_rules']        = 'Ontleedregels (JSON)';
$_['help_delivery_rules']        = 'Een array met regels; de eerste die bij de verzendcode (<code>shipping_code</code>) past, wordt toegepast.<br><code>match</code> - exacte code (<code>novaposhta.poshtomat</code>) of reguliere expressie (<code>/^novaposhta\\./</code>);<br><code>carrier</code> - vervoerder (<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - waar de waarden vandaan komen: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. Bron: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; met reguliere expressie - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1e groep); meerdere - gescheiden door <code>||</code> (de eerste niet-lege); vaste waarde - <code>=text</code>.<br><code>auto: false</code> - automatisch zoeken van de ref in de Nova Poshta-tabellen uitschakelen. De paden voor <code>session</code> / <code>post</code> ziet u met de knop "Momentopname" in de lijst hieronder.';
$_['help_delivery_save']         = 'De regels worden met de knop "Opslaan" boven aan de pagina samen met de andere instellingen opgeslagen.';
$_['entry_delivery_test']        = 'Testen op bestelling nr.';
$_['button_delivery_test']       = 'Testen';
$_['entry_delivery_reparse']     = 'Laatste opnieuw ontleden';
$_['button_delivery_reparse']    = 'Opnieuw ontleden';
$_['text_delivery_recent']       = 'Laatste bestellingen';
$_['text_delivery_all']          = 'Alle';
$_['text_delivery_st_ok']        = 'Volledig';
$_['text_delivery_st_partial']   = 'Gedeeltelijk';
$_['text_delivery_st_empty']     = 'Leeg';
$_['text_delivery_st_none']      = 'Geen bezorgdienst';
$_['text_delivery_empty_list']   = 'Geen gegevens';
$_['button_delivery_raw']        = 'Momentopname';
$_['column_delivery_method']     = 'Methode';
$_['column_delivery_status']     = 'Toestand';
$_['column_delivery_city']       = 'Plaats';
$_['column_delivery_point']      = 'Filiaal / adres';
$_['column_delivery_found']      = 'Gevonden op';
$_['text_delivery_saved']        = 'Regels opgeslagen. Klik op "Opnieuw ontleden" om ze op bestaande bestellingen toe te passen.';
$_['text_delivery_reparsed']     = 'Opnieuw ontlede bestellingen: %s';
$_['error_delivery_rules']       = 'Fout in de regels: %s';
$_['error_delivery_order']       = 'Bestelling niet gevonden.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'De importinstellingen worden met de knop "Opslaan" boven aan de pagina samen met de andere opgeslagen, en automatisch bij het starten van de import.';

// Orders queue
$_['diag_queue_bad'] = 'Geweigerde bestellingen: %d (%s). De reden staat in het logboek; verzend ze daarna opnieuw op nummer';
$_['diag_queue_wait'] = 'Bestellingen die op een nieuwe poging wachten: %d. Ze worden automatisch verzonden';
$_['diag_queue_ok'] = 'Er staan geen bestellingen in de wachtrij';
$_['text_sync_all_waiting'] = 'Bestellingen die het systeem nog niet heeft geaccepteerd: %d. De reden staat in het logboek. Ze blijven in de wachtrij en worden automatisch opnieuw verzonden.';

// Order state from the system
$_['entry_show_info'] = 'Aan de klant tonen in de bestelling';
$_['help_show_info'] = 'Het systeem verzendt de betaalstatus, trackingnummers en serienummers (IMEI) van de bestelling. De aangevinkte gegevens verschijnen op de bestelpagina in het klantaccount. In het beheer toont de bestelpagina altijd alles. Schakel in het systeem bij de instellingen van de integratie het verzenden van bestelwijzigingen naar de website in.';
$_['text_show_payment'] = 'Betaalstatus';
$_['text_show_shipments'] = 'Trackingnummer en pakketstatus';
$_['text_show_serials'] = 'Serienummers, IMEI';
