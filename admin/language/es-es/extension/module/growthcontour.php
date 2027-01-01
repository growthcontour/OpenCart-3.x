<?php
// Heading
$_['heading_title']        = 'Growth contour';

// General
$_['text_extension']       = 'Extensiones';
$_['text_success']         = 'Se han guardado los ajustes de Growth contour.';
$_['text_edit']            = 'Ajustes de Growth contour';
$_['text_enabled']         = 'Activado';
$_['text_disabled']        = 'Desactivado';
$_['text_none']            = '--- Ninguno ---';
$_['text_ok']              = 'Listo';
$_['text_never']           = 'Nunca';

// Tabs
$_['tab_settings']         = 'Ajustes';
$_['tab_orders']           = 'Pedidos';
$_['tab_cart']             = 'Carritos abandonados';
$_['tab_catalog']          = 'Catálogo';
$_['tab_support']          = 'Soporte';
$_['tab_logs']             = 'Registro';

// Buttons
$_['button_copy']          = 'Copiar';
$_['button_regenerate']    = 'Generar clave nueva';
$_['button_revoke_old']    = 'Completar el cambio de clave';
$_['button_sync_statuses'] = 'Obtener estados del sistema';
$_['button_sync_all']      = 'Enviar todos los pedidos al sistema';
$_['button_refresh_logs']  = 'Actualizar';
$_['button_clear_logs']    = 'Vaciar registro';
$_['button_cancel_sync']   = 'Cancelar';

// ─── Settings ───
$_['entry_status']             = 'Módulo';
$_['entry_domain']             = 'Dirección del sistema';
$_['placeholder_domain']       = 'https://demo.growthcontour.com';
$_['help_domain']              = 'La dirección de su sistema Growth contour, por ejemplo https://demo.growthcontour.com';
$_['entry_token']              = 'Token de acceso al sistema';
$_['help_token']               = 'El token que Growth contour emite para esta tienda (Ajustes → Tokens API). Con él, el módulo envía pedidos y carritos e inicia la sincronización del catálogo. Para iniciarla, el token necesita el permiso "Leer datos".';
$_['entry_integration']        = 'ID de integración';
$_['placeholder_integration']  = '1';
$_['help_integration']         = 'El ID de la integración de esta tienda en Growth contour (Ajustes → Integraciones).';
$_['entry_inbound_token']      = 'Token de acceso del sistema al sitio';
$_['help_inbound_token']       = 'Con este token, Growth contour accede a su sitio y envía los cambios de estado y los datos del catálogo. Cópielo en los ajustes de la integración en Growth contour (campo del token del sitio). Se genera automáticamente al instalar el módulo.';
$_['text_rotation_active']     = 'Cambio de clave en curso: la clave anterior todavía se acepta. Cuando la clave nueva esté en el sistema, pulse "Completar el cambio de clave".';
$_['text_confirm_regenerate']  = '¿Generar una clave nueva? La anterior seguirá funcionando hasta que complete el cambio, pero la nueva debe introducirse en Growth contour.';
$_['text_token_regenerated']   = 'Se ha generado una clave nueva. Introdúzcala en los ajustes de la integración en Growth contour.';
$_['text_confirm_revoke_old']  = '¿Revocar la clave anterior? Después solo se aceptará la nueva.';
$_['text_old_revoked']         = 'La clave anterior se ha revocado. El cambio de clave está completo.';

// ─── Orders ───
$_['entry_send_status']     = 'Enviar pedidos al sistema';
$_['help_send_status']      = 'Cada pedido nuevo y cada cambio de su estado en el sitio se envía de inmediato a Growth contour.';
$_['entry_sync_all']        = 'Pedidos existentes';
$_['help_sync_all']         = 'Envía por lotes al sistema todos los pedidos existentes del sitio. Volver a enviarlos no crea duplicados.';
$_['text_confirm_sync_all'] = '¿Enviar todos los pedidos a Growth contour? Con una base de datos grande puede tardar un tiempo.';
$_['text_sync_all_done']    = 'Listo. Se han enviado todos los pedidos.';
$_['entry_status_map']      = 'Estados: sitio → sistema';
$_['help_status_map']       = 'Pulse "Obtener estados del sistema" y elija para cada estado del sitio el estado correspondiente del sistema.';
$_['text_pull_success']     = 'Estados obtenidos: %s.';
$_['entry_status_map_in']   = 'Estados: sistema → sitio';
$_['help_status_map_in']    = 'Cuando el estado de un pedido cambia en Growth contour, en el sitio se aplica el estado correspondiente de esta tabla.';
$_['entry_paid_statuses']   = 'Estados de pagado';
$_['help_paid_statuses']    = 'Elija los estados del sitio que indican que el pedido está pagado. El estado del pago se envía al sistema.';
$_['column_oc_status']      = 'Estado en el sitio';
$_['column_crm_status']     = 'Estado en el sistema';

