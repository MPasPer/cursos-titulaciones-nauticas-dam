# DS-020 — Determinar la disponibilidad de un Recurso

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-020 — Determinar la disponibilidad de un Recurso.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-020 — Determinar la disponibilidad de un Recurso |
| **Identificador** | DS-020 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-25 |
| **Última revisión** | 2026-10-25 |
| **Descripción** | Representa la colaboración conceptual para determinar disponibilidad de un recurso: autorización y precisión del alcance, aplicabilidad antes de recuperar hechos por aspecto, valoración y fundamento de cada comprobación, síntesis conjunta fuera del bucle, revalidación y respuesta con causas y límites sin reservar, asignar o modificar el recurso. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-011/012/085/091 · DA-090 · DS-009/010/016/020 |
| **Dependencias** | RF-REC-011 · RN-REC-014 · RN-REC-001/002/003/004/005 · RN-CAL-001/002/005 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009/RF-CFG-005 cuando proceda |
| **Palabras clave** | disponibilidad, Recurso, contexto, aplicabilidad, hechos temporales, síntesis, fundamento, replies |

---

## Índice

- [1. Propósito, nivel y justificación](#1-propósito-nivel-y-justificación)
- [2. Participantes y responsabilidades](#2-participantes-y-responsabilidades)
- [3. Mapa de jerarquía y orden](#3-mapa-de-jerarquía-y-orden)
- [4. Fragmentos y operandos canónicos](#4-fragmentos-y-operandos-canónicos)
- [5. Mensajes y replies canónicos](#5-mensajes-y-replies-canónicos)
- [6. Correspondencia de replies y recorridos](#6-correspondencia-de-replies-y-recorridos)
- [7. Semántica, trazabilidad y activaciones](#7-semántica-trazabilidad-y-activaciones)
- [8. Construcción, comprobación y estado](#8-construcción-comprobación-y-estado)
- [9. Revisión material inicial y corrección](#9-revisión-material-inicial-y-corrección)
- [10. Corrección y cierre material](#10-corrección-y-cierre-material)
- [11. Revisión formal y global](#11-revisión-formal-y-global)

---

## 1. Propósito, nivel y justificación

Derivado de [CU-091](../../05-casos-uso/CU-08-recursos-logistica/CU-091-Determinar-la-disponibilidad-de-un-Recurso.md) y [DA-090](../DA-diagramas-actividad/03-planificacion-y-recursos/DA-090-Determinar-la-disponibilidad-de-un-Recurso.md). Nivel conceptual o de análisis. Justificado en §26.363 conforme a DS-000 §§5/6.1; DA cerrado materialmente en §26.365; desarrollo §26.366.

Aporta el orden entre solicitudes y respuestas de contexto/reglas, hechos pertinentes y valoración/fundamento: autorización antes de datos protegidos; precisión del Gestor; aplicabilidad antes de hechos por aspecto; fundamento antes de repetir; síntesis fuera del loop; revalidación y conservación exigible antes de responder. No crea un servicio por cada entidad ni copia las últimas altas.

Contraste previo de DS-009/010: colaboración temporal y diferencias entre disponibilidad, adecuación, compatibilidad y asignación. DS-016 §§1–3: aplicabilidad antes de hechos, fundamento por iteración y síntesis posterior. Se conservan responsabilidades conceptuales y replies directos; no se importan participantes, mensajes, guardas o cantidades. DS-019 sirve sólo para forma de guía secuencial y activaciones admitidas, sin trasladar registro, confirmación o Configuracion por defecto.

**Nombre exacto del Sequence Diagram y de su Interaction:** DS-020 — Determinar la disponibilidad de un Recurso.

**Documentation exacta del diagrama y de la Interaction:**

> Representa la colaboración conceptual para determinar disponibilidad de un recurso: autorización y precisión del alcance, aplicabilidad antes de recuperar hechos por aspecto, valoración y fundamento de cada comprobación, síntesis conjunta fuera del bucle, revalidación y respuesta con causas y límites sin reservar, asignar o modificar el recurso.

## 2. Participantes y responsabilidades

| Posición | Participante | Tipo | Documentation exacta |
| --- | --- | --- | --- |
| 1 | Gestor | Actor reutilizado | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |
| 2 | Coordinación de disponibilidad | Lifeline conceptual | Responsabilidad conceptual que coordina autorización, precisión y delimitación de la consulta, solicita comprobaciones por aspecto, reúne aportaciones, revalida la respuesta y comunica disponibilidad, causas y límites sin reservar o asignar. |
| 3 | Contexto y reglas del recurso | Lifeline conceptual | Responsabilidad conceptual que resuelve identidad, finalidad y alcance temporal, aporta aspectos y fuentes potenciales y determina aplicabilidad según naturaleza y reglas del recurso, sin consultar por defecto todos los hechos o crear una clase Recurso. |
| 4 | Hechos temporales del recurso | Lifeline conceptual | Responsabilidad conceptual que aporta hechos pertinentes y autorizados de un aspecto aplicable, con procedencia, significado previsto o efectivo, vigencia, precisión y límites de recuperación, sin modificar ocupaciones o compromisos. |
| 5 | Valoración de disponibilidad y fundamento | Lifeline conceptual | Responsabilidad conceptual que interpreta afectaciones y límites por aspecto, relaciona sus fundamentos, sintetiza cobertura y conclusión temporal y atiende conservación exigible o motivos de impedimento, sin sustituir hechos funcionales por Auditoria o imponer almacenamiento técnico. |

Los cuatro participantes internos representan responsabilidades funcionales, sin clasificador técnico, clase, método, tabla o capa impuestos. Gestor reutiliza su Actor canónico; la Documentation general no se sustituye por la contextual. No lifelines de Recurso, Fecha, Buque, Instructor, Auditoria o repositorios por aparecer en datos.

## 3. Mapa de jerarquía y orden

cinco participantes, 37 mensajes: 18 síncronos —incluidos dos self-messages— y 19 replies; seis Combined Fragments —cinco alt y un loop— y 12 operandos/guardas.

Sangría expresa pertenencia estructural; las listas hermanas son alternativas u orden vertical según el operador. Los títulos son referencias documentales y no se fuerzan gráficamente si Visual Paradigm no los permite.

- **Nivel principal:** Solicitar disponibilidad de un Recurso; Comprobar autorización de consulta; **Autorización de consulta (alt)**.
  - **[autorizada]:** Solicitar precisión de recurso y periodo; Aportar recurso, finalidad y periodo; Delimitar recurso y alcance temporal; Devolver contexto y alcance interpretables; **Contexto interpretable (alt)**.
    - **[interpretable]:** Identificar aspectos y fuentes potenciales; Devolver aspectos y límites de cobertura; **Comprobación por aspecto (loop)**; después del loop, Sintetizar disponibilidad y cobertura; Devolver determinación, causa y alcance; Revalidar alcance y autorización de respuesta; **Continuidad de la respuesta (alt)**.
      - **Comprobación por aspecto → [quedan aspectos por comprobar]:** Determinar aplicabilidad del aspecto; Devolver aplicabilidad y fundamento; **Aplicabilidad del aspecto (alt)**; después de este alt, Relacionar aspecto, hechos y límites; Confirmar fundamento del aspecto; repetir sólo si queda otro aspecto.
        - **Aplicabilidad del aspecto → [aplicable]:** Obtener hechos temporales del aspecto; Devolver hechos, precisión y límites; **Hechos interpretables (alt)**.
          - **[suficientes y coherentes]:** Valorar afectación temporal del aspecto; Devolver afectación temporal sustentada.
          - **[insuficientes o incoherentes]:** Delimitar incertidumbre de los hechos; Devolver límites de interpretación del aspecto.
        - **Aplicabilidad del aspecto → [no aplicable]:** Identificar aspecto no aplicable; Devolver no aplicabilidad fundamentada.
        - **Aplicabilidad del aspecto → [indeterminada]:** Delimitar aplicabilidad indeterminada; Devolver límites de aplicabilidad.
      - **Continuidad de la respuesta → [vigente y autorizada]:** Atender fundamento y conservación exigibles; Devolver alcance de conservación y límites; Informar disponibilidad, causas y límites —respuesta terminal—.
      - **Continuidad de la respuesta → [sin vigencia o autorización suficiente]:** Atender motivo del impedimento de respuesta; Devolver fundamento del impedimento de respuesta; Informar impedimento de respuesta —respuesta terminal—.
    - **[no interpretable]:** Atender motivo del impedimento de contexto; Devolver fundamento del impedimento de contexto; Informar impedimento de contexto —respuesta terminal—.
  - **[no autorizada]:** Atender motivo del impedimento de autorización; Devolver fundamento del impedimento de autorización; Informar impedimento de autorización —respuesta terminal—.

Comprobación por aspecto y Continuidad de la respuesta son hermanos dentro de interpretable y se suceden en ese orden, con síntesis/revalidación entre ellos. No existe continuidad de una respuesta terminal a un operando hermano. Las cuatro respuestas terminales son alternativas de la misma solicitud inicial.

## 4. Fragmentos y operandos canónicos

### Autorización de consulta

| Campo | Valor |
| --- | --- |
| Referencia auxiliar | F01 |
| Operador | alt |
| Ubicación/anidamiento | Nivel principal — fuera de cualquier Combined Fragment |
| Posición relativa | Después de Comprobar autorización de consulta; contiene desde Solicitar precisión de recurso y periodo hasta Informar impedimento de autorización, en operandos alternativos. |

**Documentation exacta del fragmento:**

> Separa consulta autorizada y falta de facultad antes de recuperar contexto o hechos protegidos; denegación no significa indisponibilidad material.

| Guarda del operando | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [autorizada] | Solicitar precisión de recurso y periodo; Aportar recurso, finalidad y periodo; Delimitar recurso y alcance temporal; Devolver contexto y alcance interpretables; Contexto interpretable. | Permite precisar el alcance y resolver el contexto antes de entrar en su comprobación. |
| [no autorizada] | Atender motivo del impedimento de autorización; Devolver fundamento del impedimento de autorización; Informar impedimento de autorización. | Atiende el impedimento permitido sin consultar el recurso ni atribuir indisponibilidad. |

### Contexto interpretable

| Campo | Valor |
| --- | --- |
| Referencia auxiliar | F02 |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de consulta → [autorizada] |
| Posición relativa | Después de Devolver contexto y alcance interpretables; antes del cierre del operando autorizada de Autorización de consulta. |

**Documentation exacta del fragmento:**

> Separa contexto suficiente para identificar aspectos y sintetizar de impedimento de identidad o periodo, sin evaluar otra consulta.

| Guarda del operando | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [interpretable] | Identificar aspectos y fuentes potenciales; Devolver aspectos y límites de cobertura; Comprobación por aspecto; Sintetizar disponibilidad y cobertura; Devolver determinación, causa y alcance; Revalidar alcance y autorización de respuesta; Continuidad de la respuesta. | Identifica aspectos, comprueba cada uno y sintetiza antes de revalidar la respuesta. |
| [no interpretable] | Atender motivo del impedimento de contexto; Devolver fundamento del impedimento de contexto; Informar impedimento de contexto. | Comunica impedimento permitido sin recuperar hechos temporales o fabricar alcance. |

### Comprobación por aspecto

| Campo | Valor |
| --- | --- |
| Referencia auxiliar | F03 |
| Operador | loop |
| Ubicación/anidamiento | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] |
| Posición relativa | Después de Devolver aspectos y límites de cobertura y antes de Sintetizar disponibilidad y cobertura. |

**Documentation exacta del fragmento:**

> Repite un aspecto por iteración, con aplicabilidad antes de hechos y fundamento relacionado antes de repetir; no representa candidatos, reintentos o consultas perpetuas.

| Guarda del operando | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [quedan aspectos por comprobar] | Determinar aplicabilidad del aspecto; Devolver aplicabilidad y fundamento; Aplicabilidad del aspecto; Relacionar aspecto, hechos y límites; Confirmar fundamento del aspecto. | Considera otro aspecto pendiente del conjunto delimitado; cero iteraciones no permite inferir disponibilidad. |

### Aplicabilidad del aspecto

| Campo | Valor |
| --- | --- |
| Referencia auxiliar | F04 |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] |
| Posición relativa | Después de Devolver aplicabilidad y fundamento y antes de Relacionar aspecto, hechos y límites. |

**Documentation exacta del fragmento:**

> Distingue aplicabilidad, no aplicabilidad e incertidumbre; sólo la rama aplicable obtiene hechos temporales protegidos.

| Guarda del operando | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [aplicable] | Obtener hechos temporales del aspecto; Devolver hechos, precisión y límites; Hechos interpretables. | Obtiene hechos pertinentes del aspecto y valora su suficiencia antes de interpretar afectación. |
| [no aplicable] | Identificar aspecto no aplicable; Devolver no aplicabilidad fundamentada. | Relaciona no aplicabilidad sin recuperar hechos ni tratarla como evidencia de disponibilidad. |
| [indeterminada] | Delimitar aplicabilidad indeterminada; Devolver límites de aplicabilidad. | Conserva el límite de aplicabilidad sin forzar una conclusión o consultar hechos por defecto. |

### Hechos interpretables

| Campo | Valor |
| --- | --- |
| Referencia auxiliar | F05 |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [aplicable] |
| Posición relativa | Después de Devolver hechos, precisión y límites; termina dentro de aplicable, antes de salir de Aplicabilidad del aspecto. |

**Documentation exacta del fragmento:**

> Distingue hechos suficientes para interpretar afectación de información limitada o incoherente, sin confundir recuperación fallida con ausencia de ocupación.

| Guarda del operando | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [suficientes y coherentes] | Valorar afectación temporal del aspecto; Devolver afectación temporal sustentada. | Valora afectación según reglas y periodo sin concluir aún la disponibilidad conjunta. |
| [insuficientes o incoherentes] | Delimitar incertidumbre de los hechos; Devolver límites de interpretación del aspecto. | Delimita incertidumbre de hechos y mantiene conclusiones válidas de otros aspectos. |

### Continuidad de la respuesta

| Campo | Valor |
| --- | --- |
| Referencia auxiliar | F06 |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] |
| Posición relativa | Después de Revalidar alcance y autorización de respuesta, fuera del loop y después de la síntesis. |

**Documentation exacta del fragmento:**

> Separa respuesta vigente y autorizada de impedimento sobrevenido; los límites de conservación se devuelven como contenido de la respuesta válida y no cambian la disponibilidad material.

| Guarda del operando | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [vigente y autorizada] | Atender fundamento y conservación exigibles; Devolver alcance de conservación y límites; Informar disponibilidad, causas y límites. | Atiende conservación exigible y comunica la determinación y sus límites permitidos, incluida conservación parcial si procede. |
| [sin vigencia o autorización suficiente] | Atender motivo del impedimento de respuesta; Devolver fundamento del impedimento de respuesta; Informar impedimento de respuesta. | Atiende el impedimento permitido y responde sin presentar como vigente la determinación preparada. |

## 5. Mensajes y replies canónicos

Orden vertical de ocurrencias. Referencias auxiliares fuera de Name y Documentation UML. Ubicación completa obligatoria para ambos eventos.

| Ref. | Tipo | Origen → destino | Nombre visible | Ubicación estructural | Documentation exacta |
| --- | --- | --- | --- | --- | --- |
| M01 | Synchronous Message | Gestor → Coordinación de disponibilidad | Solicitar disponibilidad de un Recurso | Nivel principal — fuera de cualquier Combined Fragment | Solicita conocer la disponibilidad de un elemento identificado para una finalidad y alcance temporal iniciales, sin solicitar asignación, reserva o modificación. |
| M02 | Self Message síncrono | Coordinación de disponibilidad → Coordinación de disponibilidad | Comprobar autorización de consulta | Nivel principal — fuera de cualquier Combined Fragment | Comprueba facultad de consulta, referencias iniciales y ámbito antes de recuperar hechos protegidos o pedir precisión dentro de la actuación autorizada; ser Gestor no concede permiso universal. |
| M03 | Synchronous Message | Coordinación de disponibilidad → Gestor | Solicitar precisión de recurso y periodo | Dentro de Autorización de consulta → [autorizada] | Solicita al Gestor precisar elemento, finalidad y Fecha o intervalo después de la autorización inicial, sin mostrar hechos protegidos ni proponer una reserva. |
| M04 | Reply Message | Gestor → Coordinación de disponibilidad | Aportar recurso, finalidad y periodo | Dentro de Autorización de consulta → [autorizada] | Responde a la solicitud de precisión con las referencias y alcance que el Gestor pretende consultar, sin confirmar una asignación o inventar tiempos desconocidos. |
| M05 | Synchronous Message | Coordinación de disponibilidad → Contexto y reglas del recurso | Delimitar recurso y alcance temporal | Dentro de Autorización de consulta → [autorizada] | Solicita resolver identidad y alcance con las referencias precisadas, conservando naturaleza del recurso, precisión temporal y periodo completo de compromiso cuando corresponda. |
| M06 | Reply Message | Contexto y reglas del recurso → Coordinación de disponibilidad | Devolver contexto y alcance interpretables | Dentro de Autorización de consulta → [autorizada] | Devuelve identidad y delimitación pertinentes o límites que impiden interpretar el contexto, sin seleccionar otro recurso por semejanza ni completar duraciones ficticias. |
| M07 | Synchronous Message | Coordinación de disponibilidad → Contexto y reglas del recurso | Identificar aspectos y fuentes potenciales | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] | Solicita aspectos y fuentes potencialmente pertinentes para la disponibilidad, sin hacer aplicables todas las categorías o equiparar previsión de calendario a ocupación. |
| M08 | Reply Message | Contexto y reglas del recurso → Coordinación de disponibilidad | Devolver aspectos y límites de cobertura | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] | Devuelve aspectos identificados y cobertura conocida o desconocida para recorrerlos; un conjunto vacío o incompleto no acredita disponibilidad. |
| M09 | Synchronous Message | Coordinación de disponibilidad → Contexto y reglas del recurso | Determinar aplicabilidad del aspecto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] | Solicita determinar si un aspecto pendiente corresponde al elemento, finalidad y periodo consultados según sus reglas, antes de recuperar sus hechos protegidos. |
| M10 | Reply Message | Contexto y reglas del recurso → Coordinación de disponibilidad | Devolver aplicabilidad y fundamento | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] | Devuelve aplicable, no aplicable o indeterminada y el fundamento contextual y temporal permitido, sin convertir no aplicabilidad en evidencia favorable. |
| M11 | Synchronous Message | Coordinación de disponibilidad → Hechos temporales del recurso | Obtener hechos temporales del aspecto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [aplicable] | Solicita sólo hechos pertinentes y autorizados del aspecto aplicable, con procedencia, significado previsto o efectivo y referencias temporales. |
| M12 | Reply Message | Hechos temporales del recurso → Coordinación de disponibilidad | Devolver hechos, precisión y límites | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [aplicable] | Devuelve hechos disponibles, vigencia, correspondencia y precisión o límites de recuperación/coherencia; fallo o cobertura parcial no equivalen a ausencia de ocupación. |
| M13 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Valorar afectación temporal del aspecto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [aplicable] → Hechos interpretables → [suficientes y coherentes] | Solicita interpretar hechos suficientes y coherentes del aspecto según reglas y alcance temporal, sin exclusividad, capacidad o solapamiento universales. |
| M14 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver afectación temporal sustentada | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [aplicable] → Hechos interpretables → [suficientes y coherentes] | Devuelve afectación o ausencia sustentada de afectación y sus límites para el aspecto, sin concluir por ello disponibilidad conjunta o aptitud de uso. |
| M15 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Delimitar incertidumbre de los hechos | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [aplicable] → Hechos interpretables → [insuficientes o incoherentes] | Solicita delimitar lo conocido y lo no determinable cuando los hechos no permiten interpretar con fundamento el aspecto, conservando su cobertura limitada. |
| M16 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver límites de interpretación del aspecto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [aplicable] → Hechos interpretables → [insuficientes o incoherentes] | Devuelve limitaciones por recuperación, precisión o coherencia insuficientes sin convertirlas en disponibilidad ni descartar otras causas conocidas de indisponibilidad. |
| M17 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Identificar aspecto no aplicable | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [no aplicable] | Solicita incorporar el aspecto como no aplicable y su fundamento sin recuperar sus hechos protegidos o tratarlo como conflicto o prueba de disponibilidad. |
| M18 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver no aplicabilidad fundamentada | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [no aplicable] | Devuelve la no aplicabilidad y su fundamento para relacionarlos con la comprobación, sin una conclusión positiva sobre el recurso. |
| M19 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Delimitar aplicabilidad indeterminada | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [indeterminada] | Solicita delimitar la incertidumbre de aplicabilidad del aspecto sin consultar por esa rama los hechos cuya pertinencia no se ha establecido. |
| M20 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver límites de aplicabilidad | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] → Aplicabilidad del aspecto → [indeterminada] | Devuelve límites de reglas o contexto que impiden decidir aplicabilidad, manteniéndolos para la síntesis conjunta. |
| M21 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Relacionar aspecto, hechos y límites | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] | Solicita relacionar la conclusión individual con reglas, hechos, periodo y límites antes de repetir; esta relación de fundamento no obliga a un registro persistente por aspecto. |
| M22 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Confirmar fundamento del aspecto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por aspecto → [quedan aspectos por comprobar] | Devuelve la relación interpretable del aspecto y sus límites como aportación a la síntesis, sin crear compromisos o alterar fuentes. |
| M23 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Sintetizar disponibilidad y cobertura | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] | Solicita valorar conjuntamente las comprobaciones y cobertura: causa suficiente permitida de indisponibilidad; en su ausencia, disponibilidad de todo el alcance sólo con respaldo suficiente; en otro caso resultado limitado. |
| M24 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver determinación, causa y alcance | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] | Devuelve indisponibilidad sustentada, disponibilidad sustentada o resultado limitado/indeterminado con periodo, causas permitidas y lagunas; cero iteraciones y ausencia de conflicto conocido no prueban disponibilidad. Una causa suficiente puede sostener indisponibilidad aunque queden otras incertidumbres. |
| M25 | Self Message síncrono | Coordinación de disponibilidad → Coordinación de disponibilidad | Revalidar alcance y autorización de respuesta | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] | Comprueba que la conclusión, causas y límites preparados siguen sustentados y autorizados en su referencia temporal antes de responder; no bloquea el recurso, garantiza futuro uso o repite automáticamente la evaluación. |
| M26 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Atender fundamento y conservación exigibles | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Solicita atender fundamento e histórico realmente exigibles de la determinación revalidada; no impone Auditoria, copia íntegra, instantánea o nuevo registro universales. |
| M27 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver alcance de conservación y límites | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Devuelve obligaciones atendidas o conservación parcial, fallida o indeterminada y sus límites; éstos no cambian la disponibilidad material y puede no exigirse un nuevo registro. |
| M28 | Reply Message | Coordinación de disponibilidad → Gestor | Informar disponibilidad, causas y límites | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Responde a la solicitud inicial con la determinación revalidada, periodo, causas y límites permitidos, incluidos los de conservación cuando existan, sin finalización íntegra ficticia, reserva, asignación o recepción acreditada. |
| M29 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Atender motivo del impedimento de respuesta | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Solicita atender motivo y trazabilidad permitidos y exigibles cuando ya no puede presentarse respuesta vigente y autorizada, sin recalcular otra identidad o periodo. |
| M30 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver fundamento del impedimento de respuesta | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Devuelve motivo permitido y límites de conservación del impedimento de respuesta, sin presentar como vigente la determinación anterior. |
| M31 | Reply Message | Coordinación de disponibilidad → Gestor | Informar impedimento de respuesta | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Responde a la solicitud inicial con el impedimento y límites permitidos de vigencia o autorización, sin atribuir por ello indisponibilidad material del recurso. |
| M32 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Atender motivo del impedimento de contexto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [no interpretable] | Solicita atender motivo y trazabilidad permitidos y exigibles de identidad o alcance no interpretables, sin recuperar hechos temporales protegidos o inventar otra consulta. |
| M33 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver fundamento del impedimento de contexto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [no interpretable] | Devuelve motivo y límites permitidos del impedimento contextual sin atribuir disponibilidad o indisponibilidad material. |
| M34 | Reply Message | Coordinación de disponibilidad → Gestor | Informar impedimento de contexto | Dentro de Autorización de consulta → [autorizada] → Contexto interpretable → [no interpretable] | Responde a la solicitud inicial indicando el impedimento permitido de identidad o alcance, sin evaluar otro recurso o fabricar tiempos. |
| M35 | Synchronous Message | Coordinación de disponibilidad → Valoración de disponibilidad y fundamento | Atender motivo del impedimento de autorización | Dentro de Autorización de consulta → [no autorizada] | Solicita atender sólo motivo y trazabilidad permitidos y exigibles de autorización insuficiente, sin recuperar hechos del recurso ni imponer Auditoria universal. |
| M36 | Reply Message | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad | Devolver fundamento del impedimento de autorización | Dentro de Autorización de consulta → [no autorizada] | Devuelve motivo y límites permitidos del impedimento de facultad, sin revelar información protegida sobre ocupaciones o disponibilidad. |
| M37 | Reply Message | Coordinación de disponibilidad → Gestor | Informar impedimento de autorización | Dentro de Autorización de consulta → [no autorizada] | Responde a la solicitud inicial comunicando la falta de facultad y sus límites permitidos, sin convertir denegación de acceso en indisponibilidad del recurso. |


