<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = '拡張機能';
$_['text_success']         = 'Growth contourの設定を保存しました。';
$_['text_edit']            = 'Growth contourの設定';
$_['text_enabled']         = '有効';
$_['text_disabled']        = '無効';
$_['text_none']            = '--- なし ---';
$_['text_ok']              = '完了';
$_['text_never']           = 'なし';

// Tabs
$_['tab_settings']         = '設定';
$_['tab_orders']           = '注文';
$_['tab_cart']             = 'カゴ落ち';
$_['tab_catalog']          = 'カタログ';
$_['tab_support']          = 'サポート';
$_['tab_logs']             = 'ログ';

// Buttons
$_['button_copy']          = 'コピー';
$_['button_regenerate']    = '新しいキーを生成';
$_['button_revoke_old']    = 'キーの切り替えを完了';
$_['button_sync_statuses'] = 'システムからステータスを取得';
$_['button_sync_all']      = 'すべての注文をシステムに送信';
$_['button_refresh_logs']  = '更新';
$_['button_clear_logs']    = 'ログを消去';
$_['button_cancel_sync']   = 'キャンセル';

// ─── Settings ───
$_['entry_status']             = 'モジュール';
$_['entry_domain']             = 'システムのアドレス';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'お使いのGrowth contourシステムのアドレス。例: https://demo.growthcontour.com';
$_['entry_token']              = 'システムのアクセストークン';
$_['help_token']               = 'このショップ用にGrowth contourが発行するトークンです (設定 → APIトークン)。モジュールは注文とカートの送信、カタログ同期の開始に使用します。同期を開始するには、トークンに"データを読み取る"権限が必要です。';
$_['entry_integration']        = '連携ID';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'Growth contourでのこのショップの連携ID (設定 → 連携)。';
$_['entry_inbound_token']      = 'システムからサイトへのアクセストークン';
$_['help_inbound_token']       = 'Growth contourはこのトークンでサイトにアクセスし、ステータスの変更とカタログデータを送信します。Growth contourの連携設定 (サイトのトークン欄) にコピーしてください。モジュールのインストール時に自動生成されます。';
$_['text_rotation_active']     = 'キーの切り替え中です。古いキーもまだ使用できます。新しいキーをシステムに入力したら、"キーの切り替えを完了"をクリックしてください。';
$_['text_confirm_regenerate']  = '新しいキーを生成しますか？切り替えを完了するまで古いキーも使えますが、新しいキーをGrowth contourに入力する必要があります。';
$_['text_token_regenerated']   = '新しいキーを生成しました。Growth contourの連携設定に入力してください。';
$_['text_confirm_revoke_old']  = '古いキーを無効にしますか？以後は新しいキーのみ使用できます。';
$_['text_old_revoked']         = '古いキーを無効にしました。キーの切り替えが完了しました。';

// ─── Orders ───
$_['entry_send_status']     = '注文をシステムに送信';
$_['help_send_status']      = '新しい注文と、サイトでの注文ステータスの変更は、すぐにGrowth contourへ送信されます。';
$_['entry_sync_all']        = '既存の注文';
$_['help_sync_all']         = 'サイトの既存の注文をすべて、分割してシステムに送信します。再送信しても重複は作成されません。';
$_['text_confirm_sync_all'] = 'すべての注文をGrowth contourに送信しますか？データベースが大きい場合は時間がかかることがあります。';
$_['text_sync_all_done']    = '完了しました。すべての注文を送信しました。';
$_['entry_status_map']      = 'ステータス: サイト → システム';
$_['help_status_map']       = '"システムからステータスを取得"をクリックし、サイトの各ステータスに対応するシステムのステータスを選択してください。';
$_['text_pull_success']     = '取得したステータス: %s。';
$_['entry_status_map_in']   = 'ステータス: システム → サイト';
$_['help_status_map_in']    = 'Growth contourで注文のステータスが変わると、この表の対応するステータスがサイトに設定されます。';
$_['entry_paid_statuses']   = '支払い済みを示すステータス';
$_['help_paid_statuses']    = '注文が支払い済みであることを示すサイトのステータスを選択してください。支払い状況はシステムに送信されます。';
$_['column_oc_status']      = 'サイトのステータス';
$_['column_crm_status']     = 'システムのステータス';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'カゴ落ちを送信';
$_['help_cart_enabled']          = '購入者へのリマインドのため、カゴ落ちはスケジュールに従ってGrowth contourに送信されます。';
$_['entry_cart_threshold']       = 'カゴ落ちとみなすまでの時間 (分)';
$_['help_cart_threshold']        = '操作がないまま何分経過したらカゴ落ちとみなすか。';
$_['entry_cart_max_age']         = 'カートの最大経過時間 (時間)';
$_['help_cart_max_age']          = 'これより古いカートは送信されません。';
$_['entry_cart_min_amount']      = 'カートの最低金額';
$_['help_cart_min_amount']       = '金額がこれより低いカートは送信されません。';
$_['entry_cart_batch']           = '1回あたりのカート数';
$_['help_cart_batch']            = 'スケジューラーの1回の実行で処理するカート数 (1-200)。';
$_['entry_cart_guests']          = 'ゲストのカート';
$_['help_cart_guests']           = 'アカウントのない購入者のカートも、連絡先が入力されていれば送信します。';
$_['entry_cart_require_contact'] = '連絡先があるもののみ';
$_['help_cart_require_contact']  = 'メールアドレスまたは電話番号があるカートのみ送信します。';
$_['entry_cart_require_consent'] = '配信に同意済みのもののみ';
$_['help_cart_require_consent']  = 'メッセージの受信に同意した購入者のカートのみ送信します。';
$_['entry_cart_cron']            = 'スケジューラーのアドレス';
$_['help_cart_cron']             = 'このアドレスへのリクエストを、システムからサイトへのアクセストークンを付けてホスティングのスケジューラー (cron) に追加してください。下の例は10分ごとに実行されます。';
$_['stat_total']                 = '合計';
$_['stat_open']                  = '有効なカート';
$_['stat_sent']                  = '送信済み';
$_['stat_recovered']             = '復元済み';
$_['stat_expired']               = '期限切れ';
$_['stat_recovery_rate']         = '復元率';