// ─── Abandoned Carts ───
$_['entry_cart_enabled']         = 'Enviar carritos abandonados';
$_['help_cart_enabled']          = 'Los carritos abandonados se envían a Growth contour según un horario para recordárselos a los clientes.';
$_['entry_cart_threshold']       = 'Considerar abandonado tras (min)';
$_['help_cart_threshold']        = 'Cuántos minutos sin actividad deben pasar para que un carrito se considere abandonado.';
$_['entry_cart_max_age']         = 'Antigüedad máxima del carrito (horas)';
$_['help_cart_max_age']          = 'Los carritos más antiguos no se envían.';
$_['entry_cart_min_amount']      = 'Importe mínimo del carrito';
$_['help_cart_min_amount']       = 'Los carritos con un importe menor no se envían.';
$_['entry_cart_batch']           = 'Carritos por ejecución';
$_['help_cart_batch']            = 'Cuántos carritos se procesan en cada ejecución del planificador (1-200).';
$_['entry_cart_guests']          = 'Carritos de invitados';
$_['help_cart_guests']           = 'Enviar los carritos de clientes sin cuenta si han dejado sus datos de contacto.';
$_['entry_cart_require_contact'] = 'Solo con contacto';
$_['help_cart_require_contact']  = 'Enviar solo los carritos que tienen correo electrónico o teléfono.';
$_['entry_cart_require_consent'] = 'Solo con consentimiento comercial';
$_['help_cart_require_consent']  = 'Enviar solo los carritos de clientes que han aceptado recibir mensajes.';
$_['entry_cart_cron']            = 'Dirección del planificador';
$_['help_cart_cron']             = 'Añada una petición a esta dirección en el planificador de su alojamiento (cron) con el token de acceso del sistema al sitio. El ejemplo de abajo se ejecuta cada 10 minutos.';
$_['stat_total']                 = 'Total';
$_['stat_open']                  = 'Activos';
$_['stat_sent']                  = 'Enviados';
$_['stat_recovered']             = 'Recuperados';
$_['stat_expired']               = 'Caducados';
$_['stat_recovery_rate']         = 'Tasa de recuperación';

// ─── Catalog ───
$_['tab_cat_products']             = 'Productos';
$_['tab_cat_categories']           = 'Categorías';
$_['tab_cat_attributes']           = 'Atributos';
$_['tab_cat_reviews']              = 'Reseñas';
$_['tab_cat_customers']            = 'Clientes';

$_['button_sync_catalog_all']      = 'Sincronizar todo';
$_['button_sync_products']         = 'Sincronizar productos';
$_['button_sync_categories']       = 'Sincronizar categorías';
$_['button_sync_attributes']       = 'Sincronizar atributos';
$_['button_sync_reviews']          = 'Sincronizar reseñas';
$_['button_sync_customers']        = 'Sincronizar clientes';

$_['entry_sync_enabled']           = 'Sincronización';
$_['entry_sync_match']             = 'Correspondencia';
$_['entry_sync_create']            = 'Crear nuevos';
$_['entry_sync_update']            = 'Actualizar existentes';
$_['entry_sync_missing']           = 'Ausentes en el sistema';
$_['entry_sync_sku']               = 'Campo de referencia del sitio';
$_['entry_sync_fields']            = 'Campos que se actualizan en productos existentes';
$_['entry_sync_moderation']        = 'Moderación desde el sistema';
$_['entry_sync_auto']              = 'Automáticamente';
$_['entry_sync_manual']             = 'Manualmente';
$_['entry_sync_batch']              = 'Tamaño del lote';
$_['entry_sync_cron']               = 'Planificador del catálogo';

$_['help_sync_products']           = 'El sistema transfiere los datos completos del producto: nombres y descripciones en todos los idiomas, URL SEO, precio, existencias, referencia, EAN, peso, marca, categorías, opciones, atributos y todas las imágenes.';
$_['help_sync_categories']         = 'El sistema transfiere el árbol de categorías: nombres, encabezados H1, descripciones, metaetiquetas, URL SEO, imágenes, estado, orden y visibilidad en el menú.';
$_['help_sync_attributes']         = 'El sistema transfiere los grupos y los nombres de los atributos. Los valores se transfieren junto con los productos.';
$_['help_sync_reviews']            = 'Primero el sistema recoge las reseñas nuevas del sitio y después envía las reseñas elegidas en él para este sitio (a la hora programada), sin duplicados. Una reseña retirada en el sistema se elimina del sitio. Active "Crear nuevos" para que las reseñas del sistema aparezcan en el sitio.';
$_['help_sync_customers']          = 'El sistema transfiere nombres, correos, teléfonos, consentimiento comercial y direcciones de los clientes. Las contraseñas no se transfieren; el cliente puede entrar con "Contraseña olvidada".';
$_['help_sync_reviews_moderation'] = 'Aprobar, rechazar o eliminar una reseña en el sistema la activa o desactiva en el sitio.';
$_['help_sync_sku']                = 'El campo del producto en el sitio donde se guarda la referencia. Si está vacío, se usa otro campo.';
$_['help_sync_fields']             = 'Solo afecta a los productos existentes. En los productos nuevos y con "Sobrescritura completa" siempre se escriben todos los datos.';
$_['help_sync_match']              = 'Cómo encontrar en el sitio el registro que corresponde a uno del sistema. "Por ID del sistema" significa que el ID del sitio debe coincidir con el del sistema.';
$_['help_sync_missing']            = 'Qué hacer con los registros recibidos antes del sistema que ya no están en él. Se ejecuta solo tras una sincronización completa sin errores.';
$_['help_sync_batch']              = 'Cuántos registros transfiere el sistema en cada petición (10-500). Un valor menor para un alojamiento débil, mayor para una sincronización más rápida.';
$_['help_sync_manual']             = 'Inicia la sincronización con los ajustes guardados. Después de hacer cambios, pulse primero "Guardar".';
$_['help_sync_cron']               = 'La sincronización automática solo funciona si este comando está en el planificador de su alojamiento (cron) y se ejecuta cada 5 minutos. El intervalo de cada sección se define en sus ajustes.';