Las posiciones relativas exactas se repiten junto a cada paso en la guía y se conservan en el inventario siguiente.

| Mensaje | Posición relativa |
| --- | --- |
| Solicitar disponibilidad de un Recurso (M01) | Nivel principal, primer mensaje; antes de Comprobar autorización de consulta. |
| Comprobar autorización de consulta (M02) | Después de Solicitar disponibilidad de un Recurso y antes del fragmento Autorización de consulta. |
| Solicitar precisión de recurso y periodo (M03) | Al inicio de Autorización de consulta → [autorizada], antes de Aportar recurso, finalidad y periodo. |
| Aportar recurso, finalidad y periodo (M04) | Después de Solicitar precisión de recurso y periodo y antes de Delimitar recurso y alcance temporal. |
| Delimitar recurso y alcance temporal (M05) | Después de Aportar recurso, finalidad y periodo y antes de Devolver contexto y alcance interpretables. |
| Devolver contexto y alcance interpretables (M06) | Después de Delimitar recurso y alcance temporal y antes de Contexto interpretable. |
| Identificar aspectos y fuentes potenciales (M07) | Al inicio de Contexto interpretable → [interpretable], antes de Devolver aspectos y límites de cobertura. |
| Devolver aspectos y límites de cobertura (M08) | Después de Identificar aspectos y fuentes potenciales y antes de Comprobación por aspecto. |
| Determinar aplicabilidad del aspecto (M09) | Al inicio de Comprobación por aspecto → [quedan aspectos por comprobar], antes de Devolver aplicabilidad y fundamento. |
| Devolver aplicabilidad y fundamento (M10) | Después de Determinar aplicabilidad del aspecto y antes de Aplicabilidad del aspecto. |
| Obtener hechos temporales del aspecto (M11) | Al inicio de Aplicabilidad del aspecto → [aplicable], antes de Devolver hechos, precisión y límites. |
| Devolver hechos, precisión y límites (M12) | Después de Obtener hechos temporales del aspecto y antes de Hechos interpretables. |
| Valorar afectación temporal del aspecto (M13) | Al inicio de Hechos interpretables → [suficientes y coherentes], antes de Devolver afectación temporal sustentada. |
| Devolver afectación temporal sustentada (M14) | Después de Valorar afectación temporal del aspecto; final de [suficientes y coherentes]. Cerrar Hechos interpretables antes de Relacionar aspecto, hechos y límites. |
| Delimitar incertidumbre de los hechos (M15) | Al inicio de Hechos interpretables → [insuficientes o incoherentes], antes de Devolver límites de interpretación del aspecto. |
| Devolver límites de interpretación del aspecto (M16) | Después de Delimitar incertidumbre de los hechos; final de [insuficientes o incoherentes]. Cerrar Hechos interpretables antes de Relacionar aspecto, hechos y límites. |
| Identificar aspecto no aplicable (M17) | Al inicio de Aplicabilidad del aspecto → [no aplicable], antes de Devolver no aplicabilidad fundamentada. |
| Devolver no aplicabilidad fundamentada (M18) | Después de Identificar aspecto no aplicable; final de [no aplicable], antes de salir de Aplicabilidad del aspecto hacia Relacionar aspecto, hechos y límites. |
| Delimitar aplicabilidad indeterminada (M19) | Al inicio de Aplicabilidad del aspecto → [indeterminada], antes de Devolver límites de aplicabilidad. |
| Devolver límites de aplicabilidad (M20) | Después de Delimitar aplicabilidad indeterminada; final de [indeterminada], antes de cerrar Aplicabilidad del aspecto. |
| Relacionar aspecto, hechos y límites (M21) | Después de cerrar Aplicabilidad del aspecto y su hijo Hechos interpretables; aún dentro del loop, antes de Confirmar fundamento del aspecto. |
| Confirmar fundamento del aspecto (M22) | Después de Relacionar aspecto, hechos y límites y al final del loop Comprobación por aspecto; repetir sólo por otro aspecto pendiente. Sintetizar disponibilidad y cobertura queda después del loop. |
| Sintetizar disponibilidad y cobertura (M23) | Después de cerrar Comprobación por aspecto, fuera del loop y antes de Devolver determinación, causa y alcance. |
| Devolver determinación, causa y alcance (M24) | Después de Sintetizar disponibilidad y cobertura y antes de Revalidar alcance y autorización de respuesta. |
| Revalidar alcance y autorización de respuesta (M25) | Después de Devolver determinación, causa y alcance y antes de Continuidad de la respuesta. |
| Atender fundamento y conservación exigibles (M26) | Al inicio de Continuidad de la respuesta → [vigente y autorizada], antes de Devolver alcance de conservación y límites. |
| Devolver alcance de conservación y límites (M27) | Después de Atender fundamento y conservación exigibles y antes de Informar disponibilidad, causas y límites. |
| Informar disponibilidad, causas y límites (M28) | Después de Devolver alcance de conservación y límites; respuesta terminal de [vigente y autorizada], sin continuación por operandos hermanos. |
| Atender motivo del impedimento de respuesta (M29) | Al inicio de Continuidad de la respuesta → [sin vigencia o autorización suficiente], antes de Devolver fundamento del impedimento de respuesta. |
| Devolver fundamento del impedimento de respuesta (M30) | Después de Atender motivo del impedimento de respuesta y antes de Informar impedimento de respuesta. |
| Informar impedimento de respuesta (M31) | Después de Devolver fundamento del impedimento de respuesta; respuesta terminal de [sin vigencia o autorización suficiente]. |
| Atender motivo del impedimento de contexto (M32) | Al inicio de Contexto interpretable → [no interpretable], antes de Devolver fundamento del impedimento de contexto; no entra en loop o síntesis. |
| Devolver fundamento del impedimento de contexto (M33) | Después de Atender motivo del impedimento de contexto y antes de Informar impedimento de contexto. |
| Informar impedimento de contexto (M34) | Después de Devolver fundamento del impedimento de contexto; respuesta terminal de [no interpretable]. |
| Atender motivo del impedimento de autorización (M35) | Al inicio de Autorización de consulta → [no autorizada], antes de Devolver fundamento del impedimento de autorización; no solicita precisión ni contexto o hechos protegidos. |
| Devolver fundamento del impedimento de autorización (M36) | Después de Atender motivo del impedimento de autorización y antes de Informar impedimento de autorización. |
| Informar impedimento de autorización (M37) | Después de Devolver fundamento del impedimento de autorización; respuesta terminal de [no autorizada] y fin de esta alternativa de interacción. |

