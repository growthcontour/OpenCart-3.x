<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = 'Rozszerzenia';
$_['text_success']         = 'Ustawienia Growth contour zostały zapisane.';
$_['text_edit']            = 'Ustawienia Growth contour';
$_['text_enabled']         = 'Włączone';
$_['text_disabled']        = 'Wyłączone';
$_['text_none']            = '--- Brak ---';
$_['text_ok']              = 'Gotowe';
$_['text_never']           = 'Nigdy';

// Tabs
$_['tab_settings']         = 'Ustawienia';
$_['tab_orders']           = 'Zamówienia';
$_['tab_cart']             = 'Porzucone koszyki';
$_['tab_catalog']          = 'Katalog';
$_['tab_support']          = 'Pomoc';
$_['tab_logs']             = 'Dziennik';

// Buttons
$_['button_copy']          = 'Kopiuj';
$_['button_regenerate']    = 'Wygeneruj nowy klucz';
$_['button_revoke_old']    = 'Zakończ zmianę klucza';
$_['button_sync_statuses'] = 'Pobierz statusy z systemu';
$_['button_sync_all']      = 'Wyślij wszystkie zamówienia do systemu';
$_['button_refresh_logs']  = 'Odśwież';
$_['button_clear_logs']    = 'Wyczyść dziennik';
$_['button_cancel_sync']   = 'Anuluj';

// ─── Settings ───
$_['entry_status']             = 'Moduł';
$_['entry_domain']             = 'Adres systemu';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'Adres Twojego systemu Growth contour, np. https://demo.growthcontour.com';
$_['entry_token']              = 'Token dostępu do systemu';
$_['help_token']               = 'Token wydany przez Growth contour dla tego sklepu (Ustawienia → Tokeny API). Moduł używa go do wysyłania zamówień i koszyków oraz do uruchamiania synchronizacji katalogu. Do jej uruchomienia token musi mieć uprawnienie "Czytać dane".';
$_['entry_integration']        = 'ID integracji';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'ID integracji tego sklepu w Growth contour (Ustawienia → Integracje).';
$_['entry_inbound_token']      = 'Token dostępu systemu do strony';
$_['help_inbound_token']       = 'Z tym tokenem Growth contour łączy się z Twoją stroną i przekazuje zmiany statusów oraz dane katalogu. Skopiuj go do ustawień integracji w Growth contour (pole tokenu strony). Jest tworzony automatycznie podczas instalacji modułu.';
$_['text_rotation_active']     = 'Trwa zmiana klucza: stary klucz jest jeszcze przyjmowany. Gdy nowy klucz zostanie wpisany w systemie, kliknij "Zakończ zmianę klucza".';
$_['text_confirm_regenerate']  = 'Wygenerować nowy klucz? Stary będzie działał, dopóki nie zakończysz zmiany, ale nowy trzeba wpisać w Growth contour.';
$_['text_token_regenerated']   = 'Wygenerowano nowy klucz. Wpisz go w ustawieniach integracji w Growth contour.';
$_['text_confirm_revoke_old']  = 'Unieważnić stary klucz? Potem przyjmowany będzie tylko nowy.';
$_['text_old_revoked']         = 'Stary klucz został unieważniony. Zmiana klucza zakończona.';

// ─── Orders ───
$_['entry_send_status']     = 'Wysyłaj zamówienia do systemu';
$_['help_send_status']      = 'Każde nowe zamówienie i każda zmiana jego statusu na stronie są od razu wysyłane do Growth contour.';
$_['entry_sync_all']        = 'Istniejące zamówienia';
$_['help_sync_all']         = 'Wysyła do systemu partiami wszystkie istniejące zamówienia strony. Ponowne wysłanie nie tworzy duplikatów.';
$_['text_confirm_sync_all'] = 'Wysłać wszystkie zamówienia do Growth contour? Przy dużej bazie może to chwilę potrwać.';
$_['text_sync_all_done']    = 'Gotowe. Wszystkie zamówienia zostały wysłane.';
$_['entry_status_map']      = 'Statusy: strona → system';
$_['help_status_map']       = 'Kliknij "Pobierz statusy z systemu", a potem wybierz dla każdego statusu strony odpowiedni status systemu.';
$_['text_pull_success']     = 'Pobrane statusy: %s.';
$_['entry_status_map_in']   = 'Statusy: system → strona';
$_['help_status_map_in']    = 'Gdy status zamówienia zmienia się w Growth contour, na stronie ustawiany jest odpowiedni status z tej tabeli.';
$_['entry_paid_statuses']   = 'Statusy opłacenia';
$_['help_paid_statuses']    = 'Wybierz statusy strony, które oznaczają, że zamówienie jest opłacone. Stan płatności jest wysyłany do systemu.';
$_['column_oc_status']      = 'Status na stronie';
$_['column_crm_status']     = 'Status w systemie';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'Wysyłaj porzucone koszyki';
$_['help_cart_enabled']          = 'Porzucone koszyki są wysyłane do Growth contour według harmonogramu, aby przypomnieć o nich klientom.';
$_['entry_cart_threshold']       = 'Uznaj koszyk za porzucony po (min)';
$_['help_cart_threshold']        = 'Ile minut bez aktywności musi minąć, aby koszyk został uznany za porzucony.';
$_['entry_cart_max_age']         = 'Maksymalny wiek koszyka (godziny)';
$_['help_cart_max_age']          = 'Starsze koszyki nie są wysyłane.';
$_['entry_cart_min_amount']      = 'Minimalna kwota koszyka';
$_['help_cart_min_amount']       = 'Koszyki o niższej kwocie nie są wysyłane.';
$_['entry_cart_batch']           = 'Koszyków na jedno uruchomienie';
$_['help_cart_batch']            = 'Ile koszyków przetworzyć podczas jednego uruchomienia harmonogramu (1-200).';
$_['entry_cart_guests']          = 'Koszyki gości';
$_['help_cart_guests']           = 'Wysyłaj koszyki klientów bez konta, jeśli podali dane kontaktowe.';
$_['entry_cart_require_contact'] = 'Tylko z danymi kontaktowymi';
$_['help_cart_require_contact']  = 'Wysyłaj tylko koszyki zawierające e-mail lub telefon.';
$_['entry_cart_require_consent'] = 'Tylko ze zgodą marketingową';
$_['help_cart_require_consent']  = 'Wysyłaj tylko koszyki klientów, którzy zgodzili się otrzymywać wiadomości.';
$_['entry_cart_cron']            = 'Adres harmonogramu';
$_['help_cart_cron']             = 'Dodaj wywołanie tego adresu do harmonogramu hostingu (cron) z tokenem dostępu systemu do strony. Poniższy przykład uruchamia się co 10 minut.';
$_['stat_total']                 = 'Razem';
$_['stat_open']                  = 'Aktywne';
$_['stat_sent']                  = 'Wysłane';
$_['stat_recovered']             = 'Odzyskane';
$_['stat_expired']               = 'Wygasłe';
$_['stat_recovery_rate']         = 'Wskaźnik odzyskania';

