USE cursos_nauticos_pruebas;
SELECT DATABASE() AS esquema, @@port AS puerto, CURRENT_USER() AS cuenta;
SELECT COUNT(*) AS tipos FROM tipos;
SELECT codigo,estado FROM v_directorio_actas_88 WHERE usuario_id=5 AND empresa='prueba_ambito_a' AND codigo='CY-DIC-2026-MLG';
SELECT grupo,nombre,detalle FROM v_resumen_ficha_acta_94 WHERE usuario_id=5 AND empresa='prueba_ambito_a' AND acta_id=(SELECT id FROM actas WHERE codigo='CY-DIC-2026-MLG') ORDER BY grupo,nombre;
