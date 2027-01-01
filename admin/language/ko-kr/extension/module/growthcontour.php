<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = '확장 기능';
$_['text_success']         = 'Growth contour 설정이 저장되었습니다.';
$_['text_edit']            = 'Growth contour 설정';
$_['text_enabled']         = '사용';
$_['text_disabled']        = '사용 안 함';
$_['text_none']            = '--- 없음 ---';
$_['text_ok']              = '완료';
$_['text_never']           = '없음';

// Tabs
$_['tab_settings']         = '설정';
$_['tab_orders']           = '주문';
$_['tab_cart']             = '방치된 장바구니';
$_['tab_catalog']          = '카탈로그';
$_['tab_support']          = '지원';
$_['tab_logs']             = '로그';

// Buttons
$_['button_copy']          = '복사';
$_['button_regenerate']    = '새 키 생성';
$_['button_revoke_old']    = '키 교체 완료';
$_['button_sync_statuses'] = '시스템에서 상태 가져오기';
$_['button_sync_all']      = '모든 주문을 시스템으로 전송';
$_['button_refresh_logs']  = '새로고침';
$_['button_clear_logs']    = '로그 지우기';
$_['button_cancel_sync']   = '취소';

// ─── Settings ───
$_['entry_status']             = '모듈';
$_['entry_domain']             = '시스템 주소';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = '사용 중인 Growth contour 시스템의 주소입니다. 예: https://demo.growthcontour.com';
$_['entry_token']              = '시스템 접근 토큰';
$_['help_token']               = 'Growth contour가 이 상점에 발급한 토큰입니다(설정 → API 토큰). 모듈은 이 토큰으로 주문과 장바구니를 전송하고 카탈로그 동기화를 시작합니다. 동기화를 시작하려면 토큰에 "데이터 읽기" 권한이 필요합니다.';
$_['entry_integration']        = '연동 ID';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'Growth contour에서 이 상점의 연동 ID입니다(설정 → 연동).';
$_['entry_inbound_token']      = '시스템의 사이트 접근 토큰';
$_['help_inbound_token']       = 'Growth contour는 이 토큰으로 사이트에 접속하여 상태 변경과 카탈로그 데이터를 전달합니다. Growth contour의 연동 설정(사이트 토큰 입력란)에 복사하세요. 모듈을 설치할 때 자동으로 생성됩니다.';
$_['text_rotation_active']     = '키 교체가 진행 중입니다. 이전 키도 아직 사용할 수 있습니다. 새 키를 시스템에 입력한 후 "키 교체 완료"를 클릭하세요.';
$_['text_confirm_regenerate']  = '새 키를 생성할까요? 교체를 완료할 때까지 이전 키도 작동하지만, 새 키를 Growth contour에 입력해야 합니다.';
$_['text_token_regenerated']   = '새 키가 생성되었습니다. Growth contour의 연동 설정에 입력하세요.';
$_['text_confirm_revoke_old']  = '이전 키를 폐기할까요? 이후에는 새 키만 사용할 수 있습니다.';
$_['text_old_revoked']         = '이전 키가 폐기되었습니다. 키 교체가 완료되었습니다.';

// ─── Orders ───
$_['entry_send_status']     = '주문을 시스템으로 전송';
$_['help_send_status']      = '사이트의 모든 새 주문과 주문 상태 변경은 즉시 Growth contour로 전송됩니다.';
$_['entry_sync_all']        = '기존 주문';
$_['help_sync_all']         = '사이트의 기존 주문을 모두 나누어 시스템으로 전송합니다. 다시 전송해도 중복이 생기지 않습니다.';
$_['text_confirm_sync_all'] = '모든 주문을 Growth contour로 전송할까요? 데이터베이스가 크면 시간이 걸릴 수 있습니다.';
$_['text_sync_all_done']    = '완료되었습니다. 모든 주문이 전송되었습니다.';
$_['entry_status_map']      = '상태: 사이트 → 시스템';
$_['help_status_map']       = '"시스템에서 상태 가져오기"를 클릭한 다음 사이트의 각 상태에 해당하는 시스템 상태를 선택하세요.';
$_['text_pull_success']     = '가져온 상태: %s.';
$_['entry_status_map_in']   = '상태: 시스템 → 사이트';
$_['help_status_map_in']    = 'Growth contour에서 주문 상태가 바뀌면 이 표의 해당 상태가 사이트에 적용됩니다.';
$_['entry_paid_statuses']   = '결제 완료 상태';
$_['help_paid_statuses']    = '주문이 결제되었음을 나타내는 사이트 상태를 선택하세요. 결제 상태는 시스템으로 전송됩니다.';
$_['column_oc_status']      = '사이트 상태';
$_['column_crm_status']     = '시스템 상태';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = '방치된 장바구니 전송';
$_['help_cart_enabled']          = '방치된 장바구니는 고객에게 알림을 보낼 수 있도록 일정에 따라 Growth contour로 전송됩니다.';
$_['entry_cart_threshold']       = '방치로 간주하는 시간(분)';
$_['help_cart_threshold']        = '활동 없이 몇 분이 지나면 장바구니를 방치된 것으로 간주할지 정합니다.';
$_['entry_cart_max_age']         = '장바구니 최대 경과 시간(시간)';
$_['help_cart_max_age']          = '이보다 오래된 장바구니는 전송되지 않습니다.';
$_['entry_cart_min_amount']      = '장바구니 최소 금액';
$_['help_cart_min_amount']       = '금액이 이보다 적은 장바구니는 전송되지 않습니다.';
$_['entry_cart_batch']           = '1회 실행당 장바구니 수';
$_['help_cart_batch']            = '스케줄러를 한 번 실행할 때 처리할 장바구니 수입니다(1-200).';
$_['entry_cart_guests']          = '비회원 장바구니';
$_['help_cart_guests']           = '연락처를 입력한 경우 계정이 없는 고객의 장바구니도 전송합니다.';
$_['entry_cart_require_contact'] = '연락처가 있는 경우만';
$_['help_cart_require_contact']  = '이메일이나 전화번호가 있는 장바구니만 전송합니다.';
$_['entry_cart_require_consent'] = '마케팅 동의가 있는 경우만';
$_['help_cart_require_consent']  = '메시지 수신에 동의한 고객의 장바구니만 전송합니다.';
$_['entry_cart_cron']            = '스케줄러 주소';
$_['help_cart_cron']             = '시스템의 사이트 접근 토큰을 포함하여 이 주소에 대한 요청을 호스팅 스케줄러(cron)에 추가하세요. 아래 예시는 10분마다 실행됩니다.';
$_['stat_total']                 = '전체';
$_['stat_open']                  = '활성';
$_['stat_sent']                  = '전송됨';
$_['stat_recovered']             = '복구됨';
$_['stat_expired']               = '만료됨';
$_['stat_recovery_rate']         = '복구율';