// ─── Catalog ───
$_['tab_cat_products']             = 'Produkty';
$_['tab_cat_categories']           = 'Kategorie';
$_['tab_cat_attributes']           = 'Atrybuty';
$_['tab_cat_reviews']              = 'Opinie';
$_['tab_cat_customers']            = 'Klienci';

$_['button_sync_catalog_all']      = 'Synchronizuj wszystko';
$_['button_sync_products']         = 'Synchronizuj produkty';
$_['button_sync_categories']       = 'Synchronizuj kategorie';
$_['button_sync_attributes']       = 'Synchronizuj atrybuty';
$_['button_sync_reviews']          = 'Synchronizuj opinie';
$_['button_sync_customers']        = 'Synchronizuj klientów';

$_['entry_sync_enabled']           = 'Synchronizacja';
$_['entry_sync_match']             = 'Dopasowanie';
$_['entry_sync_create']            = 'Twórz nowe';
$_['entry_sync_update']            = 'Aktualizuj istniejące';
$_['entry_sync_missing']           = 'Nieobecne w systemie';
$_['entry_sync_sku']               = 'Pole SKU na stronie';
$_['entry_sync_fields']            = 'Pola aktualizowane w istniejących produktach';
$_['entry_sync_moderation']        = 'Moderacja z systemu';
$_['entry_sync_auto']              = 'Automatycznie';
$_['entry_sync_manual']             = 'Ręcznie';
$_['entry_sync_batch']              = 'Wielkość partii';
$_['entry_sync_cron']               = 'Harmonogram katalogu';

$_['help_sync_products']           = 'System przekazuje pełne dane produktu: nazwy i opisy we wszystkich językach, adresy SEO, cenę, stan magazynowy, SKU, EAN, wagę, markę, kategorie, opcje, atrybuty i wszystkie zdjęcia.';
$_['help_sync_categories']         = 'System przekazuje drzewo kategorii: nazwy, nagłówki H1, opisy, metatagi, adresy SEO, zdjęcia, status, kolejność i widoczność w menu.';
$_['help_sync_attributes']         = 'System przekazuje grupy i nazwy atrybutów. Wartości atrybutów są przekazywane razem z produktami.';
$_['help_sync_reviews']            = 'Najpierw system pobiera ze strony nowe opinie, a potem wysyła opinie wybrane w nim dla tej strony (o zaplanowanej porze), bez duplikatów. Opinia wycofana w systemie jest usuwana ze strony. Włącz "Twórz nowe", aby opinie z systemu pojawiały się na stronie.';
$_['help_sync_customers']          = 'System przekazuje imiona i nazwiska, e-maile, telefony, zgodę marketingową i adresy klientów. Hasła nie są przekazywane; klient może się zalogować przez "Nie pamiętam hasła".';
$_['help_sync_reviews_moderation'] = 'Zatwierdzenie, odrzucenie lub usunięcie opinii w systemie włącza lub wyłącza ją na stronie.';
$_['help_sync_sku']                = 'Pole produktu na stronie, w którym zapisane jest SKU. Jeśli jest puste, używane jest inne pole.';
$_['help_sync_fields']             = 'Dotyczy tylko istniejących produktów. Dla nowych produktów i przy "Pełnym nadpisaniu" zawsze zapisywane są wszystkie dane.';
$_['help_sync_match']              = 'Jak znaleźć na stronie rekord odpowiadający rekordowi systemu. "Po ID systemu" oznacza, że ID na stronie musi być takie samo jak w systemie.';
$_['help_sync_missing']            = 'Co zrobić z rekordami, które wcześniej przyszły z systemu, ale już ich w nim nie ma. Wykonywane tylko po pełnej synchronizacji bez błędów.';
$_['help_sync_batch']              = 'Ile rekordów system przekazuje w jednym żądaniu (10-500). Mniejsza wartość dla słabszego hostingu, większa dla szybszej synchronizacji.';
$_['help_sync_manual']             = 'Uruchamia synchronizację z zapisanymi ustawieniami. Po zmianach najpierw kliknij "Zapisz".';
$_['help_sync_cron']               = 'Automatyczna synchronizacja działa tylko wtedy, gdy to polecenie jest dodane do harmonogramu hostingu (cron) i uruchamia się co 5 minut. Interwał każdej sekcji ustawia się w jej ustawieniach.';

