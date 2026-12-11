# DS-022 — Validar un Buque antes de su utilización como Recurso

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-022 — Validar un Buque antes de su utilización como Recurso.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-022 — Validar un Buque antes de su utilización como Recurso |
| **Identificador** | DS-022 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-27 |
| **Descripción** | Representa la colaboración conceptual para validar un Buque antes de uso: autorización y precisión, delimitación de momentos/compromiso, activo, disponibilidad contextual con cobertura, condiciones y fundamento por iteración, síntesis conjunta, revalidación y respuesta acotada sin activar, reservar, asignar o registrar utilización efectiva. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-004/011/012/013 · CU-011/013/014/088/091/092/096 · DA-010/013/090/095 · DS-010/020/021/022 |
| **Dependencias** | RF-REC-003 · RN-REC-001/002/003/006 · RN-PRA-005 cuando corresponda · DOM-003 §§9.2–9.6 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes temporales/documentales/normativas aplicables |
| **Palabras clave** | Buque, activo, disponibilidad, compromiso, uso, condiciones, fundamento, replies, alcance |

---

## Índice

- [1. Propósito, nivel y justificación](#1-propósito-nivel-y-justificación)
- [2. Participantes y responsabilidades](#2-participantes-y-responsabilidades)
- [3. Mapa completo de jerarquía y orden](#3-mapa-completo-de-jerarquía-y-orden)
- [4. Fragmentos y operandos canónicos](#4-fragmentos-y-operandos-canónicos)
- [5. Mensajes y replies canónicos](#5-mensajes-y-replies-canónicos)
- [6. Correspondencia de replies y recorridos](#6-correspondencia-de-replies-y-recorridos)
- [7. Semántica, trazabilidad y activaciones](#7-semántica-trazabilidad-y-activaciones)
- [8. Construcción, comprobación y estado](#8-construcción-comprobación-y-estado)
- [9. Primer contraste material y ajustes](#9-primer-contraste-material-y-ajustes)
- [10. Corrección y cierre material](#10-corrección-y-cierre-material)
- [11. Revisión formal y global](#11-revisión-formal-y-global)

---

## 1. Propósito, nivel y justificación

Derivado de [CU-096](../../05-casos-uso/CU-08-recursos-logistica/CU-096-Validar-un-Buque-antes-de-su-utilizacion-como-Recurso.md) y [DA-095](../DA-diagramas-actividad/03-planificacion-y-recursos/DA-095-Validar-un-Buque-antes-de-su-utilizacion-como-Recurso.md). Nivel conceptual o de análisis. DS justificado en §26.395; DA material cerrado §26.397; desarrollo §26.398.

Aporta colaboración temporal: contexto y compromiso antes de consulta especializada de disponibilidad; respuesta con cobertura/límites distinta de activo y condiciones; integración conjunta antes de revalidar y responder. No se copia el procedimiento interno de disponibilidad o se equipara llamada con resultado suficiente.

Precedentes DS-010 §§5.4–5.5 y DS-020 contrastados en selección/desarrollo CU/DA: condiciones especializadas y disponibilidad distintas, sin selección/asignación. DS-021 como forma de guía, replies y pertenencia estructural, sin importar capacitación profesional. Contraste documental acotado; no nueva revisión visual/XMI de anteriores o copia obligatoria de cantidades.

**Nombre exacto del Sequence Diagram y de la Interaction:** DS-022 — Validar un Buque antes de su utilización como Recurso.

**Documentation exacta del diagrama y de la Interaction:**

> Representa la colaboración conceptual para validar un Buque antes de uso: autorización y precisión, delimitación de momentos/compromiso, activo, disponibilidad contextual con cobertura, condiciones y fundamento por iteración, síntesis conjunta, revalidación y respuesta acotada sin activar, reservar, asignar o registrar utilización efectiva.

## 2. Participantes y responsabilidades

| Posición | Participante | Tipo | Documentation exacta |
| --- | --- | --- | --- |
| 1 | Gestor | Actor reutilizado | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |
| 2 | Coordinación de validación del Buque | Lifeline conceptual | Responsabilidad conceptual que coordina autorización, precisión de Buque y uso, consultas de activo, disponibilidad y condiciones, valoración conjunta, revalidación y respuesta, sin activar, reservar, asignar o registrar utilización efectiva. |
| 3 | Condiciones del Buque para el uso | Lifeline conceptual | Responsabilidad conceptual que delimita Buque, actividad, función y momentos/compromiso, aporta comprobación de activo y condiciones, aplicabilidad y hechos/acreditaciones existentes pertinentes, sin activar, realizar mantenimiento o acreditar evidencia nueva. |
| 4 | Disponibilidad para el compromiso | Lifeline conceptual | Responsabilidad conceptual que aporta e interpreta comprobación o fundamento de disponibilidad utilizable para Buque, finalidad y periodo, con cobertura, vigencia, causa suficiente o límites; no confunde disponibilidad con activo o aptitud ni gestiona reservas, conflictos o asignaciones. |
| 5 | Valoración del uso y fundamento | Lifeline conceptual | Responsabilidad conceptual que valora condiciones, relaciona fundamento, integra activo/disponibilidad/condiciones y atiende conservación exigible o motivos de impedimento, sin autorización legal, asignación, utilización efectiva o consulta de Auditoria. |

Los participantes internos son responsabilidades conceptuales, no clases, servicios, tablas, capas o autoridades externas. Gestor reutiliza Actor canónico con Documentation general. Buque es sujeto, no Actor/lifeline por aparecer en datos; no participante por Documento, condición o alternativa. Condiciones del Buque para el uso aporta tanto reglas/contexto como hechos existentes autorizados; no se fuerza una separación técnica adicional.

## 3. Mapa completo de jerarquía y orden

cinco participantes, 43 mensajes: 21 síncronos —19 entre participantes y dos self-messages— y 22 replies; seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas.

Mapa completo previo a la construcción de marcos. Sangría por pertenencia estructural y orden de elementos hermanos por posición local. Operandos hermanos de alt son excluyentes. Nombres humanos como referencias, sin obligar a mostrar títulos que Visual Paradigm no permita.

- Solicitar validación de un Buque
- Comprobar autorización de validación
- **Autorización de validación (alt)**
  - **[autorizada]**
    - Solicitar precisión de Buque y uso
    - Aportar Buque, actividad y alcance
    - Delimitar Buque y contexto de utilización
    - Devolver contexto y alcance de validación
    - **Contexto interpretable (alt)**
      - **[interpretable]**
        - Determinar momentos y compromiso del uso
        - Devolver compromiso, momentos y límites
        - Comprobar condición funcional de activo
        - Devolver condición de activo y fundamento
        - Obtener disponibilidad para el compromiso
        - Devolver disponibilidad, cobertura y límites
        - Identificar condiciones del uso y cobertura
        - Devolver condiciones, fuentes y cobertura
        - **Comprobación por condición (loop)**
          - **[quedan condiciones por comprobar]**
            - Determinar aplicabilidad de la condición
            - Devolver aplicabilidad y fundamento
            - **Aplicabilidad de la condición (alt)**
              - **[aplicable]**
                - Consultar hechos y acreditaciones existentes
                - Devolver hechos y límites de comprobación
                - **Hechos interpretables (alt)**
                  - **[suficientes y coherentes]**
                    - Valorar condición del Buque para el uso
                    - Devolver valoración contextual de condición
                  - **[insuficientes o incoherentes]**
                    - Delimitar incertidumbre de la condición
                    - Devolver límites de valoración
              - **[no aplicable]**
                - Identificar condición no aplicable
                - Devolver no aplicabilidad fundamentada
              - **[indeterminada]**
                - Delimitar aplicabilidad indeterminada
                - Devolver límites de aplicabilidad
            - Relacionar condición, fundamento y límites
            - Confirmar fundamento de la condición
        - Interpretar conjuntamente activo, disponibilidad y condiciones
        - Devolver validación integral, fundamento y alcance
        - Revalidar alcance y autorización de respuesta
        - **Continuidad de la respuesta (alt)**
          - **[vigente y autorizada]**
            - Atender fundamento y conservación exigibles
            - Devolver conservación y límites
            - Informar validación, fundamento y límites
          - **[sin vigencia o autorización suficiente]**
            - Atender motivo del impedimento de respuesta
            - Devolver fundamento del impedimento de respuesta
            - Informar impedimento de respuesta
      - **[no interpretable]**
        - Atender motivo del impedimento de contexto
        - Devolver fundamento del impedimento de contexto
        - Informar impedimento de contexto
  - **[no autorizada]**
    - Atender motivo del impedimento de autorización
    - Devolver fundamento del impedimento de autorización
    - Informar impedimento de autorización

Activo y disponibilidad se obtienen fuera del loop, después de delimitar momentos/compromiso y antes de condiciones. Relacionar condición, fundamento y límites y su reply permanecen dentro del loop después del alt de aplicabilidad. Hechos interpretables sólo pertenece a aplicable. Síntesis y revalidación fuera del loop. Las cuatro respuestas terminales son alternativas a la solicitud inicial, sin continuidad entre operandos hermanos.

## 4. Fragmentos y operandos canónicos

### Autorización de validación

Operador **alt**. Padre y operando: **Nivel principal — fuera de cualquier Combined Fragment**. Posición: Después de Comprobar autorización de validación. Final de nivel principal.

**Documentation exacta del fragmento:**

> Separa facultad suficiente de denegación antes de consultar hechos protegidos; autorización de acceso no equivale a aptitud del Buque.

**Operando 1 — [autorizada] — Documentation exacta:**

> Permite precisar identidades y alcance y resolver contexto antes de comprobaciones especializadas.

**Operando 2 — [no autorizada] — Documentation exacta:**

> Atiende motivo permitido sin consultar hechos protegidos o afirmar causa material contraria al uso.

### Contexto interpretable

Operador **alt**. Padre y operando: **Dentro de Autorización de validación → [autorizada]**. Posición: Después de Devolver contexto y alcance de validación. Final de este operando.

**Documentation exacta del fragmento:**

> Separa contexto suficiente para momentos y compromiso de impedimento esencial, sin sustituir Buque, actividad o tiempo.

**Operando 1 — [interpretable] — Documentation exacta:**

> Delimita compromiso, obtiene activo y disponibilidad, comprueba condiciones y sintetiza conjuntamente antes de revalidar.

**Operando 2 — [no interpretable] — Documentation exacta:**

> Comunica impedimento sin comprobaciones especializadas o contexto fabricado.

### Comprobación por condición

Operador **loop**. Padre y operando: **Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable]**. Posición: Después de Devolver condiciones, fuentes y cobertura. Antes de Interpretar conjuntamente activo, disponibilidad y condiciones.

**Documentation exacta del fragmento:**

> Repite una condición pertinente por iteración, aplicabilidad antes de hechos y fundamento antes de repetir; no consulta disponibilidad de nuevo por cada condición o reintenta automáticamente.

**Operando 1 — [quedan condiciones por comprobar] — Documentation exacta:**

> Comprueba otra condición pertinente; cero iteraciones no sustenta aptitud ni las tres dimensiones del uso.

### Aplicabilidad de la condición

Operador **alt**. Padre y operando: **Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar]**. Posición: Después de Devolver aplicabilidad y fundamento. Antes de Relacionar condición, fundamento y límites.

**Documentation exacta del fragmento:**

> Distingue aplicable, no aplicable e indeterminada; sólo aplicable consulta hechos/acreditaciones pertinentes.

**Operando 1 — [aplicable] — Documentation exacta:**

> Consulta hechos existentes y distingue suficiencia antes de valorar.

**Operando 2 — [no aplicable] — Documentation exacta:**

> Relaciona no aplicabilidad sin consultar esos hechos o contarla como prueba favorable.

**Operando 3 — [indeterminada] — Documentation exacta:**

> Delimita incertidumbre de exigencia sin consultas por defecto o incumplimiento ficticio.

### Hechos interpretables

Operador **alt**. Padre y operando: **Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable]**. Posición: Después de Devolver hechos y límites de comprobación. Final de este operando.

**Documentation exacta del fragmento:**

> Distingue fundamento suficiente/coherente de información limitada; pendiente o recuperación fallida no equivalen a incumplimiento.

**Operando 1 — [suficientes y coherentes] — Documentation exacta:**

> Valora la condición según fuentes y momentos, sin concluir todavía aptitud conjunta.

**Operando 2 — [insuficientes o incoherentes] — Documentation exacta:**

> Delimita incertidumbre y actuación responsable necesaria sin acreditación nueva.

### Continuidad de la respuesta

Operador **alt**. Padre y operando: **Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable]**. Posición: Después de Revalidar alcance y autorización de respuesta. Final de este operando.

**Documentation exacta del fragmento:**

> Separa respuesta vigente/autorizada de impedimento sobrevenido; conservación limitada es contenido de respuesta y no nueva calificación material del uso.

**Operando 1 — [vigente y autorizada] — Documentation exacta:**

> Atiende conservación exigible y responde con validación y límites permitidos.

**Operando 2 — [sin vigencia o autorización suficiente] — Documentation exacta:**

> Atiende impedimento y responde sin presentar conclusión anterior como vigente.

## 5. Mensajes y replies canónicos

Orden documental por ocurrencias dentro de operandos; hermanos de alt son alternativas. Códigos auxiliares fuera de Name/Documentation.

| Referencia | Tipo | Origen → Destino | Nombre | Ubicación estructural completa | Documentation exacta |
| --- | --- | --- | --- | --- | --- |
| M01 | Synchronous Message | Gestor → Coordinación de validación del Buque | Solicitar validación de un Buque | Nivel principal — fuera de cualquier Combined Fragment | Solicita validar conjuntamente activo, disponibilidad y condiciones exigibles para un Buque y uso concretos, sin alta, activación, reserva o asignación. |
| M02 | Self Message síncrono | Coordinación de validación del Buque → Coordinación de validación del Buque | Comprobar autorización de validación | Nivel principal — fuera de cualquier Combined Fragment | Comprueba facultad específica sobre consulta y referencias antes de recuperar hechos protegidos; función de Gestor, propiedad o asignación no otorgan permiso universal. |
| M03 | Synchronous Message | Coordinación de validación del Buque → Gestor | Solicitar precisión de Buque y uso | Dentro de Autorización de validación → [autorizada] | Solicita precisar Buque, actividad, función, Empresa/ámbito y referencias temporales pertinentes tras autorización inicial, sin revelar hechos protegidos. |
| M04 | Reply Message | Gestor → Coordinación de validación del Buque | Aportar Buque, actividad y alcance | Dentro de Autorización de validación → [autorizada] | Responde con identidades y alcance pretendidos, sin activar, asignar o fabricar periodos y hechos desconocidos. |
| M05 | Synchronous Message | Coordinación de validación del Buque → Condiciones del Buque para el uso | Delimitar Buque y contexto de utilización | Dentro de Autorización de validación → [autorizada] | Solicita resolver identidad del Buque, actividad/función, ámbito y referencias temporales esenciales sin sustituir recurso o confundir asignación con utilización. |
| M06 | Reply Message | Condiciones del Buque para el uso → Coordinación de validación del Buque | Devolver contexto y alcance de validación | Dentro de Autorización de validación → [autorizada] | Devuelve contexto interpretable y referencias pertinentes o impedimento esencial de identidad/alcance, sin concluir todavía activo, disponibilidad o aptitud. |
| M07 | Synchronous Message | Coordinación de validación del Buque → Condiciones del Buque para el uso | Determinar momentos y compromiso del uso | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita delimitar momentos exigibles y periodo completo según fuentes, con preparación, desplazamientos, uso, regreso u otras fases sólo cuando procedan; sin imponer todas o inventar duraciones. |
| M08 | Reply Message | Condiciones del Buque para el uso → Coordinación de validación del Buque | Devolver compromiso, momentos y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve referencias temporales y compromiso sustentados o límites pertinentes; una parte del periodo no equivale a todo el compromiso y la Fecha de consulta no sustituye momento exigible. |
| M09 | Synchronous Message | Coordinación de validación del Buque → Condiciones del Buque para el uso | Comprobar condición funcional de activo | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita comprobar activo mediante hechos pertinentes y autorizados del momento exigible, sin imponer atributo o Estado único ni activar el Buque. |
| M10 | Reply Message | Condiciones del Buque para el uso → Coordinación de validación del Buque | Devolver condición de activo y fundamento | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve activo sustentado, no activo sustentado o incertidumbre, con momento, fundamento y límites; registro, ausencia de baja conocida o asignación anterior no prueban actividad suficiente por sí solos. |
| M11 | Synchronous Message | Coordinación de validación del Buque → Disponibilidad para el compromiso | Obtener disponibilidad para el compromiso | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita comprobación o fundamento utilizable de disponibilidad para Buque, finalidad y periodo delimitados. No representa el recorrido interno completo de CU-091 ni ejecuta reserva, resolución de conflictos o mantenimiento. |
| M12 | Reply Message | Disponibilidad para el compromiso → Coordinación de validación del Buque | Devolver disponibilidad, cobertura y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve disponibilidad sustentada, causa suficiente de indisponibilidad o información limitada, con identidad, finalidad, periodo, cobertura y vigencia pertinentes; consulta sin respuesta suficiente, ausencia de conflictos conocidos o periodo parcial no acreditan disponibilidad completa. |
| M13 | Synchronous Message | Coordinación de validación del Buque → Condiciones del Buque para el uso | Identificar condiciones del uso y cobertura | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita fuentes y condiciones especializadas, combinaciones/alternativas admitidas y cobertura según uso/momentos; compatibilidad de transporte sólo cuando proceda y distinta de aptitud náutica. |
| M14 | Reply Message | Condiciones del Buque para el uso → Coordinación de validación del Buque | Devolver condiciones, fuentes y cobertura | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve condiciones pertinentes y composición admitida con cobertura conocida o limitada, sin lista universal, equivalencias nuevas o aptitud inferida de clasificación Tipo. |
| M15 | Synchronous Message | Coordinación de validación del Buque → Condiciones del Buque para el uso | Determinar aplicabilidad de la condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Solicita aplicabilidad contextual y temporal de una condición antes de recuperar sus hechos protegidos. |
| M16 | Reply Message | Condiciones del Buque para el uso → Coordinación de validación del Buque | Devolver aplicabilidad y fundamento | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Devuelve aplicable, no aplicable o indeterminada con fundamento permitido; desconocimiento no equivale a ausencia de exigencia ni no aplicable a prueba favorable. |
| M17 | Synchronous Message | Coordinación de validación del Buque → Condiciones del Buque para el uso | Consultar hechos y acreditaciones existentes | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] | Solicita sólo hechos/acreditaciones/comprobaciones existentes pertinentes y autorizados de condición confirmada aplicable, sin iniciar aportación, subsanación, reconocimiento o acreditación nueva. |
| M18 | Reply Message | Condiciones del Buque para el uso → Coordinación de validación del Buque | Devolver hechos y límites de comprobación | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] | Devuelve hechos utilizables con correspondencia, procedencia, vigencia y límites de suficiencia, coherencia o acceso; pendiente o recuperación fallida no significa incumplimiento material. |
| M19 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Valorar condición del Buque para el uso | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [suficientes y coherentes] | Solicita valorar condición con hechos suficientes y coherentes según fuente y momentos, sin convertir dato de alternativa aislada en veto universal o clasificación en capacidad. |
| M20 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver valoración contextual de condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [suficientes y coherentes] | Devuelve cumplimiento o incumplimiento fundado de la condición, alcance y límites, sin decidir todavía validación integral o crear una acreditación. |
| M21 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Delimitar incertidumbre de la condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [insuficientes o incoherentes] | Solicita delimitar fuentes, hechos, acreditaciones, vigencia o acceso insuficientes sin convertir información ausente o contradictoria en causa material contraria al uso. |
| M22 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver límites de valoración | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [insuficientes o incoherentes] | Devuelve conocimiento y lagunas, incluida necesidad de actuación responsable cuando proceda, sin ejecutarla o fabricar activo, disponibilidad o aptitud. |
| M23 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Identificar condición no aplicable | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [no aplicable] | Solicita incorporar no aplicabilidad y fundamento sin recuperar hechos como aplicables ni tratarla como prueba favorable o negativa del uso. |
| M24 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver no aplicabilidad fundamentada | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [no aplicable] | Devuelve condición no aplicable y contexto para relacionarlos con el resto, sin concluir aptitud global. |
| M25 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Delimitar aplicabilidad indeterminada | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada] | Solicita delimitar incertidumbre de exigencia sin consultar por defecto hechos cuya pertinencia no está establecida. |
| M26 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver límites de aplicabilidad | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada] | Devuelve límites de fuente, contexto o tiempo que impiden decidir exigencia, sin convertirlos en no exigencia o incumplimiento material. |
| M27 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Relacionar condición, fundamento y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Solicita relacionar condición, fuentes, hechos/acreditaciones usados, valoración y límites antes de repetir, sin registro persistente, instantánea o Auditoria universales por iteración. |
| M28 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Confirmar fundamento de la condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Devuelve relación interpretable de comprobación y límites para síntesis conjunta, sin nueva acreditación, activación o modificación de fuentes. |
| M29 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Interpretar conjuntamente activo, disponibilidad y condiciones | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita integrar las tres dimensiones para todo el alcance necesario. Uso favorable requiere activo, disponibilidad y condiciones suficientemente fundados; causa necesaria decisiva puede impedir uso con otros límites explícitos que no alteren su fundamento. Sin conclusión suficiente o con contradicción no resuelta se conservan límites. |
| M30 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver validación integral, fundamento y alcance | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve uso sustentado, uso impedido por causa material decisiva o comprobación limitada para Buque, uso, ámbito y tiempos. No presenta dimensión/periodo parcial como validación integral favorable ni la falta de datos como incumplimiento; no activación, autorización legal o asignación producidas. |
| M31 | Self Message síncrono | Coordinación de validación del Buque → Coordinación de validación del Buque | Revalidar alcance y autorización de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Revalida identidad/contexto, uso, compromiso, momentos, vigencia del fundamento y autorización de respuesta. No garantiza futuro, repite automáticamente o sustituye controles del proceso que finalmente utiliza. |
| M32 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Atender fundamento y conservación exigibles | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Solicita atender fundamento e histórico realmente exigibles de validación revalidada, sin nuevo registro, instantánea, acreditación o Auditoria universales. |
| M33 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver conservación y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Devuelve conservación satisfecha o límites de parcialidad, fallo o indeterminación; puede satisfacerse sin registro nuevo y no recalcula activo, disponibilidad o resultado material. |
| M34 | Reply Message | Coordinación de validación del Buque → Gestor | Informar validación, fundamento y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Responde a solicitud inicial con validación revalidada, alcance, fundamento y límites permitidos, incluidos los de conservación, sin cierre íntegro ficticio, garantía futura, asignación, utilización efectiva o recepción acreditada. |
| M35 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Atender motivo del impedimento de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Solicita atender motivo y trazabilidad exigibles/permitidos cuando no puede emitirse respuesta vigente y autorizada, sin cambiar silenciosamente recurso, actividad o tiempo. |
| M36 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver fundamento del impedimento de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Devuelve motivo permitido y límites de conservación del impedimento sobrevenido sin presentar la validación preparada como actual. |
| M37 | Reply Message | Coordinación de validación del Buque → Gestor | Informar impedimento de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Responde a solicitud inicial con impedimento permitido y límites sin atribuir por ello inactividad, indisponibilidad o ineptitud material del Buque. |
| M38 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Atender motivo del impedimento de contexto | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable] | Solicita atender identidad, uso o tiempo esenciales no interpretables, sin consultas especializadas o contexto alternativo fabricado. |
| M39 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver fundamento del impedimento de contexto | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable] | Devuelve motivo permitido y conservación exigible o límites sin fabricar Buque, actividad, compromiso o duraciones. |
| M40 | Reply Message | Coordinación de validación del Buque → Gestor | Informar impedimento de contexto | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable] | Responde a solicitud inicial con contexto impedido y límites permitidos, sin concluir una causa material contraria al uso. |
| M41 | Synchronous Message | Coordinación de validación del Buque → Valoración del uso y fundamento | Atender motivo del impedimento de autorización | Dentro de Autorización de validación → [no autorizada] | Solicita atender sólo motivo y trazabilidad permitidos/exigibles de facultad insuficiente, sin consultar hechos protegidos de activo, disponibilidad o condiciones. |
| M42 | Reply Message | Valoración del uso y fundamento → Coordinación de validación del Buque | Devolver fundamento del impedimento de autorización | Dentro de Autorización de validación → [no autorizada] | Devuelve motivo y límites permitidos de denegación sin revelar hechos protegidos o afirmar invalidez material. |
| M43 | Reply Message | Coordinación de validación del Buque → Gestor | Informar impedimento de autorización | Dentro de Autorización de validación → [no autorizada] | Responde a solicitud inicial con falta de facultad y límites permitidos sin activar, asignar o afirmar inactividad, indisponibilidad o ineptitud del Buque. |