// ─── Catalog ───
$_['tab_cat_products']             = '상품';
$_['tab_cat_categories']           = '카테고리';
$_['tab_cat_attributes']           = '속성';
$_['tab_cat_reviews']              = '리뷰';
$_['tab_cat_customers']            = '고객';

$_['button_sync_catalog_all']      = '모두 동기화';
$_['button_sync_products']         = '상품 동기화';
$_['button_sync_categories']       = '카테고리 동기화';
$_['button_sync_attributes']       = '속성 동기화';
$_['button_sync_reviews']          = '리뷰 동기화';
$_['button_sync_customers']        = '고객 동기화';

$_['entry_sync_enabled']           = '동기화';
$_['entry_sync_match']             = '연결 기준';
$_['entry_sync_create']            = '새로 만들기';
$_['entry_sync_update']            = '기존 항목 업데이트';
$_['entry_sync_missing']           = '시스템에 없는 항목';
$_['entry_sync_sku']               = '사이트의 SKU 필드';
$_['entry_sync_fields']            = '기존 상품에서 업데이트할 필드';
$_['entry_sync_moderation']        = '시스템에서 검토';
$_['entry_sync_auto']              = '자동';
$_['entry_sync_manual']             = '수동';
$_['entry_sync_batch']              = '묶음 크기';
$_['entry_sync_cron']               = '카탈로그 스케줄러';

$_['help_sync_products']           = '시스템은 상품의 모든 데이터를 전달합니다: 모든 언어의 이름과 설명, SEO URL, 가격, 재고 수량, SKU, EAN, 무게, 브랜드, 카테고리, 옵션, 속성, 모든 이미지.';
$_['help_sync_categories']         = '시스템은 카테고리 트리를 전달합니다: 이름, H1 제목, 설명, 메타 태그, SEO URL, 이미지, 상태, 정렬 순서, 메뉴 표시 여부.';
$_['help_sync_attributes']         = '시스템은 속성 그룹과 속성 이름을 전달합니다. 속성 값은 상품과 함께 전달됩니다.';
$_['help_sync_reviews']            = '먼저 시스템이 사이트에서 새 리뷰를 가져온 다음, 시스템에서 이 사이트용으로 선택한 리뷰를 (예약된 시간에) 중복 없이 전송합니다. 시스템에서 게시를 취소한 리뷰는 사이트에서 삭제됩니다. 시스템의 리뷰가 사이트에 표시되도록 하려면 "새로 만들기"를 켜세요.';
$_['help_sync_customers']          = '시스템은 고객의 이름, 이메일, 전화번호, 마케팅 동의, 주소를 전달합니다. 비밀번호는 전달되지 않으며, 고객은 "비밀번호 찾기"로 로그인할 수 있습니다.';
$_['help_sync_reviews_moderation'] = '시스템에서 리뷰를 승인, 거부 또는 삭제하면 사이트에서 해당 리뷰가 켜지거나 꺼집니다.';
$_['help_sync_sku']                = 'SKU가 저장되는 사이트의 상품 필드입니다. 비어 있으면 다른 필드를 사용합니다.';
$_['help_sync_fields']             = '기존 상품에만 적용됩니다. 새 상품과 "전체 덮어쓰기"의 경우 항상 모든 데이터를 기록합니다.';
$_['help_sync_match']              = '시스템의 항목에 해당하는 사이트 항목을 찾는 방법입니다. "시스템 ID 기준"은 사이트 ID가 시스템 ID와 같아야 함을 의미합니다.';
$_['help_sync_missing']            = '이전에 시스템에서 받았지만 지금은 시스템에 없는 항목을 처리하는 방법입니다. 오류 없이 전체 동기화가 완료된 후에만 실행됩니다.';
$_['help_sync_batch']              = '시스템이 한 번의 요청으로 전달하는 항목 수입니다(10-500). 호스팅 성능이 낮으면 작게, 더 빠른 동기화를 원하면 크게 설정하세요.';
$_['help_sync_manual']             = '저장된 설정으로 동기화를 시작합니다. 변경한 후에는 먼저 "저장"을 클릭하세요.';
$_['help_sync_cron']               = '자동 동기화는 이 명령을 호스팅 스케줄러(cron)에 추가하고 5분마다 실행해야만 작동합니다. 각 섹션의 간격은 해당 섹션의 설정에서 지정합니다.';