$_['text_match_map']               = 'Solo vínculos guardados';
$_['text_match_sku']               = 'Por referencia (vincular con registros existentes del sitio)';
$_['text_match_name']              = 'Por nombre (vincular con registros existentes del sitio)';
$_['text_match_email']             = 'Por correo (vincular con registros existentes del sitio)';
$_['text_match_id']                = 'Por ID del sistema (ID del sitio = ID del sistema; los registros existentes con ese ID se sobrescriben)';
$_['text_missing_disable']         = 'Desactivar en el sitio';
$_['text_missing_delete']          = 'Eliminar del sitio';
$_['text_missing_keep']            = 'No modificar';
$_['text_missing_out_of_stock']    = 'Sin existencias (cantidad 0, el producto sigue en el sitio)';
$_['text_sku_model']               = 'Modelo (model)';
$_['text_sku_sku']                 = 'Referencia (sku)';

$_['text_field_price']             = 'Precio';
$_['text_field_quantity']          = 'Existencias';
$_['text_field_status']            = 'Estado (activado/desactivado)';
$_['text_field_content']            = 'Nombre, descripciones, SEO, imágenes, marca';
$_['text_field_categories']         = 'Categorías del producto';
$_['text_field_options']            = 'Opciones del producto (talla, color, etc.)';
$_['text_field_attributes']        = 'Atributos del producto';

$_['text_opt_force']               = 'Sobrescritura completa';
$_['text_opt_resume']              = 'Reanudar la tarea interrumpida';
$_['text_opt_wipe']                = 'Eliminar todos los datos del sitio antes de cargar';
$_['text_wipe_prompt']             = '¡ATENCIÓN! Todos los datos de esta sección en el sitio se eliminarán definitivamente. Para confirmar, escriba DELETE:';
$_['text_confirm_sync_catalog_all']= '¿Iniciar la sincronización de categorías, atributos, productos, reseñas y clientes?';

$_['text_auto_off']                = 'Desactivado';
$_['text_auto_15']                 = 'Cada 15 minutos';
$_['text_auto_60']                 = 'Cada hora';
$_['text_auto_360']                = 'Cada 6 horas';
$_['text_auto_1440']               = 'Una vez al día';

$_['text_run_started']             = 'iniciado';
$_['text_run_busy']                = 'ya en ejecución';
$_['text_run_not_supported']       = 'no compatible con el sistema';

$_['column_entity']                = 'Datos';
$_['column_in_shop']               = 'En el sitio';
$_['column_status']                = 'Estado';
$_['column_progress']              = 'Progreso';
$_['column_counters']              = 'Resultados';
$_['column_speed']                 = 'Velocidad / tiempo restante';

$_['text_job_queued']              = 'en cola';
$_['text_job_running']             = 'en ejecución';
$_['text_job_done']                = 'completado';
$_['text_job_cancelled']           = 'cancelado';
$_['text_job_error']               = 'error';
$_['text_job_stalled']             = 'detenido (reanudar)';
$_['text_job_not_started']         = 'La sincronización no se inició: el sistema no pudo empezar el intercambio con el sitio. Compruebe que la sección está activada y sus ajustes guardados.';

$_['text_cnt_created']             = 'creados';
$_['text_cnt_updated']             = 'actualizados';
$_['text_cnt_unchanged']           = 'sin cambios';
$_['text_cnt_skipped']             = 'omitidos';
$_['text_cnt_errors']              = 'errores';
$_['text_cnt_pruned']              = 'ausentes retirados';
$_['text_per_sec']                 = 'reg./s';
$_['text_unit_h']                  = 'h';
$_['text_unit_m']                  = 'min';
$_['text_unit_s']                  = 's';

// ─── Logs ───
$_['text_no_logs']         = 'El registro aún no tiene entradas.';
$_['text_clear_success']   = 'Registro vaciado.';
$_['text_confirm_clear']   = '¿Vaciar todo el registro?';
$_['column_time']          = 'Hora';
$_['column_event']         = 'Evento';
$_['column_order']         = 'Pedido';
$_['column_http']          = 'HTTP';
$_['column_result']        = 'Resultado';
$_['column_message']       = 'Mensaje';
$_['text_log_ok']          = 'OK';
$_['text_log_dup']         = 'DUPLICADO';
$_['text_log_fail']        = 'ERROR';

// ─── Support: Module Description ───
$_['text_about_title']   = 'Growth contour para OpenCart 3';
$_['text_about_intro']   = 'El módulo conecta su tienda en línea con el sistema Growth contour. Los pedidos, pagos y carritos abandonados se envían automáticamente al sistema; el catálogo, las reseñas y los clientes pasan del sistema al sitio. El sistema es la fuente principal de datos y el sitio recibe de él la información actualizada.';

$_['icon_about_orders']        = 'fa-shopping-cart';
$_['text_about_orders_title']  = 'Pedidos';
$_['text_about_orders']        = '<ul><li>Cada pedido nuevo se envía de inmediato al sistema: cliente, contacto, dirección, envío, pago, productos con opciones, descuentos, comentarios y etiquetas UTM.</li><li>Volver a enviar un pedido no crea duplicados.</li><li>Los pedidos existentes se envían por lotes con un solo botón.</li></ul>';

$_['icon_about_statuses']        = 'fa-exchange';
$_['text_about_statuses_title']  = 'Sincronización de estados en ambos sentidos';
$_['text_about_statuses']        = '<ul><li>Los estados del sitio se asocian con los del sistema.</li><li>Los cambios de estado en el sitio se envían al sistema y los del sistema, al sitio.</li></ul>';

