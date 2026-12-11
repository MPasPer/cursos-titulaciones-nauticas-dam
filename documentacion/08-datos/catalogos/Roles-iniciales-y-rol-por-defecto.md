# Roles iniciales y rol por defecto

**Descripción.** Instalación de las tres definiciones de Rol y de la referencia de la configuración general al rol Usuario básico. Preparado tras el diagnóstico 07 con cinco ceros en el ordenador principal.

| Código | Nombre | Alcance de esta instalación |
|---|---|---|
| usuario_basico | Usuario básico | Rol por defecto con cero permisos funcionales. |
| gestor | Gestor | Definición para las operaciones de gestión autorizadas en su ámbito. Asignaciones de permisos pendientes. |
| administrador_sistema | Administrador del Sistema | Definición para las facultades administrativas documentadas. Asignaciones de permisos pendientes. |

## Ejecución en el ordenador

Desde una sesión nueva de la conexión de administración de DataGrip, puerto 3316, ejecutar 08-provisionar-roles-iniciales.sql completo sobre cursos_nauticos_pruebas. Ejecutar después la sentencia SELECT de 09-verificar-roles-iniciales.sql con Ctrl+Enter, con la misma base seleccionada. Resultado inicial esperado: 3, usuario_basico, 0, 0. La carga resuelve IDs existentes por código y revierte la transacción si encuentra una definición incompatible. Ante un fallo conservar el primer mensaje.

DOM-004 §23.3 define seguridad.rol_por_defecto como referencia a Rol editable, particularizable y obligatoria en la configuración general. Su código general es el texto 1. El 08 prepara este único parámetro. Las definiciones nuevas usan es_sistema=0, valor ordinario del esquema. La marca es_sistema identifica una definición reservada y por sí sola no concede permisos.

## Siguiente fase

Provisión de la primera cuenta funcional con su asignación por defecto y el contexto de origen. Para Gestor y Administrador, preparar la matriz operación–permiso–ámbito desde los casos de uso y reglas vigentes antes de cargar permisos_rol. Por ejemplo, la consulta de auditoría corresponde al Administrador del Sistema con autorización efectiva. Cada permiso nuevo requiere una decisión explícita de asignación.