$_['text_match_map']               = '저장된 연결만';
$_['text_match_sku']               = 'SKU 기준(사이트의 기존 항목과 연결)';
$_['text_match_name']              = '이름 기준(사이트의 기존 항목과 연결)';
$_['text_match_email']             = '이메일 기준(사이트의 기존 항목과 연결)';
$_['text_match_id']                = '시스템 ID 기준(사이트 ID = 시스템 ID, 같은 ID의 기존 항목은 덮어씀)';
$_['text_missing_disable']         = '사이트에서 끄기';
$_['text_missing_delete']          = '사이트에서 삭제';
$_['text_missing_keep']            = '변경하지 않음';
$_['text_missing_out_of_stock']    = '품절 처리(수량 0, 상품은 사이트에 유지)';
$_['text_sku_model']               = '모델 (model)';
$_['text_sku_sku']                 = 'SKU (sku)';

$_['text_field_price']             = '가격';
$_['text_field_quantity']          = '재고 수량';
$_['text_field_status']            = '상태(사용/사용 안 함)';
$_['text_field_content']            = '이름, 설명, SEO, 이미지, 브랜드';
$_['text_field_categories']         = '상품 카테고리';
$_['text_field_options']            = '상품 옵션(크기, 색상 등)';
$_['text_field_attributes']        = '상품 속성';

$_['text_opt_force']               = '전체 덮어쓰기';
$_['text_opt_resume']              = '중단된 작업 재개';
$_['text_opt_wipe']                = '불러오기 전에 사이트의 모든 데이터 삭제';
$_['text_wipe_prompt']             = '경고! 사이트에서 이 섹션의 모든 데이터가 영구적으로 삭제됩니다. 확인하려면 DELETE를 입력하세요:';
$_['text_confirm_sync_catalog_all']= '카테고리, 속성, 상품, 리뷰, 고객 동기화를 시작할까요?';

$_['text_auto_off']                = '사용 안 함';
$_['text_auto_15']                 = '15분마다';
$_['text_auto_60']                 = '1시간마다';
$_['text_auto_360']                = '6시간마다';
$_['text_auto_1440']               = '하루에 한 번';

$_['text_run_started']             = '시작됨';
$_['text_run_busy']                = '이미 실행 중';
$_['text_run_not_supported']       = '시스템에서 지원하지 않음';

$_['column_entity']                = '데이터';
$_['column_in_shop']               = '사이트';
$_['column_status']                = '상태';
$_['column_progress']              = '진행률';
$_['column_counters']              = '결과';
$_['column_speed']                 = '속도 / 남은 시간';

$_['text_job_queued']              = '대기 중';
$_['text_job_running']             = '실행 중';
$_['text_job_done']                = '완료됨';
$_['text_job_cancelled']           = '취소됨';
$_['text_job_error']               = '오류';
$_['text_job_stalled']             = '멈춤(재개하세요)';
$_['text_job_not_started']         = '동기화가 시작되지 않았습니다. 시스템이 사이트와 교환을 시작하지 못했습니다. 섹션이 켜져 있고 설정이 저장되었는지 확인하세요.';

$_['text_cnt_created']             = '생성';
$_['text_cnt_updated']             = '업데이트';
$_['text_cnt_unchanged']           = '변경 없음';
$_['text_cnt_skipped']             = '건너뜀';
$_['text_cnt_errors']              = '오류';
$_['text_cnt_pruned']              = '없는 항목 정리';
$_['text_per_sec']                 = '건/초';
$_['text_unit_h']                  = '시간';
$_['text_unit_m']                  = '분';
$_['text_unit_s']                  = '초';

// ─── Logs ───
$_['text_no_logs']         = '아직 로그가 없습니다.';
$_['text_clear_success']   = '로그를 지웠습니다.';
$_['text_confirm_clear']   = '로그를 모두 지울까요?';
$_['column_time']          = '시간';
$_['column_event']         = '이벤트';
$_['column_order']         = '주문';
$_['column_http']          = 'HTTP';
$_['column_result']        = '결과';
$_['column_message']       = '메시지';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = '중복';
$_['text_log_fail']        = '오류';