## 6. Correspondencia de replies y recorridos

| Reply | Solicitud a la que responde | Correspondencia |
| --- | --- | --- |
| Aportar recurso, finalidad y periodo (M04) | Solicitar precisión de recurso y periodo (M03) | Gestor → Coordinación de disponibilidad |
| Devolver contexto y alcance interpretables (M06) | Delimitar recurso y alcance temporal (M05) | Contexto y reglas del recurso → Coordinación de disponibilidad |
| Devolver aspectos y límites de cobertura (M08) | Identificar aspectos y fuentes potenciales (M07) | Contexto y reglas del recurso → Coordinación de disponibilidad |
| Devolver aplicabilidad y fundamento (M10) | Determinar aplicabilidad del aspecto (M09) | Contexto y reglas del recurso → Coordinación de disponibilidad |
| Devolver hechos, precisión y límites (M12) | Obtener hechos temporales del aspecto (M11) | Hechos temporales del recurso → Coordinación de disponibilidad |
| Devolver afectación temporal sustentada (M14) | Valorar afectación temporal del aspecto (M13) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Devolver límites de interpretación del aspecto (M16) | Delimitar incertidumbre de los hechos (M15) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Devolver no aplicabilidad fundamentada (M18) | Identificar aspecto no aplicable (M17) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Devolver límites de aplicabilidad (M20) | Delimitar aplicabilidad indeterminada (M19) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Confirmar fundamento del aspecto (M22) | Relacionar aspecto, hechos y límites (M21) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Devolver determinación, causa y alcance (M24) | Sintetizar disponibilidad y cobertura (M23) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Devolver alcance de conservación y límites (M27) | Atender fundamento y conservación exigibles (M26) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Informar disponibilidad, causas y límites (M28) | Solicitar disponibilidad de un Recurso (M01) | Coordinación de disponibilidad → Gestor |
| Devolver fundamento del impedimento de respuesta (M30) | Atender motivo del impedimento de respuesta (M29) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Informar impedimento de respuesta (M31) | Solicitar disponibilidad de un Recurso (M01) | Coordinación de disponibilidad → Gestor |
| Devolver fundamento del impedimento de contexto (M33) | Atender motivo del impedimento de contexto (M32) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Informar impedimento de contexto (M34) | Solicitar disponibilidad de un Recurso (M01) | Coordinación de disponibilidad → Gestor |
| Devolver fundamento del impedimento de autorización (M36) | Atender motivo del impedimento de autorización (M35) | Valoración de disponibilidad y fundamento → Coordinación de disponibilidad |
| Informar impedimento de autorización (M37) | Solicitar disponibilidad de un Recurso (M01) | Coordinación de disponibilidad → Gestor |