$_['icon_about_payments']        = 'fa-credit-card';
$_['text_about_payments_title']  = 'Pagos';
$_['text_about_payments']        = '<ul><li>Los estados elegidos se consideran "pagado", así el sistema sabe al instante que el pedido está pagado.</li></ul>';

$_['icon_about_cart']        = 'fa-shopping-basket';
$_['text_about_cart_title']  = 'Carritos abandonados';
$_['text_about_cart']        = '<ul><li>El módulo guarda los carritos y los datos de contacto introducidos al tramitar el pedido.</li><li>Los carritos abandonados se envían al sistema para los recordatorios. Se configuran el tiempo sin actividad, el importe mínimo, los carritos de invitados y la exigencia de contacto o consentimiento.</li><li>El enlace del recordatorio restaura el carrito en el sitio. Tras realizar el pedido, el carrito se marca automáticamente como recuperado.</li></ul>';

$_['icon_about_catalog']        = 'fa-cubes';
$_['text_about_catalog_title']  = 'Catálogo: sistema → sitio';
$_['text_about_catalog']        = '<ul><li><b>Categorías</b> - árbol, nombres, encabezados H1, descripciones, metaetiquetas, URL SEO, imágenes, estado, orden y menú.</li><li><b>Productos</b> - nombres y descripciones en todos los idiomas, URL SEO, precio, existencias, referencia, EAN, peso, marca, categorías y todas las imágenes.</li><li><b>Opciones</b> - tipo, valor, precio, cantidad, peso y puntos; los recargos porcentuales se convierten en importes.</li><li><b>Atributos</b> - grupos, nombres y valores de los productos en cada idioma: listas, números con unidades, fechas y texto.</li><li><b>Reseñas</b> - aparecen en el sitio sin duplicados; la moderación en el sistema las activa o desactiva.</li><li><b>Clientes</b> - nombre, correo, teléfono, consentimiento comercial y direcciones con país y región. El ID del cliente en el sitio se devuelve al sistema.</li><li>En ocStore se rellenan los encabezados H1 y la categoría principal del producto.</li></ul>';

$_['icon_about_modes']        = 'fa-sliders';
$_['text_about_modes_title']  = 'Modos de sincronización';
$_['text_about_modes']        = '<ul><li><b>Correspondencia</b>: por ID del sistema (ID del sitio = ID del sistema), referencia, nombre, correo o solo por vínculos guardados.</li><li><b>Crear nuevos</b> y <b>Actualizar existentes</b> se configuran por separado en cada sección.</li><li><b>Ausentes en el sistema</b> - desactivar, eliminar o no modificar.</li><li><b>Sobrescritura completa</b> - escribir todos los datos aunque no hayan cambiado.</li><li><b>Eliminar todos los datos del sitio antes de cargar</b> - quitar los datos de demostración antes de la primera carga.</li><li>Solo se transfieren los registros modificados, por lo que las siguientes sincronizaciones tardan segundos.</li></ul>';

$_['icon_about_progress']        = 'fa-tasks';
$_['text_about_progress_title']  = 'Progreso, cancelación y reanudación';
$_['text_about_progress']        = '<ul><li>La sincronización se realiza por lotes y sirve para millones de productos.</li><li>La tabla muestra el progreso, los registros creados, actualizados y omitidos, los errores, la velocidad y el tiempo restante estimado.</li><li>La sincronización se puede cancelar y reanudar desde donde se detuvo.</li><li>Los lotes interrumpidos se repiten automáticamente.</li></ul>';

$_['icon_about_auto']        = 'fa-clock-o';
$_['text_about_auto_title']  = 'Programación automática';
$_['text_about_auto']        = '<ul><li>Cada sección tiene su intervalo: 15 minutos, una hora, seis horas o un día.</li><li>Funciona con el planificador del alojamiento.</li></ul>';

$_['icon_about_security']        = 'fa-shield';
$_['text_about_security_title']  = 'Seguridad';
$_['text_about_security']        = '<ul><li>El intercambio está protegido en ambos sentidos con tokens de acceso y peticiones con firma digital y protección contra repeticiones.</li><li>El token se puede cambiar sin interrupciones: el anterior es válido hasta que complete el cambio.</li><li>Las imágenes se descargan solo desde la dirección de su sistema.</li></ul>';

$_['icon_about_logs']        = 'fa-list-alt';
$_['text_about_logs_title']  = 'Registro';
$_['text_about_logs']        = '<ul><li>Cada envío de un pedido queda en el registro con su resultado y el mensaje de error.</li></ul>';

$_['text_start_title']  = 'Inicio rápido';
$_['text_start_steps']  = '<ol><li>En Growth contour, cree una integración para la plataforma OpenCart e indique la dirección del sitio.</li><li>Copie del módulo el "Token de acceso del sistema al sitio" y péguelo en los ajustes de la integración en Growth contour.</li><li>En el sistema, cree un token para esta integración y péguelo en el campo "Token de acceso al sistema" del módulo. Indique la dirección del sistema y el ID de integración.</li><li>En la pestaña "Pedidos", active el envío de pedidos y asocie los estados.</li><li>En la pestaña "Catálogo", active las secciones necesarias, elija los modos de sincronización y pulse "Sincronizar todo".</li></ol>';

$_['text_about_version'] = 'Growth contour 2.7.1, OpenCart 3.0.x / ocStore 3';

// ─── Support: Contacts ───
$_['text_contacts_title']          = 'Contacto';

$_['icon_contact_sales']           = 'fa-handshake-o';
$_['text_contact_sales_title']     = 'Encargos y colaboración';
$_['text_contact_sales_text']      = 'Configuración, desarrollo, colaboración y consultas generales.';
$_['text_contact_sales_email']     = 'manager@growthcontour.com';

