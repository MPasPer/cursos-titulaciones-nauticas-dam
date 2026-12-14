USE cursos_nauticos_pruebas;
CREATE TABLE IF NOT EXISTS centros_actividad_teorica (
    actividad_id BIGINT NOT NULL PRIMARY KEY,
    centro_acta_id BIGINT NOT NULL,
    FOREIGN KEY (actividad_id) REFERENCES actividades_teoricas(id),
    FOREIGN KEY (centro_acta_id) REFERENCES centros_acta(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS horarios_ficha_acta (
    id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    acta_id BIGINT NOT NULL,
    clave VARCHAR(100) NOT NULL,
    grupo VARCHAR(24) NOT NULL,
    registro BIGINT NULL,
    dia DATE NOT NULL,
    inicio TIME NOT NULL,
    fin TIME NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    lugar VARCHAR(255) NULL,
    UNIQUE (acta_id,clave),
    FOREIGN KEY (acta_id) REFERENCES actas(id),
    CHECK (inicio >= '00:00:00' AND fin > inicio AND fin <= '24:00:00')
) ENGINE=InnoDB;
CREATE OR REPLACE SQL SECURITY DEFINER VIEW v_datos_actividad_ficha AS
SELECT a.acta_id,'teoria' grupo,a.id registro,a.codigo AS Código,a.contexto_condiciones AS Condiciones,
 a.referencia_condiciones AS Fuente,a.contexto_previsto AS Previsión,a.contexto_efectivo AS Realización,
 a.duracion_prevista_horas AS `Horas previstas`,a.duracion_efectiva_horas AS `Horas realizadas`,
 a.imparticion_completa AS Completa,a.fundamento_registro AS Fundamento,a.incidencias AS Incidencias,
 a.observaciones AS Observaciones,a.limites_conservacion AS Conservación,
 m.nombre AS `Modalidad prevista`,n.nombre AS `Modalidad efectiva`,e.nombre AS Estado
FROM actividades_teoricas a LEFT JOIN tipos m ON m.id=a.modalidad_prevista_id LEFT JOIN tipos n ON n.id=a.modalidad_efectiva_id LEFT JOIN tipos e ON e.id=a.estado_actividad_id
WHERE a.activo=1 AND a.deleted_at IS NULL
UNION ALL
SELECT p.acta_id,'practicas',p.id,p.codigo,p.contexto_condiciones,p.referencia_condiciones,p.contexto_prevision,p.contexto_realizacion,
 p.duracion_prevista_horas,p.duracion_realizada_horas,p.realizacion_completa,p.fundamento_registro,p.incidencias,p.observaciones,p.limites_conservacion,m.nombre,n.nombre,e.nombre
FROM actas_practicas p LEFT JOIN tipos m ON m.id=p.modalidad_prevista_id LEFT JOIN tipos n ON n.id=p.modalidad_efectiva_id LEFT JOIN tipos e ON e.id=p.estado_realizacion_id
WHERE p.activo=1 AND p.deleted_at IS NULL;