// ─── Catalog ───
$_['tab_cat_products']             = '商品';
$_['tab_cat_categories']           = 'カテゴリー';
$_['tab_cat_attributes']           = '属性';
$_['tab_cat_reviews']              = 'レビュー';
$_['tab_cat_customers']            = '顧客';

$_['button_sync_catalog_all']      = 'すべて同期';
$_['button_sync_products']         = '商品を同期';
$_['button_sync_categories']       = 'カテゴリーを同期';
$_['button_sync_attributes']       = '属性を同期';
$_['button_sync_reviews']          = 'レビューを同期';
$_['button_sync_customers']        = '顧客を同期';

$_['entry_sync_enabled']           = '同期';
$_['entry_sync_match']             = '照合方法';
$_['entry_sync_create']            = '新規作成';
$_['entry_sync_update']            = '既存を更新';
$_['entry_sync_missing']           = 'システムにないデータ';
$_['entry_sync_sku']               = 'サイトのSKU項目';
$_['entry_sync_fields']            = '既存の商品で更新する項目';
$_['entry_sync_moderation']        = 'システムからの承認管理';
$_['entry_sync_auto']              = '自動';
$_['entry_sync_manual']             = '手動';
$_['entry_sync_batch']              = '1回の件数';
$_['entry_sync_cron']               = 'カタログのスケジューラー';

$_['help_sync_products']           = 'システムは商品の全データを送信します: 全言語の名称と説明、SEO URL、価格、在庫数、SKU、EAN、重量、ブランド、カテゴリー、オプション、属性、すべての画像。';
$_['help_sync_categories']         = 'システムはカテゴリーツリーを送信します: 名称、H1見出し、説明、メタタグ、SEO URL、画像、ステータス、並び順、メニューでの表示。';
$_['help_sync_attributes']         = 'システムは属性グループと属性名を送信します。属性の値は商品と一緒に送信されます。';
$_['help_sync_reviews']            = 'まずシステムがサイトから新しいレビューを取得し、次にシステムでこのサイト用に選択されたレビューを (予定時刻に) 重複なしで送信します。システムで非公開にしたレビューはサイトから削除されます。システムのレビューをサイトに表示するには"新規作成"を有効にしてください。';
$_['help_sync_customers']          = 'システムは顧客の氏名、メールアドレス、電話番号、配信の同意、住所を送信します。パスワードは送信されません。顧客は"パスワードをお忘れの方"からログインできます。';
$_['help_sync_reviews_moderation'] = 'システムでレビューを承認、却下、削除すると、サイトでの表示が有効または無効になります。';
$_['help_sync_sku']                = 'SKUを保存するサイトの商品項目。空の場合は別の項目が使用されます。';
$_['help_sync_fields']             = '既存の商品にのみ適用されます。新しい商品と"完全上書き"では、常に全データが書き込まれます。';
$_['help_sync_match']              = 'システムのデータに対応するサイトのデータの探し方。"システムIDで照合"は、サイトのIDがシステムのIDと一致する必要があることを意味します。';
$_['help_sync_missing']            = '以前システムから受け取り、現在はシステムにないデータの扱い。エラーのない完全同期の後にのみ実行されます。';
$_['help_sync_batch']              = 'システムが1回のリクエストで送信する件数 (10-500)。性能の低いホスティングでは小さく、速く同期したい場合は大きくしてください。';
$_['help_sync_manual']             = '保存済みの設定で同期を開始します。変更した場合は、先に"保存"をクリックしてください。';
$_['help_sync_cron']               = '自動同期は、このコマンドがホスティングのスケジューラー (cron) に追加され、5分ごとに実行される場合のみ動作します。各セクションの間隔はそのセクションの設定で指定します。';