$_['icon_contact_support']         = 'fa-life-ring';
$_['text_contact_support_title']   = 'Soporte';
$_['text_contact_support_text']    = 'Preguntas sobre el uso y la configuración del sistema.';
$_['text_contact_support_email']   = 'support@growthcontour.com';

$_['icon_contact_bugs']            = 'fa-bug';
$_['text_contact_bugs_title']      = 'Informar de un error';
$_['text_contact_bugs_text']       = '¿Algo no funciona? Escriba directamente a nuestros desarrolladores.';
$_['text_contact_bugs_email']      = 'bugs@growthcontour.com';

$_['icon_contact_security']        = 'fa-lock';
$_['text_contact_security_title']  = 'Seguridad';
$_['text_contact_security_text']   = '¿Ha encontrado una vulnerabilidad? Comuníquenosla de forma confidencial antes de hacerla pública.';
$_['text_contact_security_email']  = 'security@growthcontour.com';

// ─── Errors ───
$_['error_permission']     = 'No tiene permiso para modificar los ajustes de Growth contour.';
$_['error_credentials']    = 'Primero rellene "Dirección del sistema" y "Token de acceso al sistema" en la pestaña "Ajustes" y guarde los cambios.';
$_['error_pull']           = 'No se pudieron obtener los estados (HTTP %s): %s';
$_['error_wipe_confirm']   = 'La eliminación no se ha confirmado.';
$_['error_connection']     = 'No se pudo conectar con el servidor.';
$_['error_generic']        = 'Error.';