| Recorrido fuente | Colaboración de DS-020 |
| --- | --- |
| CU-091 §§4–7; DA-090 N02–N07 | Solicitar disponibilidad; comprobar autorización; solicitar/aportar precisión; delimitar recurso/periodo y devolver contexto |
| DA-090 N08–N13 | Identificar aspectos y fuentes; devolver cobertura; determinar aplicabilidad de cada aspecto |
| DA-090 N14–N20 | Obtener hechos sólo si aplicable; valorar afectación o delimitar incertidumbre; no aplicable/indeterminada con fundamento |
| DA-090 N21 → N10 | Relacionar aspecto, hechos y límites y confirmar fundamento dentro del loop antes de repetir |
| DA-090 N22–N28 | Sintetizar disponibilidad y cobertura y devolver determinación fuera del loop; distingue causa suficiente, cobertura positiva completa o limitación sin alt artificial por contenido |
| DA-090 N29–N34 | Revalidar respuesta; atender conservación y responder con resultado y límites. Un único intercambio conserva tanto N33 como N34 según contenido |
| DA-090 N35–N37 | Atender motivo y trazabilidad permitidos y responder al impedimento de autorización, contexto o respuesta sobrevenida |

No transformación uno a uno de nodos en mensajes. Una causa suficiente permitida puede sostener indisponibilidad aunque otros aspectos sigan limitados; disponibilidad positiva requiere cobertura suficiente en todo el alcance. Una afectación parcial no acredita disponibilidad íntegra. Cero iteraciones, ausencia de coincidencias o recuperación fallida no dan respuesta favorable por defecto. No se cambian recursos, reservas, asignaciones, Fechas, eventos o traslados; las condiciones de futura asignación se comprobarán de nuevo.