$_['text_match_map']               = '保存済みのリンクのみ';
$_['text_match_sku']               = 'SKUで照合 (サイトの既存データとリンク)';
$_['text_match_name']              = '名称で照合 (サイトの既存データとリンク)';
$_['text_match_email']             = 'メールアドレスで照合 (サイトの既存データとリンク)';
$_['text_match_id']                = 'システムIDで照合 (サイトのID = システムのID。同じIDの既存データは上書きされます)';
$_['text_missing_disable']         = 'サイトで無効にする';
$_['text_missing_delete']          = 'サイトから削除';
$_['text_missing_keep']            = '変更しない';
$_['text_missing_out_of_stock']    = '在庫切れにする (数量0、商品はサイトに残る)';
$_['text_sku_model']               = '型番 (model)';
$_['text_sku_sku']                 = 'SKU (sku)';

$_['text_field_price']             = '価格';
$_['text_field_quantity']          = '在庫数';
$_['text_field_status']            = 'ステータス (有効/無効)';
$_['text_field_content']            = '名称、説明、SEO、画像、ブランド';
$_['text_field_categories']         = '商品のカテゴリー';
$_['text_field_options']            = '商品のオプション (サイズ、色など)';
$_['text_field_attributes']        = '商品の属性';

$_['text_opt_force']               = '完全上書き';
$_['text_opt_resume']              = '中断したジョブを再開';
$_['text_opt_wipe']                = '読み込み前にサイトの全データを削除';
$_['text_wipe_prompt']             = '警告！サイトのこのセクションの全データが完全に削除されます。確認のため DELETE と入力してください:';
$_['text_confirm_sync_catalog_all']= 'カテゴリー、属性、商品、レビュー、顧客の同期を開始しますか？';

$_['text_auto_off']                = '無効';
$_['text_auto_15']                 = '15分ごと';
$_['text_auto_60']                 = '1時間ごと';
$_['text_auto_360']                = '6時間ごと';
$_['text_auto_1440']               = '1日1回';

$_['text_run_started']             = '開始しました';
$_['text_run_busy']                = 'すでに実行中';
$_['text_run_not_supported']       = 'システムが対応していません';

$_['column_entity']                = 'データ';
$_['column_in_shop']               = 'サイトの件数';
$_['column_status']                = 'ステータス';
$_['column_progress']              = '進行状況';
$_['column_counters']              = '結果';
$_['column_speed']                 = '速度 / 残り時間';

$_['text_job_queued']              = '待機中';
$_['text_job_running']             = '実行中';
$_['text_job_done']                = '完了';
$_['text_job_cancelled']           = 'キャンセル済み';
$_['text_job_error']               = 'エラー';
$_['text_job_stalled']             = '停止 (再開してください)';
$_['text_job_not_started']         = '同期が開始されませんでした。システムがサイトとの通信を開始できませんでした。セクションが有効で、設定が保存されているか確認してください。';

$_['text_cnt_created']             = '作成';
$_['text_cnt_updated']             = '更新';
$_['text_cnt_unchanged']           = '変更なし';
$_['text_cnt_skipped']             = 'スキップ';
$_['text_cnt_errors']              = 'エラー';
$_['text_cnt_pruned']              = '不在データを処理';
$_['text_per_sec']                 = '件/秒';
$_['text_unit_h']                  = '時間';
$_['text_unit_m']                  = '分';
$_['text_unit_s']                  = '秒';

// ─── Logs ───
$_['text_no_logs']         = 'ログはまだありません。';
$_['text_clear_success']   = 'ログを消去しました。';
$_['text_confirm_clear']   = 'ログをすべて消去しますか？';
$_['column_time']          = '日時';
$_['column_event']         = 'イベント';
$_['column_order']         = '注文';
$_['column_http']          = 'HTTP';
$_['column_result']        = '結果';
$_['column_message']       = 'メッセージ';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = '重複';
$_['text_log_fail']        = 'エラー';

