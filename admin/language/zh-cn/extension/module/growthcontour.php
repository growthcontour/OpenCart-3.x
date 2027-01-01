<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = '扩展';
$_['text_success']         = 'Growth contour 设置已保存。';
$_['text_edit']            = 'Growth contour 设置';
$_['text_enabled']         = '已启用';
$_['text_disabled']        = '已停用';
$_['text_none']            = '--- 无 ---';
$_['text_ok']              = '完成';
$_['text_never']           = '从未';

// Tabs
$_['tab_settings']         = '设置';
$_['tab_orders']           = '订单';
$_['tab_cart']             = '弃购购物车';
$_['tab_catalog']          = '目录';
$_['tab_support']          = '支持';
$_['tab_logs']             = '日志';

// Buttons
$_['button_copy']          = '复制';
$_['button_regenerate']    = '生成新密钥';
$_['button_revoke_old']    = '完成密钥更换';
$_['button_sync_statuses'] = '从系统获取状态';
$_['button_sync_all']      = '将所有订单发送到系统';
$_['button_refresh_logs']  = '刷新';
$_['button_clear_logs']    = '清空日志';
$_['button_cancel_sync']   = '取消';

// ─── Settings ───
$_['entry_status']             = '模块';
$_['entry_domain']             = '系统地址';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = '您的 Growth contour 系统地址，例如 https://demo.growthcontour.com';
$_['entry_token']              = '系统访问令牌';
$_['help_token']               = 'Growth contour 为此商店签发的令牌（设置 → API 令牌）。模块用它发送订单和购物车，并启动目录同步。要启动同步，令牌需要"读取数据"权限。';
$_['entry_integration']        = '集成 ID';
$_['placeholder_integration']  = '1';
$_['help_integration']         = '此商店在 Growth contour 中的集成 ID（设置 → 集成）。';
$_['entry_inbound_token']      = '系统访问网站的令牌';
$_['help_inbound_token']       = 'Growth contour 使用此令牌访问您的网站，传送状态变更和目录数据。请将它复制到 Growth contour 的集成设置中（网站令牌字段）。安装模块时会自动生成。';
$_['text_rotation_active']     = '正在更换密钥：旧密钥仍可使用。在系统中填写新密钥后，请点击"完成密钥更换"。';
$_['text_confirm_regenerate']  = '要生成新密钥吗？在完成更换之前旧密钥仍然有效，但必须在 Growth contour 中填写新密钥。';
$_['text_token_regenerated']   = '新密钥已生成。请在 Growth contour 的集成设置中填写。';
$_['text_confirm_revoke_old']  = '要撤销旧密钥吗？之后只接受新密钥。';
$_['text_old_revoked']         = '旧密钥已撤销。密钥更换完成。';

// ─── Orders ───
$_['entry_send_status']     = '将订单发送到系统';
$_['help_send_status']      = '网站上的每个新订单和每次订单状态变更都会立即发送到 Growth contour。';
$_['entry_sync_all']        = '现有订单';
$_['help_sync_all']         = '将网站的所有现有订单分批发送到系统。重复发送不会产生重复订单。';
$_['text_confirm_sync_all'] = '要将所有订单发送到 Growth contour 吗？数据库较大时可能需要一些时间。';
$_['text_sync_all_done']    = '完成。所有订单均已发送。';
$_['entry_status_map']      = '状态：网站 → 系统';
$_['help_status_map']       = '点击"从系统获取状态"，然后为网站的每个状态选择对应的系统状态。';
$_['text_pull_success']     = '已获取状态：%s。';
$_['entry_status_map_in']   = '状态：系统 → 网站';
$_['help_status_map_in']    = '当 Growth contour 中的订单状态改变时，网站会应用此表中的对应状态。';
$_['entry_paid_statuses']   = '已付款状态';
$_['help_paid_statuses']    = '选择表示订单已付款的网站状态。付款状态会发送到系统。';
$_['column_oc_status']      = '网站状态';
$_['column_crm_status']     = '系统状态';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = '发送弃购购物车';
$_['help_cart_enabled']          = '弃购购物车按计划发送到 Growth contour，以便提醒客户。';
$_['entry_cart_threshold']       = '视为弃购的时间（分钟）';
$_['help_cart_threshold']        = '无操作多少分钟后，购物车视为弃购。';
$_['entry_cart_max_age']         = '购物车最长时间（小时）';
$_['help_cart_max_age']          = '更早的购物车不会发送。';
$_['entry_cart_min_amount']      = '购物车最低金额';
$_['help_cart_min_amount']       = '金额低于此值的购物车不会发送。';
$_['entry_cart_batch']           = '每次运行的购物车数量';
$_['help_cart_batch']            = '计划任务每次运行处理多少个购物车（1-200）。';
$_['entry_cart_guests']          = '访客购物车';
$_['help_cart_guests']           = '如果没有账户的客户留下了联系方式，也发送其购物车。';
$_['entry_cart_require_contact'] = '仅限有联系方式';
$_['help_cart_require_contact']  = '只发送包含电子邮件或电话的购物车。';
$_['entry_cart_require_consent'] = '仅限同意营销';
$_['help_cart_require_consent']  = '只发送同意接收消息的客户的购物车。';
$_['entry_cart_cron']            = '计划任务地址';
$_['help_cart_cron']             = '请在主机的计划任务（cron）中添加对此地址的请求，并附上系统访问网站的令牌。下面的示例每 10 分钟运行一次。';
$_['stat_total']                 = '总计';
$_['stat_open']                  = '活跃';
$_['stat_sent']                  = '已发送';
$_['stat_recovered']             = '已恢复';
$_['stat_expired']               = '已过期';
$_['stat_recovery_rate']         = '恢复率';

