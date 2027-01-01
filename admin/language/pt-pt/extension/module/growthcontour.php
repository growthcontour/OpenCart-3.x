<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = 'Extensões';
$_['text_success']         = 'As definições do Growth contour foram guardadas.';
$_['text_edit']            = 'Definições do Growth contour';
$_['text_enabled']         = 'Ativado';
$_['text_disabled']        = 'Desativado';
$_['text_none']            = '--- Nenhum ---';
$_['text_ok']              = 'Concluído';
$_['text_never']           = 'Nunca';

// Tabs
$_['tab_settings']         = 'Definições';
$_['tab_orders']           = 'Encomendas';
$_['tab_cart']             = 'Carrinhos abandonados';
$_['tab_catalog']          = 'Catálogo';
$_['tab_support']          = 'Apoio';
$_['tab_logs']             = 'Registo';

// Buttons
$_['button_copy']          = 'Copiar';
$_['button_regenerate']    = 'Gerar nova chave';
$_['button_revoke_old']    = 'Concluir a troca da chave';
$_['button_sync_statuses'] = 'Obter estados do sistema';
$_['button_sync_all']      = 'Enviar todas as encomendas para o sistema';
$_['button_refresh_logs']  = 'Atualizar';
$_['button_clear_logs']    = 'Limpar registo';
$_['button_cancel_sync']   = 'Cancelar';

// ─── Settings ───
$_['entry_status']             = 'Módulo';
$_['entry_domain']             = 'Endereço do sistema';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'O endereço do seu sistema Growth contour, por exemplo https://demo.growthcontour.com';
$_['entry_token']              = 'Token de acesso ao sistema';
$_['help_token']               = 'O token emitido pelo Growth contour para esta loja (Definições → Tokens de API). O módulo usa-o para enviar encomendas e carrinhos e para iniciar a sincronização do catálogo. Para a iniciar, o token precisa da permissão "Ler dados".';
$_['entry_integration']        = 'ID da integração';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'O ID da integração desta loja no Growth contour (Definições → Integrações).';
$_['entry_inbound_token']      = 'Token de acesso do sistema ao site';
$_['help_inbound_token']       = 'Com este token, o Growth contour acede ao seu site e transmite as alterações de estado e os dados do catálogo. Copie-o para as definições da integração no Growth contour (campo do token do site). É gerado automaticamente na instalação do módulo.';
$_['text_rotation_active']     = 'Troca da chave em curso: a chave antiga ainda é aceite. Quando a nova chave estiver no sistema, clique em "Concluir a troca da chave".';
$_['text_confirm_regenerate']  = 'Gerar uma nova chave? A antiga continua a funcionar até concluir a troca, mas a nova tem de ser introduzida no Growth contour.';
$_['text_token_regenerated']   = 'Foi gerada uma nova chave. Introduza-a nas definições da integração no Growth contour.';
$_['text_confirm_revoke_old']  = 'Revogar a chave antiga? Depois disso, só a nova será aceite.';
$_['text_old_revoked']         = 'A chave antiga foi revogada. A troca da chave está concluída.';

// ─── Orders ───
$_['entry_send_status']     = 'Enviar encomendas para o sistema';
$_['help_send_status']      = 'Cada nova encomenda e cada alteração do seu estado no site são enviadas de imediato para o Growth contour.';
$_['entry_sync_all']        = 'Encomendas existentes';
$_['help_sync_all']         = 'Envia para o sistema, por lotes, todas as encomendas existentes do site. Um novo envio não cria duplicados.';
$_['text_confirm_sync_all'] = 'Enviar todas as encomendas para o Growth contour? Numa base de dados grande pode demorar algum tempo.';
$_['text_sync_all_done']    = 'Concluído. Todas as encomendas foram enviadas.';
$_['entry_status_map']      = 'Estados: site → sistema';
$_['help_status_map']       = 'Clique em "Obter estados do sistema" e escolha para cada estado do site o estado correspondente do sistema.';
$_['text_pull_success']     = 'Estados obtidos: %s.';
$_['entry_status_map_in']   = 'Estados: sistema → site';
$_['help_status_map_in']    = 'Quando o estado de uma encomenda muda no Growth contour, é aplicado no site o estado correspondente desta tabela.';
$_['entry_paid_statuses']   = 'Estados de pago';
$_['help_paid_statuses']    = 'Escolha os estados do site que indicam que a encomenda está paga. O estado do pagamento é enviado para o sistema.';
$_['column_oc_status']      = 'Estado no site';
$_['column_crm_status']     = 'Estado no sistema';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'Enviar carrinhos abandonados';
$_['help_cart_enabled']          = 'Os carrinhos abandonados são enviados para o Growth contour segundo um horário, para os lembrar aos clientes.';
$_['entry_cart_threshold']       = 'Considerar o carrinho abandonado após (min)';
$_['help_cart_threshold']        = 'Quantos minutos sem atividade têm de passar para um carrinho ser considerado abandonado.';
$_['entry_cart_max_age']         = 'Idade máxima do carrinho (horas)';
$_['help_cart_max_age']          = 'Os carrinhos mais antigos não são enviados.';
$_['entry_cart_min_amount']      = 'Valor mínimo do carrinho';
$_['help_cart_min_amount']       = 'Os carrinhos de valor inferior não são enviados.';
$_['entry_cart_batch']           = 'Carrinhos por execução';
$_['help_cart_batch']            = 'Quantos carrinhos processar em cada execução do agendador (1-200).';
$_['entry_cart_guests']          = 'Carrinhos de convidados';
$_['help_cart_guests']           = 'Enviar os carrinhos de clientes sem conta, se tiverem deixado os contactos.';
$_['entry_cart_require_contact'] = 'Só com contactos';
$_['help_cart_require_contact']  = 'Enviar apenas os carrinhos com e-mail ou telefone.';
$_['entry_cart_require_consent'] = 'Só com consentimento de marketing';
$_['help_cart_require_consent']  = 'Enviar apenas os carrinhos de clientes que aceitaram receber mensagens.';
$_['entry_cart_cron']            = 'Endereço do agendador';
$_['help_cart_cron']             = 'Adicione um pedido a este endereço no agendador do alojamento (cron) com o token de acesso do sistema ao site. O exemplo abaixo é executado a cada 10 minutos.';
$_['stat_total']                 = 'Total';
$_['stat_open']                  = 'Ativos';
$_['stat_sent']                  = 'Enviados';
$_['stat_recovered']             = 'Recuperados';
$_['stat_expired']               = 'Expirados';
$_['stat_recovery_rate']         = 'Taxa de recuperação';

