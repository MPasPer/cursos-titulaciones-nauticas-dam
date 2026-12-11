# DS-019 — Registrar un Usuario

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-019 — Registrar un Usuario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


**Situación vigente — 2026-10-28 (§26.436):** fav(5).xmi confirma el cierre material de DS-019, incluida la pertenencia de E04–E40 a sus operandos. La incidencia y las instrucciones de reparación de §26.435 quedan resueltas y conservadas únicamente como antecedente. DA-073 y las dos vistas de Usuarios, Roles y Permisos siguen conformes. Pendiente la revisión formal/global de las guías de casos de uso, sin cambios de estado o versión por este cierre material.

| Campo | Valor |
| --- | --- |
| **Documento** | DS-019 — Registrar un Usuario |
| **Identificador** | DS-019 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Representa la coordinación conceptual del registro administrativo de Usuario con Persona opcional, resolución y revalidación de Configuracion y Rol por defecto, conservación conjunta de Usuario y UsuarioRol inicial e histórico antes de comunicar alta completa, con equivalente, no confirmación, impedimentos y límites diferenciados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-001 · CU-066 · CU-074 · DA-073 · DS-019 |
| **Dependencias** | RF-SEG-001/002/003 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.1–12.3/12.7/12.9 · PRC-016 §8.17 para garantía inicial · RF-CFG-001/002/005 · RN-CFG-001/002/007/009 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 |
| **Palabras clave** | Usuario, UsuarioRol inicial, Rol por defecto, Configuracion, registro, replies, histórico |

**Cierre material 2026-10-19:** DS-019 — Registrar un Usuario, imagen corregida y fav(20261019-115446).xmi conformes. Extremos 16/17 corregidos; cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas, sin diferencias pendientes. DA-073 conserva cierre §26.231. CU-074, DA-073, DS-019 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.233).

**Primera consolidación 2026-10-19:** CU-074, DA-073, DS-019 y guías DA/DS **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, cierres materiales y revisión formal/global. CU: 45 criterios conformes y tres no aplicables de 48; DA: 40 conformes y tres no aplicables de 43; DS: 44 conformes y uno no aplicable de 45. Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste temáticos futuros (§26.234).

---

## Índice