// ─── Catalog ───
$_['tab_cat_products']             = '商品';
$_['tab_cat_categories']           = '分类';
$_['tab_cat_attributes']           = '属性';
$_['tab_cat_reviews']              = '评价';
$_['tab_cat_customers']            = '客户';

$_['button_sync_catalog_all']      = '全部同步';
$_['button_sync_products']         = '同步商品';
$_['button_sync_categories']       = '同步分类';
$_['button_sync_attributes']       = '同步属性';
$_['button_sync_reviews']          = '同步评价';
$_['button_sync_customers']        = '同步客户';

$_['entry_sync_enabled']           = '同步';
$_['entry_sync_match']             = '匹配方式';
$_['entry_sync_create']            = '新建';
$_['entry_sync_update']            = '更新现有';
$_['entry_sync_missing']           = '系统中不存在的记录';
$_['entry_sync_sku']               = '网站的 SKU 字段';
$_['entry_sync_fields']            = '现有商品中要更新的字段';
$_['entry_sync_moderation']        = '由系统审核';
$_['entry_sync_auto']              = '自动';
$_['entry_sync_manual']             = '手动';
$_['entry_sync_batch']              = '每批数量';
$_['entry_sync_cron']               = '目录计划任务';

$_['help_sync_products']           = '系统传送完整的商品数据：所有语言的名称和描述、SEO 网址、价格、库存、SKU、EAN、重量、品牌、分类、选项、属性和所有图片。';
$_['help_sync_categories']         = '系统传送分类树：名称、H1 标题、描述、元标签、SEO 网址、图片、状态、排序和菜单显示。';
$_['help_sync_attributes']         = '系统传送属性组和属性名称。属性值随商品一起传送。';
$_['help_sync_reviews']            = '系统先从网站获取新评价，然后（在计划时间）发送在系统中为此网站选定的评价，不会重复。在系统中取消发布的评价会从网站删除。要让系统的评价显示在网站上，请启用"新建"。';
$_['help_sync_customers']          = '系统传送客户的姓名、电子邮件、电话、营销同意和地址。不传送密码；客户可以通过"忘记密码"登录。';
$_['help_sync_reviews_moderation'] = '在系统中批准、拒绝或删除评价，会在网站上启用或停用该评价。';
$_['help_sync_sku']                = '网站上存放 SKU 的商品字段。如果为空，则使用其他字段。';
$_['help_sync_fields']             = '仅适用于现有商品。对于新商品和"完全覆盖"，始终写入所有数据。';
$_['help_sync_match']              = '如何找到与系统记录对应的网站记录。"按系统 ID"表示网站 ID 必须与系统 ID 相同。';
$_['help_sync_missing']            = '如何处理以前从系统收到但现在系统中已不存在的记录。仅在完整同步无错误完成后执行。';
$_['help_sync_batch']              = '系统每次请求传送的记录数（10-500）。主机性能较弱时用较小的值，需要更快同步时用较大的值。';
$_['help_sync_manual']             = '使用已保存的设置开始同步。修改后请先点击"保存"。';
$_['help_sync_cron']               = '只有将此命令添加到主机的计划任务（cron）并每 5 分钟运行一次，自动同步才会生效。每个部分的间隔在其设置中指定。';