| Mensaje | Posición relativa |
| --- | --- |
| Solicitar validación de un Buque (M01) | Al inicio de nivel principal. Antes de Comprobar autorización de validación. |
| Comprobar autorización de validación (M02) | Después de Solicitar validación de un Buque. Antes de abrir Autorización de validación. |
| Solicitar precisión de Buque y uso (M03) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada]. Antes de Aportar Buque, actividad y alcance. |
| Aportar Buque, actividad y alcance (M04) | Después de Solicitar precisión de Buque y uso. Antes de Delimitar Buque y contexto de utilización. |
| Delimitar Buque y contexto de utilización (M05) | Después de Aportar Buque, actividad y alcance. Antes de Devolver contexto y alcance de validación. |
| Devolver contexto y alcance de validación (M06) | Después de Delimitar Buque y contexto de utilización. Antes de abrir Contexto interpretable. |
| Determinar momentos y compromiso del uso (M07) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable]. Antes de Devolver compromiso, momentos y límites. |
| Devolver compromiso, momentos y límites (M08) | Después de Determinar momentos y compromiso del uso. Antes de Comprobar condición funcional de activo. |
| Comprobar condición funcional de activo (M09) | Después de Devolver compromiso, momentos y límites. Antes de Devolver condición de activo y fundamento. |
| Devolver condición de activo y fundamento (M10) | Después de Comprobar condición funcional de activo. Antes de Obtener disponibilidad para el compromiso. |
| Obtener disponibilidad para el compromiso (M11) | Después de Devolver condición de activo y fundamento. Antes de Devolver disponibilidad, cobertura y límites. |
| Devolver disponibilidad, cobertura y límites (M12) | Después de Obtener disponibilidad para el compromiso. Antes de Identificar condiciones del uso y cobertura. |
| Identificar condiciones del uso y cobertura (M13) | Después de Devolver disponibilidad, cobertura y límites. Antes de Devolver condiciones, fuentes y cobertura. |
| Devolver condiciones, fuentes y cobertura (M14) | Después de Identificar condiciones del uso y cobertura. Antes de abrir Comprobación por condición. |
| Determinar aplicabilidad de la condición (M15) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar]. Antes de Devolver aplicabilidad y fundamento. |
| Devolver aplicabilidad y fundamento (M16) | Después de Determinar aplicabilidad de la condición. Antes de abrir Aplicabilidad de la condición. |
| Consultar hechos y acreditaciones existentes (M17) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable]. Antes de Devolver hechos y límites de comprobación. |
| Devolver hechos y límites de comprobación (M18) | Después de Consultar hechos y acreditaciones existentes. Antes de abrir Hechos interpretables. |
| Valorar condición del Buque para el uso (M19) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [suficientes y coherentes]. Antes de Devolver valoración contextual de condición. |
| Devolver valoración contextual de condición (M20) | Después de Valorar condición del Buque para el uso. Final de este operando. |
| Delimitar incertidumbre de la condición (M21) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [insuficientes o incoherentes]. Antes de Devolver límites de valoración. |
| Devolver límites de valoración (M22) | Después de Delimitar incertidumbre de la condición. Final de este operando. |
| Identificar condición no aplicable (M23) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [no aplicable]. Antes de Devolver no aplicabilidad fundamentada. |
| Devolver no aplicabilidad fundamentada (M24) | Después de Identificar condición no aplicable. Final de este operando. |
| Delimitar aplicabilidad indeterminada (M25) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada]. Antes de Devolver límites de aplicabilidad. |
| Devolver límites de aplicabilidad (M26) | Después de Delimitar aplicabilidad indeterminada. Final de este operando. |
| Relacionar condición, fundamento y límites (M27) | Después de cerrar Aplicabilidad de la condición. Antes de Confirmar fundamento de la condición. Tras cerrar Aplicabilidad de la condición y su hijo Hechos interpretables, todavía dentro de Comprobación por condición. |
| Confirmar fundamento de la condición (M28) | Después de Relacionar condición, fundamento y límites. Final de este operando. Repetir sólo si quedan condiciones; Interpretar conjuntamente activo, disponibilidad y condiciones queda después de cerrar el loop. |
| Interpretar conjuntamente activo, disponibilidad y condiciones (M29) | Después de cerrar Comprobación por condición. Antes de Devolver validación integral, fundamento y alcance. |
| Devolver validación integral, fundamento y alcance (M30) | Después de Interpretar conjuntamente activo, disponibilidad y condiciones. Antes de Revalidar alcance y autorización de respuesta. |
| Revalidar alcance y autorización de respuesta (M31) | Después de Devolver validación integral, fundamento y alcance. Antes de abrir Continuidad de la respuesta. |
| Atender fundamento y conservación exigibles (M32) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada]. Antes de Devolver conservación y límites. |
| Devolver conservación y límites (M33) | Después de Atender fundamento y conservación exigibles. Antes de Informar validación, fundamento y límites. |
| Informar validación, fundamento y límites (M34) | Después de Devolver conservación y límites. Final de este operando. Respuesta terminal alternativa a Solicitar validación de un Buque, sin continuar por operandos hermanos. |
| Atender motivo del impedimento de respuesta (M35) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente]. Antes de Devolver fundamento del impedimento de respuesta. |
| Devolver fundamento del impedimento de respuesta (M36) | Después de Atender motivo del impedimento de respuesta. Antes de Informar impedimento de respuesta. |
| Informar impedimento de respuesta (M37) | Después de Devolver fundamento del impedimento de respuesta. Final de este operando. Respuesta terminal alternativa a Solicitar validación de un Buque, sin continuar por operandos hermanos. |
| Atender motivo del impedimento de contexto (M38) | Al inicio de este operando: Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable]. Antes de Devolver fundamento del impedimento de contexto. |
| Devolver fundamento del impedimento de contexto (M39) | Después de Atender motivo del impedimento de contexto. Antes de Informar impedimento de contexto. |
| Informar impedimento de contexto (M40) | Después de Devolver fundamento del impedimento de contexto. Final de este operando. Respuesta terminal alternativa a Solicitar validación de un Buque, sin continuar por operandos hermanos. |
| Atender motivo del impedimento de autorización (M41) | Al inicio de este operando: Dentro de Autorización de validación → [no autorizada]. Antes de Devolver fundamento del impedimento de autorización. |
| Devolver fundamento del impedimento de autorización (M42) | Después de Atender motivo del impedimento de autorización. Antes de Informar impedimento de autorización. |
| Informar impedimento de autorización (M43) | Después de Devolver fundamento del impedimento de autorización. Final de este operando. Respuesta terminal alternativa a Solicitar validación de un Buque, sin continuar por operandos hermanos. |