// ─── Support: Module Description ───
$_['text_about_title']   = 'OpenCart 3用 Growth contour';
$_['text_about_intro']   = 'このモジュールはネットショップをGrowth contourシステムに接続します。注文、支払い、カゴ落ちは自動的にシステムへ送信され、カタログ、レビュー、顧客はシステムからサイトへ送信されます。データの基準はシステムで、サイトは最新の情報を受け取ります。';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = '注文';
$_['text_about_orders']        = '<ul><li>新しい注文はすぐにシステムへ送信されます: 顧客、連絡先、住所、配送、支払い、オプション付きの商品、割引、コメント、UTMタグ。</li><li>注文を再送信しても重複は作成されません。</li><li>既存の注文はボタン1つで分割送信できます。</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = '双方向のステータス同期';
$_['text_about_statuses']        = '<ul><li>サイトのステータスをシステムのステータスに対応付けます。</li><li>サイトでの変更はシステムへ、システムでの変更はサイトへ送信されます。</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = '支払い';
$_['text_about_payments']        = '<ul><li>選択したステータスは"支払い済み"として扱われるため、システムは注文の支払いをすぐに把握できます。</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'カゴ落ち';
$_['text_about_cart']        = '<ul><li>モジュールは購入者のカートと、購入手続きで入力された連絡先を記録します。</li><li>カゴ落ちはリマインド用にシステムへ送信されます。操作のない時間、最低金額、ゲストのカート、連絡先や同意の有無を設定できます。</li><li>リマインドのリンクでサイトのカートが復元されます。注文後、カートは自動的に復元済みになります。</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'カタログ: システム → サイト';
$_['text_about_catalog']        = '<ul><li><b>カテゴリー</b> - ツリー、名称、H1見出し、説明、メタタグ、SEO URL、画像、ステータス、並び順、メニュー。</li><li><b>商品</b> - 全言語の名称と説明、SEO URL、価格、在庫数、SKU、EAN、重量、ブランド、カテゴリー、すべての画像。</li><li><b>オプション</b> - 種類、値、価格、数量、重量、ポイント。割合の加算は金額に換算されます。</li><li><b>属性</b> - 各言語のグループ、名称、商品の値: リスト、単位付きの数値、日付、テキスト。</li><li><b>レビュー</b> - 重複なしでサイトに表示。システムでの承認管理により有効または無効になります。</li><li><b>顧客</b> - 氏名、メールアドレス、電話番号、配信の同意、国と地域を含む住所。サイトの顧客IDはシステムに返されます。</li><li>ocStoreではH1見出しと商品のメインカテゴリーも入力されます。</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = '同期モード';
$_['text_about_modes']        = '<ul><li><b>照合方法</b>: システムID (サイトのID = システムのID)、SKU、名称、メールアドレス、または保存済みのリンクのみ。</li><li><b>新規作成</b>と<b>既存を更新</b>はセクションごとに設定できます。</li><li><b>システムにないデータ</b> - 無効にする、削除する、変更しない。</li><li><b>完全上書き</b> - 変更がなくても全データを書き込みます。</li><li><b>読み込み前にサイトの全データを削除</b> - 初回の読み込み前にデモデータを消去します。</li><li>変更されたデータのみ送信されるため、2回目以降の同期は数秒で終わります。</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = '進行状況、キャンセル、再開';
$_['text_about_progress']        = '<ul><li>同期は分割して行われ、数百万件の商品にも対応します。</li><li>表には進行状況、作成・更新・スキップの件数、エラー、速度、推定残り時間が表示されます。</li><li>同期はキャンセルでき、停止した位置から再開できます。</li><li>中断した分は自動的に再試行されます。</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = '自動スケジュール';
$_['text_about_auto']        = '<ul><li>セクションごとに間隔を設定できます: 15分、1時間、6時間、1日。</li><li>ホスティングのスケジューラーで動作します。</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'セキュリティ';
$_['text_about_security']        = '<ul><li>通信は双方向のアクセストークンと、再送攻撃を防ぐデジタル署名付きリクエストで保護されています。</li><li>トークンは停止せずに切り替えられます。切り替えを完了するまで古いトークンも有効です。</li><li>画像はお使いのシステムのアドレスからのみダウンロードされます。</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'ログ';
$_['text_about_logs']        = '<ul><li>注文の送信はすべて、結果とエラーメッセージとともにログに記録されます。</li></ul>';

$_['text_start_title']  = 'クイックスタート';
$_['text_start_steps']  = '<ol><li>Growth contourでOpenCart用の連携を作成し、サイトのアドレスを入力します。</li><li>モジュールの"システムからサイトへのアクセストークン"をコピーし、Growth contourの連携設定に貼り付けます。</li><li>システムでこの連携用のトークンを作成し、モジュールの"システムのアクセストークン"欄に貼り付けます。システムのアドレスと連携IDを入力します。</li><li>"注文"タブで注文の送信を有効にし、ステータスを対応付けます。</li><li>"カタログ"タブで必要なセクションを有効にし、同期モードを選択して"すべて同期"をクリックします。</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'お問い合わせ';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'ご依頼とパートナーシップ';
$_['text_contact_sales_text']      = '設定、開発、パートナーシップ、一般的なお問い合わせ。';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'サポート';
$_['text_contact_support_text']    = 'システムの使い方と設定に関するご質問。';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = '不具合を報告';
$_['text_contact_bugs_text']       = 'うまく動作しませんか？開発者に直接ご連絡ください。';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'セキュリティ';
$_['text_contact_security_text']   = '脆弱性を見つけましたか？公開する前に、非公開でお知らせください。';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'Growth contourの設定を変更する権限がありません。';
$_['error_credentials']    = '先に"設定"タブで"システムのアドレス"と"システムのアクセストークン"を入力し、保存してください。';
$_['error_pull']           = 'ステータスを取得できませんでした (HTTP %s): %s';
$_['error_wipe_confirm']   = '削除が確認されていません。';
$_['error_connection']     = 'サーバーに接続できません。';
$_['error_generic']        = 'エラー。';