## 7. Semántica, trazabilidad y activaciones

Los cuatro participantes internos representan responsabilidades funcionales, sin clasificador técnico, clase, método, tabla o capa impuestos. Gestor reutiliza su Actor canónico; la Documentation general no se sustituye por la contextual. No lifelines de Recurso, Fecha, Buque, Instructor, Auditoria o repositorios por aparecer en datos.

Los dos self-messages son comprobaciones internas temporalmente relevantes de autorización inicial y revalidación de respuesta. Los 19 replies responden directamente a solicitudes anteriores con extremos inversos; las cuatro respuestas al Gestor son alternativas excluyentes de Solicitar disponibilidad de un Recurso. Aportar recurso, finalidad y periodo responde a Solicitar precisión de recurso y periodo, no es confirmación de reserva.

Fundamento individual relacionado no implica persistencia por aspecto. La conservación final sólo atiende obligaciones reales y puede satisfacerse sin nuevo registro; su límite no convierte disponibilidad en indisponibilidad. Emitir respuesta no acredita recepción. Los impedimentos atienden motivos y límites permitidos sin abrir acceso a hechos del recurso.

Sin opt, par, break, concurrencia, creación o destrucción de lifelines confirmados. Las activaciones automáticas de Visual Paradigm se aceptan como presentación conceptual, sin número fijo o ajustes imposibles exigidos. Anchura de fragmentos no decide pertenencia: ambos eventos de cada mensaje deben pertenecer al Interaction Operand declarado. Las conclusiones distintas y límites de conservación varían el contenido de la misma colaboración y no requieren alt adicionales por sí solos.