## 6. Correspondencia de replies y recorridos

| Reply | Solicitud a la que responde | Extremos |
| --- | --- | --- |
| Aportar Buque, actividad y alcance (M04) | Solicitar precisión de Buque y uso (M03) | Gestor → Coordinación de validación del Buque |
| Devolver contexto y alcance de validación (M06) | Delimitar Buque y contexto de utilización (M05) | Condiciones del Buque para el uso → Coordinación de validación del Buque |
| Devolver compromiso, momentos y límites (M08) | Determinar momentos y compromiso del uso (M07) | Condiciones del Buque para el uso → Coordinación de validación del Buque |
| Devolver condición de activo y fundamento (M10) | Comprobar condición funcional de activo (M09) | Condiciones del Buque para el uso → Coordinación de validación del Buque |
| Devolver disponibilidad, cobertura y límites (M12) | Obtener disponibilidad para el compromiso (M11) | Disponibilidad para el compromiso → Coordinación de validación del Buque |
| Devolver condiciones, fuentes y cobertura (M14) | Identificar condiciones del uso y cobertura (M13) | Condiciones del Buque para el uso → Coordinación de validación del Buque |
| Devolver aplicabilidad y fundamento (M16) | Determinar aplicabilidad de la condición (M15) | Condiciones del Buque para el uso → Coordinación de validación del Buque |
| Devolver hechos y límites de comprobación (M18) | Consultar hechos y acreditaciones existentes (M17) | Condiciones del Buque para el uso → Coordinación de validación del Buque |
| Devolver valoración contextual de condición (M20) | Valorar condición del Buque para el uso (M19) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Devolver límites de valoración (M22) | Delimitar incertidumbre de la condición (M21) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Devolver no aplicabilidad fundamentada (M24) | Identificar condición no aplicable (M23) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Devolver límites de aplicabilidad (M26) | Delimitar aplicabilidad indeterminada (M25) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Confirmar fundamento de la condición (M28) | Relacionar condición, fundamento y límites (M27) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Devolver validación integral, fundamento y alcance (M30) | Interpretar conjuntamente activo, disponibilidad y condiciones (M29) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Devolver conservación y límites (M33) | Atender fundamento y conservación exigibles (M32) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Informar validación, fundamento y límites (M34) | Solicitar validación de un Buque (M01) | Coordinación de validación del Buque → Gestor |
| Devolver fundamento del impedimento de respuesta (M36) | Atender motivo del impedimento de respuesta (M35) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Informar impedimento de respuesta (M37) | Solicitar validación de un Buque (M01) | Coordinación de validación del Buque → Gestor |
| Devolver fundamento del impedimento de contexto (M39) | Atender motivo del impedimento de contexto (M38) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Informar impedimento de contexto (M40) | Solicitar validación de un Buque (M01) | Coordinación de validación del Buque → Gestor |
| Devolver fundamento del impedimento de autorización (M42) | Atender motivo del impedimento de autorización (M41) | Valoración del uso y fundamento → Coordinación de validación del Buque |
| Informar impedimento de autorización (M43) | Solicitar validación de un Buque (M01) | Coordinación de validación del Buque → Gestor |