$_['text_match_map']               = 'Tylko zapisane powiązania';
$_['text_match_sku']               = 'Po SKU (powiąż z istniejącymi rekordami strony)';
$_['text_match_name']              = 'Po nazwie (powiąż z istniejącymi rekordami strony)';
$_['text_match_email']             = 'Po e-mailu (powiąż z istniejącymi rekordami strony)';
$_['text_match_id']                = 'Po ID systemu (ID strony = ID systemu; istniejące rekordy z tym ID są nadpisywane)';
$_['text_missing_disable']         = 'Wyłącz na stronie';
$_['text_missing_delete']          = 'Usuń ze strony';
$_['text_missing_keep']            = 'Nie zmieniaj';
$_['text_missing_out_of_stock']    = 'Brak w magazynie (ilość 0, produkt zostaje na stronie)';
$_['text_sku_model']               = 'Model (model)';
$_['text_sku_sku']                 = 'SKU (sku)';

$_['text_field_price']             = 'Cena';
$_['text_field_quantity']          = 'Stan magazynowy';
$_['text_field_status']            = 'Status (włączony/wyłączony)';
$_['text_field_content']            = 'Nazwa, opisy, SEO, zdjęcia, marka';
$_['text_field_categories']         = 'Kategorie produktu';
$_['text_field_options']            = 'Opcje produktu (rozmiar, kolor itp.)';
$_['text_field_attributes']        = 'Atrybuty produktu';

$_['text_opt_force']               = 'Pełne nadpisanie';
$_['text_opt_resume']              = 'Wznów przerwane zadanie';
$_['text_opt_wipe']                = 'Usuń wszystkie dane strony przed wczytaniem';
$_['text_wipe_prompt']             = 'UWAGA! Wszystkie dane tej sekcji na stronie zostaną trwale usunięte. Aby potwierdzić, wpisz DELETE:';
$_['text_confirm_sync_catalog_all']= 'Uruchomić synchronizację kategorii, atrybutów, produktów, opinii i klientów?';

$_['text_auto_off']                = 'Wyłączone';
$_['text_auto_15']                 = 'Co 15 minut';
$_['text_auto_60']                 = 'Co godzinę';
$_['text_auto_360']                = 'Co 6 godzin';
$_['text_auto_1440']               = 'Raz na dobę';

$_['text_run_started']             = 'uruchomiono';
$_['text_run_busy']                = 'już trwa';
$_['text_run_not_supported']       = 'system tego nie obsługuje';

$_['column_entity']                = 'Dane';
$_['column_in_shop']               = 'Na stronie';
$_['column_status']                = 'Status';
$_['column_progress']              = 'Postęp';
$_['column_counters']              = 'Wyniki';
$_['column_speed']                 = 'Szybkość / pozostały czas';

$_['text_job_queued']              = 'w kolejce';
$_['text_job_running']             = 'w toku';
$_['text_job_done']                = 'zakończone';
$_['text_job_cancelled']           = 'anulowane';
$_['text_job_error']               = 'błąd';
$_['text_job_stalled']             = 'zatrzymane (wznów)';
$_['text_job_not_started']         = 'Synchronizacja się nie rozpoczęła: system nie mógł rozpocząć wymiany ze stroną. Sprawdź, czy sekcja jest włączona, a jej ustawienia zapisane.';

$_['text_cnt_created']             = 'utworzone';
$_['text_cnt_updated']             = 'zaktualizowane';
$_['text_cnt_unchanged']           = 'bez zmian';
$_['text_cnt_skipped']             = 'pominięte';
$_['text_cnt_errors']              = 'błędy';
$_['text_cnt_pruned']              = 'usunięte nieobecne';
$_['text_per_sec']                 = 'rek./s';
$_['text_unit_h']                  = 'godz.';
$_['text_unit_m']                  = 'min';
$_['text_unit_s']                  = 's';

// ─── Logs ───
$_['text_no_logs']         = 'W dzienniku nie ma jeszcze wpisów.';
$_['text_clear_success']   = 'Dziennik wyczyszczony.';
$_['text_confirm_clear']   = 'Wyczyścić cały dziennik?';
$_['column_time']          = 'Czas';
$_['column_event']         = 'Zdarzenie';
$_['column_order']         = 'Zamówienie';
$_['column_http']          = 'HTTP';
$_['column_result']        = 'Wynik';
$_['column_message']       = 'Komunikat';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = 'DUPLIKAT';
$_['text_log_fail']        = 'BŁĄD';

