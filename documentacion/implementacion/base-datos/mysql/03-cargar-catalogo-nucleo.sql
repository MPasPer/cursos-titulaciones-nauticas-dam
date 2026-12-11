-- Carga técnica inicial PARCIAL. Fuente DOM-004 1.49, SHA256 ce2f70ced06257322022954719cd5f63f7a676694e9a363dc3b395e43ca1126d
-- Ejecutar en una consola dedicada sin transacciones pendientes, una sola sesión a la vez.
-- Destino: cursos_nauticos_instalacion. No modifica datos existentes ni crea cuentas o reglas de selección.
USE `cursos_nauticos_instalacion`;
SET NAMES utf8mb4 COLLATE utf8mb4_es_0900_ai_ci;
SET SESSION time_zone = '+00:00';
DELIMITER $$
CREATE PROCEDURE `sp_carga_tipo_nucleo_20261124`()
SQL SECURITY INVOKER
BEGIN
  DECLARE v_nivel INT DEFAULT 0;
  DECLARE v_inicial INT DEFAULT 0;
  DECLARE v_creada BOOLEAN DEFAULT FALSE;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    IF v_creada THEN DROP TEMPORARY TABLE `tmp_carga_tipo_nucleo_20261124`; END IF;
    RESIGNAL;
  END;
  IF @@session.foreign_key_checks <> 1 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Carga impedida: activar foreign_key_checks en esta sesion';
  END IF;
  IF (SELECT COUNT(*) FROM information_schema.tables
      WHERE table_schema=DATABASE() AND table_name IN ('tipos','procedencias_tipo') AND engine='InnoDB') <> 2 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Carga impedida: tipos/procedencias_tipo deben existir y ser InnoDB';
  END IF;
  CREATE TEMPORARY TABLE `tmp_carga_tipo_nucleo_20261124` (
    codigo VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NOT NULL PRIMARY KEY,
    padre_codigo VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_bin NULL,
    nombre VARCHAR(255) NOT NULL, descripcion TEXT NOT NULL, orden INT NOT NULL,
    nivel_carga INT NOT NULL, fuente TEXT NOT NULL, fundamento TEXT NOT NULL
  ) ENGINE=InnoDB;
  SET v_creada=TRUE;
  INSERT INTO `tmp_carga_tipo_nucleo_20261124` (codigo,padre_codigo,nombre,descripcion,orden,nivel_carga,fuente,fundamento) VALUES