| Fuente CU/DA | Colaboración de DS-022 |
| --- | --- |
| CU-096 §§4–7 / DA-095 N02–N07 | Solicitud, autorización, precisión y delimitación del contexto |
| DA-095 N08 | Determinar momentos/compromiso y devolver alcance antes de disponibilidad |
| DA-095 N09 | Comprobar activo y devolver condición funcional/fundamento |
| DA-095 N10 | Consulta especializada de disponibilidad y respuesta con periodo/cobertura/límites |
| DA-095 N11–N15 | Condiciones/composición/cobertura y aplicabilidad antes de hechos |
| DA-095 N16–N22 | Hechos existentes pertinentes, valoración, no aplicabilidad o incertidumbre |
| DA-095 N23 → N12 | Relacionar fundamento antes de repetir, dentro del loop |
| DA-095 N24–N29 | Integrar activo, disponibilidad y condiciones, fuera del loop; conclusión y límites como contenido de respuesta |
| DA-095 N30–N35 | Revalidación, conservación exigible y reply al Gestor, sin nuevo alt por conservación |
| DA-095 N36–N38 | Motivo permitido y respuestas terminales de impedimento de consulta/respuesta |

No conversión uno a uno de nodos en mensajes. Una respuesta parcial de disponibilidad no cubre compromiso integral; condición desconocida no demuestra incumplimiento. No se activa, asigna, acredita evidencia nueva o registra utilización efectiva. Consulta anticipada no sustituye controles del momento de uso.