// ─── Support: Module Description ───
$_['text_about_title']   = 'Growth contour dla OpenCart 3';
$_['text_about_intro']   = 'Moduł łączy Twój sklep internetowy z systemem Growth contour. Zamówienia, płatności i porzucone koszyki są automatycznie wysyłane do systemu, a katalog, opinie i klienci trafiają z systemu na stronę. System jest głównym źródłem danych, a strona otrzymuje z niego aktualne informacje.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = 'Zamówienia';
$_['text_about_orders']        = '<ul><li>Każde nowe zamówienie jest od razu wysyłane do systemu: klient, dane kontaktowe, adres, dostawa, płatność, produkty z opcjami, rabaty, komentarze i znaczniki UTM.</li><li>Ponowne wysłanie zamówienia nie tworzy duplikatów.</li><li>Istniejące zamówienia wysyła się partiami jednym przyciskiem.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = 'Dwustronna synchronizacja statusów';
$_['text_about_statuses']        = '<ul><li>Statusy strony są przypisane do statusów systemu.</li><li>Zmiany statusów na stronie są wysyłane do systemu, a zmiany w systemie na stronę.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = 'Płatności';
$_['text_about_payments']        = '<ul><li>Wybrane statusy oznaczają "opłacone", więc system od razu wie, że zamówienie zostało opłacone.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'Porzucone koszyki';
$_['text_about_cart']        = '<ul><li>Moduł zapamiętuje koszyki i dane kontaktowe podane podczas składania zamówienia.</li><li>Porzucone koszyki są wysyłane do systemu w celu przypomnień. Można ustawić czas bez aktywności, minimalną kwotę, koszyki gości oraz wymóg danych kontaktowych lub zgody.</li><li>Link z przypomnienia przywraca koszyk na stronie. Po złożeniu zamówienia koszyk jest automatycznie oznaczany jako odzyskany.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'Katalog: system → strona';
$_['text_about_catalog']        = '<ul><li><b>Kategorie</b> - drzewo, nazwy, nagłówki H1, opisy, metatagi, adresy SEO, zdjęcia, status, kolejność i menu.</li><li><b>Produkty</b> - nazwy i opisy we wszystkich językach, adresy SEO, cena, stan magazynowy, SKU, EAN, waga, marka, kategorie i wszystkie zdjęcia.</li><li><b>Opcje</b> - typ, wartość, cena, ilość, waga i punkty; narzuty procentowe są przeliczane na kwoty.</li><li><b>Atrybuty</b> - grupy, nazwy i wartości produktów w każdym języku: listy, liczby z jednostkami, daty i tekst.</li><li><b>Opinie</b> - pojawiają się na stronie bez duplikatów; moderacja w systemie włącza je lub wyłącza.</li><li><b>Klienci</b> - imię i nazwisko, e-mail, telefon, zgoda marketingowa i adresy z krajem i regionem. ID klienta na stronie wraca do systemu.</li><li>Dla ocStore wypełniane są nagłówki H1 i główna kategoria produktu.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = 'Tryby synchronizacji';
$_['text_about_modes']        = '<ul><li><b>Dopasowanie</b>: po ID systemu (ID strony = ID systemu), SKU, nazwie, e-mailu lub tylko po zapisanych powiązaniach.</li><li><b>Twórz nowe</b> i <b>Aktualizuj istniejące</b> ustawia się osobno dla każdej sekcji.</li><li><b>Nieobecne w systemie</b> - wyłącz, usuń lub nie zmieniaj.</li><li><b>Pełne nadpisanie</b> - zapisz wszystkie dane, nawet jeśli się nie zmieniły.</li><li><b>Usuń wszystkie dane strony przed wczytaniem</b> - usuń dane demonstracyjne przed pierwszym wczytaniem.</li><li>Przekazywane są tylko zmienione rekordy, dlatego kolejne synchronizacje trwają sekundy.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = 'Postęp, anulowanie i wznawianie';
$_['text_about_progress']        = '<ul><li>Synchronizacja przebiega partiami i nadaje się do milionów produktów.</li><li>Tabela pokazuje postęp, utworzone, zaktualizowane i pominięte rekordy, błędy, szybkość i szacowany pozostały czas.</li><li>Synchronizację można anulować i wznowić od tego samego miejsca.</li><li>Przerwane partie są powtarzane automatycznie.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = 'Automatyczny harmonogram';
$_['text_about_auto']        = '<ul><li>Każda sekcja ma własny interwał: 15 minut, godzina, sześć godzin lub doba.</li><li>Działa przez harmonogram hostingu.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'Bezpieczeństwo';
$_['text_about_security']        = '<ul><li>Wymiana jest chroniona w obu kierunkach tokenami dostępu i cyfrowym podpisem żądań z ochroną przed powtórzeniem.</li><li>Token można zmienić bez przerwy w działaniu: stary jest ważny, dopóki nie zakończysz zmiany.</li><li>Zdjęcia są pobierane tylko z adresu Twojego systemu.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'Dziennik';
$_['text_about_logs']        = '<ul><li>Każde wysłanie zamówienia jest zapisywane w dzienniku wraz z wynikiem i treścią błędu.</li></ul>';