// ─── Support: Module Description ───
$_['text_about_title']   = 'OpenCart 3용 Growth contour';
$_['text_about_intro']   = '이 모듈은 온라인 상점을 Growth contour 시스템에 연결합니다. 주문, 결제, 방치된 장바구니는 자동으로 시스템에 전송되고 카탈로그, 리뷰, 고객은 시스템에서 사이트로 전달됩니다. 시스템이 데이터의 기준이며 사이트는 시스템에서 최신 정보를 받습니다.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = '주문';
$_['text_about_orders']        = '<ul><li>모든 새 주문은 즉시 시스템으로 전송됩니다: 고객, 연락처, 주소, 배송, 결제, 옵션이 포함된 상품, 할인, 메모, UTM 태그.</li><li>주문을 다시 전송해도 중복이 생기지 않습니다.</li><li>기존 주문은 버튼 하나로 나누어 전송할 수 있습니다.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = '양방향 상태 동기화';
$_['text_about_statuses']        = '<ul><li>사이트 상태를 시스템 상태에 대응시킵니다.</li><li>사이트의 상태 변경은 시스템으로, 시스템의 변경은 사이트로 전송됩니다.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = '결제';
$_['text_about_payments']        = '<ul><li>선택한 상태는 "결제됨"으로 처리되므로 시스템이 주문의 결제 여부를 바로 알 수 있습니다.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = '방치된 장바구니';
$_['text_about_cart']        = '<ul><li>모듈은 고객의 장바구니와 결제 과정에서 입력한 연락처를 기록합니다.</li><li>방치된 장바구니는 알림을 위해 시스템으로 전송됩니다. 활동 없는 시간, 최소 금액, 비회원 장바구니, 연락처나 동의 필요 여부를 설정할 수 있습니다.</li><li>알림의 링크를 누르면 사이트의 장바구니가 복원됩니다. 주문이 완료되면 장바구니는 자동으로 복구됨으로 표시됩니다.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = '카탈로그: 시스템 → 사이트';
$_['text_about_catalog']        = '<ul><li><b>카테고리</b> - 트리, 이름, H1 제목, 설명, 메타 태그, SEO URL, 이미지, 상태, 정렬 순서, 메뉴.</li><li><b>상품</b> - 모든 언어의 이름과 설명, SEO URL, 가격, 재고 수량, SKU, EAN, 무게, 브랜드, 카테고리, 모든 이미지.</li><li><b>옵션</b> - 유형, 값, 가격, 수량, 무게, 포인트. 비율 추가 금액은 금액으로 환산됩니다.</li><li><b>속성</b> - 각 언어의 그룹, 이름, 상품 값: 목록, 단위가 있는 숫자, 날짜, 텍스트.</li><li><b>리뷰</b> - 중복 없이 사이트에 표시되며 시스템의 검토에 따라 켜지거나 꺼집니다.</li><li><b>고객</b> - 이름, 이메일, 전화번호, 마케팅 동의, 국가와 지역이 포함된 주소. 사이트의 고객 ID는 시스템으로 반환됩니다.</li><li>ocStore의 경우 H1 제목과 상품의 기본 카테고리도 입력됩니다.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = '동기화 모드';
$_['text_about_modes']        = '<ul><li><b>연결 기준</b>: 시스템 ID(사이트 ID = 시스템 ID), SKU, 이름, 이메일 또는 저장된 연결만.</li><li><b>새로 만들기</b>와 <b>기존 항목 업데이트</b>는 섹션마다 따로 설정합니다.</li><li><b>시스템에 없는 항목</b> - 끄기, 삭제 또는 변경하지 않음.</li><li><b>전체 덮어쓰기</b> - 변경되지 않았더라도 모든 데이터를 기록합니다.</li><li><b>불러오기 전에 사이트의 모든 데이터 삭제</b> - 처음 불러오기 전에 데모 데이터를 지웁니다.</li><li>변경된 항목만 전달되므로 이후 동기화는 몇 초면 끝납니다.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = '진행률, 취소, 재개';
$_['text_about_progress']        = '<ul><li>동기화는 나누어 진행되며 수백만 개의 상품에도 적합합니다.</li><li>표에 진행률, 생성·업데이트·건너뛴 항목, 오류, 속도, 예상 남은 시간이 표시됩니다.</li><li>동기화를 취소하고 멈춘 지점부터 다시 시작할 수 있습니다.</li><li>중단된 묶음은 자동으로 다시 시도됩니다.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = '자동 일정';
$_['text_about_auto']        = '<ul><li>섹션마다 간격이 따로 있습니다: 15분, 1시간, 6시간 또는 하루.</li><li>호스팅 스케줄러를 통해 작동합니다.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = '보안';
$_['text_about_security']        = '<ul><li>양방향 교환은 접근 토큰과 재전송 방지 기능이 있는 디지털 서명 요청으로 보호됩니다.</li><li>토큰은 중단 없이 교체할 수 있습니다. 교체를 완료할 때까지 이전 토큰도 유효합니다.</li><li>이미지는 사용 중인 시스템의 주소에서만 다운로드됩니다.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = '로그';
$_['text_about_logs']        = '<ul><li>모든 주문 전송은 결과 및 오류 메시지와 함께 로그에 기록됩니다.</li></ul>';

$_['text_start_title']  = '빠른 시작';
$_['text_start_steps']  = '<ol><li>Growth contour에서 OpenCart 플랫폼용 연동을 만들고 사이트 주소를 입력하세요.</li><li>모듈에서 "시스템의 사이트 접근 토큰"을 복사하여 Growth contour의 연동 설정에 붙여넣으세요.</li><li>시스템에서 이 연동용 토큰을 만들어 모듈의 "시스템 접근 토큰" 입력란에 붙여넣으세요. 시스템 주소와 연동 ID를 입력하세요.</li><li>"주문" 탭에서 주문 전송을 켜고 상태를 대응시키세요.</li><li>"카탈로그" 탭에서 필요한 섹션을 켜고 동기화 모드를 선택한 다음 "모두 동기화"를 클릭하세요.</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = '문의하기';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = '의뢰 및 제휴';
$_['text_contact_sales_text']      = '설정, 개발, 제휴 및 일반 문의.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = '지원';
$_['text_contact_support_text']    = '시스템 사용과 설정에 관한 질문.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = '오류 신고';
$_['text_contact_bugs_text']       = '작동하지 않는 부분이 있나요? 개발자에게 직접 문의하세요.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = '보안';
$_['text_contact_security_text']   = '취약점을 발견하셨나요? 공개하기 전에 비공개로 알려 주세요.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'Growth contour 설정을 변경할 권한이 없습니다.';
$_['error_credentials']    = '먼저 "설정" 탭에서 "시스템 주소"와 "시스템 접근 토큰"을 입력하고 저장하세요.';
$_['error_pull']           = '상태를 가져오지 못했습니다(HTTP %s): %s';
$_['error_wipe_confirm']   = '삭제가 확인되지 않았습니다.';
$_['error_connection']     = '서버에 연결할 수 없습니다.';
$_['error_generic']        = '오류.';