// ─── Catalog ───
$_['tab_cat_products']             = 'Produtos';
$_['tab_cat_categories']           = 'Categorias';
$_['tab_cat_attributes']           = 'Atributos';
$_['tab_cat_reviews']              = 'Avaliações';
$_['tab_cat_customers']            = 'Clientes';

$_['button_sync_catalog_all']      = 'Sincronizar tudo';
$_['button_sync_products']         = 'Sincronizar produtos';
$_['button_sync_categories']       = 'Sincronizar categorias';
$_['button_sync_attributes']       = 'Sincronizar atributos';
$_['button_sync_reviews']          = 'Sincronizar avaliações';
$_['button_sync_customers']        = 'Sincronizar clientes';

$_['entry_sync_enabled']           = 'Sincronização';
$_['entry_sync_match']             = 'Correspondência';
$_['entry_sync_create']            = 'Criar novos';
$_['entry_sync_update']            = 'Atualizar existentes';
$_['entry_sync_missing']           = 'Ausentes do sistema';
$_['entry_sync_sku']               = 'Campo de referência do site';
$_['entry_sync_fields']            = 'Campos a atualizar nos produtos existentes';
$_['entry_sync_moderation']        = 'Moderação a partir do sistema';
$_['entry_sync_auto']              = 'Automaticamente';
$_['entry_sync_manual']             = 'Manualmente';
$_['entry_sync_batch']              = 'Tamanho do lote';
$_['entry_sync_cron']               = 'Agendador do catálogo';

$_['help_sync_products']           = 'O sistema transfere os dados completos do produto: nomes e descrições em todas as línguas, URL SEO, preço, stock, referência, EAN, peso, marca, categorias, opções, atributos e todas as imagens.';
$_['help_sync_categories']         = 'O sistema transfere a árvore de categorias: nomes, títulos H1, descrições, metatags, URL SEO, imagens, estado, ordem e visibilidade no menu.';
$_['help_sync_attributes']         = 'O sistema transfere os grupos e os nomes dos atributos. Os valores são transferidos com os produtos.';
$_['help_sync_reviews']            = 'Primeiro o sistema recolhe as novas avaliações do site e depois envia as avaliações escolhidas no sistema para este site (à hora agendada), sem duplicados. Uma avaliação retirada no sistema é eliminada do site. Ative "Criar novos" para que as avaliações do sistema apareçam no site.';
$_['help_sync_customers']          = 'O sistema transfere nomes, e-mails, telefones, consentimento de marketing e moradas dos clientes. As palavras-passe não são transferidas; o cliente pode entrar com "Esqueci-me da palavra-passe".';
$_['help_sync_reviews_moderation'] = 'Aprovar, rejeitar ou eliminar uma avaliação no sistema ativa-a ou desativa-a no site.';
$_['help_sync_sku']                = 'O campo do produto no site que contém a referência. Se estiver vazio, é usado outro campo.';
$_['help_sync_fields']             = 'Aplica-se apenas aos produtos existentes. Nos novos produtos e com "Substituição completa" são sempre gravados todos os dados.';
$_['help_sync_match']              = 'Como encontrar no site o registo correspondente ao do sistema. "Por ID do sistema" significa que o ID no site tem de ser igual ao do sistema.';
$_['help_sync_missing']            = 'O que fazer com os registos recebidos antes do sistema que já não existem nele. Só é executado após uma sincronização completa sem erros.';
$_['help_sync_batch']              = 'Quantos registos o sistema transfere por pedido (10-500). Um valor menor para um alojamento fraco, maior para uma sincronização mais rápida.';
$_['help_sync_manual']             = 'Inicia a sincronização com as definições guardadas. Depois de fazer alterações, clique primeiro em "Guardar".';
$_['help_sync_cron']               = 'A sincronização automática só funciona se este comando estiver no agendador do alojamento (cron) e for executado a cada 5 minutos. O intervalo de cada secção define-se nas suas definições.';