$_['text_start_title']  = 'Szybki start';
$_['text_start_steps']  = '<ol><li>W Growth contour utwórz integrację dla platformy OpenCart i podaj adres strony.</li><li>Skopiuj z modułu "Token dostępu systemu do strony" i wklej go w ustawieniach integracji w Growth contour.</li><li>W systemie utwórz token dla tej integracji i wklej go w polu modułu "Token dostępu do systemu". Podaj adres systemu i ID integracji.</li><li>Na karcie "Zamówienia" włącz wysyłanie zamówień i przypisz statusy.</li><li>Na karcie "Katalog" włącz potrzebne sekcje, wybierz tryby synchronizacji i kliknij "Synchronizuj wszystko".</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'Kontakt';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'Zlecenia i współpraca';
$_['text_contact_sales_text']      = 'Konfiguracja, programowanie, partnerstwo i pytania ogólne.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'Pomoc';
$_['text_contact_support_text']    = 'Pytania o korzystanie z systemu i jego konfigurację.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = 'Zgłoś błąd';
$_['text_contact_bugs_text']       = 'Coś nie działa? Napisz bezpośrednio do naszych programistów.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'Bezpieczeństwo';
$_['text_contact_security_text']   = 'Znalazłeś lukę w zabezpieczeniach? Zgłoś ją nam poufnie, zanim ujawnisz ją publicznie.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'Nie masz uprawnień do zmiany ustawień Growth contour.';
$_['error_credentials']    = 'Najpierw wypełnij "Adres systemu" i "Token dostępu do systemu" na karcie "Ustawienia" i zapisz zmiany.';
$_['error_pull']           = 'Nie udało się pobrać statusów (HTTP %s): %s';
$_['error_wipe_confirm']   = 'Usunięcie nie zostało potwierdzone.';
$_['error_connection']     = 'Nie można połączyć się z serwerem.';
$_['error_generic']        = 'Błąd.';