$_['text_match_map']               = '仅限已保存的关联';
$_['text_match_sku']               = '按 SKU（关联网站现有记录）';
$_['text_match_name']              = '按名称（关联网站现有记录）';
$_['text_match_email']             = '按电子邮件（关联网站现有记录）';
$_['text_match_id']                = '按系统 ID（网站 ID = 系统 ID；具有该 ID 的现有记录会被覆盖）';
$_['text_missing_disable']         = '在网站上停用';
$_['text_missing_delete']          = '从网站删除';
$_['text_missing_keep']            = '保持不变';
$_['text_missing_out_of_stock']    = '缺货（数量 0，商品保留在网站上）';
$_['text_sku_model']               = '型号 (model)';
$_['text_sku_sku']                 = 'SKU (sku)';

$_['text_field_price']             = '价格';
$_['text_field_quantity']          = '库存';
$_['text_field_status']            = '状态（启用/停用）';
$_['text_field_content']            = '名称、描述、SEO、图片、品牌';
$_['text_field_categories']         = '商品分类';
$_['text_field_options']            = '商品选项（尺寸、颜色等）';
$_['text_field_attributes']        = '商品属性';

$_['text_opt_force']               = '完全覆盖';
$_['text_opt_resume']              = '继续中断的任务';
$_['text_opt_wipe']                = '加载前删除网站的所有数据';
$_['text_wipe_prompt']             = '警告！网站上此部分的所有数据将被永久删除。请输入 DELETE 确认：';
$_['text_confirm_sync_catalog_all']= '要开始同步分类、属性、商品、评价和客户吗？';

$_['text_auto_off']                = '已停用';
$_['text_auto_15']                 = '每 15 分钟';
$_['text_auto_60']                 = '每小时';
$_['text_auto_360']                = '每 6 小时';
$_['text_auto_1440']               = '每天一次';

$_['text_run_started']             = '已启动';
$_['text_run_busy']                = '已在运行';
$_['text_run_not_supported']       = '系统不支持';

$_['column_entity']                = '数据';
$_['column_in_shop']               = '网站上';
$_['column_status']                = '状态';
$_['column_progress']              = '进度';
$_['column_counters']              = '结果';
$_['column_speed']                 = '速度 / 剩余时间';

$_['text_job_queued']              = '排队中';
$_['text_job_running']             = '运行中';
$_['text_job_done']                = '已完成';
$_['text_job_cancelled']           = '已取消';
$_['text_job_error']               = '错误';
$_['text_job_stalled']             = '已停滞（请继续）';
$_['text_job_not_started']         = '同步未开始：系统无法启动与网站的交换。请检查该部分是否已启用以及设置是否已保存。';

$_['text_cnt_created']             = '已创建';
$_['text_cnt_updated']             = '已更新';
$_['text_cnt_unchanged']           = '未变更';
$_['text_cnt_skipped']             = '已跳过';
$_['text_cnt_errors']              = '错误';
$_['text_cnt_pruned']              = '已清理不存在的记录';
$_['text_per_sec']                 = '条/秒';
$_['text_unit_h']                  = '小时';
$_['text_unit_m']                  = '分';
$_['text_unit_s']                  = '秒';

// ─── Logs ───
$_['text_no_logs']         = '暂无日志记录。';
$_['text_clear_success']   = '日志已清空。';
$_['text_confirm_clear']   = '要清空全部日志吗？';
$_['column_time']          = '时间';
$_['column_event']         = '事件';
$_['column_order']         = '订单';
$_['column_http']          = 'HTTP';
$_['column_result']        = '结果';
$_['column_message']       = '消息';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = '重复';
$_['text_log_fail']        = '错误';