// ─── Import to System ───
$_['tab_import']                 = 'システムへのインポート';
$_['text_imp_intro']             = 'このサイトの商品をGrowth contourにインポートします。まず"シミュレーション"で、何がどのように送信されるかを確認してください。次に数件の商品で"お試し"インポートを行い (完全に元に戻せます)、その後で"完全"インポートを実行してください。';
$_['text_imp_settings']          = 'インポートの対象と方法';
$_['entry_imp_mode']             = 'モード';
$_['text_imp_mode_dry']          = 'シミュレーション';
$_['text_imp_mode_trial']        = 'お試し (N件の商品)';
$_['text_imp_mode_full']         = '完全';
$_['help_imp_mode']              = 'シミュレーションではデータは書き込まれません。商品を照合し、すべてのルールで検証して結果を表示します。お試しインポートでは指定した件数の商品が実際に登録され、確認後にボタン1つで元に戻せます。';
$_['entry_imp_limit']            = '件数 / ID';
$_['placeholder_imp_ids']        = 'サイトの商品ID、カンマ区切り (任意)';
$_['help_imp_limit']             = '処理する商品数 (0 = すべて)。IDを指定した場合は、そのサイト商品のみ処理されます。';
$_['entry_imp_match']            = 'システムでの商品の探し方';
$_['column_imp_site_field']      = 'サイトの項目';
$_['column_imp_crm_field']       = 'システムの項目';
$_['button_imp_add_rule']        = 'ルールを追加';
$_['text_imp_rule_link']         = '既存のリンク';
$_['help_imp_match']             = 'ルールは上から順に確認されます。商品がちょうど1件見つかった最初のルールが適用されます。複数見つかった場合、その行はエラーとなり商品は変更されません。これにより、同じ商品を持つ2つ目のサイトは重複を作らず既存データにリンクされます。';
$_['error_imp_rules']            = '検索ルールを1つ以上追加してください。';
$_['entry_imp_new']              = 'システムに見つからない場合';
$_['text_imp_new_create']        = '新しい商品を作成';
$_['text_imp_new_skip']          = 'スキップ';
$_['text_imp_status_draft']      = 'ステータス: 下書き';
$_['text_imp_status_active']     = 'ステータス: 有効';
$_['text_imp_status_site']       = 'ステータス: サイトと同じ';
$_['text_imp_sku_sku']           = 'システムのSKU = サイトのSKU';
$_['text_imp_sku_model']         = 'システムのSKU = サイトの型番';
$_['text_imp_sku_none']          = 'SKU: システムの設定に従う';
$_['entry_imp_match_found']      = 'システムに見つかった場合';
$_['text_imp_match_link']        = 'リンクのみ';
$_['text_imp_match_update']      = 'リンクして更新';
$_['text_imp_upd_price']         = '価格';
$_['text_imp_upd_stock']         = '在庫数';
$_['text_imp_upd_status']        = 'ステータス';
$_['text_imp_upd_content']       = '商品の内容:';
$_['text_imp_upd_names']         = '名称、説明、SEO';
$_['text_imp_upd_codes']         = 'コード (型番、EANなど)';
$_['text_imp_upd_brand']         = 'メーカー';
$_['text_imp_upd_categories']    = 'カテゴリー';
$_['text_imp_upd_images']        = '画像';
$_['text_imp_upd_attributes']    = '属性';
$_['text_imp_upd_options']       = 'オプション';
$_['text_imp_content_fill']      = '空の項目のみ入力';
$_['text_imp_content_overwrite'] = 'サイトのデータで置き換え (カテゴリーは追加)';
$_['entry_imp_content']          = 'マスターデータと画像';
$_['text_imp_cat_path']          = 'カテゴリー: パスで検索または作成';
$_['text_imp_cat_match']         = 'カテゴリー: 既存のみ検索';
$_['text_imp_cat_none']          = 'カテゴリー: インポートしない';
$_['text_imp_brand_create']      = 'メーカー: 検索または作成';
$_['text_imp_brand_match']       = 'メーカー: 既存のみ検索';
$_['text_imp_brand_none']        = 'メーカー: インポートしない';
$_['text_imp_images']            = '画像をダウンロード';
$_['text_imp_link_site']         = 'リンクをサイトに保存';
$_['entry_imp_dict']             = '属性とオプション';
$_['text_imp_attr_create']       = '属性: 名称で検索または作成';
$_['text_imp_attr_match']        = '属性: 既存のみ検索';
$_['text_imp_attr_none']         = '属性: インポートしない';
$_['text_imp_opt_create']        = 'オプション: 名称で検索または作成';
$_['text_imp_opt_match']         = 'オプション: 既存のみ検索';
$_['text_imp_opt_none']          = 'オプション: インポートしない';
$_['text_imp_related']           = '関連商品';
$_['entry_imp_warehouse']        = '在庫の倉庫';
$_['text_imp_no_warehouse']      = '- 在庫をインポートしない -';
$_['entry_imp_langs']            = '言語';
$_['entry_imp_groups']           = '顧客グループ';
$_['help_imp_groups']            = 'セール、数量割引、ポイントに使用します。* はサイトの既定グループです (通常は"すべての顧客")。';
$_['text_imp_auto']              = '自動';
$_['text_imp_group_all']         = 'すべての顧客';
$_['text_imp_group_skip']        = '- インポートしない -';
$_['button_imp_start']           = '開始';
$_['button_imp_save']            = '設定を保存';
$_['text_imp_saved']             = 'インポートの設定を保存しました。';
$_['text_imp_started']           = '開始しました。ジョブ番号 %s';
$_['text_imp_confirm_full']      = 'サイトの全商品をシステムに完全インポートしますか？';
$_['text_imp_confirm_rollback']  = 'このジョブを元に戻しますか？作成した商品はゴミ箱に移動し、更新した価格、在庫数、ステータスは元に戻ります。新しいリンクと、インポート中に作成された空のカテゴリーとメーカーは削除されます。';
$_['text_imp_progress']          = '進行状況と履歴';
$_['button_imp_cancel']           = '停止';
$_['button_imp_resume']           = '再開';
$_['button_imp_rollback']         = '元に戻す';
$_['button_imp_report']           = 'レポート';
$_['button_imp_refresh']          = '更新';
$_['column_imp_mode']             = 'モード';
$_['column_imp_status']           = 'ステータス';
$_['column_imp_processed']        = '処理済み';
$_['column_imp_result']           = '結果';
$_['column_imp_date']             = '作成日時';
$_['text_imp_st_queued']          = '待機中';
$_['text_imp_st_running']         = '実行中';
$_['text_imp_st_done']             = '完了';
$_['text_imp_st_failed']           = '失敗';
$_['text_imp_st_cancelled']        = '停止済み';
$_['text_imp_st_interrupted']      = '中断';
$_['text_imp_st_rolling_back']     = '元に戻しています…';
$_['text_imp_st_rolled_back']      = '元に戻しました';
$_['text_imp_cnt_created']         = '作成';
$_['text_imp_cnt_linked']          = 'リンク済み';
$_['text_imp_cnt_updated']         = '更新';
$_['text_imp_cnt_skipped']         = 'スキップ';
$_['text_imp_cnt_errors']          = 'エラー';
$_['text_imp_cnt_warnings']        = '警告あり';
$_['text_imp_report']              = '商品別レポート';
$_['text_imp_all']                 = 'すべて';
$_['text_imp_act_create']          = '新規';
$_['text_imp_act_link']            = 'リンク';
$_['text_imp_act_update']          = '更新';
$_['text_imp_act_skip']            = 'スキップ';
$_['text_imp_act_error']           = 'エラー';
$_['text_imp_warnings']            = '警告';
$_['placeholder_imp_search']      = 'ID、SKU、名称';
$_['column_imp_site_id']          = 'サイトのID';
$_['column_imp_sku']              = 'SKU';
$_['column_imp_name']             = '名称';
$_['column_imp_action']           = '処理';
$_['column_imp_matched']          = '照合方法';
$_['column_imp_crm_id']           = 'システムの商品';
$_['column_imp_message']          = '詳細';
$_['text_imp_preview']            = 'システムでの表示イメージ';
$_['text_imp_none']               = 'データなし';
$_['error_imp_scope']             = 'アクセストークンに"サイトから商品をシステムにインポートする"権限がありません。システムの 設定 → APIトークン で有効にしてください。';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = '安全なスタート';
$_['text_about_safe']            = '<ul><li>インストール直後はすべて無効です。注文、カート、カタログの通信は動作せず、サイトは何も変わりません。</li><li>必要なセクションを有効にし、ページ上部の"保存"をクリックしてください。すべてのタブが再読み込みなしで一度に保存されます。</li><li>"システムにないデータ"の初期値は"変更しない"です。サイトの商品が無効になったり削除されたりすることはありません。</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'サイトの商品をシステムにインポート';
$_['text_about_import']          = '<ul><li>サイトの既存商品をシステムに登録します: 名称、説明、SEO、価格、在庫、コード、メーカー、カテゴリー、画像、属性、オプション、関連商品。</li><li>商品はルール (リンク、SKU、型番、EAN…) に従ってシステム内で検索されます。同じ商品を持つ2つ目のサイトは、重複なしで既存データにリンクされます。</li><li>"シミュレーション"で事前に結果を確認できます。数件の"お試し"インポートはボタン1つで元に戻せます。</li><li>商品ごとのレポート: 作成、リンク、更新、スキップの内容とその理由。</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = '配送';
$_['text_about_delivery']        = '<ul><li>購入手続き時に、モジュールは配送情報のスナップショットを保存します: 注文、セッション、フォームの項目。配送モジュール (暗号化されたものを含む) が注文に書き込まない場合でも保存されます。</li><li>解析ルールで配送会社、サービスの種類、都市、営業所または宅配ロッカーを判定します。Nova Poshtaのrefは、サイトのNova Poshtaモジュールのテーブルから検索されます。</li><li>ルールはどの注文でもテストでき、既存の注文を再解析できます。</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'システムへの接続';
$_['button_check_connection']  = '接続を確認';
$_['help_check_connection']    = '上の欄のシステムのアドレスとアクセストークンを確認します (保存前でも可能): システムが応答するか、トークンが受け付けられるか、このサイトが許可されているか。';
$_['text_check_ok']            = '接続しました。システムは %s ミリ秒で応答し、トークンが受け付けられました。システムの注文ステータス数: %s。';
$_['error_check_empty']        = '"システムのアドレス"と"システムのアクセストークン"を入力してください。';
$_['error_check_domain']       = 'システムのアドレスは https:// で始まる必要があります (例: https://demo.growthcontour.com)。';
$_['error_check_network']      = '%s に接続できません: %s。システムのアドレスと、サイトのサーバーがインターネットに接続できるか (ファイアウォール、SSL証明書) を確認してください。';
$_['error_check_auth']         = 'システムがリクエストを拒否しました (HTTP %s): %s。アクセストークン、その権限、このサイトのアドレスがトークンの許可ドメインに含まれているかを確認してください。';
$_['error_check_404']          = '%s にシステムが見つかりません (HTTP 404)。アドレスを確認してください。末尾にパスを付けないでください。';
$_['error_check_http']         = 'システムがHTTPエラー %s を返しました: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = '個別の注文';
$_['placeholder_send_order']   = '注文ID';
$_['button_send_order']        = '送信';
$_['help_send_order']          = 'このIDのサイトの注文をシステムに送信します。新規でも、エラー修正後の再送信でも可能です。重複は作成されません。';
$_['text_send_order_ok']       = '注文番号 %s を送信し、システムが受け付けました。';
$_['text_send_order_dup']      = '注文番号 %s はすでにシステムにあります。データを更新し、重複は作成していません。';
$_['error_send_order_missing'] = '注文番号 %s がサイトに見つかりません。';
$_['error_send_order_push']    = 'サイトが送信を開始できませんでした (HTTP %s)。詳細: %s。HTTP 401 - "システムからサイトへのアクセストークン"が一致しません。HTTP 0 - サーバーが自分自身に接続できません (DNS、Cloudflare、ファイアウォール、SSL)。詳細をホスティング会社に伝えてください。';
$_['error_send_order_nolog']   = '注文番号 %s は送信されませんでした。モジュールがシステムに接続していません。上の"注文送信の確認"の項目を確認してください。';
$_['error_send_order_failed']  = '注文番号 %s は受け付けられませんでした (HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = '注文送信の確認';
$_['diag_module_ok']       = 'モジュールは有効です。';
$_['diag_module_bad']      = 'モジュールが無効です。"設定"タブで有効にし、"保存"をクリックしてください。';
$_['diag_orders_ok']       = '注文の送信は有効です。';
$_['diag_orders_bad']      = '注文の送信が無効です。上で有効にし、"保存"をクリックしてください。';
$_['diag_creds_ok']        = 'システムのアドレスとアクセストークンは入力済みです。';
$_['diag_creds_bad']       = '"システムのアドレス"または"システムのアクセストークン"が入力されていません ("設定"タブ)。';
$_['diag_events_ok']       = 'OpenCartの注文イベントは登録済みで有効です。';
$_['diag_events_bad']      = 'OpenCartのイベントがないか、無効です: %s。イベントがないと注文は送信されません。"保存"をクリックすると、モジュールが復元します。';
$_['diag_files_ok']        = 'モジュールのファイルはサイトにあり、同じパッケージのものです。';
$_['diag_files_missing']   = 'サイトにモジュールのファイルがありません: %s。モジュールのパッケージからアップロードしてください。';
$_['diag_files_mismatch']  = 'モジュールのファイルが異なるパッケージのものです。サイトのコントローラー (catalog/controller/extension/module/growthcontour.php) は配送スナップショットを呼び出しますが、サイトのモデル (catalog/model/extension/module/growthcontour.php) にこのメソッドがありません。そのため、注文の送信時に購入手続きが失敗します。同じパッケージのモデルをアップロードしてください。';
$_['diag_last_none']       = '送信された注文はまだありません。サイトでテスト注文を行い、"保存"をクリックするかページを再読み込みしてください。結果がここに表示されます。';
$_['diag_last_ok']         = '最後の送信: %s、注文番号 %s - システムが受け付けました。';
$_['diag_last_bad']        = '最後の送信: %s、注文番号 %s - エラー: %s。詳細は"ログ"タブにあります。';