// ─── Import to System ───
$_['tab_import']                 = 'Importar al sistema';
$_['text_imp_intro']             = 'Importación de los productos de este sitio a Growth contour. Empiece por la "Simulación": muestra exactamente qué se transferirá y cómo. Después haga una importación "De prueba" con unos pocos productos (se puede deshacer por completo) y solo entonces inicie la "Completa".';
$_['text_imp_settings']          = 'Qué importar y cómo';
$_['entry_imp_mode']             = 'Modo';
$_['text_imp_mode_dry']          = 'Simulación';
$_['text_imp_mode_trial']        = 'De prueba (N productos)';
$_['text_imp_mode_full']         = 'Completa';
$_['help_imp_mode']              = 'La simulación no escribe datos: busca la correspondencia de los productos, los comprueba según todas las reglas y muestra el resultado. La importación de prueba transfiere realmente la cantidad indicada de productos y, tras comprobarla, se puede deshacer con un solo botón.';
$_['entry_imp_limit']            = 'Cantidad / ID';
$_['placeholder_imp_ids']        = 'ID de productos del sitio separados por comas (opcional)';
$_['help_imp_limit']             = 'Cuántos productos procesar (0 = todos). Si se indican ID, solo se procesan esos productos del sitio.';
$_['entry_imp_match']            = 'Buscar el producto en el sistema';
$_['column_imp_site_field']      = 'Campo del sitio';
$_['column_imp_crm_field']       = 'Campo del sistema';
$_['button_imp_add_rule']        = 'Añadir regla';
$_['text_imp_rule_link']         = 'Vínculo existente';
$_['help_imp_match']             = 'Las reglas se comprueban de arriba abajo. Se aplica la primera que encuentra exactamente un producto. Si se encuentran varios, la fila se marca como error y el producto no se modifica. Así, un segundo sitio con los mismos productos se vincula a los registros existentes en lugar de crear duplicados.';
$_['error_imp_rules']            = 'Añada al menos una regla de búsqueda.';
$_['entry_imp_new']              = 'No encontrado en el sistema';
$_['text_imp_new_create']        = 'Crear productos nuevos';
$_['text_imp_new_skip']          = 'Omitir';
$_['text_imp_status_draft']      = 'Estado: borrador';
$_['text_imp_status_active']     = 'Estado: activo';
$_['text_imp_status_site']       = 'Estado: como en el sitio';
$_['text_imp_sku_sku']           = 'Referencia del sistema = referencia del sitio';
$_['text_imp_sku_model']         = 'Referencia del sistema = modelo del sitio';
$_['text_imp_sku_none']          = 'Referencia: según los ajustes del sistema';
$_['entry_imp_match_found']      = 'Encontrado en el sistema';
$_['text_imp_match_link']        = 'Solo vincular';
$_['text_imp_match_update']      = 'Vincular y actualizar';
$_['text_imp_upd_price']         = 'precio';
$_['text_imp_upd_stock']         = 'existencias';
$_['text_imp_upd_status']        = 'estado';
$_['text_imp_upd_content']       = 'Contenido del producto:';
$_['text_imp_upd_names']         = 'nombres, descripciones, SEO';
$_['text_imp_upd_codes']         = 'códigos (modelo, EAN, etc.)';
$_['text_imp_upd_brand']         = 'fabricante';
$_['text_imp_upd_categories']    = 'categorías';
$_['text_imp_upd_images']        = 'imágenes';
$_['text_imp_upd_attributes']    = 'atributos';
$_['text_imp_upd_options']       = 'opciones';
$_['text_imp_content_fill']      = 'Rellenar solo los campos vacíos';
$_['text_imp_content_overwrite'] = 'Sustituir por los datos del sitio (las categorías se añaden)';
$_['entry_imp_content']          = 'Listas de referencia e imágenes';
$_['text_imp_cat_path']          = 'Categorías: buscar por ruta o crear';
$_['text_imp_cat_match']         = 'Categorías: buscar solo existentes';
$_['text_imp_cat_none']          = 'Categorías: no importar';
$_['text_imp_brand_create']      = 'Fabricantes: buscar o crear';
$_['text_imp_brand_match']       = 'Fabricantes: buscar solo existentes';
$_['text_imp_brand_none']        = 'Fabricantes: no importar';
$_['text_imp_images']            = 'Descargar imágenes';
$_['text_imp_link_site']         = 'Guardar los vínculos en el sitio';
$_['entry_imp_dict']             = 'Atributos y opciones';
$_['text_imp_attr_create']       = 'Atributos: buscar por nombre o crear';
$_['text_imp_attr_match']        = 'Atributos: buscar solo existentes';
$_['text_imp_attr_none']         = 'Atributos: no importar';
$_['text_imp_opt_create']        = 'Opciones: buscar por nombre o crear';
$_['text_imp_opt_match']         = 'Opciones: buscar solo existentes';
$_['text_imp_opt_none']          = 'Opciones: no importar';
$_['text_imp_related']           = 'Productos relacionados';
$_['entry_imp_warehouse']        = 'Almacén de existencias';
$_['text_imp_no_warehouse']      = '- No importar existencias -';
$_['entry_imp_langs']            = 'Idiomas';
$_['entry_imp_groups']           = 'Grupos de clientes';
$_['help_imp_groups']            = 'Para promociones, descuentos por cantidad y puntos de recompensa. * indica el grupo predeterminado del sitio (normalmente "Todos los clientes").';
$_['text_imp_auto']              = 'Automáticamente';
$_['text_imp_group_all']         = 'Todos los clientes';
$_['text_imp_group_skip']        = '- No importar -';
$_['button_imp_start']           = 'Iniciar';
$_['button_imp_save']            = 'Guardar ajustes';
$_['text_imp_saved']             = 'Se han guardado los ajustes de importación.';
$_['text_imp_started']           = 'Iniciado, tarea n.º %s';
$_['text_imp_confirm_full']      = '¿Iniciar la importación completa de todos los productos del sitio al sistema?';
$_['text_imp_confirm_rollback']  = '¿Deshacer esta tarea? Los productos creados irán a la papelera, se restaurarán los precios, existencias y estados modificados, y se eliminarán los vínculos nuevos y las categorías y fabricantes vacíos creados durante la importación.';
$_['text_imp_progress']          = 'Progreso e historial';
$_['button_imp_cancel']           = 'Detener';
$_['button_imp_resume']           = 'Reanudar';
$_['button_imp_rollback']         = 'Deshacer';
$_['button_imp_report']           = 'Informe';
$_['button_imp_refresh']          = 'Actualizar';
$_['column_imp_mode']             = 'Modo';
$_['column_imp_status']           = 'Estado';
$_['column_imp_processed']        = 'Procesados';
$_['column_imp_result']           = 'Resultado';
$_['column_imp_date']             = 'Creado';
$_['text_imp_st_queued']          = 'en cola';
$_['text_imp_st_running']         = 'en ejecución';
$_['text_imp_st_done']             = 'completado';
$_['text_imp_st_failed']           = 'fallido';
$_['text_imp_st_cancelled']        = 'detenido';
$_['text_imp_st_interrupted']      = 'interrumpido';
$_['text_imp_st_rolling_back']     = 'deshaciendo…';
$_['text_imp_st_rolled_back']      = 'deshecho';
$_['text_imp_cnt_created']         = 'creados';
$_['text_imp_cnt_linked']          = 'vinculados';
$_['text_imp_cnt_updated']         = 'actualizados';
$_['text_imp_cnt_skipped']         = 'omitidos';
$_['text_imp_cnt_errors']          = 'errores';
$_['text_imp_cnt_warnings']        = 'con avisos';
$_['text_imp_report']              = 'Informe de productos';
$_['text_imp_all']                 = 'Todos';
$_['text_imp_act_create']          = 'Nuevo';
$_['text_imp_act_link']            = 'Vínculo';
$_['text_imp_act_update']          = 'Actualización';
$_['text_imp_act_skip']            = 'Omitir';
$_['text_imp_act_error']           = 'Error';
$_['text_imp_warnings']            = 'Avisos';
$_['placeholder_imp_search']      = 'ID, referencia o nombre';
$_['column_imp_site_id']          = 'ID en el sitio';
$_['column_imp_sku']              = 'Referencia';
$_['column_imp_name']             = 'Nombre';
$_['column_imp_action']           = 'Acción';
$_['column_imp_matched']          = 'Encontrado por';
$_['column_imp_crm_id']           = 'Producto en el sistema';
$_['column_imp_message']          = 'Detalles';
$_['text_imp_preview']            = 'Cómo se verá en el sistema';
$_['text_imp_none']               = 'Sin datos';
$_['error_imp_scope']             = 'El token de acceso no tiene el permiso "Importar productos del sitio al sistema". Actívelo en el sistema: Ajustes → Tokens API.';