// ─── Import to System ───
$_['tab_import']                 = 'Import do systemu';
$_['text_imp_intro']             = 'Import produktów tej strony do Growth contour. Zacznij od "Symulacji": pokaże dokładnie, co i jak zostanie przekazane. Potem wykonaj import "Próbny" kilku produktów (można go całkowicie cofnąć), a dopiero później uruchom "Pełny".';
$_['text_imp_settings']          = 'Co i jak importować';
$_['entry_imp_mode']             = 'Tryb';
$_['text_imp_mode_dry']          = 'Symulacja';
$_['text_imp_mode_trial']        = 'Próbny (N produktów)';
$_['text_imp_mode_full']         = 'Pełny';
$_['help_imp_mode']              = 'Symulacja niczego nie zapisuje: dopasowuje produkty, sprawdza je według wszystkich reguł i pokazuje wynik. Import próbny naprawdę przenosi podaną liczbę produktów, a po sprawdzeniu można go cofnąć jednym przyciskiem.';
$_['entry_imp_limit']            = 'Liczba / ID';
$_['placeholder_imp_ids']        = 'ID produktów strony oddzielone przecinkami (opcjonalnie)';
$_['help_imp_limit']             = 'Ile produktów przetworzyć (0 = wszystkie). Jeśli podano ID, przetwarzane są tylko te produkty strony.';
$_['entry_imp_match']            = 'Jak szukać produktu w systemie';
$_['column_imp_site_field']      = 'Pole strony';
$_['column_imp_crm_field']       = 'Pole systemu';
$_['button_imp_add_rule']        = 'Dodaj regułę';
$_['text_imp_rule_link']         = 'Istniejące powiązanie';
$_['help_imp_match']             = 'Reguły są sprawdzane od góry do dołu. Stosowana jest pierwsza, która znajdzie dokładnie jeden produkt. Jeśli znaleziono kilka, wiersz jest oznaczany jako błąd, a produkt nie jest zmieniany. Dzięki temu druga strona z tymi samymi produktami zostanie powiązana z istniejącymi rekordami zamiast tworzyć duplikaty.';
$_['error_imp_rules']            = 'Dodaj co najmniej jedną regułę wyszukiwania.';
$_['entry_imp_new']              = 'Nie znaleziono w systemie';
$_['text_imp_new_create']        = 'Twórz nowe produkty';
$_['text_imp_new_skip']          = 'Pomiń';
$_['text_imp_status_draft']      = 'Status: szkic';
$_['text_imp_status_active']     = 'Status: aktywny';
$_['text_imp_status_site']       = 'Status: jak na stronie';
$_['text_imp_sku_sku']           = 'SKU systemu = SKU strony';
$_['text_imp_sku_model']         = 'SKU systemu = model strony';
$_['text_imp_sku_none']          = 'SKU: według ustawień systemu';
$_['entry_imp_match_found']      = 'Znaleziono w systemie';
$_['text_imp_match_link']        = 'Tylko powiąż';
$_['text_imp_match_update']      = 'Powiąż i zaktualizuj';
$_['text_imp_upd_price']         = 'cena';
$_['text_imp_upd_stock']         = 'stan magazynowy';
$_['text_imp_upd_status']        = 'status';
$_['text_imp_upd_content']       = 'Zawartość produktu:';
$_['text_imp_upd_names']         = 'nazwy, opisy, SEO';
$_['text_imp_upd_codes']         = 'kody (model, EAN itp.)';
$_['text_imp_upd_brand']         = 'producent';
$_['text_imp_upd_categories']    = 'kategorie';
$_['text_imp_upd_images']        = 'zdjęcia';
$_['text_imp_upd_attributes']    = 'atrybuty';
$_['text_imp_upd_options']       = 'opcje';
$_['text_imp_content_fill']      = 'Wypełnij tylko puste pola';
$_['text_imp_content_overwrite'] = 'Zastąp danymi strony (kategorie są dodawane)';
$_['entry_imp_content']          = 'Słowniki i zdjęcia';
$_['text_imp_cat_path']          = 'Kategorie: znajdź po ścieżce lub utwórz';
$_['text_imp_cat_match']         = 'Kategorie: znajdź tylko istniejące';
$_['text_imp_cat_none']          = 'Kategorie: nie importuj';
$_['text_imp_brand_create']      = 'Producenci: znajdź lub utwórz';
$_['text_imp_brand_match']       = 'Producenci: znajdź tylko istniejących';
$_['text_imp_brand_none']        = 'Producenci: nie importuj';
$_['text_imp_images']            = 'Pobieraj zdjęcia';
$_['text_imp_link_site']         = 'Zapisz powiązania na stronie';
$_['entry_imp_dict']             = 'Atrybuty i opcje';
$_['text_imp_attr_create']       = 'Atrybuty: znajdź po nazwie lub utwórz';
$_['text_imp_attr_match']        = 'Atrybuty: znajdź tylko istniejące';
$_['text_imp_attr_none']         = 'Atrybuty: nie importuj';
$_['text_imp_opt_create']        = 'Opcje: znajdź po nazwie lub utwórz';
$_['text_imp_opt_match']         = 'Opcje: znajdź tylko istniejące';
$_['text_imp_opt_none']          = 'Opcje: nie importuj';
$_['text_imp_related']           = 'Produkty powiązane';
$_['entry_imp_warehouse']        = 'Magazyn dla stanów';
$_['text_imp_no_warehouse']      = '- Nie importuj stanów -';
$_['entry_imp_langs']            = 'Języki';
$_['entry_imp_groups']           = 'Grupy klientów';
$_['help_imp_groups']            = 'Dla promocji, rabatów ilościowych i punktów lojalnościowych. * oznacza domyślną grupę strony (zwykle "Wszyscy klienci").';
$_['text_imp_auto']              = 'Automatycznie';
$_['text_imp_group_all']         = 'Wszyscy klienci';
$_['text_imp_group_skip']        = '- Nie importuj -';
$_['button_imp_start']           = 'Uruchom';
$_['button_imp_save']            = 'Zapisz ustawienia';
$_['text_imp_saved']             = 'Ustawienia importu zostały zapisane.';
$_['text_imp_started']           = 'Uruchomiono, zadanie nr %s';
$_['text_imp_confirm_full']      = 'Uruchomić pełny import wszystkich produktów strony do systemu?';
$_['text_imp_confirm_rollback']  = 'Cofnąć to zadanie? Utworzone produkty trafią do kosza, zmienione ceny, stany i statusy zostaną przywrócone, a nowe powiązania oraz puste kategorie i producenci utworzeni podczas importu zostaną usunięci.';
$_['text_imp_progress']          = 'Postęp i historia';
$_['button_imp_cancel']           = 'Zatrzymaj';
$_['button_imp_resume']           = 'Wznów';
$_['button_imp_rollback']         = 'Cofnij';
$_['button_imp_report']           = 'Raport';
$_['button_imp_refresh']          = 'Odśwież';
$_['column_imp_mode']             = 'Tryb';
$_['column_imp_status']           = 'Status';
$_['column_imp_processed']        = 'Przetworzone';
$_['column_imp_result']           = 'Wynik';
$_['column_imp_date']             = 'Utworzono';
$_['text_imp_st_queued']          = 'w kolejce';
$_['text_imp_st_running']         = 'w toku';
$_['text_imp_st_done']             = 'zakończone';
$_['text_imp_st_failed']           = 'nieudane';
$_['text_imp_st_cancelled']        = 'zatrzymane';
$_['text_imp_st_interrupted']      = 'przerwane';
$_['text_imp_st_rolling_back']     = 'cofanie…';
$_['text_imp_st_rolled_back']      = 'cofnięte';
$_['text_imp_cnt_created']         = 'utworzone';
$_['text_imp_cnt_linked']          = 'powiązane';
$_['text_imp_cnt_updated']         = 'zaktualizowane';
$_['text_imp_cnt_skipped']         = 'pominięte';
$_['text_imp_cnt_errors']          = 'błędy';
$_['text_imp_cnt_warnings']        = 'z ostrzeżeniami';
$_['text_imp_report']              = 'Raport produktów';
$_['text_imp_all']                 = 'Wszystkie';
$_['text_imp_act_create']          = 'Nowy';
$_['text_imp_act_link']            = 'Powiązanie';
$_['text_imp_act_update']          = 'Aktualizacja';
$_['text_imp_act_skip']            = 'Pomiń';
$_['text_imp_act_error']           = 'Błąd';
$_['text_imp_warnings']            = 'Ostrzeżenia';
$_['placeholder_imp_search']      = 'ID, SKU lub nazwa';
$_['column_imp_site_id']          = 'ID na stronie';
$_['column_imp_sku']              = 'SKU';
$_['column_imp_name']             = 'Nazwa';
$_['column_imp_action']           = 'Działanie';
$_['column_imp_matched']          = 'Znaleziono po';
$_['column_imp_crm_id']           = 'Produkt w systemie';
$_['column_imp_message']          = 'Szczegóły';
$_['text_imp_preview']            = 'Jak to będzie wyglądać w systemie';
$_['text_imp_none']               = 'Brak danych';
$_['error_imp_scope']             = 'Token dostępu nie ma uprawnienia "Importować produkty ze strony do systemu". Włącz je w systemie: Ustawienia → Tokeny API.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = 'Bezpieczny start';
$_['text_about_safe']            = '<ul><li>Po instalacji wszystko jest wyłączone: zamówienia, koszyki i wymiana katalogu nie działają, a na stronie nic się nie zmienia.</li><li>Włącz potrzebne sekcje i kliknij "Zapisz" u góry strony: wszystkie karty zapisują się razem, bez przeładowania.</li><li>"Nieobecne w systemie" ma domyślnie wartość "Nie zmieniaj": produkty strony nie są wyłączane ani usuwane.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'Import produktów strony do systemu';
$_['text_about_import']          = '<ul><li>Przenosi istniejące produkty strony do systemu: nazwy, opisy, SEO, ceny, stany, kody, producentów, kategorie, zdjęcia, atrybuty, opcje i produkty powiązane.</li><li>Produkty są wyszukiwane w systemie według reguł (powiązanie, SKU, model, EAN…): druga strona z tymi samymi produktami zostaje powiązana z istniejącymi rekordami, bez duplikatów.</li><li>"Symulacja" pokazuje wynik z góry; import "Próbny" kilku produktów można cofnąć jednym przyciskiem.</li><li>Raport dla każdego produktu: co utworzono, powiązano, zaktualizowano lub pominięto i dlaczego.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = 'Dostawa';
$_['text_about_delivery']        = '<ul><li>Podczas składania zamówienia moduł zapisuje migawkę dostawy: pola zamówienia, sesji i formularza, nawet jeśli moduł dostawy (także zaszyfrowany) nie zapisuje ich w zamówieniu.</li><li>Reguły analizy określają przewoźnika, typ usługi, miasto, oddział lub automat paczkowy. Dla Nova Poshta ref jest wyszukiwany w tabelach modułu Nova Poshta na stronie.</li><li>Reguły można sprawdzić na dowolnym zamówieniu, a istniejące zamówienia przeanalizować ponownie.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'Połączenie z systemem';
$_['button_check_connection']  = 'Sprawdź połączenie';
$_['help_check_connection']    = 'Sprawdza adres systemu i token dostępu z pól powyżej (działa przed zapisaniem): czy system odpowiada, czy przyjmuje token i czy ta strona jest dozwolona.';
$_['text_check_ok']            = 'Połączono: system odpowiedział w %s ms, token został przyjęty. Statusy zamówień w systemie: %s.';
$_['error_check_empty']        = 'Wypełnij "Adres systemu" i "Token dostępu do systemu".';
$_['error_check_domain']       = 'Adres systemu musi zaczynać się od https:// (np. https://demo.growthcontour.com).';
$_['error_check_network']      = 'Nie można połączyć się z %s: %s. Sprawdź adres systemu i czy serwer strony ma dostęp do internetu (zapora, certyfikat SSL).';
$_['error_check_auth']         = 'System odrzucił żądanie (HTTP %s): %s. Sprawdź token dostępu, jego uprawnienia i czy adres tej strony jest wśród dozwolonych domen tokenu.';
$_['error_check_404']          = 'Pod adresem %s nie znaleziono systemu (HTTP 404). Sprawdź adres: na końcu nie może być ścieżki.';
$_['error_check_http']         = 'System zwrócił błąd HTTP %s: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = 'Pojedyncze zamówienie';
$_['placeholder_send_order']   = 'ID zamówienia';
$_['button_send_order']        = 'Wyślij';
$_['help_send_order']          = 'Wysyła do systemu zamówienie strony o tym ID: nowe lub ponownie (po poprawieniu błędu). Duplikaty nie powstają.';
$_['text_send_order_ok']       = 'Zamówienie nr %s zostało wysłane i przyjęte przez system.';
$_['text_send_order_dup']      = 'Zamówienie nr %s już jest w systemie: dane zaktualizowano, duplikat nie powstał.';
$_['error_send_order_missing'] = 'Nie znaleziono na stronie zamówienia nr %s.';
$_['error_send_order_push']    = 'Strona nie mogła rozpocząć wysyłania (HTTP %s). Szczegóły: %s. HTTP 401 - nie zgadza się "Token dostępu systemu do strony"; HTTP 0 - serwer nie może połączyć się sam ze sobą (DNS, Cloudflare, zapora, SSL): prześlij szczegóły dostawcy hostingu.';
$_['error_send_order_nolog']   = 'Zamówienie nr %s nie zostało wysłane: moduł nie połączył się z systemem. Sprawdź powyżej punkty "Kontrola wysyłania zamówień".';
$_['error_send_order_failed']  = 'Zamówienie nr %s nie zostało przyjęte (HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = 'Kontrola wysyłania zamówień';
$_['diag_module_ok']       = 'Moduł jest włączony.';
$_['diag_module_bad']      = 'Moduł jest wyłączony: włącz go na karcie "Ustawienia" i kliknij "Zapisz".';
$_['diag_orders_ok']       = 'Wysyłanie zamówień jest włączone.';
$_['diag_orders_bad']      = 'Wysyłanie zamówień jest wyłączone: włącz je powyżej i kliknij "Zapisz".';
$_['diag_creds_ok']        = 'Adres systemu i token dostępu do systemu są podane.';
$_['diag_creds_bad']       = 'Brakuje "Adresu systemu" lub "Tokenu dostępu do systemu" (karta "Ustawienia").';
$_['diag_events_ok']       = 'Zdarzenia zamówień OpenCart są zarejestrowane i włączone.';
$_['diag_events_bad']      = 'Brakuje zdarzeń OpenCart lub są wyłączone: %s. Bez nich zamówienia nie są wysyłane. Kliknij "Zapisz", a moduł je przywróci.';
$_['diag_files_ok']        = 'Pliki modułu są na stronie i pochodzą z tego samego pakietu.';
$_['diag_files_missing']   = 'Na stronie brakuje plików modułu: %s. Wgraj je z pakietu modułu.';
$_['diag_files_mismatch']  = 'Pliki modułu pochodzą z różnych pakietów: kontroler strony (catalog/controller/extension/module/growthcontour.php) wywołuje migawkę dostawy, ale model strony (catalog/model/extension/module/growthcontour.php) nie ma tej metody. Przez to składanie zamówienia przerywa się podczas wysyłania. Wgraj model z tego samego pakietu.';
$_['diag_last_none']       = 'Nie wysłano jeszcze żadnego zamówienia. Złóż na stronie zamówienie testowe i kliknij "Zapisz" lub odśwież stronę: wynik pojawi się tutaj.';
$_['diag_last_ok']         = 'Ostatnie wysłanie: %s, zamówienie nr %s - przyjęte przez system.';
$_['diag_last_bad']        = 'Ostatnie wysłanie: %s, zamówienie nr %s - błąd: %s. Szczegóły na karcie "Dziennik".';

