-- Instalación local nueva. MySQL muestra una contraseña aleatoria al crear la cuenta.
CREATE USER 'cursos_tribunal'@'127.0.0.1' IDENTIFIED BY RANDOM PASSWORD;
GRANT SELECT ON cursos_nauticos_pruebas.* TO 'cursos_tribunal'@'127.0.0.1';
GRANT INSERT ON cursos_nauticos_pruebas.auditorias TO 'cursos_tribunal'@'127.0.0.1';
GRANT INSERT, DELETE ON cursos_nauticos_pruebas.fallos_acceso_ventana TO 'cursos_tribunal'@'127.0.0.1';
GRANT UPDATE(intentos_fallidos, bloqueado_hasta, ultimo_acceso_at) ON cursos_nauticos_pruebas.usuarios TO 'cursos_tribunal'@'127.0.0.1';