- [1. Propósito y justificación](#1-propósito-y-justificación)
- [2. Participantes y responsabilidades](#2-participantes-y-responsabilidades)
- [3. Jerarquía y orden de interacción](#3-jerarquía-y-orden-de-interacción)
- [4. Fragmentos y operandos canónicos](#4-fragmentos-y-operandos-canónicos)
  - [Facultad inicial de registro](#facultad-inicial-de-registro)
  - [Admisibilidad y equivalencia del registro](#admisibilidad-y-equivalencia-del-registro)
  - [Confirmación del registro propuesto](#confirmación-del-registro-propuesto)
  - [Continuidad del registro confirmado](#continuidad-del-registro-confirmado)
  - [Resultado conjunto del registro](#resultado-conjunto-del-registro)
- [5. Mensajes y replies canónicos](#5-mensajes-y-replies-canónicos)
- [6. Semántica, trazabilidad y activaciones](#6-semántica-trazabilidad-y-activaciones)
- [7. Validación y estado](#7-validación-y-estado)
- [8. Revisión material y correcciones de extremos](#8-revisión-material-y-correcciones-de-extremos)
- [9. Corrección y cierre material](#9-corrección-y-cierre-material)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)
- [11. Corrección de Actor a Gestor](#11-corrección-de-actor-a-gestor)
- [12. Contraste material del cambio de Actor y vistas](#12-contraste-material-del-cambio-de-actor-y-vistas)

---

## 1. Propósito y justificación

Derivado de [CU-074](../../05-casos-uso/CU-01-seguridad-acceso/CU-074-Registrar-un-Usuario.md) y [DA-073](../DA-diagramas-actividad/01-seguridad-y-acceso/DA-073-Registrar-un-Usuario.md). Nivel conceptual o de análisis. Justificado según DS-000 §§5/6.1 por coordinación temporal de configuración, registro con asignación inicial e histórico antes de comunicar alta completa. Sin externos o clases técnicas inventados, ni creación por analogía con DS-018. Inicio §26.230.

**Nombre exacto del Sequence Diagram y su Interaction:** DS-019 — Registrar un Usuario.

**Documentation exacta del diagrama y de la Interaction:**

> Representa la coordinación conceptual del registro administrativo de Usuario con Persona opcional, resolución y revalidación de Configuracion y Rol por defecto, conservación conjunta de Usuario y UsuarioRol inicial e histórico antes de comunicar alta completa, con equivalente, no confirmación, impedimentos y límites diferenciados.

## 2. Participantes y responsabilidades

Orden horizontal indicado, de izquierda a derecha; cinco participantes como máximo.

| Orden | Participante | Naturaleza | Documentation exacta |
| --- | --- | --- | --- |
| 1 | Gestor | Actor reutilizado | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |
| 2 | Coordinación del registro | Lifeline conceptual | Responsabilidad conceptual que coordina solicitud administrativa, identidad y Persona opcional, Configuracion y garantía inicial, confirmación y revalidación, e integra hechos e histórico conservados antes de responder sobre el alta, sin representar controlador o transacción. |
| 3 | Resolución de Configuracion | Lifeline conceptual | Responsabilidad conceptual que resuelve y revalida Configuracion efectiva, procedencia y Rol por defecto existente y apto en el contexto del registro, con condiciones y límites; no concede capacidades directamente ni sustituye UsuarioRol. |
| 4 | Registro de Usuario y asignación inicial | Lifeline conceptual | Responsabilidad conceptual que comprueba facultad, identidad, Persona opcional y condiciones, valora y conserva Usuario con UsuarioRol inicial efectivo como conjunto exigible, sin fase funcional estable de Usuario sin Rol ni orden físico de escrituras impuesto. |
| 5 | Histórico del registro | Lifeline conceptual | Responsabilidad conceptual que conserva e interpreta identidad, vínculo pertinente, fundamento configurado, asignación inicial, condiciones, Fechas, origen, actor y resultados o límites del registro, independientemente de Auditoria y sin reconstruir pasado desde valores actuales. |

## 3. Jerarquía y orden de interacción

Cinco participantes, 40 mensajes: 17 Synchronous Messages y 23 Reply Messages. Cinco Combined Fragments alt con 11 operandos/guardas. Sin self-message, loop, opt, par, break, creación o destrucción de lifelines.

Sangría expresa pertenencia estructural. Ambos eventos de cada mensaje dentro del mismo operando declarado; anchura gráfica no cambia padre. No continuar en una rama después de su respuesta terminal.

- Solicitar registro de Usuario — Gestor → Coordinación del registro.
- Comprobar facultad y contexto de registro — Coordinación del registro → Registro de Usuario y asignación inicial.
- Devolver facultad y contexto permitido — Registro de Usuario y asignación inicial → Coordinación del registro.
- **alt — Facultad inicial de registro**
  - **[facultad inicial suficiente]**
    - Solicitar identidad y condiciones de registro — Coordinación del registro → Gestor.
    - Aportar identidad y condiciones de registro — Gestor → Coordinación del registro.
    - Contrastar identidad, vínculo y reglas — Coordinación del registro → Registro de Usuario y asignación inicial.
    - Devolver identidad y vínculo contrastados — Registro de Usuario y asignación inicial → Coordinación del registro.
    - Resolver Rol por defecto para el registro — Coordinación del registro → Resolución de Configuracion.
    - Devolver referencia configurada y fundamento — Resolución de Configuracion → Coordinación del registro.
    - Valorar propuesta y garantía inicial — Coordinación del registro → Registro de Usuario y asignación inicial.
    - Devolver admisibilidad y equivalencia del registro — Registro de Usuario y asignación inicial → Coordinación del registro.
    - **alt — Admisibilidad y equivalencia del registro**
      - **[alta nueva admisible]**
        - Presentar registro y garantía inicial — Coordinación del registro → Gestor.
        - Confirmar o no confirmar el registro — Gestor → Coordinación del registro.
        - **alt — Confirmación del registro propuesto**
          - **[propuesta confirmada]**
            - Revalidar Configuracion y Rol por defecto — Coordinación del registro → Resolución de Configuracion.
            - Devolver configuración actual y cambios conocidos — Resolución de Configuracion → Coordinación del registro.
            - Revalidar registro y garantía conjunta — Coordinación del registro → Registro de Usuario y asignación inicial.
            - Devolver continuidad del registro confirmado — Registro de Usuario y asignación inicial → Coordinación del registro.
            - **alt — Continuidad del registro confirmado**
              - **[conjunto confirmado aún admisible]**
                - Registrar Usuario con asignación inicial efectiva — Coordinación del registro → Registro de Usuario y asignación inicial.
                - Devolver hechos del registro y asignación inicial — Registro de Usuario y asignación inicial → Coordinación del registro.
                - Conservar fundamento e histórico conjunto — Coordinación del registro → Histórico del registro.
                - Devolver alcance histórico del registro — Histórico del registro → Coordinación del registro.
                - Comprobar conjunto exigible conservado — Coordinación del registro → Registro de Usuario y asignación inicial.
                - Devolver completitud conjunta o límites — Registro de Usuario y asignación inicial → Coordinación del registro.
                - **alt — Resultado conjunto del registro**
                  - **[registro y garantía exigibles conservados]**
                    - Informar registro y garantía inicial conservados — Coordinación del registro → Gestor.
                  - **[conservación esencial incompleta o indeterminada]**
                    - Informar hechos conocidos y límites del registro — Coordinación del registro → Gestor.
              - **[conjunto sin continuidad admisible]**
                - Conservar impedimento de continuidad — Coordinación del registro → Histórico del registro.
                - Devolver alcance del impedimento revalidado — Histórico del registro → Coordinación del registro.
                - Informar registro impedido tras revalidación — Coordinación del registro → Gestor.
          - **[propuesta no confirmada]**
            - Conservar decisión de no registrar — Coordinación del registro → Histórico del registro.
            - Devolver alcance de no confirmación — Histórico del registro → Coordinación del registro.
            - Informar registro no confirmado — Coordinación del registro → Gestor.
      - **[registro equivalente completo]**
        - Conservar reconocimiento de registro equivalente — Coordinación del registro → Histórico del registro.
        - Devolver alcance del reconocimiento conservado — Histórico del registro → Coordinación del registro.
        - Informar alcance del registro equivalente — Coordinación del registro → Gestor.
      - **[propuesta impedida o indeterminada]**
        - Conservar impedimento de propuesta — Coordinación del registro → Histórico del registro.
        - Devolver alcance del impedimento de propuesta — Histórico del registro → Coordinación del registro.
        - Informar registro impedido por contexto o garantía — Coordinación del registro → Gestor.
  - **[facultad inicial no acreditada]**
    - Conservar impedimento de facultad — Coordinación del registro → Histórico del registro.
    - Devolver alcance del impedimento de facultad — Histórico del registro → Coordinación del registro.
    - Informar registro impedido por facultad — Coordinación del registro → Gestor.

## 4. Fragmentos y operandos canónicos

### Facultad inicial de registro

Operador **alt**. Padre/operando: **Nivel principal**. Después de **Devolver facultad y contexto permitido** y antes de **Fin del contexto** en ese contexto.

**Documentation exacta:**

> Sólo facultad inicial suficiente permite precisar y consultar contexto del registro; ausencia o indeterminación mantiene impedimento sin alta.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [facultad inicial suficiente] | Representa la alternativa «facultad inicial suficiente» dentro de Facultad inicial de registro, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [facultad inicial no acreditada] | Representa la alternativa «facultad inicial no acreditada» dentro de Facultad inicial de registro, con los mensajes y fragmentos definidos para ese operando. |
### Admisibilidad y equivalencia del registro

Operador **alt**. Padre/operando: **Facultad inicial de registro [facultad inicial suficiente]**. Después de **Devolver admisibilidad y equivalencia del registro** y antes de **Fin del contexto** en ese contexto.

**Documentation exacta:**

> Distingue propuesta nueva admisible, equivalente completo ya conservado e impedimento como alternativas excluyentes, sin fase funcional estable de Usuario sin Rol.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [alta nueva admisible] | Representa la alternativa «alta nueva admisible» dentro de Admisibilidad y equivalencia del registro, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [registro equivalente completo] | Representa la alternativa «registro equivalente completo» dentro de Admisibilidad y equivalencia del registro, con los mensajes y fragmentos definidos para ese operando. |
| 3 | [propuesta impedida o indeterminada] | Representa la alternativa «propuesta impedida o indeterminada» dentro de Admisibilidad y equivalencia del registro, con los mensajes y fragmentos definidos para ese operando. |
### Confirmación del registro propuesto

Operador **alt**. Padre/operando: **Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible]**. Después de **Confirmar o no confirmar el registro** y antes de **Fin del contexto** en ese contexto.

**Documentation exacta:**

> Distingue decisión expresa sobre identidad y garantía inicial conjuntas antes de revalidar y actuar.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [propuesta confirmada] | Representa la alternativa «propuesta confirmada» dentro de Confirmación del registro propuesto, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [propuesta no confirmada] | Representa la alternativa «propuesta no confirmada» dentro de Confirmación del registro propuesto, con los mensajes y fragmentos definidos para ese operando. |
### Continuidad del registro confirmado

Operador **alt**. Padre/operando: **Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada]**. Después de **Devolver continuidad del registro confirmado** y antes de **Fin del contexto** en ese contexto.

**Documentation exacta:**

> Sólo continuidad del conjunto confirmado permite solicitar registro; cualquier cambio esencial o indeterminación impide propuesta anterior sin sustituirla.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [conjunto confirmado aún admisible] | Representa la alternativa «conjunto confirmado aún admisible» dentro de Continuidad del registro confirmado, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [conjunto sin continuidad admisible] | Representa la alternativa «conjunto sin continuidad admisible» dentro de Continuidad del registro confirmado, con los mensajes y fragmentos definidos para ese operando. |
### Resultado conjunto del registro

Operador **alt**. Padre/operando: **Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible]**. Después de **Devolver completitud conjunta o límites** y antes de **Fin del contexto** en ese contexto.

**Documentation exacta:**

> Distingue alta completa con garantía e histórico conservados de límites tras posibles efectos; comunicar límites no satisface la obligación de garantía ni convierte Usuario sin Rol en estado final válido.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [registro y garantía exigibles conservados] | Representa la alternativa «registro y garantía exigibles conservados» dentro de Resultado conjunto del registro, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [conservación esencial incompleta o indeterminada] | Representa la alternativa «conservación esencial incompleta o indeterminada» dentro de Resultado conjunto del registro, con los mensajes y fragmentos definidos para ese operando. |

## 5. Mensajes y replies canónicos

E01–E40 sólo referencias auxiliares fuera de nombres/Documentation.

| Ref. | Tipo UML | Nombre visible | Origen | Destino | Contexto estructural | Responde a | Documentation exacta |
| --- | --- | --- | --- | --- | --- | --- | --- |
| E01 | Synchronous Message | Solicitar registro de Usuario | Gestor | Coordinación del registro | Nivel principal | — | Solicita registro administrativo de identidad de acceso en contexto conocido, sin presumir facultad, Persona obligatoria, garantía inicial conservada o autenticación posterior. |
| E02 | Synchronous Message | Comprobar facultad y contexto de registro | Coordinación del registro | Registro de Usuario y asignación inicial | Nivel principal | — | Solicita comprobar facultad específica para registrar identidad y garantía inicial en alcance permitido, sin autorización universal inferida. |
| E03 | Reply Message | Devolver facultad y contexto permitido | Registro de Usuario y asignación inicial | Coordinación del registro | Nivel principal | E02 — Comprobar facultad y contexto de registro | Devuelve facultad y contexto consultable acreditados o sus límites, sin convertir desconocimiento en autorización. |
| E04 | Synchronous Message | Solicitar identidad y condiciones de registro | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] | — | Solicita identidad pretendida, necesidad, contexto, Persona existente opcional y condiciones pertinentes tras comprobar facultad inicial. |
| E05 | Reply Message | Aportar identidad y condiciones de registro | Gestor | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] | E04 — Solicitar identidad y condiciones de registro | Aporta datos y condiciones de propuesta, incluida Persona opcional si procede, sin subsanar con su aportación reglas o facultades ausentes. |
| E06 | Synchronous Message | Contrastar identidad, vínculo y reglas | Coordinación del registro | Registro de Usuario y asignación inicial | Facultad inicial de registro [facultad inicial suficiente] | — | Solicita contrastar identidad Usuario, datos permitidos, Persona opcional y sus vínculos, reglas de registro y antecedentes sin crear o modificar sujetos. |
| E07 | Reply Message | Devolver identidad y vínculo contrastados | Registro de Usuario y asignación inicial | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] | E06 — Contrastar identidad, vínculo y reglas | Devuelve correspondencia, condiciones, vínculos y límites conocidos, sin exigir Persona o email universales ni reparar cuentas o antecedentes. |
| E08 | Synchronous Message | Resolver Rol por defecto para el registro | Coordinación del registro | Resolución de Configuracion | Facultad inicial de registro [facultad inicial suficiente] | — | Solicita Configuracion efectiva, procedencia y Rol por defecto existente y apto, con condiciones aplicables y precedencia por valor cuando corresponda. |
| E09 | Reply Message | Devolver referencia configurada y fundamento | Resolución de Configuracion | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] | E08 — Resolver Rol por defecto para el registro | Devuelve contexto, Configuracion y Rol por defecto con fundamento y límites; referencia no acredita por sí sola asignación efectiva o autorización. |
| E10 | Synchronous Message | Valorar propuesta y garantía inicial | Coordinación del registro | Registro de Usuario y asignación inicial | Facultad inicial de registro [facultad inicial suficiente] | — | Solicita integrar identidad y Persona opcional, configuración resuelta, aptitud, condiciones, facultad y UsuarioRol inicial efectivo requerido, comprobando equivalente completo sin reparación silenciosa. |
| E11 | Reply Message | Devolver admisibilidad y equivalencia del registro | Registro de Usuario y asignación inicial | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] | E10 — Valorar propuesta y garantía inicial | Devuelve alta nueva admisible, registro equivalente completo conservado o impedimento; la falta de garantía inicial, regla o condición esencial no es propuesta admisible. |
| E12 | Synchronous Message | Presentar registro y garantía inicial | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] | — | Presenta identidad, Persona opcional, contexto, Rol por defecto, asignación inicial activa y aplicable, condiciones, efectos y límites para decisión expresa conjunta. |
| E13 | Reply Message | Confirmar o no confirmar el registro | Gestor | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] | E12 — Presentar registro y garantía inicial | Responde a la propuesta presentada con confirmación o no confirmación, sin subsanar regla, facultad o garantía ausentes. |
| E14 | Synchronous Message | Revalidar Configuracion y Rol por defecto | Coordinación del registro | Resolución de Configuracion | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] | — | Solicita resolución actual de Configuracion, referencia, aptitud y condiciones antes de actuar para contrastar continuidad de la propuesta confirmada. |
| E15 | Reply Message | Devolver configuración actual y cambios conocidos | Resolución de Configuracion | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] | E14 — Revalidar Configuracion y Rol por defecto | Devuelve resolución actual, fundamento y cambios o indeterminación conocidos, sin adaptar silenciosamente la propuesta. |
| E16 | Synchronous Message | Revalidar registro y garantía conjunta | Coordinación del registro | Registro de Usuario y asignación inicial | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] | — | Solicita comprobar identidad y vínculos actuales, fuentes/contexto, Configuracion y Rol actuales, condiciones, equivalencia y facultad inmediatamente antes del registro conjunto. |
| E17 | Reply Message | Devolver continuidad del registro confirmado | Registro de Usuario y asignación inicial | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] | E16 — Revalidar registro y garantía conjunta | Devuelve continuidad admisible o cambio esencial, equivalente surgido, conflicto o indeterminación que impide propuesta anterior, sin reescribirla. |
| E18 | Synchronous Message | Registrar Usuario con asignación inicial efectiva | Coordinación del registro | Registro de Usuario y asignación inicial | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] | — | Solicita conservar sólo el conjunto confirmado y aún admisible: identidad Usuario, Persona opcional y UsuarioRol inicial del Rol por defecto activo/aplicable, sin fase funcional estable de Usuario sin Rol ni transacción técnica impuesta. |
| E19 | Reply Message | Devolver hechos del registro y asignación inicial | Registro de Usuario y asignación inicial | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] | E18 — Registrar Usuario con asignación inicial efectiva | Devuelve identidad y asignación efectivamente conservadas, condiciones y hechos conocidos o límites; intento o parcialidad no acreditan alta completa ni permiten aceptar Usuario sin Rol como estado final válido. |
| E20 | Synchronous Message | Conservar fundamento e histórico conjunto | Coordinación del registro | Histórico del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] | — | Solicita conservar hechos y límites conocidos de identidad, vínculo pertinente, referencia aplicada y procedencia, UsuarioRol inicial, condiciones, Fechas, origen y actor real, sin sustituir histórico por Auditoria. |
| E21 | Reply Message | Devolver alcance histórico del registro | Histórico del registro | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] | E20 — Conservar fundamento e histórico conjunto | Devuelve histórico exigible conservado o sus límites; no reescribe pasado ni transforma efectos inciertos en éxito. |
| E22 | Synchronous Message | Comprobar conjunto exigible conservado | Coordinación del registro | Registro de Usuario y asignación inicial | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] | — | Solicita integrar efectos conocidos e histórico devuelto y comprobar identidad, vínculo pertinente y UsuarioRol inicial efectivo activo/aplicable antes de tratar el alta como completa. |
| E23 | Reply Message | Devolver completitud conjunta o límites | Registro de Usuario y asignación inicial | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] | E22 — Comprobar conjunto exigible conservado | Devuelve completitud acreditada del conjunto o límites esenciales; no comunica alta completa ni admite fase estable de Usuario sin Rol ante parcialidad o indeterminación. |
| E24 | Reply Message | Informar registro y garantía inicial conservados | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] → Resultado conjunto del registro [registro y garantía exigibles conservados] | E01 — Solicitar registro de Usuario | Responde a solicitud inicial con alta nueva y conjunto exigible conservado, sin asegurar autenticación, apertura de sesión, habilitación o acceso universal. |
| E25 | Reply Message | Informar hechos conocidos y límites del registro | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] → Resultado conjunto del registro [conservación esencial incompleta o indeterminada] | E01 — Solicitar registro de Usuario | Responde con hechos y límites sin éxito ficticio, ausencia absoluta de efectos o rollback; no se acepta alta completa o estado final funcional válido de Usuario sin Rol. |
| E26 | Synchronous Message | Conservar impedimento de continuidad | Coordinación del registro | Histórico del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto sin continuidad admisible] | — | Solicita conservar motivo y trazabilidad permitidos de pérdida de continuidad antes de aplicar, sin registrar o adaptar propuesta. |
| E27 | Reply Message | Devolver alcance del impedimento revalidado | Histórico del registro | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto sin continuidad admisible] | E26 — Conservar impedimento de continuidad | Devuelve hechos conservados o límites del impedimento, sin atribuir alta por esta propuesta. |
| E28 | Reply Message | Informar registro impedido tras revalidación | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto sin continuidad admisible] | E01 — Solicitar registro de Usuario | Responde que propuesta anterior no se aplicó por cambio esencial, conflicto o indeterminación antes de registrar, sin modificarla silenciosamente. |
| E29 | Synchronous Message | Conservar decisión de no registrar | Coordinación del registro | Histórico del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta no confirmada] | — | Solicita conservar decisión voluntaria y trazabilidad permitida sin registrar Usuario o asignación por esta propuesta. |
| E30 | Reply Message | Devolver alcance de no confirmación | Histórico del registro | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta no confirmada] | E29 — Conservar decisión de no registrar | Devuelve decisión conservada o límites de trazabilidad sin efectos de alta o reversión supuestos. |
| E31 | Reply Message | Informar registro no confirmado | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta no confirmada] | E01 — Solicitar registro de Usuario | Responde que nueva propuesta no se aplicó por no confirmación previa, distinguiéndola de fallo o impedimento posterior. |
| E32 | Synchronous Message | Conservar reconocimiento de registro equivalente | Coordinación del registro | Histórico del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [registro equivalente completo] | — | Solicita conservar reconocimiento de equivalente completo previamente acreditado en identidad, vínculo pertinente, garantía inicial e histórico, sin duplicar, resetear credenciales o reparar antecedentes. |
| E33 | Reply Message | Devolver alcance del reconocimiento conservado | Histórico del registro | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [registro equivalente completo] | E32 — Conservar reconocimiento de registro equivalente | Devuelve reconocimiento efectivamente conservado y límites pertinentes, sin presentar mantenimiento oculto como equivalente. |
| E34 | Reply Message | Informar alcance del registro equivalente | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [registro equivalente completo] | E01 — Solicitar registro de Usuario | Responde con alcance conocido del reconocimiento de equivalente completo o límites de su conservación, sin repetir registro ni garantizar autenticación. |
| E35 | Synchronous Message | Conservar impedimento de propuesta | Coordinación del registro | Histórico del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [propuesta impedida o indeterminada] | — | Solicita conservar impedimento y trazabilidad permitida de identidad, vínculo, configuración, garantía o condiciones, sin crear o modificar sujetos para eludirlo. |
| E36 | Reply Message | Devolver alcance del impedimento de propuesta | Histórico del registro | Coordinación del registro | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [propuesta impedida o indeterminada] | E35 — Conservar impedimento de propuesta | Devuelve información conservada y límites del impedimento sin atribuir alta o asignación inicial inexistentes. |
| E37 | Reply Message | Informar registro impedido por contexto o garantía | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [propuesta impedida o indeterminada] | E01 — Solicitar registro de Usuario | Responde con impedimento y límites permitidos sin revelar datos ajenos ni crear un Usuario sin Rol como solución provisional. |
| E38 | Synchronous Message | Conservar impedimento de facultad | Coordinación del registro | Histórico del registro | Facultad inicial de registro [facultad inicial no acreditada] | — | Solicita conservar falta de facultad y trazabilidad permitida sin consultar contexto ajeno, registrar o conceder Roles. |
| E39 | Reply Message | Devolver alcance del impedimento de facultad | Histórico del registro | Coordinación del registro | Facultad inicial de registro [facultad inicial no acreditada] | E38 — Conservar impedimento de facultad | Devuelve información permitida conservada o sus límites sin afirmar que el actor dispone de autorización. |
| E40 | Reply Message | Informar registro impedido por facultad | Coordinación del registro | Gestor | Facultad inicial de registro [facultad inicial no acreditada] | E01 — Solicitar registro de Usuario | Responde a solicitud inicial con impedimento permitido y sin datos ajenos o alta atribuida. |