// ─── Delivery ───
$_['tab_delivery']               = '配送';
$_['text_delivery_intro']        = '購入手続き時に、モジュールは配送情報のスナップショットを保存します: 注文の項目と、配送に関するセッションとフォームのデータ。これにより、配送モジュール (暗号化されたものを含む) が注文に書き込まない場合でもデータは失われません。その後、スナップショットは下のルールで解析されます: 配送会社、サービスの種類、都市、営業所または宅配ロッカーとref。Nova Poshtaのrefは、サイトのNova Poshtaモジュールのテーブルから、スナップショット内のUUID、または番号"№123"と都市で自動的に検索されます。';
$_['text_delivery_rules']        = '解析ルール (JSON)';
$_['help_delivery_rules']        = 'ルールの配列です。配送コード (<code>shipping_code</code>) に一致する最初のルールが適用されます。<br><code>match</code> - 完全一致のコード (<code>novaposhta.poshtomat</code>) または正規表現 (<code>/^novaposhta\\./</code>);<br><code>carrier</code> - 配送会社 (<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - 値の取得元: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>。取得元の例: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; 正規表現付き - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1番目のグループ); 複数 - <code>||</code> で区切る (最初の空でない値); 固定値 - <code>=text</code>。<br><code>auto: false</code> - Nova Poshtaのテーブルでのrefの自動検索を無効にします。<code>session</code> / <code>post</code> のパスは、下の一覧の"スナップショット"ボタンで確認できます。';
$_['help_delivery_save']         = 'ルールは、ページ上部の"保存"ボタンで他の設定と一緒に保存されます。';
$_['entry_delivery_test']        = 'テストする注文番号';
$_['button_delivery_test']       = 'テスト';
$_['entry_delivery_reparse']     = '最新の注文を再解析';
$_['button_delivery_reparse']    = '再解析';
$_['text_delivery_recent']       = '最新の注文';
$_['text_delivery_all']          = 'すべて';
$_['text_delivery_st_ok']        = '完全';
$_['text_delivery_st_partial']   = '一部';
$_['text_delivery_st_empty']     = '空';
$_['text_delivery_st_none']      = '配送サービスではない';
$_['text_delivery_empty_list']   = 'データなし';
$_['button_delivery_raw']        = 'スナップショット';
$_['column_delivery_method']     = '配送方法';
$_['column_delivery_status']     = '状態';
$_['column_delivery_city']       = '都市';
$_['column_delivery_point']      = '営業所 / 住所';
$_['column_delivery_found']      = '照合方法';
$_['text_delivery_saved']        = 'ルールを保存しました。既存の注文に適用するには"再解析"をクリックしてください。';
$_['text_delivery_reparsed']     = '再解析した注文: %s';
$_['error_delivery_rules']       = 'ルールのエラー: %s';
$_['error_delivery_order']       = '注文が見つかりません。';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'インポートの設定は、ページ上部の"保存"ボタンで他の設定と一緒に保存され、インポート開始時にも自動的に保存されます。';

// Orders queue
$_['diag_queue_bad'] = '拒否された注文: %d (%s)。ログで理由を確認し、番号を指定して再送信してください';
$_['diag_queue_wait'] = '再試行を待っている注文: %d。自動的に送信されます';
$_['diag_queue_ok'] = '送信待ちの注文はありません';
$_['text_sync_all_waiting'] = 'システムがまだ受け付けていない注文: %d。理由はログにあります。キューに残り、自動的に再送信されます。';

// Order state from the system
$_['entry_show_info'] = '注文画面で顧客に表示';
$_['help_show_info'] = 'システムは注文の支払い状況、追跡番号、シリアル番号 (IMEI) を送信します。チェックした項目は顧客アカウントの注文ページに表示されます。管理画面の注文ページでは常にすべて表示されます。システムの連携設定で、注文の変更をサイトに送信する設定を有効にしてください。';
$_['text_show_payment'] = '支払い状況';
$_['text_show_shipments'] = '追跡番号と荷物の状況';
$_['text_show_serials'] = 'シリアル番号、IMEI';