// ─── Import to System ───
$_['tab_import']                 = '시스템으로 가져오기';
$_['text_imp_intro']             = '이 사이트의 상품을 Growth contour로 가져옵니다. 먼저 "시뮬레이션"으로 무엇이 어떻게 전달되는지 확인하세요. 그다음 상품 몇 개로 "시험" 가져오기를 하고(완전히 되돌릴 수 있음), 그 후에만 "전체" 가져오기를 실행하세요.';
$_['text_imp_settings']          = '가져올 항목과 방법';
$_['entry_imp_mode']             = '모드';
$_['text_imp_mode_dry']          = '시뮬레이션';
$_['text_imp_mode_trial']        = '시험(상품 N개)';
$_['text_imp_mode_full']         = '전체';
$_['help_imp_mode']              = '시뮬레이션은 데이터를 기록하지 않습니다. 상품을 연결하고 모든 규칙에 따라 검사한 후 결과를 보여 줍니다. 시험 가져오기는 지정한 수의 상품을 실제로 가져오며, 확인 후 버튼 하나로 되돌릴 수 있습니다.';
$_['entry_imp_limit']            = '수량 / ID';
$_['placeholder_imp_ids']        = '쉼표로 구분한 사이트 상품 ID(선택 사항)';
$_['help_imp_limit']             = '처리할 상품 수입니다(0 = 전체). ID를 지정하면 해당 사이트 상품만 처리됩니다.';
$_['entry_imp_match']            = '시스템에서 상품 찾기';
$_['column_imp_site_field']      = '사이트 필드';
$_['column_imp_crm_field']       = '시스템 필드';
$_['button_imp_add_rule']        = '규칙 추가';
$_['text_imp_rule_link']         = '기존 연결';
$_['help_imp_match']             = '규칙은 위에서 아래로 확인됩니다. 상품을 정확히 하나 찾은 첫 번째 규칙이 적용됩니다. 여러 개가 발견되면 해당 행은 오류로 표시되고 상품은 변경되지 않습니다. 따라서 같은 상품을 가진 두 번째 사이트는 중복을 만들지 않고 기존 항목에 연결됩니다.';
$_['error_imp_rules']            = '검색 규칙을 하나 이상 추가하세요.';
$_['entry_imp_new']              = '시스템에 없는 경우';
$_['text_imp_new_create']        = '새 상품 만들기';
$_['text_imp_new_skip']          = '건너뛰기';
$_['text_imp_status_draft']      = '상태: 초안';
$_['text_imp_status_active']     = '상태: 활성';
$_['text_imp_status_site']       = '상태: 사이트와 동일';
$_['text_imp_sku_sku']           = '시스템 SKU = 사이트 SKU';
$_['text_imp_sku_model']         = '시스템 SKU = 사이트 모델';
$_['text_imp_sku_none']          = 'SKU: 시스템 설정에 따름';
$_['entry_imp_match_found']      = '시스템에 있는 경우';
$_['text_imp_match_link']        = '연결만';
$_['text_imp_match_update']      = '연결하고 업데이트';
$_['text_imp_upd_price']         = '가격';
$_['text_imp_upd_stock']         = '재고 수량';
$_['text_imp_upd_status']        = '상태';
$_['text_imp_upd_content']       = '상품 내용:';
$_['text_imp_upd_names']         = '이름, 설명, SEO';
$_['text_imp_upd_codes']         = '코드(모델, EAN 등)';
$_['text_imp_upd_brand']         = '제조사';
$_['text_imp_upd_categories']    = '카테고리';
$_['text_imp_upd_images']        = '이미지';
$_['text_imp_upd_attributes']    = '속성';
$_['text_imp_upd_options']       = '옵션';
$_['text_imp_content_fill']      = '빈 필드만 채우기';
$_['text_imp_content_overwrite'] = '사이트 데이터로 바꾸기(카테고리는 추가됨)';
$_['entry_imp_content']          = '기준 정보와 이미지';
$_['text_imp_cat_path']          = '카테고리: 경로로 찾거나 만들기';
$_['text_imp_cat_match']         = '카테고리: 기존 항목만 찾기';
$_['text_imp_cat_none']          = '카테고리: 가져오지 않음';
$_['text_imp_brand_create']      = '제조사: 찾거나 만들기';
$_['text_imp_brand_match']       = '제조사: 기존 항목만 찾기';
$_['text_imp_brand_none']        = '제조사: 가져오지 않음';
$_['text_imp_images']            = '이미지 다운로드';
$_['text_imp_link_site']         = '사이트에 연결 저장';
$_['entry_imp_dict']             = '속성과 옵션';
$_['text_imp_attr_create']       = '속성: 이름으로 찾거나 만들기';
$_['text_imp_attr_match']        = '속성: 기존 항목만 찾기';
$_['text_imp_attr_none']         = '속성: 가져오지 않음';
$_['text_imp_opt_create']        = '옵션: 이름으로 찾거나 만들기';
$_['text_imp_opt_match']         = '옵션: 기존 항목만 찾기';
$_['text_imp_opt_none']          = '옵션: 가져오지 않음';
$_['text_imp_related']           = '관련 상품';
$_['entry_imp_warehouse']        = '재고 창고';
$_['text_imp_no_warehouse']      = '- 재고를 가져오지 않음 -';
$_['entry_imp_langs']            = '언어';
$_['entry_imp_groups']           = '고객 그룹';
$_['help_imp_groups']            = '프로모션, 수량 할인, 적립 포인트에 사용됩니다. *는 사이트의 기본 그룹입니다(보통 "모든 고객").';
$_['text_imp_auto']              = '자동';
$_['text_imp_group_all']         = '모든 고객';
$_['text_imp_group_skip']        = '- 가져오지 않음 -';
$_['button_imp_start']           = '시작';
$_['button_imp_save']            = '설정 저장';
$_['text_imp_saved']             = '가져오기 설정이 저장되었습니다.';
$_['text_imp_started']           = '시작됨, 작업 번호 %s';
$_['text_imp_confirm_full']      = '사이트의 모든 상품을 시스템으로 전체 가져오기를 시작할까요?';
$_['text_imp_confirm_rollback']  = '이 작업을 되돌릴까요? 생성된 상품은 휴지통으로 이동하고 변경된 가격, 재고 수량, 상태는 복원됩니다. 새 연결과 가져오기 중에 만들어진 빈 카테고리 및 제조사는 삭제됩니다.';
$_['text_imp_progress']          = '진행률과 기록';
$_['button_imp_cancel']           = '중지';
$_['button_imp_resume']           = '재개';
$_['button_imp_rollback']         = '되돌리기';
$_['button_imp_report']           = '보고서';
$_['button_imp_refresh']          = '새로고침';
$_['column_imp_mode']             = '모드';
$_['column_imp_status']           = '상태';
$_['column_imp_processed']        = '처리됨';
$_['column_imp_result']           = '결과';
$_['column_imp_date']             = '생성일';
$_['text_imp_st_queued']          = '대기 중';
$_['text_imp_st_running']         = '실행 중';
$_['text_imp_st_done']             = '완료됨';
$_['text_imp_st_failed']           = '실패';
$_['text_imp_st_cancelled']        = '중지됨';
$_['text_imp_st_interrupted']      = '중단됨';
$_['text_imp_st_rolling_back']     = '되돌리는 중…';
$_['text_imp_st_rolled_back']      = '되돌림';
$_['text_imp_cnt_created']         = '생성';
$_['text_imp_cnt_linked']          = '연결됨';
$_['text_imp_cnt_updated']         = '업데이트';
$_['text_imp_cnt_skipped']         = '건너뜀';
$_['text_imp_cnt_errors']          = '오류';
$_['text_imp_cnt_warnings']        = '경고 있음';
$_['text_imp_report']              = '상품 보고서';
$_['text_imp_all']                 = '전체';
$_['text_imp_act_create']          = '신규';
$_['text_imp_act_link']            = '연결';
$_['text_imp_act_update']          = '업데이트';
$_['text_imp_act_skip']            = '건너뛰기';
$_['text_imp_act_error']           = '오류';
$_['text_imp_warnings']            = '경고';
$_['placeholder_imp_search']      = 'ID, SKU 또는 이름';
$_['column_imp_site_id']          = '사이트 ID';
$_['column_imp_sku']              = 'SKU';
$_['column_imp_name']             = '이름';
$_['column_imp_action']           = '작업';
$_['column_imp_matched']          = '찾은 기준';
$_['column_imp_crm_id']           = '시스템 상품';
$_['column_imp_message']          = '세부 정보';
$_['text_imp_preview']            = '시스템에 표시되는 모습';
$_['text_imp_none']               = '데이터 없음';
$_['error_imp_scope']             = '접근 토큰에 "사이트에서 시스템으로 상품 가져오기" 권한이 없습니다. 시스템의 설정 → API 토큰에서 켜세요.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = '안전한 시작';
$_['text_about_safe']            = '<ul><li>설치 후에는 모든 기능이 꺼져 있습니다. 주문, 장바구니, 카탈로그 교환이 작동하지 않으며 사이트에는 아무 변화가 없습니다.</li><li>필요한 섹션을 켜고 페이지 상단의 "저장"을 클릭하세요. 모든 탭이 새로고침 없이 한 번에 저장됩니다.</li><li>"시스템에 없는 항목"의 기본값은 "변경하지 않음"입니다. 사이트의 상품은 꺼지거나 삭제되지 않습니다.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = '사이트 상품을 시스템으로 가져오기';
$_['text_about_import']          = '<ul><li>사이트의 기존 상품을 시스템으로 옮깁니다: 이름, 설명, SEO, 가격, 재고, 코드, 제조사, 카테고리, 이미지, 속성, 옵션, 관련 상품.</li><li>상품은 규칙(연결, SKU, 모델, EAN…)에 따라 시스템에서 검색됩니다. 같은 상품을 가진 두 번째 사이트는 중복 없이 기존 항목에 연결됩니다.</li><li>"시뮬레이션"은 결과를 미리 보여 주며, 상품 몇 개의 "시험" 가져오기는 버튼 하나로 되돌릴 수 있습니다.</li><li>상품별 보고서: 무엇이 생성, 연결, 업데이트되거나 건너뛰어졌는지와 그 이유.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = '배송';
$_['text_about_delivery']        = '<ul><li>결제 과정에서 모듈은 배송 스냅샷을 저장합니다: 주문, 세션, 양식의 필드. 배송 모듈(암호화된 모듈 포함)이 주문에 기록하지 않더라도 저장됩니다.</li><li>분석 규칙은 배송사, 서비스 유형, 도시, 지점 또는 무인 택배함을 판별합니다. Nova Poshta의 ref는 사이트의 Nova Poshta 모듈 테이블에서 찾습니다.</li><li>규칙은 어떤 주문으로든 테스트할 수 있으며 기존 주문을 다시 분석할 수 있습니다.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = '시스템 연결';
$_['button_check_connection']  = '연결 확인';
$_['help_check_connection']    = '위 입력란의 시스템 주소와 접근 토큰을 확인합니다(저장하기 전에도 가능). 시스템이 응답하는지, 토큰이 유효한지, 이 사이트가 허용되는지 확인합니다.';
$_['text_check_ok']            = '연결됨: 시스템이 %s ms 만에 응답했고 토큰이 승인되었습니다. 시스템의 주문 상태: %s.';
$_['error_check_empty']        = '"시스템 주소"와 "시스템 접근 토큰"을 입력하세요.';
$_['error_check_domain']       = '시스템 주소는 https://로 시작해야 합니다(예: https://demo.growthcontour.com).';
$_['error_check_network']      = '%s에 연결할 수 없습니다: %s. 시스템 주소와 사이트 서버가 인터넷에 접속할 수 있는지(방화벽, SSL 인증서) 확인하세요.';
$_['error_check_auth']         = '시스템이 요청을 거부했습니다(HTTP %s): %s. 접근 토큰과 그 권한, 이 사이트의 주소가 토큰의 허용 도메인에 있는지 확인하세요.';
$_['error_check_404']          = '%s에서 시스템을 찾을 수 없습니다(HTTP 404). 주소를 확인하세요. 끝에 경로가 없어야 합니다.';
$_['error_check_http']         = '시스템이 HTTP 오류 %s를 반환했습니다: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = '개별 주문';
$_['placeholder_send_order']   = '주문 ID';
$_['button_send_order']        = '전송';
$_['help_send_order']          = '이 ID의 사이트 주문을 시스템으로 전송합니다. 새 주문이거나 오류를 수정한 후 다시 전송할 수 있습니다. 중복은 생기지 않습니다.';
$_['text_send_order_ok']       = '주문 번호 %s이(가) 전송되었고 시스템이 승인했습니다.';
$_['text_send_order_dup']      = '주문 번호 %s은(는) 이미 시스템에 있습니다. 데이터가 업데이트되었고 중복은 생성되지 않았습니다.';
$_['error_send_order_missing'] = '사이트에서 주문 번호 %s을(를) 찾을 수 없습니다.';
$_['error_send_order_push']    = '사이트가 전송을 시작하지 못했습니다(HTTP %s). 세부 정보: %s. HTTP 401 - "시스템의 사이트 접근 토큰"이 일치하지 않습니다. HTTP 0 - 서버가 자기 자신에 접속할 수 없습니다(DNS, Cloudflare, 방화벽, SSL). 세부 정보를 호스팅 업체에 전달하세요.';
$_['error_send_order_nolog']   = '주문 번호 %s이(가) 전송되지 않았습니다. 모듈이 시스템에 접속하지 않았습니다. 위의 "주문 전송 점검" 항목을 확인하세요.';
$_['error_send_order_failed']  = '주문 번호 %s이(가) 승인되지 않았습니다(HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = '주문 전송 점검';
$_['diag_module_ok']       = '모듈이 켜져 있습니다.';
$_['diag_module_bad']      = '모듈이 꺼져 있습니다. "설정" 탭에서 켜고 "저장"을 클릭하세요.';
$_['diag_orders_ok']       = '주문 전송이 켜져 있습니다.';
$_['diag_orders_bad']      = '주문 전송이 꺼져 있습니다. 위에서 켜고 "저장"을 클릭하세요.';
$_['diag_creds_ok']        = '시스템 주소와 시스템 접근 토큰이 입력되어 있습니다.';
$_['diag_creds_bad']       = '"시스템 주소" 또는 "시스템 접근 토큰"이 없습니다("설정" 탭).';
$_['diag_events_ok']       = 'OpenCart 주문 이벤트가 등록되어 있고 켜져 있습니다.';
$_['diag_events_bad']      = 'OpenCart 이벤트가 없거나 꺼져 있습니다: %s. 이벤트가 없으면 주문이 전송되지 않습니다. "저장"을 클릭하면 모듈이 복원합니다.';
$_['diag_files_ok']        = '모듈 파일이 사이트에 있으며 같은 패키지의 파일입니다.';
$_['diag_files_missing']   = '사이트에 모듈 파일이 없습니다: %s. 모듈 패키지에서 업로드하세요.';
$_['diag_files_mismatch']  = '모듈 파일이 서로 다른 패키지의 것입니다. 사이트 컨트롤러(catalog/controller/extension/module/growthcontour.php)는 배송 스냅샷을 호출하지만 사이트 모델(catalog/model/extension/module/growthcontour.php)에는 이 메서드가 없습니다. 이 때문에 주문을 전송할 때 결제 과정이 중단됩니다. 같은 패키지의 모델을 업로드하세요.';
$_['diag_last_none']       = '아직 전송된 주문이 없습니다. 사이트에서 테스트 주문을 한 다음 "저장"을 클릭하거나 페이지를 새로고침하세요. 결과가 여기에 표시됩니다.';
$_['diag_last_ok']         = '마지막 전송: %s, 주문 번호 %s - 시스템이 승인함.';
$_['diag_last_bad']        = '마지막 전송: %s, 주문 번호 %s - 오류: %s. 자세한 내용은 "로그" 탭에 있습니다.';