## 6. Semántica, trazabilidad y activaciones

Las cinco responsabilidades son contextuales a esta Interaction según DS-000 §7.2.2; reutilizar Actor general, no lifelines homónimas de otros DS ni Base Classifier inexistente. El registro conjunto representa comportamiento funcional exigible, sin exigir transacción o escritura atómica. No se dibuja creación de la lifeline Usuario: el participante es responsabilidad de registro, no la instancia nueva.

Configuracion aporta referencia y condiciones, no UsuarioRol efectivo. Registro comprueba y conserva identidad con Persona opcional y asignación inicial del Rol por defecto activo/aplicable, con límites conocidos. Histórico conserva fundamento y hechos, no fabrica éxito. La comprobación conjunta posterior integra efectos e histórico antes de responder alta completa. Ningún camino de impedimento, equivalente o no confirmación invoca registro nuevo. No se acepta fase funcional estable de Usuario sin Rol; parcialidad no equivale a éxito o a rollback automático. Comunicación fallida posterior no borra un alta válida.

Una sola respuesta terminal a Solicitar registro de Usuario por ejecución; las siete respuestas terminales son excluyentes, no retornos consecutivos. Solicitud de datos y presentación de propuesta al Gestor tienen sus replies propios, no responden a la solicitud inicial. Tipos síncronos conceptuales no fijan implementación bloqueante. No forzar cantidad o longitud de activaciones automáticas de Visual Paradigm: deben respetar lectura, mensajes y operandos, sin derivar método, transacción o paralelismo. No traceability entre lifelines homónimas por mera equivalencia de nombre.

