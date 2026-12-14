USE cursos_nauticos_pruebas;
GRANT SELECT,INSERT,UPDATE,DELETE ON cursos_nauticos_pruebas.centros_actividad_teorica TO 'cursos_tribunal'@'127.0.0.1';
GRANT SELECT ON cursos_nauticos_pruebas.horarios_ficha_acta TO 'cursos_tribunal'@'127.0.0.1';
GRANT SELECT ON cursos_nauticos_pruebas.v_datos_actividad_ficha TO 'cursos_tribunal'@'127.0.0.1';
GRANT UPDATE(centro_acta_id,lugar_practica_id) ON cursos_nauticos_pruebas.actas_practicas TO 'cursos_tribunal'@'127.0.0.1';
