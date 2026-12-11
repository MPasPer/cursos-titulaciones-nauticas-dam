# DS-018 — Dar de baja una asignación de Rol a un Usuario

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-018 — Dar de baja una asignación de Rol a un Usuario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-018 — Dar de baja una asignación de Rol a un Usuario |
| **Identificador** | DS-018 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-16 |
| **Última revisión** | 2026-10-17 |
| **Descripción** | Representa la coordinación conceptual de una baja de UsuarioRol entre responsabilidad administrativa, resolución de Configuracion, asignaciones e histórico de seguridad, haciendo explícitas la confirmación y revalidación y la garantía de la asignación por defecto efectiva anterior a la baja, con resultados, impedimentos y límites diferenciados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-067 · DA-066 · DS-018 |
| **Dependencias** | CU-067 §§2–7 · DA-066 §§2/3 · RN-SEG-001/002/003/004/005 · RF-SEG-001/002 · DOM-003 §§12.1/12.3/12.9 · PRC-016 §§8.17/8.20/9.5/8.43–8.47 · RN-AUD-001/002/003/004 · RF-CAL-001/006 |
| **Palabras clave** | UsuarioRol, Rol por defecto, Configuracion, baja, garantía, replies, histórico |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.


**Contraste material cerrado 2026-10-17:** imagen DS-018 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(20261017-112754).xmi conformes. Cinco participantes, 50 mensajes —22 síncronos y 28 replies—, siete alt y quince guardas. Extremos 16/17 y seis Documentation corregidos; pertenencia estructural de ambos eventos de los mensajes conforme. Barras de activación automáticas aceptadas como presentación conceptual, sin cantidad fija exigible ni cambios de comportamiento. DS-018 y guía mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.202).

**Fase de revisión formal abierta 2026-10-17:** 0.1 — En revisión. El cierre material de §26.202 se conserva como antecedente; se inicia la comprobación global frente a fuentes vigentes, DS-000 §17 y ARQ-000 §21.18 antes de decidir la primera consolidación. Los estados indicados en notas fechadas anteriores corresponden a sus respectivas fases.

**Primera consolidación 2026-10-17:** DS-018 y su guía **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global completada. Los 45 criterios de DS-000 §17 resultan conformes, con evidencia individual en DS-018 §12. Contraste material cerrado con la imagen corregida y fav(20261017-112754).xmi. Este estado sustituye los pendientes de DS-018 de las notas anteriores (§26.203).

---

## Índice