RF-SEG-001/RN-SEG-002, DOM-003 §§12.7/12.9 y PRC-016 §8.17 sustentan garantía, sin atribuirles un proceso completo de registro ya definido. Persona opcional en ambos extremos; origen automático de asignación y actor administrativo diferenciados. Condiciones de acceso/credenciales proceden de fuentes responsables sin secreto por defecto, invitación universal o apertura de sesión. Detalle de identidad, facultad, contexto, equivalencia, Configuracion, Fechas, histórico y fronteras pertenece a CU-074 §§2/7; DA-073 §§2/3 conserva sus alternativas. RF-000/DOM-002 siguen En revisión y DC-031 pausado.

## 7. Validación y estado

Comprobar siete caminos excluyentes con exactamente una respuesta terminal; registro nuevo sólo tras facultad, contexto, propuesta/confirmación y revalidación. Resultado completo sólo tras registro conjunto, histórico y comprobación; equivalente no repara antecedentes. Guía local subordinada, con mapa previo y propiedades completas.

**Primera consolidación 2026-10-19:** CU-074, DA-073, DS-019 y guías DA/DS **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, cierres materiales y revisión formal/global. CU: 45 criterios conformes y tres no aplicables de 48; DA: 40 conformes y tres no aplicables de 43; DS: 44 conformes y uno no aplicable de 45. Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste temáticos futuros (§26.234).


## 8. Revisión material y correcciones de extremos

**Antecedente de versión anterior:** los estados, matrices y cierres históricos conservados en esta sección y las siguientes se interpretan según el último apartado de corrección por §26.434; no acreditan todavía el cambio material a Gestor.

**Revisión material 2026-10-19:** DS-019 — Registrar un Usuario, imagen y fav(20261019-115213).xmi contrastados: cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas. Documentation, nombres, tipos y operandos conformes. Pendientes corregir destino de E16 y origen de E17: ambos deben corresponder a Registro de Usuario y asignación inicial, en lugar de Resolución de Configuracion. Material DS abierto; DA-073 mantiene cierre §26.231. CU-074, DA-073, DS-019 y guías siguen 0.1 En elaboración (§26.232).

**Entrega:** DS-019 — Registrar un Usuario.jpg y fav(20261019-115213).xmi, recibidos el 2026-10-19. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Adjuntos conservados sin modificación; nombre fechado de XMI admisible. Conformidad de esta revisión limitada a DS-019, no a otros diagramas de la exportación.

**Correcciones pendientes en Visual Paradigm:**

| Mensaje | Campo incorrecto | Valor actual | Valor correcto |
| --- | --- | --- | --- |
| 16 — Revalidar registro y garantía conjunta | Destino | Resolución de Configuracion | Registro de Usuario y asignación inicial |
| 17 — Devolver continuidad del registro confirmado | Origen | Resolución de Configuracion | Registro de Usuario y asignación inicial |

Extremos completos, ya correctos en fuente §5 y guía pasos 16/17:

| Mensaje | Tipo UML | Origen | Destino | Responde a |
| --- | --- | --- | --- | --- |
| Revalidar registro y garantía conjunta | Synchronous Message | Coordinación del registro | Registro de Usuario y asignación inicial | No es reply |
| Devolver continuidad del registro confirmado | Reply Message | Registro de Usuario y asignación inicial | Coordinación del registro | Revalidar registro y garantía conjunta — mensaje 16 |

Mantener ambos dentro de Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada], después de Devolver configuración actual y cambios conocidos (15) y antes del alt Continuidad del registro confirmado. No moverlos a otro operando ni dejar ninguno de sus dos eventos en el padre. No cambiar nombres o Documentation. La responsabilidad de Configuracion ya resuelve/revalida su valor en 14/15; revalidar identidad, vínculos, garantía y facultad del registro corresponde a la responsabilidad de registro en 16/17.

**Contraste conforme restante:** cinco participantes, 40 mensajes en orden vertical/numérico canónico, 17 Synchronous Messages y 23 Reply Messages, cinco Combined Fragments alt y 11 operandos/guardas. Sin mensajes omitidos o adicionales. Documentation de diagrama, cinco participantes, cinco fragmentos, once operandos y 40 mensajes conforme. Nombres, tipos, guardas, anidamiento y pertenencia de ambos eventos de cada mensaje a su operando coinciden. Extremos de los otros 38 mensajes conformes. La exportación no contiene bloque separado de Documentation para Interaction; se informa esa limitación sin tratarla como defecto de un campo editable ausente. Documentation del diagrama sí está exportada y es conforme.

Guía coincide con fuente en propiedades, Documentation local, jerarquía, mensajes, extremos y solicitudes asociadas a replies. Se comprobaron siete caminos excluyentes con replies anidados correctamente y una respuesta terminal por camino. La exportación no ofrece un enlace explícito independiente a la llamada de cada reply; tipo, orden, extremos y operandos permiten contrastar la correspondencia conceptual, conservando como requisito que 17 responda a 16 tras corregir sus extremos. No se acredita un vínculo técnico no exportado.

**Orden funcional:** resolución y valoración preceden a propuesta, confirmación y revalidación. Registro conjunto sólo tras continuidad confirmada, histórico y comprobación conjunta antes de comunicar alta completa. Equivalente, no confirmación e impedimentos no invocan registro nuevo. Persona opcional; Configuracion referencia Rol por defecto pero no materializa UsuarioRol. No fase estable de Usuario sin Rol, alta completa ante parcialidad o rollback supuesto. Histórico independiente de Auditoria y comunicación posterior fallida sin borrar alta válida.