// ─── Delivery ───
$_['tab_delivery']               = 'Dostawa';
$_['text_delivery_intro']        = 'Podczas składania zamówienia moduł zapisuje migawkę dostawy: pola zamówienia oraz dane sesji i formularza związane z dostawą. Dzięki temu dane nie giną, nawet jeśli moduł dostawy (także zaszyfrowany) nie zapisuje ich w zamówieniu. Potem migawka jest analizowana według poniższych reguł: przewoźnik, typ usługi, miasto, oddział lub automat paczkowy z ref. Dla Nova Poshta ref jest znajdowany automatycznie w tabelach modułu Nova Poshta na stronie: po UUID w migawce lub po numerze "№123" i mieście.';
$_['text_delivery_rules']        = 'Reguły analizy (JSON)';
$_['help_delivery_rules']        = 'Tablica reguł; stosowana jest pierwsza, która pasuje do kodu dostawy (<code>shipping_code</code>).<br><code>match</code> - dokładny kod (<code>novaposhta.poshtomat</code>) lub wyrażenie regularne (<code>/^novaposhta\\./</code>);<br><code>carrier</code> - przewoźnik (<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - skąd pobierać wartości: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. Źródło: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; z wyrażeniem regularnym - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1. grupa); kilka - oddzielone <code>||</code> (pierwsze niepuste); stała - <code>=text</code>.<br><code>auto: false</code> - wyłącz automatyczne wyszukiwanie ref w tabelach Nova Poshta. Ścieżki dla <code>session</code> / <code>post</code> pokazuje przycisk "Migawka" na liście poniżej.';
$_['help_delivery_save']         = 'Reguły zapisuje się przyciskiem "Zapisz" u góry strony razem z pozostałymi ustawieniami.';
$_['entry_delivery_test']        = 'Sprawdź na zamówieniu nr';
$_['button_delivery_test']       = 'Sprawdź';
$_['entry_delivery_reparse']     = 'Przeanalizuj ponownie ostatnie';
$_['button_delivery_reparse']    = 'Przeanalizuj ponownie';
$_['text_delivery_recent']       = 'Ostatnie zamówienia';
$_['text_delivery_all']          = 'Wszystkie';
$_['text_delivery_st_ok']        = 'Pełne';
$_['text_delivery_st_partial']   = 'Częściowe';
$_['text_delivery_st_empty']     = 'Puste';
$_['text_delivery_st_none']      = 'To nie usługa dostawy';
$_['text_delivery_empty_list']   = 'Brak danych';
$_['button_delivery_raw']        = 'Migawka';
$_['column_delivery_method']     = 'Sposób';
$_['column_delivery_status']     = 'Stan';
$_['column_delivery_city']       = 'Miasto';
$_['column_delivery_point']      = 'Oddział / adres';
$_['column_delivery_found']      = 'Znaleziono po';
$_['text_delivery_saved']        = 'Reguły zapisane. Kliknij "Przeanalizuj ponownie", aby zastosować je do istniejących zamówień.';
$_['text_delivery_reparsed']     = 'Zamówienia przeanalizowane ponownie: %s';
$_['error_delivery_rules']       = 'Błąd w regułach: %s';
$_['error_delivery_order']       = 'Nie znaleziono zamówienia.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'Ustawienia importu zapisuje się przyciskiem "Zapisz" u góry strony razem z pozostałymi oraz automatycznie przy uruchomieniu importu.';