## 7. Semántica, trazabilidad y activaciones

Los participantes internos son responsabilidades conceptuales, no clases, servicios, tablas, capas o autoridades externas. Gestor reutiliza Actor canónico con Documentation general. Buque es sujeto, no Actor/lifeline por aparecer en datos; no participante por Documento, condición o alternativa. Condiciones del Buque para el uso aporta tanto reglas/contexto como hechos existentes autorizados; no se fuerza una separación técnica adicional.

Disponibilidad para el compromiso conserva responsabilidad especializada y respuesta propia conforme a CU-091/DA-090/DS-020; no se incrusta su loop interno o se simula comprobación suficiente por solicitarla. La respuesta puede ser limitada si no hay fundamento utilizable para identidad/finalidad/periodo. Activo no equivale a disponible y ninguna dimensión aislada acredita aptitud conjunta. Uso favorable requiere las tres suficientemente fundadas; causa necesaria decisiva puede impedirlo con otros límites explícitos que no alteren su carácter decisivo. Sin conclusión suficiente o con contradicción no resuelta se delimitan lagunas.

Dos self-messages expresan autorización inicial y revalidación de respuesta. Veintidós replies responden directamente a solicitudes con extremos inversos; cuatro terminales alternativos responden a Solicitar validación de un Buque. Precisión del Gestor es reply directo sin confirmar asignación. Hechos sólo en aplicable; fundamento antes de repetir y síntesis fuera. Conservación sólo exigible sin nuevo registro universal y sus límites no cambian resultado material. Emisión no acredita recepción; Auditoria independiente y sólo consultable por Administrador del Sistema.

