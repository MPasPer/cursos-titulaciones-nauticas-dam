-- Instalación consolidada de estructura, 24-11-2026. Sólo esquema NUEVO.
-- No ejecutar en cursos_nauticos_pruebas ni sobre la base ya existente.
-- Detener ante el primer error. No contiene datos iniciales.
USE `cursos_nauticos_instalacion`;
SET NAMES utf8mb4 COLLATE utf8mb4_es_0900_ai_ci;
SET SESSION time_zone = '+00:00';

-- A. Tablas, claves e índices y CHECK

CREATE TABLE `acreditaciones` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_actuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_comprobacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `objeto_comprobacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `criterio_comprobacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_resultado` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `alcance_resultado` text COLLATE utf8mb4_es_0900_ai_ci,
  `organo_responsable` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `resultado_acreditacion_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_acreditaciones_resultado_acreditacion_id` (`resultado_acreditacion_id`),
  CONSTRAINT `chk_acreditaciones_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_acreditaciones_contexto_comprobacion` CHECK ((char_length(trim(`contexto_comprobacion`)) > 0)),
  CONSTRAINT `chk_acreditaciones_criterio_comprobacion` CHECK ((char_length(trim(`criterio_comprobacion`)) > 0)),
  CONSTRAINT `chk_acreditaciones_fundamento_resultado` CHECK ((char_length(trim(`fundamento_resultado`)) > 0)),
  CONSTRAINT `chk_acreditaciones_objeto_comprobacion` CHECK ((char_length(trim(`objeto_comprobacion`)) > 0)),
  CONSTRAINT `chk_acreditaciones_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_acreditaciones_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `acreditaciones_evidencias` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_evidencia` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_utilizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contenido_utilizado` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_utilizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `alcance_probatorio` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `acreditacion_id` bigint NOT NULL,
  `funcion_evidencia_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_acreditaciones_evidencias_acreditacion_id` (`acreditacion_id`),
  KEY `idx_acreditaciones_evidencias_funcion_evidencia_id` (`funcion_evidencia_id`),
  CONSTRAINT `chk_acreditaciones_evidencias_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_acreditaciones_evidencias_contenido_utilizado` CHECK ((char_length(trim(`contenido_utilizado`)) > 0)),
  CONSTRAINT `chk_acreditaciones_evidencias_contexto_utilizacion` CHECK ((char_length(trim(`contexto_utilizacion`)) > 0)),
  CONSTRAINT `chk_acreditaciones_evidencias_fundamento_utilizacion` CHECK ((char_length(trim(`fundamento_utilizacion`)) > 0)),
  CONSTRAINT `chk_acreditaciones_evidencias_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_acreditaciones_evidencias_referencia_evidencia` CHECK ((char_length(trim(`referencia_evidencia`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actas` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK; no sustituida por referencia',
  `referencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'No blanca; distinción por Empresa + ejercicio + referencia',
  `ejercicio_referencia` int NOT NULL COMMENT 'Ejercicio informado, no calculado desde created_at o año actual',
  `codigo` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Auxiliar; ámbito de unicidad por resolver antes del uso que lo requiera',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación no blanca; no clave única',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Descripción complementaria',
  `motivo_iniciativa` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Motivo cuando conste',
  `procedencia_iniciativa` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Procedencia cuando conste',
  `decision_realizacion` tinyint(1) DEFAULT NULL COMMENT 'Decisión expresa; ausencia, false y true distintos',
  `fundamento_decision` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Necesario en contenido suficiente cuando la decisión lo exija',
  `preparacion_consolidada` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Hecho de preparación; no equivalente a Estado o activo',
  `contexto_condiciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Contenido suficiente cuando se requiera preparar; no motor de reglas por texto libre',
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Referencia recuperable a condiciones/fuentes usadas; necesaria al consolidar preparación',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad, no cierre o preparación',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Modificación técnica, no Fecha funcional',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica autorizada; no efecto de desactivación',
  `titulo_id` bigint NOT NULL COMMENT 'Referencia a titulos.id',
  `empresa_id` bigint NOT NULL COMMENT 'Referencia a empresas.id responsable',
  `estado_acta_id` bigint NOT NULL COMMENT 'Referencia a tipos.id; uso acta.estado_acta, sin estado inicial inventado',
  `convocatoria_prevista_id` bigint DEFAULT NULL,
  `lugar_examen_previsto_id` bigint DEFAULT NULL,
  `plantilla_origen_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_actas_referencia` (`empresa_id`,`ejercicio_referencia`,`referencia`),
  KEY `idx_actas_titulo_id` (`titulo_id`),
  KEY `idx_actas_estado_acta_id` (`estado_acta_id`),
  KEY `idx_actas_convocatoria_prevista_id` (`convocatoria_prevista_id`),
  KEY `idx_actas_lugar_examen_previsto_id` (`lugar_examen_previsto_id`),
  KEY `idx_actas_plantilla_origen_id` (`plantilla_origen_id`),
  CONSTRAINT `chk_actas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_actas_decision_realizacion` CHECK ((`decision_realizacion` in (0,1))),
  CONSTRAINT `chk_actas_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_actas_preparacion_consolidada` CHECK ((`preparacion_consolidada` in (0,1))),
  CONSTRAINT `chk_actas_referencia` CHECK ((char_length(trim(`referencia`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actas_buques` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_asignacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_compromiso` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `condiciones_utilizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_comprobacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_asignacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `acta_id` bigint NOT NULL,
  `buque_id` bigint NOT NULL,
  `uso_previsto_id` bigint DEFAULT NULL,
  `estado_asignacion_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_abq_acta_id` (`acta_id`),
  KEY `idx_abq_buque_id` (`buque_id`),
  KEY `idx_abq_uso_previsto_id` (`uso_previsto_id`),
  KEY `idx_abq_estado_asignacion_id` (`estado_asignacion_id`),
  CONSTRAINT `chk_abq_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_abq_contexto_asignacion` CHECK ((char_length(trim(`contexto_asignacion`)) > 0)),
  CONSTRAINT `chk_abq_contexto_compromiso` CHECK ((char_length(trim(`contexto_compromiso`)) > 0)),
  CONSTRAINT `chk_abq_fundamento_asignacion` CHECK ((char_length(trim(`fundamento_asignacion`)) > 0)),
  CONSTRAINT `chk_abq_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_abq_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actas_instructores` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_participacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `responsabilidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `es_responsable` tinyint(1) DEFAULT NULL,
  `horas_previstas` decimal(65,30) DEFAULT NULL,
  `horas_realizadas` decimal(65,30) DEFAULT NULL,
  `contexto_horas` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `acta_id` bigint NOT NULL,
  `instructor_id` bigint NOT NULL,
  `funcion_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ai_acta_id` (`acta_id`),
  KEY `idx_ai_instructor_id` (`instructor_id`),
  KEY `idx_ai_funcion_id` (`funcion_id`),
  CONSTRAINT `chk_ai_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_ai_contexto_horas` CHECK ((((`horas_previstas` is null) and (`horas_realizadas` is null)) or ((`contexto_horas` is not null) and (char_length(trim(`contexto_horas`)) > 0)))),
  CONSTRAINT `chk_ai_contexto_participacion` CHECK ((char_length(trim(`contexto_participacion`)) > 0)),
  CONSTRAINT `chk_ai_es_responsable` CHECK ((`es_responsable` in (0,1))),
  CONSTRAINT `chk_ai_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_ai_horas_previstas` CHECK ((`horas_previstas` >= 0)),
  CONSTRAINT `chk_ai_horas_realizadas` CHECK ((`horas_realizadas` >= 0)),
  CONSTRAINT `chk_ai_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_ai_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actas_normativas` (
  `acta_id` bigint NOT NULL COMMENT 'Parte de PK compuesta y referencia a actas.id',
  `normativa_id` bigint NOT NULL COMMENT 'Parte de PK compuesta y referencia a normativas.id',
  PRIMARY KEY (`acta_id`,`normativa_id`),
  KEY `idx_actas_normativas_normativa_id` (`normativa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actas_practicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_prevision` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_recursos_asignados` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_realizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `duracion_prevista_horas` decimal(65,30) DEFAULT NULL,
  `duracion_realizada_horas` decimal(65,30) DEFAULT NULL,
  `realizacion_completa` tinyint(1) DEFAULT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `acta_id` bigint NOT NULL,
  `practica_id` bigint NOT NULL,
  `lugar_practica_id` bigint DEFAULT NULL,
  `modalidad_prevista_id` bigint DEFAULT NULL,
  `modalidad_efectiva_id` bigint DEFAULT NULL,
  `estado_realizacion_id` bigint DEFAULT NULL,
  `realizacion_combinada_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_ap_acta_codigo` (`acta_id`,`codigo`),
  KEY `idx_ap_acta_id` (`acta_id`),
  KEY `idx_ap_practica_id` (`practica_id`),
  KEY `idx_ap_lugar_practica_id` (`lugar_practica_id`),
  KEY `idx_ap_modalidad_prevista_id` (`modalidad_prevista_id`),
  KEY `idx_ap_modalidad_efectiva_id` (`modalidad_efectiva_id`),
  KEY `idx_ap_estado_realizacion_id` (`estado_realizacion_id`),
  KEY `idx_ap_realizacion_combinada_id` (`realizacion_combinada_id`),
  CONSTRAINT `chk_ap_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_ap_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_ap_codigo_normalizado` CHECK (((`codigo` is null) or (length(`codigo`) = length(trim(`codigo`))))),
  CONSTRAINT `chk_ap_contexto_condiciones` CHECK ((char_length(trim(`contexto_condiciones`)) > 0)),
  CONSTRAINT `chk_ap_duracion_prevista_horas` CHECK ((`duracion_prevista_horas` >= 0)),
  CONSTRAINT `chk_ap_duracion_realizada_horas` CHECK ((`duracion_realizada_horas` >= 0)),
  CONSTRAINT `chk_ap_hecho_fundamentado` CHECK ((((`duracion_realizada_horas` is null) and (`realizacion_completa` is null)) or ((`fundamento_registro` is not null) and (char_length(trim(`fundamento_registro`)) > 0) and (`contexto_realizacion` is not null) and (char_length(trim(`contexto_realizacion`)) > 0)))),
  CONSTRAINT `chk_ap_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_ap_realizacion_completa` CHECK ((`realizacion_completa` in (0,1))),
  CONSTRAINT `chk_ap_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actas_practicas_contenidos` (
  `acta_practica_id` bigint NOT NULL,
  `contenido_practica_id` bigint NOT NULL,
  PRIMARY KEY (`acta_practica_id`,`contenido_practica_id`),
  KEY `idx_apc_acta_practica_id` (`acta_practica_id`),
  KEY `idx_apc_contenido_practica_id` (`contenido_practica_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actas_practicas_instructores` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_intervencion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `responsabilidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `intervencion_efectiva` tinyint(1) DEFAULT NULL,
  `duracion_intervencion_horas` decimal(65,30) DEFAULT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `acta_practica_id` bigint NOT NULL,
  `instructor_id` bigint NOT NULL,
  `funcion_docente_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_api_acta_practica_id` (`acta_practica_id`),
  KEY `idx_api_instructor_id` (`instructor_id`),
  KEY `idx_api_funcion_docente_id` (`funcion_docente_id`),
  CONSTRAINT `chk_api_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_api_contexto_intervencion` CHECK ((char_length(trim(`contexto_intervencion`)) > 0)),
  CONSTRAINT `chk_api_duracion_intervencion_horas` CHECK ((`duracion_intervencion_horas` >= 0)),
  CONSTRAINT `chk_api_fundamento` CHECK ((((`intervencion_efectiva` is null) and (`duracion_intervencion_horas` is null)) or ((`fundamento_registro` is not null) and (char_length(trim(`fundamento_registro`)) > 0)))),
  CONSTRAINT `chk_api_intervencion_efectiva` CHECK ((`intervencion_efectiva` in (0,1))),
  CONSTRAINT `chk_api_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actividades_teoricas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_previsto` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_efectivo` text COLLATE utf8mb4_es_0900_ai_ci,
  `duracion_prevista_horas` decimal(65,30) DEFAULT NULL,
  `duracion_efectiva_horas` decimal(65,30) DEFAULT NULL,
  `imparticion_completa` tinyint(1) DEFAULT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `acta_id` bigint NOT NULL,
  `estado_actividad_id` bigint DEFAULT NULL,
  `modalidad_prevista_id` bigint DEFAULT NULL,
  `modalidad_efectiva_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_act_teo_acta_codigo` (`acta_id`,`codigo`),
  KEY `idx_act_teo_acta_id` (`acta_id`),
  KEY `idx_act_teo_estado_actividad_id` (`estado_actividad_id`),
  KEY `idx_act_teo_modalidad_prevista_id` (`modalidad_prevista_id`),
  KEY `idx_act_teo_modalidad_efectiva_id` (`modalidad_efectiva_id`),
  CONSTRAINT `chk_act_teo_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_act_teo_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_act_teo_codigo_normalizado` CHECK (((`codigo` is null) or (length(`codigo`) = length(trim(`codigo`))))),
  CONSTRAINT `chk_act_teo_contexto_condiciones` CHECK ((char_length(trim(`contexto_condiciones`)) > 0)),
  CONSTRAINT `chk_act_teo_contexto_efectivo` CHECK ((((`duracion_efectiva_horas` is null) and (`imparticion_completa` is null)) or ((`contexto_efectivo` is not null) and (char_length(trim(`contexto_efectivo`)) > 0)))),
  CONSTRAINT `chk_act_teo_duracion_efectiva_horas` CHECK ((`duracion_efectiva_horas` >= 0)),
  CONSTRAINT `chk_act_teo_duracion_prevista_horas` CHECK ((`duracion_prevista_horas` >= 0)),
  CONSTRAINT `chk_act_teo_fundamento_hecho` CHECK ((((`duracion_efectiva_horas` is null) and (`imparticion_completa` is null)) or ((`fundamento_registro` is not null) and (char_length(trim(`fundamento_registro`)) > 0)))),
  CONSTRAINT `chk_act_teo_imparticion_completa` CHECK ((`imparticion_completa` in (0,1))),
  CONSTRAINT `chk_act_teo_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_act_teo_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actividades_teoricas_contenidos` (
  `actividad_teorica_id` bigint NOT NULL,
  `contenido_teorico_id` bigint NOT NULL,
  PRIMARY KEY (`actividad_teorica_id`,`contenido_teorico_id`),
  KEY `idx_atc_actividad_teorica_id` (`actividad_teorica_id`),
  KEY `idx_atc_contenido_teorico_id` (`contenido_teorico_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `actividades_teoricas_instructores` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_intervencion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `intervencion_efectiva` tinyint(1) DEFAULT NULL,
  `duracion_intervencion_horas` decimal(65,30) DEFAULT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `actividad_teorica_id` bigint NOT NULL,
  `instructor_id` bigint NOT NULL,
  `funcion_docente_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ati_actividad_teorica_id` (`actividad_teorica_id`),
  KEY `idx_ati_instructor_id` (`instructor_id`),
  KEY `idx_ati_funcion_docente_id` (`funcion_docente_id`),
  CONSTRAINT `chk_ati_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_ati_contexto_intervencion` CHECK ((char_length(trim(`contexto_intervencion`)) > 0)),
  CONSTRAINT `chk_ati_duracion_intervencion_horas` CHECK ((`duracion_intervencion_horas` >= 0)),
  CONSTRAINT `chk_ati_fundamento_hecho` CHECK ((((`intervencion_efectiva` is null) and (`duracion_intervencion_horas` is null)) or ((`fundamento_registro` is not null) and (char_length(trim(`fundamento_registro`)) > 0)))),
  CONSTRAINT `chk_ati_intervencion_efectiva` CHECK ((`intervencion_efectiva` in (0,1))),
  CONSTRAINT `chk_ati_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos` (
  `id` bigint NOT NULL COMMENT 'PK y FK compartida; no generación independiente ni persona_id adicional',
  `codigo_alumno` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Referencia académica opcional, única cuando informada en el Sistema',
  `observaciones_academicas` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Información propia de la condición de Alumno',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad académica independiente de Persona.activo',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la extensión Alumno',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Modificación de la extensión, no de Persona',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica de esta extensión bajo actuación admitida',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_alumnos_codigo` (`codigo_alumno`),
  CONSTRAINT `chk_alumnos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_alumnos_codigo_alumno` CHECK ((char_length(trim(`codigo_alumno`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_acta` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK propia de la participación; distinta de Alumno.id',
  `codigo_expediente` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Distinción cuando informado dentro del Acta concreta',
  `contexto_incorporacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Contexto suficiente, no blanco',
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Referencia suficiente y recuperable al conjunto utilizado',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Complementaria; no acredita cumplimiento',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de esta participación',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la participación',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Modificación técnica de esta fila',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida',
  `alumno_id` bigint NOT NULL COMMENT 'Referencia a alumnos.id, no a una Persona sin condición de Alumno',
  `acta_id` bigint NOT NULL COMMENT 'Referencia al Acta de esta participación',
  `estado_participacion_id` bigint NOT NULL COMMENT 'Referencia a tipos.id; uso alumno_acta.estado_participacion',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_alumnos_acta_expediente` (`acta_id`,`codigo_expediente`),
  KEY `idx_alumnos_acta_alumno_id` (`alumno_id`),
  KEY `idx_alumnos_acta_estado_participacion_id` (`estado_participacion_id`),
  CONSTRAINT `chk_alumnos_acta_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_alumnos_acta_codigo_expediente` CHECK ((char_length(trim(`codigo_expediente`)) > 0)),
  CONSTRAINT `chk_alumnos_acta_contexto_incorporacion` CHECK ((char_length(trim(`contexto_incorporacion`)) > 0)),
  CONSTRAINT `chk_alumnos_acta_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_acta_actividades_teoricas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_participacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `asistencia` tinyint(1) DEFAULT NULL,
  `participacion_efectiva` tinyint(1) DEFAULT NULL,
  `duracion_individual_horas` decimal(65,30) DEFAULT NULL,
  `proporcion_participacion` decimal(65,30) DEFAULT NULL,
  `base_proporcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `finalizada` tinyint(1) DEFAULT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_id` bigint NOT NULL,
  `actividad_teorica_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_aat_alumno_acta_id` (`alumno_acta_id`),
  KEY `idx_aat_actividad_teorica_id` (`actividad_teorica_id`),
  CONSTRAINT `chk_aat_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_aat_asistencia` CHECK ((`asistencia` in (0,1))),
  CONSTRAINT `chk_aat_base_proporcion` CHECK (((`proporcion_participacion` is null) or ((`base_proporcion` is not null) and (char_length(trim(`base_proporcion`)) > 0)))),
  CONSTRAINT `chk_aat_contexto_participacion` CHECK ((char_length(trim(`contexto_participacion`)) > 0)),
  CONSTRAINT `chk_aat_duracion_individual_horas` CHECK ((`duracion_individual_horas` >= 0)),
  CONSTRAINT `chk_aat_finalizada` CHECK ((`finalizada` in (0,1))),
  CONSTRAINT `chk_aat_fundamento_hecho` CHECK ((((`asistencia` is null) and (`participacion_efectiva` is null) and (`duracion_individual_horas` is null) and (`proporcion_participacion` is null) and (`finalizada` is null)) or ((`fundamento_registro` is not null) and (char_length(trim(`fundamento_registro`)) > 0)))),
  CONSTRAINT `chk_aat_participacion_efectiva` CHECK ((`participacion_efectiva` in (0,1))),
  CONSTRAINT `chk_aat_proporcion_participacion` CHECK ((`proporcion_participacion` between 0 and 1)),
  CONSTRAINT `chk_aat_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_acta_convocatorias` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_inscripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_participacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `intencion_presentacion` tinyint(1) DEFAULT NULL,
  `inscrita` tinyint(1) DEFAULT NULL,
  `presentada` tinyint(1) DEFAULT NULL,
  `contexto_inscripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_admision` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_presentacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_situacion_tasa` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_id` bigint NOT NULL,
  `convocatoria_id` bigint NOT NULL,
  `estado_participacion_id` bigint DEFAULT NULL,
  `situacion_admision_id` bigint DEFAULT NULL,
  `lugar_examen_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_alumnos_acta_convocatorias_alumno_acta_id` (`alumno_acta_id`),
  KEY `idx_alumnos_acta_convocatorias_convocatoria_id` (`convocatoria_id`),
  KEY `idx_alumnos_acta_convocatorias_estado_participacion_id` (`estado_participacion_id`),
  KEY `idx_alumnos_acta_convocatorias_situacion_admision_id` (`situacion_admision_id`),
  KEY `idx_alumnos_acta_convocatorias_lugar_examen_id` (`lugar_examen_id`),
  CONSTRAINT `chk_alumnos_acta_convocatorias_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_alumnos_acta_convocatorias_contexto_participacion` CHECK ((char_length(trim(`contexto_participacion`)) > 0)),
  CONSTRAINT `chk_alumnos_acta_convocatorias_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_alumnos_acta_convocatorias_inscrita` CHECK ((`inscrita` in (0,1))),
  CONSTRAINT `chk_alumnos_acta_convocatorias_inscrita_contexto` CHECK (((`inscrita` is null) or ((`contexto_inscripcion` is not null) and (char_length(trim(`contexto_inscripcion`)) > 0)))),
  CONSTRAINT `chk_alumnos_acta_convocatorias_intencion_presentacion` CHECK ((`intencion_presentacion` in (0,1))),
  CONSTRAINT `chk_alumnos_acta_convocatorias_presentada` CHECK ((`presentada` in (0,1))),
  CONSTRAINT `chk_alumnos_acta_convocatorias_presentada_contexto` CHECK (((`presentada` is null) or ((`contexto_presentacion` is not null) and (char_length(trim(`contexto_presentacion`)) > 0)))),
  CONSTRAINT `chk_alumnos_acta_convocatorias_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_acta_instructores` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_atencion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `responsabilidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `es_principal` tinyint(1) DEFAULT NULL,
  `contexto_seguimiento` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_id` bigint NOT NULL,
  `instructor_id` bigint NOT NULL,
  `funcion_individual_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_aai_alumno_acta_id` (`alumno_acta_id`),
  KEY `idx_aai_instructor_id` (`instructor_id`),
  KEY `idx_aai_funcion_individual_id` (`funcion_individual_id`),
  CONSTRAINT `chk_aai_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_aai_contexto_atencion` CHECK ((char_length(trim(`contexto_atencion`)) > 0)),
  CONSTRAINT `chk_aai_es_principal` CHECK ((`es_principal` in (0,1))),
  CONSTRAINT `chk_aai_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_aai_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_aai_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_acta_practicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_participacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `duracion_prevista_individual_horas` decimal(65,30) DEFAULT NULL,
  `duracion_realizada_horas` decimal(65,30) DEFAULT NULL,
  `duracion_reconocida_horas` decimal(65,30) DEFAULT NULL,
  `fundamento_duracion_reconocida` text COLLATE utf8mb4_es_0900_ai_ci,
  `puntuacion` decimal(65,30) DEFAULT NULL,
  `escala_puntuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `criterio_evaluacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_resultado` text COLLATE utf8mb4_es_0900_ai_ci,
  `validada` tinyint(1) DEFAULT NULL,
  `fundamento_validacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_id` bigint NOT NULL,
  `acta_practica_id` bigint NOT NULL,
  `estado_participacion_id` bigint DEFAULT NULL,
  `resultado_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_aap_alumno_acta_id` (`alumno_acta_id`),
  KEY `idx_aap_acta_practica_id` (`acta_practica_id`),
  KEY `idx_aap_estado_participacion_id` (`estado_participacion_id`),
  KEY `idx_aap_resultado_id` (`resultado_id`),
  CONSTRAINT `chk_aap_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_aap_contexto_participacion` CHECK ((char_length(trim(`contexto_participacion`)) > 0)),
  CONSTRAINT `chk_aap_duracion_prevista_individual_horas` CHECK ((`duracion_prevista_individual_horas` >= 0)),
  CONSTRAINT `chk_aap_duracion_realizada_horas` CHECK ((`duracion_realizada_horas` >= 0)),
  CONSTRAINT `chk_aap_duracion_reconocida_horas` CHECK ((`duracion_reconocida_horas` >= 0)),
  CONSTRAINT `chk_aap_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_aap_horas_reconocidas` CHECK (((`duracion_reconocida_horas` is null) or ((`fundamento_duracion_reconocida` is not null) and (char_length(trim(`fundamento_duracion_reconocida`)) > 0)))),
  CONSTRAINT `chk_aap_puntuacion` CHECK (((`puntuacion` is null) or ((`escala_puntuacion` is not null) and (char_length(trim(`escala_puntuacion`)) > 0) and (`criterio_evaluacion` is not null) and (char_length(trim(`criterio_evaluacion`)) > 0)))),
  CONSTRAINT `chk_aap_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_aap_validacion` CHECK (((`validada` is null) or ((`fundamento_validacion` is not null) and (char_length(trim(`fundamento_validacion`)) > 0)))),
  CONSTRAINT `chk_aap_validada` CHECK ((`validada` in (0,1)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_acta_traslados` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_traslado` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_origen` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_destino` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `motivo` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_solicitud` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_autorizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_gestion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_traslado` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_antecedentes` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_aprovechamiento` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_academico` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_economico` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_consecuencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_historico` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `origen_id` bigint NOT NULL,
  `destino_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_aatr_origen_id` (`origen_id`),
  KEY `idx_aatr_destino_id` (`destino_id`),
  CONSTRAINT `chk_aatr_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_aatr_contexto_destino` CHECK ((char_length(trim(`contexto_destino`)) > 0)),
  CONSTRAINT `chk_aatr_contexto_origen` CHECK ((char_length(trim(`contexto_origen`)) > 0)),
  CONSTRAINT `chk_aatr_contexto_traslado` CHECK ((char_length(trim(`contexto_traslado`)) > 0)),
  CONSTRAINT `chk_aatr_fundamento_traslado` CHECK ((char_length(trim(`fundamento_traslado`)) > 0)),
  CONSTRAINT `chk_aatr_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_aatr_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_examen_general` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_evaluacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `puntuacion` decimal(65,30) DEFAULT NULL,
  `escala_puntuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `criterio_evaluacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_resultado` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `participacion_id` bigint NOT NULL,
  `resultado_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_alumnos_examen_general_participacion` (`participacion_id`),
  KEY `idx_alumnos_examen_general_participacion_id` (`participacion_id`),
  KEY `idx_alumnos_examen_general_resultado_id` (`resultado_id`),
  CONSTRAINT `chk_alumnos_examen_general_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_alumnos_examen_general_contexto_evaluacion` CHECK ((char_length(trim(`contexto_evaluacion`)) > 0)),
  CONSTRAINT `chk_alumnos_examen_general_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_alumnos_examen_general_puntuacion` CHECK (((`puntuacion` is null) or ((`escala_puntuacion` is not null) and (char_length(trim(`escala_puntuacion`)) > 0) and (`fundamento_resultado` is not null) and (char_length(trim(`fundamento_resultado`)) > 0)))),
  CONSTRAINT `chk_alumnos_examen_general_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_alumnos_examen_general_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_examen_materia` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_evaluacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `puntuacion` decimal(65,30) DEFAULT NULL,
  `escala_puntuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `criterio_evaluacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `numero_aciertos` int DEFAULT NULL,
  `numero_fallos` int DEFAULT NULL,
  `numero_blancos` int DEFAULT NULL,
  `fundamento_resultado` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_id` bigint NOT NULL,
  `participacion_origen_id` bigint DEFAULT NULL,
  `materia_id` bigint NOT NULL,
  `resultado_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_aex_materia_participacion_unidad` (`participacion_origen_id`,`materia_id`),
  KEY `idx_aex_mat_alumno_acta` (`alumno_acta_id`),
  KEY `idx_aex_mat_participacion_origen` (`participacion_origen_id`),
  KEY `idx_aex_mat_materia` (`materia_id`),
  KEY `idx_aex_mat_resultado` (`resultado_id`),
  CONSTRAINT `chk_aex_mat_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_aex_mat_contexto_evaluacion` CHECK ((char_length(trim(`contexto_evaluacion`)) > 0)),
  CONSTRAINT `chk_aex_mat_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_aex_mat_numero_aciertos` CHECK ((`numero_aciertos` >= 0)),
  CONSTRAINT `chk_aex_mat_numero_blancos` CHECK ((`numero_blancos` >= 0)),
  CONSTRAINT `chk_aex_mat_numero_fallos` CHECK ((`numero_fallos` >= 0)),
  CONSTRAINT `chk_aex_mat_puntuacion_contexto` CHECK (((`puntuacion` is null) or ((`escala_puntuacion` is not null) and (char_length(trim(`escala_puntuacion`)) > 0) and (`criterio_evaluacion` is not null) and (char_length(trim(`criterio_evaluacion`)) > 0)))),
  CONSTRAINT `chk_aex_mat_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_aex_mat_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `alumnos_examen_modulo` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_evaluacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `puntuacion` decimal(65,30) DEFAULT NULL,
  `escala_puntuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `criterio_evaluacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_resultado` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_id` bigint NOT NULL,
  `participacion_origen_id` bigint DEFAULT NULL,
  `modulo_id` bigint NOT NULL,
  `resultado_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_aex_modulo_participacion_unidad` (`participacion_origen_id`,`modulo_id`),
  KEY `idx_aex_mod_alumno_acta` (`alumno_acta_id`),
  KEY `idx_aex_mod_participacion_origen` (`participacion_origen_id`),
  KEY `idx_aex_mod_modulo` (`modulo_id`),
  KEY `idx_aex_mod_resultado` (`resultado_id`),
  CONSTRAINT `chk_aex_mod_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_aex_mod_contexto_evaluacion` CHECK ((char_length(trim(`contexto_evaluacion`)) > 0)),
  CONSTRAINT `chk_aex_mod_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_aex_mod_puntuacion_contexto` CHECK (((`puntuacion` is null) or ((`escala_puntuacion` is not null) and (char_length(trim(`escala_puntuacion`)) > 0) and (`criterio_evaluacion` is not null) and (char_length(trim(`criterio_evaluacion`)) > 0)))),
  CONSTRAINT `chk_aex_mod_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_aex_mod_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `aplicaciones_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable del episodio o componente auxiliar',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Discriminador estable del concepto admitido, inicialmente Acta o AlumnoActa; no nombre libre de tabla/clase',
  `entidad_id` bigint NOT NULL COMMENT 'Identidad real del único elemento asociado; se interpreta con entidad_type',
  `empresa_id` bigint NOT NULL COMMENT 'Empresa del contexto de aplicación comprobado; no se reconstruye sólo desde pertenencia actual',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia estable del episodio funcional, no simple nombre de operación o timestamp',
  `uso_configuracion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Uso conocido con contrato de parámetros/condiciones; no expresión ejecutable libre',
  `revision_asignada_id` bigint NOT NULL COMMENT 'Revisión concreta del perfil asignado que se consultó',
  `revision_general_id` bigint NOT NULL COMMENT 'Revisión concreta de la general pertinente a la resolución',
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Referencia estable al conjunto/contexto recuperable que fundamentó la aplicación; no fila mutable aislada',
  `referencia_regla_resolucion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Identidad/versión recuperable del contrato de resolución y alcance de parámetros del uso',
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Objeto y alcance suficientes; no depósito arbitrario de parámetros',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Conservación técnica, no fecha funcional ni selector de revisión',
  `referencia_actor` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Actor/origen interpretable cuando exista, sin identidad ficticia o permiso implícito',
  `fundamento_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente del episodio conservado',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg6_0` (`empresa_id`,`referencia_actuacion`,`uso_configuracion`,`entidad_type`,`entidad_id`),
  KEY `idxp_cfg6_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_cfg6_revision_asignada_id` (`revision_asignada_id`),
  KEY `idx_cfg6_revision_general_id` (`revision_general_id`),
  CONSTRAINT `chk_cfg6_0` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_cfg6_1` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_cfg6_2` CHECK ((char_length(trim(`uso_configuracion`)) > 0)),
  CONSTRAINT `chk_cfg6_3` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_cfg6_4` CHECK ((char_length(trim(`referencia_regla_resolucion`)) > 0)),
  CONSTRAINT `chk_cfg6_5` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_cfg6_6` CHECK ((char_length(trim(`fundamento_aplicacion`)) > 0)),
  CONSTRAINT `chk_cfg6_7` CHECK ((`entidad_type` in (_utf8mb4'acta',_utf8mb4'alumno_acta')))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `apuntes_causantes` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_causante` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_relacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_relacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `alcance_imputacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_reparto` text COLLATE utf8mb4_es_0900_ai_ci,
  `base_reparto` text COLLATE utf8mb4_es_0900_ai_ci,
  `porcentaje_distribucion` decimal(65,30) DEFAULT NULL,
  `importe_asociado` decimal(65,30) DEFAULT NULL,
  `fundamento_reparto` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_historico` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `apunte_contable_id` bigint NOT NULL,
  `funcion_causante_id` bigint NOT NULL,
  `motivo_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ca_apunte_contable_id` (`apunte_contable_id`),
  KEY `idx_ca_funcion_causante_id` (`funcion_causante_id`),
  KEY `idx_ca_motivo_id` (`motivo_id`),
  CONSTRAINT `chk_ca_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_ca_alcance_imputacion` CHECK ((char_length(trim(`alcance_imputacion`)) > 0)),
  CONSTRAINT `chk_ca_contexto_relacion` CHECK ((char_length(trim(`contexto_relacion`)) > 0)),
  CONSTRAINT `chk_ca_fundamento_relacion` CHECK ((char_length(trim(`fundamento_relacion`)) > 0)),
  CONSTRAINT `chk_ca_importe_asociado` CHECK ((`importe_asociado` >= 0)),
  CONSTRAINT `chk_ca_porcentaje_distribucion` CHECK ((`porcentaje_distribucion` between 0 and 100)),
  CONSTRAINT `chk_ca_referencia_causante` CHECK ((char_length(trim(`referencia_causante`)) > 0)),
  CONSTRAINT `chk_ca_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_ca_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_ca_reparto` CHECK ((((`porcentaje_distribucion` is null) and (`importe_asociado` is null)) or ((`base_reparto` is not null) and (char_length(trim(`base_reparto`)) > 0) and (`contexto_reparto` is not null) and (char_length(trim(`contexto_reparto`)) > 0) and (`fundamento_reparto` is not null) and (char_length(trim(`fundamento_reparto`)) > 0))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `apuntes_contables` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_movimiento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `finalidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `importe` decimal(65,30) NOT NULL,
  `importe_impuestos` decimal(65,30) DEFAULT NULL,
  `importe_total` decimal(65,30) NOT NULL,
  `moneda` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
  `contexto_importes` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_documental` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_antecedente` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_rectificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_rectificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_normativa` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_configuracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_historico` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `naturaleza_apunte_id` bigint NOT NULL,
  `concepto_economico_id` bigint NOT NULL,
  `estado_apunte_id` bigint DEFAULT NULL,
  `rectificacion_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_ac_rectificacion` (`rectificacion_id`),
  KEY `idx_ac_naturaleza_apunte_id` (`naturaleza_apunte_id`),
  KEY `idx_ac_concepto_economico_id` (`concepto_economico_id`),
  KEY `idx_ac_estado_apunte_id` (`estado_apunte_id`),
  KEY `idx_ac_rectificacion_id` (`rectificacion_id`),
  CONSTRAINT `chk_ac_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_ac_contexto_importes` CHECK ((char_length(trim(`contexto_importes`)) > 0)),
  CONSTRAINT `chk_ac_contexto_movimiento` CHECK ((char_length(trim(`contexto_movimiento`)) > 0)),
  CONSTRAINT `chk_ac_finalidad` CHECK ((char_length(trim(`finalidad`)) > 0)),
  CONSTRAINT `chk_ac_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_ac_importe` CHECK ((`importe` >= 0)),
  CONSTRAINT `chk_ac_importe_impuestos` CHECK ((`importe_impuestos` >= 0)),
  CONSTRAINT `chk_ac_importe_total` CHECK ((`importe_total` >= 0)),
  CONSTRAINT `chk_ac_moneda` CHECK (((`moneda` is null) or ((char_length(`moneda`) = 3) and (ascii(substr(`moneda`,1,1)) between 65 and 90) and (ascii(substr(`moneda`,2,1)) between 65 and 90) and (ascii(substr(`moneda`,3,1)) between 65 and 90)))),
  CONSTRAINT `chk_ac_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_ac_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `auditorias` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_elemento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_actor` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_correlacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_antecedente` text COLLATE utf8mb4_es_0900_ai_ci,
  `cambios` longtext COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_cambio` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_temporal` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_politica` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_autorizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `actor_id` bigint DEFAULT NULL,
  `accion_auditoria_id` bigint NOT NULL,
  `origen_auditoria_id` bigint NOT NULL,
  `resultado_auditoria_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_aud_created_at` (`created_at`),
  KEY `idx_aud_actor_id` (`actor_id`),
  KEY `idx_aud_accion_auditoria_id` (`accion_auditoria_id`),
  KEY `idx_aud_origen_auditoria_id` (`origen_auditoria_id`),
  KEY `idx_aud_resultado_auditoria_id` (`resultado_auditoria_id`),
  CONSTRAINT `chk_aud_cambios_json` CHECK (((case when (`cambios` is null) then true when (json_valid(`cambios`) = 0) then false else coalesce(((json_type(`cambios`) = _utf8mb4'OBJECT') and (json_type(json_extract(`cambios`,_utf8mb4'$.version')) = _utf8mb4'INTEGER') and (json_unquote(json_extract(`cambios`,_utf8mb4'$.version')) = _utf8mb4'1') and (json_type(json_extract(`cambios`,_utf8mb4'$.elementos')) = _utf8mb4'ARRAY')),false) end) = 1)),
  CONSTRAINT `chk_aud_contexto_actuacion` CHECK ((char_length(trim(`contexto_actuacion`)) > 0)),
  CONSTRAINT `chk_aud_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_aud_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_aud_referencia_elemento` CHECK ((char_length(trim(`referencia_elemento`)) > 0)),
  CONSTRAINT `chk_aud_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_aud_referencia_origen` CHECK ((char_length(trim(`referencia_origen`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `matricula` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `modelo` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `fabricante` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `eslora_metros` decimal(65,30) DEFAULT NULL,
  `manga_metros` decimal(65,30) DEFAULT NULL,
  `capacidad_personas` int DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_identidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_recurso` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_equipamiento` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_buque_id` bigint DEFAULT NULL,
  `uso_descriptivo_id` bigint DEFAULT NULL,
  `propulsion_id` bigint DEFAULT NULL,
  `estado_operativo_id` bigint DEFAULT NULL,
  `centro_referencia_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_bq_tipo_buque_id` (`tipo_buque_id`),
  KEY `idx_bq_uso_descriptivo_id` (`uso_descriptivo_id`),
  KEY `idx_bq_propulsion_id` (`propulsion_id`),
  KEY `idx_bq_estado_operativo_id` (`estado_operativo_id`),
  KEY `idx_bq_centro_referencia_id` (`centro_referencia_id`),
  CONSTRAINT `chk_bq_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_bq_capacidad_personas` CHECK ((`capacidad_personas` >= 0)),
  CONSTRAINT `chk_bq_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_bq_contexto_recurso` CHECK ((char_length(trim(`contexto_recurso`)) > 0)),
  CONSTRAINT `chk_bq_eslora_metros` CHECK ((`eslora_metros` >= 0)),
  CONSTRAINT `chk_bq_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_bq_manga_metros` CHECK ((`manga_metros` >= 0)),
  CONSTRAINT `chk_bq_matricula` CHECK (((`matricula` is null) or (char_length(trim(`matricula`)) > 0))),
  CONSTRAINT `chk_bq_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_bq_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_bq_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_bq_referencia_identidad` CHECK ((char_length(trim(`referencia_identidad`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques_areas_tecnicas` (
  `buque_id` bigint NOT NULL,
  `tipo_id` bigint NOT NULL,
  PRIMARY KEY (`buque_id`,`tipo_id`),
  KEY `idx_bqj5_buque_id` (`buque_id`),
  KEY `idx_bqj5_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques_bases` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_base` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_temporal` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fin_abierto` tinyint(1) DEFAULT NULL,
  `condiciones_concurrencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `buque_id` bigint NOT NULL,
  `clase_base_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_bb_buque_id` (`buque_id`),
  KEY `idx_bb_clase_base_id` (`clase_base_id`),
  CONSTRAINT `chk_bb_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_bb_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_bb_contexto_base` CHECK ((char_length(trim(`contexto_base`)) > 0)),
  CONSTRAINT `chk_bb_contexto_temporal` CHECK ((char_length(trim(`contexto_temporal`)) > 0)),
  CONSTRAINT `chk_bb_fin_abierto` CHECK ((`fin_abierto` in (0,1))),
  CONSTRAINT `chk_bb_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_bb_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_bb_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_bb_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques_equipamiento_adicional` (
  `buque_id` bigint NOT NULL,
  `tipo_id` bigint NOT NULL,
  PRIMARY KEY (`buque_id`,`tipo_id`),
  KEY `idx_bqj4_buque_id` (`buque_id`),
  KEY `idx_bqj4_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques_equipamiento_fondeo` (
  `buque_id` bigint NOT NULL,
  `tipo_id` bigint NOT NULL,
  PRIMARY KEY (`buque_id`,`tipo_id`),
  KEY `idx_bqj3_buque_id` (`buque_id`),
  KEY `idx_bqj3_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques_equipamiento_navegacion` (
  `buque_id` bigint NOT NULL,
  `tipo_id` bigint NOT NULL,
  PRIMARY KEY (`buque_id`,`tipo_id`),
  KEY `idx_bqj2_buque_id` (`buque_id`),
  KEY `idx_bqj2_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques_equipamiento_seguridad` (
  `buque_id` bigint NOT NULL,
  `tipo_id` bigint NOT NULL,
  PRIMARY KEY (`buque_id`,`tipo_id`),
  KEY `idx_bqj1_buque_id` (`buque_id`),
  KEY `idx_bqj1_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `buques_remolques_compatibles` (
  `buque_id` bigint NOT NULL,
  `remolque_id` bigint NOT NULL,
  PRIMARY KEY (`buque_id`,`remolque_id`),
  KEY `idx_brc_remolque_id` (`remolque_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `centros` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de Centro',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Referencia interna única cuando informada dentro del Sistema, sin liberación por baja lógica',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación no blanca; no prueba aptitud, propiedad o personalidad jurídica',
  `nombre_comercial` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Denominación alternativa significativa; sin copia automática',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Contexto organizativo; sin aforo general o principalidad implícitos',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Información complementaria del Centro',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia; no prueba aptitud de una actividad',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida',
  `empresa_id` bigint DEFAULT NULL COMMENT 'Adscripción o referencia organizativa opcional; no propiedad jurídica',
  `responsable_id` bigint DEFAULT NULL COMMENT 'Persona responsable opcional, independiente de la responsable de Empresa',
  `tipo_centro_id` bigint NOT NULL COMMENT 'Modalidad de Centro admitida por el uso y Configuracion; no función en Acta',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_centros_codigo` (`codigo`),
  KEY `idx_centros_empresa_id` (`empresa_id`),
  KEY `idx_centros_responsable_id` (`responsable_id`),
  KEY `idx_centros_tipo_centro_id` (`tipo_centro_id`),
  CONSTRAINT `chk_centros_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_centros_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_centros_nombre` CHECK ((char_length(trim(`nombre`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `centros_acta` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad propia de ActaCentro, no PK compuesta del par',
  `contexto_participacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Objeto y alcance suficientes de la participación funcional',
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Referencia interpretable y recuperable a las condiciones aplicables',
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Procedencia identificable de la información conservada',
  `contexto_planificacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Previsión organizativa, diferenciada de confirmación o ejecución',
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la participación; no determina principalidad por texto',
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Límites conocidos; no implementa recuperación histórica por sí solo',
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Incidencias propias de esta relación',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Información complementaria',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de la relación; no equivale a vigencia temporal o intervención realizada',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica sólo bajo actuación admitida',
  `acta_id` bigint NOT NULL COMMENT 'Acta de esta participación',
  `centro_id` bigint NOT NULL COMMENT 'Centro participante; no ubicación física automática',
  `funcion_id` bigint NOT NULL COMMENT 'Función contextual admitida; principalidad sólo mediante esta clasificación',
  PRIMARY KEY (`id`),
  KEY `idx_centros_acta_acta_id` (`acta_id`),
  KEY `idx_centros_acta_centro_id` (`centro_id`),
  KEY `idx_centros_acta_funcion_id` (`funcion_id`),
  CONSTRAINT `chk_centros_acta_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_centros_acta_contexto_participacion` CHECK ((char_length(trim(`contexto_participacion`)) > 0)),
  CONSTRAINT `chk_centros_acta_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_centros_acta_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_centros_acta_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `componentes_condiciones` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de la estructura auxiliar; sin reutilización',
  `conjunto_id` bigint NOT NULL COMMENT 'Único conjunto propietario del componente',
  `clave_componente` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Distinción estable dentro del conjunto, admitida por el contrato; no ruta o algoritmo libre',
  `uso_componente` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Responsabilidad conocida: contrato, contexto, fuente normativa, selección u otro uso admitido',
  `contenido_id` bigint DEFAULT NULL COMMENT 'Contenido inmutable elegido; exclusivo de aplicacion_configuracion_id',
  `aplicacion_configuracion_id` bigint DEFAULT NULL COMMENT 'Aplicación conservada elegida; exclusiva de contenido_id',
  `normativa_id` bigint DEFAULT NULL COMMENT 'Disposición identificada cuando el componente conserve fuente normativa; no prueba de aplicabilidad',
  `fundamento_inclusion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Motivo y alcance suficientes de la inclusión en este episodio',
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Límites conocidos; no subsana falta de soporte esencial',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg10_0` (`conjunto_id`,`clave_componente`),
  KEY `idx_cfg10_contenido_id` (`contenido_id`),
  KEY `idx_cfg10_aplicacion_configuracion_id` (`aplicacion_configuracion_id`),
  KEY `idx_cfg10_normativa_id` (`normativa_id`),
  CONSTRAINT `chk_cfg10_0` CHECK ((char_length(trim(`clave_componente`)) > 0)),
  CONSTRAINT `chk_cfg10_1` CHECK ((char_length(trim(`uso_componente`)) > 0)),
  CONSTRAINT `chk_cfg10_2` CHECK ((char_length(trim(`fundamento_inclusion`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `configuraciones` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable, sin reutilización',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Código funcional estable y único; el texto 1 queda reservado a la general, sin imponer id=1',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación no blanca; coincidencia no permite fusionar perfiles',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Finalidad del perfil, sin propiedad exclusiva de una Empresa',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria; no sustituye contenido tipado o histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de esta fila; sin cascada ni permisos implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida; conserva identidad y referencias',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_configuraciones_codigo` (`codigo`),
  CONSTRAINT `chk_configuraciones_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_configuraciones_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_configuraciones_nombre` CHECK ((char_length(trim(`nombre`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `conjuntos_condiciones` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de la estructura auxiliar; sin reutilización',
  `referencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia interna estable y única del espacio condiciones',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Concepto asociado admitido, inicialmente Acta o AlumnoActa',
  `entidad_id` bigint NOT NULL COMMENT 'Elemento real cuyo episodio queda fundamentado',
  `empresa_id` bigint NOT NULL COMMENT 'Empresa del contexto conservado',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Episodio funcional estable, coordinado con la aplicación cuando exista',
  `uso_conjunto` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Uso conocido del conjunto con alcance de componentes exigibles',
  `contenido_regla_id` bigint NOT NULL COMMENT 'Contenido inmutable que identifica versión/contrato y cobertura exigible del conjunto',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Conservación técnica del conjunto, no fecha efectiva inventada',
  `referencia_actor` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Actuación atribuible cuando corresponda, sin Persona/Usuario ficticios',
  `fundamento_conservacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente del contexto y conjunto conservados',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg9_0` (`referencia`),
  UNIQUE KEY `uk_cfg9_1` (`empresa_id`,`referencia_actuacion`,`uso_conjunto`,`entidad_type`,`entidad_id`),
  KEY `idxp_cfg9_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_cfg9_contenido_regla_id` (`contenido_regla_id`),
  CONSTRAINT `chk_cfg9_0` CHECK ((char_length(trim(`referencia`)) > 0)),
  CONSTRAINT `chk_cfg9_1` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_cfg9_2` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_cfg9_3` CHECK ((char_length(trim(`uso_conjunto`)) > 0)),
  CONSTRAINT `chk_cfg9_4` CHECK ((char_length(trim(`fundamento_conservacion`)) > 0)),
  CONSTRAINT `chk_cfg9_5` CHECK ((`entidad_type` in (_utf8mb4'acta',_utf8mb4'alumno_acta')))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `contenidos_conservados` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de la estructura auxiliar; sin reutilización',
  `referencia` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia interna estable y única, de espacio contenido, sin dirección pública implícita',
  `tipo_medio` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Formato/medio conocido que permite interpretar los bytes; no ejecución del contenido',
  `codificacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Codificación cuando la interpretación del formato la requiera',
  `contenido` longblob NOT NULL COMMENT 'Contenido suficiente conservado; no URL o puntero mutable en lugar de bytes',
  `longitud_bytes` bigint NOT NULL COMMENT 'Tamaño positivo real del contenido conservado, no tamaño supuesto desde la fuente',
  `algoritmo_huella` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Algoritmo técnico conocido para comprobar la huella; selección física pendiente',
  `huella` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Huella recalculable de los bytes exactos con el algoritmo declarado; no acredita autenticidad por sí sola',
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Procedencia identificable del contenido capturado o elaborado de forma responsable',
  `version_fuente` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Edición/versión conocida o exigible; ausencia no se sustituye por fecha técnica',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Conservación técnica; no publicación/vigencia o hecho funcional',
  `fundamento_conservacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Objeto, alcance y motivo suficientes del contenido conservado',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg8_0` (`referencia`),
  CONSTRAINT `chk_cfg8_0` CHECK ((char_length(trim(`referencia`)) > 0)),
  CONSTRAINT `chk_cfg8_1` CHECK ((char_length(trim(`tipo_medio`)) > 0)),
  CONSTRAINT `chk_cfg8_2` CHECK ((char_length(trim(`algoritmo_huella`)) > 0)),
  CONSTRAINT `chk_cfg8_3` CHECK ((char_length(trim(`huella`)) > 0)),
  CONSTRAINT `chk_cfg8_4` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_cfg8_5` CHECK ((char_length(trim(`fundamento_conservacion`)) > 0)),
  CONSTRAINT `chk_cfg8_6` CHECK (((`longitud_bytes` > 0) and (`longitud_bytes` = length(`contenido`)))),
  CONSTRAINT `chk_cfg8_7` CHECK (((`algoritmo_huella` = _utf8mb4'sha256') and (char_length(`huella`) = 64)))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `contenidos_practicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `orden` int NOT NULL DEFAULT '0',
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `programa_id` bigint NOT NULL,
  `padre_id` bigint DEFAULT NULL,
  `funcion_nodo_id` bigint DEFAULT NULL,
  `naturaleza_contenido_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_contenidos_practicas_codigo` (`programa_id`,`codigo`),
  KEY `idx_contenidos_practicas_padre_id` (`padre_id`),
  KEY `idx_contenidos_practicas_funcion_nodo_id` (`funcion_nodo_id`),
  KEY `idx_contenidos_practicas_naturaleza_contenido_id` (`naturaleza_contenido_id`),
  CONSTRAINT `chk_contenidos_practicas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_contenidos_practicas_codigo` CHECK (((char_length(`codigo`) > 0) and (length(`codigo`) = length(trim(`codigo`))))),
  CONSTRAINT `chk_contenidos_practicas_nombre` CHECK ((char_length(trim(`nombre`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `contenidos_teoricos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `orden` int NOT NULL DEFAULT '0',
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `programa_id` bigint NOT NULL,
  `padre_id` bigint DEFAULT NULL,
  `funcion_nodo_id` bigint DEFAULT NULL,
  `naturaleza_contenido_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_contenidos_teoricos_codigo` (`programa_id`,`codigo`),
  KEY `idx_contenidos_teoricos_padre_id` (`padre_id`),
  KEY `idx_contenidos_teoricos_funcion_nodo_id` (`funcion_nodo_id`),
  KEY `idx_contenidos_teoricos_naturaleza_contenido_id` (`naturaleza_contenido_id`),
  CONSTRAINT `chk_contenidos_teoricos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_contenidos_teoricos_codigo` CHECK (((char_length(`codigo`) > 0) and (length(`codigo`) = length(trim(`codigo`))))),
  CONSTRAINT `chk_contenidos_teoricos_nombre` CHECK ((char_length(trim(`nombre`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `cumplimientos_requisitos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_cumplimiento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_cumplimiento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_evidencia` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
  `contexto_exigibilidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `alcance_cumplimiento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `condiciones_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_revision` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `requisito_id` bigint NOT NULL,
  `alumno_acta_id` bigint NOT NULL,
  `reconocimiento_fundamento_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cumplimientos_reconocimiento` (`reconocimiento_fundamento_id`),
  KEY `idx_cumplimientos_requisitos_requisito_id` (`requisito_id`),
  KEY `idx_cumplimientos_requisitos_alumno_acta_id` (`alumno_acta_id`),
  CONSTRAINT `chk_cumplimientos_requisitos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_cumplimientos_requisitos_alcance_cumplimiento` CHECK ((char_length(trim(`alcance_cumplimiento`)) > 0)),
  CONSTRAINT `chk_cumplimientos_requisitos_contexto_cumplimiento` CHECK ((char_length(trim(`contexto_cumplimiento`)) > 0)),
  CONSTRAINT `chk_cumplimientos_requisitos_contexto_exigibilidad` CHECK ((char_length(trim(`contexto_exigibilidad`)) > 0)),
  CONSTRAINT `chk_cumplimientos_requisitos_evidencia_json` CHECK (((case when json_valid(`referencia_evidencia`) then ((json_schema_valid(convert(0x7b2274797065223a226f626a656374222c2270726f70657274696573223a7b2276657273696f6e223a7b2274797065223a22696e7465676572222c22656e756d223a5b315d7d2c2265766964656e63696173223a7b2274797065223a226172726179222c226d696e4974656d73223a312c226974656d73223a7b226f6e654f66223a5b7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226f726967656e223a7b22656e756d223a5b22696e7465726e6f225d7d2c226e61747572616c657a61223a7b2274797065223a22737472696e67222c22656e756d223a5b22616c756d6e6f5f616374615f7072616374696361222c22616c756d6e6f5f6578616d656e5f67656e6572616c222c22616c756d6e6f5f6578616d656e5f6d6f64756c6f222c22616c756d6e6f5f6578616d656e5f6d617465726961222c2263756d706c696d69656e746f5f72657175697369746f222c22646f63756d656e746f222c22616372656469746163696f6e225d7d2c226964656e746966696361646f72223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d2c227265666572656e6369615f636f6e746578746f223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226f726967656e222c226e61747572616c657a61222c226964656e746966696361646f72222c227265666572656e6369615f636f6e746578746f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d2c7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226f726967656e223a7b22656e756d223a5b2265787465726e6f225d7d2c226e61747572616c657a61223a7b2274797065223a22737472696e67222c22656e756d223a5b22746974756c6163696f6e5f707265766961222c227265616c697a6163696f6e5f666f726d61746976615f65787465726e61222c2265766964656e6369615f61636164656d6963615f65787465726e61225d7d2c226964656e74696669636163696f6e223a7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226675656e7465223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d2c227265666572656e636961223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226675656e7465222c227265666572656e636961225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d2c227265666572656e6369615f636f6e746578746f223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226f726967656e222c226e61747572616c657a61222c226964656e74696669636163696f6e222c227265666572656e6369615f636f6e746578746f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d5d7d7d7d2c227265717569726564223a5b2276657273696f6e222c2265766964656e63696173225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d using utf8mb4),`referencia_evidencia`) = 1) and (json_type(json_extract(`referencia_evidencia`,_utf8mb4'$.version')) = _utf8mb4'INTEGER')) else false end) = 1)),
  CONSTRAINT `chk_cumplimientos_requisitos_fundamento_cumplimiento` CHECK ((char_length(trim(`fundamento_cumplimiento`)) > 0)),
  CONSTRAINT `chk_cumplimientos_requisitos_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_cumplimientos_requisitos_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_traslado` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `motivo` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_causante` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_planificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_realizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `realizacion_completa` tinyint(1) DEFAULT NULL,
  `fundamento_realizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_recursos` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `estado_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_dz_estado_id` (`estado_id`),
  CONSTRAINT `chk_dz_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_dz_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_dz_contexto_traslado` CHECK ((char_length(trim(`contexto_traslado`)) > 0)),
  CONSTRAINT `chk_dz_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_dz_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_dz_realizacion_completa` CHECK ((`realizacion_completa` in (0,1))),
  CONSTRAINT `chk_dz_realizacion_fundamento` CHECK (((`realizacion_completa` is null) or (`realizacion_completa` = 0) or ((`fundamento_realizacion` is not null) and (char_length(trim(`fundamento_realizacion`)) > 0)))),
  CONSTRAINT `chk_dz_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_dz_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos_buques_previstos` (
  `desplazamiento_id` bigint NOT NULL,
  `buque_id` bigint NOT NULL,
  PRIMARY KEY (`desplazamiento_id`,`buque_id`),
  KEY `idx_dbp_buque_id` (`buque_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos_buques_transportados` (
  `desplazamiento_id` bigint NOT NULL,
  `buque_id` bigint NOT NULL,
  PRIMARY KEY (`desplazamiento_id`,`buque_id`),
  KEY `idx_dbt_buque_id` (`buque_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos_personas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_participacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `responsabilidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `prevista` tinyint(1) DEFAULT NULL,
  `efectiva` tinyint(1) DEFAULT NULL,
  `contexto_prevision` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_realizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `desplazamiento_id` bigint NOT NULL,
  `persona_id` bigint NOT NULL,
  `estado_participacion_id` bigint DEFAULT NULL,
  `funcion_prevista_id` bigint DEFAULT NULL,
  `funcion_efectiva_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_dp_desplazamiento_id` (`desplazamiento_id`),
  KEY `idx_dp_persona_id` (`persona_id`),
  KEY `idx_dp_estado_participacion_id` (`estado_participacion_id`),
  KEY `idx_dp_funcion_prevista_id` (`funcion_prevista_id`),
  KEY `idx_dp_funcion_efectiva_id` (`funcion_efectiva_id`),
  CONSTRAINT `chk_dp_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_dp_contexto_participacion` CHECK ((char_length(trim(`contexto_participacion`)) > 0)),
  CONSTRAINT `chk_dp_efectiva` CHECK ((`efectiva` in (0,1))),
  CONSTRAINT `chk_dp_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_dp_prevista` CHECK ((`prevista` in (0,1))),
  CONSTRAINT `chk_dp_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_dp_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos_remolques_previstos` (
  `desplazamiento_id` bigint NOT NULL,
  `remolque_id` bigint NOT NULL,
  PRIMARY KEY (`desplazamiento_id`,`remolque_id`),
  KEY `idx_drp_remolque_id` (`remolque_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos_remolques_utilizados` (
  `desplazamiento_id` bigint NOT NULL,
  `remolque_id` bigint NOT NULL,
  PRIMARY KEY (`desplazamiento_id`,`remolque_id`),
  KEY `idx_dru_remolque_id` (`remolque_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos_vehiculos_previstos` (
  `desplazamiento_id` bigint NOT NULL,
  `vehiculo_id` bigint NOT NULL,
  PRIMARY KEY (`desplazamiento_id`,`vehiculo_id`),
  KEY `idx_dvp_vehiculo_id` (`vehiculo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `desplazamientos_vehiculos_utilizados` (
  `desplazamiento_id` bigint NOT NULL,
  `vehiculo_id` bigint NOT NULL,
  PRIMARY KEY (`desplazamiento_id`,`vehiculo_id`),
  KEY `idx_dvu_vehiculo_id` (`vehiculo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `direcciones` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia del registro, sin reutilización',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `via` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Vía conocida, contenido sustantivo cuando se utiliza',
  `numero` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Número alfanumérico cuando proceda; conserva ceros y letras',
  `bloque` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Bloque conocido',
  `portal` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Portal conocido',
  `piso` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Piso conocido',
  `puerta` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Puerta conocida',
  `codigo_postal` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Texto postal con ceros/letras según país; no entero o verificación por presencia',
  `localidad` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Localidad/población informada, sin equivalencia automática a municipio',
  `provincia` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Provincia o unidad pertinente conocida',
  `pais` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'País conocido, no deducido de Empresa/Usuario',
  `referencia_localizacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Referencia sustantiva alternativa/complementaria de localización',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no dato estructural o destino alternativo',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no histórico por sí sola',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, distinta de desactivar',
  `tipo_direccion_id` bigint NOT NULL COMMENT 'Función principal del dato de dirección según uso',
  `tipo_via_id` bigint DEFAULT NULL COMMENT 'Clasificación de vía cuando proceda; distinta de función principal',
  PRIMARY KEY (`id`),
  KEY `idxp_direcciones_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_direcciones_tipo_direccion_id` (`tipo_direccion_id`),
  KEY `idx_direcciones_tipo_via_id` (`tipo_via_id`),
  CONSTRAINT `chk_direcciones_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_direcciones_entidad_type` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_direcciones_localizacion` CHECK (((coalesce(char_length(trim(`via`)),0) > 0) or (coalesce(char_length(trim(`referencia_localizacion`)),0) > 0))),
  CONSTRAINT `chk_direcciones_propietario` CHECK ((`entidad_type` in (_utf8mb4'persona',_utf8mb4'empresa',_utf8mb4'centro',_utf8mb4'lugar_examen',_utf8mb4'lugar_practica',_utf8mb4'buque_base',_utf8mb4'vehiculo',_utf8mb4'remolque',_utf8mb4'desplazamiento',_utf8mb4'evento_calendario')))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `documentos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_documental` text COLLATE utf8mb4_es_0900_ai_ci,
  `procedencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `emisor` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_documental` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_utilizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_documento_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_documentos_tipo_documento_id` (`tipo_documento_id`),
  CONSTRAINT `chk_documentos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_documentos_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_documentos_contexto_documental` CHECK ((char_length(trim(`contexto_documental`)) > 0)),
  CONSTRAINT `chk_documentos_nombre` CHECK ((char_length(trim(`nombre`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `emails` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia del registro, sin reutilización',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `email` varchar(320) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Dirección de contacto no blanca, validada según política; distinta de identificador Usuario.email',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no dato estructural o destino alternativo',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no histórico por sí sola',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, distinta de desactivar',
  `tipo_email_id` bigint NOT NULL COMMENT 'Única función principal admitida del medio',
  PRIMARY KEY (`id`),
  KEY `idxp_emails_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_emails_tipo_email_id` (`tipo_email_id`),
  CONSTRAINT `chk_emails_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_emails_email` CHECK ((char_length(trim(`email`)) > 0)),
  CONSTRAINT `chk_emails_entidad_type` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_emails_propietario` CHECK ((`entidad_type` in (_utf8mb4'persona',_utf8mb4'empresa',_utf8mb4'centro',_utf8mb4'lugar_examen',_utf8mb4'lugar_practica')))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `empresas` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de Empresa',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Referencia interna única cuando informada dentro del Sistema, incluso para antecedentes inactivos o eliminados lógicamente',
  `razon_social` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación legal o administrativa no blanca; no única por sí sola',
  `nombre_comercial` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Denominación distinta cuando exista; sin copia automática de razon_social',
  `identificacion_fiscal` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Conservar letras y ceros; validación según esquema/emisor, sin equipararla al documento personal',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Contexto organizativo; no sustituye relaciones o facultades',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia, sin cascada',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida',
  `responsable_id` bigint DEFAULT NULL COMMENT 'Persona responsable de referencia; no Usuario, autor o permiso implícitos',
  `configuracion_id` bigint NOT NULL COMMENT 'Configuracion asignada, general o específica; referencia resuelta, sin id numérico inicial supuesto',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_empresas_codigo` (`codigo`),
  KEY `idx_empresas_responsable_id` (`responsable_id`),
  KEY `idx_empresas_configuracion_id` (`configuracion_id`),
  CONSTRAINT `chk_empresas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_empresas_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_empresas_razon_social` CHECK ((char_length(trim(`razon_social`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `enlaces` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia del registro, sin reutilización',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Denominación complementaria del recurso',
  `localizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Referencia funcional suficiente de localización según modalidad; no URL universal ni permiso de acceso',
  `contexto_localizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Objeto y alcance de la referencia en el elemento asociado',
  `referencia_recurso` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Identificación interpretable del recurso referenciado, no identidad documental o validez automática',
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la conservación del Enlace',
  `condiciones_acceso` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Condiciones conocidas, sin conceder facultades o guardar secretos',
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Límites conocidos del recurso/referencia, sin conservar automáticamente sus bytes',
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Incidencias pertinentes de localización/uso',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no dato estructural o destino alternativo',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no histórico por sí sola',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, distinta de desactivar',
  `tipo_enlace_id` bigint NOT NULL COMMENT 'Naturaleza funcional principal admitida, distinta de protocolo/formato o validez',
  PRIMARY KEY (`id`),
  KEY `idxp_enlaces_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_enlaces_tipo_enlace_id` (`tipo_enlace_id`),
  CONSTRAINT `chk_enlaces_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_enlaces_contexto_localizacion` CHECK ((char_length(trim(`contexto_localizacion`)) > 0)),
  CONSTRAINT `chk_enlaces_entidad_type` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_enlaces_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_enlaces_localizacion` CHECK ((char_length(trim(`localizacion`)) > 0)),
  CONSTRAINT `chk_enlaces_propietario` CHECK ((`entidad_type` in (_utf8mb4'empresa',_utf8mb4'acta',_utf8mb4'alumno_acta',_utf8mb4'acta_centro',_utf8mb4'normativa',_utf8mb4'requisito',_utf8mb4'cumplimiento_requisito',_utf8mb4'reconocimiento',_utf8mb4'documento',_utf8mb4'acreditacion',_utf8mb4'acreditacion_evidencia',_utf8mb4'titulo_convocatoria_examen',_utf8mb4'alumno_acta_convocatoria',_utf8mb4'alumno_examen_general',_utf8mb4'lugar_examen',_utf8mb4'alumno_examen_modulo',_utf8mb4'alumno_examen_materia',_utf8mb4'revision_resultado_examen',_utf8mb4'actividad_teorica',_utf8mb4'alumno_acta_actividad_teorica',_utf8mb4'actividad_teorica_instructor',_utf8mb4'acta_instructor',_utf8mb4'alumno_acta_instructor',_utf8mb4'alumno_acta_traslado',_utf8mb4'lugar_practica',_utf8mb4'acta_practica',_utf8mb4'realizacion_practica_combinada',_utf8mb4'alumno_acta_practica',_utf8mb4'acta_practica_instructor',_utf8mb4'tramo_acta_practica',_utf8mb4'buque',_utf8mb4'acta_buque',_utf8mb4'buque_base',_utf8mb4'vehiculo',_utf8mb4'remolque',_utf8mb4'desplazamiento',_utf8mb4'desplazamiento_persona',_utf8mb4'evento_calendario',_utf8mb4'plantilla_notificacion',_utf8mb4'recordatorio',_utf8mb4'notificacion',_utf8mb4'notificacion_destinatario',_utf8mb4'preferencia_comunicacion',_utf8mb4'plantilla_acta',_utf8mb4'plantilla_practica',_utf8mb4'plantilla_recurso',_utf8mb4'obligacion_economica',_utf8mb4'pago',_utf8mb4'pago_obligacion',_utf8mb4'rectificacion_economica',_utf8mb4'apunte_contable',_utf8mb4'apunte_causante',_utf8mb4'rectificacion_economica_efecto'))),
  CONSTRAINT `chk_enlaces_referencia_recurso` CHECK ((char_length(trim(`referencia_recurso`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `eventos_calendario` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `titulo` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_planificacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_hecho_planificado` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `todo_el_dia` tinyint(1) DEFAULT NULL,
  `duracion_prevista_minutos` decimal(65,30) DEFAULT NULL,
  `duracion_confirmada_minutos` decimal(65,30) DEFAULT NULL,
  `contexto_duracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_recurrencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_regla_recurrencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_localizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_participantes` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_recursos` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_reprogramacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_evento_id` bigint NOT NULL,
  `recurrencia_id` bigint DEFAULT NULL,
  `estado_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ec_tipo_evento_id` (`tipo_evento_id`),
  KEY `idx_ec_recurrencia_id` (`recurrencia_id`),
  KEY `idx_ec_estado_id` (`estado_id`),
  CONSTRAINT `chk_ec_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_ec_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_ec_contexto_planificacion` CHECK ((char_length(trim(`contexto_planificacion`)) > 0)),
  CONSTRAINT `chk_ec_duracion_confirmada_minutos` CHECK ((`duracion_confirmada_minutos` >= 0)),
  CONSTRAINT `chk_ec_duracion_prevista_minutos` CHECK ((`duracion_prevista_minutos` >= 0)),
  CONSTRAINT `chk_ec_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_ec_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_ec_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_ec_titulo` CHECK ((char_length(trim(`titulo`)) > 0)),
  CONSTRAINT `chk_ec_todo_el_dia` CHECK ((`todo_el_dia` in (0,1)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `fechas` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable del hecho temporal, no del propietario',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Discriminador estable admitido junto con entidad_id; propietario único e inmutable',
  `entidad_id` bigint NOT NULL COMMENT 'Registro real admitido, interpretado con entidad_type; no FK multitabla',
  `anio` int NOT NULL COMMENT 'Año positivo conocido del calendario gregoriano; no ejercicio de Acta deducido',
  `mes` int DEFAULT NULL COMMENT '1–12 si conocido; ausencia no es enero',
  `dia` int DEFAULT NULL COMMENT 'Día válido para año/mes; requiere mes, sin primer día supuesto',
  `hora` int DEFAULT NULL COMMENT '0–23 sobre fecha completa; ausencia no es medianoche',
  `minuto` int DEFAULT NULL COMMENT '0–59, requiere hora; cero conocido se conserva expresamente',
  `segundo` int DEFAULT NULL COMMENT '0–59 en el perfil vigente, requiere minuto; sin fracciones/intercalares normalizados silenciosamente',
  `zona_horaria` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Zona conocida sobre fecha completa con hora; repertorio/reglas históricas de ejecución pendientes',
  `desfase_utc_minutos` int DEFAULT NULL COMMENT 'Desfase con signo sobre fecha/hora conocidas; cero significa UTC conocido y ausencia desconocimiento',
  `origen_oficial` tinyint(1) DEFAULT NULL COMMENT 'true oficial acreditado, false organizativo, ausencia no determinado; sin valor por defecto',
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Procedencia estable e interpretable; respaldo verificable exigible para origen oficial',
  `referencia_contexto` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Contexto/versión del propietario; exigible cuando distingue actuaciones o periodos',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Explicación complementaria; no cambia valor, origen, clasificación o significado histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de esta Fecha; no vigencia/anulación o Estado universal',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila, no valor funcional',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no fecha efectiva del hecho',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida; no informada por desactivar',
  `tipo_fecha_id` bigint NOT NULL COMMENT 'Tipo temporal admitido por propietario, uso y configuración',
  `rectificada_id` bigint DEFAULT NULL COMMENT 'Fecha antecedente que rectifica, mismo propietario/Tipo/contexto, sin autorreferencia o ciclos',
  PRIMARY KEY (`id`),
  KEY `idxp_fechas_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_fechas_tipo_fecha_id` (`tipo_fecha_id`),
  KEY `idx_fechas_rectificada_id` (`rectificada_id`),
  CONSTRAINT `chk_fechas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_fechas_anio` CHECK ((`anio` between 1 and 9999)),
  CONSTRAINT `chk_fechas_desfase` CHECK (((`desfase_utc_minutos` is null) or ((`hora` is not null) and (`desfase_utc_minutos` between -(840) and 840)))),
  CONSTRAINT `chk_fechas_dia` CHECK (((`dia` is null) or ((`mes` is not null) and (`dia` between 1 and (case when (`mes` in (1,3,5,7,8,10,12)) then 31 when (`mes` in (4,6,9,11)) then 30 when (`mes` = 2) then (28 + (case when (((`anio` % 400) = 0) or (((`anio` % 4) = 0) and ((`anio` % 100) <> 0))) then 1 else 0 end)) else 0 end))))),
  CONSTRAINT `chk_fechas_entidad_type` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_fechas_hora` CHECK (((`hora` is null) or ((`dia` is not null) and (`hora` between 0 and 23)))),
  CONSTRAINT `chk_fechas_mes` CHECK (((`mes` is null) or (`mes` between 1 and 12))),
  CONSTRAINT `chk_fechas_minuto` CHECK (((`minuto` is null) or ((`hora` is not null) and (`minuto` between 0 and 59)))),
  CONSTRAINT `chk_fechas_origen` CHECK (((`origen_oficial` is null) or (`origen_oficial` = 0) or ((`referencia_origen` is not null) and (char_length(trim(`referencia_origen`)) > 0)))),
  CONSTRAINT `chk_fechas_origen_oficial` CHECK ((`origen_oficial` in (0,1))),
  CONSTRAINT `chk_fechas_propietario` CHECK ((`entidad_type` in (_utf8mb4'persona',_utf8mb4'alumno',_utf8mb4'instructor',_utf8mb4'acta',_utf8mb4'alumno_acta',_utf8mb4'acta_centro',_utf8mb4'titulo',_utf8mb4'normativa',_utf8mb4'usuario',_utf8mb4'usuario_rol',_utf8mb4'permiso_rol',_utf8mb4'programa_teorico',_utf8mb4'titulo_practica',_utf8mb4'programa_practica',_utf8mb4'requisito',_utf8mb4'cumplimiento_requisito',_utf8mb4'reconocimiento',_utf8mb4'documento',_utf8mb4'acreditacion',_utf8mb4'titulo_examen_modulo',_utf8mb4'titulo_examen_materia',_utf8mb4'titulo_convocatoria_examen',_utf8mb4'alumno_acta_convocatoria',_utf8mb4'alumno_examen_general',_utf8mb4'lugar_examen',_utf8mb4'alumno_examen_modulo',_utf8mb4'alumno_examen_materia',_utf8mb4'revision_resultado_examen',_utf8mb4'actividad_teorica',_utf8mb4'alumno_acta_actividad_teorica',_utf8mb4'actividad_teorica_instructor',_utf8mb4'acta_instructor',_utf8mb4'alumno_acta_instructor',_utf8mb4'alumno_acta_traslado',_utf8mb4'lugar_practica',_utf8mb4'acta_practica',_utf8mb4'realizacion_practica_combinada',_utf8mb4'alumno_acta_practica',_utf8mb4'acta_practica_instructor',_utf8mb4'tramo_acta_practica',_utf8mb4'buque',_utf8mb4'acta_buque',_utf8mb4'buque_base',_utf8mb4'vehiculo',_utf8mb4'remolque',_utf8mb4'desplazamiento',_utf8mb4'desplazamiento_persona',_utf8mb4'evento_calendario',_utf8mb4'recordatorio',_utf8mb4'notificacion',_utf8mb4'notificacion_destinatario',_utf8mb4'obligacion_economica',_utf8mb4'pago',_utf8mb4'pago_obligacion',_utf8mb4'apunte_contable',_utf8mb4'rectificacion_economica'))),
  CONSTRAINT `chk_fechas_segundo` CHECK (((`segundo` is null) or ((`minuto` is not null) and (`segundo` between 0 and 59)))),
  CONSTRAINT `chk_fechas_zona` CHECK (((`zona_horaria` is null) or ((`hora` is not null) and (char_length(trim(`zona_horaria`)) > 0))))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `funciones_version_persona_contacto` (
  `version_persona_contacto_id` bigint NOT NULL COMMENT 'Versión propietaria del conjunto de funciones capturado; parte de PK',
  `tipo_id` bigint NOT NULL COMMENT 'Función conservada una vez; segunda parte de PK, no Rol de acceso',
  PRIMARY KEY (`version_persona_contacto_id`,`tipo_id`),
  KEY `idx_sh10_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `instructores` (
  `id` bigint NOT NULL COMMENT 'PK y FK compartidas; sin autogeneración o persona_id redundantes',
  `codigo_instructor` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Código docente único cuando informado en el Sistema, incluidos antecedentes',
  `observaciones_docentes` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación propia; no capacitación o acreditación',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad docente independiente de Persona/Alumno/Usuario',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de esta fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_instructores_codigo` (`codigo_instructor`),
  CONSTRAINT `chk_instructores_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_instructores_codigo_instructor` CHECK ((char_length(trim(`codigo_instructor`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `lugares_examen` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_localizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `capacidad_referencia` int DEFAULT NULL,
  `aforo_referencia` int DEFAULT NULL,
  `contexto_capacidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_equipamiento` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_utilizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_lugar_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lugares_examen_tipo_lugar_id` (`tipo_lugar_id`),
  CONSTRAINT `chk_lugares_examen_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_lugares_examen_aforo_referencia` CHECK ((`aforo_referencia` >= 0)),
  CONSTRAINT `chk_lugares_examen_capacidad_referencia` CHECK ((`capacidad_referencia` >= 0)),
  CONSTRAINT `chk_lugares_examen_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_lugares_examen_contexto_capacidad` CHECK ((((`capacidad_referencia` is null) and (`aforo_referencia` is null)) or ((`contexto_capacidad` is not null) and (char_length(trim(`contexto_capacidad`)) > 0)))),
  CONSTRAINT `chk_lugares_examen_contexto_localizacion` CHECK ((char_length(trim(`contexto_localizacion`)) > 0)),
  CONSTRAINT `chk_lugares_examen_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_lugares_examen_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_lugares_examen_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_lugares_examen_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `lugares_examen_equipamientos` (
  `lugar_examen_id` bigint NOT NULL,
  `tipo_id` bigint NOT NULL,
  PRIMARY KEY (`lugar_examen_id`,`tipo_id`),
  KEY `idx_lugares_examen_equipamientos_lugar_examen_id` (`lugar_examen_id`),
  KEY `idx_lugares_examen_equipamientos_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `lugares_practica` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_localizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `capacidad_referencia` decimal(65,30) DEFAULT NULL,
  `unidad_capacidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_capacidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_servicios` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_utilizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_ubicacion_id` bigint DEFAULT NULL,
  `infraestructura_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lp_tipo_ubicacion_id` (`tipo_ubicacion_id`),
  KEY `idx_lp_infraestructura_id` (`infraestructura_id`),
  CONSTRAINT `chk_lp_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_lp_capacidad` CHECK ((`capacidad_referencia` >= 0)),
  CONSTRAINT `chk_lp_contexto_capacidad` CHECK (((`capacidad_referencia` is null) or ((`unidad_capacidad` is not null) and (char_length(trim(`unidad_capacidad`)) > 0) and (`contexto_capacidad` is not null) and (char_length(trim(`contexto_capacidad`)) > 0)))),
  CONSTRAINT `chk_lp_contexto_localizacion` CHECK ((char_length(trim(`contexto_localizacion`)) > 0)),
  CONSTRAINT `chk_lp_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_lp_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_lp_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_lp_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `lugares_practica_servicios` (
  `lugar_practica_id` bigint NOT NULL,
  `tipo_id` bigint NOT NULL,
  PRIMARY KEY (`lugar_practica_id`,`tipo_id`),
  KEY `idx_lps_lugar_practica_id` (`lugar_practica_id`),
  KEY `idx_lps_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `normativas` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable, sin reutilización',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Referencia interna única cuando informada en su catálogo',
  `denominacion` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación identificable de la disposición',
  `referencia_oficial` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Cita o identificador suficiente y estable de la disposición; no reasignable a otra norma',
  `organismo_emisor` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Denominación respaldada del emisor cuando conocida',
  `ambito` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Descripción territorial/material/funcional; no regla ejecutable de aplicabilidad',
  `version_fuente` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Edición o redacción consultada cuando conocida/exigible; no historial completo',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Síntesis documental sin modificar el documento externo',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, sin sustituir fundamento o histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad operativa; no vigencia ni cascada',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida; conserva identidad y referencias',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_normativas_codigo` (`codigo`),
  CONSTRAINT `chk_normativas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_normativas_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_normativas_denominacion` CHECK ((char_length(trim(`denominacion`)) > 0)),
  CONSTRAINT `chk_normativas_referencia_oficial` CHECK ((char_length(trim(`referencia_oficial`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `notificaciones` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `asunto` text COLLATE utf8mb4_es_0900_ai_ci,
  `contenido` longtext COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_contenido` text COLLATE utf8mb4_es_0900_ai_ci,
  `variables_utilizadas` longtext COLLATE utf8mb4_es_0900_ai_ci,
  `motivo` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_comunicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_configuracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_generacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `plantilla_id` bigint DEFAULT NULL,
  `recordatorio_origen_id` bigint DEFAULT NULL,
  `tipo_comunicacion_id` bigint NOT NULL,
  `estado_notificacion_id` bigint NOT NULL,
  `prioridad_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_nt_plantilla_id` (`plantilla_id`),
  KEY `idx_nt_recordatorio_origen_id` (`recordatorio_origen_id`),
  KEY `idx_nt_tipo_comunicacion_id` (`tipo_comunicacion_id`),
  KEY `idx_nt_estado_notificacion_id` (`estado_notificacion_id`),
  KEY `idx_nt_prioridad_id` (`prioridad_id`),
  CONSTRAINT `chk_nt_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_nt_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_nt_contexto_comunicacion` CHECK ((char_length(trim(`contexto_comunicacion`)) > 0)),
  CONSTRAINT `chk_nt_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_nt_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_nt_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_nt_variables_utilizadas_json` CHECK (((case when (`variables_utilizadas` is null) then 1 when (json_valid(`variables_utilizadas`) = 1) then (case when (json_type(`variables_utilizadas`) = _utf8mb4'OBJECT') then 1 else 0 end) else 0 end) = 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `notificaciones_destinatarios` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_destinatario` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_destinatario` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_medio_contacto` text COLLATE utf8mb4_es_0900_ai_ci,
  `destino_previsto` text COLLATE utf8mb4_es_0900_ai_ci,
  `destino_utilizado` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_seleccion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_configuracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_preferencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `contenido_individual` longtext COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_contenido` text COLLATE utf8mb4_es_0900_ai_ci,
  `numero_intentos` int DEFAULT NULL,
  `error_mensaje` text COLLATE utf8mb4_es_0900_ai_ci,
  `lectura_confirmada` tinyint(1) DEFAULT NULL,
  `confirmacion_recibida` tinyint(1) DEFAULT NULL,
  `referencia_historico` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_materializacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `notificacion_id` bigint NOT NULL,
  `canal_previsto_id` bigint DEFAULT NULL,
  `canal_efectivo_id` bigint DEFAULT NULL,
  `estado_comunicacion_id` bigint NOT NULL,
  `resultado_comunicacion_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_nd_notificacion_id` (`notificacion_id`),
  KEY `idx_nd_canal_previsto_id` (`canal_previsto_id`),
  KEY `idx_nd_canal_efectivo_id` (`canal_efectivo_id`),
  KEY `idx_nd_estado_comunicacion_id` (`estado_comunicacion_id`),
  KEY `idx_nd_resultado_comunicacion_id` (`resultado_comunicacion_id`),
  CONSTRAINT `chk_nd_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_nd_confirmacion_recibida` CHECK ((`confirmacion_recibida` in (0,1))),
  CONSTRAINT `chk_nd_contexto_destinatario` CHECK ((char_length(trim(`contexto_destinatario`)) > 0)),
  CONSTRAINT `chk_nd_fundamento_materializacion` CHECK ((char_length(trim(`fundamento_materializacion`)) > 0)),
  CONSTRAINT `chk_nd_lectura_confirmada` CHECK ((`lectura_confirmada` in (0,1))),
  CONSTRAINT `chk_nd_numero_intentos` CHECK ((`numero_intentos` >= 0)),
  CONSTRAINT `chk_nd_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_nd_referencia_destinatario` CHECK ((char_length(trim(`referencia_destinatario`)) > 0)),
  CONSTRAINT `chk_nd_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `obligaciones_economicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_obligacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_obligado` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_beneficiario` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `importe` decimal(65,30) DEFAULT NULL,
  `moneda` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `condicion_importe` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_exigibilidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_obligacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_normativa` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_configuracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_antecedente` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_ajuste` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_ajuste` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_historico` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_id` bigint DEFAULT NULL,
  `concepto_obligacion_id` bigint NOT NULL,
  `estado_obligacion_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_oe_alumno_acta_id` (`alumno_acta_id`),
  KEY `idx_oe_concepto_obligacion_id` (`concepto_obligacion_id`),
  KEY `idx_oe_estado_obligacion_id` (`estado_obligacion_id`),
  CONSTRAINT `chk_oe_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_oe_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_oe_condicion_importe` CHECK ((char_length(trim(`condicion_importe`)) > 0)),
  CONSTRAINT `chk_oe_contexto_exigibilidad` CHECK ((char_length(trim(`contexto_exigibilidad`)) > 0)),
  CONSTRAINT `chk_oe_contexto_obligacion` CHECK ((char_length(trim(`contexto_obligacion`)) > 0)),
  CONSTRAINT `chk_oe_fundamento_obligacion` CHECK ((char_length(trim(`fundamento_obligacion`)) > 0)),
  CONSTRAINT `chk_oe_importe` CHECK ((`importe` >= 0)),
  CONSTRAINT `chk_oe_importe_moneda` CHECK (((`importe` is null) or (`moneda` is not null))),
  CONSTRAINT `chk_oe_moneda` CHECK (((`moneda` is null) or ((char_length(`moneda`) = 3) and (ascii(substr(`moneda`,1,1)) between 65 and 90) and (ascii(substr(`moneda`,2,1)) between 65 and 90) and (ascii(substr(`moneda`,3,1)) between 65 and 90)))),
  CONSTRAINT `chk_oe_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_oe_referencia_beneficiario` CHECK ((char_length(trim(`referencia_beneficiario`)) > 0)),
  CONSTRAINT `chk_oe_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_oe_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_oe_referencia_obligado` CHECK ((char_length(trim(`referencia_obligado`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `pagos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_pago` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_obligado` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_pagador` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_destinatario` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `importe` decimal(65,30) DEFAULT NULL,
  `moneda` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `contexto_circuito` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_evidencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_validacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_validacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_antecedente` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_regularizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_normativa` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_configuracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_historico` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `forma_pago_id` bigint DEFAULT NULL,
  `estado_validacion_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pg_forma_pago_id` (`forma_pago_id`),
  KEY `idx_pg_estado_validacion_id` (`estado_validacion_id`),
  CONSTRAINT `chk_pg_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_pg_contexto_circuito` CHECK ((char_length(trim(`contexto_circuito`)) > 0)),
  CONSTRAINT `chk_pg_contexto_pago` CHECK ((char_length(trim(`contexto_pago`)) > 0)),
  CONSTRAINT `chk_pg_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_pg_importe` CHECK ((`importe` > 0)),
  CONSTRAINT `chk_pg_importe_moneda` CHECK (((`importe` is null) or (`moneda` is not null))),
  CONSTRAINT `chk_pg_moneda` CHECK (((`moneda` is null) or ((char_length(`moneda`) = 3) and (ascii(substr(`moneda`,1,1)) between 65 and 90) and (ascii(substr(`moneda`,2,1)) between 65 and 90) and (ascii(substr(`moneda`,3,1)) between 65 and 90)))),
  CONSTRAINT `chk_pg_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_pg_referencia_destinatario` CHECK ((char_length(trim(`referencia_destinatario`)) > 0)),
  CONSTRAINT `chk_pg_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `pagos_obligaciones` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `importe_aplicado` decimal(65,30) NOT NULL,
  `moneda` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
  `fundamento_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_antecedente` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_rectificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_rectificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_historico` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `pago_id` bigint NOT NULL,
  `obligacion_id` bigint NOT NULL,
  `estado_aplicacion_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_po_pago_id` (`pago_id`),
  KEY `idx_po_obligacion_id` (`obligacion_id`),
  KEY `idx_po_estado_aplicacion_id` (`estado_aplicacion_id`),
  CONSTRAINT `chk_po_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_po_contexto_aplicacion` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_po_fundamento_aplicacion` CHECK ((char_length(trim(`fundamento_aplicacion`)) > 0)),
  CONSTRAINT `chk_po_importe_aplicado` CHECK ((`importe_aplicado` > 0)),
  CONSTRAINT `chk_po_moneda` CHECK (((`moneda` is null) or ((char_length(`moneda`) = 3) and (ascii(substr(`moneda`,1,1)) between 65 and 90) and (ascii(substr(`moneda`,2,1)) between 65 and 90) and (ascii(substr(`moneda`,3,1)) between 65 and 90)))),
  CONSTRAINT `chk_po_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_po_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `parametros_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable, sin reutilización',
  `clave` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Clave funcional estable y única del ajuste, no reutilizable para otro significado',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación reconocible y no blanca',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Explicación del contrato; no código, expresión o consulta ejecutables',
  `editable` tinyint(1) NOT NULL COMMENT 'Admisibilidad de mantener valores; se informa expresamente, sin inicial supuesto ni permiso implícito',
  `admite_especifica` tinyint(1) NOT NULL COMMENT 'Admite valor propio en perfil específico; se informa expresamente',
  `obligatorio_en_general` tinyint(1) NOT NULL COMMENT 'Exige valor general admisible; false no elimina exigencia de un uso concreto',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria; no sustituye contenido tipado o histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de esta fila; sin cascada ni permisos implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida; conserva identidad y referencias',
  `tipo_valor_id` bigint NOT NULL COMMENT 'Tipo que define la única representación de contenido admitida',
  `grupo_valores_tipo_id` bigint DEFAULT NULL COMMENT 'Anclaje general admitido; obligatorio para contenido Tipo y ausente para otros tipos de contenido',
  `uso_valores_tipo_id` bigint DEFAULT NULL COMMENT 'Uso de selección sólo para contenido RefTipo; comprobar coherencia',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg1_0` (`clave`),
  KEY `idx_cfg1_tipo_valor_id` (`tipo_valor_id`),
  KEY `idx_cfg1_grupo_valores_tipo_id` (`grupo_valores_tipo_id`),
  KEY `idx_parametros_configuracion_uso_valores_tipo_id` (`uso_valores_tipo_id`),
  CONSTRAINT `chk_cfg1_0` CHECK ((char_length(trim(`clave`)) > 0)),
  CONSTRAINT `chk_cfg1_1` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_cfg1_2` CHECK ((`editable` in (0,1))),
  CONSTRAINT `chk_cfg1_3` CHECK ((`admite_especifica` in (0,1))),
  CONSTRAINT `chk_cfg1_4` CHECK ((`obligatorio_en_general` in (0,1))),
  CONSTRAINT `chk_cfg1_5` CHECK ((`activo` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `permisos` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia funcional única en catálogo de Permiso, sin reutilización para otra identidad',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación informada; no concesión por nombre',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Finalidad/capacidad y límites, sin reglas ejecutables',
  `es_sistema` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Definición reservada cuando true; no concesión automática o privilegio universal',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de definición; no asignación válida por sí sola',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de esta fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh1_0` (`codigo`),
  CONSTRAINT `chk_sh1_0` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_sh1_1` CHECK ((cast(`codigo` as char charset binary) = cast(trim(`codigo`) as char charset binary))),
  CONSTRAINT `chk_sh1_2` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_sh1_3` CHECK ((`es_sistema` in (0,1))),
  CONSTRAINT `chk_sh1_4` CHECK ((`activo` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `permisos_rol` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Antecedente/proceso/configuración utilizada cuando necesario, no origen reconstruido desde valores actuales',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Causa de constitución cuando exigible; actuaciones posteriores conservan fundamento propio',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no ámbito/vigencia/histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de asignación; no vigencia o autorización por sí sola',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de esta fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado',
  `rol_id` bigint NOT NULL COMMENT 'Sujeto real de la asignación',
  `permiso_id` bigint NOT NULL COMMENT 'Definición real asignada',
  `asignado_por_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario asignador inicial; obligatorio para origen manual, sin cuenta ficticia',
  `origen_id` bigint NOT NULL COMMENT 'Tipo de origen admitido; sin default manual/automático supuesto',
  `tipo_ambito_id` bigint NOT NULL COMMENT 'Clase de ámbito explícita; sin general por defecto',
  `empresa_ambito_id` bigint DEFAULT NULL COMMENT 'Empresa objetivo sólo para clase Empresa',
  `centro_ambito_id` bigint DEFAULT NULL COMMENT 'Centro objetivo sólo para clase Centro',
  `acta_ambito_id` bigint DEFAULT NULL COMMENT 'Acta objetivo sólo para clase Acta',
  PRIMARY KEY (`id`),
  KEY `idx_sh3_rol_id` (`rol_id`),
  KEY `idx_sh3_permiso_id` (`permiso_id`),
  KEY `idx_sh3_asignado_por_usuario_id` (`asignado_por_usuario_id`),
  KEY `idx_sh3_origen_id` (`origen_id`),
  KEY `idx_sh3_tipo_ambito_id` (`tipo_ambito_id`),
  KEY `idx_sh3_empresa_ambito_id` (`empresa_ambito_id`),
  KEY `idx_sh3_centro_ambito_id` (`centro_ambito_id`),
  KEY `idx_sh3_acta_ambito_id` (`acta_ambito_id`),
  CONSTRAINT `chk_sh3_0` CHECK ((`activo` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `personas` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK; identidad estable de Persona',
  `numero_documento` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Identificación principal con tipo_documento_id; conservar letras/ceros y validar según su Tipo',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Nombre no blanco',
  `primer_apellido` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Primer apellido no blanco',
  `segundo_apellido` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Ausencia legítima; no texto de relleno',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no dato estructural sustitutivo',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de Persona',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de esta fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica sólo bajo actuación autorizada',
  `tipo_documento_id` bigint NOT NULL COMMENT 'Referencia a tipos.id; uso persona.tipo_documento',
  `sexo_id` bigint NOT NULL COMMENT 'Referencia a tipos.id; uso persona.sexo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_personas_documento` (`tipo_documento_id`,`numero_documento`),
  KEY `idx_personas_sexo_id` (`sexo_id`),
  CONSTRAINT `chk_personas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_personas_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_personas_numero_documento` CHECK ((char_length(trim(`numero_documento`)) > 0)),
  CONSTRAINT `chk_personas_primer_apellido` CHECK ((char_length(trim(`primer_apellido`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `personas_contacto` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia del registro, sin reutilización',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `contexto_contacto` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Objeto y límites informados del vínculo, no cargo libre o permiso de comunicar',
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Procedencia recuperable conocida; no evidencia ficticia para rellenar',
  `responsabilidad` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Precisiones conocidas de atención/responsabilidad sin representación legal o relación laboral implícitas',
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente para conservar el vínculo',
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Límites pertinentes, sin periodo laboral o retención universal impuestos',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no dato estructural o destino alternativo',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no histórico por sí sola',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, distinta de desactivar',
  `persona_id` bigint NOT NULL COMMENT 'Persona única del vínculo, cuyos medios se consultan sin copiar',
  PRIMARY KEY (`id`),
  KEY `idxp_personas_contacto_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_personas_contacto_persona_id` (`persona_id`),
  CONSTRAINT `chk_personas_contacto_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_personas_contacto_contexto_contacto` CHECK ((char_length(trim(`contexto_contacto`)) > 0)),
  CONSTRAINT `chk_personas_contacto_entidad_type` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_personas_contacto_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_personas_contacto_propietario` CHECK ((`entidad_type` in (_utf8mb4'empresa',_utf8mb4'centro')))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `personas_contacto_funciones` (
  `persona_contacto_id` bigint NOT NULL COMMENT 'Parte de PK compuesta y vínculo al que se atribuye la función',
  `tipo_id` bigint NOT NULL COMMENT 'Parte de PK compuesta y función admitida; no Rol de acceso',
  PRIMARY KEY (`persona_contacto_id`,`tipo_id`),
  KEY `idx_personas_contacto_funciones_tipo_id` (`tipo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `plantillas_acta` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_reutilizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `condiciones_materializacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_planificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_adaptacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `titulo_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pa_titulo_id` (`titulo_id`),
  CONSTRAINT `chk_pa_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_pa_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_pa_condiciones_materializacion` CHECK ((char_length(trim(`condiciones_materializacion`)) > 0)),
  CONSTRAINT `chk_pa_contexto_reutilizacion` CHECK ((char_length(trim(`contexto_reutilizacion`)) > 0)),
  CONSTRAINT `chk_pa_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_pa_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_pa_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `plantillas_notificacion` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `asunto` text COLLATE utf8mb4_es_0900_ai_ci,
  `cuerpo` longtext COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `variables_permitidas` longtext COLLATE utf8mb4_es_0900_ai_ci,
  `version_contenido` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `contexto_reutilizacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_comunicacion_id` bigint NOT NULL,
  `canal_sugerido_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pn_tipo_comunicacion_id` (`tipo_comunicacion_id`),
  KEY `idx_pn_canal_sugerido_id` (`canal_sugerido_id`),
  CONSTRAINT `chk_pn_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_pn_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_pn_contexto_reutilizacion` CHECK ((char_length(trim(`contexto_reutilizacion`)) > 0)),
  CONSTRAINT `chk_pn_cuerpo` CHECK ((char_length(trim(`cuerpo`)) > 0)),
  CONSTRAINT `chk_pn_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_pn_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_pn_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_pn_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_pn_variables_permitidas_json` CHECK (((case when (`variables_permitidas` is null) then 1 when (json_valid(`variables_permitidas`) = 1) then (case when (json_type(`variables_permitidas`) = _utf8mb4'ARRAY') then 1 else 0 end) else 0 end) = 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `plantillas_practica` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_prevision` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `finalidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `obligatoria_prevista` tinyint(1) DEFAULT NULL,
  `duracion_prevista_horas` decimal(65,30) DEFAULT NULL,
  `numero_sesiones` int DEFAULT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `contexto_planificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `dias_desde_inicio` int DEFAULT NULL,
  `hora_prevista` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_adaptacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `plantilla_acta_id` bigint NOT NULL,
  `practica_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pp_plantilla_acta_id` (`plantilla_acta_id`),
  KEY `idx_pp_practica_id` (`practica_id`),
  CONSTRAINT `chk_pp_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_pp_contexto_prevision` CHECK ((char_length(trim(`contexto_prevision`)) > 0)),
  CONSTRAINT `chk_pp_duracion_prevista_horas` CHECK ((`duracion_prevista_horas` >= 0)),
  CONSTRAINT `chk_pp_numero_sesiones` CHECK ((`numero_sesiones` > 0)),
  CONSTRAINT `chk_pp_obligatoria_prevista` CHECK ((`obligatoria_prevista` in (0,1))),
  CONSTRAINT `chk_pp_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_pp_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `plantillas_recurso` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_prevision` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_recurso` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `finalidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `prioridad` text COLLATE utf8mb4_es_0900_ai_ci,
  `obligatoria_prevista` tinyint(1) DEFAULT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `cantidad` decimal(65,30) DEFAULT NULL,
  `unidad_cantidad` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_adaptacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `plantilla_acta_id` bigint NOT NULL,
  `plantilla_practica_id` bigint DEFAULT NULL,
  `tipo_recurso_id` bigint DEFAULT NULL,
  `uso_previsto_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pr_plantilla_acta_id` (`plantilla_acta_id`),
  KEY `idx_pr_plantilla_practica_id` (`plantilla_practica_id`),
  KEY `idx_pr_tipo_recurso_id` (`tipo_recurso_id`),
  KEY `idx_pr_uso_previsto_id` (`uso_previsto_id`),
  CONSTRAINT `chk_pr_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_pr_cantidad` CHECK ((`cantidad` >= 0)),
  CONSTRAINT `chk_pr_cantidad_unidad` CHECK (((`cantidad` is null) or ((`unidad_cantidad` is not null) and (char_length(trim(`unidad_cantidad`)) > 0)))),
  CONSTRAINT `chk_pr_contexto_prevision` CHECK ((char_length(trim(`contexto_prevision`)) > 0)),
  CONSTRAINT `chk_pr_obligatoria_prevista` CHECK ((`obligatoria_prevista` in (0,1))),
  CONSTRAINT `chk_pr_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_pr_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `politicas_tipo` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `clave` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Clave estable única, incluidos registros retirados',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación sin unicidad por etiqueta',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Diferencias y alcance de la política',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Justificación de límites; exige conservar significado anterior',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia; no autorización ni baja automática',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Instante técnico de creación',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no historial',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica; no se informa por desactivar',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_politicas_tipo_clave` (`clave`),
  CONSTRAINT `chk_politicas_tipo_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_politicas_tipo_clave_no_vacio` CHECK ((char_length(trim(`clave`)) > 0)),
  CONSTRAINT `chk_politicas_tipo_fundamento_no_vacio` CHECK ((char_length(trim(`fundamento`)) > 0)),
  CONSTRAINT `chk_politicas_tipo_nombre_no_vacio` CHECK ((char_length(trim(`nombre`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `practicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `horas_base` decimal(65,30) DEFAULT NULL,
  `requiere_buque` tinyint(1) DEFAULT NULL,
  `requiere_instructor` tinyint(1) DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_practica_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_practicas_codigo` (`codigo`),
  KEY `idx_practicas_tipo_practica_id` (`tipo_practica_id`),
  CONSTRAINT `chk_practicas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_practicas_codigo` CHECK (((char_length(`codigo`) > 0) and (length(`codigo`) = length(trim(`codigo`))))),
  CONSTRAINT `chk_practicas_horas_base` CHECK ((`horas_base` > 0)),
  CONSTRAINT `chk_practicas_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_practicas_requiere_buque` CHECK ((`requiere_buque` in (0,1))),
  CONSTRAINT `chk_practicas_requiere_instructor` CHECK ((`requiere_instructor` in (0,1)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `preferencias_comunicacion` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_preferencias` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `reglas` longtext COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_configuracion_base` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_particularizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `persona_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pc_persona` (`persona_id`),
  KEY `idx_pc_persona_id` (`persona_id`),
  CONSTRAINT `chk_pc_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_pc_contexto_preferencias` CHECK ((char_length(trim(`contexto_preferencias`)) > 0)),
  CONSTRAINT `chk_pc_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_pc_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_pc_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_pc_reglas` CHECK ((char_length(trim(`reglas`)) > 0)),
  CONSTRAINT `chk_pc_reglas_cabecera` CHECK (((case when (json_valid(`reglas`) = 1) then (case when ((json_type(json_extract(`reglas`,_utf8mb4'$.version')) = _utf8mb4'INTEGER') and (json_unquote(json_extract(`reglas`,_utf8mb4'$.version')) = _utf8mb4'1') and (json_type(json_extract(`reglas`,_utf8mb4'$.reglas')) = _utf8mb4'ARRAY')) then 1 else 0 end) else 0 end) = 1)),
  CONSTRAINT `chk_pc_reglas_json` CHECK (((case when (`reglas` is null) then 1 when (json_valid(`reglas`) = 1) then (case when (json_type(`reglas`) = _utf8mb4'OBJECT') then 1 else 0 end) else 0 end) = 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `prerrequisitos` (
  `id` bigint NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `procedencias_tipo` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `modalidad_incorporacion` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'base o extension; no propiedad o permiso',
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fuente identificable y reproducible de la evidencia',
  `version_fuente` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Versión de fuente sólo cuando conocida',
  `codigo_en_fuente` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Código original textual; conserva ceros',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Respaldo y alcance conocidos de esta evidencia',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia; no autorización ni baja automática',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Instante técnico de creación',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no historial',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica; no se informa por desactivar',
  `tipo_id` bigint NOT NULL COMMENT 'Referencia a tipos',
  `autor_id` bigint DEFAULT NULL COMMENT 'Usuario autor conocido; no identidad ficticia',
  `empresa_origen_id` bigint DEFAULT NULL COMMENT 'Procedencia, no propiedad empresarial exclusiva',
  PRIMARY KEY (`id`),
  KEY `idx_procedencias_tipo_tipo_id` (`tipo_id`),
  KEY `idx_procedencias_tipo_autor_id` (`autor_id`),
  KEY `idx_procedencias_tipo_empresa_origen_id` (`empresa_origen_id`),
  CONSTRAINT `chk_procedencias_tipo_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_procedencias_tipo_fundamento_no_vacio` CHECK ((char_length(trim(`fundamento`)) > 0)),
  CONSTRAINT `chk_procedencias_tipo_modalidad_incorporacion` CHECK ((`modalidad_incorporacion` in (_utf8mb4'base',_utf8mb4'extension'))),
  CONSTRAINT `chk_procedencias_tipo_referencia_fuente_no_vacio` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `programas_practicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `finalidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `procedencia` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `version_fuente` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `practica_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_programas_practicas_codigo` (`practica_id`,`codigo`),
  CONSTRAINT `chk_programas_practicas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_programas_practicas_codigo` CHECK (((char_length(`codigo`) > 0) and (length(`codigo`) = length(trim(`codigo`))))),
  CONSTRAINT `chk_programas_practicas_contexto_aplicacion` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_programas_practicas_finalidad` CHECK ((char_length(trim(`finalidad`)) > 0)),
  CONSTRAINT `chk_programas_practicas_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_programas_practicas_procedencia` CHECK ((char_length(trim(`procedencia`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `programas_practicas_normativas` (
  `programa_practica_id` bigint NOT NULL,
  `normativa_id` bigint NOT NULL,
  PRIMARY KEY (`programa_practica_id`,`normativa_id`),
  KEY `idx_programas_practicas_normativas_normativa_id` (`normativa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `programas_teoricos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `finalidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `procedencia` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `version_fuente` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `titulo_id` bigint NOT NULL,
  `empresa_organizadora_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_programas_teoricos_codigo` (`titulo_id`,`codigo`),
  KEY `idx_programas_teoricos_empresa_organizadora_id` (`empresa_organizadora_id`),
  CONSTRAINT `chk_programas_teoricos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_programas_teoricos_codigo` CHECK (((char_length(`codigo`) > 0) and (length(`codigo`) = length(trim(`codigo`))))),
  CONSTRAINT `chk_programas_teoricos_contexto_aplicacion` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_programas_teoricos_finalidad` CHECK ((char_length(trim(`finalidad`)) > 0)),
  CONSTRAINT `chk_programas_teoricos_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_programas_teoricos_procedencia` CHECK ((char_length(trim(`procedencia`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `programas_teoricos_normativas` (
  `programa_teorico_id` bigint NOT NULL,
  `normativa_id` bigint NOT NULL,
  PRIMARY KEY (`programa_teorico_id`,`normativa_id`),
  KEY `idx_programas_teoricos_normativas_normativa_id` (`normativa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `realizaciones_practicas_combinadas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_combinacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_combinacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_planificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_ejecucion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `chk_rpc_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_rpc_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_rpc_contexto_combinacion` CHECK ((char_length(trim(`contexto_combinacion`)) > 0)),
  CONSTRAINT `chk_rpc_fundamento_combinacion` CHECK ((char_length(trim(`fundamento_combinacion`)) > 0)),
  CONSTRAINT `chk_rpc_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_rpc_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_rpc_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `reconocimientos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_decision` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_reconocimiento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_antecedente` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
  `referencia_condicion_destino` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
  `referencia_evidencia` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `alcance_reconocimiento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_decision` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `organo_responsable` text COLLATE utf8mb4_es_0900_ai_ci,
  `motivo` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `alumno_acta_destino_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_reconocimientos_alumno_acta_destino_id` (`alumno_acta_destino_id`),
  CONSTRAINT `chk_reconocimientos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_reconocimientos_alcance_reconocimiento` CHECK ((char_length(trim(`alcance_reconocimiento`)) > 0)),
  CONSTRAINT `chk_reconocimientos_antecedente_json` CHECK (((case when json_valid(`referencia_antecedente`) then ((json_schema_valid(convert(0x7b2274797065223a226f626a656374222c2270726f70657274696573223a7b2276657273696f6e223a7b2274797065223a22696e7465676572222c22656e756d223a5b315d7d2c226f626a657469766f223a7b226f6e654f66223a5b7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226f726967656e223a7b22656e756d223a5b22696e7465726e6f225d7d2c226e61747572616c657a61223a7b2274797065223a22737472696e67222c22656e756d223a5b22616c756d6e6f5f616374615f7072616374696361222c22616c756d6e6f5f6578616d656e5f67656e6572616c222c22616c756d6e6f5f6578616d656e5f6d6f64756c6f222c22616c756d6e6f5f6578616d656e5f6d617465726961222c2263756d706c696d69656e746f5f72657175697369746f222c22646f63756d656e746f225d7d2c226964656e746966696361646f72223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d2c227265666572656e6369615f636f6e746578746f223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226f726967656e222c226e61747572616c657a61222c226964656e746966696361646f72222c227265666572656e6369615f636f6e746578746f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d2c7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226f726967656e223a7b22656e756d223a5b2265787465726e6f225d7d2c226e61747572616c657a61223a7b2274797065223a22737472696e67222c22656e756d223a5b22746974756c6163696f6e5f707265766961222c227265616c697a6163696f6e5f666f726d61746976615f65787465726e61225d7d2c226964656e74696669636163696f6e223a7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226675656e7465223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d2c227265666572656e636961223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226675656e7465222c227265666572656e636961225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d2c227265666572656e6369615f636f6e746578746f223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226f726967656e222c226e61747572616c657a61222c226964656e74696669636163696f6e222c227265666572656e6369615f636f6e746578746f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d5d7d7d2c227265717569726564223a5b2276657273696f6e222c226f626a657469766f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d using utf8mb4),`referencia_antecedente`) = 1) and (json_type(json_extract(`referencia_antecedente`,_utf8mb4'$.version')) = _utf8mb4'INTEGER')) else false end) = 1)),
  CONSTRAINT `chk_reconocimientos_contexto_reconocimiento` CHECK ((char_length(trim(`contexto_reconocimiento`)) > 0)),
  CONSTRAINT `chk_reconocimientos_destino_json` CHECK (((case when json_valid(`referencia_condicion_destino`) then ((json_schema_valid(convert(0x7b2274797065223a226f626a656374222c2270726f70657274696573223a7b2276657273696f6e223a7b2274797065223a22696e7465676572222c22656e756d223a5b315d7d2c226f626a657469766f223a7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226f726967656e223a7b22656e756d223a5b22696e7465726e6f225d7d2c226e61747572616c657a61223a7b2274797065223a22737472696e67222c22656e756d223a5b2272657175697369746f222c22746974756c6f5f7072616374696361225d7d2c226964656e746966696361646f72223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d2c227265666572656e6369615f636f6e746578746f223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226f726967656e222c226e61747572616c657a61222c226964656e746966696361646f72222c227265666572656e6369615f636f6e746578746f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d7d2c227265717569726564223a5b2276657273696f6e222c226f626a657469766f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d using utf8mb4),`referencia_condicion_destino`) = 1) and (json_type(json_extract(`referencia_condicion_destino`,_utf8mb4'$.version')) = _utf8mb4'INTEGER')) else false end) = 1)),
  CONSTRAINT `chk_reconocimientos_evidencia_json` CHECK (((case when json_valid(`referencia_evidencia`) then ((json_schema_valid(convert(0x7b2274797065223a226f626a656374222c2270726f70657274696573223a7b2276657273696f6e223a7b2274797065223a22696e7465676572222c22656e756d223a5b315d7d2c2265766964656e63696173223a7b2274797065223a226172726179222c226d696e4974656d73223a312c226974656d73223a7b226f6e654f66223a5b7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226f726967656e223a7b22656e756d223a5b22696e7465726e6f225d7d2c226e61747572616c657a61223a7b2274797065223a22737472696e67222c22656e756d223a5b22616c756d6e6f5f616374615f7072616374696361222c22616c756d6e6f5f6578616d656e5f67656e6572616c222c22616c756d6e6f5f6578616d656e5f6d6f64756c6f222c22616c756d6e6f5f6578616d656e5f6d617465726961222c2263756d706c696d69656e746f5f72657175697369746f222c22646f63756d656e746f222c22616372656469746163696f6e225d7d2c226964656e746966696361646f72223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d2c227265666572656e6369615f636f6e746578746f223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226f726967656e222c226e61747572616c657a61222c226964656e746966696361646f72222c227265666572656e6369615f636f6e746578746f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d2c7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226f726967656e223a7b22656e756d223a5b2265787465726e6f225d7d2c226e61747572616c657a61223a7b2274797065223a22737472696e67222c22656e756d223a5b22746974756c6163696f6e5f707265766961222c227265616c697a6163696f6e5f666f726d61746976615f65787465726e61222c2265766964656e6369615f61636164656d6963615f65787465726e61225d7d2c226964656e74696669636163696f6e223a7b2274797065223a226f626a656374222c2270726f70657274696573223a7b226675656e7465223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d2c227265666572656e636961223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226675656e7465222c227265666572656e636961225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d2c227265666572656e6369615f636f6e746578746f223a7b2274797065223a22737472696e67222c226d696e4c656e677468223a312c227061747465726e223a225b5e205c5c745c5c725c5c6e5d227d7d2c227265717569726564223a5b226f726967656e222c226e61747572616c657a61222c226964656e74696669636163696f6e222c227265666572656e6369615f636f6e746578746f225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d5d7d7d7d2c227265717569726564223a5b2276657273696f6e222c2265766964656e63696173225d2c226164646974696f6e616c50726f70657274696573223a66616c73657d using utf8mb4),`referencia_evidencia`) = 1) and (json_type(json_extract(`referencia_evidencia`,_utf8mb4'$.version')) = _utf8mb4'INTEGER')) else false end) = 1)),
  CONSTRAINT `chk_reconocimientos_fundamento_decision` CHECK ((char_length(trim(`fundamento_decision`)) > 0)),
  CONSTRAINT `chk_reconocimientos_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_reconocimientos_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `recordatorios` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_recordatorio` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_regla` text COLLATE utf8mb4_es_0900_ai_ci,
  `condicion_activacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_planificacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_cancelacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_configuracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `finalidad_id` bigint DEFAULT NULL,
  `recurrencia_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rec_finalidad_id` (`finalidad_id`),
  KEY `idx_rec_recurrencia_id` (`recurrencia_id`),
  CONSTRAINT `chk_rec_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_rec_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_rec_condicion_activacion` CHECK ((char_length(trim(`condicion_activacion`)) > 0)),
  CONSTRAINT `chk_rec_contexto_recordatorio` CHECK ((char_length(trim(`contexto_recordatorio`)) > 0)),
  CONSTRAINT `chk_rec_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_rec_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_rec_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_rec_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `rectificaciones_economicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_rectificacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `motivo` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `importe` decimal(65,30) NOT NULL,
  `moneda` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL,
  `contexto_importes` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_participantes` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_antecedentes` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_normativa` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_configuracion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_evidencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_comprobacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_circuito` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `modalidad_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_re_modalidad_id` (`modalidad_id`),
  CONSTRAINT `chk_re_contexto_circuito` CHECK ((char_length(trim(`contexto_circuito`)) > 0)),
  CONSTRAINT `chk_re_contexto_comprobacion` CHECK ((char_length(trim(`contexto_comprobacion`)) > 0)),
  CONSTRAINT `chk_re_contexto_importes` CHECK ((char_length(trim(`contexto_importes`)) > 0)),
  CONSTRAINT `chk_re_contexto_rectificacion` CHECK ((char_length(trim(`contexto_rectificacion`)) > 0)),
  CONSTRAINT `chk_re_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_re_importe` CHECK ((`importe` >= 0)),
  CONSTRAINT `chk_re_moneda` CHECK (((`moneda` is null) or ((char_length(`moneda`) = 3) and (ascii(substr(`moneda`,1,1)) between 65 and 90) and (ascii(substr(`moneda`,2,1)) between 65 and 90) and (ascii(substr(`moneda`,3,1)) between 65 and 90)))),
  CONSTRAINT `chk_re_motivo` CHECK ((char_length(trim(`motivo`)) > 0)),
  CONSTRAINT `chk_re_referencia_antecedentes` CHECK ((char_length(trim(`referencia_antecedentes`)) > 0)),
  CONSTRAINT `chk_re_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_re_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_re_referencia_participantes` CHECK ((char_length(trim(`referencia_participantes`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `rectificaciones_economicas_antecedentes` (
  `rectificacion_id` bigint NOT NULL,
  `antecedente_id` bigint NOT NULL,
  PRIMARY KEY (`rectificacion_id`,`antecedente_id`),
  KEY `idx_rea_antecedente_id` (`antecedente_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `rectificaciones_economicas_efectos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `contexto_efecto` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `importe` decimal(65,30) DEFAULT NULL,
  `moneda` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `condicion_efecto` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_parte` text COLLATE utf8mb4_es_0900_ai_ci,
  `alcance_efecto` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_regla` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_efecto` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_correspondencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `rectificacion_id` bigint NOT NULL,
  `dimension_id` bigint NOT NULL,
  `sentido_id` bigint NOT NULL,
  `obligacion_destino_id` bigint DEFAULT NULL,
  `pago_destino_id` bigint DEFAULT NULL,
  `aplicacion_destino_id` bigint DEFAULT NULL,
  `apunte_destino_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ree_rectificacion_id` (`rectificacion_id`),
  KEY `idx_ree_dimension_id` (`dimension_id`),
  KEY `idx_ree_sentido_id` (`sentido_id`),
  KEY `idx_ree_obligacion_destino_id` (`obligacion_destino_id`),
  KEY `idx_ree_pago_destino_id` (`pago_destino_id`),
  KEY `idx_ree_aplicacion_destino_id` (`aplicacion_destino_id`),
  KEY `idx_ree_apunte_destino_id` (`apunte_destino_id`),
  CONSTRAINT `chk_ree_alcance_efecto` CHECK ((char_length(trim(`alcance_efecto`)) > 0)),
  CONSTRAINT `chk_ree_condicion` CHECK (((`importe` is not null) or ((`condicion_efecto` is not null) and (char_length(trim(`condicion_efecto`)) > 0)))),
  CONSTRAINT `chk_ree_contexto_efecto` CHECK ((char_length(trim(`contexto_efecto`)) > 0)),
  CONSTRAINT `chk_ree_fundamento_efecto` CHECK ((char_length(trim(`fundamento_efecto`)) > 0)),
  CONSTRAINT `chk_ree_importe` CHECK ((`importe` >= 0)),
  CONSTRAINT `chk_ree_importe_moneda` CHECK (((`importe` is null) or (`moneda` is not null))),
  CONSTRAINT `chk_ree_moneda` CHECK (((`moneda` is null) or ((char_length(`moneda`) = 3) and (ascii(substr(`moneda`,1,1)) between 65 and 90) and (ascii(substr(`moneda`,2,1)) between 65 and 90) and (ascii(substr(`moneda`,3,1)) between 65 and 90)))),
  CONSTRAINT `chk_ree_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_ree_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_ree_referencia_regla` CHECK ((char_length(trim(`referencia_regla`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `reglas_politica_tipo` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `operacion` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Operación cerrada del mecanismo',
  `permitida` tinyint(1) NOT NULL COMMENT 'Decisión explícita sin default permisivo',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Justificación de decisión y límites por operación',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia; no autorización ni baja automática',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Instante técnico de creación',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no historial',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica; no se informa por desactivar',
  `politica_id` bigint NOT NULL COMMENT 'Referencia a politicas_tipo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_reglas_politica_tipo_operacion` (`politica_id`,`operacion`),
  CONSTRAINT `chk_reglas_politica_tipo_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_reglas_politica_tipo_fundamento_no_vacio` CHECK ((char_length(trim(`fundamento`)) > 0)),
  CONSTRAINT `chk_reglas_politica_tipo_operacion` CHECK ((`operacion` in (_utf8mb4'crear_hijo',_utf8mb4'editar_nombre',_utf8mb4'editar_descripcion',_utf8mb4'reordenar',_utf8mb4'cambiar_disponibilidad',_utf8mb4'mover_origen',_utf8mb4'mover_destino',_utf8mb4'recodificar',_utf8mb4'eliminar',_utf8mb4'cambiar_anclaje',_utf8mb4'cambiar_modo',_utf8mb4'cambiar_funcion',_utf8mb4'cambiar_inclusion',_utf8mb4'cambiar_disponibilidad_local',_utf8mb4'cambiar_prioridad',_utf8mb4'cambiar_propuesta'))),
  CONSTRAINT `chk_reglas_politica_tipo_permitida` CHECK ((`permitida` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `reglas_politica_tipo_permisos` (
  `regla_politica_tipo_id` bigint NOT NULL COMMENT 'Referencia a reglas_politica_tipo',
  `permiso_id` bigint NOT NULL COMMENT 'Referencia a permisos',
  PRIMARY KEY (`regla_politica_tipo_id`,`permiso_id`),
  KEY `idx_reglas_politica_tipo_permisos_permiso_id` (`permiso_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `reglas_seleccion_tipo` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `alcance` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'nodo o descendientes; descendientes excluye la referencia',
  `funcion` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'agrupador, valor o ambos; no inferir por ser hoja',
  `inclusion` varchar(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'incluir o excluir, sujeto a contrato',
  `disponible` tinyint(1) DEFAULT NULL COMMENT 'Disponibilidad local; true no reactiva Tipo maestro',
  `prioridad` int DEFAULT NULL COMMENT 'No negativa; mayor primero; cero explícito no es NULL',
  `propuesta` tinyint(1) DEFAULT NULL COMMENT 'Sólo alcance nodo; false retira propuesta heredada',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Justificación del contenido propio y sus límites',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia; no autorización ni baja automática',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Instante técnico de creación',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no historial',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica; no se informa por desactivar',
  `seleccion_id` bigint NOT NULL COMMENT 'Referencia a selecciones_tipo_configuracion',
  `tipo_id` bigint NOT NULL COMMENT 'Referencia a tipos',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_reglas_seleccion_tipo_clave` (`seleccion_id`,`tipo_id`,`alcance`),
  KEY `idx_reglas_seleccion_tipo_tipo_id` (`tipo_id`),
  CONSTRAINT `chk_reglas_seleccion_tipo_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_reglas_seleccion_tipo_alcance` CHECK ((`alcance` in (_utf8mb4'nodo',_utf8mb4'descendientes'))),
  CONSTRAINT `chk_reglas_seleccion_tipo_contenido` CHECK (((`funcion` is not null) or (`inclusion` is not null) or (`disponible` is not null) or (`prioridad` is not null) or (`propuesta` is not null))),
  CONSTRAINT `chk_reglas_seleccion_tipo_disponible` CHECK ((`disponible` in (0,1))),
  CONSTRAINT `chk_reglas_seleccion_tipo_funcion` CHECK ((`funcion` in (_utf8mb4'agrupador',_utf8mb4'valor',_utf8mb4'ambos'))),
  CONSTRAINT `chk_reglas_seleccion_tipo_fundamento_no_vacio` CHECK ((char_length(trim(`fundamento`)) > 0)),
  CONSTRAINT `chk_reglas_seleccion_tipo_inclusion` CHECK ((`inclusion` in (_utf8mb4'incluir',_utf8mb4'excluir'))),
  CONSTRAINT `chk_reglas_seleccion_tipo_prioridad` CHECK (((`prioridad` is null) or (`prioridad` >= 0))),
  CONSTRAINT `chk_reglas_seleccion_tipo_propuesta` CHECK ((`propuesta` in (0,1))),
  CONSTRAINT `chk_reglas_seleccion_tipo_propuesta_nodo` CHECK (((`propuesta` is null) or (`alcance` = _utf8mb4'nodo')))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `remolques` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `matricula` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `referencia_identidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `marca` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `modelo` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `masa_propia_referencia_kg` decimal(65,30) DEFAULT NULL,
  `masa_maxima_declarada_kg` decimal(65,30) DEFAULT NULL,
  `capacidad_carga_declarada_kg` decimal(65,30) DEFAULT NULL,
  `longitud_util_m` decimal(65,30) DEFAULT NULL,
  `anchura_util_m` decimal(65,30) DEFAULT NULL,
  `numero_ejes` int DEFAULT NULL,
  `dispone_freno` tinyint(1) DEFAULT NULL,
  `referencia_acoplamiento` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_apoyos` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_caracteristicas` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_compatibilidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_recurso` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_remolque_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rm_tipo_remolque_id` (`tipo_remolque_id`),
  CONSTRAINT `chk_rm_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_rm_anchura_util_m` CHECK ((`anchura_util_m` > 0)),
  CONSTRAINT `chk_rm_capacidad_carga_declarada_kg` CHECK ((`capacidad_carga_declarada_kg` >= 0)),
  CONSTRAINT `chk_rm_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_rm_condiciones_compatibilidad` CHECK ((char_length(trim(`condiciones_compatibilidad`)) > 0)),
  CONSTRAINT `chk_rm_contexto_recurso` CHECK ((char_length(trim(`contexto_recurso`)) > 0)),
  CONSTRAINT `chk_rm_dispone_freno` CHECK ((`dispone_freno` in (0,1))),
  CONSTRAINT `chk_rm_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_rm_longitud_util_m` CHECK ((`longitud_util_m` > 0)),
  CONSTRAINT `chk_rm_masa_maxima_declarada_kg` CHECK ((`masa_maxima_declarada_kg` >= 0)),
  CONSTRAINT `chk_rm_masa_propia_referencia_kg` CHECK ((`masa_propia_referencia_kg` >= 0)),
  CONSTRAINT `chk_rm_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_rm_numero_ejes` CHECK ((`numero_ejes` > 0)),
  CONSTRAINT `chk_rm_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_rm_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_rm_referencia_identidad` CHECK ((char_length(trim(`referencia_identidad`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `remolques_vehiculos_compatibles` (
  `remolque_id` bigint NOT NULL,
  `vehiculo_id` bigint NOT NULL,
  PRIMARY KEY (`remolque_id`,`vehiculo_id`),
  KEY `idx_rvc_vehiculo_id` (`vehiculo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `requisitos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `condicion_exigible` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `criterio_satisfaccion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `momento_exigibilidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `condiciones_acreditacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_reutilizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `chk_requisitos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_requisitos_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_requisitos_condicion_exigible` CHECK ((char_length(trim(`condicion_exigible`)) > 0)),
  CONSTRAINT `chk_requisitos_contexto_aplicacion` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_requisitos_criterio_satisfaccion` CHECK ((char_length(trim(`criterio_satisfaccion`)) > 0)),
  CONSTRAINT `chk_requisitos_momento_exigibilidad` CHECK ((char_length(trim(`momento_exigibilidad`)) > 0)),
  CONSTRAINT `chk_requisitos_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_requisitos_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `revisiones_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de la revisión o componente; no identidad nueva de dominio',
  `configuracion_id` bigint NOT NULL COMMENT 'Perfil actual cuya identidad estable se conserva',
  `numero_revision` int NOT NULL COMMENT 'Ordinal positivo por perfil, único y creciente',
  `revision_anterior_id` bigint DEFAULT NULL COMMENT 'Revisión anterior del mismo perfil; ausente sólo en primera conservada',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Código funcional conservado; texto 1 identifica general, no PK',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Nombre conservado',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Descripción conservada',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotaciones conservadas',
  `activo_origen` tinyint(1) NOT NULL COMMENT 'Disponibilidad del perfil capturado',
  `deleted_at_origen` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada, no retirada de esta revisión',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Registro técnico de la revisión, no Fecha funcional ni prueba de aplicación anterior',
  `referencia_actor` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Identidad/origen de actuación interpretable cuando exista; no Persona o Usuario ficticios',
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Procedencia verificable de la actuación o establecimiento de la referencia inicial',
  `fundamento_revision` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Motivo y alcance suficientes de lo conservado; no declaración de auditoría',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg4_0` (`configuracion_id`,`numero_revision`),
  UNIQUE KEY `uk_cfg4_1` (`revision_anterior_id`),
  CONSTRAINT `chk_cfg4_0` CHECK ((`numero_revision` > 0)),
  CONSTRAINT `chk_cfg4_1` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_cfg4_2` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_cfg4_3` CHECK ((`activo_origen` in (0,1))),
  CONSTRAINT `chk_cfg4_4` CHECK ((char_length(trim(`referencia_origen`)) > 0)),
  CONSTRAINT `chk_cfg4_5` CHECK ((char_length(trim(`fundamento_revision`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `revisiones_parametros_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de la revisión o componente; no identidad nueva de dominio',
  `parametro_id` bigint NOT NULL COMMENT 'Definición actual cuya identidad estable se revisa',
  `numero_revision` int NOT NULL COMMENT 'Ordinal positivo por parámetro, único y creciente; no calculado por fecha',
  `revision_anterior_id` bigint DEFAULT NULL COMMENT 'Revisión previa del mismo parámetro; ausente sólo en primera revisión conservada',
  `clave` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Clave funcional conservada de la definición',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación conservada',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Descripción conservada, sin ejecución como regla',
  `editable` tinyint(1) NOT NULL COMMENT 'Contrato conservado; false es valor presente',
  `admite_especifica` tinyint(1) NOT NULL COMMENT 'Contrato conservado de particularización',
  `obligatorio_en_general` tinyint(1) NOT NULL COMMENT 'Contrato conservado de exigencia general',
  `tipo_valor_id` bigint NOT NULL COMMENT 'Identidad de la clase de contenido utilizada, junto con significado recuperable',
  `grupo_valores_tipo_id` bigint DEFAULT NULL COMMENT 'Anclaje utilizado cuando el contenido sea Tipo',
  `referencia_contrato` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Referencia estable a contenido/versión recuperables del contrato del ajuste, unidad/límites/uso pertinentes',
  `referencia_clasificacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Contenido/versión recuperables de semántica y selección de Tipo necesarias para interpretar la definición; no enlace a fila mutable aislada',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación conservada',
  `activo_origen` tinyint(1) NOT NULL COMMENT 'Disponibilidad de la definición en el estado capturado, no disponibilidad de la revisión',
  `deleted_at_origen` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica de la definición capturada cuando exista',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Registro técnico de la revisión, no Fecha funcional ni prueba de aplicación anterior',
  `referencia_actor` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Identidad/origen de actuación interpretable cuando exista; no Persona o Usuario ficticios',
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Procedencia verificable de la actuación o establecimiento de la referencia inicial',
  `fundamento_revision` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Motivo y alcance suficientes de lo conservado; no declaración de auditoría',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg3_0` (`parametro_id`,`numero_revision`),
  UNIQUE KEY `uk_cfg3_1` (`revision_anterior_id`),
  KEY `idx_cfg3_tipo_valor_id` (`tipo_valor_id`),
  KEY `idx_cfg3_grupo_valores_tipo_id` (`grupo_valores_tipo_id`),
  CONSTRAINT `chk_cfg3_0` CHECK ((`numero_revision` > 0)),
  CONSTRAINT `chk_cfg3_1` CHECK ((char_length(trim(`clave`)) > 0)),
  CONSTRAINT `chk_cfg3_10` CHECK ((char_length(trim(`fundamento_revision`)) > 0)),
  CONSTRAINT `chk_cfg3_2` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_cfg3_3` CHECK ((`editable` in (0,1))),
  CONSTRAINT `chk_cfg3_4` CHECK ((`admite_especifica` in (0,1))),
  CONSTRAINT `chk_cfg3_5` CHECK ((`obligatorio_en_general` in (0,1))),
  CONSTRAINT `chk_cfg3_6` CHECK ((char_length(trim(`referencia_contrato`)) > 0)),
  CONSTRAINT `chk_cfg3_7` CHECK ((char_length(trim(`referencia_clasificacion`)) > 0)),
  CONSTRAINT `chk_cfg3_8` CHECK ((`activo_origen` in (0,1))),
  CONSTRAINT `chk_cfg3_9` CHECK ((char_length(trim(`referencia_origen`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `revisiones_resultado_examen` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `referencia_actuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `dato_afectado` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `organo_responsable` text COLLATE utf8mb4_es_0900_ai_ci,
  `motivo` text COLLATE utf8mb4_es_0900_ai_ci,
  `dato_previo` longtext COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `dato_propuesto` longtext COLLATE utf8mb4_es_0900_ai_ci,
  `dato_posterior` longtext COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_decision` text COLLATE utf8mb4_es_0900_ai_ci,
  `modifica_dato` tinyint(1) DEFAULT NULL,
  `contexto_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_efectos` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `participacion_id` bigint NOT NULL,
  `modulo_afectado_id` bigint DEFAULT NULL,
  `materia_afectada_id` bigint DEFAULT NULL,
  `tipo_revision_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rev_rex_participacion` (`participacion_id`),
  KEY `idx_rev_rex_modulo_afectado` (`modulo_afectado_id`),
  KEY `idx_rev_rex_materia_afectada` (`materia_afectada_id`),
  KEY `idx_rev_rex_tipo_revision` (`tipo_revision_id`),
  CONSTRAINT `chk_rev_rex_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_rev_rex_conclusion` CHECK (((`modifica_dato` is null) or ((`dato_posterior` is not null) and (char_length(trim(`dato_posterior`)) > 0) and (`fundamento_decision` is not null) and (char_length(trim(`fundamento_decision`)) > 0)))),
  CONSTRAINT `chk_rev_rex_contexto_actuacion` CHECK ((char_length(trim(`contexto_actuacion`)) > 0)),
  CONSTRAINT `chk_rev_rex_dato_afectado` CHECK ((char_length(trim(`dato_afectado`)) > 0)),
  CONSTRAINT `chk_rev_rex_dato_previo` CHECK ((char_length(trim(`dato_previo`)) > 0)),
  CONSTRAINT `chk_rev_rex_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_rev_rex_modifica_dato` CHECK ((`modifica_dato` in (0,1))),
  CONSTRAINT `chk_rev_rex_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_rev_rex_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `roles` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia funcional única en catálogo de Rol, sin reutilización para otra identidad',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación informada; no concesión por nombre',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Finalidad/capacidad y límites, sin reglas ejecutables',
  `es_sistema` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Definición reservada cuando true; no concesión automática o privilegio universal',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de definición; no asignación válida por sí sola',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de esta fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg0_0` (`codigo`),
  CONSTRAINT `chk_cfg0_0` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_cfg0_1` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_cfg0_2` CHECK ((`es_sistema` in (0,1))),
  CONSTRAINT `chk_cfg0_3` CHECK ((`activo` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `selecciones_tipo_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `modo` varchar(24) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'valores_finales, agrupaciones o mixto; NULL hereda',
  `criterio_inclusion` varchar(24) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'rama_admisible o nodos_explicitos; NULL hereda',
  `admitir_anclaje` tinyint(1) DEFAULT NULL COMMENT 'false informado es distinto de ausencia',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Origen y alcance del contenido propio',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia; no autorización ni baja automática',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Instante técnico de creación',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no historial',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica; no se informa por desactivar',
  `configuracion_id` bigint NOT NULL COMMENT 'Referencia a configuraciones',
  `uso_id` bigint NOT NULL COMMENT 'Referencia a usos_tipo',
  `anclaje_id` bigint DEFAULT NULL COMMENT 'Referencia a tipos',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_selecciones_tipo_configuracion_perfil_uso` (`configuracion_id`,`uso_id`),
  KEY `idx_selecciones_tipo_configuracion_uso_id` (`uso_id`),
  KEY `idx_selecciones_tipo_configuracion_anclaje_id` (`anclaje_id`),
  CONSTRAINT `chk_selecciones_tipo_configuracion_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_selecciones_tipo_configuracion_admitir_anclaje` CHECK ((`admitir_anclaje` in (0,1))),
  CONSTRAINT `chk_selecciones_tipo_configuracion_criterio_inclusion` CHECK ((`criterio_inclusion` in (_utf8mb4'rama_admisible',_utf8mb4'nodos_explicitos'))),
  CONSTRAINT `chk_selecciones_tipo_configuracion_fundamento_no_vacio` CHECK ((char_length(trim(`fundamento`)) > 0)),
  CONSTRAINT `chk_selecciones_tipo_configuracion_modo` CHECK ((`modo` in (_utf8mb4'valores_finales',_utf8mb4'agrupaciones',_utf8mb4'mixto')))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `telefonos` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia del registro, sin reutilización',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `numero` varchar(100) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Número no blanco conservando prefijo y ceros; no entero',
  `extension` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Extensión cuando exista; no se borra por normalización del número',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no dato estructural o destino alternativo',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia, sin cascada, consentimiento o vigencia implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no histórico por sí sola',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, distinta de desactivar',
  `tipo_telefono_id` bigint NOT NULL COMMENT 'Única función principal admitida del medio',
  PRIMARY KEY (`id`),
  KEY `idxp_telefonos_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_telefonos_tipo_telefono_id` (`tipo_telefono_id`),
  CONSTRAINT `chk_telefonos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_telefonos_entidad_type` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_telefonos_numero` CHECK ((char_length(trim(`numero`)) > 0)),
  CONSTRAINT `chk_telefonos_propietario` CHECK ((`entidad_type` in (_utf8mb4'persona',_utf8mb4'empresa',_utf8mb4'centro',_utf8mb4'lugar_examen',_utf8mb4'lugar_practica',_utf8mb4'buque')))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `tipos` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable, sin reutilización',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia funcional única del catálogo, incluidos antecedentes; conserva ceros y no codifica nivel/padre',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación comprensible en su contexto; no UK global',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Explicación exigible cuando el uso o significado la necesite; no depósito de reglas ejecutables',
  `orden` int NOT NULL DEFAULT '0' COMMENT 'No negativo, relativo a hermanos o raíces; admite empates y desempate estable por id',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad operativa; no vigencia ni cascada',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida; conserva identidad y referencias',
  `padre_id` bigint DEFAULT NULL COMMENT 'Referencia a tipos.id; ausencia para raíz, sin autopadre o ciclos',
  `politica_id` bigint DEFAULT NULL COMMENT 'Política explícita del nodo; ausencia no permite mantenimiento',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tipos_codigo` (`codigo`),
  KEY `idx_tipos_padre_id` (`padre_id`),
  KEY `idx_tipos_politica_id` (`politica_id`),
  CONSTRAINT `chk_tipos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_tipos_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_tipos_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_tipos_orden` CHECK ((`orden` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable, sin reutilización',
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Código interno único cuando informado en el catálogo académico; no se reutiliza para otra identidad',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación oficial o reconocida, diferenciando título/licencia',
  `abreviatura` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Denominación abreviada, no clave única o acreditación',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Síntesis general; no sustituye requisitos estructurados',
  `atribuciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Síntesis respaldada por autoridad; no habilitación individual',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, sin sustituir fundamento o histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad operativa; no vigencia ni cascada',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida; conserva identidad y referencias',
  `naturaleza_id` bigint NOT NULL COMMENT 'Tipo admitido por el uso naturaleza de entrada académica; no una hoja con el nombre del título',
  `nivel_descriptivo_id` bigint DEFAULT NULL COMMENT 'Tipo descriptivo contextual; no requisito o jerarquía de habilitación',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_titulos_codigo` (`codigo`),
  KEY `idx_titulos_naturaleza_id` (`naturaleza_id`),
  KEY `idx_titulos_nivel_descriptivo_id` (`nivel_descriptivo_id`),
  CONSTRAINT `chk_titulos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_titulos_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_titulos_nombre` CHECK ((char_length(trim(`nombre`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_convocatorias_examen` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `referencia_oficial` text COLLATE utf8mb4_es_0900_ai_ci,
  `periodo_referencia` text COLLATE utf8mb4_es_0900_ai_ci,
  `organismo_competente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `ambito_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente_oficial` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_plazos` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_lugares_oficiales` text COLLATE utf8mb4_es_0900_ai_ci,
  `tasa_oficial` decimal(65,30) DEFAULT NULL,
  `moneda_tasa` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_tasa` text COLLATE utf8mb4_es_0900_ai_ci,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_actualizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `titulo_id` bigint NOT NULL,
  `tipo_convocatoria_id` bigint DEFAULT NULL,
  `estado_convocatoria_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_titulos_convocatorias_examen_titulo_id` (`titulo_id`),
  KEY `idx_titulos_convocatorias_examen_tipo_convocatoria_id` (`tipo_convocatoria_id`),
  KEY `idx_titulos_convocatorias_examen_estado_convocatoria_id` (`estado_convocatoria_id`),
  CONSTRAINT `chk_titulos_convocatorias_examen_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_titulos_convocatorias_examen_ambito_aplicacion` CHECK ((char_length(trim(`ambito_aplicacion`)) > 0)),
  CONSTRAINT `chk_titulos_convocatorias_examen_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_titulos_convocatorias_examen_contexto_condiciones` CHECK ((char_length(trim(`contexto_condiciones`)) > 0)),
  CONSTRAINT `chk_titulos_convocatorias_examen_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_titulos_convocatorias_examen_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_titulos_convocatorias_examen_organismo_competente` CHECK ((char_length(trim(`organismo_competente`)) > 0)),
  CONSTRAINT `chk_titulos_convocatorias_examen_referencia_fuente_oficial` CHECK ((char_length(trim(`referencia_fuente_oficial`)) > 0)),
  CONSTRAINT `chk_titulos_convocatorias_examen_tasa` CHECK (((`tasa_oficial` is null) or ((`tasa_oficial` >= 0) and (`moneda_tasa` is not null) and (char_length(trim(`moneda_tasa`)) > 0) and (`condiciones_tasa` is not null) and (char_length(trim(`condiciones_tasa`)) > 0))))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_examen_materias` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `numero_preguntas` int DEFAULT NULL,
  `maximo_fallos` int DEFAULT NULL,
  `minimo_aciertos` int DEFAULT NULL,
  `puntuacion_minima` decimal(65,30) DEFAULT NULL,
  `escala_puntuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `duracion_minutos` int DEFAULT NULL,
  `criterios_superacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `version_fuente` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `obligatoria` tinyint(1) DEFAULT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `titulo_id` bigint NOT NULL,
  `modulo_id` bigint DEFAULT NULL,
  `tipo_materia_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_titulos_examen_materias_titulo_id` (`titulo_id`),
  KEY `idx_titulos_examen_materias_modulo_id` (`modulo_id`),
  KEY `idx_titulos_examen_materias_tipo_materia_id` (`tipo_materia_id`),
  CONSTRAINT `chk_titulos_examen_materias_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_titulos_examen_materias_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_titulos_examen_materias_contexto_aplicacion` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_titulos_examen_materias_criterios_superacion` CHECK ((char_length(trim(`criterios_superacion`)) > 0)),
  CONSTRAINT `chk_titulos_examen_materias_duracion_minutos` CHECK ((`duracion_minutos` > 0)),
  CONSTRAINT `chk_titulos_examen_materias_escala` CHECK (((`puntuacion_minima` is null) or ((`escala_puntuacion` is not null) and (char_length(trim(`escala_puntuacion`)) > 0)))),
  CONSTRAINT `chk_titulos_examen_materias_maximo_fallos` CHECK ((`maximo_fallos` >= 0)),
  CONSTRAINT `chk_titulos_examen_materias_minimo_aciertos` CHECK ((`minimo_aciertos` >= 0)),
  CONSTRAINT `chk_titulos_examen_materias_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_titulos_examen_materias_numero_preguntas` CHECK ((`numero_preguntas` > 0)),
  CONSTRAINT `chk_titulos_examen_materias_obligatoria` CHECK ((`obligatoria` in (0,1))),
  CONSTRAINT `chk_titulos_examen_materias_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_examen_materias_normativas` (
  `materia_id` bigint NOT NULL,
  `normativa_id` bigint NOT NULL,
  PRIMARY KEY (`materia_id`,`normativa_id`),
  KEY `idx_titulos_examen_materias_normativas_materia_id` (`materia_id`),
  KEY `idx_titulos_examen_materias_normativas_normativa_id` (`normativa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_examen_modulos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `numero_preguntas` int DEFAULT NULL,
  `maximo_fallos` int DEFAULT NULL,
  `minimo_aciertos` int DEFAULT NULL,
  `puntuacion_minima` decimal(65,30) DEFAULT NULL,
  `escala_puntuacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `duracion_minutos` int DEFAULT NULL,
  `criterios_superacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `version_fuente` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `definido_por_materias` tinyint(1) DEFAULT NULL,
  `tiene_materias_independientes` tinyint(1) DEFAULT NULL,
  `condiciones_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `orden` int NOT NULL DEFAULT '0',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `titulo_id` bigint NOT NULL,
  `naturaleza_modulo_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_titulos_examen_modulos_titulo_id` (`titulo_id`),
  KEY `idx_titulos_examen_modulos_naturaleza_modulo_id` (`naturaleza_modulo_id`),
  CONSTRAINT `chk_titulos_examen_modulos_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_titulos_examen_modulos_codigo` CHECK ((char_length(trim(`codigo`)) > 0)),
  CONSTRAINT `chk_titulos_examen_modulos_contexto_aplicacion` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_titulos_examen_modulos_criterios_superacion` CHECK ((char_length(trim(`criterios_superacion`)) > 0)),
  CONSTRAINT `chk_titulos_examen_modulos_definido_por_materias` CHECK ((`definido_por_materias` in (0,1))),
  CONSTRAINT `chk_titulos_examen_modulos_duracion_minutos` CHECK ((`duracion_minutos` > 0)),
  CONSTRAINT `chk_titulos_examen_modulos_escala` CHECK (((`puntuacion_minima` is null) or ((`escala_puntuacion` is not null) and (char_length(trim(`escala_puntuacion`)) > 0)))),
  CONSTRAINT `chk_titulos_examen_modulos_maximo_fallos` CHECK ((`maximo_fallos` >= 0)),
  CONSTRAINT `chk_titulos_examen_modulos_minimo_aciertos` CHECK ((`minimo_aciertos` >= 0)),
  CONSTRAINT `chk_titulos_examen_modulos_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_titulos_examen_modulos_numero_preguntas` CHECK ((`numero_preguntas` > 0)),
  CONSTRAINT `chk_titulos_examen_modulos_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_titulos_examen_modulos_tiene_materias_independientes` CHECK ((`tiene_materias_independientes` in (0,1)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_examen_modulos_normativas` (
  `modulo_id` bigint NOT NULL,
  `normativa_id` bigint NOT NULL,
  PRIMARY KEY (`modulo_id`,`normativa_id`),
  KEY `idx_titulos_examen_modulos_normativas_modulo_id` (`modulo_id`),
  KEY `idx_titulos_examen_modulos_normativas_normativa_id` (`normativa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_normativas` (
  `titulo_id` bigint NOT NULL COMMENT 'Parte de PK compuesta y referencia a titulos.id',
  `normativa_id` bigint NOT NULL COMMENT 'Parte de PK compuesta y referencia a normativas.id',
  PRIMARY KEY (`titulo_id`,`normativa_id`),
  KEY `idx_titulos_normativas_normativa_id` (`normativa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_practicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `obligatoria` tinyint(1) DEFAULT NULL,
  `horas_requeridas` decimal(65,30) DEFAULT NULL,
  `condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_aplicacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `version_fuente` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `condiciones_reconocimiento` text COLLATE utf8mb4_es_0900_ai_ci,
  `equivalencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `requiere_buque` tinyint(1) DEFAULT NULL,
  `requiere_instructor` tinyint(1) DEFAULT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `titulo_id` bigint NOT NULL,
  `practica_id` bigint NOT NULL,
  `modalidad_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_titulos_practicas_titulo_id` (`titulo_id`),
  KEY `idx_titulos_practicas_practica_id` (`practica_id`),
  KEY `idx_titulos_practicas_modalidad_id` (`modalidad_id`),
  CONSTRAINT `chk_titulos_practicas_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_titulos_practicas_condiciones` CHECK ((char_length(trim(`condiciones`)) > 0)),
  CONSTRAINT `chk_titulos_practicas_contexto_aplicacion` CHECK ((char_length(trim(`contexto_aplicacion`)) > 0)),
  CONSTRAINT `chk_titulos_practicas_horas_requeridas` CHECK ((`horas_requeridas` > 0)),
  CONSTRAINT `chk_titulos_practicas_obligatoria` CHECK ((`obligatoria` in (0,1))),
  CONSTRAINT `chk_titulos_practicas_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_titulos_practicas_requiere_buque` CHECK ((`requiere_buque` in (0,1))),
  CONSTRAINT `chk_titulos_practicas_requiere_instructor` CHECK ((`requiere_instructor` in (0,1)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_practicas_normativas` (
  `titulo_practica_id` bigint NOT NULL,
  `normativa_id` bigint NOT NULL,
  PRIMARY KEY (`titulo_practica_id`,`normativa_id`),
  KEY `idx_titulos_practicas_normativas_normativa_id` (`normativa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `titulos_requisitos` (
  `titulo_id` bigint NOT NULL,
  `requisito_id` bigint NOT NULL,
  PRIMARY KEY (`titulo_id`,`requisito_id`),
  KEY `idx_titulos_requisitos_requisito_id` (`requisito_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `tramos_actas_practicas` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_tramo` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_desglose` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `contexto_prevision` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_realizacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `duracion_prevista_horas` decimal(65,30) DEFAULT NULL,
  `duracion_realizada_horas` decimal(65,30) DEFAULT NULL,
  `realizacion_completa` tinyint(1) DEFAULT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `acta_practica_id` bigint NOT NULL,
  `lugar_practica_id` bigint DEFAULT NULL,
  `naturaleza_tramo_id` bigint DEFAULT NULL,
  `modalidad_prevista_id` bigint DEFAULT NULL,
  `modalidad_efectiva_id` bigint DEFAULT NULL,
  `estado_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tap_acta_practica_id` (`acta_practica_id`),
  KEY `idx_tap_lugar_practica_id` (`lugar_practica_id`),
  KEY `idx_tap_naturaleza_tramo_id` (`naturaleza_tramo_id`),
  KEY `idx_tap_modalidad_prevista_id` (`modalidad_prevista_id`),
  KEY `idx_tap_modalidad_efectiva_id` (`modalidad_efectiva_id`),
  KEY `idx_tap_estado_id` (`estado_id`),
  CONSTRAINT `chk_tap_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_tap_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_tap_contexto_realizacion` CHECK ((((`duracion_realizada_horas` is null) and (`realizacion_completa` is null)) or ((`contexto_realizacion` is not null) and (char_length(trim(`contexto_realizacion`)) > 0)))),
  CONSTRAINT `chk_tap_contexto_tramo` CHECK ((char_length(trim(`contexto_tramo`)) > 0)),
  CONSTRAINT `chk_tap_duracion_prevista_horas` CHECK ((`duracion_prevista_horas` >= 0)),
  CONSTRAINT `chk_tap_duracion_realizada_horas` CHECK ((`duracion_realizada_horas` >= 0)),
  CONSTRAINT `chk_tap_fundamento_desglose` CHECK ((char_length(trim(`fundamento_desglose`)) > 0)),
  CONSTRAINT `chk_tap_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_tap_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_tap_realizacion_completa` CHECK ((`realizacion_completa` in (0,1))),
  CONSTRAINT `chk_tap_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_tap_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `usos_tipo` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `clave` varchar(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Clave estable del uso; no SQL ni código de Tipo',
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Denominación del contexto de clasificación',
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Qué se clasifica y distinción respecto de otros usos',
  `referencia_contrato` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Contrato registrado; texto no ejecutable',
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Obligaciones, cardinalidad y límites no eludibles',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad propia; no autorización ni baja automática',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Instante técnico de creación',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; no historial',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica; no se informa por desactivar',
  `politica_particularizacion_id` bigint DEFAULT NULL COMMENT 'Referencia a politicas_tipo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_usos_tipo_clave` (`clave`),
  KEY `idx_usos_tipo_politica_particularizacion_id` (`politica_particularizacion_id`),
  CONSTRAINT `chk_usos_tipo_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_usos_tipo_clave_no_vacio` CHECK ((char_length(trim(`clave`)) > 0)),
  CONSTRAINT `chk_usos_tipo_descripcion_no_vacio` CHECK ((char_length(trim(`descripcion`)) > 0)),
  CONSTRAINT `chk_usos_tipo_nombre_no_vacio` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_usos_tipo_referencia_condiciones_no_vacio` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_usos_tipo_referencia_contrato_no_vacio` CHECK ((char_length(trim(`referencia_contrato`)) > 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `usuarios` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Identificador de acceso único cuando informado; username o email exigibles conjuntamente',
  `email` varchar(320) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Identificador de acceso único cuando informado, distinto de correos de contacto',
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Hash adaptativo de credencial local, generado por mecanismo autorizado; sin contraseña en claro o cifrado reversible',
  `email_verificado_at` datetime(6) DEFAULT NULL COMMENT 'Verificación válida del email actual; ausente sin dirección/verificación, se invalida ante cambio de dirección',
  `es_sistema` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Identidad técnica expresamente constituida; no privilegio o exención de controles',
  `intentos_fallidos` int NOT NULL DEFAULT '0' COMMENT 'Contador no negativo según ventana/política, sin umbral universal supuesto',
  `ultimo_acceso_at` datetime(6) DEFAULT NULL COMMENT 'Último inicio de sesión satisfactorio; no fallo, consulta o mera actividad',
  `bloqueado_hasta` datetime(6) DEFAULT NULL COMMENT 'Límite técnico de bloqueo según política, no suspensión administrativa',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación sin contraseñas, tokens o secretos',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de cuenta; no autenticación/autorización',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de esta fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado',
  `persona_id` bigint DEFAULT NULL COMMENT 'Persona asociada opcional y única cuando informada; no herencia ni mismo id',
  `situacion_acceso_id` bigint DEFAULT NULL COMMENT 'Restricción administrativa adicional admitida, no duplicación de activo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh0_0` (`username`),
  UNIQUE KEY `uk_sh0_1` (`email`),
  UNIQUE KEY `uk_sh0_2` (`persona_id`),
  KEY `idx_sh0_situacion_acceso_id` (`situacion_acceso_id`),
  CONSTRAINT `chk_sh0_0` CHECK ((char_length(trim(`password_hash`)) > 0)),
  CONSTRAINT `chk_sh0_1` CHECK ((`es_sistema` in (0,1))),
  CONSTRAINT `chk_sh0_2` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_sh0_3` CHECK (((`username` is not null) or (`email` is not null))),
  CONSTRAINT `chk_sh0_4` CHECK (((`username` is null) or ((char_length(`username`) > 0) and (cast(`username` as char charset binary) = cast(trim(`username`) as char charset binary))))),
  CONSTRAINT `chk_sh0_5` CHECK (((`email` is null) or ((locate(_utf8mb4'@',`email`) > 1) and ((length(`email`) - length(replace(`email`,_utf8mb4'@',_utf8mb4''))) = 1) and (char_length(substring_index(`email`,_utf8mb4'@',-(1))) > 0) and (locate(_utf8mb4' ',`email`) = 0) and (locate(char(9),`email`) = 0) and (locate(char(10),`email`) = 0) and (locate(char(13),`email`) = 0) and (cast(substring_index(`email`,_utf8mb4'@',-(1)) as char charset binary) = cast(lower(substring_index(`email`,_utf8mb4'@',-(1))) as char charset binary))))),
  CONSTRAINT `chk_sh0_6` CHECK (((`email_verificado_at` is null) or (`email` is not null))),
  CONSTRAINT `chk_sh0_7` CHECK ((`intentos_fallidos` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `usuarios_rol` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable propia, sin reutilización',
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Antecedente/proceso/configuración utilizada cuando necesario, no origen reconstruido desde valores actuales',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Causa de constitución cuando exigible; actuaciones posteriores conservan fundamento propio',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria, no ámbito/vigencia/histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de asignación; no vigencia o autorización por sí sola',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de esta fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Baja lógica bajo actuación admitida, sin liberar identidad o autorizar borrado',
  `usuario_id` bigint NOT NULL COMMENT 'Sujeto real de la asignación',
  `rol_id` bigint NOT NULL COMMENT 'Definición real asignada',
  `asignado_por_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario asignador inicial; obligatorio para origen manual, sin cuenta ficticia',
  `origen_id` bigint NOT NULL COMMENT 'Tipo de origen admitido; sin default manual/automático supuesto',
  `tipo_ambito_id` bigint NOT NULL COMMENT 'Clase de ámbito explícita; sin general por defecto',
  `empresa_ambito_id` bigint DEFAULT NULL COMMENT 'Empresa objetivo sólo para clase Empresa',
  `centro_ambito_id` bigint DEFAULT NULL COMMENT 'Centro objetivo sólo para clase Centro',
  `acta_ambito_id` bigint DEFAULT NULL COMMENT 'Acta objetivo sólo para clase Acta',
  PRIMARY KEY (`id`),
  KEY `idx_sh2_usuario_id` (`usuario_id`),
  KEY `idx_sh2_rol_id` (`rol_id`),
  KEY `idx_sh2_asignado_por_usuario_id` (`asignado_por_usuario_id`),
  KEY `idx_sh2_origen_id` (`origen_id`),
  KEY `idx_sh2_tipo_ambito_id` (`tipo_ambito_id`),
  KEY `idx_sh2_empresa_ambito_id` (`empresa_ambito_id`),
  KEY `idx_sh2_centro_ambito_id` (`centro_ambito_id`),
  KEY `idx_sh2_acta_ambito_id` (`acta_ambito_id`),
  CONSTRAINT `chk_sh2_0` CHECK ((`activo` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `valores_aplicacion_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable del episodio o componente auxiliar',
  `aplicacion_id` bigint NOT NULL COMMENT 'Cabecera única de aplicación a la que pertenece',
  `revision_parametro_id` bigint NOT NULL COMMENT 'Definición revisada realmente consultada para resolver este ajuste',
  `valor_revision_id` bigint DEFAULT NULL COMMENT 'Componente inmutable elegido; obligatorio para origen general/especifico y ausente para ausencia_admitida',
  `origen_valor` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'general, especifico o ausencia_admitida según contrato cerrado de persistencia del §7.7',
  `fundamento_resolucion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Motivo suficiente de origen/ausencia y condiciones de admisibilidad, sin código ejecutable',
  `referencia_contexto_valor` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Contenido/versión recuperable del contexto adicional de interpretación; exigible cuando sea necesario, especialmente en referencias tipadas',
  PRIMARY KEY (`id`),
  KEY `idx_cfg7_aplicacion_id` (`aplicacion_id`),
  KEY `idx_cfg7_revision_parametro_id` (`revision_parametro_id`),
  KEY `idx_cfg7_valor_revision_id` (`valor_revision_id`),
  CONSTRAINT `chk_cfg7_0` CHECK ((char_length(trim(`fundamento_resolucion`)) > 0)),
  CONSTRAINT `chk_cfg7_1` CHECK ((`origen_valor` in (_utf8mb4'general',_utf8mb4'especifico',_utf8mb4'ausencia_admitida')))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `valores_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable, sin reutilización',
  `valor_texto` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Representación de texto; blanco sólo si lo permite el contrato de la clave',
  `valor_booleano` tinyint(1) DEFAULT NULL COMMENT 'Representación booleana; false es contenido presente',
  `valor_entero` bigint DEFAULT NULL COMMENT 'Representación entera; cero es contenido presente',
  `valor_decimal` decimal(65,30) DEFAULT NULL COMMENT 'Representación decimal exacta; cero presente; escala/capacidad física pendientes',
  `valor_fecha` date DEFAULT NULL COMMENT 'Opción de calendario sin hora; no registro de hecho funcional Fecha',
  `valor_instante` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Opción con fecha/hora, zona y precisión interpretables; no timestamp técnico',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación complementaria; no sustituye contenido tipado o histórico',
  `activo` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Disponibilidad de esta fila; sin cascada ni permisos implícitos',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Creación técnica de la fila',
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6) COMMENT 'Última modificación técnica; coincide con created_at al crear',
  `deleted_at` datetime(6) DEFAULT NULL COMMENT 'Eliminación lógica bajo actuación admitida; conserva identidad y referencias',
  `configuracion_id` bigint NOT NULL COMMENT 'Perfil propietario único de la ficha',
  `parametro_id` bigint NOT NULL COMMENT 'Definición única que interpreta su contenido',
  `valor_rol_id` bigint DEFAULT NULL COMMENT 'Referencia tipada a Rol cuando el parámetro la admite; no asigna Roles',
  `valor_centro_id` bigint DEFAULT NULL COMMENT 'Referencia tipada a Centro propuesto, no participación efectiva',
  `valor_instructor_id` bigint DEFAULT NULL COMMENT 'Referencia tipada a Instructor propuesto, no asignación efectiva',
  `valor_tipo_id` bigint DEFAULT NULL COMMENT 'Referencia tipada a valor Tipo admisible según anclaje/contexto efectivos',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg2_0` (`configuracion_id`,`parametro_id`),
  KEY `idx_cfg2_parametro_id` (`parametro_id`),
  KEY `idx_cfg2_valor_rol_id` (`valor_rol_id`),
  KEY `idx_cfg2_valor_centro_id` (`valor_centro_id`),
  KEY `idx_cfg2_valor_instructor_id` (`valor_instructor_id`),
  KEY `idx_cfg2_valor_tipo_id` (`valor_tipo_id`),
  CONSTRAINT `chk_cfg2_0` CHECK ((`valor_booleano` in (0,1))),
  CONSTRAINT `chk_cfg2_1` CHECK ((`activo` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `valores_revision_configuracion` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'PK estable de la revisión o componente; no identidad nueva de dominio',
  `revision_configuracion_id` bigint NOT NULL COMMENT 'Revisión completa del perfil a la que pertenece este componente',
  `valor_configuracion_id` bigint NOT NULL COMMENT 'Ficha de valor propia y estable cuyo estado se captura',
  `revision_parametro_id` bigint NOT NULL COMMENT 'Definición revisada que interpreta el contenido de este componente',
  `valor_texto` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Texto conservado, incluido blanco sólo si contrato lo permite',
  `valor_booleano` tinyint(1) DEFAULT NULL COMMENT 'Booleano conservado; false presente',
  `valor_entero` bigint DEFAULT NULL COMMENT 'Entero conservado; cero presente',
  `valor_decimal` decimal(65,30) DEFAULT NULL COMMENT 'Decimal exacto conservado; cero presente',
  `valor_fecha` date DEFAULT NULL COMMENT 'Opción de fecha conservada',
  `valor_instante` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Opción de instante conservada con zona/precisión interpretables',
  `valor_rol_id` bigint DEFAULT NULL COMMENT 'Referencia tipada conservada a Rol; su existencia actual no basta para reconstruir semántica/aptitud anterior',
  `valor_centro_id` bigint DEFAULT NULL COMMENT 'Referencia tipada conservada a Centro; su existencia actual no basta para reconstruir semántica/aptitud anterior',
  `valor_instructor_id` bigint DEFAULT NULL COMMENT 'Referencia tipada conservada a Instructor; su existencia actual no basta para reconstruir semántica/aptitud anterior',
  `valor_tipo_id` bigint DEFAULT NULL COMMENT 'Referencia tipada conservada a Tipo; su existencia actual no basta para reconstruir semántica/aptitud anterior',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación del valor conservada',
  `activo_origen` tinyint(1) NOT NULL COMMENT 'Disponibilidad de la ficha en el estado capturado',
  `deleted_at_origen` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada; no eliminación de este componente histórico',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cfg5_0` (`revision_configuracion_id`,`valor_configuracion_id`),
  KEY `idx_cfg5_valor_configuracion_id` (`valor_configuracion_id`),
  KEY `idx_cfg5_revision_parametro_id` (`revision_parametro_id`),
  KEY `idx_cfg5_valor_rol_id` (`valor_rol_id`),
  KEY `idx_cfg5_valor_centro_id` (`valor_centro_id`),
  KEY `idx_cfg5_valor_instructor_id` (`valor_instructor_id`),
  KEY `idx_cfg5_valor_tipo_id` (`valor_tipo_id`),
  CONSTRAINT `chk_cfg5_0` CHECK ((`valor_booleano` in (0,1))),
  CONSTRAINT `chk_cfg5_1` CHECK ((`activo_origen` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `vehiculos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `codigo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `matricula` varchar(100) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `referencia_identidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `marca` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `modelo` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `descripcion` text COLLATE utf8mb4_es_0900_ai_ci,
  `masa_propia_referencia_kg` decimal(65,30) DEFAULT NULL,
  `masa_maxima_declarada_kg` decimal(65,30) DEFAULT NULL,
  `masa_maxima_conjunto_declarada_kg` decimal(65,30) DEFAULT NULL,
  `masa_remolcable_con_freno_kg` decimal(65,30) DEFAULT NULL,
  `masa_remolcable_sin_freno_kg` decimal(65,30) DEFAULT NULL,
  `longitud_referencia_m` decimal(65,30) DEFAULT NULL,
  `anchura_referencia_m` decimal(65,30) DEFAULT NULL,
  `altura_referencia_m` decimal(65,30) DEFAULT NULL,
  `capacidad_personas` int DEFAULT NULL,
  `referencia_acoplamiento` text COLLATE utf8mb4_es_0900_ai_ci,
  `contexto_caracteristicas` text COLLATE utf8mb4_es_0900_ai_ci,
  `condiciones_compatibilidad` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_condiciones` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contexto_recurso` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci,
  `incidencias` text COLLATE utf8mb4_es_0900_ai_ci,
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `deleted_at` datetime(6) DEFAULT NULL,
  `tipo_vehiculo_id` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vh_tipo_vehiculo_id` (`tipo_vehiculo_id`),
  CONSTRAINT `chk_vh_activo` CHECK ((`activo` in (0,1))),
  CONSTRAINT `chk_vh_altura_referencia_m` CHECK ((`altura_referencia_m` > 0)),
  CONSTRAINT `chk_vh_anchura_referencia_m` CHECK ((`anchura_referencia_m` > 0)),
  CONSTRAINT `chk_vh_capacidad_personas` CHECK ((`capacidad_personas` >= 0)),
  CONSTRAINT `chk_vh_codigo` CHECK (((`codigo` is null) or ((char_length(trim(`codigo`)) > 0) and (char_length(`codigo`) = char_length(trim(`codigo`)))))),
  CONSTRAINT `chk_vh_condiciones_compatibilidad` CHECK ((char_length(trim(`condiciones_compatibilidad`)) > 0)),
  CONSTRAINT `chk_vh_contexto_recurso` CHECK ((char_length(trim(`contexto_recurso`)) > 0)),
  CONSTRAINT `chk_vh_fundamento_registro` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_vh_longitud_referencia_m` CHECK ((`longitud_referencia_m` > 0)),
  CONSTRAINT `chk_vh_masa_maxima_conjunto_declarada_kg` CHECK ((`masa_maxima_conjunto_declarada_kg` >= 0)),
  CONSTRAINT `chk_vh_masa_maxima_declarada_kg` CHECK ((`masa_maxima_declarada_kg` >= 0)),
  CONSTRAINT `chk_vh_masa_propia_referencia_kg` CHECK ((`masa_propia_referencia_kg` >= 0)),
  CONSTRAINT `chk_vh_masa_remolcable_con_freno_kg` CHECK ((`masa_remolcable_con_freno_kg` >= 0)),
  CONSTRAINT `chk_vh_masa_remolcable_sin_freno_kg` CHECK ((`masa_remolcable_sin_freno_kg` >= 0)),
  CONSTRAINT `chk_vh_nombre` CHECK ((char_length(trim(`nombre`)) > 0)),
  CONSTRAINT `chk_vh_referencia_condiciones` CHECK ((char_length(trim(`referencia_condiciones`)) > 0)),
  CONSTRAINT `chk_vh_referencia_fuente` CHECK ((char_length(trim(`referencia_fuente`)) > 0)),
  CONSTRAINT `chk_vh_referencia_identidad` CHECK ((char_length(trim(`referencia_identidad`)) > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `versiones_direcciones` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad de la versión auxiliar, no un nuevo medio o vínculo',
  `registro_id` bigint NOT NULL COMMENT 'Identidad del medio o vínculo en la tabla específica de este mecanismo',
  `numero_version` int NOT NULL COMMENT 'Ordinal positivo único por registro, no reutilizable',
  `version_anterior_id` bigint DEFAULT NULL COMMENT 'Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada',
  `actor_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia estable del episodio, no nombre genérico o timestamp',
  `origen_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Procedimiento conocido; no expresión ejecutable o permiso libre',
  `referencia_origen_actuacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Fuente o antecedente utilizado cuando sea pertinente',
  `fundamento_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la captura o modificación',
  `contenido_contexto_id` bigint NOT NULL COMMENT 'Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Marca técnica de conservación; no fecha efectiva ni periodo laboral',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Estado capturado: Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `via` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Estado capturado: Vía conocida, contenido sustantivo cuando se utiliza',
  `numero` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Estado capturado: Número alfanumérico cuando proceda; conserva ceros y letras',
  `bloque` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Estado capturado: Bloque conocido',
  `portal` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Estado capturado: Portal conocido',
  `piso` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Estado capturado: Piso conocido',
  `puerta` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Estado capturado: Puerta conocida',
  `codigo_postal` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Estado capturado: Texto postal con ceros/letras según país; no entero o verificación por presencia',
  `localidad` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Estado capturado: Localidad/población informada, sin equivalencia automática a municipio',
  `provincia` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Estado capturado: Provincia o unidad pertinente conocida',
  `pais` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL COMMENT 'Estado capturado: País conocido, no deducido de Empresa/Usuario',
  `referencia_localizacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Referencia sustantiva alternativa/complementaria de localización',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Anotación complementaria, no dato estructural o destino alternativo',
  `activo_registro` tinyint(1) NOT NULL COMMENT 'Disponibilidad capturada; no activo editable de la versión',
  `deleted_at_registro` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada del registro; no eliminación de la versión',
  `tipo_direccion_id` bigint NOT NULL COMMENT 'Estado capturado: Función principal del dato de dirección según uso',
  `tipo_via_id` bigint DEFAULT NULL COMMENT 'Estado capturado: Clasificación de vía cuando proceda; distinta de función principal',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh6_0` (`registro_id`,`numero_version`),
  UNIQUE KEY `uk_sh6_1` (`registro_id`,`referencia_actuacion`),
  UNIQUE KEY `uk_sh6_2` (`version_anterior_id`),
  KEY `idxp_sh6_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_sh6_actor_usuario_id` (`actor_usuario_id`),
  KEY `idx_sh6_contenido_contexto_id` (`contenido_contexto_id`),
  KEY `idx_sh6_tipo_direccion_id` (`tipo_direccion_id`),
  KEY `idx_sh6_tipo_via_id` (`tipo_via_id`),
  CONSTRAINT `chk_sh6_0` CHECK ((`numero_version` > 0)),
  CONSTRAINT `chk_sh6_1` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_sh6_2` CHECK ((char_length(trim(`origen_actuacion`)) > 0)),
  CONSTRAINT `chk_sh6_3` CHECK ((char_length(trim(`fundamento_actuacion`)) > 0)),
  CONSTRAINT `chk_sh6_4` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_sh6_5` CHECK ((`activo_registro` in (0,1))),
  CONSTRAINT `chk_sh6_6` CHECK (((coalesce(char_length(trim(`via`)),0) > 0) or (coalesce(char_length(trim(`referencia_localizacion`)),0) > 0))),
  CONSTRAINT `chk_sh6_7` CHECK ((`entidad_type` in (_utf8mb4'persona',_utf8mb4'empresa',_utf8mb4'centro')))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `versiones_emails` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad de la versión auxiliar, no un nuevo medio o vínculo',
  `registro_id` bigint NOT NULL COMMENT 'Identidad del medio o vínculo en la tabla específica de este mecanismo',
  `numero_version` int NOT NULL COMMENT 'Ordinal positivo único por registro, no reutilizable',
  `version_anterior_id` bigint DEFAULT NULL COMMENT 'Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada',
  `actor_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia estable del episodio, no nombre genérico o timestamp',
  `origen_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Procedimiento conocido; no expresión ejecutable o permiso libre',
  `referencia_origen_actuacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Fuente o antecedente utilizado cuando sea pertinente',
  `fundamento_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la captura o modificación',
  `contenido_contexto_id` bigint NOT NULL COMMENT 'Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Marca técnica de conservación; no fecha efectiva ni periodo laboral',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Estado capturado: Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `email` varchar(320) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Estado capturado: Dirección de contacto no blanca, validada según política; distinta de identificador Usuario.email',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Anotación complementaria, no dato estructural o destino alternativo',
  `activo_registro` tinyint(1) NOT NULL COMMENT 'Disponibilidad capturada; no activo editable de la versión',
  `deleted_at_registro` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada del registro; no eliminación de la versión',
  `tipo_email_id` bigint NOT NULL COMMENT 'Estado capturado: Única función principal admitida del medio',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh7_0` (`registro_id`,`numero_version`),
  UNIQUE KEY `uk_sh7_1` (`registro_id`,`referencia_actuacion`),
  UNIQUE KEY `uk_sh7_2` (`version_anterior_id`),
  KEY `idxp_sh7_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_sh7_actor_usuario_id` (`actor_usuario_id`),
  KEY `idx_sh7_contenido_contexto_id` (`contenido_contexto_id`),
  KEY `idx_sh7_tipo_email_id` (`tipo_email_id`),
  CONSTRAINT `chk_sh7_0` CHECK ((`numero_version` > 0)),
  CONSTRAINT `chk_sh7_1` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_sh7_2` CHECK ((char_length(trim(`origen_actuacion`)) > 0)),
  CONSTRAINT `chk_sh7_3` CHECK ((char_length(trim(`fundamento_actuacion`)) > 0)),
  CONSTRAINT `chk_sh7_4` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_sh7_5` CHECK ((char_length(trim(`email`)) > 0)),
  CONSTRAINT `chk_sh7_6` CHECK ((`activo_registro` in (0,1))),
  CONSTRAINT `chk_sh7_7` CHECK ((`entidad_type` in (_utf8mb4'persona',_utf8mb4'empresa',_utf8mb4'centro')))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `versiones_permisos_rol` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable de versión auxiliar, no nueva asignación',
  `asignacion_id` bigint NOT NULL COMMENT 'Asignación actual cuya identidad e historia se conservan',
  `numero_version` int NOT NULL COMMENT 'Ordinal positivo único por asignación',
  `version_anterior_id` bigint DEFAULT NULL COMMENT 'Versión inmediatamente anterior de la misma asignación; ausente en primera conservada',
  `actor_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario real de esta actuación cuando exista; exigible para manual, no asignador inicial sobrescrito',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Episodio estable cuya conservación se comprueba, no nombre genérico o timestamp',
  `origen_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Procedimiento/origen conocido de este episodio; no permiso o expresión ejecutable libre',
  `referencia_origen_actuacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Antecedente/configuración/fuente utilizada por este episodio cuando sea exigible',
  `fundamento_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la actuación conservada',
  `contenido_contexto_id` bigint NOT NULL COMMENT 'Contenido inmutable con condiciones/interpretación/versiones pertinentes del episodio',
  `fecha_actuacion_id` bigint NOT NULL COMMENT 'Fecha funcional del episodio, propiedad de la asignación real',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Registro técnico de la versión, no Fecha efectiva o prueba de vigencia',
  `rol_id` bigint NOT NULL COMMENT 'Sujeto conservado del estado capturado',
  `permiso_id` bigint NOT NULL COMMENT 'Definición asignada conservada',
  `asignado_por_usuario_id` bigint DEFAULT NULL COMMENT 'Asignador inicial conservado, independiente del actor del episodio',
  `origen_id` bigint NOT NULL COMMENT 'Origen de constitución conservado, distinto del origen de esta actuación',
  `tipo_ambito_id` bigint NOT NULL COMMENT 'Clase de ámbito conservada y semántica recuperable',
  `empresa_ambito_id` bigint DEFAULT NULL COMMENT 'Destino Empresa sólo bajo clase compatible',
  `centro_ambito_id` bigint DEFAULT NULL COMMENT 'Destino Centro sólo bajo clase compatible',
  `acta_ambito_id` bigint DEFAULT NULL COMMENT 'Destino Acta sólo bajo clase compatible',
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Referencia de origen de constitución conservada',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Fundamento inicial conservado cuando exista',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación del estado capturado',
  `activo_asignacion` tinyint(1) NOT NULL COMMENT 'Disponibilidad de la asignación capturada; no activo editable de esta versión',
  `deleted_at_asignacion` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada cuando exista; no retirada del histórico',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh5_0` (`asignacion_id`,`numero_version`),
  UNIQUE KEY `uk_sh5_1` (`asignacion_id`,`referencia_actuacion`),
  UNIQUE KEY `uk_sh5_2` (`version_anterior_id`),
  KEY `idx_sh5_actor_usuario_id` (`actor_usuario_id`),
  KEY `idx_sh5_contenido_contexto_id` (`contenido_contexto_id`),
  KEY `idx_sh5_fecha_actuacion_id` (`fecha_actuacion_id`),
  KEY `idx_sh5_rol_id` (`rol_id`),
  KEY `idx_sh5_permiso_id` (`permiso_id`),
  KEY `idx_sh5_asignado_por_usuario_id` (`asignado_por_usuario_id`),
  KEY `idx_sh5_origen_id` (`origen_id`),
  KEY `idx_sh5_tipo_ambito_id` (`tipo_ambito_id`),
  KEY `idx_sh5_empresa_ambito_id` (`empresa_ambito_id`),
  KEY `idx_sh5_centro_ambito_id` (`centro_ambito_id`),
  KEY `idx_sh5_acta_ambito_id` (`acta_ambito_id`),
  CONSTRAINT `chk_sh5_0` CHECK ((`numero_version` > 0)),
  CONSTRAINT `chk_sh5_1` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_sh5_2` CHECK ((char_length(trim(`origen_actuacion`)) > 0)),
  CONSTRAINT `chk_sh5_3` CHECK ((char_length(trim(`fundamento_actuacion`)) > 0)),
  CONSTRAINT `chk_sh5_4` CHECK ((`activo_asignacion` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `versiones_personas_contacto` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad de la versión auxiliar, no un nuevo medio o vínculo',
  `registro_id` bigint NOT NULL COMMENT 'Identidad del medio o vínculo en la tabla específica de este mecanismo',
  `numero_version` int NOT NULL COMMENT 'Ordinal positivo único por registro, no reutilizable',
  `version_anterior_id` bigint DEFAULT NULL COMMENT 'Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada',
  `actor_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia estable del episodio, no nombre genérico o timestamp',
  `origen_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Procedimiento conocido; no expresión ejecutable o permiso libre',
  `referencia_origen_actuacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Fuente o antecedente utilizado cuando sea pertinente',
  `fundamento_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la captura o modificación',
  `contenido_contexto_id` bigint NOT NULL COMMENT 'Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Marca técnica de conservación; no fecha efectiva ni periodo laboral',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Estado capturado: Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `contexto_contacto` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Estado capturado: Objeto y límites informados del vínculo, no cargo libre o permiso de comunicar',
  `referencia_fuente` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Procedencia recuperable conocida; no evidencia ficticia para rellenar',
  `responsabilidad` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Precisiones conocidas de atención/responsabilidad sin representación legal o relación laboral implícitas',
  `fundamento_registro` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Estado capturado: Fundamento suficiente para conservar el vínculo',
  `limites_conservacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Límites pertinentes, sin periodo laboral o retención universal impuestos',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Anotación complementaria, no dato estructural o destino alternativo',
  `activo_registro` tinyint(1) NOT NULL COMMENT 'Disponibilidad capturada; no activo editable de la versión',
  `deleted_at_registro` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada del registro; no eliminación de la versión',
  `persona_id` bigint NOT NULL COMMENT 'Estado capturado: Persona única del vínculo, cuyos medios se consultan sin copiar',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh9_0` (`registro_id`,`numero_version`),
  UNIQUE KEY `uk_sh9_1` (`registro_id`,`referencia_actuacion`),
  UNIQUE KEY `uk_sh9_2` (`version_anterior_id`),
  KEY `idxp_sh9_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_sh9_actor_usuario_id` (`actor_usuario_id`),
  KEY `idx_sh9_contenido_contexto_id` (`contenido_contexto_id`),
  KEY `idx_sh9_persona_id` (`persona_id`),
  CONSTRAINT `chk_sh9_0` CHECK ((`numero_version` > 0)),
  CONSTRAINT `chk_sh9_1` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_sh9_2` CHECK ((char_length(trim(`origen_actuacion`)) > 0)),
  CONSTRAINT `chk_sh9_3` CHECK ((char_length(trim(`fundamento_actuacion`)) > 0)),
  CONSTRAINT `chk_sh9_4` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_sh9_5` CHECK ((char_length(trim(`contexto_contacto`)) > 0)),
  CONSTRAINT `chk_sh9_6` CHECK ((char_length(trim(`fundamento_registro`)) > 0)),
  CONSTRAINT `chk_sh9_7` CHECK ((`activo_registro` in (0,1))),
  CONSTRAINT `chk_sh9_8` CHECK ((`entidad_type` in (_utf8mb4'empresa',_utf8mb4'centro')))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `versiones_telefonos` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad de la versión auxiliar, no un nuevo medio o vínculo',
  `registro_id` bigint NOT NULL COMMENT 'Identidad del medio o vínculo en la tabla específica de este mecanismo',
  `numero_version` int NOT NULL COMMENT 'Ordinal positivo único por registro, no reutilizable',
  `version_anterior_id` bigint DEFAULT NULL COMMENT 'Antecedente inmediatamente anterior del mismo registro; ausente en primera conservada',
  `actor_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario real de esta actuación cuando exista; exigible en modificación manual autorizada',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Referencia estable del episodio, no nombre genérico o timestamp',
  `origen_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Procedimiento conocido; no expresión ejecutable o permiso libre',
  `referencia_origen_actuacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Fuente o antecedente utilizado cuando sea pertinente',
  `fundamento_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la captura o modificación',
  `contenido_contexto_id` bigint NOT NULL COMMENT 'Contenido inmutable contacto.contexto_version, con límites, clasificación y condiciones pertinentes',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Marca técnica de conservación; no fecha efectiva ni periodo laboral',
  `entidad_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Estado capturado: Discriminador estable del único elemento asociado admitido',
  `entidad_id` bigint NOT NULL COMMENT 'Estado capturado: Identidad real interpretada junto con entidad_type; no FK convencional multitabla',
  `numero` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Estado capturado: Número no blanco conservando prefijo y ceros; no entero',
  `extension` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin DEFAULT NULL COMMENT 'Estado capturado: Extensión cuando exista; no se borra por normalización del número',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Estado capturado: Anotación complementaria, no dato estructural o destino alternativo',
  `activo_registro` tinyint(1) NOT NULL COMMENT 'Disponibilidad capturada; no activo editable de la versión',
  `deleted_at_registro` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada del registro; no eliminación de la versión',
  `tipo_telefono_id` bigint NOT NULL COMMENT 'Estado capturado: Única función principal admitida del medio',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh8_0` (`registro_id`,`numero_version`),
  UNIQUE KEY `uk_sh8_1` (`registro_id`,`referencia_actuacion`),
  UNIQUE KEY `uk_sh8_2` (`version_anterior_id`),
  KEY `idxp_sh8_entidad` (`entidad_type`,`entidad_id`),
  KEY `idx_sh8_actor_usuario_id` (`actor_usuario_id`),
  KEY `idx_sh8_contenido_contexto_id` (`contenido_contexto_id`),
  KEY `idx_sh8_tipo_telefono_id` (`tipo_telefono_id`),
  CONSTRAINT `chk_sh8_0` CHECK ((`numero_version` > 0)),
  CONSTRAINT `chk_sh8_1` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_sh8_2` CHECK ((char_length(trim(`origen_actuacion`)) > 0)),
  CONSTRAINT `chk_sh8_3` CHECK ((char_length(trim(`fundamento_actuacion`)) > 0)),
  CONSTRAINT `chk_sh8_4` CHECK ((char_length(trim(`entidad_type`)) > 0)),
  CONSTRAINT `chk_sh8_5` CHECK ((char_length(trim(`numero`)) > 0)),
  CONSTRAINT `chk_sh8_6` CHECK ((`activo_registro` in (0,1))),
  CONSTRAINT `chk_sh8_7` CHECK ((`entidad_type` in (_utf8mb4'persona',_utf8mb4'empresa',_utf8mb4'centro')))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

CREATE TABLE `versiones_usuarios_rol` (
  `id` bigint NOT NULL AUTO_INCREMENT COMMENT 'Identidad estable de versión auxiliar, no nueva asignación',
  `asignacion_id` bigint NOT NULL COMMENT 'Asignación actual cuya identidad e historia se conservan',
  `numero_version` int NOT NULL COMMENT 'Ordinal positivo único por asignación',
  `version_anterior_id` bigint DEFAULT NULL COMMENT 'Versión inmediatamente anterior de la misma asignación; ausente en primera conservada',
  `actor_usuario_id` bigint DEFAULT NULL COMMENT 'Usuario real de esta actuación cuando exista; exigible para manual, no asignador inicial sobrescrito',
  `referencia_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Episodio estable cuya conservación se comprueba, no nombre genérico o timestamp',
  `origen_actuacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL COMMENT 'Procedimiento/origen conocido de este episodio; no permiso o expresión ejecutable libre',
  `referencia_origen_actuacion` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Antecedente/configuración/fuente utilizada por este episodio cuando sea exigible',
  `fundamento_actuacion` text COLLATE utf8mb4_es_0900_ai_ci NOT NULL COMMENT 'Fundamento suficiente de la actuación conservada',
  `contenido_contexto_id` bigint NOT NULL COMMENT 'Contenido inmutable con condiciones/interpretación/versiones pertinentes del episodio',
  `fecha_actuacion_id` bigint NOT NULL COMMENT 'Fecha funcional del episodio, propiedad de la asignación real',
  `registrado_at` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) COMMENT 'Registro técnico de la versión, no Fecha efectiva o prueba de vigencia',
  `usuario_id` bigint NOT NULL COMMENT 'Sujeto conservado del estado capturado',
  `rol_id` bigint NOT NULL COMMENT 'Definición asignada conservada',
  `asignado_por_usuario_id` bigint DEFAULT NULL COMMENT 'Asignador inicial conservado, independiente del actor del episodio',
  `origen_id` bigint NOT NULL COMMENT 'Origen de constitución conservado, distinto del origen de esta actuación',
  `tipo_ambito_id` bigint NOT NULL COMMENT 'Clase de ámbito conservada y semántica recuperable',
  `empresa_ambito_id` bigint DEFAULT NULL COMMENT 'Destino Empresa sólo bajo clase compatible',
  `centro_ambito_id` bigint DEFAULT NULL COMMENT 'Destino Centro sólo bajo clase compatible',
  `acta_ambito_id` bigint DEFAULT NULL COMMENT 'Destino Acta sólo bajo clase compatible',
  `referencia_origen` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Referencia de origen de constitución conservada',
  `fundamento` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Fundamento inicial conservado cuando exista',
  `observaciones` text COLLATE utf8mb4_es_0900_ai_ci COMMENT 'Anotación del estado capturado',
  `activo_asignacion` tinyint(1) NOT NULL COMMENT 'Disponibilidad de la asignación capturada; no activo editable de esta versión',
  `deleted_at_asignacion` datetime(6) DEFAULT NULL COMMENT 'Baja lógica capturada cuando exista; no retirada del histórico',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sh4_0` (`asignacion_id`,`numero_version`),
  UNIQUE KEY `uk_sh4_1` (`asignacion_id`,`referencia_actuacion`),
  UNIQUE KEY `uk_sh4_2` (`version_anterior_id`),
  KEY `idx_sh4_actor_usuario_id` (`actor_usuario_id`),
  KEY `idx_sh4_contenido_contexto_id` (`contenido_contexto_id`),
  KEY `idx_sh4_fecha_actuacion_id` (`fecha_actuacion_id`),
  KEY `idx_sh4_usuario_id` (`usuario_id`),
  KEY `idx_sh4_rol_id` (`rol_id`),
  KEY `idx_sh4_asignado_por_usuario_id` (`asignado_por_usuario_id`),
  KEY `idx_sh4_origen_id` (`origen_id`),
  KEY `idx_sh4_tipo_ambito_id` (`tipo_ambito_id`),
  KEY `idx_sh4_empresa_ambito_id` (`empresa_ambito_id`),
  KEY `idx_sh4_centro_ambito_id` (`centro_ambito_id`),
  KEY `idx_sh4_acta_ambito_id` (`acta_ambito_id`),
  CONSTRAINT `chk_sh4_0` CHECK ((`numero_version` > 0)),
  CONSTRAINT `chk_sh4_1` CHECK ((char_length(trim(`referencia_actuacion`)) > 0)),
  CONSTRAINT `chk_sh4_2` CHECK ((char_length(trim(`origen_actuacion`)) > 0)),
  CONSTRAINT `chk_sh4_3` CHECK ((char_length(trim(`fundamento_actuacion`)) > 0)),
  CONSTRAINT `chk_sh4_4` CHECK ((`activo_asignacion` in (0,1)))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- B. Relaciones (todas las tablas ya existen)

ALTER TABLE `acreditaciones` ADD CONSTRAINT `fk_acreditaciones_resultado_acreditacion` FOREIGN KEY (`resultado_acreditacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `acreditaciones_evidencias` ADD CONSTRAINT `fk_acreditaciones_evidencias_acreditacion` FOREIGN KEY (`acreditacion_id`) REFERENCES `acreditaciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `acreditaciones_evidencias` ADD CONSTRAINT `fk_acreditaciones_evidencias_funcion_evidencia` FOREIGN KEY (`funcion_evidencia_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas` ADD CONSTRAINT `fk_actas_convocatoria_prevista` FOREIGN KEY (`convocatoria_prevista_id`) REFERENCES `titulos_convocatorias_examen` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas` ADD CONSTRAINT `fk_actas_empresa` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas` ADD CONSTRAINT `fk_actas_estado_acta` FOREIGN KEY (`estado_acta_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas` ADD CONSTRAINT `fk_actas_lugar_examen_previsto` FOREIGN KEY (`lugar_examen_previsto_id`) REFERENCES `lugares_examen` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas` ADD CONSTRAINT `fk_actas_plantilla_origen` FOREIGN KEY (`plantilla_origen_id`) REFERENCES `plantillas_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas` ADD CONSTRAINT `fk_actas_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_buques` ADD CONSTRAINT `fk_abq_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_buques` ADD CONSTRAINT `fk_abq_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_buques` ADD CONSTRAINT `fk_abq_estado_asignacion` FOREIGN KEY (`estado_asignacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_buques` ADD CONSTRAINT `fk_abq_uso_previsto` FOREIGN KEY (`uso_previsto_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_instructores` ADD CONSTRAINT `fk_ai_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_instructores` ADD CONSTRAINT `fk_ai_funcion` FOREIGN KEY (`funcion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_instructores` ADD CONSTRAINT `fk_ai_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_normativas` ADD CONSTRAINT `fk_actas_normativas_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_normativas` ADD CONSTRAINT `fk_actas_normativas_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas` ADD CONSTRAINT `fk_ap_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas` ADD CONSTRAINT `fk_ap_estado_realizacion` FOREIGN KEY (`estado_realizacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas` ADD CONSTRAINT `fk_ap_lugar_practica` FOREIGN KEY (`lugar_practica_id`) REFERENCES `lugares_practica` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas` ADD CONSTRAINT `fk_ap_modalidad_efectiva` FOREIGN KEY (`modalidad_efectiva_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas` ADD CONSTRAINT `fk_ap_modalidad_prevista` FOREIGN KEY (`modalidad_prevista_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas` ADD CONSTRAINT `fk_ap_practica` FOREIGN KEY (`practica_id`) REFERENCES `practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas` ADD CONSTRAINT `fk_ap_realizacion_combinada` FOREIGN KEY (`realizacion_combinada_id`) REFERENCES `realizaciones_practicas_combinadas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas_contenidos` ADD CONSTRAINT `fk_apc_acta_practica` FOREIGN KEY (`acta_practica_id`) REFERENCES `actas_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas_contenidos` ADD CONSTRAINT `fk_apc_contenido_practica` FOREIGN KEY (`contenido_practica_id`) REFERENCES `contenidos_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas_instructores` ADD CONSTRAINT `fk_api_acta_practica` FOREIGN KEY (`acta_practica_id`) REFERENCES `actas_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas_instructores` ADD CONSTRAINT `fk_api_funcion_docente` FOREIGN KEY (`funcion_docente_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actas_practicas_instructores` ADD CONSTRAINT `fk_api_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas` ADD CONSTRAINT `fk_act_teo_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas` ADD CONSTRAINT `fk_act_teo_estado_actividad` FOREIGN KEY (`estado_actividad_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas` ADD CONSTRAINT `fk_act_teo_modalidad_efectiva` FOREIGN KEY (`modalidad_efectiva_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas` ADD CONSTRAINT `fk_act_teo_modalidad_prevista` FOREIGN KEY (`modalidad_prevista_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas_contenidos` ADD CONSTRAINT `fk_atc_actividad_teorica` FOREIGN KEY (`actividad_teorica_id`) REFERENCES `actividades_teoricas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas_contenidos` ADD CONSTRAINT `fk_atc_contenido_teorico` FOREIGN KEY (`contenido_teorico_id`) REFERENCES `contenidos_teoricos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas_instructores` ADD CONSTRAINT `fk_ati_actividad_teorica` FOREIGN KEY (`actividad_teorica_id`) REFERENCES `actividades_teoricas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas_instructores` ADD CONSTRAINT `fk_ati_funcion_docente` FOREIGN KEY (`funcion_docente_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `actividades_teoricas_instructores` ADD CONSTRAINT `fk_ati_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos` ADD CONSTRAINT `fk_alumnos_persona` FOREIGN KEY (`id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta` ADD CONSTRAINT `fk_alumnos_acta_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta` ADD CONSTRAINT `fk_alumnos_acta_alumno` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta` ADD CONSTRAINT `fk_alumnos_acta_estado_participacion` FOREIGN KEY (`estado_participacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_actividades_teoricas` ADD CONSTRAINT `fk_aat_actividad_teorica` FOREIGN KEY (`actividad_teorica_id`) REFERENCES `actividades_teoricas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_actividades_teoricas` ADD CONSTRAINT `fk_aat_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_convocatorias` ADD CONSTRAINT `fk_alumnos_acta_convocatorias_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_convocatorias` ADD CONSTRAINT `fk_alumnos_acta_convocatorias_convocatoria` FOREIGN KEY (`convocatoria_id`) REFERENCES `titulos_convocatorias_examen` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_convocatorias` ADD CONSTRAINT `fk_alumnos_acta_convocatorias_estado_participacion` FOREIGN KEY (`estado_participacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_convocatorias` ADD CONSTRAINT `fk_alumnos_acta_convocatorias_lugar_examen` FOREIGN KEY (`lugar_examen_id`) REFERENCES `lugares_examen` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_convocatorias` ADD CONSTRAINT `fk_alumnos_acta_convocatorias_situacion_admision` FOREIGN KEY (`situacion_admision_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_instructores` ADD CONSTRAINT `fk_aai_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_instructores` ADD CONSTRAINT `fk_aai_funcion_individual` FOREIGN KEY (`funcion_individual_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_instructores` ADD CONSTRAINT `fk_aai_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_practicas` ADD CONSTRAINT `fk_aap_acta_practica` FOREIGN KEY (`acta_practica_id`) REFERENCES `actas_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_practicas` ADD CONSTRAINT `fk_aap_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_practicas` ADD CONSTRAINT `fk_aap_estado_participacion` FOREIGN KEY (`estado_participacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_practicas` ADD CONSTRAINT `fk_aap_resultado` FOREIGN KEY (`resultado_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_traslados` ADD CONSTRAINT `fk_aatr_destino` FOREIGN KEY (`destino_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_acta_traslados` ADD CONSTRAINT `fk_aatr_origen` FOREIGN KEY (`origen_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_general` ADD CONSTRAINT `fk_alumnos_examen_general_participacion` FOREIGN KEY (`participacion_id`) REFERENCES `alumnos_acta_convocatorias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_general` ADD CONSTRAINT `fk_alumnos_examen_general_resultado` FOREIGN KEY (`resultado_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_materia` ADD CONSTRAINT `fk_aex_mat_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_materia` ADD CONSTRAINT `fk_aex_mat_materia` FOREIGN KEY (`materia_id`) REFERENCES `titulos_examen_materias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_materia` ADD CONSTRAINT `fk_aex_mat_participacion_origen` FOREIGN KEY (`participacion_origen_id`) REFERENCES `alumnos_acta_convocatorias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_materia` ADD CONSTRAINT `fk_aex_mat_resultado` FOREIGN KEY (`resultado_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_modulo` ADD CONSTRAINT `fk_aex_mod_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_modulo` ADD CONSTRAINT `fk_aex_mod_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `titulos_examen_modulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_modulo` ADD CONSTRAINT `fk_aex_mod_participacion_origen` FOREIGN KEY (`participacion_origen_id`) REFERENCES `alumnos_acta_convocatorias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `alumnos_examen_modulo` ADD CONSTRAINT `fk_aex_mod_resultado` FOREIGN KEY (`resultado_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `aplicaciones_configuracion` ADD CONSTRAINT `fk_aplic_config_empresa` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `aplicaciones_configuracion` ADD CONSTRAINT `fk_aplic_config_revision_asignada` FOREIGN KEY (`revision_asignada_id`) REFERENCES `revisiones_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `aplicaciones_configuracion` ADD CONSTRAINT `fk_aplic_config_revision_general` FOREIGN KEY (`revision_general_id`) REFERENCES `revisiones_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `apuntes_causantes` ADD CONSTRAINT `fk_ca_apunte_contable` FOREIGN KEY (`apunte_contable_id`) REFERENCES `apuntes_contables` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `apuntes_causantes` ADD CONSTRAINT `fk_ca_funcion_causante` FOREIGN KEY (`funcion_causante_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `apuntes_causantes` ADD CONSTRAINT `fk_ca_motivo` FOREIGN KEY (`motivo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `apuntes_contables` ADD CONSTRAINT `fk_ac_concepto_economico` FOREIGN KEY (`concepto_economico_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `apuntes_contables` ADD CONSTRAINT `fk_ac_estado_apunte` FOREIGN KEY (`estado_apunte_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `apuntes_contables` ADD CONSTRAINT `fk_ac_naturaleza_apunte` FOREIGN KEY (`naturaleza_apunte_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `apuntes_contables` ADD CONSTRAINT `fk_ac_rectificacion` FOREIGN KEY (`rectificacion_id`) REFERENCES `rectificaciones_economicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `auditorias` ADD CONSTRAINT `fk_aud_accion_auditoria` FOREIGN KEY (`accion_auditoria_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `auditorias` ADD CONSTRAINT `fk_aud_actor` FOREIGN KEY (`actor_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `auditorias` ADD CONSTRAINT `fk_aud_origen_auditoria` FOREIGN KEY (`origen_auditoria_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `auditorias` ADD CONSTRAINT `fk_aud_resultado_auditoria` FOREIGN KEY (`resultado_auditoria_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
ALTER TABLE `buques` ADD CONSTRAINT `fk_bq_centro_referencia` FOREIGN KEY (`centro_referencia_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques` ADD CONSTRAINT `fk_bq_estado_operativo` FOREIGN KEY (`estado_operativo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques` ADD CONSTRAINT `fk_bq_propulsion` FOREIGN KEY (`propulsion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques` ADD CONSTRAINT `fk_bq_tipo_buque` FOREIGN KEY (`tipo_buque_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques` ADD CONSTRAINT `fk_bq_uso_descriptivo` FOREIGN KEY (`uso_descriptivo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_areas_tecnicas` ADD CONSTRAINT `fk_bqj5_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_areas_tecnicas` ADD CONSTRAINT `fk_bqj5_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_bases` ADD CONSTRAINT `fk_bb_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_bases` ADD CONSTRAINT `fk_bb_clase_base` FOREIGN KEY (`clase_base_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_adicional` ADD CONSTRAINT `fk_bqj4_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_adicional` ADD CONSTRAINT `fk_bqj4_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_fondeo` ADD CONSTRAINT `fk_bqj3_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_fondeo` ADD CONSTRAINT `fk_bqj3_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_navegacion` ADD CONSTRAINT `fk_bqj2_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_navegacion` ADD CONSTRAINT `fk_bqj2_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_seguridad` ADD CONSTRAINT `fk_bqj1_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_equipamiento_seguridad` ADD CONSTRAINT `fk_bqj1_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_remolques_compatibles` ADD CONSTRAINT `fk_brc_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `buques_remolques_compatibles` ADD CONSTRAINT `fk_brc_remolque` FOREIGN KEY (`remolque_id`) REFERENCES `remolques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `centros` ADD CONSTRAINT `fk_centros_empresa` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `centros` ADD CONSTRAINT `fk_centros_responsable` FOREIGN KEY (`responsable_id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `centros` ADD CONSTRAINT `fk_centros_tipo_centro` FOREIGN KEY (`tipo_centro_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `centros_acta` ADD CONSTRAINT `fk_centros_acta_acta` FOREIGN KEY (`acta_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `centros_acta` ADD CONSTRAINT `fk_centros_acta_centro` FOREIGN KEY (`centro_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `centros_acta` ADD CONSTRAINT `fk_centros_acta_funcion` FOREIGN KEY (`funcion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `componentes_condiciones` ADD CONSTRAINT `fk_comp_condiciones_aplicacion` FOREIGN KEY (`aplicacion_configuracion_id`) REFERENCES `aplicaciones_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `componentes_condiciones` ADD CONSTRAINT `fk_comp_condiciones_conjunto` FOREIGN KEY (`conjunto_id`) REFERENCES `conjuntos_condiciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `componentes_condiciones` ADD CONSTRAINT `fk_comp_condiciones_contenido` FOREIGN KEY (`contenido_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `componentes_condiciones` ADD CONSTRAINT `fk_comp_condiciones_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `conjuntos_condiciones` ADD CONSTRAINT `fk_conj_condiciones_empresa` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `conjuntos_condiciones` ADD CONSTRAINT `fk_conj_condiciones_regla` FOREIGN KEY (`contenido_regla_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_practicas` ADD CONSTRAINT `fk_contenidos_practicas_funcion_nodo` FOREIGN KEY (`funcion_nodo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_practicas` ADD CONSTRAINT `fk_contenidos_practicas_naturaleza_contenido` FOREIGN KEY (`naturaleza_contenido_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_practicas` ADD CONSTRAINT `fk_contenidos_practicas_padre` FOREIGN KEY (`padre_id`) REFERENCES `contenidos_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_practicas` ADD CONSTRAINT `fk_contenidos_practicas_programa` FOREIGN KEY (`programa_id`) REFERENCES `programas_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_teoricos` ADD CONSTRAINT `fk_contenidos_teoricos_funcion_nodo` FOREIGN KEY (`funcion_nodo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_teoricos` ADD CONSTRAINT `fk_contenidos_teoricos_naturaleza_contenido` FOREIGN KEY (`naturaleza_contenido_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_teoricos` ADD CONSTRAINT `fk_contenidos_teoricos_padre` FOREIGN KEY (`padre_id`) REFERENCES `contenidos_teoricos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `contenidos_teoricos` ADD CONSTRAINT `fk_contenidos_teoricos_programa` FOREIGN KEY (`programa_id`) REFERENCES `programas_teoricos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `cumplimientos_requisitos` ADD CONSTRAINT `fk_cumplimientos_requisitos_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `cumplimientos_requisitos` ADD CONSTRAINT `fk_cumplimientos_requisitos_reconocimiento_fundamento` FOREIGN KEY (`reconocimiento_fundamento_id`) REFERENCES `reconocimientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `cumplimientos_requisitos` ADD CONSTRAINT `fk_cumplimientos_requisitos_requisito` FOREIGN KEY (`requisito_id`) REFERENCES `requisitos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos` ADD CONSTRAINT `fk_dz_estado` FOREIGN KEY (`estado_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_buques_previstos` ADD CONSTRAINT `fk_dbp_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_buques_previstos` ADD CONSTRAINT `fk_dbp_desplazamiento` FOREIGN KEY (`desplazamiento_id`) REFERENCES `desplazamientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_buques_transportados` ADD CONSTRAINT `fk_dbt_buque` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_buques_transportados` ADD CONSTRAINT `fk_dbt_desplazamiento` FOREIGN KEY (`desplazamiento_id`) REFERENCES `desplazamientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_personas` ADD CONSTRAINT `fk_dp_desplazamiento` FOREIGN KEY (`desplazamiento_id`) REFERENCES `desplazamientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_personas` ADD CONSTRAINT `fk_dp_estado_participacion` FOREIGN KEY (`estado_participacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_personas` ADD CONSTRAINT `fk_dp_funcion_efectiva` FOREIGN KEY (`funcion_efectiva_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_personas` ADD CONSTRAINT `fk_dp_funcion_prevista` FOREIGN KEY (`funcion_prevista_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_personas` ADD CONSTRAINT `fk_dp_persona` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_remolques_previstos` ADD CONSTRAINT `fk_drp_desplazamiento` FOREIGN KEY (`desplazamiento_id`) REFERENCES `desplazamientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_remolques_previstos` ADD CONSTRAINT `fk_drp_remolque` FOREIGN KEY (`remolque_id`) REFERENCES `remolques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_remolques_utilizados` ADD CONSTRAINT `fk_dru_desplazamiento` FOREIGN KEY (`desplazamiento_id`) REFERENCES `desplazamientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_remolques_utilizados` ADD CONSTRAINT `fk_dru_remolque` FOREIGN KEY (`remolque_id`) REFERENCES `remolques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_vehiculos_previstos` ADD CONSTRAINT `fk_dvp_desplazamiento` FOREIGN KEY (`desplazamiento_id`) REFERENCES `desplazamientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_vehiculos_previstos` ADD CONSTRAINT `fk_dvp_vehiculo` FOREIGN KEY (`vehiculo_id`) REFERENCES `vehiculos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_vehiculos_utilizados` ADD CONSTRAINT `fk_dvu_desplazamiento` FOREIGN KEY (`desplazamiento_id`) REFERENCES `desplazamientos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `desplazamientos_vehiculos_utilizados` ADD CONSTRAINT `fk_dvu_vehiculo` FOREIGN KEY (`vehiculo_id`) REFERENCES `vehiculos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `direcciones` ADD CONSTRAINT `fk_direcciones_tipo_direccion` FOREIGN KEY (`tipo_direccion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `direcciones` ADD CONSTRAINT `fk_direcciones_tipo_via` FOREIGN KEY (`tipo_via_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `documentos` ADD CONSTRAINT `fk_documentos_tipo_documento` FOREIGN KEY (`tipo_documento_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `emails` ADD CONSTRAINT `fk_emails_tipo_email` FOREIGN KEY (`tipo_email_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `empresas` ADD CONSTRAINT `fk_empresas_configuracion` FOREIGN KEY (`configuracion_id`) REFERENCES `configuraciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `empresas` ADD CONSTRAINT `fk_empresas_responsable` FOREIGN KEY (`responsable_id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `enlaces` ADD CONSTRAINT `fk_enlaces_tipo_enlace` FOREIGN KEY (`tipo_enlace_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `eventos_calendario` ADD CONSTRAINT `fk_ec_estado` FOREIGN KEY (`estado_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `eventos_calendario` ADD CONSTRAINT `fk_ec_recurrencia` FOREIGN KEY (`recurrencia_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `eventos_calendario` ADD CONSTRAINT `fk_ec_tipo_evento` FOREIGN KEY (`tipo_evento_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `fechas` ADD CONSTRAINT `fk_fechas_rectificada` FOREIGN KEY (`rectificada_id`) REFERENCES `fechas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `fechas` ADD CONSTRAINT `fk_fechas_tipo_fecha` FOREIGN KEY (`tipo_fecha_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `funciones_version_persona_contacto` ADD CONSTRAINT `fk_funciones_version_contacto_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `funciones_version_persona_contacto` ADD CONSTRAINT `fk_funciones_version_contacto_version` FOREIGN KEY (`version_persona_contacto_id`) REFERENCES `versiones_personas_contacto` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `instructores` ADD CONSTRAINT `fk_instructores_persona` FOREIGN KEY (`id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `lugares_examen` ADD CONSTRAINT `fk_lugares_examen_tipo_lugar` FOREIGN KEY (`tipo_lugar_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `lugares_examen_equipamientos` ADD CONSTRAINT `fk_lugares_examen_equipamientos_lugar_examen` FOREIGN KEY (`lugar_examen_id`) REFERENCES `lugares_examen` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `lugares_examen_equipamientos` ADD CONSTRAINT `fk_lugares_examen_equipamientos_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `lugares_practica` ADD CONSTRAINT `fk_lp_infraestructura` FOREIGN KEY (`infraestructura_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `lugares_practica` ADD CONSTRAINT `fk_lp_tipo_ubicacion` FOREIGN KEY (`tipo_ubicacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `lugares_practica_servicios` ADD CONSTRAINT `fk_lps_lugar_practica` FOREIGN KEY (`lugar_practica_id`) REFERENCES `lugares_practica` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `lugares_practica_servicios` ADD CONSTRAINT `fk_lps_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones` ADD CONSTRAINT `fk_nt_estado_notificacion` FOREIGN KEY (`estado_notificacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones` ADD CONSTRAINT `fk_nt_plantilla` FOREIGN KEY (`plantilla_id`) REFERENCES `plantillas_notificacion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones` ADD CONSTRAINT `fk_nt_prioridad` FOREIGN KEY (`prioridad_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones` ADD CONSTRAINT `fk_nt_recordatorio_origen` FOREIGN KEY (`recordatorio_origen_id`) REFERENCES `recordatorios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones` ADD CONSTRAINT `fk_nt_tipo_comunicacion` FOREIGN KEY (`tipo_comunicacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones_destinatarios` ADD CONSTRAINT `fk_nd_canal_efectivo` FOREIGN KEY (`canal_efectivo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones_destinatarios` ADD CONSTRAINT `fk_nd_canal_previsto` FOREIGN KEY (`canal_previsto_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones_destinatarios` ADD CONSTRAINT `fk_nd_estado_comunicacion` FOREIGN KEY (`estado_comunicacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones_destinatarios` ADD CONSTRAINT `fk_nd_notificacion` FOREIGN KEY (`notificacion_id`) REFERENCES `notificaciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `notificaciones_destinatarios` ADD CONSTRAINT `fk_nd_resultado_comunicacion` FOREIGN KEY (`resultado_comunicacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `obligaciones_economicas` ADD CONSTRAINT `fk_oe_alumno_acta` FOREIGN KEY (`alumno_acta_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `obligaciones_economicas` ADD CONSTRAINT `fk_oe_concepto_obligacion` FOREIGN KEY (`concepto_obligacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `obligaciones_economicas` ADD CONSTRAINT `fk_oe_estado_obligacion` FOREIGN KEY (`estado_obligacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `pagos` ADD CONSTRAINT `fk_pg_estado_validacion` FOREIGN KEY (`estado_validacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `pagos` ADD CONSTRAINT `fk_pg_forma_pago` FOREIGN KEY (`forma_pago_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `pagos_obligaciones` ADD CONSTRAINT `fk_po_estado_aplicacion` FOREIGN KEY (`estado_aplicacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `pagos_obligaciones` ADD CONSTRAINT `fk_po_obligacion` FOREIGN KEY (`obligacion_id`) REFERENCES `obligaciones_economicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `pagos_obligaciones` ADD CONSTRAINT `fk_po_pago` FOREIGN KEY (`pago_id`) REFERENCES `pagos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `parametros_configuracion` ADD CONSTRAINT `fk_parametros_configuracion_grupo_valores_tipo` FOREIGN KEY (`grupo_valores_tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `parametros_configuracion` ADD CONSTRAINT `fk_parametros_configuracion_tipo_valor` FOREIGN KEY (`tipo_valor_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `parametros_configuracion` ADD CONSTRAINT `fk_parametros_configuracion_uso_valores_tipo` FOREIGN KEY (`uso_valores_tipo_id`) REFERENCES `usos_tipo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_acta_ambito` FOREIGN KEY (`acta_ambito_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_asignador` FOREIGN KEY (`asignado_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_centro_ambito` FOREIGN KEY (`centro_ambito_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_empresa_ambito` FOREIGN KEY (`empresa_ambito_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_origen` FOREIGN KEY (`origen_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `permisos_rol` ADD CONSTRAINT `fk_permisos_rol_tipo_ambito` FOREIGN KEY (`tipo_ambito_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `personas` ADD CONSTRAINT `fk_personas_sexo` FOREIGN KEY (`sexo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `personas` ADD CONSTRAINT `fk_personas_tipo_documento` FOREIGN KEY (`tipo_documento_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `personas_contacto` ADD CONSTRAINT `fk_personas_contacto_persona` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `personas_contacto_funciones` ADD CONSTRAINT `fk_contacto_funciones_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `personas_contacto_funciones` ADD CONSTRAINT `fk_contacto_funciones_vinculo` FOREIGN KEY (`persona_contacto_id`) REFERENCES `personas_contacto` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_acta` ADD CONSTRAINT `fk_pa_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_notificacion` ADD CONSTRAINT `fk_pn_canal_sugerido` FOREIGN KEY (`canal_sugerido_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_notificacion` ADD CONSTRAINT `fk_pn_tipo_comunicacion` FOREIGN KEY (`tipo_comunicacion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_practica` ADD CONSTRAINT `fk_pp_plantilla_acta` FOREIGN KEY (`plantilla_acta_id`) REFERENCES `plantillas_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_practica` ADD CONSTRAINT `fk_pp_practica` FOREIGN KEY (`practica_id`) REFERENCES `practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_recurso` ADD CONSTRAINT `fk_pr_plantilla_acta` FOREIGN KEY (`plantilla_acta_id`) REFERENCES `plantillas_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_recurso` ADD CONSTRAINT `fk_pr_plantilla_practica` FOREIGN KEY (`plantilla_practica_id`) REFERENCES `plantillas_practica` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_recurso` ADD CONSTRAINT `fk_pr_tipo_recurso` FOREIGN KEY (`tipo_recurso_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `plantillas_recurso` ADD CONSTRAINT `fk_pr_uso_previsto` FOREIGN KEY (`uso_previsto_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `practicas` ADD CONSTRAINT `fk_practicas_tipo_practica` FOREIGN KEY (`tipo_practica_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `preferencias_comunicacion` ADD CONSTRAINT `fk_pc_persona` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `prerrequisitos` ADD CONSTRAINT `fk_prerrequisitos_requisito` FOREIGN KEY (`id`) REFERENCES `requisitos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `procedencias_tipo` ADD CONSTRAINT `fk_procedencias_tipo_autor` FOREIGN KEY (`autor_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `procedencias_tipo` ADD CONSTRAINT `fk_procedencias_tipo_empresa_origen` FOREIGN KEY (`empresa_origen_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `procedencias_tipo` ADD CONSTRAINT `fk_procedencias_tipo_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `programas_practicas` ADD CONSTRAINT `fk_programas_practicas_practica` FOREIGN KEY (`practica_id`) REFERENCES `practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `programas_practicas_normativas` ADD CONSTRAINT `fk_programas_practicas_normativas_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `programas_practicas_normativas` ADD CONSTRAINT `fk_programas_practicas_normativas_programa_practica` FOREIGN KEY (`programa_practica_id`) REFERENCES `programas_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `programas_teoricos` ADD CONSTRAINT `fk_programas_teoricos_empresa_organizadora` FOREIGN KEY (`empresa_organizadora_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `programas_teoricos` ADD CONSTRAINT `fk_programas_teoricos_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `programas_teoricos_normativas` ADD CONSTRAINT `fk_programas_teoricos_normativas_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `programas_teoricos_normativas` ADD CONSTRAINT `fk_programas_teoricos_normativas_programa_teorico` FOREIGN KEY (`programa_teorico_id`) REFERENCES `programas_teoricos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `reconocimientos` ADD CONSTRAINT `fk_reconocimientos_alumno_acta_destino` FOREIGN KEY (`alumno_acta_destino_id`) REFERENCES `alumnos_acta` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `recordatorios` ADD CONSTRAINT `fk_rec_finalidad` FOREIGN KEY (`finalidad_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `recordatorios` ADD CONSTRAINT `fk_rec_recurrencia` FOREIGN KEY (`recurrencia_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas` ADD CONSTRAINT `fk_re_modalidad` FOREIGN KEY (`modalidad_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_antecedentes` ADD CONSTRAINT `fk_rea_antecedente` FOREIGN KEY (`antecedente_id`) REFERENCES `rectificaciones_economicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_antecedentes` ADD CONSTRAINT `fk_rea_rectificacion` FOREIGN KEY (`rectificacion_id`) REFERENCES `rectificaciones_economicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_efectos` ADD CONSTRAINT `fk_ree_aplicacion_destino` FOREIGN KEY (`aplicacion_destino_id`) REFERENCES `pagos_obligaciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_efectos` ADD CONSTRAINT `fk_ree_apunte_destino` FOREIGN KEY (`apunte_destino_id`) REFERENCES `apuntes_contables` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_efectos` ADD CONSTRAINT `fk_ree_dimension` FOREIGN KEY (`dimension_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_efectos` ADD CONSTRAINT `fk_ree_obligacion_destino` FOREIGN KEY (`obligacion_destino_id`) REFERENCES `obligaciones_economicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_efectos` ADD CONSTRAINT `fk_ree_pago_destino` FOREIGN KEY (`pago_destino_id`) REFERENCES `pagos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_efectos` ADD CONSTRAINT `fk_ree_rectificacion` FOREIGN KEY (`rectificacion_id`) REFERENCES `rectificaciones_economicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `rectificaciones_economicas_efectos` ADD CONSTRAINT `fk_ree_sentido` FOREIGN KEY (`sentido_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `reglas_politica_tipo` ADD CONSTRAINT `fk_reglas_politica_tipo_politica` FOREIGN KEY (`politica_id`) REFERENCES `politicas_tipo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `reglas_politica_tipo_permisos` ADD CONSTRAINT `fk_reglas_politica_tipo_permisos_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `reglas_politica_tipo_permisos` ADD CONSTRAINT `fk_reglas_politica_tipo_permisos_regla_politica_tipo` FOREIGN KEY (`regla_politica_tipo_id`) REFERENCES `reglas_politica_tipo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `reglas_seleccion_tipo` ADD CONSTRAINT `fk_reglas_seleccion_tipo_seleccion` FOREIGN KEY (`seleccion_id`) REFERENCES `selecciones_tipo_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `reglas_seleccion_tipo` ADD CONSTRAINT `fk_reglas_seleccion_tipo_tipo` FOREIGN KEY (`tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `remolques` ADD CONSTRAINT `fk_rm_tipo_remolque` FOREIGN KEY (`tipo_remolque_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `remolques_vehiculos_compatibles` ADD CONSTRAINT `fk_rvc_remolque` FOREIGN KEY (`remolque_id`) REFERENCES `remolques` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `remolques_vehiculos_compatibles` ADD CONSTRAINT `fk_rvc_vehiculo` FOREIGN KEY (`vehiculo_id`) REFERENCES `vehiculos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_configuracion` ADD CONSTRAINT `fk_rev_config_anterior` FOREIGN KEY (`revision_anterior_id`) REFERENCES `revisiones_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_configuracion` ADD CONSTRAINT `fk_rev_config_configuracion` FOREIGN KEY (`configuracion_id`) REFERENCES `configuraciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_parametros_configuracion` ADD CONSTRAINT `fk_rev_param_config_anterior` FOREIGN KEY (`revision_anterior_id`) REFERENCES `revisiones_parametros_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_parametros_configuracion` ADD CONSTRAINT `fk_rev_param_config_grupo_tipo` FOREIGN KEY (`grupo_valores_tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_parametros_configuracion` ADD CONSTRAINT `fk_rev_param_config_parametro` FOREIGN KEY (`parametro_id`) REFERENCES `parametros_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_parametros_configuracion` ADD CONSTRAINT `fk_rev_param_config_tipo_valor` FOREIGN KEY (`tipo_valor_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_resultado_examen` ADD CONSTRAINT `fk_rev_rex_materia_afectada` FOREIGN KEY (`materia_afectada_id`) REFERENCES `alumnos_examen_materia` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_resultado_examen` ADD CONSTRAINT `fk_rev_rex_modulo_afectado` FOREIGN KEY (`modulo_afectado_id`) REFERENCES `alumnos_examen_modulo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_resultado_examen` ADD CONSTRAINT `fk_rev_rex_participacion` FOREIGN KEY (`participacion_id`) REFERENCES `alumnos_acta_convocatorias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `revisiones_resultado_examen` ADD CONSTRAINT `fk_rev_rex_tipo_revision` FOREIGN KEY (`tipo_revision_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `selecciones_tipo_configuracion` ADD CONSTRAINT `fk_selecciones_tipo_configuracion_anclaje` FOREIGN KEY (`anclaje_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `selecciones_tipo_configuracion` ADD CONSTRAINT `fk_selecciones_tipo_configuracion_configuracion` FOREIGN KEY (`configuracion_id`) REFERENCES `configuraciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `selecciones_tipo_configuracion` ADD CONSTRAINT `fk_selecciones_tipo_configuracion_uso` FOREIGN KEY (`uso_id`) REFERENCES `usos_tipo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `telefonos` ADD CONSTRAINT `fk_telefonos_tipo_telefono` FOREIGN KEY (`tipo_telefono_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tipos` ADD CONSTRAINT `fk_tipos_padre` FOREIGN KEY (`padre_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tipos` ADD CONSTRAINT `fk_tipos_politica` FOREIGN KEY (`politica_id`) REFERENCES `politicas_tipo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos` ADD CONSTRAINT `fk_titulos_naturaleza` FOREIGN KEY (`naturaleza_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos` ADD CONSTRAINT `fk_titulos_nivel_descriptivo` FOREIGN KEY (`nivel_descriptivo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_convocatorias_examen` ADD CONSTRAINT `fk_titulos_convocatorias_examen_estado_convocatoria` FOREIGN KEY (`estado_convocatoria_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_convocatorias_examen` ADD CONSTRAINT `fk_titulos_convocatorias_examen_tipo_convocatoria` FOREIGN KEY (`tipo_convocatoria_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_convocatorias_examen` ADD CONSTRAINT `fk_titulos_convocatorias_examen_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_materias` ADD CONSTRAINT `fk_titulos_examen_materias_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `titulos_examen_modulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_materias` ADD CONSTRAINT `fk_titulos_examen_materias_tipo_materia` FOREIGN KEY (`tipo_materia_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_materias` ADD CONSTRAINT `fk_titulos_examen_materias_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_materias_normativas` ADD CONSTRAINT `fk_titulos_examen_materias_normativas_materia` FOREIGN KEY (`materia_id`) REFERENCES `titulos_examen_materias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_materias_normativas` ADD CONSTRAINT `fk_titulos_examen_materias_normativas_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_modulos` ADD CONSTRAINT `fk_titulos_examen_modulos_naturaleza_modulo` FOREIGN KEY (`naturaleza_modulo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_modulos` ADD CONSTRAINT `fk_titulos_examen_modulos_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_modulos_normativas` ADD CONSTRAINT `fk_titulos_examen_modulos_normativas_modulo` FOREIGN KEY (`modulo_id`) REFERENCES `titulos_examen_modulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_examen_modulos_normativas` ADD CONSTRAINT `fk_titulos_examen_modulos_normativas_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_normativas` ADD CONSTRAINT `fk_titulos_normativas_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_normativas` ADD CONSTRAINT `fk_titulos_normativas_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_practicas` ADD CONSTRAINT `fk_titulos_practicas_modalidad` FOREIGN KEY (`modalidad_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_practicas` ADD CONSTRAINT `fk_titulos_practicas_practica` FOREIGN KEY (`practica_id`) REFERENCES `practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_practicas` ADD CONSTRAINT `fk_titulos_practicas_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_practicas_normativas` ADD CONSTRAINT `fk_titulos_practicas_normativas_normativa` FOREIGN KEY (`normativa_id`) REFERENCES `normativas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_practicas_normativas` ADD CONSTRAINT `fk_titulos_practicas_normativas_titulo_practica` FOREIGN KEY (`titulo_practica_id`) REFERENCES `titulos_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_requisitos` ADD CONSTRAINT `fk_titulos_requisitos_requisito` FOREIGN KEY (`requisito_id`) REFERENCES `requisitos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `titulos_requisitos` ADD CONSTRAINT `fk_titulos_requisitos_titulo` FOREIGN KEY (`titulo_id`) REFERENCES `titulos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tramos_actas_practicas` ADD CONSTRAINT `fk_tap_acta_practica` FOREIGN KEY (`acta_practica_id`) REFERENCES `actas_practicas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tramos_actas_practicas` ADD CONSTRAINT `fk_tap_estado` FOREIGN KEY (`estado_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tramos_actas_practicas` ADD CONSTRAINT `fk_tap_lugar_practica` FOREIGN KEY (`lugar_practica_id`) REFERENCES `lugares_practica` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tramos_actas_practicas` ADD CONSTRAINT `fk_tap_modalidad_efectiva` FOREIGN KEY (`modalidad_efectiva_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tramos_actas_practicas` ADD CONSTRAINT `fk_tap_modalidad_prevista` FOREIGN KEY (`modalidad_prevista_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `tramos_actas_practicas` ADD CONSTRAINT `fk_tap_naturaleza_tramo` FOREIGN KEY (`naturaleza_tramo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usos_tipo` ADD CONSTRAINT `fk_usos_tipo_politica_particularizacion` FOREIGN KEY (`politica_particularizacion_id`) REFERENCES `politicas_tipo` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios` ADD CONSTRAINT `fk_usuarios_persona` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios` ADD CONSTRAINT `fk_usuarios_situacion_acceso` FOREIGN KEY (`situacion_acceso_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_acta_ambito` FOREIGN KEY (`acta_ambito_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_asignador` FOREIGN KEY (`asignado_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_centro_ambito` FOREIGN KEY (`centro_ambito_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_empresa_ambito` FOREIGN KEY (`empresa_ambito_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_origen` FOREIGN KEY (`origen_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_tipo_ambito` FOREIGN KEY (`tipo_ambito_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `usuarios_rol` ADD CONSTRAINT `fk_usuarios_rol_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_aplicacion_configuracion` ADD CONSTRAINT `fk_val_aplic_config_aplicacion` FOREIGN KEY (`aplicacion_id`) REFERENCES `aplicaciones_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_aplicacion_configuracion` ADD CONSTRAINT `fk_val_aplic_config_rev_parametro` FOREIGN KEY (`revision_parametro_id`) REFERENCES `revisiones_parametros_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_aplicacion_configuracion` ADD CONSTRAINT `fk_val_aplic_config_valor_revision` FOREIGN KEY (`valor_revision_id`) REFERENCES `valores_revision_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_configuracion` ADD CONSTRAINT `fk_valores_configuracion_configuracion` FOREIGN KEY (`configuracion_id`) REFERENCES `configuraciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_configuracion` ADD CONSTRAINT `fk_valores_configuracion_parametro` FOREIGN KEY (`parametro_id`) REFERENCES `parametros_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_configuracion` ADD CONSTRAINT `fk_valores_configuracion_valor_centro` FOREIGN KEY (`valor_centro_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_configuracion` ADD CONSTRAINT `fk_valores_configuracion_valor_instructor` FOREIGN KEY (`valor_instructor_id`) REFERENCES `instructores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_configuracion` ADD CONSTRAINT `fk_valores_configuracion_valor_rol` FOREIGN KEY (`valor_rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_configuracion` ADD CONSTRAINT `fk_valores_configuracion_valor_tipo` FOREIGN KEY (`valor_tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_revision_configuracion` ADD CONSTRAINT `fk_val_rev_config_centro` FOREIGN KEY (`valor_centro_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_revision_configuracion` ADD CONSTRAINT `fk_val_rev_config_instructor` FOREIGN KEY (`valor_instructor_id`) REFERENCES `instructores` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_revision_configuracion` ADD CONSTRAINT `fk_val_rev_config_rev_parametro` FOREIGN KEY (`revision_parametro_id`) REFERENCES `revisiones_parametros_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_revision_configuracion` ADD CONSTRAINT `fk_val_rev_config_revision` FOREIGN KEY (`revision_configuracion_id`) REFERENCES `revisiones_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_revision_configuracion` ADD CONSTRAINT `fk_val_rev_config_rol` FOREIGN KEY (`valor_rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_revision_configuracion` ADD CONSTRAINT `fk_val_rev_config_tipo` FOREIGN KEY (`valor_tipo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `valores_revision_configuracion` ADD CONSTRAINT `fk_val_rev_config_valor` FOREIGN KEY (`valor_configuracion_id`) REFERENCES `valores_configuracion` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `vehiculos` ADD CONSTRAINT `fk_vh_tipo_vehiculo` FOREIGN KEY (`tipo_vehiculo_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_direcciones` ADD CONSTRAINT `fk_versiones_direcciones_actor` FOREIGN KEY (`actor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_direcciones` ADD CONSTRAINT `fk_versiones_direcciones_anterior` FOREIGN KEY (`version_anterior_id`) REFERENCES `versiones_direcciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_direcciones` ADD CONSTRAINT `fk_versiones_direcciones_contexto` FOREIGN KEY (`contenido_contexto_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_direcciones` ADD CONSTRAINT `fk_versiones_direcciones_registro` FOREIGN KEY (`registro_id`) REFERENCES `direcciones` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_direcciones` ADD CONSTRAINT `fk_versiones_direcciones_tipo_direccion` FOREIGN KEY (`tipo_direccion_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_direcciones` ADD CONSTRAINT `fk_versiones_direcciones_tipo_via` FOREIGN KEY (`tipo_via_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_emails` ADD CONSTRAINT `fk_versiones_emails_actor` FOREIGN KEY (`actor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_emails` ADD CONSTRAINT `fk_versiones_emails_anterior` FOREIGN KEY (`version_anterior_id`) REFERENCES `versiones_emails` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_emails` ADD CONSTRAINT `fk_versiones_emails_contexto` FOREIGN KEY (`contenido_contexto_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_emails` ADD CONSTRAINT `fk_versiones_emails_registro` FOREIGN KEY (`registro_id`) REFERENCES `emails` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_emails` ADD CONSTRAINT `fk_versiones_emails_tipo_email` FOREIGN KEY (`tipo_email_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_acta` FOREIGN KEY (`acta_ambito_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_actor` FOREIGN KEY (`actor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_anterior` FOREIGN KEY (`version_anterior_id`) REFERENCES `versiones_permisos_rol` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_asignacion` FOREIGN KEY (`asignacion_id`) REFERENCES `permisos_rol` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_asignador` FOREIGN KEY (`asignado_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_centro` FOREIGN KEY (`centro_ambito_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_contexto` FOREIGN KEY (`contenido_contexto_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_empresa` FOREIGN KEY (`empresa_ambito_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_fecha` FOREIGN KEY (`fecha_actuacion_id`) REFERENCES `fechas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_origen` FOREIGN KEY (`origen_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_permisos_rol` ADD CONSTRAINT `fk_v_perm_rol_tipo_ambito` FOREIGN KEY (`tipo_ambito_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_personas_contacto` ADD CONSTRAINT `fk_versiones_personas_contacto_actor` FOREIGN KEY (`actor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_personas_contacto` ADD CONSTRAINT `fk_versiones_personas_contacto_anterior` FOREIGN KEY (`version_anterior_id`) REFERENCES `versiones_personas_contacto` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_personas_contacto` ADD CONSTRAINT `fk_versiones_personas_contacto_contexto` FOREIGN KEY (`contenido_contexto_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_personas_contacto` ADD CONSTRAINT `fk_versiones_personas_contacto_persona` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_personas_contacto` ADD CONSTRAINT `fk_versiones_personas_contacto_registro` FOREIGN KEY (`registro_id`) REFERENCES `personas_contacto` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_telefonos` ADD CONSTRAINT `fk_versiones_telefonos_actor` FOREIGN KEY (`actor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_telefonos` ADD CONSTRAINT `fk_versiones_telefonos_anterior` FOREIGN KEY (`version_anterior_id`) REFERENCES `versiones_telefonos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_telefonos` ADD CONSTRAINT `fk_versiones_telefonos_contexto` FOREIGN KEY (`contenido_contexto_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_telefonos` ADD CONSTRAINT `fk_versiones_telefonos_registro` FOREIGN KEY (`registro_id`) REFERENCES `telefonos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_telefonos` ADD CONSTRAINT `fk_versiones_telefonos_tipo_telefono` FOREIGN KEY (`tipo_telefono_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_acta` FOREIGN KEY (`acta_ambito_id`) REFERENCES `actas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_actor` FOREIGN KEY (`actor_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_anterior` FOREIGN KEY (`version_anterior_id`) REFERENCES `versiones_usuarios_rol` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_asignacion` FOREIGN KEY (`asignacion_id`) REFERENCES `usuarios_rol` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_asignador` FOREIGN KEY (`asignado_por_usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_centro` FOREIGN KEY (`centro_ambito_id`) REFERENCES `centros` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_contexto` FOREIGN KEY (`contenido_contexto_id`) REFERENCES `contenidos_conservados` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_empresa` FOREIGN KEY (`empresa_ambito_id`) REFERENCES `empresas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_fecha` FOREIGN KEY (`fecha_actuacion_id`) REFERENCES `fechas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_origen` FOREIGN KEY (`origen_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_tipo_ambito` FOREIGN KEY (`tipo_ambito_id`) REFERENCES `tipos` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
ALTER TABLE `versiones_usuarios_rol` ADD CONSTRAINT `fk_v_usr_rol_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

-- C. Protección de auditoría

CREATE TRIGGER `trg_aud_no_update` BEFORE UPDATE ON `auditorias` FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Auditoria registrada: modificacion no permitida';

CREATE TRIGGER `trg_aud_no_delete` BEFORE DELETE ON `auditorias` FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Auditoria registrada: borrado no permitido';
