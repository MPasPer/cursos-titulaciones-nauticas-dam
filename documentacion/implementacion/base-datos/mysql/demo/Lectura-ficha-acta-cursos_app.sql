-- Lecturas para la ficha del Acta y la docencia de sus centros.
GRANT SELECT (id,acta_id,funcion_id) ON cursos_nauticos_pruebas.centros_acta TO 'cursos_app'@'127.0.0.1';
GRANT SELECT (id,acta_id,centro_acta_id,lugar_practica_id) ON cursos_nauticos_pruebas.actas_practicas TO 'cursos_app'@'127.0.0.1';
GRANT SELECT (id,acta_id,alumno_id) ON cursos_nauticos_pruebas.alumnos_acta TO 'cursos_app'@'127.0.0.1';
GRANT SELECT (id,numero_documento) ON cursos_nauticos_pruebas.personas TO 'cursos_app'@'127.0.0.1';
GRANT SELECT (actividad_teorica_id,instructor_id,activo,deleted_at,intervencion_efectiva,duracion_intervencion_horas) ON cursos_nauticos_pruebas.actividades_teoricas_instructores TO 'cursos_app'@'127.0.0.1';
GRANT SELECT (acta_practica_id,instructor_id,activo,deleted_at,intervencion_efectiva,duracion_intervencion_horas) ON cursos_nauticos_pruebas.actas_practicas_instructores TO 'cursos_app'@'127.0.0.1';