$_['text_match_map']               = 'Só ligações guardadas';
$_['text_match_sku']               = 'Por referência (ligar a registos existentes do site)';
$_['text_match_name']              = 'Por nome (ligar a registos existentes do site)';
$_['text_match_email']             = 'Por e-mail (ligar a registos existentes do site)';
$_['text_match_id']                = 'Por ID do sistema (ID do site = ID do sistema; os registos existentes com esse ID são substituídos)';
$_['text_missing_disable']         = 'Desativar no site';
$_['text_missing_delete']          = 'Eliminar do site';
$_['text_missing_keep']            = 'Não alterar';
$_['text_missing_out_of_stock']    = 'Sem stock (quantidade 0, o produto continua no site)';
$_['text_sku_model']               = 'Modelo (model)';
$_['text_sku_sku']                 = 'Referência (sku)';

$_['text_field_price']             = 'Preço';
$_['text_field_quantity']          = 'Stock';
$_['text_field_status']            = 'Estado (ativado/desativado)';
$_['text_field_content']            = 'Nome, descrições, SEO, imagens, marca';
$_['text_field_categories']         = 'Categorias do produto';
$_['text_field_options']            = 'Opções do produto (tamanho, cor, etc.)';
$_['text_field_attributes']        = 'Atributos do produto';

$_['text_opt_force']               = 'Substituição completa';
$_['text_opt_resume']              = 'Retomar a tarefa interrompida';
$_['text_opt_wipe']                = 'Eliminar todos os dados do site antes de carregar';
$_['text_wipe_prompt']             = 'ATENÇÃO! Todos os dados desta secção no site serão eliminados definitivamente. Para confirmar, escreva DELETE:';
$_['text_confirm_sync_catalog_all']= 'Iniciar a sincronização de categorias, atributos, produtos, avaliações e clientes?';

$_['text_auto_off']                = 'Desativado';
$_['text_auto_15']                 = 'A cada 15 minutos';
$_['text_auto_60']                 = 'A cada hora';
$_['text_auto_360']                = 'A cada 6 horas';
$_['text_auto_1440']               = 'Uma vez por dia';

$_['text_run_started']             = 'iniciado';
$_['text_run_busy']                = 'já em execução';
$_['text_run_not_supported']       = 'não suportado pelo sistema';

$_['column_entity']                = 'Dados';
$_['column_in_shop']               = 'No site';
$_['column_status']                = 'Estado';
$_['column_progress']              = 'Progresso';
$_['column_counters']              = 'Resultados';
$_['column_speed']                 = 'Velocidade / tempo restante';

$_['text_job_queued']              = 'na fila';
$_['text_job_running']             = 'em execução';
$_['text_job_done']                = 'concluído';
$_['text_job_cancelled']           = 'cancelado';
$_['text_job_error']               = 'erro';
$_['text_job_stalled']             = 'parado (retomar)';
$_['text_job_not_started']         = 'A sincronização não começou: o sistema não conseguiu iniciar a troca com o site. Verifique se a secção está ativada e se as suas definições estão guardadas.';

$_['text_cnt_created']             = 'criados';
$_['text_cnt_updated']             = 'atualizados';
$_['text_cnt_unchanged']           = 'sem alterações';
$_['text_cnt_skipped']             = 'ignorados';
$_['text_cnt_errors']              = 'erros';
$_['text_cnt_pruned']              = 'ausentes removidos';
$_['text_per_sec']                 = 'reg./s';
$_['text_unit_h']                  = 'h';
$_['text_unit_m']                  = 'min';
$_['text_unit_s']                  = 's';

// ─── Logs ───
$_['text_no_logs']         = 'O registo ainda não tem entradas.';
$_['text_clear_success']   = 'Registo limpo.';
$_['text_confirm_clear']   = 'Limpar todo o registo?';
$_['column_time']          = 'Hora';
$_['column_event']         = 'Evento';
$_['column_order']         = 'Encomenda';
$_['column_http']          = 'HTTP';
$_['column_result']        = 'Resultado';
$_['column_message']       = 'Mensagem';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = 'DUPLICADO';
$_['text_log_fail']        = 'ERRO';