// ─── Support: Module Description ───
$_['text_about_title']   = '适用于 OpenCart 3 的 Growth contour';
$_['text_about_intro']   = '此模块将您的网店与 Growth contour 系统连接。订单、付款和弃购购物车自动发送到系统，目录、评价和客户则从系统传送到网站。系统是主要数据来源，网站从中获取最新信息。';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = '订单';
$_['text_about_orders']        = '<ul><li>每个新订单都会立即发送到系统：客户、联系方式、地址、配送、付款、带选项的商品、折扣、备注和 UTM 标签。</li><li>重复发送订单不会产生重复记录。</li><li>现有订单可以一键分批发送。</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = '双向状态同步';
$_['text_about_statuses']        = '<ul><li>网站状态与系统状态相对应。</li><li>网站上的状态变更发送到系统，系统中的变更发送到网站。</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = '付款';
$_['text_about_payments']        = '<ul><li>选定的状态视为"已付款"，系统可以立即知道订单已付款。</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = '弃购购物车';
$_['text_about_cart']        = '<ul><li>模块记录客户的购物车以及结账时填写的联系方式。</li><li>弃购购物车发送到系统用于提醒。可以设置无操作时间、最低金额、访客购物车以及是否要求联系方式或同意。</li><li>提醒中的链接会在网站上恢复购物车。下单后，购物车自动标记为已恢复。</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = '目录：系统 → 网站';
$_['text_about_catalog']        = '<ul><li><b>分类</b> - 分类树、名称、H1 标题、描述、元标签、SEO 网址、图片、状态、排序和菜单。</li><li><b>商品</b> - 所有语言的名称和描述、SEO 网址、价格、库存、SKU、EAN、重量、品牌、分类和所有图片。</li><li><b>选项</b> - 类型、值、价格、数量、重量和积分；百分比加价会换算为金额。</li><li><b>属性</b> - 每种语言的组、名称和商品值：列表、带单位的数字、日期和文本。</li><li><b>评价</b> - 不重复地显示在网站上；系统中的审核会启用或停用评价。</li><li><b>客户</b> - 姓名、电子邮件、电话、营销同意以及含国家和地区的地址。网站的客户 ID 会返回系统。</li><li>对于 ocStore，还会填写 H1 标题和商品主分类。</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = '同步模式';
$_['text_about_modes']        = '<ul><li><b>匹配方式</b>：按系统 ID（网站 ID = 系统 ID）、SKU、名称、电子邮件，或仅按已保存的关联。</li><li><b>新建</b>和<b>更新现有</b>可为每个部分单独设置。</li><li><b>系统中不存在的记录</b> - 停用、删除或保持不变。</li><li><b>完全覆盖</b> - 即使没有变化也写入所有数据。</li><li><b>加载前删除网站的所有数据</b> - 首次加载前清除演示数据。</li><li>只传送有变更的记录，因此后续同步只需几秒钟。</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = '进度、取消和继续';
$_['text_about_progress']        = '<ul><li>同步分批进行，适用于数百万商品。</li><li>表格显示进度、已创建、已更新和已跳过的记录、错误、速度和预计剩余时间。</li><li>同步可以取消，并从停止处继续。</li><li>中断的批次会自动重试。</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = '自动计划';
$_['text_about_auto']        = '<ul><li>每个部分有自己的间隔：15 分钟、一小时、六小时或一天。</li><li>通过主机的计划任务运行。</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = '安全';
$_['text_about_security']        = '<ul><li>双向交换均由访问令牌和带防重放保护的数字签名请求保护。</li><li>更换令牌无需停机：在您完成更换之前，旧令牌仍然有效。</li><li>图片只从您系统的地址下载。</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = '日志';
$_['text_about_logs']        = '<ul><li>每次订单发送都会连同结果和错误信息记入日志。</li></ul>';

$_['text_start_title']  = '快速入门';
$_['text_start_steps']  = '<ol><li>在 Growth contour 中为 OpenCart 平台创建集成，并填写网站地址。</li><li>从模块复制"系统访问网站的令牌"，粘贴到 Growth contour 的集成设置中。</li><li>在系统中为此集成创建令牌，粘贴到模块的"系统访问令牌"字段。填写系统地址和集成 ID。</li><li>在"订单"标签页中启用订单发送并对应状态。</li><li>在"目录"标签页中启用所需部分，选择同步模式，然后点击"全部同步"。</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = '联系我们';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = '业务委托与合作';
$_['text_contact_sales_text']      = '配置、开发、合作和一般咨询。';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = '支持';
$_['text_contact_support_text']    = '关于系统使用和配置的问题。';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = '报告错误';
$_['text_contact_bugs_text']       = '有什么无法正常工作？请直接联系我们的开发人员。';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = '安全';
$_['text_contact_security_text']   = '发现漏洞？请在公开之前私下告知我们。';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = '您没有修改 Growth contour 设置的权限。';
$_['error_credentials']    = '请先在"设置"标签页填写"系统地址"和"系统访问令牌"并保存。';
$_['error_pull']           = '无法获取状态（HTTP %s）：%s';
$_['error_wipe_confirm']   = '删除未确认。';
$_['error_connection']     = '无法连接到服务器。';
$_['error_generic']        = '错误。';

