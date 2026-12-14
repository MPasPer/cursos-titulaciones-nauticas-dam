-- Programación de ejemplo del anexo. Se vincula por empresa, código de Acta y actividad.
USE cursos_nauticos_pruebas;
START TRANSACTION;
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-03','teoria',b.id,'2026-12-03','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-03');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-07','teoria',b.id,'2026-12-07','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-07');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-10','teoria',b.id,'2026-12-10','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-10');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-14','teoria',b.id,'2026-12-14','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-14');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-17','teoria',b.id,'2026-12-17','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-17');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-21','teoria',b.id,'2026-12-21','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-21');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-24','teoria',b.id,'2026-12-24','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-24');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-28','teoria',b.id,'2026-12-28','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-28');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-31','teoria',b.id,'2026-12-31','16:00','21:00','Teoría del Acta',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Teoría del Acta' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-31');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-01','teoria',b.id,'2026-12-01','16:00','21:00','Navegación y carta náutica',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Navegación y carta náutica' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='PER-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-01');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-04','teoria',b.id,'2026-12-04','16:00','21:00','Navegación y carta náutica',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Navegación y carta náutica' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='PER-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-04');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-08','teoria',b.id,'2026-12-08','16:00','21:00','Navegación y carta náutica',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Navegación y carta náutica' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='PER-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-08');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-11','teoria',b.id,'2026-12-11','16:00','21:00','Navegación y carta náutica',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Navegación y carta náutica' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='PER-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-11');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-15','teoria',b.id,'2026-12-15','16:00','21:00','Navegación y carta náutica',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Navegación y carta náutica' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='PER-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-15');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-teoria-2026-12-18','teoria',b.id,'2026-12-18','16:00','21:00','Navegación y carta náutica',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actividades_teoricas b ON b.acta_id=a.id AND b.nombre='Navegación y carta náutica' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='PER-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-teoria-2026-12-18');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-practicas-2026-12-12','practicas',b.id,'2026-12-12','09:00','13:00','Práctica de Radio',NULL
FROM actas a JOIN empresas e ON e.id=a.empresa_id JOIN actas_practicas b ON b.acta_id=a.id AND b.nombre='Práctica de Radio' AND b.activo=1 AND b.deleted_at IS NULL
WHERE e.codigo='prueba_ambito_a' AND a.codigo='CY-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-practicas-2026-12-12');
INSERT INTO horarios_ficha_acta(acta_id,clave,grupo,registro,dia,inicio,fin,titulo,lugar)
SELECT a.id,'anexo-examen-2026-12-19','examen',NULL,'2026-12-19','09:00','12:00','Examen PER','Facultad de Derecho de Málaga'
FROM actas a JOIN empresas e ON e.id=a.empresa_id
WHERE e.codigo='prueba_ambito_a' AND a.codigo='PER-DIC-2026-MLG' AND a.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM horarios_ficha_acta h WHERE h.acta_id=a.id AND h.clave='anexo-examen-2026-12-19');
COMMIT;