// ─── Support: Module Description ───
$_['text_about_title']   = 'Growth contour para OpenCart 3';
$_['text_about_intro']   = 'O módulo liga a sua loja online ao sistema Growth contour. As encomendas, os pagamentos e os carrinhos abandonados são enviados automaticamente para o sistema; o catálogo, as avaliações e os clientes passam do sistema para o site. O sistema é a fonte principal dos dados e o site recebe dele a informação atualizada.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = 'Encomendas';
$_['text_about_orders']        = '<ul><li>Cada nova encomenda é enviada de imediato para o sistema: cliente, contactos, morada, envio, pagamento, produtos com opções, descontos, comentários e etiquetas UTM.</li><li>Voltar a enviar uma encomenda não cria duplicados.</li><li>As encomendas existentes são enviadas por lotes com um só botão.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = 'Sincronização de estados nos dois sentidos';
$_['text_about_statuses']        = '<ul><li>Os estados do site são associados aos do sistema.</li><li>As alterações de estado no site são enviadas para o sistema e as do sistema para o site.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = 'Pagamentos';
$_['text_about_payments']        = '<ul><li>Os estados escolhidos valem como "pago", por isso o sistema sabe logo que a encomenda está paga.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'Carrinhos abandonados';
$_['text_about_cart']        = '<ul><li>O módulo guarda os carrinhos e os contactos introduzidos ao finalizar a compra.</li><li>Os carrinhos abandonados são enviados para o sistema para os lembretes. Configuram-se o tempo sem atividade, o valor mínimo, os carrinhos de convidados e a exigência de contactos ou consentimento.</li><li>A ligação do lembrete restaura o carrinho no site. Depois da encomenda, o carrinho é marcado automaticamente como recuperado.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'Catálogo: sistema → site';
$_['text_about_catalog']        = '<ul><li><b>Categorias</b> - árvore, nomes, títulos H1, descrições, metatags, URL SEO, imagens, estado, ordem e menu.</li><li><b>Produtos</b> - nomes e descrições em todas as línguas, URL SEO, preço, stock, referência, EAN, peso, marca, categorias e todas as imagens.</li><li><b>Opções</b> - tipo, valor, preço, quantidade, peso e pontos; os acréscimos em percentagem são convertidos em valores.</li><li><b>Atributos</b> - grupos, nomes e valores dos produtos em cada língua: listas, números com unidades, datas e texto.</li><li><b>Avaliações</b> - aparecem no site sem duplicados; a moderação no sistema ativa-as ou desativa-as.</li><li><b>Clientes</b> - nome, e-mail, telefone, consentimento de marketing e moradas com país e região. O ID do cliente no site é devolvido ao sistema.</li><li>No ocStore são preenchidos os títulos H1 e a categoria principal do produto.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = 'Modos de sincronização';
$_['text_about_modes']        = '<ul><li><b>Correspondência</b>: por ID do sistema (ID do site = ID do sistema), referência, nome, e-mail ou só por ligações guardadas.</li><li><b>Criar novos</b> e <b>Atualizar existentes</b> configuram-se em separado para cada secção.</li><li><b>Ausentes do sistema</b> - desativar, eliminar ou não alterar.</li><li><b>Substituição completa</b> - gravar todos os dados, mesmo que não tenham mudado.</li><li><b>Eliminar todos os dados do site antes de carregar</b> - remover os dados de demonstração antes do primeiro carregamento.</li><li>Só são transferidos os registos alterados, por isso as sincronizações seguintes demoram segundos.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = 'Progresso, cancelamento e retoma';
$_['text_about_progress']        = '<ul><li>A sincronização é feita por lotes e serve para milhões de produtos.</li><li>A tabela mostra o progresso, os registos criados, atualizados e ignorados, os erros, a velocidade e o tempo restante estimado.</li><li>A sincronização pode ser cancelada e retomada no mesmo ponto.</li><li>Os lotes interrompidos são repetidos automaticamente.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = 'Agendamento automático';
$_['text_about_auto']        = '<ul><li>Cada secção tem o seu intervalo: 15 minutos, uma hora, seis horas ou um dia.</li><li>Funciona através do agendador do alojamento.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'Segurança';
$_['text_about_security']        = '<ul><li>A troca está protegida nos dois sentidos por tokens de acesso e pedidos com assinatura digital e proteção contra repetição.</li><li>O token pode ser trocado sem interrupções: o antigo é válido até concluir a troca.</li><li>As imagens são transferidas apenas do endereço do seu sistema.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'Registo';
$_['text_about_logs']        = '<ul><li>Cada envio de uma encomenda fica no registo com o resultado e a mensagem de erro.</li></ul>';

$_['text_start_title']  = 'Início rápido';
$_['text_start_steps']  = '<ol><li>No Growth contour, crie uma integração para a plataforma OpenCart e indique o endereço do site.</li><li>Copie do módulo o "Token de acesso do sistema ao site" e cole-o nas definições da integração no Growth contour.</li><li>No sistema, crie um token para esta integração e cole-o no campo "Token de acesso ao sistema" do módulo. Indique o endereço do sistema e o ID da integração.</li><li>No separador "Encomendas", ative o envio de encomendas e associe os estados.</li><li>No separador "Catálogo", ative as secções necessárias, escolha os modos de sincronização e clique em "Sincronizar tudo".</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'Contactos';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'Projetos e parcerias';
$_['text_contact_sales_text']      = 'Configuração, desenvolvimento, parcerias e questões gerais.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'Apoio';
$_['text_contact_support_text']    = 'Questões sobre a utilização e a configuração do sistema.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = 'Comunicar um erro';
$_['text_contact_bugs_text']       = 'Alguma coisa não funciona? Escreva diretamente aos nossos programadores.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'Segurança';
$_['text_contact_security_text']   = 'Encontrou uma vulnerabilidade? Comunique-a de forma confidencial antes de a divulgar.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'Não tem permissão para alterar as definições do Growth contour.';
$_['error_credentials']    = 'Preencha primeiro "Endereço do sistema" e "Token de acesso ao sistema" no separador "Definições" e guarde as alterações.';
$_['error_pull']           = 'Não foi possível obter os estados (HTTP %s): %s';
$_['error_wipe_confirm']   = 'A eliminação não foi confirmada.';
$_['error_connection']     = 'Não foi possível ligar ao servidor.';
$_['error_generic']        = 'Erro.';