// ─── Support: extra blocks ───
$_['icon_about_safe']            = 'fa-power-off';
$_['text_about_safe_title']      = 'Inicio seguro';
$_['text_about_safe']            = '<ul><li>Tras la instalación todo está desactivado: los pedidos, los carritos y el intercambio del catálogo no funcionan y nada cambia en el sitio.</li><li>Active las secciones necesarias y pulse "Guardar" en la parte superior de la página: todas las pestañas se guardan a la vez, sin recargar.</li><li>"Ausentes en el sistema" es "No modificar" de forma predeterminada: los productos del sitio no se desactivan ni se eliminan.</li></ul>';
$_['icon_about_import']          = 'fa-download';
$_['text_about_import_title']    = 'Importación de los productos del sitio al sistema';
$_['text_about_import']          = '<ul><li>Transfiere al sistema los productos existentes del sitio: nombres, descripciones, SEO, precios, existencias, códigos, fabricantes, categorías, imágenes, atributos, opciones y productos relacionados.</li><li>Los productos se buscan en el sistema según reglas (vínculo, referencia, modelo, EAN…): un segundo sitio con los mismos productos se vincula a los registros existentes sin crear duplicados.</li><li>La "Simulación" muestra el resultado de antemano; la importación "De prueba" de unos pocos productos se deshace con un botón.</li><li>Informe de cada producto: qué se creó, vinculó, actualizó u omitió y por qué.</li></ul>';
$_['icon_about_delivery']        = 'fa-truck';
$_['text_about_delivery_title']  = 'Envío';
$_['text_about_delivery']        = '<ul><li>Al tramitar el pedido, el módulo guarda una instantánea del envío: campos del pedido, de la sesión y del formulario, aunque el módulo de envío (incluso cifrado) no los escriba en el pedido.</li><li>Las reglas de análisis determinan el transportista, el tipo de servicio, la ciudad, la oficina o la taquilla. Para Nova Poshta, la ref se busca en las tablas del módulo Nova Poshta del sitio.</li><li>Las reglas se pueden probar con cualquier pedido y los pedidos existentes se pueden analizar de nuevo.</li></ul>';

// ─── Connection Check (Settings tab) ───
$_['entry_check_connection']   = 'Conexión con el sistema';
$_['button_check_connection']  = 'Comprobar conexión';
$_['help_check_connection']    = 'Comprueba la dirección del sistema y el token de acceso de los campos de arriba (funciona antes de guardar): si el sistema responde, si acepta el token y si este sitio está permitido.';
$_['text_check_ok']            = 'Conectado: el sistema respondió en %s ms y aceptó el token. Estados de pedido en el sistema: %s.';
$_['error_check_empty']        = 'Rellene "Dirección del sistema" y "Token de acceso al sistema".';
$_['error_check_domain']       = 'La dirección del sistema debe empezar por https:// (por ejemplo https://demo.growthcontour.com).';
$_['error_check_network']      = 'No se pudo conectar con %s: %s. Compruebe la dirección del sistema y si el servidor del sitio tiene acceso a internet (cortafuegos, certificado SSL).';
$_['error_check_auth']         = 'El sistema rechazó la petición (HTTP %s): %s. Compruebe el token de acceso, sus permisos y que la dirección de este sitio esté entre los dominios permitidos del token.';
$_['error_check_404']          = 'No se encontró ningún sistema en %s (HTTP 404). Compruebe la dirección: no debe llevar una ruta al final.';
$_['error_check_http']         = 'El sistema devolvió el error HTTP %s: %s';

// ─── Send One Order (Orders tab) ───
$_['entry_send_order']         = 'Un solo pedido';
$_['placeholder_send_order']   = 'ID del pedido';
$_['button_send_order']        = 'Enviar';
$_['help_send_order']          = 'Envía al sistema el pedido del sitio con este ID: nuevo o de nuevo (tras corregir un error). No se crean duplicados.';
$_['text_send_order_ok']       = 'El pedido n.º %s se ha enviado y el sistema lo ha aceptado.';
$_['text_send_order_dup']      = 'El pedido n.º %s ya existe en el sistema: datos actualizados, sin duplicado.';
$_['error_send_order_missing'] = 'No se encontró el pedido n.º %s en el sitio.';
$_['error_send_order_push']    = 'El sitio no pudo iniciar el envío (HTTP %s). Detalles: %s. HTTP 401 - no coincide el "Token de acceso del sistema al sitio"; HTTP 0 - el servidor no puede conectarse a sí mismo (DNS, Cloudflare, cortafuegos, SSL): envíe los detalles a su proveedor de alojamiento.';
$_['error_send_order_nolog']   = 'El pedido n.º %s no se envió: el módulo no contactó con el sistema. Revise arriba los puntos de "Comprobación del envío de pedidos".';
$_['error_send_order_failed']  = 'El pedido n.º %s no fue aceptado (HTTP %s): %s';

// ─── Order Transfer Check (Orders tab) ───
$_['text_diag_title']      = 'Comprobación del envío de pedidos';
$_['diag_module_ok']       = 'El módulo está activado.';
$_['diag_module_bad']      = 'El módulo está desactivado: actívelo en la pestaña "Ajustes" y pulse "Guardar".';
$_['diag_orders_ok']       = 'El envío de pedidos está activado.';
$_['diag_orders_bad']      = 'El envío de pedidos está desactivado: actívelo arriba y pulse "Guardar".';
$_['diag_creds_ok']        = 'La dirección del sistema y el token de acceso al sistema están indicados.';
$_['diag_creds_bad']       = 'Falta "Dirección del sistema" o "Token de acceso al sistema" (pestaña "Ajustes").';
$_['diag_events_ok']       = 'Los eventos de pedidos de OpenCart están registrados y activados.';
$_['diag_events_bad']      = 'Faltan eventos de OpenCart o están desactivados: %s. Sin ellos no se envían pedidos. Pulse "Guardar" y el módulo los restaurará.';
$_['diag_files_ok']        = 'Los archivos del módulo están en el sitio y son del mismo paquete.';
$_['diag_files_missing']   = 'Faltan archivos del módulo en el sitio: %s. Súbalos desde el paquete del módulo.';
$_['diag_files_mismatch']  = 'Los archivos del módulo son de paquetes distintos: el controlador del sitio (catalog/controller/extension/module/growthcontour.php) llama a la instantánea del envío, pero el modelo del sitio (catalog/model/extension/module/growthcontour.php) no tiene ese método. Por eso la tramitación del pedido falla al enviarlo. Suba el modelo del mismo paquete.';
$_['diag_last_none']       = 'Todavía no se ha enviado ningún pedido. Haga un pedido de prueba en el sitio y pulse "Guardar" o recargue la página: el resultado aparecerá aquí.';
$_['diag_last_ok']         = 'Último envío: %s, pedido n.º %s - aceptado por el sistema.';
$_['diag_last_bad']        = 'Último envío: %s, pedido n.º %s - error: %s. Detalles en la pestaña "Registro".';