// ─── Import to System ───
$_['tab_import']                 = '导入到系统';
$_['text_imp_intro']             = '将此网站的商品导入 Growth contour。请先进行"模拟"，查看将传送哪些内容以及如何传送。然后用少量商品进行"试导入"（可以完全撤销），最后再运行"完整"导入。';
$_['text_imp_settings']          = '导入内容与方式';
$_['entry_imp_mode']             = '模式';
$_['text_imp_mode_dry']          = '模拟';
$_['text_imp_mode_trial']        = '试导入（N 个商品）';
$_['text_imp_mode_full']         = '完整';
$_['help_imp_mode']              = '模拟不写入任何数据：它匹配商品，按所有商品规则检查并显示结果。试导入会真正导入指定数量的商品，检查后可一键撤销。';
$_['entry_imp_limit']            = '数量 / ID';
$_['placeholder_imp_ids']        = '网站商品 ID，用逗号分隔（可选）';
$_['help_imp_limit']             = '要处理多少商品（0 = 全部）。如果指定了 ID，则只处理这些网站商品。';
$_['entry_imp_match']            = '在系统中查找商品';
$_['column_imp_site_field']      = '网站字段';
$_['column_imp_crm_field']       = '系统字段';
$_['button_imp_add_rule']        = '添加规则';
$_['text_imp_rule_link']         = '现有关联';
$_['help_imp_match']             = '规则从上到下检查。应用第一条恰好找到一个商品的规则。如果找到多个，该行标记为错误，商品不会更改。这样，拥有相同商品的第二个网站会关联到现有记录，而不会产生重复。';
$_['error_imp_rules']            = '请至少添加一条查找规则。';
$_['entry_imp_new']              = '系统中未找到时';
$_['text_imp_new_create']        = '创建新商品';
$_['text_imp_new_skip']          = '跳过';
$_['text_imp_status_draft']      = '状态：草稿';
$_['text_imp_status_active']     = '状态：启用';
$_['text_imp_status_site']       = '状态：与网站相同';
$_['text_imp_sku_sku']           = '系统 SKU = 网站 SKU';
$_['text_imp_sku_model']         = '系统 SKU = 网站型号';
$_['text_imp_sku_none']          = 'SKU：按系统设置';
$_['entry_imp_match_found']      = '系统中找到时';
$_['text_imp_match_link']        = '仅关联';
$_['text_imp_match_update']      = '关联并更新';
$_['text_imp_upd_price']         = '价格';
$_['text_imp_upd_stock']         = '库存';
$_['text_imp_upd_status']        = '状态';
$_['text_imp_upd_content']       = '商品内容：';
$_['text_imp_upd_names']         = '名称、描述、SEO';
$_['text_imp_upd_codes']         = '代码（型号、EAN 等）';
$_['text_imp_upd_brand']         = '制造商';
$_['text_imp_upd_categories']    = '分类';
$_['text_imp_upd_images']        = '图片';
$_['text_imp_upd_attributes']    = '属性';
$_['text_imp_upd_options']       = '选项';
$_['text_imp_content_fill']      = '仅填写空字段';
$_['text_imp_content_overwrite'] = '用网站数据替换（分类会追加）';
$_['entry_imp_content']          = '基础资料和图片';
$_['text_imp_cat_path']          = '分类：按路径查找或创建';
$_['text_imp_cat_match']         = '分类：仅查找现有';
$_['text_imp_cat_none']          = '分类：不导入';
$_['text_imp_brand_create']      = '制造商：查找或创建';
$_['text_imp_brand_match']       = '制造商：仅查找现有';
$_['text_imp_brand_none']        = '制造商：不导入';
$_['text_imp_images']            = '下载图片';
$_['text_imp_link_site']         = '在网站上保存关联';
$_['entry_imp_dict']             = '属性和选项';
$_['text_imp_attr_create']       = '属性：按名称查找或创建';
$_['text_imp_attr_match']        = '属性：仅查找现有';
$_['text_imp_attr_none']         = '属性：不导入';
$_['text_imp_opt_create']        = '选项：按名称查找或创建';
$_['text_imp_opt_match']         = '选项：仅查找现有';
$_['text_imp_opt_none']          = '选项：不导入';
$_['text_imp_related']           = '相关商品';
$_['entry_imp_warehouse']        = '库存仓库';
$_['text_imp_no_warehouse']      = '- 不导入库存 -';
$_['entry_imp_langs']            = '语言';
$_['entry_imp_groups']           = '客户组';
$_['help_imp_groups']            = '用于促销、批量折扣和奖励积分。* 表示网站的默认组（通常为"所有客户"）。';
$_['text_imp_auto']              = '自动';
$_['text_imp_group_all']         = '所有客户';
$_['text_imp_group_skip']        = '- 不导入 -';
$_['button_imp_start']           = '开始';
$_['button_imp_save']            = '保存设置';
$_['text_imp_saved']             = '导入设置已保存。';
$_['text_imp_started']           = '已启动，任务编号 %s';
$_['text_imp_confirm_full']      = '要开始将网站所有商品完整导入系统吗？';
$_['text_imp_confirm_rollback']  = '要撤销此任务吗？已创建的商品将移到回收站，已更改的价格、库存和状态将恢复，新关联以及导入时创建的空分类和制造商将被删除。';
$_['text_imp_progress']          = '进度与历史';
$_['button_imp_cancel']           = '停止';
$_['button_imp_resume']           = '继续';
$_['button_imp_rollback']         = '撤销';
$_['button_imp_report']           = '报告';
$_['button_imp_refresh']          = '刷新';
$_['column_imp_mode']             = '模式';
$_['column_imp_status']           = '状态';
$_['column_imp_processed']        = '已处理';
$_['column_imp_result']           = '结果';
$_['column_imp_date']             = '创建时间';
$_['text_imp_st_queued']          = '排队中';
$_['text_imp_st_running']         = '运行中';
$_['text_imp_st_done']             = '已完成';
$_['text_imp_st_failed']           = '失败';
$_['text_imp_st_cancelled']        = '已停止';
$_['text_imp_st_interrupted']      = '已中断';
$_['text_imp_st_rolling_back']     = '正在撤销…';
$_['text_imp_st_rolled_back']      = '已撤销';
$_['text_imp_cnt_created']         = '已创建';
$_['text_imp_cnt_linked']          = '已关联';
$_['text_imp_cnt_updated']         = '已更新';
$_['text_imp_cnt_skipped']         = '已跳过';
$_['text_imp_cnt_errors']          = '错误';
$_['text_imp_cnt_warnings']        = '有警告';
$_['text_imp_report']              = '商品报告';
$_['text_imp_all']                 = '全部';
$_['text_imp_act_create']          = '新增';
$_['text_imp_act_link']            = '关联';
$_['text_imp_act_update']          = '更新';
$_['text_imp_act_skip']            = '跳过';
$_['text_imp_act_error']           = '错误';
$_['text_imp_warnings']            = '警告';
$_['placeholder_imp_search']      = 'ID、SKU 或名称';
$_['column_imp_site_id']          = '网站 ID';
$_['column_imp_sku']              = 'SKU';
$_['column_imp_name']             = '名称';
$_['column_imp_action']           = '操作';
$_['column_imp_matched']          = '匹配依据';
$_['column_imp_crm_id']           = '系统商品';
$_['column_imp_message']          = '详情';
$_['text_imp_preview']            = '在系统中的显示效果';
$_['text_imp_none']               = '无数据';
$_['error_imp_scope']             = '访问令牌没有"从网站导入商品到系统"权限。请在系统的 设置 → API 令牌 中启用。';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = '安全启动';
$_['text_about_safe']            = '<ul><li>安装后一切均为停用状态：订单、购物车和目录交换都不运行，网站不会有任何变化。</li><li>启用所需部分，然后点击页面顶部的"保存"：所有标签页一次性保存，无需重新加载。</li><li>"系统中不存在的记录"默认为"保持不变"：网站商品不会被停用或删除。</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = '将网站商品导入系统';
$_['text_about_import']          = '<ul><li>将网站现有商品传送到系统：名称、描述、SEO、价格、库存、代码、制造商、分类、图片、属性、选项和相关商品。</li><li>按规则（关联、SKU、型号、EAN…）在系统中查找商品：拥有相同商品的第二个网站会关联到现有记录，不会产生重复。</li><li>"模拟"可提前显示结果；少量商品的"试导入"可一键撤销。</li><li>每个商品的报告：创建、关联、更新或跳过了什么，以及原因。</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = '配送';
$_['text_about_delivery']        = '<ul><li>结账时，模块保存配送快照：订单、会话和表单字段，即使配送模块（包括加密模块）没有将其写入订单。</li><li>解析规则确定承运商、服务类型、城市、网点或快递柜。对于 Nova Poshta，会在网站的 Nova Poshta 模块数据表中查找 ref。</li><li>规则可以在任意订单上测试，现有订单可以重新解析。</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = '与系统的连接';
$_['button_check_connection']  = '检查连接';
$_['help_check_connection']    = '检查上方字段中的系统地址和访问令牌（保存前即可使用）：系统是否响应、令牌是否被接受、此网站是否被允许。';
$_['text_check_ok']            = '已连接：系统在 %s 毫秒内响应，令牌已被接受。系统中的订单状态数：%s。';
$_['error_check_empty']        = '请填写"系统地址"和"系统访问令牌"。';
$_['error_check_domain']       = '系统地址必须以 https:// 开头（例如 https://demo.growthcontour.com）。';
$_['error_check_network']      = '无法连接到 %s：%s。请检查系统地址以及网站服务器能否访问互联网（防火墙、SSL 证书）。';
$_['error_check_auth']         = '系统拒绝了请求（HTTP %s）：%s。请检查访问令牌、其权限以及此网站的地址是否在令牌允许的域名中。';
$_['error_check_404']          = '在 %s 未找到系统（HTTP 404）。请检查地址：末尾不应包含路径。';
$_['error_check_http']         = '系统返回 HTTP 错误 %s：%s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = '单个订单';
$_['placeholder_send_order']   = '订单 ID';
$_['button_send_order']        = '发送';
$_['help_send_order']          = '将网站上此 ID 的订单发送到系统：新订单，或在修正错误后重新发送。不会产生重复。';
$_['text_send_order_ok']       = '订单 %s 已发送并被系统接受。';
$_['text_send_order_dup']      = '订单 %s 已存在于系统中：数据已更新，未创建重复。';
$_['error_send_order_missing'] = '在网站上未找到订单 %s。';
$_['error_send_order_push']    = '网站无法开始发送（HTTP %s）。详情：%s。HTTP 401 - "系统访问网站的令牌"不匹配；HTTP 0 - 服务器无法访问自身（DNS、Cloudflare、防火墙、SSL）：请将详情发送给您的主机服务商。';
$_['error_send_order_nolog']   = '订单 %s 未发送：模块没有联系系统。请查看上方"订单发送检查"的各项。';
$_['error_send_order_failed']  = '订单 %s 未被接受（HTTP %s）：%s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = '订单发送检查';
$_['diag_module_ok']       = '模块已启用。';
$_['diag_module_bad']      = '模块已停用：请在"设置"标签页启用并点击"保存"。';
$_['diag_orders_ok']       = '订单发送已启用。';
$_['diag_orders_bad']      = '订单发送已停用：请在上方启用并点击"保存"。';
$_['diag_creds_ok']        = '系统地址和系统访问令牌已填写。';
$_['diag_creds_bad']       = '缺少"系统地址"或"系统访问令牌"（"设置"标签页）。';
$_['diag_events_ok']       = 'OpenCart 订单事件已注册并启用。';
$_['diag_events_bad']      = 'OpenCart 事件缺失或已停用：%s。没有这些事件，订单不会发送。请点击"保存"，模块会恢复它们。';
$_['diag_files_ok']        = '模块文件都在网站上，并且来自同一个安装包。';
$_['diag_files_missing']   = '网站上缺少模块文件：%s。请从模块安装包上传。';
$_['diag_files_mismatch']  = '模块文件来自不同的安装包：网站控制器（catalog/controller/extension/module/growthcontour.php）调用配送快照，但网站模型（catalog/model/extension/module/growthcontour.php）没有此方法。因此发送订单时结账会中断。请上传同一安装包中的模型。';
$_['diag_last_none']       = '尚未发送任何订单。请在网站上下一个测试订单，然后点击"保存"或重新加载页面：结果会显示在这里。';
$_['diag_last_ok']         = '最近一次发送：%s，订单 %s - 系统已接受。';
$_['diag_last_bad']        = '最近一次发送：%s，订单 %s - 错误：%s。详情见"日志"标签页。';