**Inspección visual y activaciones:** nombres y guardas legibles, cinco participantes identificados, operandos y anidamiento diferenciados y mensajes 1–40 en orden. Imagen confirma que 16/17 alcanzan la lifeline de Configuracion; es corrección funcional de extremos, no mero ajuste de activación. Trece formas de activación exportadas; no se exige cantidad fija ni modificar manualmente barras automáticas que no cambien comportamiento o pertenencia. Tras reconectar, conservar activaciones automáticas compatibles y revisar representación resultante.

**Estado y siguiente trabajo:** 0.1 En elaboración. Corregir 16/17 en el modelo editable y enviar nueva imagen y XMI, porque cambia la representación de sus extremos. Recontrastar el conjunto antes de cerrar material; después revisión formal/global con fase En revisión guardada antes de primera consolidación. DA-073 conserva su cierre material independiente. No se modifican fuente o guía funcionales, cuya definición ya es correcta; se añade constancia del contraste. Futura vista CU, cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados.


## 9. Corrección y cierre material

**Cierre material 2026-10-19:** DS-019 — Registrar un Usuario, imagen corregida y fav(20261019-115446).xmi conformes. Extremos 16/17 corregidos; cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas, sin diferencias pendientes. DA-073 conserva cierre §26.231. CU-074, DA-073, DS-019 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.233).

**Entrega corregida:** DS-019 — Registrar un Usuario(1).jpg y fav(20261019-115446).xmi, recibidos el 2026-10-19. Imagen abierta y revisada independientemente; aviso inicial de ruta ausente resuelto mediante lectura directa. El sufijo automático (1) no es error documental. Adjuntos conservados sin modificación. Conformidad limitada a DS-019, no a los demás diagramas del XMI.

**Correcciones cerradas:** 16 — Revalidar registro y garantía conjunta va de Coordinación del registro a Registro de Usuario y asignación inicial. 17 — Devolver continuidad del registro confirmado vuelve de Registro de Usuario y asignación inicial a Coordinación del registro y corresponde a 16. Ambos eventos de cada mensaje permanecen en el operando propuesta confirmada, después de 15 y antes del alt Continuidad del registro confirmado. Resolución de Configuracion conserva su comprobación propia en 14/15. Las dos incidencias de §26.232 quedan resueltas sin cambiar fuente, guía, nombres o Documentation.

**Recontraste completo:** cinco participantes, 40 mensajes, 17 Synchronous Messages y 23 Reply Messages, cinco Combined Fragments alt y once operandos/guardas. Nombres, tipos, extremos y pertenencia de ambos eventos de los 40 mensajes conformes; guardas y anidamiento coinciden con definición. Documentation del diagrama, cinco participantes, fragmentos, operandos y mensajes conforme. Sin mensajes omitidos o adicionales; orden vertical y numeración 1–40 coincidentes. Fuente y guía conservan propiedades locales, Documentation exacta, padres/operandos/posiciones y correspondencia conceptual de replies.

La exportación no proporciona bloque independiente de Documentation de Interaction ni un enlace explícito independiente a la solicitud de cada reply. Se conservan esas limitaciones del formato, sin tratar como defecto un campo editable no exportado o afirmar vínculos técnicos no acreditados. Tipos, orden, extremos y operandos permiten contrastar correspondencia conceptual. Siete caminos estructurales comprobados con replies anidados y una única respuesta terminal por ejecución; no se invoca registro nuevo en equivalente, no confirmación o impedimentos. Registro sólo tras propuesta confirmada/revalidada; histórico y comprobación conjunta antes de comunicar alta completa.

**Revisión visual y activaciones:** los mensajes 16/17 alcanzan la lifeline correcta; nombres íntegros y legibles, cinco participantes, guardas y operandos diferenciados y anidamiento comprensible. Sin recortes ni ajustes gráficos pendientes. Catorce formas de activación exportadas; cantidad no normativa. Se aceptan las barras automáticas de Visual Paradigm conforme a DS-000 §13.11 cuando no alteran mensajes, orden o pertenencia, sin imponer división manual o interpretarlas como duración, método, hilo, bloqueo o transacción. La barra que pueda atravesar gráficamente un mensaje no cambia su extremo real, comprobado mediante XMI.

**Garantía funcional:** Persona opcional y Configuracion como referencia, sin concesión directa de capacidades. El registro conserva Usuario con UsuarioRol inicial efectivo, activo/aplicable, sin fase funcional estable de Usuario sin Rol. Comprobación de conjunto e histórico exigibles antes de respuesta completa; límites no acredita éxito, ausencia de efectos, rollback o estado final válido de Usuario sin Rol. Histórico independiente de Auditoria. Comunicación posterior fallida no borra alta válida. Lifelines conceptuales contextuales, sin clases técnicas o creación gráfica de la instancia Usuario.

**Estado:** material de DS-019 cerrado sin diferencias; §26.232 queda como antecedente resuelto. DA-073 mantiene cierre material independiente. CU-074, DA-073, DS-019 y guías siguen 0.1 En elaboración; siguiente revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. No se requieren más adjuntos mientras no cambien los modelos. Futura vista temática CU, cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados.


**Fase de revisión formal 2026-10-19:** 0.1 — En revisión. Cierres materiales DA-073 §26.231 y DS-019 §26.233 conservados; se comprueba globalmente la unidad con fuentes vigentes antes de decidir primera consolidación, conforme a ARQ-000 §21.18.


## 10. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-19:** CU-074, DA-073, DS-019 y guías DA/DS **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, cierres materiales y revisión formal/global. CU: 45 criterios conformes y tres no aplicables de 48; DA: 40 conformes y tres no aplicables de 43; DS: 44 conformes y uno no aplicable de 45. Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste temáticos futuros (§26.234).

**Fase y normas:** fuentes CU/DA/DS y guías DA/DS guardadas como 0.1 En revisión antes de completar comprobaciones y decidir primera consolidación 1.0. Aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1/7.2.2/13.11/17, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Cierres materiales §26.231/26.233 no sustituyen revisión global. Notas anteriores conservadas como antecedentes y sustituidas operativamente por este cierre.

**Fuentes activas y objetivo:** DOM-001 Usuario/Persona/UsuarioRol/Configuracion, DOM-003 §§12.1–12.3/12.7/12.9 y DC-001 §§7.1–7.3/8.1 sustentan identidad de acceso distinta de Persona opcional y asignaciones. RF-SEG-001/RN-SEG-002 y PRC-016 §8.17 exigen Rol por defecto efectivo al crear Usuario; este CU concreta procedimiento administrativo sin atribuir a esas fuentes un registro íntegro ya definido. Actor administrativo atribuido expresamente por CU-000 §9.5 bis bajo facultad específica. CU-066 a CU-073 actúan sobre sujetos existentes y no duplican alta inicial.

**Persona e identidad:** Persona 0..1 — 0..1 Usuario, Usuario 1 — 1..* UsuarioRol y Rol 1 — 0..* UsuarioRol; UsuarioRol clase ordinaria con asociaciones. Persona no es precondición universal ni Actor secundario sin interacción. Si se propone, debe existir e identificarse/admitirse, respetando vínculos sin crear, fusionar o desvincular silenciosamente. No derivar Alumno/Instructor, Rol o autorización de identidad personal. Información esencial de identidad, legitimidad o alcance desconocida impide propuesta, sin email/username universales, políticas globales o campos técnicos inventados.

**Configuracion y garantía:** RF-CFG-001/002, RN-CFG-001/002/007 y DOM-003 §§12.1–12.3 distinguen asignación de Configuracion y resolución por valor: específica explícita o general 1 como fallback de ausencia cuando corresponda a Empresa. No inventar pertenencia global o relación directa Usuario–Empresa. Contexto, referencia, Rol existente y aptitud deben estar sustentados; nombre, cantidad de Permisos o mera referencia no acreditan UsuarioRol efectivo. No catálogo obligatorio de capacidades, Rol nuevo o configuración alterada para compensar.