- [1. Propósito, alcance y justificación](#1-propósito-alcance-y-justificación)
- [2. Identificación y fuentes](#2-identificación-y-fuentes)
- [3. Participantes y responsabilidades](#3-participantes-y-responsabilidades)
- [4. Jerarquía y orden de interacción](#4-jerarquía-y-orden-de-interacción)
- [5. Fragmentos y operandos canónicos](#5-fragmentos-y-operandos-canónicos)
  - [Facultad inicial de baja](#facultad-inicial-de-baja)
  - [Admisibilidad y equivalencia de baja](#admisibilidad-y-equivalencia-de-baja)
  - [Confirmación de la propuesta conjunta](#confirmación-de-la-propuesta-conjunta)
  - [Continuidad de la propuesta confirmada](#continuidad-de-la-propuesta-confirmada)
  - [Situación de la asignación por defecto](#situación-de-la-asignación-por-defecto)
  - [Garantía efectiva antes de baja](#garantía-efectiva-antes-de-baja)
  - [Resultado conjunto](#resultado-conjunto)
- [6. Mensajes y replies canónicos](#6-mensajes-y-replies-canónicos)
- [7. Semántica, límites y correspondencia](#7-semántica-límites-y-correspondencia)
- [8. Activaciones y construcción por bloques](#8-activaciones-y-construcción-por-bloques)
- [9. Validación y estado](#9-validación-y-estado)
- [10. Revisión material inicial](#10-revisión-material-inicial)
- [11. Corrección y cierre material](#11-corrección-y-cierre-material)
- [12. Revisión formal y global y primera consolidación](#12-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Propósito, alcance y justificación

Derivado de [CU-067](../../05-casos-uso/CU-01-seguridad-acceso/CU-067-Dar-de-baja-una-asignacion-de-Rol-a-un-Usuario.md) y [DA-066](../DA-diagramas-actividad/01-seguridad-y-acceso/DA-066-Dar-de-baja-una-asignacion-de-Rol-a-un-Usuario.md). Hace explícita la coordinación temporal de propuesta, Configuracion, garantía de la asignación por defecto, baja e histórico. El Rol por defecto puede conservarse o intentarse establecer antes de la baja; si luego no se acredita continuidad, no se invoca la baja y tampoco se afirma ausencia de efectos del establecimiento.

Reevaluación acordada con el usuario 2026-10-16 conforme a DS-000 §§5/6.1. Sustituye la conclusión anterior de ausencia de colaboración adicional: las responsabilidades conceptuales ya están sustentadas en CU-067, RN-SEG-002 y PRC-016 §8.17. No se necesitan sistemas externos ni clases técnicas para justificar lifelines. CU-068/DA-067 mantiene su evaluación de DS sin nuevo diagrama por ahora.

## 2. Identificación y fuentes

| Campo específico | Valor |
| --- | --- |
| Nombre del Sequence Diagram y de su Interaction | DS-018 — Dar de baja una asignación de Rol a un Usuario |
| Tipo UML | Sequence Diagram / Interaction |
| Nivel | Conceptual o de análisis |
| Fuente principal | CU-067 §§2–7 |
| Fuente de flujo | DA-066 §§2/3 |
| Materialización | Acreditada por imagen y XMI de 2026-10-17; contraste material cerrado en §11 |
| Guía específica | DS-018-Implementacion-Visual-Paradigm.md (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-secuencia/DS-018-Implementacion-Visual-Paradigm.md`) |

Fuentes responsables: RF-SEG-001/002, RN-SEG-001/002/003/004/005, DOM-001 UsuarioRol/Configuracion y DOM-003 §§12.1/12.3/12.9, PRC-016 §§3.4/4.5/8.17/8.20/8.43–8.47/9.5, DC-001 y RN-AUD-001/002/003/004. RF-CAL-001/006 para Fecha. RF-000 y DOM-002 conservan En revisión; este derivado no cambia su estado. Decisión sobre valores por defecto en inventario §26.192 e inicio del DS §26.199.

**Documentation exacta del diagrama y de la Interaction:**

> Representa la coordinación conceptual de una baja de UsuarioRol entre responsabilidad administrativa, resolución de Configuracion, asignaciones e histórico de seguridad, haciendo explícitas la confirmación y revalidación y la garantía de la asignación por defecto efectiva anterior a la baja, con resultados, impedimentos y límites diferenciados.

## 3. Participantes y responsabilidades

Orden horizontal de izquierda a derecha: Administrador del Sistema, Coordinación de la baja, Resolución de Configuracion, Asignaciones de seguridad e Histórico de seguridad. Actor canónico reutilizado; su Documentation general no se sustituye por texto de esta interacción. Las cuatro lifelines conceptuales no son clases, servicios, repositorios o transacciones. Configuracion no añade un eslabón de autorización, y el histórico no se reduce a Auditoria.

| Participante | Naturaleza | Documentation exacta |
| --- | --- | --- |
| Administrador del Sistema | Actor reutilizado | Actor funcional externo que actúa bajo el contexto administrativo correspondiente para iniciar y realizar actuaciones de administración del Sistema que requieran dicha responsabilidad, sin que su condición implique por sí misma autorización universal ni equivalencia con otros papeles funcionales que pueda desempeñar la misma persona. |
| Coordinación de la baja | Lifeline conceptual | Responsabilidad conceptual que coordina la propuesta manual de baja, integra facultad, Configuracion y asignaciones, solicita confirmación, ordena la garantía de la asignación por defecto antes de la baja y determina el resultado a partir de hechos e histórico conservados, sin representar un controlador o transacción. |
| Resolución de Configuracion | Lifeline conceptual | Responsabilidad conceptual que resuelve la Configuracion aplicable y el Rol por defecto con su fundamento y límites, y permite revalidar ese valor antes de actuar; no concede Permisos ni sustituye UsuarioRol o el modelo interno de Configuracion. |
| Asignaciones de seguridad | Lifeline conceptual | Responsabilidad conceptual que comprueba facultad, sujetos, condiciones y asignaciones aplicables, conserva la garantía de la asignación por defecto y aplica la baja confirmada sólo cuando procede, devolviendo efectos conocidos e incertidumbres sin representar repositorio o servicio técnico. |
| Histórico de seguridad | Lifeline conceptual | Responsabilidad conceptual que conserva e interpreta información funcional exigible de la baja y de la garantía de la asignación por defecto, con situaciones, Fechas, origen y actor y límites de conservación, independientemente de Auditoria y sin deducir el pasado del Estado actual. |

## 4. Jerarquía y orden de interacción

Cinco participantes, 50 mensajes: 22 Synchronous Messages (incluido un self-message justificado) y 28 Reply Messages. Siete Combined Fragments alt y 15 operandos/guardas. Sin loop, opt, par, break, destrucción o creación de lifelines.

Mapa completo: sangría expresa pertenencia al operando, no proximidad visual. Cada mensaje pertenece explícitamente a su contexto; ambos extremos deben estar dentro del mismo operando declarado. Los alt anidados no son hermanos por compartir anchura gráfica.

- Solicitar baja de una asignación — Administrador del Sistema → Coordinación de la baja.
- Comprobar facultad y contexto inicial — Coordinación de la baja → Asignaciones de seguridad.
- Devolver facultad y contexto permitido — Asignaciones de seguridad → Coordinación de la baja.
- **alt — Facultad inicial de baja**
  - **[facultad inicial suficiente]**
    - Solicitar condiciones de la baja — Coordinación de la baja → Administrador del Sistema.
    - Aportar condiciones de la baja — Administrador del Sistema → Coordinación de la baja.
    - Recuperar asignación, reglas y antecedentes — Coordinación de la baja → Asignaciones de seguridad.
    - Devolver contexto de asignaciones — Asignaciones de seguridad → Coordinación de la baja.
    - Resolver Rol por defecto configurado — Coordinación de la baja → Resolución de Configuracion.
    - Devolver Rol por defecto y fundamento — Resolución de Configuracion → Coordinación de la baja.
    - Valorar propuesta de baja y garantía — Coordinación de la baja → Asignaciones de seguridad.
    - Devolver admisibilidad y equivalencia — Asignaciones de seguridad → Coordinación de la baja.
    - **alt — Admisibilidad y equivalencia de baja**
      - **[propuesta nueva admisible]**
        - Presentar baja y garantía de la asignación por defecto — Coordinación de la baja → Administrador del Sistema.
        - Confirmar o no confirmar la propuesta — Administrador del Sistema → Coordinación de la baja.
        - **alt — Confirmación de la propuesta conjunta**
          - **[propuesta confirmada]**
            - Revalidar Rol por defecto aplicable — Coordinación de la baja → Resolución de Configuracion.
            - Devolver Rol por defecto actual y cambios conocidos — Resolución de Configuracion → Coordinación de la baja.
            - Revalidar baja, garantía y facultad — Coordinación de la baja → Asignaciones de seguridad.
            - Devolver continuidad de la propuesta — Asignaciones de seguridad → Coordinación de la baja.
            - **alt — Continuidad de la propuesta confirmada**
              - **[propuesta conjunta aún admisible]**
                - **alt — Situación de la asignación por defecto**
                  - **[asignación por defecto ya conservada]**
                    - Comprobar asignación por defecto conservada — Coordinación de la baja → Asignaciones de seguridad.
                    - Devolver asignación por defecto garantizada — Asignaciones de seguridad → Coordinación de la baja.
                  - **[asignación por defecto necesaria]**
                    - Establecer y conservar la asignación por defecto — Coordinación de la baja → Asignaciones de seguridad.
                    - Devolver efectos de la asignación por defecto — Asignaciones de seguridad → Coordinación de la baja.
                    - Conservar histórico de la asignación por defecto — Coordinación de la baja → Histórico de seguridad.
                    - Devolver alcance histórico de la asignación por defecto — Histórico de seguridad → Coordinación de la baja.
                - Comprobar garantía efectiva y continuidad de baja — Coordinación de la baja → Asignaciones de seguridad.
                - Devolver garantía y continuidad comprobadas — Asignaciones de seguridad → Coordinación de la baja.
                - **alt — Garantía efectiva antes de baja**
                  - **[asignación por defecto efectiva y baja aún admisible]**
                    - Aplicar baja de la asignación confirmada — Coordinación de la baja → Asignaciones de seguridad.
                    - Devolver efectos conocidos de la baja — Asignaciones de seguridad → Coordinación de la baja.
                    - Conservar histórico conjunto de la actuación — Coordinación de la baja → Histórico de seguridad.
                    - Devolver alcance de conservación conjunta — Histórico de seguridad → Coordinación de la baja.
                    - Determinar resultado conjunto conservado — Coordinación de la baja → Coordinación de la baja.
                    - **alt — Resultado conjunto**
                      - **[baja y garantía exigibles conservadas]**
                        - Informar baja y asignación por defecto conservadas — Coordinación de la baja → Administrador del Sistema.
                      - **[conservación esencial incompleta o indeterminada]**
                        - Informar límites después de la baja — Coordinación de la baja → Administrador del Sistema.
                  - **[garantía o continuidad no acreditadas]**
                    - Conservar límites de garantía antes de baja — Coordinación de la baja → Histórico de seguridad.
                    - Devolver hechos y límites previos a baja — Histórico de seguridad → Coordinación de la baja.
                    - Informar garantía no acreditada y baja no aplicada — Coordinación de la baja → Administrador del Sistema.
              - **[propuesta sin continuidad admisible]**
                - Conservar impedimento de revalidación — Coordinación de la baja → Histórico de seguridad.
                - Devolver alcance del impedimento revalidado — Histórico de seguridad → Coordinación de la baja.
                - Informar propuesta impedida tras revalidación — Coordinación de la baja → Administrador del Sistema.
          - **[propuesta no confirmada]**
            - Conservar decisión de no efectuar la baja — Coordinación de la baja → Histórico de seguridad.
            - Devolver alcance de no confirmación — Histórico de seguridad → Coordinación de la baja.
            - Informar baja no confirmada — Coordinación de la baja → Administrador del Sistema.
      - **[baja equivalente completa identificada]**
        - Conservar reconocimiento de baja equivalente — Coordinación de la baja → Histórico de seguridad.
        - Devolver alcance de equivalencia conservado — Histórico de seguridad → Coordinación de la baja.
        - Informar alcance del reconocimiento de equivalencia — Coordinación de la baja → Administrador del Sistema.
      - **[contexto o propuesta inadmisibles]**
        - Conservar impedimento de propuesta — Coordinación de la baja → Histórico de seguridad.
        - Devolver alcance del impedimento de propuesta — Histórico de seguridad → Coordinación de la baja.
        - Informar baja impedida por contexto o garantía — Coordinación de la baja → Administrador del Sistema.
  - **[facultad inicial no acreditada]**
    - Conservar impedimento de facultad — Coordinación de la baja → Histórico de seguridad.
    - Devolver alcance del impedimento de facultad — Histórico de seguridad → Coordinación de la baja.
    - Informar baja impedida por facultad — Coordinación de la baja → Administrador del Sistema.

## 5. Fragmentos y operandos canónicos

### Facultad inicial de baja

Operador: **alt**. Padre/operando: **Nivel principal**. Posición en ese contexto: después de **Devolver facultad y contexto permitido** y antes de **fin del contexto**.

**Documentation exacta:**

> Sólo facultad suficiente permite precisar y consultar el contexto; nombre administrativo o acceso autenticado no otorgan potestad universal.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [facultad inicial suficiente] | Representa la alternativa «facultad inicial suficiente» dentro de Facultad inicial de baja, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [facultad inicial no acreditada] | Representa la alternativa «facultad inicial no acreditada» dentro de Facultad inicial de baja, con los mensajes y fragmentos definidos para ese operando. |
### Admisibilidad y equivalencia de baja

Operador: **alt**. Padre/operando: **Facultad inicial de baja [facultad inicial suficiente]**. Posición en ese contexto: después de **Devolver admisibilidad y equivalencia** y antes de **fin del contexto**.

**Documentation exacta:**

> Distingue nueva propuesta admisible, baja equivalente completa con asignación por defecto efectiva e impedimento previo; equivalencia incompleta no se fuerza como éxito.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [propuesta nueva admisible] | Representa la alternativa «propuesta nueva admisible» dentro de Admisibilidad y equivalencia de baja, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [baja equivalente completa identificada] | Representa la alternativa «baja equivalente completa identificada» dentro de Admisibilidad y equivalencia de baja, con los mensajes y fragmentos definidos para ese operando. |
| 3 | [contexto o propuesta inadmisibles] | Representa la alternativa «contexto o propuesta inadmisibles» dentro de Admisibilidad y equivalencia de baja, con los mensajes y fragmentos definidos para ese operando. |
### Confirmación de la propuesta conjunta

Operador: **alt**. Padre/operando: **Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible]**. Posición en ese contexto: después de **Confirmar o no confirmar la propuesta** y antes de **fin del contexto**.

**Documentation exacta:**

> Distingue decisión expresa previa; sólo confirmación permite revalidar para modificar asignaciones.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [propuesta confirmada] | Representa la alternativa «propuesta confirmada» dentro de Confirmación de la propuesta conjunta, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [propuesta no confirmada] | Representa la alternativa «propuesta no confirmada» dentro de Confirmación de la propuesta conjunta, con los mensajes y fragmentos definidos para ese operando. |
### Continuidad de la propuesta confirmada

Operador: **alt**. Padre/operando: **Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada]**. Posición en ese contexto: después de **Devolver continuidad de la propuesta** y antes de **fin del contexto**.

**Documentation exacta:**

> Separa propuesta aún admisible de cambio esencial anterior a cualquier modificación; el Rol por defecto actual debe corresponder al conjunto confirmado.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [propuesta conjunta aún admisible] | Representa la alternativa «propuesta conjunta aún admisible» dentro de Continuidad de la propuesta confirmada, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [propuesta sin continuidad admisible] | Representa la alternativa «propuesta sin continuidad admisible» dentro de Continuidad de la propuesta confirmada, con los mensajes y fragmentos definidos para ese operando. |
### Situación de la asignación por defecto

Operador: **alt**. Padre/operando: **Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible]**. Posición en ese contexto: después de **inicio del contexto** y antes de **Comprobar garantía efectiva y continuidad de baja**.

**Documentation exacta:**

> Distingue asignación por defecto ya efectiva de establecimiento necesario como alternativas; no representa concurrencia ni permite retirar la propia cobertura de la asignación por defecto imprescindible.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [asignación por defecto ya conservada] | Representa la alternativa «asignación por defecto ya conservada» dentro de Situación de la asignación por defecto, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [asignación por defecto necesaria] | Representa la alternativa «asignación por defecto necesaria» dentro de Situación de la asignación por defecto, con los mensajes y fragmentos definidos para ese operando. |
### Garantía efectiva antes de baja

Operador: **alt**. Padre/operando: **Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible]**. Posición en ese contexto: después de **Devolver garantía y continuidad comprobadas** y antes de **fin del contexto**.

**Documentation exacta:**

> La baja sólo se solicita en el operando que acredita Rol por defecto efectivo y continuidad de propuesta; el otro conserva límites sin invocarla.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [asignación por defecto efectiva y baja aún admisible] | Representa la alternativa «asignación por defecto efectiva y baja aún admisible» dentro de Garantía efectiva antes de baja, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [garantía o continuidad no acreditadas] | Representa la alternativa «garantía o continuidad no acreditadas» dentro de Garantía efectiva antes de baja, con los mensajes y fragmentos definidos para ese operando. |
### Resultado conjunto

Operador: **alt**. Padre/operando: **Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible]**. Posición en ese contexto: después de **Determinar resultado conjunto conservado** y antes de **fin del contexto**.

**Documentation exacta:**

> Distingue resultado completo de límites después de posibles efectos; un fallo transversal no borra hechos válidos ni satisface por comunicarlo la obligación de conservar la asignación por defecto.

| Orden | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| 1 | [baja y garantía exigibles conservadas] | Representa la alternativa «baja y garantía exigibles conservadas» dentro de Resultado conjunto, con los mensajes y fragmentos definidos para ese operando. |
| 2 | [conservación esencial incompleta o indeterminada] | Representa la alternativa «conservación esencial incompleta o indeterminada» dentro de Resultado conjunto, con los mensajes y fragmentos definidos para ese operando. |

## 6. Mensajes y replies canónicos

Referencias E01… sólo auxiliares. Nombres visibles sin código. El self-message Determinar resultado conjunto conservado integra temporalmente resultados ya devueltos antes de responder, sin método ni nueva activación autónoma.

| Ref. | Tipo UML | Nombre visible | Origen | Destino | Contexto estructural | Responde a | Documentation exacta |
| --- | --- | --- | --- | --- | --- | --- | --- |
| E01 | Synchronous Message | Solicitar baja de una asignación | Administrador del Sistema | Coordinación de la baja | Nivel principal | — | Solicita la baja de un UsuarioRol concreto aportando el contexto inicial conocido, sin presumir facultad, información completa o garantía de la asignación por defecto ya resueltas. |
| E02 | Synchronous Message | Comprobar facultad y contexto inicial | Coordinación de la baja | Asignaciones de seguridad | Nivel principal | — | Solicita comprobar facultad específica para la baja y acceso al contexto de la asignación, sin autorización universal por nombre del actor. |
| E03 | Reply Message | Devolver facultad y contexto permitido | Asignaciones de seguridad | Coordinación de la baja | Nivel principal | E02 — Comprobar facultad y contexto inicial | Devuelve comprobación de facultad y contexto consultable o sus límites, sin presentar desconocimiento como concesión. |
| E04 | Synchronous Message | Solicitar condiciones de la baja | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] | — | Solicita precisar motivo cuando proceda, ámbito y efecto temporal pretendidos tras la comprobación inicial de facultad. |
| E05 | Reply Message | Aportar condiciones de la baja | Administrador del Sistema | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] | E04 — Solicitar condiciones de la baja | Aporta condiciones y motivo pertinentes para la propuesta sin afirmar que su mera aportación la haga admisible. |
| E06 | Synchronous Message | Recuperar asignación, reglas y antecedentes | Coordinación de la baja | Asignaciones de seguridad | Facultad inicial de baja [facultad inicial suficiente] | — | Solicita sujetos, asignaciones aplicables, condiciones y antecedentes en el alcance permitido para valorar el conjunto. |
| E07 | Reply Message | Devolver contexto de asignaciones | Asignaciones de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] | E06 — Recuperar asignación, reglas y antecedentes | Devuelve identidad y contexto de asignaciones, reglas y límites conocidos sin presumir identidad por nombre o cobertura por relaciones históricas. |
| E08 | Synchronous Message | Resolver Rol por defecto configurado | Coordinación de la baja | Resolución de Configuracion | Facultad inicial de baja [facultad inicial suficiente] | — | Solicita el Rol por defecto existente indicado por la Configuracion aplicable y su precedencia cuando corresponda, con fundamento y límites. |
| E09 | Reply Message | Devolver Rol por defecto y fundamento | Resolución de Configuracion | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] | E08 — Resolver Rol por defecto configurado | Devuelve referencia configurada, condiciones e información suficiente o sus límites; no acredita por sí misma un UsuarioRol efectivo. |
| E10 | Synchronous Message | Valorar propuesta de baja y garantía | Coordinación de la baja | Asignaciones de seguridad | Facultad inicial de baja [facultad inicial suficiente] | — | Solicita valorar sujetos, efecto de baja, Rol por defecto configurado, asignaciones restantes, facultad de establecimiento necesario y equivalencia completa. |
| E11 | Reply Message | Devolver admisibilidad y equivalencia | Asignaciones de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] | E10 — Valorar propuesta de baja y garantía | Devuelve propuesta nueva admisible, equivalente completo con asignación por defecto efectiva o impedimento; referencia al Rol por defecto inválida, falta esencial o retirada de cobertura imprescindible no son propuesta admisible. |
| E12 | Synchronous Message | Presentar baja y garantía de la asignación por defecto | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] | — | Presenta asignación, efectos, Rol por defecto que se conserva o debe establecerse y límites conocidos para confirmación conjunta. |
| E13 | Reply Message | Confirmar o no confirmar la propuesta | Administrador del Sistema | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] | E12 — Presentar baja y garantía de la asignación por defecto | Devuelve decisión expresa sobre la propuesta concreta, sin subsanar falta de facultad o aceptar cambios esenciales silenciosos. |
| E14 | Synchronous Message | Revalidar Rol por defecto aplicable | Coordinación de la baja | Resolución de Configuracion | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] | — | Solicita resolver de nuevo Configuracion y Rol por defecto antes de actuar para contrastarlos con la propuesta confirmada. |
| E15 | Reply Message | Devolver Rol por defecto actual y cambios conocidos | Resolución de Configuracion | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] | E14 — Revalidar Rol por defecto aplicable | Devuelve Rol por defecto y contexto actuales, cambios o indeterminación; no adapta por sí misma la propuesta confirmada. |
| E16 | Synchronous Message | Revalidar baja, garantía y facultad | Coordinación de la baja | Asignaciones de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] | — | Solicita comprobar sujetos, asignación, propuesta confirmada, Rol por defecto actual, otras asignaciones, condiciones y facultad de baja y establecimiento cuando proceda. |
| E17 | Reply Message | Devolver continuidad de la propuesta | Asignaciones de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] | E16 — Revalidar baja, garantía y facultad | Devuelve si el conjunto confirmado sigue siendo admisible o si un cambio esencial, indeterminación o pérdida de facultad impide aplicarlo; no sustituye propuesta silenciosamente. |
| E18 | Synchronous Message | Comprobar asignación por defecto conservada | Coordinación de la baja | Asignaciones de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Situación de la asignación por defecto [asignación por defecto ya conservada] | — | Solicita comprobar UsuarioRol por defecto activo y aplicable que permanece tras la baja prevista, diferenciándolo de referencia, relación histórica o vigencia sólo futura. |
| E19 | Reply Message | Devolver asignación por defecto garantizada | Asignaciones de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Situación de la asignación por defecto [asignación por defecto ya conservada] | E18 — Comprobar asignación por defecto conservada | Devuelve garantía efectivamente conservada y condiciones actuales o límites que deberán impedir aplicar la baja si no se resuelven. |
| E20 | Synchronous Message | Establecer y conservar la asignación por defecto | Coordinación de la baja | Asignaciones de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Situación de la asignación por defecto [asignación por defecto necesaria] | — | Solicita establecer el Rol por defecto existente mediante UsuarioRol sólo cuando sea necesario, admisible y autorizado, conservando condiciones, Fechas, origen y actor sin crear un Rol nuevo. |
| E21 | Reply Message | Devolver efectos de la asignación por defecto | Asignaciones de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Situación de la asignación por defecto [asignación por defecto necesaria] | E20 — Establecer y conservar la asignación por defecto | Devuelve asignación por defecto efectivamente conocida, condiciones y límites, sin transformar intento o parcialidad en garantía completa. |
| E22 | Synchronous Message | Conservar histórico de la asignación por defecto | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Situación de la asignación por defecto [asignación por defecto necesaria] | — | Solicita conservar fundamento, condiciones, situaciones, Fechas, origen y actor exigibles del establecimiento de la asignación por defecto y sus límites antes de considerar completa la garantía. |
| E23 | Reply Message | Devolver alcance histórico de la asignación por defecto | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Situación de la asignación por defecto [asignación por defecto necesaria] | E22 — Conservar histórico de la asignación por defecto | Devuelve conservación histórica exigible acreditada o límites; ausencia o fallo esencial no acredita garantía completa ni revierte efectos por suposición. |
| E24 | Synchronous Message | Comprobar garantía efectiva y continuidad de baja | Coordinación de la baja | Asignaciones de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] | — | Solicita comprobar Rol por defecto realmente activo y aplicable, conservación exigible disponible y continuidad de asignación, propuesta y facultad inmediatamente antes de la baja. |
| E25 | Reply Message | Devolver garantía y continuidad comprobadas | Asignaciones de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] | E24 — Comprobar garantía efectiva y continuidad de baja | Devuelve si garantía y baja siguen acreditadas conjuntamente; cambios, parcialidad o indeterminación esenciales conducen a límites sin ejecutar la baja prevista. |
| E26 | Synchronous Message | Aplicar baja de la asignación confirmada | Coordinación de la baja | Asignaciones de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible] | — | Solicita dar de baja sólo el UsuarioRol confirmado con Rol por defecto garantizado y condiciones aún admisibles, sin eliminación física, retirada masiva o cierre de sesión. |
| E27 | Reply Message | Devolver efectos conocidos de la baja | Asignaciones de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible] | E26 — Aplicar baja de la asignación confirmada | Devuelve estado efectivo conocido, efecto temporal y límites de la baja; no supone éxito, ausencia de efectos o rollback cuando existe incertidumbre. |
| E28 | Synchronous Message | Conservar histórico conjunto de la actuación | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible] | — | Solicita conservar información exigible de baja y Rol por defecto necesario, situaciones anteriores y posteriores, Fechas, origen y actor y límites, sin sustituirla por Auditoria. |
| E29 | Reply Message | Devolver alcance de conservación conjunta | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible] | E28 — Conservar histórico conjunto de la actuación | Devuelve hechos e histórico efectivamente conservados y sus límites, sin reescribir el pasado desde la situación actual. |
| E30 | Synchronous Message | Determinar resultado conjunto conservado | Coordinación de la baja | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible] | — | Integra efectos conocidos de baja, garantía de la asignación por defecto e histórico exigibles para distinguir completitud de límites, sin atribuir pérdida universal de capacidades. |
| E31 | Reply Message | Informar baja y asignación por defecto conservadas | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible] → Resultado conjunto [baja y garantía exigibles conservadas] | E01 — Solicitar baja de una asignación | Responde a la solicitud inicial con baja nueva y asignación por defecto efectivamente conservadas y su alcance, sin asegurar autenticación o autorización universal. |
| E32 | Reply Message | Informar límites después de la baja | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [asignación por defecto efectiva y baja aún admisible] → Resultado conjunto [conservación esencial incompleta o indeterminada] | E01 — Solicitar baja de una asignación | Responde con hechos conocidos y límites de conservación conjunta sin éxito ficticio, ausencia absoluta de efectos o reversión automática. |
| E33 | Synchronous Message | Conservar límites de garantía antes de baja | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [garantía o continuidad no acreditadas] | — | Solicita conservar hechos conocidos y límites después de comprobar o intentar establecer Rol por defecto, sin efectuar la baja prevista ni negar efectos de establecimiento que puedan existir. |
| E34 | Reply Message | Devolver hechos y límites previos a baja | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [garantía o continuidad no acreditadas] | E33 — Conservar límites de garantía antes de baja | Devuelve alcance histórico conservado o sus límites; la baja prevista no se invocó, pero puede existir asignación por defecto conservada parcial o totalmente. |
| E35 | Reply Message | Informar garantía no acreditada y baja no aplicada | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta conjunta aún admisible] → Garantía efectiva antes de baja [garantía o continuidad no acreditadas] | E01 — Solicitar baja de una asignación | Responde con límites y hechos conocidos: no se invocó la baja prevista, sin afirmar que el establecimiento de la asignación por defecto no produjo efectos ni que éstos se revirtieron. |
| E36 | Synchronous Message | Conservar impedimento de revalidación | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta sin continuidad admisible] | — | Solicita conservar motivo y trazabilidad de cambio esencial o falta de continuidad antes de modificar asignaciones, en el alcance permitido. |
| E37 | Reply Message | Devolver alcance del impedimento revalidado | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta sin continuidad admisible] | E36 — Conservar impedimento de revalidación | Devuelve información conservada o límites sin atribuir baja o establecimiento de la asignación por defecto por esta propuesta. |
| E38 | Reply Message | Informar propuesta impedida tras revalidación | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada] → Continuidad de la propuesta confirmada [propuesta sin continuidad admisible] | E01 — Solicitar baja de una asignación | Responde que la propuesta confirmada no se aplicó por pérdida de sustento antes de modificar, sin adaptar alcance o Configuracion silenciosamente. |
| E39 | Synchronous Message | Conservar decisión de no efectuar la baja | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta no confirmada] | — | Solicita conservar no confirmación y trazabilidad permitidas sin establecer una nueva asignación por defecto ni dar de baja por esta propuesta. |
| E40 | Reply Message | Devolver alcance de no confirmación | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta no confirmada] | E39 — Conservar decisión de no efectuar la baja | Devuelve decisión conservada y límites de su trazabilidad sin confundirlos con efectos de baja o reversión. |
| E41 | Reply Message | Informar baja no confirmada | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta no confirmada] | E01 — Solicitar baja de una asignación | Responde que la propuesta no se aplicó por no confirmación voluntaria previa, sin confundirla con fallo posterior o impedimento de facultad. |
| E42 | Synchronous Message | Conservar reconocimiento de baja equivalente | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [baja equivalente completa identificada] | — | Solicita conservar reconocimiento de una baja equivalente completa con asignación por defecto ya efectiva, sin repetir baja o alterar Fechas históricas. |
| E43 | Reply Message | Devolver alcance de equivalencia conservado | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [baja equivalente completa identificada] | E42 — Conservar reconocimiento de baja equivalente | Devuelve trazabilidad exigible del reconocimiento y límites; no convierte fallo de conservación en equivalencia completa comunicable. |
| E44 | Reply Message | Informar alcance del reconocimiento de equivalencia | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [baja equivalente completa identificada] | E01 — Solicitar baja de una asignación | Responde con equivalencia y Rol por defecto acreditados sólo en el alcance conservado, o comunica sus límites si la conservación exigible no quedó acreditada; no afirma nueva baja. |
| E45 | Synchronous Message | Conservar impedimento de propuesta | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [contexto o propuesta inadmisibles] | — | Solicita conservar motivo y trazabilidad permitidos de contexto insuficiente, Rol por defecto inválido o propuesta inadmisible antes de modificar asignaciones. |
| E46 | Reply Message | Devolver alcance del impedimento de propuesta | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [contexto o propuesta inadmisibles] | E45 — Conservar impedimento de propuesta | Devuelve información conservada o límites de registro sin atribuir efectos inexistentes o acceder a datos ajenos. |
| E47 | Reply Message | Informar baja impedida por contexto o garantía | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [contexto o propuesta inadmisibles] | E01 — Solicitar baja de una asignación | Responde con impedimento y límites permitidos sin efectuar baja ni establecer Rol por defecto por la propuesta inadmisible. |
| E48 | Synchronous Message | Conservar impedimento de facultad | Coordinación de la baja | Histórico de seguridad | Facultad inicial de baja [facultad inicial no acreditada] | — | Solicita conservar motivo y trazabilidad permitidos sin consultar contexto no autorizado ni modificar asignaciones. |
| E49 | Reply Message | Devolver alcance del impedimento de facultad | Histórico de seguridad | Coordinación de la baja | Facultad inicial de baja [facultad inicial no acreditada] | E48 — Conservar impedimento de facultad | Devuelve información registrable o límites bajo restricciones de acceso, sin presumir contexto ajeno conocido. |
| E50 | Reply Message | Informar baja impedida por facultad | Coordinación de la baja | Administrador del Sistema | Facultad inicial de baja [facultad inicial no acreditada] | E01 — Solicitar baja de una asignación | Responde que la propuesta no se aplicó por facultad ausente o indeterminada, comunicando sólo información permitida. |

## 7. Semántica, límites y correspondencia

La facultad inicial limita consulta y continuidad. Precisar condiciones tiene solicitud y reply propios del Actor. Admisibilidad integra Rol por defecto configurado, asignación afectada y facultad de establecer Rol por defecto cuando proceda. Configuracion inválida o información esencial insuficiente lleva a impedimento de propuesta, sin modificar asignaciones. Equivalente exige baja completa y asignación por defecto ya efectiva; el mensaje final informa alcance o límites de su conservación, no una nueva baja ficticia.

Propuesta nueva sólo actúa tras confirmación y revalidación de Configuracion y asignaciones. Resolver Rol por defecto no lo asigna: existencia efectiva se comprueba o se intenta establecer mediante UsuarioRol. El histórico exigible del establecimiento se devuelve antes de acreditar garantía. La comprobación final de garantía integra esa conservación disponible y continuidad de la propuesta. Si no se acredita, no se llama Aplicar baja de la asignación confirmada. Podría haberse conservado una asignación por defecto parcial o completa; no rollback ni ausencia de efectos supuestos. Retirar la propia cobertura de la asignación por defecto imprescindible sin alternativa asignación por defecto válida es inadmisible desde valoración/revalidación.

Aplicar baja devuelve hechos conocidos; conservar histórico no transforma incertidumbre en éxito. Resultado conjunto distingue baja y Rol por defecto conservados de límites esenciales. Fallo de comunicación posterior no borra hechos válidos. Varias salidas reply a Solicitar baja de una asignación son mutuamente excluyentes: una única respuesta terminal por ejecución, nunca varios retornos consecutivos de la misma solicitud. Confirmación/condiciones son replies a solicitudes específicas del coordinador, no a la solicitud inicial del Actor.

No hay concurrencia, reintento, espera, tratamiento automático posterior, transacción, rollback o atomicidad física impuestos. Rol por defecto efectivo, temporalidad y facultad no se deducen de una referencia o nombre. Otros UsuarioRol pueden mantener capacidades coincidentes; la baja no desactiva Usuario, cierra sesión, cambia credenciales o reescribe actuaciones académicas. No se incorpora asignación discrecional de otro Rol, alta Usuario/asignación inicial por defecto, primer administrador o gobierno completo de PRC-016.

Correspondencia: facultad con DA N03/N04; condiciones/contexto N05–N09; admisibilidad/equivalencia N10–N13; presentación/confirmación N14–N16; revalidación N17/N18; Rol por defecto existente/establecido N19–N22; baja/histórico N23/N24; resultado N25–N29; no confirmación N30/N31; impedimentos N32–N34; cierre N35. Los mensajes de histórico hacen visible la responsabilidad ya exigida, sin añadir hechos funcionales o exigir correspondencia uno a uno con nodos.

## 8. Activaciones y construcción por bloques

Las activaciones ayudan a leer la responsabilidad temporal, conforme a DS-000 §13.11. El coordinador mantiene una responsabilidad principal desde la solicitud hasta una respuesta terminal del recorrido elegido; el Actor no requiere una activación conceptual propia. Los pares de solicitud y reply delimitan la atención de cada responsabilidad especializada. Las barras que la herramienta prolonga o agrupa automáticamente pueden conservarse cuando mensajes, replies, orden y pertenencia estructural a operandos sean correctos y la representación no atribuya concurrencia, repetición o comportamiento adicional. No se exige dividir manualmente cada barra ni alcanzar una cantidad fija de activaciones. No interpretarlas como duración real, hilo, transacción, bloqueo o método técnico. El self-message no introduce una responsabilidad funcional autónoma. Si una representación automática introdujera una ambigüedad funcional real, revisar ese caso concreto.

Bloques: contexto y valoración; propuesta y revalidación; garantía y baja; resultados y alternativas. La guía ordena elementos, fronteras de fragmentos, Documentation y conexiones para construcción lineal. No usar Fn/CF como nombres visibles. Reutilizar elementos conceptuales sólo cuando representen la misma responsabilidad, no por nombre coincidente.

## 9. Validación y estado

Comprobar fuente CU/DA, nombres/Documentation, cinco participantes, jerarquía de siete alt y quince guardas, mensajes y replies, extremos y emparejamientos; orden real de garantía antes de baja e histórico antes de resultado. Verificar una respuesta terminal por camino, ninguna baja sin confirmación/revalidación/garantía efectiva y ausencia de acciones de baja en ramas de impedimento o límites anteriores.

**Primera consolidación 2026-10-17:** DS-018 y su guía **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global completada. Los 45 criterios de DS-000 §17 resultan conformes, con evidencia individual en DS-018 §12. Contraste material cerrado con la imagen corregida y fav(20261017-112754).xmi. Este estado sustituye los pendientes de DS-018 de las notas anteriores (§26.203). Véase §12 para la revisión literal y global. Las revisiones materiales de §§10/11 se conservan como antecedentes de la primera consolidación.


## 10. Revisión material inicial

**Revisión material 2026-10-17:** imagen DS-018 y fav(20261017-110610).xmi revisados. Confirmados cinco participantes, 50 mensajes (22 síncronos, incluido self-message, y 28 replies), siete alt y quince guardas. Pertenencia estructural de ambos eventos de todos los mensajes conforme. Pendientes: corregir extremos de pasos 16/17, seis Documentation y separar activaciones por solicitud/reply en tres grupos. DS-018 y guía mantienen 0.1 En elaboración; contraste material no cerrado (§26.201).

**Entrega revisada 2026-10-17:** DS-018 — Dar de baja una asignación de Rol a un Usuario.jpg y fav(20261017-110610).xmi. La imagen está disponible y se ha abierto pese al aviso inicial de ruta ausente; éste no es un defecto del diagrama. Adjuntos conservados sin modificaciones.

**Conforme:** cinco participantes, 50 mensajes, 22 Synchronous Messages —incluido un self-message— y 28 Reply Messages; siete Combined Fragments alt y quince operandos/guardas. Nombres de participantes, mensajes y fragmentos, tipos, guardas, Documentation de fragmentos/operandos y cuarenta y nueve Documentation de mensajes conformes. Actor canónico y su Documentation general conformes, con procedencia de reutilización en la exportación. Orden vertical de los 50 mensajes conforme. Los siete fragmentos tienen padre y operando correctos, y ambos eventos de cada mensaje pertenecen al contexto previsto; la comprobación es estructural mediante XMI, no sólo por apariencia.

**Lista única de correcciones en Visual Paradigm:**

**1. Corregir extremos de dos mensajes:**

| Paso | Mensaje | Tipo UML | Origen correcto | Destino correcto |
| --- | --- | --- | --- | --- |
| 16 | Revalidar baja, garantía y facultad | Synchronous Message | Coordinación de la baja | Asignaciones de seguridad |
| 17 | Devolver continuidad de la propuesta | Reply Message | Asignaciones de seguridad | Coordinación de la baja |

En la entrega ambos se conectan a Resolución de Configuracion, que corresponde al par 14/15. Mantener 14/15 como está y trasladar únicamente destino de 16 y origen de 17 a Asignaciones de seguridad. El reply 17 responde a la llamada 16. Mantener nombres, tipos y Documentation ya correctos, orden y ubicación: **Facultad inicial de baja [facultad inicial suficiente] → Admisibilidad y equivalencia de baja [propuesta nueva admisible] → Confirmación de la propuesta conjunta [propuesta confirmada]**. No introducir estos dos mensajes dentro de Continuidad de la propuesta confirmada; la preceden y aportan su decisión.

**2. Actualizar seis campos Documentation completos:** fuente y guía ya contienen los textos correctos, sin cambios de autoridad semántica. Actualizar el diagrama y las cuatro lifelines conceptuales con la terminología «por defecto», y completar el sujeto Rol omitido en el mensaje 10. No modificar la Documentation canónica del Actor.

**Diagrama DS-018 (y su Interaction si dispone de campo independiente) — Documentation exacta:**

> Representa la coordinación conceptual de una baja de UsuarioRol entre responsabilidad administrativa, resolución de Configuracion, asignaciones e histórico de seguridad, haciendo explícitas la confirmación y revalidación y la garantía de la asignación por defecto efectiva anterior a la baja, con resultados, impedimentos y límites diferenciados.

**Coordinación de la baja — Documentation exacta:**

> Responsabilidad conceptual que coordina la propuesta manual de baja, integra facultad, Configuracion y asignaciones, solicita confirmación, ordena la garantía de la asignación por defecto antes de la baja y determina el resultado a partir de hechos e histórico conservados, sin representar un controlador o transacción.

**Resolución de Configuracion — Documentation exacta:**

> Responsabilidad conceptual que resuelve la Configuracion aplicable y el Rol por defecto con su fundamento y límites, y permite revalidar ese valor antes de actuar; no concede Permisos ni sustituye UsuarioRol o el modelo interno de Configuracion.

**Asignaciones de seguridad — Documentation exacta:**

> Responsabilidad conceptual que comprueba facultad, sujetos, condiciones y asignaciones aplicables, conserva la garantía de la asignación por defecto y aplica la baja confirmada sólo cuando procede, devolviendo efectos conocidos e incertidumbres sin representar repositorio o servicio técnico.

**Histórico de seguridad — Documentation exacta:**

> Responsabilidad conceptual que conserva e interpreta información funcional exigible de la baja y de la garantía de la asignación por defecto, con situaciones, Fechas, origen y actor y límites de conservación, independientemente de Auditoria y sin deducir el pasado del Estado actual.

**E10 — Valorar propuesta de baja y garantía — Documentation exacta:**

> Solicita valorar sujetos, efecto de baja, Rol por defecto configurado, asignaciones restantes, facultad de establecimiento necesario y equivalencia completa.

En el paso 10 el texto exportado dice «por defecto configurado» sin indicar Rol; el texto íntegro anterior restituye esa referencia. El XMI no proporciona una Documentation separada para el elemento Interaction: no se toma la ausencia de ese bloque como prueba de un campo editable omitido. Comprobar y conservar el texto en el diagrama conforme a la guía §1.

**3. Ajustar activaciones, conservando la estructura:**

| Grupo | Situación de la entrega | Ajuste |
| --- | --- | --- |
| Pasos 14–17 | Una activación de Resolución de Configuracion abarca los dos pares | Mantener una activación breve 14 → 15 en Resolución de Configuracion; al corregir extremos, crear otra 16 → 17 en Asignaciones de seguridad |
| Pasos 18–21 | Una activación de Asignaciones de seguridad abarca dos operandos alternativos | Separar 18 → 19 y 20 → 21, cada activación dentro de su operando de Situación de la asignación por defecto |
| Pasos 24–27 | Una activación de Asignaciones de seguridad enlaza comprobación y baja | Separar 24 → 25, antes del alt Garantía efectiva antes de baja, y 26 → 27, dentro de [asignación por defecto efectiva y baja aún admisible] |

El XMI identifica una única activación coordinadora principal, que se conserva. No dividirla por las interrupciones aparentes de su barra al superponerse etiquetas. La representación del Actor no exporta una activación independiente; no se registra su estilo gráfico como un defecto de ejecución. Las restantes activaciones especializadas ya delimitan sus pares; no prolongarlas hasta otras llamadas. Con estos ajustes la definición prevé una activación coordinadora y dieciocho activaciones especializadas, sin nueva activación funcional por el self-message.

**Revisión visual independiente:** los cinco participantes y los 50 mensajes son legibles en la imagen completa; guardas y ramas se siguen sin recortes relevantes. La imagen confirma los extremos erróneos 16/17 y las activaciones compartidas; el XMI acredita la pertenencia estructural correcta de los alt y de los mensajes. Se conserva el orden de configuración/confirmación/revalidación, garantía y baja, y las ramas de no confirmación, impedimento y límites. La responsabilidad que atiende la revalidación 16/17 sí debe corregirse para representar la fuente.

**Estado y siguiente comprobación:** DS-018 y guía 0.1 En elaboración. No se cierra material ni se consolida. Corregir el modelo editable y aportar imagen y XMI nuevos para verificar extremos, Documentation y activaciones de la versión corregida. Después revisión formal/global conforme a DS-000 §17 y fase En revisión previa a primera consolidación. CU-067 y DA-066 mantienen sus versiones documentales 1.2; el recontraste editorial de DA-066 registrado en §26.200 sigue independiente. No se inicia otro DS, cambia la fuente funcional o altera DC-031 por estas correcciones. La revisión se limita a DS-018, no al conjunto de diagramas del XMI.


## 11. Corrección y cierre material

**Contraste material cerrado 2026-10-17:** imagen DS-018 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(20261017-112754).xmi conformes. Cinco participantes, 50 mensajes —22 síncronos y 28 replies—, siete alt y quince guardas. Extremos 16/17 y seis Documentation corregidos; pertenencia estructural de ambos eventos de los mensajes conforme. Barras de activación automáticas aceptadas como presentación conceptual, sin cantidad fija exigible ni cambios de comportamiento. DS-018 y guía mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.202).

**Entrega corregida revisada 2026-10-17:** DS-018 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(20261017-112754).xmi. Imagen abierta y revisada independientemente pese al mensaje inicial de ruta ausente. El sufijo automático de la imagen no es error documental. Adjuntos conservados sin modificación.

**Correcciones confirmadas:**

| Elemento | Resultado |
| --- | --- |
| 16 — Revalidar baja, garantía y facultad | Synchronous Message de Coordinación de la baja a Asignaciones de seguridad |
| 17 — Devolver continuidad de la propuesta | Reply Message de Asignaciones de seguridad a Coordinación de la baja, respuesta a 16 |
| Diagrama y cuatro lifelines conceptuales | Documentation con terminología por defecto conforme |
| 10 — Valorar propuesta de baja y garantía | Documentation completa, con referencia explícita a Rol por defecto configurado |

Los dos mensajes de revalidación siguen dentro de Confirmación de la propuesta conjunta [propuesta confirmada], antes de Continuidad de la propuesta confirmada. Resolución de Configuracion mantiene únicamente la responsabilidad de los pares 8/9 y 14/15. Nombres, tipos, Documentation de mensajes, guardas y anidamiento coinciden con fuente/guía corregidas.

**Contraste completo:** cinco participantes; 50 mensajes, 22 Synchronous Messages —incluido un self-message— y 28 Reply Messages; siete Combined Fragments alt y quince operandos/guardas. Sin mensajes omitidos o adicionales. Documentation de diagrama, participantes, fragmentos, operandos y mensajes conforme con la salvedad de que la exportación no presenta un campo independiente de Documentation para Interaction: no se convierte esa ausencia de bloque en un defecto de un campo editable. Actor general y su Documentation canónica conservados.

Comprobados por XMI padre/operando de cada fragmento y pertenencia de ambos eventos de cada mensaje, extremos y tipos. El orden vertical sigue la secuencia canónica. La revisión documental conserva replies asociados a solicitudes directas y una única respuesta terminal por recorrido, con alternativas mutuamente excluyentes; los tipos y extremos materiales corresponden a esa definición. La apariencia no sustituye el contraste estructural.

**Activaciones automáticas — criterio corregido:** el usuario confirma que Visual Paradigm genera sus activaciones automáticamente y que algunas no son editables individualmente. La entrega corrige la activación de Configuracion al mover 16/17; permanecen barras agrupadas de Asignaciones de seguridad en 18–21 y 24–27. Se aceptan en este DS conceptual porque las llamadas y respuestas están ordenadas y estructuralmente en sus operandos, y no se interpreta la extensión gráfica como ejecución simultánea de ramas excluyentes ni como realización de la baja fuera de su guarda. El XMI registra 17 formas de activación; es una observación de esta representación, no una cantidad canónica exigida.

La recomendación anterior de obtener una barra independiente por cada par fue excesivamente rígida; queda sustituida por DS-000 §13.11 y el criterio actualizado en fuente §8 y guía §5. La coordinación principal se conserva, no se añaden activaciones artificiales al Actor o self-message, ni se impone editar las barras automáticas para alcanzar 19. No hay cambio de participantes, mensajes, Documentation exacta, extremos, tipos o guardas por ajustar esta orientación de presentación. Por ello no se requiere una nueva exportación para cerrar esta entrega.

**Revisión visual independiente:** participantes y mensajes íntegros, ramas y guardas legibles; 16/17 llegan y regresan de Asignaciones de seguridad. La configuración se revalida antes de las asignaciones; la garantía de continuidad se expresa mediante la asignación por defecto conforme a sus reglas. La baja sólo se solicita en [asignación por defecto efectiva y baja aún admisible]. Rama de garantía no acreditada comunica límites sin invocar baja y sin negar posibles efectos previos del establecimiento. No confirmación, impedimentos, equivalencia y límites finales mantienen recorridos propios. No se detectan recortes o ambigüedades gráficas relevantes que impidan usar el diagrama.

**Estado:** material cerrado, sin consolidación todavía. DS-018 y guía 0.1 En elaboración. Pendientes revisión formal/global según DS-000 §17 y fase En revisión guardada antes de primera consolidación. CU-067 y DA-066 conservan 1.2 Consolidados; el recontraste editorial propio de DA-066 sigue independiente según §26.200. DA-067 de CU-068 conserva construcción/contraste pendientes. No se exige otro adjunto de DS-018 mientras no cambie su modelo. La revisión se limita a DS-018, no al conjunto del XMI. Pausa DC-031 y futura materialización temática CU conservadas. Este cierre sustituye los pendientes de §26.201; aquella revisión queda como antecedente.


## 12. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-17:** DS-018 y su guía **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global completada. Los 45 criterios de DS-000 §17 resultan conformes, con evidencia individual en DS-018 §12. Contraste material cerrado con la imagen corregida y fav(20261017-112754).xmi. Este estado sustituye los pendientes de DS-018 de las notas anteriores (§26.203).

**Fase diferenciada:** fuente y guía se guardaron como 0.1 En revisión antes de completar esta revisión y decidir la consolidación, conforme a ARQ-000 §21.18.

| Nº | Criterio literal de DS-000 §17 | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | §1 justifica la coordinación temporal de Configuracion, garantía, baja e histórico. |
| 2 | dispone de una fuente principal identificada; | Conforme | §2 identifica CU-067 §§2–7 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | §2 identifica DA-066, PRC-016, RF/RN, DOM y DC-001; las normas gobiernan forma y revisión. |
| 4 | cuando se utilice documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y su contenido se valida frente a las fuentes vigentes responsables; | Conforme | El precedente H2 se identifica en CU-067 §7 como apoyo; ninguna decisión histórica se importa como autoridad en DS-018. |
| 5 | su nivel de representación está declarado; | Conforme | §2 declara nivel conceptual o de análisis. |
| 6 | los participantes tienen responsabilidades comprensibles; | Conforme | §3 delimita las cinco responsabilidades y aporta Documentation de cada una. |
| 7 | los actores reutilizan el modelo UML vigente; | Conforme | Administrador del Sistema reutiliza el Actor canónico y conserva su Documentation general; contraste material §11. |
| 8 | no se inventan clases, servicios, componentes o responsabilidades técnicas sin justificación; | Conforme | Las cuatro lifelines son responsabilidades conceptuales; §§3/7 excluyen clases, servicios, repositorios y transacciones implícitos. |
| 9 | los conceptos utilizados no se convierten automáticamente en lifelines; | Conforme | UsuarioRol, Rol, Permiso, Fecha y demás conceptos no se convierten automáticamente en lifelines. |
| 10 | los mensajes expresan intención adecuada al nivel representado; | Conforme | Los 50 mensajes expresan solicitudes, hechos conocidos y respuestas funcionales, sin métodos técnicos. |
| 11 | los self-messages están justificados por una interacción interna temporalmente relevante; | Conforme | Determinar resultado conjunto conservado integra efectos e histórico ya devueltos antes de escoger la respuesta final; §6. |
| 12 | los replies conceptuales representan respuestas directas y no simples mensajes en dirección contraria; | Conforme | Los 28 replies responden a solicitudes explícitas; emparejamiento de extremos y pila de llamadas comprobados en los 11 recorridos abstractos. |
| 13 | el orden temporal resulta comprensible; | Conforme | §§4/7 y guía §§2–4 ordenan facultad, contexto, confirmación, revalidación, garantía, baja, histórico y resultado. |
| 14 | las alternativas relevantes están representadas cuando aportan claridad; | Conforme | Siete alternativas diferencian facultad, admisibilidad/equivalencia, confirmación, continuidad, asignación por defecto, garantía y resultado. |
| 15 | los `alt`, `opt`, `loop` y demás Combined Fragments se utilizan conforme a su significado; | Conforme | Los siete fragmentos son alt de selección excluyente; no se atribuye concurrencia ni repetición. |
| 16 | las guardas expresan condiciones funcionales comprensibles; | Conforme | Las quince guardas expresan condiciones funcionales y no detalles técnicos; §§4/5. |
| 17 | los operandos funcionalmente vacíos no contienen mensajes artificiales de relleno; | Conforme | Cada operando conserva interacción funcional necesaria; no hay mensajes añadidos para rellenar alternativas vacías. |
| 18 | los fragmentos anidados pertenecen estructuralmente al operando correcto; | Conforme | XMI confirma padre y operando de los siete fragmentos y contexto de ambos eventos de cada mensaje; §11. |
| 19 | las repeticiones estructurales intencionadas se distinguen de duplicaciones accidentales; | Conforme | Solicitudes de conservación y salidas repetidas pertenecen a ramas distintas; no son ejecuciones acumulativas ni mensajes duplicados accidentales. |
| 20 | los errores y excepciones significativos están correctamente diferenciados; | Conforme | Se separan falta de facultad, propuesta inadmisible, cambio esencial, no confirmación, garantía no acreditada y límites después de baja. |
| 21 | el Resultado funcional se mantiene diferenciado del estado efectivo, trazabilidad, incidencia y comunicación cuando corresponda; | Conforme | La respuesta distingue hechos de baja, asignación efectiva e histórico; comunicar no completa ni revierte los efectos; §7. |
| 22 | no se mezclan innecesariamente niveles conceptual, de diseño y técnico; | Conforme | §§3/7/8 mantienen nivel conceptual y no introducen implementación o duración física. |
| 23 | la trazabilidad con `CU`, `DA`, `PRC`, `RF`, reglas, `DOM`, `ARQ` o `ADR` resulta suficiente; | Conforme | §§2/7 conservan trazabilidad a CU-067, DA-066, PRC-016, RF-SEG, RN-SEG/RN-AUD, DOM y DC-001. |
| 24 | las transformaciones entre `CU`, `DA` y `DS` conservan el significado funcional sin exigir correspondencia uno a uno; | Conforme | §7 relaciona bloques con nodos de DA-066 y conserva la semántica de CU-067 sin imponer correspondencia uno a uno. |
| 25 | la materialización UML no contradice la fuente canónica; | Conforme | Imagen y XMI corregidos coinciden en nombres, tipos, extremos, Documentation y estructura; cierre §11. |
| 26 | los elementos existentes del modelo se reutilizan cuando corresponde; | Conforme | Actor general reutilizado; responsabilidades reutilizables sólo cuando su identidad conceptual coincide; §§3/8. |
| 27 | no existe duplicidad injustificada de actores u otros elementos UML; | Conforme | Cinco participantes sin Actor duplicado por Usuario destinatario, Rol o Permiso; modelo contrastado en §11. |
| 28 | la representación no depende de tecnologías todavía no decididas; | Conforme | No hay frameworks, almacenamiento, colas, bloqueos, sesiones o tecnologías impuestas; §7. |
| 29 | el diagrama aporta información adicional respecto de la especificación textual; | Conforme | Hace visible quién resuelve Configuracion, quién garantiza/aplica y quién conserva, con orden temporal que el texto del CU no muestra por sí solo. |
| 30 | la documentación necesaria para cada elemento UML está disponible durante su creación; | Conforme | §§2/3/5/6 conservan Documentation canónica de diagrama, participantes, fragmentos, operandos y mensajes. |
| 31 | la guía de construcción permite reproducir el diagrama mediante lectura lineal, sin búsquedas documentales repetitivas ni necesidad de memorizar códigos auxiliares; | Conforme | Guía §§1–4 presenta preparación, mapa, fragmentos exteriores/interiores y los 50 pasos con los datos locales necesarios. |
| 32 | todo mensaje y reply posee ubicación estructural explícita, aunque se encuentre a nivel principal; | Conforme | Cada paso declara toda su ruta de pertenencia, incluido nivel principal; cotejado con el árbol canónico. |
| 33 | todo mensaje y reply posee posición relativa suficiente respecto de mensajes y Combined Fragments vecinos; | Conforme | Cada mensaje y fragmento identifica posición anterior y posterior mediante nombres humanos; validación de los 50 pasos y siete fragmentos. |
| 34 | la ausencia de ubicación nunca se utiliza como convención implícita de `nivel principal`; | Conforme | Nivel principal se declara expresamente; la omisión de ruta no se utiliza como convención. |
| 35 | cuando existan Combined Fragments, la guía incluye antes de su construcción un mapa visual textual completo de jerarquía, operandos, anidamientos y orden relativo; | Conforme | Guía §2 contiene el mapa completo antes de construir los fragmentos en §3. |
| 36 | el mapa visual utiliza nombres humanos y su sangría corresponde con la pertenencia estructural que deberá materializarse en Visual Paradigm; | Conforme | La sangría del mapa sigue la jerarquía de los alt y utiliza nombres humanos, no Fn/CF como etiquetas. |
| 37 | cada Combined Fragment anidado identifica explícitamente padre, operando padre y posición relativa, sin depender de expresiones ambiguas; | Conforme | Cada fragmento anidado declara padre, operando padre y posición relativa completos en su paso. |
| 38 | toda referencia operativa a participantes, mensajes, replies, Combined Fragments u otros elementos utiliza su nombre humano y deja el código, cuando exista, como referencia auxiliar; | Conforme | Nombres humanos en mensajes, replies, participantes, fragmentos y checkpoints; E01 y equivalentes sólo referencias auxiliares. |
| 39 | cada paso de construcción incorpora localmente la `Documentation` exacta y los datos de posición, origen/destino, guarda, anidamiento o tipo necesarios según el elemento; | Conforme | Los 50 pasos y siete fragmentos incorporan Documentation exacta, tipo y ubicación; mensajes con origen/destino y replies con su solicitud. |
| 40 | los checkpoints se agrupan en bloques amplios y significativos y describen con nombres humanos qué se comprueba; | Conforme | Guía §5 agrupa comprobaciones en contexto, propuesta, garantía/baja y resultados/alternativas. |
| 41 | cuando la estructura sea suficientemente compleja, el XMI confirma la pertenencia estructural esperada; | Conforme | XMI fav(20261017-112754).xmi confirma estructura compleja; ambos eventos de los mensajes se cotejan, no sólo los rectángulos gráficos. |
| 42 | la apariencia gráfica no se utiliza como sustituto de la comprobación estructural cuando exista ambigüedad; | Conforme | La imagen acredita legibilidad; el XMI acredita extremos y pertenencia estructural; funciones diferenciadas en §11. |
| 43 | la materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica; | Conforme | Correspondencia fuente–guía–imagen–XMI cerrada; seis Documentation y extremos 16/17 corregidos; §11. |
| 44 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador DS-018, título y nombre físico estables conforme a NOM-001; rutas y enlaces relativos comprobados. |
| 45 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README de la familia e inventario §26.203 reflejan DS-018 y guía 1.0 Consolidados, con los pendientes externos diferenciados. |

**Contraste global:** CU-067 §§2–7 y DA-066 §§2/3 mantienen propósito, alcance, facultad, confirmación y revalidación de la propuesta conjunta. RN-SEG-001/002/003/004/005 y RF-SEG-001/002 sustentan la autorización mediante UsuarioRol/PermisoRol y la garantía efectiva del Rol por defecto. DOM-001 y DOM-003 §§12.1/12.3/12.9 distinguen referencia configurada, resolución aplicable y asignación efectiva; DC-001 conserva relaciones y multiplicidades sin clases nuevas. PRC-016 §§8.17/8.20/8.43–8.47/9.5 sustenta garantía previa a baja e histórico. RN-AUD-001/002/003/004 mantiene el histórico funcional independiente de Auditoria, y RF-CAL-001/006 conserva el significado funcional de Fecha.

Comprobados propósito, alcance, estructura, coherencia interna y transversal, dependencias, terminología, rutas y enlaces, cabeceras, fechas, versión, pendientes y trazabilidad conforme a ARQ-000 §21.18. NOM-001 §14.4 fija 1.0 como primera consolidación; NOM-002 §§24.8/24.9 y DS-000 conservan identidad y semántica UML; NOM-004 §§9/10 mantiene la guía separada y autocontenida con Documentation exacta. No se ha cambiado ningún nombre, Documentation exacta, tipo, extremo, guarda o anidamiento de la interacción acreditada; no se requiere otra exportación por estas correcciones documentales.

**Límites del cierre:** se consolida DS-018 y su guía. CU-067/DA-066 mantienen sus versiones 1.2; el recontraste editorial de DA-066 por terminología por defecto sigue pendiente e independiente (§26.200). RF-000 y DOM-002 mantienen 0.9 En revisión. CU-068/DA-067 y sus guías conservan 0.1 En elaboración, sin nuevo DS; la construcción/contraste de DA-067 sigue pendiente. Continúan la pausa de DC-031 y la futura materialización temática de casos de uso. No se extiende esta revisión al resto de diagramas del XMI.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