('100',NULL,'Personas y contacto','agrupador de familia',1,0,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('220',NULL,'Uso de recursos y temporalidad','agrupador de familia',2,0,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('600',NULL,'Acceso y referencias de seguridad','agrupador de familia',3,0,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('200',NULL,'Estado y Resultado','Agrupador inicial de navegación; no es una opción de selección final.',4,0,'DOM-004 §11','Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('210',NULL,'Formación','Agrupador inicial de navegación; no es una opción de selección final.',5,0,'DOM-004 §11','Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('310',NULL,'Centros y lugares','Agrupador inicial de navegación; no es una opción de selección final.',6,0,'DOM-004 §11','Carga técnica inicial parcial del núcleo; DOM-004 §11. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('120000','100','Documentos aceptados para identificación','agrupador de uso',1,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('110100','100','Sexo registrado','agrupador de uso',2,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('200000','200','Estados de Acta','Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.',1,1,'DOM-004 §§10.2, 12.3 y 30','Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('200003','200','Estados de participación del AlumnoActa','Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.',2,1,'DOM-004 §§10.2, 12.3 y 30','Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('211120','210','Naturaleza de la entrada académica','Nuevo para distinguir naturaleza, no denominaciones concretas',1,1,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('211110','210','Niveles disponibles','Reutilizado; descripción sin efectos de habilitación',2,1,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222200','220','Fechas personales','agrupador de uso',1,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222201','220','Fechas de la ficha de Alumno','agrupador de uso',2,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222700','220','Fechas de la ficha de Instructor','agrupador de uso',3,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222903','220','Fechas funcionales de Usuario','agrupador de uso',4,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222902','220','Fechas de asignaciones de seguridad','agrupador de uso',5,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222100','220','Fechas del ciclo de vida del título','Reutilizado; dos adiciones para aplicación de la definición',6,1,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222904','220','Fechas de Normativa','Nuevo para el elemento asociado Normativa',7,1,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222000','220','Fechas del Acta','Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.',8,1,'DOM-004 §§10.2, 12.3 y 30','Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('222300','220','Fechas de participación del AlumnoActa','Agrupador del uso documentado; no seleccionable como valor por estar activo o carecer de hijos.',9,1,'DOM-004 §§10.2, 12.3 y 30','Carga técnica inicial parcial del núcleo; DOM-004 §§10.2, 12.3 y 30. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('311000','310','Modalidades de centro','Agrupador descriptivo; no acredita propiedad jurídica ni función en un Acta.',1,1,'DOM-004 §23.1','Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('610001','600','Situación adicional de acceso','agrupador de uso',1,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('613000','600','Clases de ámbito de asignación','agrupador de uso',2,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('613100','600','Orígenes de asignación','agrupador de uso',3,1,'DOM-004 §22.1','Carga técnica inicial parcial del núcleo; DOM-004 §22.1. Función documental: agrupador. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('1101000001','110100','Hombre','Valor registrado para el uso documental de sexo; alias histórico masculino.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('1101000002','110100','Mujer','Valor registrado para el uso documental de sexo; alias histórico femenino.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('1200000001','120000','DNI','Documento Nacional de Identidad; validación de formato y control correspondiente.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('1200000002','120000','NIE','Número de Identificación de Extranjero; validación de formato y control correspondiente.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('1200000003','120000','Pasaporte','Identificación mediante pasaporte; reglas según esquema y emisor cuando sean necesarios.',3,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000000001','200000','Borrador','Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.',1,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000000002','200000','Abierta','Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.',2,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000000003','200000','Cerrada','Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.',3,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000000004','200000','Cancelada','Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.',4,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000000005','200000','Suspendida','Seguimiento administrativo del Acta. No acredita matrícula abierta, preparación suficiente, decisión positiva ni autoriza transiciones; Borrador no significa inactivo.',5,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000030001','200003','Incorporado','Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.',1,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000030002','200003','En curso','Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.',2,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000030003','200003','Finalizado','Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.',3,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2000030004','200003','Baja','Seguimiento administrativo de la participación; no es resultado académico, preinscripción ni sustituto de activo.',4,2,'DOM-004 §30.1','Carga técnica inicial parcial del núcleo; DOM-004 §30.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2111100001','211110','Básico','Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.',1,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2111100002','211110','Intermedio','Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.',2,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2111100003','211110','Avanzado','Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.',3,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2111100004','211110','Profesional','Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.',4,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2111100005','211110','Especializado','Nivel descriptivo; no acredita habilitación ni título profesional y no es un valor por defecto.',5,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2111200001','211120','Título','Naturaleza de la entrada, no titulación obtenida por una Persona',1,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2111200002','211120','Licencia','Naturaleza diferenciada; no se convierte en Título por el nombre técnico de la clase',2,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000001','222000','Inicio','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',1,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000002','222000','Fin','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',2,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000007','222000','Cierre','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',3,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000008','222000','Reapertura','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',4,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000009','222000','Cancelación','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',5,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000010','222000','Límite de matrícula','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',6,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000011','222000','Decisión de realización','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',7,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2220000012','222000','Consolidación de preparación','Fecha funcional del Acta con contexto y precisión; no se crea un hecho por cargar el tipo ni sustituye validación o versión aplicada.',8,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2221000005','222100','Inicio de aplicación de la definición','Hecho de aplicación de una versión/alcance del catálogo, no expedición individual',1,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2221000006','222100','Fin de aplicación de la definición','Fin de esa versión/alcance, no caducidad de una titulación individual',2,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2222000001','222200','Nacimiento','Hecho de nacimiento de Persona con precisión y validación exigibles al contexto.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2222000002','222200','Alta personal','Hecho funcional de alta personal cuando el proceso deba conservarlo; distinto de created_at.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2222000003','222200','Baja personal','Hecho funcional de baja de Persona, sin borrar identidad ni participaciones.',3,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2222010001','222201','Constitución de la condición de Alumno','Hecho de constitución válida de la ficha académica; inicialmente procede de incorporación a AlumnoActa.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2222010002','222201','Baja de la condición de Alumno','Hecho funcional de desactivación de la ficha académica, independiente de Persona y de participaciones históricas.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2222010003','222201','Reactivación de la condición de Alumno','Hecho funcional de reactivación académica mediante actuación autorizada; no nueva identidad.',3,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2223000002','222300','Caducidad','Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.',1,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2223000004','222300','Alta de inscripción','Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.',2,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2223000005','222300','Baja de inscripción','Fecha de participación en AlumnoActa. Caducidad sólo de sus condiciones, no de una titulación. Propietario y contexto propios.',3,2,'DOM-004 §30.2','Carga técnica inicial parcial del núcleo; DOM-004 §30.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2227000001','222700','Alta de Instructor','Hecho funcional de constitución de la condición docente.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2227000002','222700','Baja de Instructor','Hecho funcional de desactivación docente, independiente de Persona y de intervenciones históricas.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2227000007','222700','Reactivación de Instructor','Hecho funcional de reactivación docente mediante actuación autorizada, sin nueva identidad.',3,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229020001','222902','Constitución de la asignación','Hecho de asignación inicial; distinto del instante técnico de persistencia y del comienzo de vigencia.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229020002','222902','Inicio de vigencia','Inicio funcional del periodo/condiciones de una versión de la asignación.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229020003','222902','Fin de vigencia','Fin funcional del periodo/condiciones de una versión de la asignación.',3,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229020004','222902','Modificación de condiciones','Hecho funcional de modificación que conserva versión, actor y condiciones anteriores.',4,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229020005','222902','Baja de la asignación','Hecho funcional de desactivación autorizado, conservando la misma relación y la cobertura por defecto exigible.',5,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229020006','222902','Reactivación de la asignación','Hecho funcional de reactivación autorizado de la misma asignación, con condiciones y versión conservadas.',6,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229030001','222903','Alta de Usuario','Hecho funcional de constitución de la identidad de acceso cuando deba conservarse; distinto de created_at.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229030002','222903','Baja de Usuario','Hecho funcional de desactivación de la cuenta, distinto de bloqueo temporal o simple fallo de autenticación.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229030003','222903','Reactivación de Usuario','Hecho funcional de recuperación autorizada de la disponibilidad de la misma cuenta.',3,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229040001','222904','Publicación','Fecha de publicación de la disposición o redacción con contexto conocido',1,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229040002','222904','Inicio de vigencia','Inicio temporal según alcance; no aplicabilidad automática de todos los artículos',2,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('2229040003','222904','Fin de vigencia','Fin temporal según alcance; no borrar las aplicaciones históricas',3,2,'DOM-004 §26.1','Carga técnica inicial parcial del núcleo; DOM-004 §26.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('3110000001','311000','Propio','Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.',1,2,'DOM-004 §23.1','Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('3110000002','311000','Colaborador','Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.',2,2,'DOM-004 §23.1','Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('3110000003','311000','Externo','Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.',3,2,'DOM-004 §23.1','Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('3110000004','311000','Temporal','Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.',4,2,'DOM-004 §23.1','Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('3110000005','311000','Administrativo','Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.',5,2,'DOM-004 §23.1','Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('3110000006','311000','Operativo','Clasificación descriptiva principal de Centro; no acredita propiedad jurídica, disponibilidad, aforo ni función contextual. Sin valor por defecto.',6,2,'DOM-004 §23.1','Carga técnica inicial parcial del núcleo; DOM-004 §23.1. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6100010004','610001','Pendiente','Restricción pendiente de la actuación indicada por el proceso; no impone por sí sola verificación de email.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6100010005','610001','Suspendido','Restricción administrativa de acceso que requiere actuación y facultad responsables.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6130000001','613000','General','Ámbito general expresamente declarado y autorizado; no se infiere de referencias ausentes.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6130000002','613000','Empresa','La asignación queda delimitada por la Empresa referida.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6130000003','613000','Centro','La asignación queda delimitada por el Centro referido.',3,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6130000004','613000','Acta','La asignación queda delimitada por el Acta referida.',4,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6131000001','613100','Manual','Asignación constituida mediante actuación autorizada con Usuario asignador real identificado.',1,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.'),
('6131000002','613100','Automática del Rol por defecto','Asignación UsuarioRol por el procedimiento de alta y la Configuracion efectiva, con origen/solicitante trazables; no aplicable inicialmente a PermisoRol.',2,2,'DOM-004 §22.2','Carga técnica inicial parcial del núcleo; DOM-004 §22.2. Función documental: valor. No configura selección ni permisos. No acredita ejecución de CU-054.');
  START TRANSACTION;
  SELECT COUNT(*) INTO v_inicial FROM tipos t JOIN `tmp_carga_tipo_nucleo_20261124` s ON t.codigo=s.codigo;
  IF EXISTS (SELECT 1 FROM tipos t JOIN `tmp_carga_tipo_nucleo_20261124` s ON t.codigo=s.codigo
             LEFT JOIN tipos p ON p.id=t.padre_id WHERE NOT ((BINARY t.nombre <=> BINARY s.nombre)
      AND (BINARY t.descripcion <=> BINARY s.descripcion)
      AND t.orden=s.orden AND t.activo=1 AND t.deleted_at IS NULL AND t.politica_id IS NULL
      AND (BINARY p.codigo <=> BINARY s.padre_codigo))) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Carga impedida: un codigo existente difiere de la definicion preparada';
  END IF;
  IF EXISTS (SELECT 1 FROM tipos t JOIN `tmp_carga_tipo_nucleo_20261124` s ON t.codigo=s.codigo
      WHERE NOT EXISTS (SELECT 1 FROM procedencias_tipo pr
        WHERE pr.tipo_id=t.id AND pr.modalidad_incorporacion='base'
          AND BINARY pr.referencia_fuente=BINARY 'DOM-004 1.49; carga-tecnica-nucleo-20261124-v1'
          AND BINARY pr.version_fuente=BINARY '1.49' AND BINARY pr.codigo_en_fuente=BINARY s.codigo
          AND BINARY pr.fundamento=BINARY s.fundamento
          AND pr.autor_id IS NULL AND pr.empresa_origen_id IS NULL
          AND pr.activo=1 AND pr.deleted_at IS NULL)) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Carga impedida: no se acredita la misma procedencia de un nodo existente';
  END IF;
  WHILE v_nivel <= 2 DO
    INSERT INTO tipos (codigo,nombre,descripcion,orden,activo,padre_id,politica_id)
      SELECT s.codigo,s.nombre,s.descripcion,s.orden,1,p.id,NULL
      FROM `tmp_carga_tipo_nucleo_20261124` s LEFT JOIN tipos p ON p.codigo=s.padre_codigo
      LEFT JOIN tipos existente ON existente.codigo=s.codigo
      WHERE s.nivel_carga=v_nivel AND existente.id IS NULL
      ORDER BY s.orden,s.codigo;
    SET v_nivel=v_nivel+1;
  END WHILE;
  INSERT INTO procedencias_tipo
    (modalidad_incorporacion,referencia_fuente,version_fuente,codigo_en_fuente,fundamento,tipo_id,autor_id,empresa_origen_id)
    SELECT 'base','DOM-004 1.49; carga-tecnica-nucleo-20261124-v1','1.49',s.codigo,s.fundamento,t.id,NULL,NULL
    FROM `tmp_carga_tipo_nucleo_20261124` s JOIN tipos t ON t.codigo=s.codigo
    WHERE NOT EXISTS (SELECT 1 FROM procedencias_tipo pr
       WHERE pr.tipo_id=t.id AND BINARY pr.referencia_fuente=BINARY 'DOM-004 1.49; carga-tecnica-nucleo-20261124-v1');
  IF (SELECT COUNT(*) FROM `tmp_carga_tipo_nucleo_20261124` s JOIN tipos t ON t.codigo=s.codigo
      LEFT JOIN tipos p ON p.id=t.padre_id WHERE (BINARY t.nombre <=> BINARY s.nombre)
      AND (BINARY t.descripcion <=> BINARY s.descripcion)
      AND t.orden=s.orden AND t.activo=1 AND t.deleted_at IS NULL AND t.politica_id IS NULL
      AND (BINARY p.codigo <=> BINARY s.padre_codigo)) <> 94 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Carga incompleta o divergente: se revierte la transaccion';
  END IF;
  IF (SELECT COUNT(*) FROM `tmp_carga_tipo_nucleo_20261124` s JOIN tipos t ON t.codigo=s.codigo
      JOIN procedencias_tipo pr ON pr.tipo_id=t.id
      WHERE BINARY pr.referencia_fuente=BINARY 'DOM-004 1.49; carga-tecnica-nucleo-20261124-v1') <> 94 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Procedencias incompletas o duplicadas: se revierte la transaccion';
  END IF;
  COMMIT;
  DROP TEMPORARY TABLE `tmp_carga_tipo_nucleo_20261124`;
  SET v_creada=FALSE;
  SELECT 'OK' AS resultado, 94 AS nodos_del_paquete, 94-v_inicial AS nodos_insertados,
    v_inicial AS nodos_ya_equivalentes,
    'Carga tecnica parcial; seleccion, politicas y datos maestros pendientes' AS alcance;
END$$
DELIMITER ;
CALL `sp_carga_tipo_nucleo_20261124`();
DROP PROCEDURE `sp_carga_tipo_nucleo_20261124`;