Sin opt/par/break, concurrencia, bloqueo, creación/destrucción de lifelines, reservas o activaciones del Buque. Activaciones automáticas de Visual Paradigm admitidas como presentación conceptual, sin cantidad fija o modificaciones imposibles exigidas. Anchura de marco no sustituye pertenencia: ambos eventos de cada mensaje en el operando declarado. Tres resultados materiales y límites de conservación son contenidos de respuesta, sin alt artificial por cada contenido cuando no cambia la colaboración.

RF-REC-003/RN-REC-006 directos, RN-REC-001/002/003 y RN-PRA-005 cuando corresponda; DOM-003 §§9.2–9.6 y fuentes temporales/documentales/normativas de CU-096. Sin nuevas RF/RN/PRC o catálogo Tipo.

## 8. Construcción, comprobación y estado

**1.0 — Consolidado.** Primera consolidación de CU-096/DA-095/DS-022 y guías DA/DS (§26.402), tras fase 0.1 En revisión guardada (§26.401), contrastes materiales cerrados (§26.397/400) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado; futura vista CU independiente.

Guía específica (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-secuencia/DS-022-Implementacion-Visual-Paradigm.md`). Contrastar nombres/tipos, Documentation, replies, guardas, jerarquía, orden y pertenencia de ambos eventos; no materialización acreditada por existir la fuente.

## 9. Primer contraste material y ajustes

**Primer contraste material 2026-10-27 (§26.399): dos mensajes con ajustes.** Inspeccionados visualmente **DS-022 — Validar un Buque antes de su utilización como Recurso.jpg** y estructuralmente **fav(7).xmi** de esta aportación. Confirmados **cinco participantes, 43 mensajes, dos self-messages, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Se exportan 21 replies en vez de los 22 previstos por el tipo incorrecto de Informar impedimento de autorización.

**Ajuste 1 — M26 — Devolver límites de aplicabilidad, paso 26 de la guía.** Es Reply Message con origen **Valoración del uso y fundamento** y destino **Coordinación de validación del Buque**, como respuesta a **Delimitar aplicabilidad indeterminada** (M25). Tipo, extremos, nombre y Documentation ya conformes. Sus eventos de envío y recepción están exportados directamente en el loop, fuera del alt de aplicabilidad; la imagen también lo sitúa bajo el borde inferior de ese alt. Ambos eventos deben pertenecer al siguiente camino completo:

**Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada].**

Situarlo después de **Delimitar aplicabilidad indeterminada** y antes de cerrar **Aplicabilidad de la condición**, al final de [indeterminada]. Corregir pertenencia de ambos eventos, no sólo apariencia gráfica. **Relacionar condición, fundamento y límites** (M27) y **Confirmar fundamento de la condición** (M28) permanecen después de cerrar ese alt, dentro del loop, ya conformes. No cambiar Documentation, origen/destino o tipo de M26 ni crear mensaje adicional.

**Ajuste 2 — M43 — Informar impedimento de autorización, paso 43 de la guía.** Cambiar **Synchronous Message** por **Reply Message**. Origen **Coordinación de validación del Buque**, destino **Gestor**, como respuesta directa a **Solicitar validación de un Buque** (M01). Ubicación **Autorización de validación → [no autorizada]**, después de **Devolver fundamento del impedimento de autorización** (M42), como respuesta terminal alternativa sin continuación por operandos hermanos. Extremos, nombre, Documentation y ubicación ya conformes; conservarlos. No crear mensaje adicional. Tras corregir el tipo habrá **21 síncronos —incluidos dos self-messages— y 22 replies**, manteniendo 43 mensajes.

**Resto conforme:** nombres, Documentation de diagrama, cinco participantes, 43 mensajes, seis fragmentos y doce operandos; operadores, guardas y jerarquía de fragmentos. Tipos y extremos de los otros mensajes conformes; ambos eventos de todos los demás pertenecen al operando esperado y el orden vertical es correcto. Replies conformes con extremos inversos a sus solicitudes. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir omisión editable; la del diagrama está comprobada.

La imagen confirma precisión del Gestor, momentos/compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad antes de condiciones y Hechos interpretables sólo en aplicable. Fundamento de condición dentro del loop después del alt; síntesis de las tres dimensiones y revalidación fuera. Continuidad de la respuesta conserva sus dos alternativas; los otros tres replies terminales llegan al Gestor. Sin otros ajustes detectados. Activaciones automáticas admitidas sin número fijo o cambios imposibles exigidos.

CU-096, DA-095, DS-022 y sus guías mantienen **0.1 — En elaboración**. Contraste material DS abierto hasta corregir/verificar ambos ajustes; DA mantiene cierre §26.397 sin nueva exportación exigida. Revisión formal/global completa y primera consolidación posteriores, con fase En revisión guardada. Futura vista CU independiente. Fuentes y guías canónicas ya contienen estructura/tipo correctos; no se cambia comportamiento, nombres, Documentation o archivos aportados.

Evidencia: imagen libfile_b6fe6805b0848191ab5ed139b43e30fc; XMI libfile_8e5522d278e4819196eb901956fd41c1, SHA-256 47d41dfcf63cb2b0d13f45e24b6dfea26e7d2e002420a13658273bf9035d76d7. fav(7).xmi identifica esta aportación concreta.

## 10. Corrección y cierre material

**Corrección y cierre material 2026-10-27 (§26.400):** inspeccionados visualmente **DS-022 — Validar un Buque antes de su utilización como Recurso(1).jpg** y estructuralmente **fav(8).xmi** de esta aportación. Resueltos ambos ajustes de §26.399: **M26 — Devolver límites de aplicabilidad** tiene eventos de envío y recepción dentro de Aplicabilidad de la condición → [indeterminada], después de Delimitar aplicabilidad indeterminada y antes de cerrar el alt; **M43 — Informar impedimento de autorización** es Reply Message de Coordinación de validación del Buque hacia Gestor como respuesta a Solicitar validación de un Buque.

Conformes **cinco participantes, 43 mensajes —21 síncronos, incluidos dos self-messages, y 22 replies—, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Nombres, tipos, extremos, Documentation del diagrama, participantes, mensajes, fragmentos y operandos, guardas, jerarquía, pertenencia de ambos eventos y orden vertical conformes. Replies con extremos inversos a sus solicitudes; cuatro respuestas terminales alternativas a una misma solicitud inicial. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen confirma momentos/compromiso antes de activo/disponibilidad, respuesta especializada de disponibilidad antes de condiciones y Hechos interpretables sólo en aplicable. Relacionar condición, fundamento y límites y su reply permanecen dentro del loop después de cerrar el alt de aplicabilidad; síntesis conjunta de las tres dimensiones y revalidación fuera del loop. Continuidad de la respuesta y los cuatro replies terminales conservan alternativas sin continuación entre operandos hermanos. Activaciones automáticas aceptadas sin número fijo o ajustes imposibles exigidos. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir omisión editable; la del diagrama está comprobada.

CU-096, DA-095, DS-022 y sus guías mantienen **0.1 — En elaboración**. Ambos contrastes materiales cerrados: DA-095 §26.397 y DS-022 §26.400. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 / DS-000 §17 y global ARQ-000 §21.18 de la unidad, con fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambios de comportamiento o Documentation canónica ni modificación de los archivos aportados.

Evidencia: imagen libfile_1ca50d9cef148191bd3e918f60d722ef; XMI libfile_69957afe74fc8191bcfe04162a447df7, SHA-256 e51e09bc5e32e6c07471645530c655c5688a16b84aed729949fe60f22937a553. fav(8).xmi identifica esta aportación concreta.

## 11. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | DS §§1–2: fuentes CU-096/DA-095, nivel conceptual y colaboración justificada. Condiciones del Buque, disponibilidad especializada y valoración conjunta con responsabilidades comprensibles. |
| 7–9 | Conforme | Gestor canónico, un Actor Gestor en XMI; Buque/Documento/condición no se convierten en lifelines. Responsabilidades internas sin clase, servicio o sistema externo inventado. |
| 10–12 | Conforme | 43 mensajes de intención conceptual. Dos self-messages temporales de autorización/revalidación. Veintidós replies directos con extremos inversos, cuatro terminales alternativos a M01. |
| 13–16 | Conforme | Compromiso antes de activo/disponibilidad; respuesta especializada antes de condiciones; cinco alt/un loop y doce guardas, fundamento por condición y síntesis fuera del loop. |
| 17 | No aplicable | Sin operandos funcionalmente vacíos; no mensajes de relleno. |
| 18–21 | Conforme | §26.400: ambos eventos de M26 dentro de indeterminada; todos los anidamientos y mensajes en operandos correctos. Motivos/replies en ramas excluyentes intencionados; conservación y comunicación distintas de resultado material. |
| 22–24 | Conforme | Nivel uniforme, trazabilidad a CU/DA/fuentes y correspondencia sin importar loop interno de disponibilidad o transformar cada clasificación en fragmento adicional. |
| 25–28 | Conforme | Cierre §26.400: M43 Reply Message hacia Gestor y resto conforme. Actor sin duplicación conceptual o dependencia tecnológica; lifelines de responsabilidad no imponen clases. |
| 29–31 | Conforme | Aporta consulta de disponibilidad con identidad/finalidad/periodo/cobertura y respuesta distinta de activo/aptitud. Guía lineal, datos y Documentation locales de todos los elementos. |
| 32–34 | Conforme | Todo mensaje/reply tiene ubicación completa y posición relativa; nivel principal explícito sin convención por ausencia. |
| 35–38 | Conforme | Mapa completo antes de construir fragmentos, nombres humanos, sangría y padre/operando explícitos; códigos auxiliares, no títulos funcionales Fn/CF. |
| 39–40 | Conforme | Documentation y datos operativos adyacentes; cinco comprobaciones amplias tras mensajes 14/28/31/37/43. Activaciones automáticas admitidas sin cantidad o ajustes imposibles. |
| 41–45 | Conforme | Imagen y fav(8).xmi confirman nombres/tipos/Documentation, pertenencia de ambos eventos, jerarquía, replies y orden de 43 mensajes, seis fragmentos y doce operandos; índice y nombre/ruta estables. |

**Balance:** 44 conformes y uno no aplicable de 45.

**Fuentes y alcance:** RF-REC-003 y RN-REC-006 releídos como obligación previa al uso de activo, disponible y condiciones; RN-REC-001/002/003 y RN-PRA-005 cuando corresponda delimitan naturaleza, adecuación, compromiso y condiciones especializadas. DOM-003 §§9.2–9.6 mantiene identidad, previsión, asignación y utilización diferentes; no asignación previa al Acta universal sin regla expresa. CU-091/DA-090/DS-020 preserva disponibilidad por identidad/finalidad/periodo, con cobertura y límites; CU-092 compatibilidad de transporte sólo cuando proceda. CU-011/PRC-011, CU-014/PRC-004, CU-012/PRC-012 y CU-013/PRC-013 conservan asignación, realización, Desplazamiento y acreditación nueva. RN-SEG-001 y RN-AUD-001/002/003 preservan acceso e histórico sin consulta de Auditoria por Gestor. Precedentes DA-010/013/087/090/091, DS-010 §§5.4–5.5 y DS-020, e histórico H2-REC-007 contrastados en §26.394/395; DS-021 como forma de guía/replies, sin importar capacitación profesional. Contraste acotado, sin nueva revisión material integral de anteriores. Normas CU-000 §25, DA-000 §19, DS-000 §§14.8/17, ARQ-000 §21.18, NOM-001 §14.4 y NOM-002/004, especialmente NOM-004 §§10.3–10.4. No nuevas RF/RN/PRC, campos activo/Estado universales, catálogos Tipo, autorizaciones, equipos o reglas legales externas inventados. No se certifica legislación externa ni aptitud real de un Buque concreto.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Validación conjunta antes del uso sin activar, reservar, asignar o registrar utilización. |
| Alcance | Conforme: Un Buque, actividad/función, Empresa/ámbito, momentos y compromiso; tres dimensiones necesarias para positivo integral. |
| Estructura | Conforme: Cabeceras completas, índices y fuentes/guías separadas conforme a NOM-004. |
| Coherencia interna | Conforme: Diez pasos, seis alternativas, cinco excepciones y resultados corresponden a DA/DS sin igualdad obligatoria de elementos. |
| Coherencia con otros documentos | Conforme: Identidad, disponibilidad, condiciones, asignación y uso diferenciados; fuentes y comprobaciones especializadas preservadas. |
| Referencias | Conforme: Fuentes responsables y precedentes identificados; históricos como apoyo y futura vista CU no materializada por DA/DS. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de seis documentos comprobados; CU-08, DA03 y rama DS existentes. Sin certificación universal de históricos/enlaces externos. |
| Dependencias | Conforme: Sin activo/disponibilidad/aptitud positivos, evidencia completa o asignación previos como entrada; carencias esenciales producen impedimento, otras límites. |
| Terminología | Conforme: Recurso contextual, activo, disponibilidad, compromiso, aptitud y causa decisiva distintos de Actor/Rol/Permiso y de activaciones UML. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; vista CU futura y primera consolidación independientes. |
| Ejemplos y escenarios | Conforme: Activo desconocido, causa negativa decisiva con otras lagunas, compromiso parcial/antiguo, alternativas, vacío/contradicción y conservación limitada revisados. |
| Estado | Conforme: CU/DA/DS y guías DA/DS 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y futura vista pendiente. |
| Versión | Conforme: 0.1 anterior a primera 1.0; sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-27; creación 2026-10-26 preservada. |
| Trazabilidad relevante | Conforme: Selección §26.394, desarrollo §26.395/398, cierres §26.397/400 y revisión §26.401 relacionados; ajustes N02/M26/M43 resueltos. |
| Normas aplicables | Conforme: 48 CU, 43 DA, 45 DS y 20 comprobaciones funcionales cubiertos por aplicabilidad. |
| Estructura activa del repositorio | Conforme: Fuentes por tipo/grupo, guías por tipo e índices coordinados; sin nuevos paquetes estructurales o implementación. |


**Revisión formal y global 2026-10-27 (§26.401):** CU-096: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-095: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. DS-022: **45 criterios, 44 conformes y uno no aplicable (17)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos del alcance.

CU-096, DA-095, DS-022 y guías DA/DS pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contrastes materiales cerrados DA §26.397 y DS §26.400; N02, M26 y M43 conformes. Sin cambios de nombres, Documentation canónica, tipos, guardas o conexiones ni nueva exportación requerida. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-27 (§26.402):** CU-096, DA-095, DS-022 y guías DA/DS alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.401), contrastes materiales cerrados DA §26.397 / DS §26.400 y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). DS: 45 criterios, 44 conformes y uno no aplicable (17). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos del alcance consolidado.

Validación conjunta para un Buque, actividad/función, Empresa/ámbito y tiempos interpretables. Uso favorable integral sólo con activo, disponibilidad para el compromiso y condiciones exigibles suficientemente fundados. Registro, clasificación, previsión, asignación o utilización anterior no equivalen a esas comprobaciones. Compromiso/momentos antes de activo y disponibilidad, condiciones especializadas con aplicabilidad antes de hechos y fundamento por condición antes de repetir; síntesis conjunta fuera del bucle. Causa necesaria decisiva puede impedir uso con otros límites explícitos que no alteren su fundamento; datos desconocidos, contradicción no resuelta o comprobación parcial no se convierten en aptitud o incumplimiento ficticios.

DA conserva **39 nodos, dos particiones, 48 flujos, ocho decisiones, cinco Merge y 18 guardas**, incluida Documentation exacta de N02 y Fin comprobada en XMI. DS conserva **cinco participantes, 43 mensajes —21 síncronos, incluidos dos self-messages, y 22 replies—, seis fragmentos —cinco alt y un loop— y doce operandos/guardas**. Ambos eventos de M26 dentro de [indeterminada] y M43 Reply Message hacia Gestor conformes; cuatro replies terminales alternativos a la solicitud inicial. Activaciones automáticas admitidas sin número fijo. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. La consolidación no activa, reserva, asigna, acredita evidencia nueva o registra utilización efectiva del Buque, ni cierra su mantenimiento integral.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-REC-003/RN-REC-006 mantienen activo/disponible/condiciones antes de uso; RN-REC-001/002/003, RN-PRA-005 cuando corresponda y DOM-003 §§9.2–9.6 conservan naturaleza, compromiso, identidad/asignación/utilización y condiciones contextuales. Disponibilidad CU-091/DA-090/DS-020 aporta fundamento pertinente y vigente con cobertura/límites, sin copiar su recorrido interno. CU-092 conserva transporte sólo cuando proceda y no sustituye aptitud náutica. CU-011/PRC-011, CU-014/PRC-004, CU-012/PRC-012 y CU-013/PRC-013 mantienen asignación, realización, Desplazamiento y acreditación nueva. Precedentes antiguos DA-010/013, DS-010 §§5.4–5.5 y posteriores DA-087/090/091, DS-020 e histórico H2-REC-007 mantienen contraste acotado de §26.394/395, sin importar diseño histórico o nueva revisión material integral.

Revisados escenarios de activo desconocido, no activo/indisponibilidad decisivos con otras lagunas, resultado de disponibilidad parcial/antiguo o ausente, ausencia de conflictos con cobertura desconocida, compromiso con preparación/desplazamiento, causa necesaria incumplida, alternativa admitida con otra limitada, transporte no requerido, identidad/periodo esenciales no interpretables, contradicción, cero condiciones, acceso parcial y conservación parcial/fallida/indeterminada. No registro universal ni campos activo/Estado, listas de equipo, inspecciones, seguros, autorizaciones o reglas legales externas inventados. Revalidación antes de respuesta y controles del proceso que finalmente utiliza en momento exigible; sin garantía futura o reintento automático. Conservación sólo exigible, distinta del resultado material; emisión distinta de recepción y utilización efectiva. Histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Primera 1.0 conforme a NOM-001 §14.4; guías conforme a NOM-004 §§10.3–10.4. Modelo material sin cambios.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