Fuentes RN-REC-014/RF-REC-011 y contexto REC/CAL/SEG/AUD/CFG de CU-091. DOM-003 §§9.1–9.2 y DOM-004 §§12.7/13.4/13.5 conservan naturaleza, temporalidad y clasificación contextual; sin nueva RN/RF o PRC.

## 8. Construcción, comprobación y estado

**1.0 — Consolidado.** Primera consolidación de CU-091/DA-090/DS-020 y guías DA/DS (§26.370), tras fase 0.1 En revisión guardada (§26.369), contrastes materiales DA §26.365 / DS §26.368 y comprobación global final. Sin pendientes esenciales conocidos en el alcance consolidado; futura vista CU independiente.

Guía específica (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-secuencia/DS-020-Implementacion-Visual-Paradigm.md`). Se comprobarán cinco participantes, 37 mensajes, 19 replies, seis fragmentos, 12 operandos y pertenencia de ambos eventos; nombres, Documentation, guardas y correspondencia con DA. Sin certificar materialización a partir de esta fuente.

## 9. Revisión material inicial y corrección

**Primer contraste material 2026-10-25 (§26.367): un mensaje por corregir.** Inspeccionados visualmente **DS-020 — Determinar la disponibilidad de un Recurso.jpg** y estructuralmente **fav(9).xmi** de esta aportación. Confirmados **cinco participantes, 37 mensajes, dos self-messages, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Se exportan **18 replies** en vez de los 19 previstos porque el mensaje 28 tiene tipo incorrecto.

**Único mensaje con ajustes:** **M28 — Informar disponibilidad, causas y límites**. Debe quedar:

| Propiedad | Valor correcto |
| --- | --- |
| Tipo UML | Reply Message |
| Origen | Coordinación de disponibilidad |
| Destino | Gestor |
| Solicitud a la que responde | Solicitar disponibilidad de un Recurso (M01) |
| Ubicación | Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] |
| Posición | Después de Devolver alcance de conservación y límites; respuesta terminal de ese operando |

En imagen y XMI aparece como **Synchronous Message** dirigido a **Valoración de disponibilidad y fundamento**. Corregir tipo y destino; conservar origen, nombre, Documentation y ubicación, ya conformes. No crear un mensaje adicional. Una vez ajustado habrá **18 síncronos —incluidos dos self-messages— y 19 replies**, manteniendo 37 mensajes.

**Resto conforme:** nombres, Documentation de diagrama, cinco participantes, 37 mensajes, seis fragmentos y doce operandos; guardas, operadores, jerarquía, ubicación de ambos eventos de todos los mensajes y orden vertical. Extremos y tipos de los otros 36 mensajes conformes; replies correctos con extremos inversos a sus solicitudes. El XMI no exporta Documentation separada de Interaction en esta aportación; no se atribuye por ello una omisión editable, manteniéndose comprobada la del diagrama.

La imagen permite seguir precisión del Gestor, contexto, loop por aspecto y ramas de aplicabilidad, con Hechos interpretables sólo dentro de aplicable. Relacionar aspecto, hechos y límites y su reply quedan dentro del loop después del alt de aplicabilidad; síntesis y revalidación fuera. Continuidad de la respuesta distingue respuesta vigente de impedimento. Los otros tres replies terminales llegan al Gestor. No otros ajustes materiales detectados. Activaciones automáticas aceptadas como presentación conceptual, sin número fijo o cambios imposibles exigidos; anchura de marcos no sustituye pertenencia estructural.

DS-020 y su guía, CU-091/DA-090 y sus guías mantienen **0.1 — En elaboración**. Contraste DS abierto hasta comprobar tipo/destino corregidos de M28 en **imagen y XMI actualizados**. DA-090 conserva cierre material §26.365 y modelo sin cambios; no nueva exportación DA requerida. Revisión formal/global de la unidad y primera consolidación posteriores, con fase En revisión guardada. Futura vista CU independiente. No se modifican los archivos aportados o la fuente funcional.

Evidencia: imagen libfile_41f60e3de8ec8191895640ba3403bca2; XMI libfile_9c9d1a9a661481918bdd0ec6129687c8, SHA-256 ecde6875cacb6a9c7f1ae75081415463596eda4bf15cd6e86dfb826a49668511. fav(9).xmi identifica esta aportación concreta.

## 10. Corrección y cierre material

**Contraste material cerrado 2026-10-25 (§26.368):** inspeccionados visualmente **DS-020 — Determinar la disponibilidad de un Recurso(1).jpg** y estructuralmente **fav(10).xmi** de esta aportación. **M28 — Informar disponibilidad, causas y límites** es ahora **Reply Message**, con origen **Coordinación de disponibilidad** y destino **Gestor**, dentro de Continuidad de la respuesta → [vigente y autorizada], como respuesta a Solicitar disponibilidad de un Recurso. Resuelto el único mensaje con ajustes registrado en §26.367.

Conformes **cinco participantes, 37 mensajes —18 síncronos, incluidos dos self-messages, y 19 replies—, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Nombres, tipos, extremos, Documentation del diagrama, participantes, mensajes, fragmentos y operandos, guardas, jerarquía, pertenencia de ambos eventos y orden vertical conformes. Replies con extremos inversos a sus solicitudes; cuatro respuestas terminales alternativas a la misma solicitud inicial. Sin diferencias materiales pendientes en Visual Paradigm.

La revisión visual confirma precisión del Gestor, contexto interpretable, aplicabilidad antes de hechos y valoración por aspecto. Hechos interpretables pertenece sólo a aplicable. Relacionar aspecto, hechos y límites y su reply están dentro del loop tras el alt; síntesis y revalidación fuera del loop. Los cuatro replies terminales llegan al Gestor y no continúan por operandos hermanos. Activaciones automáticas aceptadas como presentación conceptual, sin número fijo o cambios imposibles exigidos. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir una omisión editable; la del diagrama está comprobada.

CU-091, DA-090, DS-020 y sus guías mantienen **0.1 — En elaboración**. Ambos contrastes materiales cerrados: DA-090 §26.365 y DS-020 §26.368. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 / DS-000 §17 y global ARQ-000 §21.18 de la unidad, con fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambio de comportamiento o Documentation canónica, ni modificación de los archivos aportados.

Evidencia: imagen libfile_03dc0acb34348191a8f487d3e2e674cd; XMI libfile_5373d1d510e88191a1503d3e88a35a0d, SHA-256 2348df80fb48f4e8422269ad920e5c6c0c25efbbcbb9c6b5b86772dfa9a97016. fav(10).xmi identifica esta aportación concreta.

## 11. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–9 | Conforme | DS-020 §§1–2: colaboración contextual añadida y nivel conceptual; cinco participantes con responsabilidad. Gestor canónico reutilizado, sin lifelines automáticas por Recurso/Fecha ni servicios o clases técnicas. |
| 10–13 | Conforme | 37 mensajes intencionales, dos self-messages de autorización/revalidación temporalmente relevantes y 19 replies directos con extremos inversos. Precisión solicitada al Gestor después de autorizar; cuatro respuestas terminales excluyentes a una solicitud. |
| 14–20 | Conforme | Cinco alt y un loop con 12 operandos/guardas. Hechos interpretables sólo en aplicable; no aplicable/indeterminada sin recuperación de hechos. Fundamento por aspecto antes de repetir; límites distintos de impedimentos. No operandos vacíos o relleno. |
| 21–29 | Conforme | Resultado material distinto de conservación y comunicación. Contexto/reglas, hechos y valoración colaboran sin presuponer tecnología. M23/M24 sintetizan fuera del loop; M25 revalida; M28 responde al Gestor con causa/alcance/límites. Correspondencia funcional sin conversión uno a uno de DA. |
| 30–39 | Conforme | Guía autocontenida: mapa previo completo, cinco participantes, seis fragmentos/operandos y 37 pasos con tipo, nombre, extremos, path completo, posición, guarda, reply de origen y Documentation adyacentes. Referencias humanas, sin títulos Fn/CF o búsqueda por códigos. |
| 40–43 | Conforme | Checkpoints amplios, revisión visual y fav(10).xmi complementarios. Pertenencia de ambos eventos y jerarquía conformes; M28 corregido a Reply Message hacia Gestor. Activaciones automáticas aceptadas. Diagrama documentado, sin atribuir omisión a Interaction no exportada separadamente. |
| 44–45 | Conforme | Identificador DS-020 independiente, fuente y guía en rutas canónicas; índice DS refleja 0.1 En revisión y conserva 20 diagramas. |

**Balance:** 45 criterios conformes.

**Fuentes y alcance del contraste:** RN-REC-014/RF-REC-011; RN-REC-001/002/003/004/005, RF-REC-001/002, RN-CAL-001/002/005, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009/RF-CFG-005 cuando proceda. DOM-003 §§9.1–9.2 y DOM-004 §§12.7/13.4/13.5 conservan naturaleza, temporalidad y clasificación contextual. Fronteras CU-010/011/012/085 y PRC-011 conforme a la delimitación de selección §26.362; precedentes documentales de DA-009/010/011/019 y DS-009/010/016 contrastados en §26.363. H2-REC-004 y lectura histórica acotada de §26.362 se mantienen como antecedente, sin nueva lectura integral o autoridad histórica sobre las fuentes activas. CU-000 §25, DA-000 §19, DS-000 §§5/6.1/14.8/17, ARQ-000 §21.18 y NOM-001/002/004, especialmente NOM-001 §14.4 y NOM-004 §§10.3–10.4. No nuevas RN/RF, PRC, ramas Tipo, clases o implementación.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios de identidad ambigua, autorización inicial o final insuficiente, periodo desconocido o consulta parcial, compromiso completo, aspecto no aplicable/indeterminado, recuperación fallida, cobertura desconocida, cero iteraciones, causa negativa suficiente con otras lagunas, afectación parcial, conclusión positiva fundada, síntesis limitada y conservación parcial/fallida/indeterminada. Sin contradicción esencial conocida. Revisión de enlaces y ubicaciones circunscrita a la unidad y referencias locales verificables; no certificación universal de históricos o enlaces externos.

**Revisión formal y global 2026-10-25 (§26.369):** CU-091: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-090: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**; consulta sin concurrencia, cancelación, interrupción o notas UML específicas. DS-020: **45 criterios conformes**, con self-messages y replies justificados. Veinticuatro comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos.

CU-091, DA-090, DS-020 y guías DA/DS pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Ambos contrastes materiales cerrados: DA §26.365 y DS §26.368. No cambios de nombres, Documentation, guardas, mensajes o conexiones y no nuevas exportaciones solicitadas. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-25 (§26.370):** CU-091, DA-090, DS-020 y guías DA/DS alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.369), cierres materiales DA §26.365 / DS §26.368 y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). DS: 45 criterios conformes. Veinticuatro comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

Gestor con facultad específica consulta un recurso identificado y un alcance temporal interpretable, sin asignarlo o reservarlo. Aplicabilidad antes de hechos, fundamento por aspecto antes de repetir y síntesis fuera del bucle. Una causa suficiente puede sostener indisponibilidad con otras lagunas; disponibilidad positiva exige cobertura suficiente de todo el alcance. Afectación parcial, incertidumbre, impedimento y límites de conservación conservan significados distintos. Sin exclusividad, capacidad, tiempos o clasificación universales inventados; no garantía futura, superclase Recurso o modificaciones automáticas de hechos.

DA conserva **38 nodos, dos particiones, 47 flujos y 19 guardas**; DS conserva **cinco participantes, 37 mensajes —18 síncronos, incluidos dos self-messages, y 19 replies—, cinco alt, un loop y doce operandos/guardas**. Documentation de N37/Fin DA y M28 Reply Message hacia Gestor DS conformes. Sin cambios de nombres, Documentation, guardas, conexiones o mensajes respecto de las evidencias de cierre.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Auditoria sigue independiente del histórico funcional y sólo consultable por Administrador del Sistema. Esta consolidación no cierra la gestión integral de disponibilidad, reservas o mantenimiento de todas las áreas.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RN-REC-014/RF-REC-011 y sus fuentes REC/CAL/SEG/AUD/CFG permanecen compatibles; DOM-003 §§9.1–9.2 y DOM-004 §§12.7/13.4/13.5 conservan identidad, temporalidad y clasificación contextual. Fronteras de planificación CU-010, asignación CU-011/PRC-011, traslado CU-012 y calendario CU-085 preservadas. Contraste histórico acotado de §26.362 y precedentes DA-009/010/011/019 y DS-009/010/016 de §26.363 se mantienen como antecedentes, sin nueva atribución de lectura integral.

Autorización inicial y final, identidad/contexto insuficientes, consulta parcial frente a compromiso completo, no aplicabilidad, aplicabilidad indeterminada, hechos incoherentes, recuperación fallida, cobertura desconocida, cero iteraciones, causa negativa suficiente, afectación parcial, cobertura positiva completa y conservación parcial/fallida/indeterminada siguen diferenciados. Los cuatro replies DS terminales responden alternativamente a la solicitud inicial; síntesis y revalidación fuera del loop. No reintento o reserva automáticos, recepción acreditada o cambio de situación material por límites de conservación. Guías con Documentation adyacente, mapa de fragmentos previo, ubicaciones y posiciones completas; activaciones automáticas admitidas. Primera versión 1.0 conforme a NOM-001 §14.4, sin cambio del modelo material.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