// ─── Import to System ───
$_['tab_import']                 = 'Importar para o sistema';
$_['text_imp_intro']             = 'Importação dos produtos deste site para o Growth contour. Comece pela "Simulação": mostra exatamente o que será transferido e como. Depois faça uma importação "De teste" de alguns produtos (pode ser totalmente revertida) e só então inicie a "Completa".';
$_['text_imp_settings']          = 'O que importar e como';
$_['entry_imp_mode']             = 'Modo';
$_['text_imp_mode_dry']          = 'Simulação';
$_['text_imp_mode_trial']        = 'De teste (N produtos)';
$_['text_imp_mode_full']         = 'Completa';
$_['help_imp_mode']              = 'A simulação não grava dados: procura a correspondência dos produtos, verifica-os segundo todas as regras e mostra o resultado. A importação de teste transfere mesmo o número indicado de produtos e, depois de verificada, pode ser revertida com um só botão.';
$_['entry_imp_limit']            = 'Quantidade / ID';
$_['placeholder_imp_ids']        = 'ID de produtos do site separados por vírgulas (opcional)';
$_['help_imp_limit']             = 'Quantos produtos processar (0 = todos). Se forem indicados ID, só esses produtos do site são processados.';
$_['entry_imp_match']            = 'Procurar o produto no sistema';
$_['column_imp_site_field']      = 'Campo do site';
$_['column_imp_crm_field']       = 'Campo do sistema';
$_['button_imp_add_rule']        = 'Adicionar regra';
$_['text_imp_rule_link']         = 'Ligação existente';
$_['help_imp_match']             = 'As regras são verificadas de cima para baixo. É aplicada a primeira que encontra exatamente um produto. Se forem encontrados vários, a linha é marcada como erro e o produto não é alterado. Assim, um segundo site com os mesmos produtos é ligado aos registos existentes em vez de criar duplicados.';
$_['error_imp_rules']            = 'Adicione pelo menos uma regra de pesquisa.';
$_['entry_imp_new']              = 'Não encontrado no sistema';
$_['text_imp_new_create']        = 'Criar novos produtos';
$_['text_imp_new_skip']          = 'Ignorar';
$_['text_imp_status_draft']      = 'Estado: rascunho';
$_['text_imp_status_active']     = 'Estado: ativo';
$_['text_imp_status_site']       = 'Estado: igual ao do site';
$_['text_imp_sku_sku']           = 'Referência do sistema = referência do site';
$_['text_imp_sku_model']         = 'Referência do sistema = modelo do site';
$_['text_imp_sku_none']          = 'Referência: segundo as definições do sistema';
$_['entry_imp_match_found']      = 'Encontrado no sistema';
$_['text_imp_match_link']        = 'Só ligar';
$_['text_imp_match_update']      = 'Ligar e atualizar';
$_['text_imp_upd_price']         = 'preço';
$_['text_imp_upd_stock']         = 'stock';
$_['text_imp_upd_status']        = 'estado';
$_['text_imp_upd_content']       = 'Conteúdo do produto:';
$_['text_imp_upd_names']         = 'nomes, descrições, SEO';
$_['text_imp_upd_codes']         = 'códigos (modelo, EAN, etc.)';
$_['text_imp_upd_brand']         = 'fabricante';
$_['text_imp_upd_categories']    = 'categorias';
$_['text_imp_upd_images']        = 'imagens';
$_['text_imp_upd_attributes']    = 'atributos';
$_['text_imp_upd_options']       = 'opções';
$_['text_imp_content_fill']      = 'Preencher só os campos vazios';
$_['text_imp_content_overwrite'] = 'Substituir pelos dados do site (as categorias são adicionadas)';
$_['entry_imp_content']          = 'Listas de referência e imagens';
$_['text_imp_cat_path']          = 'Categorias: procurar pelo caminho ou criar';
$_['text_imp_cat_match']         = 'Categorias: procurar só as existentes';
$_['text_imp_cat_none']          = 'Categorias: não importar';
$_['text_imp_brand_create']      = 'Fabricantes: procurar ou criar';
$_['text_imp_brand_match']       = 'Fabricantes: procurar só os existentes';
$_['text_imp_brand_none']        = 'Fabricantes: não importar';
$_['text_imp_images']            = 'Transferir imagens';
$_['text_imp_link_site']         = 'Guardar as ligações no site';
$_['entry_imp_dict']             = 'Atributos e opções';
$_['text_imp_attr_create']       = 'Atributos: procurar pelo nome ou criar';
$_['text_imp_attr_match']        = 'Atributos: procurar só os existentes';
$_['text_imp_attr_none']         = 'Atributos: não importar';
$_['text_imp_opt_create']        = 'Opções: procurar pelo nome ou criar';
$_['text_imp_opt_match']         = 'Opções: procurar só as existentes';
$_['text_imp_opt_none']          = 'Opções: não importar';
$_['text_imp_related']           = 'Produtos relacionados';
$_['entry_imp_warehouse']        = 'Armazém do stock';
$_['text_imp_no_warehouse']      = '- Não importar stock -';
$_['entry_imp_langs']            = 'Línguas';
$_['entry_imp_groups']           = 'Grupos de clientes';
$_['help_imp_groups']            = 'Para promoções, descontos por quantidade e pontos de fidelização. * indica o grupo predefinido do site (normalmente "Todos os clientes").';
$_['text_imp_auto']              = 'Automaticamente';
$_['text_imp_group_all']         = 'Todos os clientes';
$_['text_imp_group_skip']        = '- Não importar -';
$_['button_imp_start']           = 'Iniciar';
$_['button_imp_save']            = 'Guardar definições';
$_['text_imp_saved']             = 'As definições de importação foram guardadas.';
$_['text_imp_started']           = 'Iniciado, tarefa n.º %s';
$_['text_imp_confirm_full']      = 'Iniciar a importação completa de todos os produtos do site para o sistema?';
$_['text_imp_confirm_rollback']  = 'Reverter esta tarefa? Os produtos criados vão para o lixo, os preços, stocks e estados alterados são repostos, e as novas ligações e as categorias e fabricantes vazios criados na importação são eliminados.';
$_['text_imp_progress']          = 'Progresso e histórico';
$_['button_imp_cancel']           = 'Parar';
$_['button_imp_resume']           = 'Retomar';
$_['button_imp_rollback']         = 'Reverter';
$_['button_imp_report']           = 'Relatório';
$_['button_imp_refresh']          = 'Atualizar';
$_['column_imp_mode']             = 'Modo';
$_['column_imp_status']           = 'Estado';
$_['column_imp_processed']        = 'Processados';
$_['column_imp_result']           = 'Resultado';
$_['column_imp_date']             = 'Criado';
$_['text_imp_st_queued']          = 'na fila';
$_['text_imp_st_running']         = 'em execução';
$_['text_imp_st_done']             = 'concluído';
$_['text_imp_st_failed']           = 'falhou';
$_['text_imp_st_cancelled']        = 'parado';
$_['text_imp_st_interrupted']      = 'interrompido';
$_['text_imp_st_rolling_back']     = 'a reverter…';
$_['text_imp_st_rolled_back']      = 'revertido';
$_['text_imp_cnt_created']         = 'criados';
$_['text_imp_cnt_linked']          = 'ligados';
$_['text_imp_cnt_updated']         = 'atualizados';
$_['text_imp_cnt_skipped']         = 'ignorados';
$_['text_imp_cnt_errors']          = 'erros';
$_['text_imp_cnt_warnings']        = 'com avisos';
$_['text_imp_report']              = 'Relatório por produto';
$_['text_imp_all']                 = 'Todos';
$_['text_imp_act_create']          = 'Novo';
$_['text_imp_act_link']            = 'Ligação';
$_['text_imp_act_update']          = 'Atualização';
$_['text_imp_act_skip']            = 'Ignorar';
$_['text_imp_act_error']           = 'Erro';
$_['text_imp_warnings']            = 'Avisos';
$_['placeholder_imp_search']      = 'ID, referência ou nome';
$_['column_imp_site_id']          = 'ID no site';
$_['column_imp_sku']              = 'Referência';
$_['column_imp_name']             = 'Nome';
$_['column_imp_action']           = 'Ação';
$_['column_imp_matched']          = 'Encontrado por';
$_['column_imp_crm_id']           = 'Produto no sistema';
$_['column_imp_message']          = 'Detalhes';
$_['text_imp_preview']            = 'Como vai aparecer no sistema';
$_['text_imp_none']               = 'Sem dados';
$_['error_imp_scope']             = 'O token de acesso não tem a permissão "Importar produtos do site para o sistema". Ative-a no sistema: Definições → Tokens de API.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = 'Início seguro';
$_['text_about_safe']            = '<ul><li>Após a instalação tudo está desativado: encomendas, carrinhos e troca do catálogo não funcionam e nada muda no site.</li><li>Ative as secções necessárias e clique em "Guardar" no topo da página: todos os separadores são guardados em conjunto, sem recarregar.</li><li>"Ausentes do sistema" vem com "Não alterar": os produtos do site não são desativados nem eliminados.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'Importação dos produtos do site para o sistema';
$_['text_about_import']          = '<ul><li>Transfere para o sistema os produtos existentes do site: nomes, descrições, SEO, preços, stock, códigos, fabricantes, categorias, imagens, atributos, opções e produtos relacionados.</li><li>Os produtos são procurados no sistema segundo regras (ligação, referência, modelo, EAN…): um segundo site com os mesmos produtos é ligado aos registos existentes, sem duplicados.</li><li>A "Simulação" mostra o resultado antecipadamente; a importação "De teste" de alguns produtos é revertida com um botão.</li><li>Relatório de cada produto: o que foi criado, ligado, atualizado ou ignorado e porquê.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = 'Entrega';
$_['text_about_delivery']        = '<ul><li>Ao finalizar a compra, o módulo guarda um instantâneo da entrega: campos da encomenda, da sessão e do formulário, mesmo que o módulo de envio (incluindo um encriptado) não os grave na encomenda.</li><li>As regras de análise determinam a transportadora, o tipo de serviço, a cidade, a agência ou o cacifo. Para a Nova Poshta, a ref é procurada nas tabelas do módulo Nova Poshta do site.</li><li>As regras podem ser testadas em qualquer encomenda e as encomendas existentes analisadas de novo.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'Ligação ao sistema';
$_['button_check_connection']  = 'Verificar ligação';
$_['help_check_connection']    = 'Verifica o endereço do sistema e o token de acesso dos campos acima (funciona antes de guardar): se o sistema responde, se aceita o token e se este site é permitido.';
$_['text_check_ok']            = 'Ligado: o sistema respondeu em %s ms e aceitou o token. Estados de encomenda no sistema: %s.';
$_['error_check_empty']        = 'Preencha "Endereço do sistema" e "Token de acesso ao sistema".';
$_['error_check_domain']       = 'O endereço do sistema tem de começar por https:// (por exemplo https://demo.growthcontour.com).';
$_['error_check_network']      = 'Não foi possível ligar a %s: %s. Verifique o endereço do sistema e se o servidor do site tem acesso à Internet (firewall, certificado SSL).';
$_['error_check_auth']         = 'O sistema rejeitou o pedido (HTTP %s): %s. Verifique o token de acesso, as suas permissões e se o endereço deste site está entre os domínios permitidos do token.';
$_['error_check_404']          = 'Nenhum sistema encontrado em %s (HTTP 404). Verifique o endereço: não pode ter um caminho no fim.';
$_['error_check_http']         = 'O sistema devolveu o erro HTTP %s: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = 'Uma só encomenda';
$_['placeholder_send_order']   = 'ID da encomenda';
$_['button_send_order']        = 'Enviar';
$_['help_send_order']          = 'Envia para o sistema a encomenda do site com este ID: nova ou de novo (após corrigir um erro). Não são criados duplicados.';
$_['text_send_order_ok']       = 'A encomenda n.º %s foi enviada e aceite pelo sistema.';
$_['text_send_order_dup']      = 'A encomenda n.º %s já existe no sistema: dados atualizados, sem duplicado.';
$_['error_send_order_missing'] = 'A encomenda n.º %s não foi encontrada no site.';
$_['error_send_order_push']    = 'O site não conseguiu iniciar o envio (HTTP %s). Detalhes: %s. HTTP 401 - o "Token de acesso do sistema ao site" não corresponde; HTTP 0 - o servidor não consegue ligar a si próprio (DNS, Cloudflare, firewall, SSL): envie os detalhes ao fornecedor de alojamento.';
$_['error_send_order_nolog']   = 'A encomenda n.º %s não foi enviada: o módulo não contactou o sistema. Veja acima os pontos de "Verificação do envio de encomendas".';
$_['error_send_order_failed']  = 'A encomenda n.º %s não foi aceite (HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = 'Verificação do envio de encomendas';
$_['diag_module_ok']       = 'O módulo está ativado.';
$_['diag_module_bad']      = 'O módulo está desativado: ative-o no separador "Definições" e clique em "Guardar".';
$_['diag_orders_ok']       = 'O envio de encomendas está ativado.';
$_['diag_orders_bad']      = 'O envio de encomendas está desativado: ative-o acima e clique em "Guardar".';
$_['diag_creds_ok']        = 'O endereço do sistema e o token de acesso ao sistema estão preenchidos.';
$_['diag_creds_bad']       = 'Falta "Endereço do sistema" ou "Token de acesso ao sistema" (separador "Definições").';
$_['diag_events_ok']       = 'Os eventos de encomendas do OpenCart estão registados e ativados.';
$_['diag_events_bad']      = 'Faltam eventos do OpenCart ou estão desativados: %s. Sem eles as encomendas não são enviadas. Clique em "Guardar" e o módulo repõe-nos.';
$_['diag_files_ok']        = 'Os ficheiros do módulo estão no site e são do mesmo pacote.';
$_['diag_files_missing']   = 'Faltam ficheiros do módulo no site: %s. Carregue-os a partir do pacote do módulo.';
$_['diag_files_mismatch']  = 'Os ficheiros do módulo são de pacotes diferentes: o controlador do site (catalog/controller/extension/module/growthcontour.php) chama o instantâneo da entrega, mas o modelo do site (catalog/model/extension/module/growthcontour.php) não tem esse método. Por isso, a finalização da compra falha ao enviar a encomenda. Carregue o modelo do mesmo pacote.';
$_['diag_last_none']       = 'Ainda não foi enviada nenhuma encomenda. Faça uma encomenda de teste no site e clique em "Guardar" ou recarregue a página: o resultado aparece aqui.';
$_['diag_last_ok']         = 'Último envio: %s, encomenda n.º %s - aceite pelo sistema.';
$_['diag_last_bad']        = 'Último envio: %s, encomenda n.º %s - erro: %s. Detalhes no separador "Registo".';

