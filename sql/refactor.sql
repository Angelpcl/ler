set FOREIGN_KEY_CHECKS = 1;
DROP TABLE `apertura_cierre_caja`, `caja_detalle_mex`, `caja_mex`, `caja_sin_limite`, `cliente_omit_register`, `cobro_rembolso_envio`, `descarga_bodega`, `detail_envio_product`, `envio`, `envio_complemento_promocion`, `envio_detalle`, `envio_promocion`, `fila_paquete`, `fila_ruta`, `impresion_ticket_cobro`, `keylogger_waring`, `lista_precio_mx`, `lista_precio_sucursal`, `mapeo`, `mapeo_detalle`, `movimiento_paquete`, `pago_gasto`, `paises_latam`, `producto`, `promocion`, `promociones`, `promocion_anexo_categoria`, `promocion_complemento`, `promocion_detalle`, `promocion_detalle_anexo`, `promocion_detalle_complemento`, `reparto`, `reparto_detalle`, `reparto_fila`, `reparto_recoleccion`, `ruta`, `ruta_sucursal`, `version`, `viaje`, `viaje_detalle`, `viaje_paquete_denegado`;

DROP TABLE `view_acceso`;

DROP TABLE `cliente_codigo_promocion`, `cliente_historico_call`;

DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'COBRO_SEGURO_MEX';
DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'PRECION_MEX_1';
DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'PRECION_MEX_2';
DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'PRECION_MEX_3';
DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'PRECION_MEX_4';
DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'PRECION_MEX_5';
DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'RANGO_FILA_DOS';
DELETE FROM `esys_setting` WHERE `esys_setting`.`clave` = 'RANGO_FILA_UNO';


DROP VIEW IF EXISTS `view_ticket`;
CREATE VIEW `view_ticket`  AS SELECT `ticket`.`id` AS `id`, `ticket`.`clave` AS `clave`, `ticket`.`tipo_id` AS `tipo_id`, `tipo`.`singular` AS `tipo`, `ticket`.`envio_id` AS `envio_id`, `ticket`.`cliente_id` AS `cliente_id`, `ticket`.`descripcion` AS `descripcion`, `ticket`.`is_used` AS `is_used`, `ticket`.`is_rembolso` AS `is_rembolso`, `ticket`.`status` AS `status`, `ticket`.`proyecto` AS `proyecto`, `ticket`.`producto` AS `producto`, `ticket`.`clasificacion` AS `clasificacion`, `ticket`.`created_at` AS `created_at`, concat_ws(' ',`created_user`.`nombre`,`created_user`.`apellidos`) AS `created_by_user`, `ticket`.`created_by` AS `created_by`, `ticket`.`updated_at` AS `updated_at`, `ticket`.`updated_by` AS `updated_by`, concat_ws(' ',`updated_user`.`nombre`,`updated_user`.`apellidos`) AS `updated_by_user`, `cliente_razon_social`.`nombre` AS `cliente_razon_social_name` FROM (((((`ticket` left join `esys_lista_desplegable` `tipo` on((`ticket`.`tipo_id` = `tipo`.`id`))) left join `user` `created_user` on((`ticket`.`created_by` = `created_user`.`id`))) left join `user` `updated_user` on((`ticket`.`updated_by` = `updated_user`.`id`))) left join `cliente_razon_social` `cliente_user` on((`ticket`.`cliente_id` = `cliente_user`.`id`))) left join `cliente_razon_social` on((`cliente_user`.`id` = `cliente_razon_social`.`id`))) ;

ALTER TABLE `ticket` DROP `lerco_dev`;

DROP VIEW `view_cliente`;