// Orders queue
$_['diag_queue_bad'] = 'Odrzucone zamówienia: %d (%s). Przyczyna jest w dzienniku, potem wyślij je ponownie po numerze';
$_['diag_queue_wait'] = 'Zamówienia czekające na kolejną próbę: %d. Zostaną wysłane automatycznie';
$_['diag_queue_ok'] = 'W kolejce nie ma zamówień';
$_['text_sync_all_waiting'] = 'Zamówienia jeszcze nieprzyjęte przez system: %d. Przyczyna jest w dzienniku. Pozostają w kolejce i zostaną automatycznie wysłane ponownie.';

// Order state from the system
$_['entry_show_info'] = 'Pokazuj klientowi w zamówieniu';
$_['help_show_info'] = 'System przekazuje stan płatności, numery przesyłek i numery seryjne (IMEI) zamówienia. Zaznaczone pozycje pojawiają się na stronie zamówienia w koncie klienta. W panelu administracyjnym na stronie zamówienia zawsze widać wszystko. W systemie włącz w ustawieniach integracji wysyłanie zmian zamówień na stronę.';
$_['text_show_payment'] = 'Stan płatności';
$_['text_show_shipments'] = 'Numer przesyłki i stan paczki';
$_['text_show_serials'] = 'Numery seryjne, IMEI';