Alta completa exige Usuario y UsuarioRol inicial efectivo del Rol por defecto con Estado activo, ámbito/vigencia/efecto aplicables e histórico exigibles. No fase funcional estable de Usuario creado sin Rol ni asignación diferida al Administrador. Registro conjunto expresa obligación funcional sin imponer orden físico de escrituras, transacción, atomicidad técnica o rollback. Parcialidad/fallo/indeterminación conserva hechos/límites sin éxito ficticio, ausencia absoluta de efectos, reversión supuesta o aceptación de Usuario sin Rol como estado final válido. Actor administrativo y origen automático de aplicación inicial diferenciados, sin actor ficticio. Concesiones posteriores mantienen CU-066 y sus facultades.

**Equivalente, propuesta y continuidad:** mismo Usuario y condiciones pretendidas, Persona pertinente, asignación inicial efectiva e histórico realmente conservados para reconocer equivalente completo. Nombre/email, otro Usuario de una Persona o UsuarioRol aislado no basta. No duplicar cuentas, activar, dar Roles, resetear credenciales o reparar antecedentes para fabricar equivalente; mantenimiento separado. Presentar identidad/vínculo opcional, contexto, Rol/asignación, condiciones/efecto y límites antes de confirmación expresa de alta nueva. No confirmación no aplica. Revalidar facultad, fuentes/contexto, identidad/vínculos, configuración/Rol y condiciones/equivalencia inmediatamente antes de actuar. Cambio esencial, conflicto, equivalente surgido o desconocimiento esencial impide propuesta anterior; otra exige valoración/confirmación propias. Confirmación no suple reglas o facultades ausentes.

**Acceso, temporalidad e histórico:** alta no autentica, abre sesión o habilita funcionalidad por sí sola. Autorización sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones; RF-SEG-003/CU-001 y CU-003/004/005 mantienen objetivos propios. No se inventan secretos por defecto, mecanismos/canales de acreditación, invitación, algoritmos o entrega de credenciales; una condición indispensable desconocida impide. Aclarada editorialmente la frase de CU §2 sobre acceso para expresar sin ambigüedad que el registro no abre sesión ni concede acceso irrestricto, sin cambio de campos UML.

RF-SEG-002/RN-SEG-005 y RN-AUD-001/002/003/004 conservan fundamento configurado aplicado, procedencia, identidad/vínculo, asignación, condiciones, Fechas, origen, actor y resultado sin reconstruir pasado desde valores actuales. Auditoria complementa y no sustituye histórico. RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional de marca técnica con naturaleza/precisión, multiplicidad e histórico; Estado de Usuario distinto de UsuarioRol, vigencia y efecto. Tipo sólo cuando proceda por RF-CFG-005/RN-CFG-009, sin ramas fijas o unicidad general por Tipo. Comunicación posterior fallida no borra alta válida. RF-000/DOM-002 siguen 0.9 En revisión.

**Histórico y procedencia:** H2, inventario y Relaciones_Unificadas.md, Clases 33 Persona, 36 Rol, 46 Usuario §§9.1–9.6 y 47 UsuarioRol §§10.1–10.6. Histórico de Usuario contiene Persona obligatoria y validación pendiente de opcionalidad; prevalecen fuentes activas con asociación opcional. No importar email/username universales, restricciones/índices/tablas, ramas Tipo fijas, unicidad técnica por pareja o asignador nulo como dispensa. IFH/IFAR conserva procedencia sin nueva fuente externa ni cambios; IFNT/IFFT no autoriza inventar política de cuentas. Unidad comprensible desde fuentes activas sin consulta histórica obligatoria.

**DA y DS:** DA-073 conserva 33 nodos, dos particiones, 41 flujos, nueve decisiones, dos Merge y 18 guardas. Once recorridos comprobados, todos los nodos alcanzables con continuación a Fin: registro sólo tras facultad, identidad/vínculo, configuración/Rol, admisibilidad, presentación, confirmación/revalidación. Equivalente/no confirmación/impedimento no registran. Fundamento e histórico antes de completitud; cuatro comunicaciones finales. Sin concurrencia, bucle o interrupción. Fuente y guía coinciden en propiedades, Documentation y conexiones locales. Imagen y fav(10).xmi conformes en §26.231, DA §5.

DS-019 conserva cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas. Siete recorridos con replies anidados y una respuesta terminal por ejecución. Coordinación, resolución de Configuracion, registro/asignación inicial e histórico son responsabilidades conceptuales; no clases técnicas o instancia Usuario creada gráficamente. Lifelines contextuales independientes por DS-000 §7.2.2, Actor canónico reutilizado. Registro tras confirmación/revalidación, histórico y comprobación conjunta antes de respuesta completa. Operandos y ambos eventos de cada mensaje conformes; extremos 16/17 corregidos y contrastados con imagen y fav(20261019-115446).xmi en §26.233, DS §9. Activaciones automáticas compatibles aceptadas sin cantidad fija o semántica técnica inferida.

El XMI no ofrece bloque separado de Documentation de Interaction ni enlace técnico explícito independiente a llamada de reply; límites conservados sin defecto ficticio o acreditación no exportada. Correspondencia conceptual de replies contrastada por tipos/orden/extremos/operandos y árbol canónico. Revisión visual independiente de DA y DS, sin extenderla al resto de sus XMI. No cambia nombre, Documentation exacta, tipo, extremo, guarda o anidamiento; no se requieren nuevas exportaciones por esta revisión documental.

**Guías y revisión global:** guías locales subordinadas según NOM-004 con Documentation exacta y propiedades junto a cada elemento. Guía DA con 33 pasos/41 conexiones; guía DS con participantes, mapa previo completo, padres/operandos/posiciones y 40 pasos con llamadas de replies. Guía CU con Actor, Use Case y Association coincidentes, revisión documental completada; materialización/contraste de futura vista temática pendientes sin acreditarlos por DA/DS. Sin UCD individual aislado o include/extend por compartir garantía. No nuevos paquetes/clases técnicos.