// ─── Delivery ───
$_['tab_delivery']               = 'Envío';
$_['text_delivery_intro']        = 'Al tramitar el pedido, el módulo guarda una instantánea del envío: los campos del pedido y los datos de la sesión y del formulario relacionados con el envío. Así no se pierden datos aunque el módulo de envío (incluso cifrado) no los escriba en el pedido. Después, la instantánea se analiza con las reglas de abajo: transportista, tipo de servicio, ciudad, oficina o taquilla con ref. Para Nova Poshta, la ref se encuentra automáticamente en las tablas del módulo Nova Poshta del sitio: por un UUID de la instantánea o por el número "№123" y la ciudad.';
$_['text_delivery_rules']        = 'Reglas de análisis (JSON)';
$_['help_delivery_rules']        = 'Un array de reglas; se aplica la primera que coincide con el código de envío (<code>shipping_code</code>).<br><code>match</code> - código exacto (<code>novaposhta.poshtomat</code>) o expresión regular (<code>/^novaposhta\\./</code>);<br><code>carrier</code> - transportista (<code>novaposhta</code>); <code>service</code> - <code>warehouse</code> | <code>postomat</code> | <code>address</code> | <code>pickup</code>;<br><code>fields</code> - de dónde tomar los valores: <code>area, area_ref, city, city_ref, point, point_ref, point_number, street, building, flat</code>. Origen: <code>order.shipping_address_1</code>, <code>session.key.key</code>, <code>post.key</code>; con expresión regular - <code>order.shipping_address_1 | /№\\s*(\\d+)/u</code> (1.er grupo); varios - separados por <code>||</code> (el primero no vacío); constante - <code>=text</code>.<br><code>auto: false</code> - desactivar la búsqueda automática de la ref en las tablas de Nova Poshta. Las rutas de <code>session</code> / <code>post</code> se ven con el botón "Instantánea" en la lista de abajo.';
$_['help_delivery_save']         = 'Las reglas se guardan con el botón "Guardar" de la parte superior de la página junto con los demás ajustes.';
$_['entry_delivery_test']        = 'Probar con el pedido n.º';
$_['button_delivery_test']       = 'Probar';
$_['entry_delivery_reparse']     = 'Analizar de nuevo los últimos';
$_['button_delivery_reparse']    = 'Analizar de nuevo';
$_['text_delivery_recent']       = 'Últimos pedidos';
$_['text_delivery_all']          = 'Todos';
$_['text_delivery_st_ok']        = 'Completo';
$_['text_delivery_st_partial']   = 'Parcial';
$_['text_delivery_st_empty']     = 'Vacío';
$_['text_delivery_st_none']      = 'No es un servicio de envío';
$_['text_delivery_empty_list']   = 'Sin datos';
$_['button_delivery_raw']        = 'Instantánea';
$_['column_delivery_method']     = 'Método';
$_['column_delivery_status']     = 'Estado';
$_['column_delivery_city']       = 'Ciudad';
$_['column_delivery_point']      = 'Oficina / dirección';
$_['column_delivery_found']      = 'Encontrado por';
$_['text_delivery_saved']        = 'Reglas guardadas. Pulse "Analizar de nuevo" para aplicarlas a los pedidos existentes.';
$_['text_delivery_reparsed']     = 'Pedidos analizados de nuevo: %s';
$_['error_delivery_rules']       = 'Error en las reglas: %s';
$_['error_delivery_order']       = 'Pedido no encontrado.';

// ─── Import to System: save hint ───
$_['help_imp_save']              = 'Los ajustes de importación se guardan con el botón "Guardar" de la parte superior de la página junto con los demás, y automáticamente al iniciar la importación.';

// Orders queue
$_['diag_queue_bad'] = 'Pedidos rechazados: %d (%s). El motivo está en el registro; después, envíelos de nuevo por su número';
$_['diag_queue_wait'] = 'Pedidos a la espera de otro intento: %d. Se envían automáticamente';
$_['diag_queue_ok'] = 'No hay pedidos en la cola';
$_['text_sync_all_waiting'] = 'Pedidos que el sistema aún no ha aceptado: %d. El motivo está en el registro. Permanecen en la cola y se reenviarán automáticamente.';

// Order state from the system
$_['entry_show_info'] = 'Mostrar al cliente en el pedido';
$_['help_show_info'] = 'El sistema envía el estado del pago, los números de seguimiento y los números de serie (IMEI) del pedido. Lo marcado aparece en la página del pedido en la cuenta del cliente. En la administración, la página del pedido siempre lo muestra todo. En el sistema, active en los ajustes de la integración el envío de cambios de pedidos al sitio.';
$_['text_show_payment'] = 'Estado del pago';
$_['text_show_shipments'] = 'Número de seguimiento y estado del paquete';
$_['text_show_serials'] = 'Números de serie, IMEI';