// ─── Delivery ───
$_['tab_delivery']               = 'Entrega';
$_['text_delivery_intro']        = 'Ao finalizar a compra, o módulo guarda um instantâneo da entrega: os campos da encomenda e os dados da sessão e do formulário relacionados com a entrega. Assim, os dados não se perdem mesmo que o módulo de envio (incluindo um encriptado) não os grave na encomenda. Depois, o instantâneo é analisado com as regras abaixo: transportadora, tipo de serviço, cidade, agência ou cacifo com ref. Para a Nova Poshta, a ref é encontrada automaticamente nas tabelas do módulo Nova Poshta do site: por um UUID do instantâneo ou pelo número "№123" e pela cidade.';
$_['text_delivery_rules']        = 'Regras de análise (JSON)';
$_['help_delivery_rules']        = 'Um array de regras; é aplicada a primeira que corresponde ao código de envio (<code>shipping_code</code>).<br><code>match</code> - código exato (<code>novaposhta.poshtomat</code>) ou expressão regular (<code>/^novaposhta\\./</code>);<br><code>carrier</code> - transportadora (<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - de onde obter os valores: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. Origem: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; com expressão regular - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1.º grupo); vários - separados por <code>||</code> (o primeiro não vazio); constante - <code>=text</code>.<br><code>auto: false</code> - desativar a pesquisa automática da ref nas tabelas da Nova Poshta. Os caminhos de <code>session</code> / <code>post</code> veem-se com o botão "Instantâneo" na lista abaixo.';
$_['help_delivery_save']         = 'As regras são guardadas com o botão "Guardar" no topo da página, em conjunto com as outras definições.';
$_['entry_delivery_test']        = 'Testar na encomenda n.º';
$_['button_delivery_test']       = 'Testar';
$_['entry_delivery_reparse']     = 'Analisar de novo as últimas';
$_['button_delivery_reparse']    = 'Analisar de novo';
$_['text_delivery_recent']       = 'Últimas encomendas';
$_['text_delivery_all']          = 'Todos';
$_['text_delivery_st_ok']        = 'Completo';
$_['text_delivery_st_partial']   = 'Parcial';
$_['text_delivery_st_empty']     = 'Vazio';
$_['text_delivery_st_none']      = 'Não é um serviço de entrega';
$_['text_delivery_empty_list']   = 'Sem dados';
$_['button_delivery_raw']        = 'Instantâneo';
$_['column_delivery_method']     = 'Método';
$_['column_delivery_status']     = 'Situação';
$_['column_delivery_city']       = 'Cidade';
$_['column_delivery_point']      = 'Agência / morada';
$_['column_delivery_found']      = 'Encontrado por';
$_['text_delivery_saved']        = 'Regras guardadas. Clique em "Analisar de novo" para as aplicar às encomendas existentes.';
$_['text_delivery_reparsed']     = 'Encomendas analisadas de novo: %s';
$_['error_delivery_rules']       = 'Erro nas regras: %s';
$_['error_delivery_order']       = 'Encomenda não encontrada.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'As definições de importação são guardadas com o botão "Guardar" no topo da página, em conjunto com as outras, e automaticamente ao iniciar a importação.';

// Orders queue
$_['diag_queue_bad'] = 'Encomendas rejeitadas: %d (%s). O motivo está no registo; depois envie-as de novo pelo número';
$_['diag_queue_wait'] = 'Encomendas à espera de nova tentativa: %d. São enviadas automaticamente';
$_['diag_queue_ok'] = 'Não há encomendas na fila';
$_['text_sync_all_waiting'] = 'Encomendas ainda não aceites pelo sistema: %d. O motivo está no registo. Ficam na fila e serão reenviadas automaticamente.';

// Order state from the system
$_['entry_show_info'] = 'Mostrar ao cliente na encomenda';
$_['help_show_info'] = 'O sistema envia o estado do pagamento, os números de seguimento e os números de série (IMEI) da encomenda. Os itens assinalados aparecem na página da encomenda na conta do cliente. Na administração, a página da encomenda mostra sempre tudo. No sistema, ative nas definições da integração o envio de alterações de encomendas para o site.';
$_['text_show_payment'] = 'Estado do pagamento';
$_['text_show_shipments'] = 'Número de seguimento e estado do envio';
$_['text_show_serials'] = 'Números de série, IMEI';