Comprobados propósito, alcance, estructura, coherencia interna/transversal, fuentes, referencias, dependencias, rutas/enlaces, términos, ejemplos, pendientes, cabeceras, fechas, estados/versiones y trazabilidad según ARQ-000 §21.18. Matrices literales con evidencia en CU-074 §12, DA-073 §6 y DS-019 §10. Índices e inventario actualizados. Cierres anteriores, futura vista CU, restantes objetivos y pausa DC-031 independientes; no se inicia implementación técnica, atributos, métodos o datos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | §1 justifica coordinación temporal de configuración, registro con garantía e histórico antes de respuesta completa. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-074 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y §§1/6: DA-073, RF/RN, PRC-016, DOM, DC-001 y normas identificados. |
| 4 | cuando se utilice documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y su contenido se valida frente a las fuentes vigentes responsables; | Conforme | CU §7 y DS §6: H2 apoyo; no se importa obligatoriedad de Persona o unicidad técnica histórica. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel conceptual o de análisis. |
| 6 | los participantes tienen responsabilidades comprensibles; | Conforme | §2: cinco participantes con responsabilidades y Documentation comprensibles. |
| 7 | los actores reutilizan el modelo UML vigente; | Conforme | Actor canónico Administrador del Sistema con Documentation general exacta, contrastado en §9. |
| 8 | no se inventan clases, servicios, componentes o responsabilidades técnicas sin justificación; | Conforme | §§2/6: cuatro lifelines conceptuales sin clases, servicios, repositorios o transacciones inventados. |
| 9 | los conceptos utilizados no se convierten automáticamente en lifelines; | Conforme | §6: Usuario, Persona, Rol y demás conceptos no se convierten automáticamente en lifelines. |
| 10 | los mensajes expresan intención adecuada al nivel representado; | Conforme | §5: 40 mensajes expresan solicitudes, hechos, condiciones y respuestas conceptuales. |
| 11 | los self-messages están justificados por una interacción interna temporalmente relevante; | No aplicable | No self-message; no se necesita interacción interna adicional para sintetizar el resultado. |
| 12 | los replies conceptuales representan respuestas directas y no simples mensajes en dirección contraria; | Conforme | §§5/6: 23 replies directos con llamadas previstas, extremos y orden; pila anidada comprobada en siete caminos. |
| 13 | el orden temporal resulta comprensible; | Conforme | §3 y guía §§2–4: facultad/contexto, propuesta/confirmación, revalidación, registro, histórico/comprobación y respuesta. |
| 14 | las alternativas relevantes están representadas cuando aportan claridad; | Conforme | §4: facultad, admisibilidad/equivalencia, confirmación, continuidad y resultado diferenciados. |
| 15 | los `alt`, `opt`, `loop` y demás Combined Fragments se utilizan conforme a su significado; | Conforme | Cinco alt de selección excluyente, sin loop/opt/par/break o concurrencia supuestos. |
| 16 | las guardas expresan condiciones funcionales comprensibles; | Conforme | §4: once guardas funcionales con significado y Documentation de operandos. |
| 17 | los operandos funcionalmente vacíos no contienen mensajes artificiales de relleno; | Conforme | Cada operando tiene interacción funcional pertinente, sin mensajes artificiales de relleno. |
| 18 | los fragmentos anidados pertenecen estructuralmente al operando correcto; | Conforme | §9: XMI confirma anidamiento y pertenencia de ambos eventos de cada mensaje al operando correcto. |
| 19 | las repeticiones estructurales intencionadas se distinguen de duplicaciones accidentales; | Conforme | Conservaciones/comunicaciones repetidas son ramas excluyentes con motivos distintos, no ejecución acumulativa. |
| 20 | los errores y excepciones significativos están correctamente diferenciados; | Conforme | §6: facultad, propuesta impedida, no confirmación, cambio esencial y límites después de posibles efectos separados. |
| 21 | el Resultado funcional se mantiene diferenciado del estado efectivo, trazabilidad, incidencia y comunicación cuando corresponda; | Conforme | §6: hechos de registro, UsuarioRol, histórico, incidencia y comunicación diferenciados; límites no son éxito o rollback. |
| 22 | no se mezclan innecesariamente niveles conceptual, de diseño y técnico; | Conforme | §6: nivel conceptual sin orden físico, atomicidad, duración de activación o diseño técnico inferidos. |
| 23 | la trazabilidad con `CU`, `DA`, `PRC`, `RF`, reglas, `DOM`, `ARQ` o `ADR` resulta suficiente; | Conforme | §§1/6 y CU §7: trazabilidad a CU/DA, RF/RN, PRC-016 §8.17, DOM/DC y normas. |
| 24 | las transformaciones entre `CU`, `DA` y `DS` conservan el significado funcional sin exigir correspondencia uno a uno; | Conforme | CU §7, DA §3 y DS §§3/6: mismo significado sin correspondencia uno a uno entre nodos y mensajes. |
| 25 | la materialización UML no contradice la fuente canónica; | Conforme | §9: imagen y XMI corregidos conformes a definición canónica, incluidos extremos 16/17. |
| 26 | los elementos existentes del modelo se reutilizan cuando corresponde; | Conforme | §6: Actor general reutilizado; lifelines contextuales independientes de otros DS según §7.2.2 del marco. |
| 27 | no existe duplicidad injustificada de actores u otros elementos UML; | Conforme | Cinco participantes sin Actor por destinatario, Persona, Rol, Configuracion o Auditoria. |
| 28 | la representación no depende de tecnologías todavía no decididas; | Conforme | §6: sin framework, almacenamiento, cola, bloqueo, sesión o tecnología impuesta. |
| 29 | el diagrama aporta información adicional respecto de la especificación textual; | Conforme | Explicita quién resuelve configuración, quién registra el conjunto, quién conserva y quién comprueba antes de responder. |
| 30 | la documentación necesaria para cada elemento UML está disponible durante su creación; | Conforme | §§1/2/4/5: Documentation exacta de diagrama, participantes, fragmentos, operandos y mensajes disponible. |
| 31 | la guía de construcción permite reproducir el diagrama mediante lectura lineal, sin búsquedas documentales repetitivas ni necesidad de memorizar códigos auxiliares; | Conforme | Guía §§1–4: preparación, mapa, fragmentos y 40 pasos con información local suficiente. |
| 32 | todo mensaje y reply posee ubicación estructural explícita, aunque se encuentre a nivel principal; | Conforme | Cada mensaje/reply declara ruta estructural completa, incluido Nivel principal. |
| 33 | todo mensaje y reply posee posición relativa suficiente respecto de mensajes y Combined Fragments vecinos; | Conforme | Cada mensaje y fragmento declara posición anterior/posterior mediante nombres humanos. |
| 34 | la ausencia de ubicación nunca se utiliza como convención implícita de `nivel principal`; | Conforme | Nivel principal declarado expresamente; no se interpreta la omisión como ubicación. |
| 35 | cuando existan Combined Fragments, la guía incluye antes de su construcción un mapa visual textual completo de jerarquía, operandos, anidamientos y orden relativo; | Conforme | Guía §2 contiene mapa completo antes de construir fragmentos en §3. |
| 36 | el mapa visual utiliza nombres humanos y su sangría corresponde con la pertenencia estructural que deberá materializarse en Visual Paradigm; | Conforme | Mapa con nombres humanos y sangría fiel a jerarquía de alt y operandos. |
| 37 | cada Combined Fragment anidado identifica explícitamente padre, operando padre y posición relativa, sin depender de expresiones ambiguas; | Conforme | Guía §3: cada fragmento anidado identifica padre, operando y posición relativa. |
| 38 | toda referencia operativa a participantes, mensajes, replies, Combined Fragments u otros elementos utiliza su nombre humano y deja el código, cuando exista, como referencia auxiliar; | Conforme | Participantes, mensajes y fragmentos con nombres legibles; E01–E40 sólo referencias auxiliares. |
| 39 | cada paso de construcción incorpora localmente la `Documentation` exacta y los datos de posición, origen/destino, guarda, anidamiento o tipo necesarios según el elemento; | Conforme | Guía: Documentation y propiedades locales de cinco participantes, cinco fragmentos/once operandos y 40 mensajes; replies con solicitud. |
| 40 | los checkpoints se agrupan en bloques amplios y significativos y describen con nombres humanos qué se comprueba; | Conforme | Guía §5: checkpoints agrupados en participantes/contexto, propuesta/confirmación/revalidación, registro/resultado y alternativas. |
| 41 | cuando la estructura sea suficientemente compleja, el XMI confirma la pertenencia estructural esperada; | Conforme | §9: fav(20261019-115446).xmi confirma padres/operandos y ambos eventos de los mensajes, además de tipos/extremos. |
| 42 | la apariencia gráfica no se utiliza como sustituto de la comprobación estructural cuando exista ambigüedad; | Conforme | §9: revisión visual independiente; XMI confirma los extremos corregidos y estructura real. |
| 43 | la materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica; | Conforme | §9: correspondencia fuente/guía/imagen/XMI cerrada, con límites explícitos del formato para Documentation de Interaction y vínculo técnico de reply. |
| 44 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DS-019 y nombre físico/ruta estables conforme a NOM-001. |
| 45 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DS e inventario §26.234 reflejan DS-019 y guía 1.0 Consolidados. |

## 11. Corrección de Actor a Gestor

**Corrección funcional 2026-10-27 (§26.434), por indicación expresa del responsable del proyecto:** el Actor de **Registrar un Usuario (CU-074)** es **Gestor**, bajo facultad específica de registro. Las ocho actuaciones de asignación, baja, modificación de condiciones y reactivación de Roles/Permisos (CU-066–073) conservan **Administrador del Sistema**. Registrar Usuario no concede al Gestor facultad para administrar esas asignaciones.

Se mantiene la asignación inicial automática y efectiva del Rol por defecto resuelto desde Configuracion como parte del resultado conjunto del alta; no selección discrecional de otro Rol ni alta completa sin Rol. Persona sigue opcional; su alta complementaria CU-075 también requiere la facultad específica correspondiente del Gestor. Una facultad no se presupone por disponer de la otra. No autorregistro o cambio de política de autenticación, sesiones, Roles o Permisos.

La corrección se propaga por impacto real a CU-074, DA-073, DS-019 y sus guías, además de la guía temática e índices. Los documentos previamente Consolidados mantienen estado, con incremento menor compatible; no nueva primera consolidación. Las guías CU-074 y temática permanecen 0.1 En elaboración. Los cierres y matrices antiguos se conservan como antecedentes de la versión anterior, no como evidencia de la nueva atribución. **Pendiente contraste material del cambio de Actor/partición/participante con imágenes actualizadas de DA-073/DS-019 y XMI; no se afirma cerrado por editar documentos.**

**Cambio en Visual Paradigm — DS-019:** sustituir la representación/participante externo Administrador del Sistema por el **Gestor canónico existente**, con su Documentation general. Conservar los otros cuatro participantes, los 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas, su orden y anidación. Mantener como origen/destino del participante 1 los mismos 12 mensajes E01/E04/E05/E12/E13/E24/E25/E28/E31/E34/E37/E40, ahora asociados a Gestor; conservar correspondencia de replies. Comprobar en XMI que la representación y los extremos remiten a Gestor, sin limitarse a cambiar una etiqueta gráfica ni renombrar el Actor compartido Administrador del Sistema. No imponer cambios a activaciones automáticas.