// ─── Delivery ───
$_['tab_delivery']               = '配送';
$_['text_delivery_intro']        = '结账时，模块保存配送快照：订单字段以及与配送有关的会话和表单数据。这样，即使配送模块（包括加密模块）没有将其写入订单，数据也不会丢失。随后按以下规则解析快照：承运商、服务类型、城市、带 ref 的网点或快递柜。对于 Nova Poshta，会在网站的 Nova Poshta 模块数据表中自动查找 ref：按快照中的 UUID，或按编号"№123"和城市。';
$_['text_delivery_rules']        = '解析规则 (JSON)';
$_['help_delivery_rules']        = '规则数组；应用第一条与配送代码（<code>shipping_code</code>）匹配的规则。<br><code>match</code> - 精确代码（<code>novaposhta.poshtomat</code>）或正则表达式（<code>/^novaposhta\\./</code>）；<br><code>carrier</code> - 承运商（<code>novaposhta</code>）；<code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>；<br><code>fields</code> - 取值位置：<code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>。来源：<code>order.shipping_address_1</code>、<code>session.key.key</code>、<code>post.key</code>；带正则表达式 - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code>（第 1 组）；多个 - 用 <code>||</code> 分隔（取第一个非空值）；常量 - <code>=text</code>。<br><code>auto: false</code> - 关闭在 Nova Poshta 数据表中自动查找 ref。<code>session</code> / <code>post</code> 的路径可用下方列表中的"快照"按钮查看。';
$_['help_delivery_save']         = '规则通过页面顶部的"保存"按钮与其他设置一起保存。';
$_['entry_delivery_test']        = '测试订单编号';
$_['button_delivery_test']       = '测试';
$_['entry_delivery_reparse']     = '重新解析最近的订单';
$_['button_delivery_reparse']    = '重新解析';
$_['text_delivery_recent']       = '最近的订单';
$_['text_delivery_all']          = '全部';
$_['text_delivery_st_ok']        = '完整';
$_['text_delivery_st_partial']   = '部分';
$_['text_delivery_st_empty']     = '空';
$_['text_delivery_st_none']      = '非配送服务';
$_['text_delivery_empty_list']   = '无数据';
$_['button_delivery_raw']        = '快照';
$_['column_delivery_method']     = '方式';
$_['column_delivery_status']     = '状态';
$_['column_delivery_city']       = '城市';
$_['column_delivery_point']      = '网点 / 地址';
$_['column_delivery_found']      = '匹配依据';
$_['text_delivery_saved']        = '规则已保存。点击"重新解析"可将其应用于现有订单。';
$_['text_delivery_reparsed']     = '已重新解析的订单：%s';
$_['error_delivery_rules']       = '规则错误：%s';
$_['error_delivery_order']       = '未找到订单。';

// ─── Import to System: save hint ───
$_['help_imp_save']              = '导入设置通过页面顶部的"保存"按钮与其他设置一起保存，开始导入时也会自动保存。';

// Orders queue
$_['diag_queue_bad'] = '被拒绝的订单：%d（%s）。请在日志中查看原因，然后按编号重新发送';
$_['diag_queue_wait'] = '等待重试的订单：%d。将自动发送';
$_['diag_queue_ok'] = '队列中没有订单';
$_['text_sync_all_waiting'] = '系统尚未接受的订单：%d。原因见日志。它们保留在队列中，并会自动重新发送。';

// Order state from the system
$_['entry_show_info'] = '在订单中向客户显示';
$_['help_show_info'] = '系统会发送订单的付款状态、运单号和序列号（IMEI）。勾选的内容会显示在客户账户的订单页面上。后台的订单页面始终显示全部内容。请在系统的集成设置中启用向网站发送订单变更。';
$_['text_show_payment'] = '付款状态';
$_['text_show_shipments'] = '运单号和包裹状态';
$_['text_show_serials'] = '序列号、IMEI';