// ─── Delivery ───
$_['tab_delivery']               = '배송';
$_['text_delivery_intro']        = '결제 과정에서 모듈은 배송 스냅샷을 저장합니다: 주문 필드와 배송 관련 세션 및 양식 데이터. 따라서 배송 모듈(암호화된 모듈 포함)이 주문에 기록하지 않더라도 데이터가 사라지지 않습니다. 그런 다음 스냅샷은 아래 규칙에 따라 분석됩니다: 배송사, 서비스 유형, 도시, 지점 또는 무인 택배함과 ref. Nova Poshta의 ref는 사이트의 Nova Poshta 모듈 테이블에서 스냅샷의 UUID 또는 번호 "№123"과 도시로 자동 검색됩니다.';
$_['text_delivery_rules']        = '분석 규칙(JSON)';
$_['help_delivery_rules']        = '규칙의 배열이며 배송 코드(<code>shipping_code</code>)와 일치하는 첫 번째 규칙이 적용됩니다.<br><code>match</code> - 정확한 코드(<code>novaposhta.poshtomat</code>) 또는 정규식(<code>/^novaposhta\\./</code>);<br><code>carrier</code> - 배송사(<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - 값을 가져올 위치: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. 출처: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; 정규식 포함 - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (첫 번째 그룹); 여러 개 - <code>||</code>로 구분(비어 있지 않은 첫 번째 값); 고정값 - <code>=text</code>.<br><code>auto: false</code> - Nova Poshta 테이블에서 ref 자동 검색을 끕니다. <code>session</code> / <code>post</code>의 경로는 아래 목록의 "스냅샷" 버튼으로 볼 수 있습니다.';
$_['help_delivery_save']         = '규칙은 페이지 상단의 "저장" 버튼으로 다른 설정과 함께 저장됩니다.';
$_['entry_delivery_test']        = '테스트할 주문 번호';
$_['button_delivery_test']       = '테스트';
$_['entry_delivery_reparse']     = '최근 주문 다시 분석';
$_['button_delivery_reparse']    = '다시 분석';
$_['text_delivery_recent']       = '최근 주문';
$_['text_delivery_all']          = '전체';
$_['text_delivery_st_ok']        = '완전함';
$_['text_delivery_st_partial']   = '일부';
$_['text_delivery_st_empty']     = '비어 있음';
$_['text_delivery_st_none']      = '배송 서비스 아님';
$_['text_delivery_empty_list']   = '데이터 없음';
$_['button_delivery_raw']        = '스냅샷';
$_['column_delivery_method']     = '배송 방법';
$_['column_delivery_status']     = '상태';
$_['column_delivery_city']       = '도시';
$_['column_delivery_point']      = '지점 / 주소';
$_['column_delivery_found']      = '찾은 기준';
$_['text_delivery_saved']        = '규칙이 저장되었습니다. 기존 주문에 적용하려면 "다시 분석"을 클릭하세요.';
$_['text_delivery_reparsed']     = '다시 분석한 주문: %s';
$_['error_delivery_rules']       = '규칙 오류: %s';
$_['error_delivery_order']       = '주문을 찾을 수 없습니다.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = '가져오기 설정은 페이지 상단의 "저장" 버튼으로 다른 설정과 함께 저장되며, 가져오기를 시작할 때도 자동으로 저장됩니다.';

// Orders queue
$_['diag_queue_bad'] = '거부된 주문: %d (%s). 로그에서 이유를 확인한 후 번호로 다시 전송하세요';
$_['diag_queue_wait'] = '재시도를 기다리는 주문: %d. 자동으로 전송됩니다';
$_['diag_queue_ok'] = '대기 중인 주문이 없습니다';
$_['text_sync_all_waiting'] = '시스템이 아직 승인하지 않은 주문: %d. 이유는 로그에 있습니다. 대기열에 남아 자동으로 다시 전송됩니다.';

// Order state from the system
$_['entry_show_info'] = '주문에서 고객에게 표시';
$_['help_show_info'] = '시스템은 주문의 결제 상태, 운송장 번호, 일련번호(IMEI)를 전송합니다. 선택한 항목은 고객 계정의 주문 페이지에 표시됩니다. 관리자 화면의 주문 페이지에는 항상 모두 표시됩니다. 시스템의 연동 설정에서 주문 변경 사항을 사이트로 전송하도록 켜세요.';
$_['text_show_payment'] = '결제 상태';
$_['text_show_shipments'] = '운송장 번호와 배송 상태';
$_['text_show_serials'] = '일련번호, IMEI';