**Versión/estado vigentes: 1.1 — Consolidado.

## 12. Contraste material del cambio de Actor y vistas

**Contraste material 2026-10-28 (§26.435):** inspeccionadas las cuatro imágenes y fav(2).xmi. Resultado separado por alcance:

| Alcance | Dictamen |
| --- | --- |
| Registro de Usuarios y asignaciones de Rol | Conforme: cinco Use Cases/cinco Association, Gestor sólo con Registrar un Usuario y Administrador del Sistema con los otros cuatro objetivos. |
| Asignaciones de Permiso a Rol | Conforme: cuatro Use Cases/cuatro Association con Administrador del Sistema. |
| DA-073 — cambio a Gestor | Conforme: partición Gestor y Documentation actualizada, 33 nodos, dos particiones, 41 flujos y 18 guardas sin diferencias. |
| DS-019 — Actor, textos y mensajes | Conforme: Gestor canónico reutilizado, cinco participantes, 40 mensajes, 17 síncronos/23 replies, cinco alt/11 operandos, nombres, Documentation, extremos, tipos y numeración coincidentes. |
| DS-019 — pertenencia de mensajes a operandos | Pendiente: los 37 mensajes E04–E40 tienen sus 74 eventos de envío/recepción al nivel principal de la Interaction, fuera de los operandos requeridos. E01–E03 sí corresponden al nivel principal. |

**Cierre material de vistas y DA:** las dos vistas UCD tienen nombres, Documentation de diagramas/Actores/Sistema/casos/asociaciones, extremos gráficos/semánticos, pertenencia y unicidad conformes. Dos identidades Actor con tres apariciones, nueve casos/nueve asociaciones, Sistema compartido. Modelo global: tres Actores, 45 Use Cases y 46 Association Actor–Use Case; las 172 Association totales incluyen relaciones de clases. Identidades/nombres y extremos anteriores conservados en el alcance UCD comprobado. DA-073 conserva nodos, tipos, nombres, Documentation, pertenencias, conexiones y guardas; Gestor ocupa la partición antes administrativa y los mismos cinco nodos. Imágenes legibles, sin corrección gráfica esencial conocida.

**Incidencia única de DS-019:** los cinco fragmentos y sus 11 operandos conservan nombres, Documentation, guardas y anidación. Sin embargo, los eventos de los mensajes ya no son hijos de sus operandos: los 80 eventos del diagrama están al nivel principal, frente a 74 dentro de operandos y seis principales en la exportación anterior. La pertenencia semántica no coincide con su posición visual. Son 37 mensajes afectados, no 74 errores funcionales diferentes. El cambio a Gestor está bien aplicado; no hace falta renombrar otro Actor o rehacer los textos. Se conserva la flexibilidad de activaciones automáticas de Visual Paradigm.

**Acción:** reasociar los mensajes E04–E40 y ambos eventos de cada uno a sus operandos según jerarquía canónica; mantener E01–E03 en nivel principal. Usar el bloque de corrección de la guía DS-019 para la ruta completa de cada grupo. Guardar y exportar XMI actualizado. Si nombres/disposición no cambian, las imágenes actuales sirven y no es preciso repetirlas. No corregir manualmente el XMI aportado como si eso acreditara el modelo de Visual Paradigm.

**Estados:** guía conjunta y CU-074 siguen 0.1 En elaboración; fuentes CU-074 1.2, DA-073/DS-019 y guías DA/DS 1.1 conservan Consolidado sin democión. Se cierra el impacto material de DA-073 y las dos vistas, pero no la nueva realización material de DS-019 ni el conjunto de propagación §26.434. Revisión formal/global de la guía conjunta y guías CU posterior, con fase En revisión guardada antes de primera consolidación. Las ocho operaciones de Roles/Permisos mantienen Administrador del Sistema; Rol por defecto configurado y garantías de registro no cambian.

**Evidencias:** DA-073 — Registrar un Usuario(1).jpg, libfile_1115bc82d9288191ad7daeb7d618fe1b; DS-019 — Registrar un Usuario(2).jpg, libfile_a6473e413b0c819197982cc7784a1f0b; Registro de Usuarios y asignaciones de Rol.jpg, libfile_0d8585181c288191a949da84ba395f21; Asignaciones de Permiso a Rol.jpg, libfile_35dbebea14c481918d0dedc32aa2e224; fav(2).xmi, libfile_408f9161333c8191be403f5b57db5159. SHA-256 XMI: acc320139170b043e05761385138cadd4b9c4a65f954274b0305fa681396b9c2. Archivos recibidos conservados sin modificar. Sufijos automáticos de archivos sin significado de error documental.


**Corrección secuencial de pertenencia — DS-019:** conservar los marcos, guardas y mensajes existentes. Reubicar semánticamente cada mensaje y sus eventos de envío y recepción bajo el operando final de la ruta completa indicada. Las rutas comparten los fragmentos existentes; no crear copias de marcos u operandos. Comprobar que cada mensaje tiene un único envío/recepción y conserva extremos, tipo síncrono/reply, orden y Documentation. E01–E03 permanecen fuera de fragmentos.

| Mensajes (números visibles) | Ruta completa al operando de destino |
| --- | --- |
| 01–03 | Nivel principal |
| 04–11 | Facultad inicial de registro [facultad inicial suficiente] |
| 12–13 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] |
| 14–17 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] |
| 18–23 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] |
| 24 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] → Resultado conjunto del registro [registro y garantía exigibles conservados] |
| 25 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto confirmado aún admisible] → Resultado conjunto del registro [conservación esencial incompleta o indeterminada] |
| 26–28 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada] → Continuidad del registro confirmado [conjunto sin continuidad admisible] |
| 29–31 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta no confirmada] |
| 32–34 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [registro equivalente completo] |
| 35–37 | Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [propuesta impedida o indeterminada] |
| 38–40 | Facultad inicial de registro [facultad inicial no acreditada] |

**Comprobación final del bloque:** 40 mensajes, 80 eventos; seis eventos de E01–E03 al nivel principal y los otros 74 bajo sus operandos canónicos. Cinco alt y 11 guardas sin cambios, con anidación original. Gestor sigue participante 1; los cuatro internos y correspondencias de replies se conservan. Reexportar desde el proyecto guardado para comprobar pertenencia real; una línea visualmente contenida en un marco no confirma por sí sola su propietario semántico. No cambiar activaciones automáticas para forzar la comprobación.



## Cierre material de la pertenencia a operandos — 2026-10-28

**Evidencia recibida:** fav(5).xmi, recibido el 2026-10-28, SHA-256 `70d15b00c2f7b62c5ced04a0a997fd204d511056b52f3d9aa6638c2e8781459e`. Adjunto inspeccionado sin modificarlo; el sufijo automático no es error de nomenclatura. Se mantienen las imágenes contrastadas en §26.435, sin solicitar otra captura para acreditar la pertenencia interna.

**DS-019: conforme sin diferencias.** Cinco participantes, incluido Gestor canónico; 40 mensajes (17 síncronos y 23 replies), cinco fragmentos alt y 11 operandos/guardas. Contrastados nombres, Documentation, tipos, extremos, numeración, jerarquía de fragmentos y ruta completa de ambos eventos de cada mensaje. E01–E03 conservan sus seis eventos en la Interaction principal; E04–E40 conservan sus 74 eventos dentro de los InteractionOperand previstos. Verificado también por el padre XML directo de cada evento. No faltan ni sobran mensajes. No se impone una cantidad fija o ajuste de las activaciones automáticas.

**Preservación del alcance relacionado:** DA-073 conserva 33 nodos, dos particiones, 41 flujos y 18 guardas, sin diferencias. Las dos vistas administrativas conservan sus nueve casos y nueve asociaciones, con Gestor para Registrar un Usuario y Administrador del Sistema para las ocho actuaciones sobre asignaciones de Rol y Permiso, sin diferencias. No se extiende esta conformidad a los demás diagramas del XMI.

**Resultado y continuidad:** incidencia de §26.435 cerrada. CU-074 permanece 1.2 Consolidado; DA-073/DS-019 y guías DA/DS permanecen 1.1 Consolidados. Guías de casos de uso y guía conjunta permanecen 0.1 En elaboración, pendientes de revisión formal/global y fase En revisión guardada antes de su primera consolidación. RF-000/DOM-002 y la pausa de DC-031 siguen independientes. No se crea ningún CU, DA o DS ni se inicia implementación técnica.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
