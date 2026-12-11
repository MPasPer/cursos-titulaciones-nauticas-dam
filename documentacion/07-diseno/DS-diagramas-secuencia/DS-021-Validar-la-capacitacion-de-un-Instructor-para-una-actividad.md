# DS-021 — Validar la capacitación de un Instructor para una actividad

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-021 — Validar la capacitación de un Instructor para una actividad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-021 — Validar la capacitación de un Instructor para una actividad |
| **Identificador** | DS-021 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-26 |
| **Última revisión** | 2026-10-26 |
| **Descripción** | Representa la colaboración conceptual para validar capacitación de un Instructor: autorización y precisión del alcance, momentos exigibles, condiciones y alternativas, aplicabilidad antes de hechos/acreditaciones existentes, fundamento por condición y valoración conjunta fuera del bucle, revalidación y respuesta acotada sin acreditar evidencia nueva o asignar recursos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-011/013 · CU-011/013/094 · DA-010/012/019/093 · DS-010/016/020/021 |
| **Dependencias** | RF-INS-002 · RN-INS-002/003/004/005 · RN-REC-002 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes temporales, normativas y documentales aplicables |
| **Palabras clave** | Instructor, capacitación, actividad, condiciones, alternativas, vigencia, acreditación existente, fundamento, replies |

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
- [9. Cierre del contraste material](#9-cierre-del-contraste-material)
- [10. Revisión formal y global](#10-revisión-formal-y-global)

---

## 1. Propósito, nivel y justificación

Derivado de [CU-094](../../05-casos-uso/CU-03-alumnos-instructores/CU-094-Validar-la-capacitacion-de-un-Instructor-para-una-actividad.md) y [DA-093](../DA-diagramas-actividad/02-gestion-academica/DA-093-Validar-la-capacitacion-de-un-Instructor-para-una-actividad.md). Nivel conceptual o de análisis. Justificado en §26.383, DA material cerrado en §26.384 y desarrollo en §26.385.

Aporta orden y reparto de responsabilidades entre condiciones/momentos exigibles, hechos/acreditaciones existentes y valoración conjunta/fundamento. Autorización y precisión preceden a consultas protegidas; aplicabilidad antes de hechos; fundamento antes de repetir; alternativas interpretadas fuera del loop; revalidación y conservación exigible antes de responder. No llamada a un proceso nuevo de acreditación por consultar resultados existentes ni selección/asignación por validar capacitación.

Precedentes documentales DS-010 §5.4 y DS-016 §§1–3 contrastados en §26.383: condiciones especializadas separadas de disponibilidad/selección, aplicabilidad antes de hechos y síntesis con fundamento. DS-020 aporta precedente de replies terminales y forma operativa de guía, sin importar sus reglas de disponibilidad o contenido de sus conclusiones. Contraste acotado, no nueva revisión material de los modelos previos o copia obligatoria de cantidades.

**Nombre exacto del Sequence Diagram y de su Interaction:** DS-021 — Validar la capacitación de un Instructor para una actividad.

**Documentation exacta del diagrama y de la Interaction:**

> Representa la colaboración conceptual para validar capacitación de un Instructor: autorización y precisión del alcance, momentos exigibles, condiciones y alternativas, aplicabilidad antes de hechos/acreditaciones existentes, fundamento por condición y valoración conjunta fuera del bucle, revalidación y respuesta acotada sin acreditar evidencia nueva o asignar recursos.

## 2. Participantes y responsabilidades

| Posición | Participante | Tipo | Documentation exacta |
| --- | --- | --- | --- |
| 1 | Gestor | Actor reutilizado | Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación. |
| 2 | Coordinación de validación de capacitación | Lifeline conceptual | Responsabilidad conceptual que coordina autorización, precisión de Instructor y actividad, solicitudes de condiciones y hechos, valoración conjunta, revalidación y respuesta, sin crear acreditaciones o asignar al Instructor. |
| 3 | Condiciones exigibles de la actividad | Lifeline conceptual | Responsabilidad conceptual que delimita Instructor, actividad, función y ámbito, determina momentos exigibles, condiciones, combinaciones y alternativas admitidas y su aplicabilidad con límites, sin conceder equivalencias o habilitación profesional. |
| 4 | Hechos y acreditaciones del Instructor | Lifeline conceptual | Responsabilidad conceptual que aporta hechos y acreditaciones existentes pertinentes y autorizados de una condición aplicable, con sujeto, procedencia, validez, vigencia y límites, sin aportar, renovar, reconocer o acreditar evidencia nueva. |
| 5 | Valoración de capacitación y fundamento | Lifeline conceptual | Responsabilidad conceptual que valora condiciones, relaciona fundamento por comprobación, interpreta conjuntamente alternativas y cobertura y atiende conservación exigible o motivos de impedimento, sin habilitación general, asignación o consulta de Auditoria. |

Los participantes internos son responsabilidades conceptuales; no clases, servicios, endpoints, tablas, capas o autoridades externas. Gestor reutiliza Actor canónico y conserva Documentation general. Instructor es sujeto de la comprobación y no se convierte en Actor/lifeline por aparecer en los datos. No se crean participantes por cada Documento, condición o alternativa.

## 3. Mapa completo de jerarquía y orden

cinco participantes, 39 mensajes: 19 síncronos —17 entre participantes y dos self-messages— y 20 replies; seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas.

Mapa completo previo a la construcción de marcos. La sangría expresa pertenencia estructural y el orden de los elementos hermanos sigue el orden local; operandos hermanos de alt son excluyentes. Los nombres humanos son referencias documentales, sin obligar a dibujar títulos que Visual Paradigm no permita.

- Solicitar validación de capacitación
- Comprobar autorización de validación
- **Autorización de validación (alt)**
  - **[autorizada]**
    - Solicitar precisión de Instructor y actividad
    - Aportar Instructor, actividad y alcance
    - Delimitar Instructor y contexto de actividad
    - Devolver contexto y alcance de validación
    - **Contexto interpretable (alt)**
      - **[interpretable]**
        - Determinar momentos exigibles de capacitación
        - Devolver referencias de vigencia y límites
        - Identificar condiciones y alternativas admitidas
        - Devolver condiciones, alternativas y cobertura
        - **Comprobación por condición (loop)**
          - **[quedan condiciones por comprobar]**
            - Determinar aplicabilidad de la condición
            - Devolver aplicabilidad y fundamento
            - **Aplicabilidad de la condición (alt)**
              - **[aplicable]**
                - Consultar hechos y acreditaciones existentes
                - Devolver hechos y límites de acreditación
                - **Hechos interpretables (alt)**
                  - **[suficientes y coherentes]**
                    - Valorar cumplimiento contextual de la condición
                    - Devolver comprobación y alcance de condición
                  - **[insuficientes o incoherentes]**
                    - Delimitar incertidumbre de la condición
                    - Devolver límites de comprobación
              - **[no aplicable]**
                - Identificar condición no aplicable
                - Devolver no aplicabilidad fundamentada
              - **[indeterminada]**
                - Delimitar aplicabilidad indeterminada
                - Devolver límites de aplicabilidad
            - Relacionar condición, fundamento y límites
            - Confirmar fundamento de la condición
        - Interpretar condiciones y alternativas admitidas
        - Devolver validación, fundamento y alcance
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

Comprobación por condición y Continuidad de la respuesta pertenecen al operando interpretable de Contexto interpretable. El loop termina antes de Interpretar condiciones y alternativas admitidas; síntesis y revalidación quedan fuera del loop. Relacionar condición, fundamento y límites y su reply quedan dentro del loop después del alt de aplicabilidad, fuera de todos sus operandos. Hechos interpretables sólo pertenece a aplicable. Las cuatro respuestas terminales son alternativas a la misma solicitud inicial, sin continuidad hacia otro operando hermano.

## 4. Fragmentos y operandos canónicos

### Autorización de validación

| Campo | Valor |
| --- | --- |
| Operador | alt |
| Ubicación/anidamiento | Nivel principal — fuera de cualquier Combined Fragment |
| Posición relativa | Después de Comprobar autorización de validación. Final de nivel principal. |

**Documentation exacta del fragmento:**

> Separa facultad suficiente de denegación antes de recuperar contexto o hechos especializados; autorización de acceso no equivale a capacitación profesional.

| Guarda | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [autorizada] | Solicitar precisión de Instructor y actividad; Aportar Instructor, actividad y alcance; Delimitar Instructor y contexto de actividad; Devolver contexto y alcance de validación; Contexto interpretable | Permite precisar identidades y alcance y resolver contexto antes de comprobar condiciones. |
| [no autorizada] | Atender motivo del impedimento de autorización; Devolver fundamento del impedimento de autorización; Informar impedimento de autorización | Atiende motivo permitido sin consultar hechos protegidos o declarar falta de capacitación. |

### Contexto interpretable

| Campo | Valor |
| --- | --- |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de validación → [autorizada] |
| Posición relativa | Después de Devolver contexto y alcance de validación. Final de este operando. |

**Documentation exacta del fragmento:**

> Separa contexto suficiente para identificar momentos y condiciones de impedimento esencial, sin sustituir sujeto o actividad.

| Guarda | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [interpretable] | Determinar momentos exigibles de capacitación; Devolver referencias de vigencia y límites; Identificar condiciones y alternativas admitidas; Devolver condiciones, alternativas y cobertura; Comprobación por condición; Interpretar condiciones y alternativas admitidas; Devolver validación, fundamento y alcance; Revalidar alcance y autorización de respuesta; Continuidad de la respuesta | Delimita momentos y condiciones, comprueba por condición y valora conjuntamente antes de revalidar la respuesta. |
| [no interpretable] | Atender motivo del impedimento de contexto; Devolver fundamento del impedimento de contexto; Informar impedimento de contexto | Comunica impedimento sin entrar en comprobaciones especializadas o fabricar contexto. |

### Comprobación por condición

| Campo | Valor |
| --- | --- |
| Operador | loop |
| Ubicación/anidamiento | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] |
| Posición relativa | Después de Devolver condiciones, alternativas y cobertura. Antes de Interpretar condiciones y alternativas admitidas. |

**Documentation exacta del fragmento:**

> Repite una condición potencial por iteración, aplicabilidad antes de hechos y fundamento antes de repetir; no representa reintentos o selección de candidatos.

| Guarda | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [quedan condiciones por comprobar] | Determinar aplicabilidad de la condición; Devolver aplicabilidad y fundamento; Aplicabilidad de la condición; Relacionar condición, fundamento y límites; Confirmar fundamento de la condición | Comprueba otra condición del alcance delimitado; cero iteraciones no acredita cumplimiento o incumplimiento. |

### Aplicabilidad de la condición

| Campo | Valor |
| --- | --- |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] |
| Posición relativa | Después de Devolver aplicabilidad y fundamento. Antes de Relacionar condición, fundamento y límites. |

**Documentation exacta del fragmento:**

> Distingue aplicable, no aplicable e indeterminada; sólo aplicable consulta hechos/acreditaciones existentes pertinentes.

| Guarda | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [aplicable] | Consultar hechos y acreditaciones existentes; Devolver hechos y límites de acreditación; Hechos interpretables | Consulta hechos y acreditaciones existentes y distingue suficiencia antes de valorar la condición. |
| [no aplicable] | Identificar condición no aplicable; Devolver no aplicabilidad fundamentada | Relaciona no aplicabilidad sin consultar esos hechos o contarla como prueba favorable. |
| [indeterminada] | Delimitar aplicabilidad indeterminada; Devolver límites de aplicabilidad | Delimita incertidumbre de aplicabilidad sin consultar hechos por defecto o concluir incumplimiento. |

### Hechos interpretables

| Campo | Valor |
| --- | --- |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] |
| Posición relativa | Después de Devolver hechos y límites de acreditación. Final de este operando. |

**Documentation exacta del fragmento:**

> Distingue hechos suficientes y coherentes para valorar la condición de información limitada; pendiente o recuperación fallida no se convierten en incumplimiento material.

| Guarda | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [suficientes y coherentes] | Valorar cumplimiento contextual de la condición; Devolver comprobación y alcance de condición | Valora la condición según fuentes y momentos, sin concluir aún capacitación conjunta. |
| [insuficientes o incoherentes] | Delimitar incertidumbre de la condición; Devolver límites de comprobación | Delimita incertidumbre y necesidad de actuación responsable sin ejecutar acreditación nueva. |

### Continuidad de la respuesta

| Campo | Valor |
| --- | --- |
| Operador | alt |
| Ubicación/anidamiento | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] |
| Posición relativa | Después de Revalidar alcance y autorización de respuesta. Final de este operando. |

**Documentation exacta del fragmento:**

> Separa respuesta vigente/autorizada de impedimento sobrevenido; límites de conservación son contenido de respuesta, no nueva calificación material de capacitación.

| Guarda | Contenido en orden | Documentation exacta del operando |
| --- | --- | --- |
| [vigente y autorizada] | Atender fundamento y conservación exigibles; Devolver conservación y límites; Informar validación, fundamento y límites | Atiende conservación exigible y responde con validación y límites permitidos, incluidos límites de conservación cuando existan. |
| [sin vigencia o autorización suficiente] | Atender motivo del impedimento de respuesta; Devolver fundamento del impedimento de respuesta; Informar impedimento de respuesta | Atiende impedimento y comunica sin presentar como vigente la conclusión anterior. |

## 5. Mensajes y replies canónicos

Orden documental por ocurrencias dentro de cada operando; los operandos hermanos de alt son alternativas. Códigos auxiliares fuera de Name/Documentation.

| Ref. | Tipo | Origen → destino | Nombre visible | Ubicación estructural | Documentation exacta |
| --- | --- | --- | --- | --- | --- |
| M01 | Synchronous Message | Gestor → Coordinación de validación de capacitación | Solicitar validación de capacitación | Nivel principal — fuera de cualquier Combined Fragment | Solicita comprobar capacitación de un Instructor para actividad, función y alcance iniciales, sin solicitar nueva acreditación, habilitación general o asignación. |
| M02 | Self Message síncrono | Coordinación de validación de capacitación → Coordinación de validación de capacitación | Comprobar autorización de validación | Nivel principal — fuera de cualquier Combined Fragment | Comprueba facultad específica y referencias iniciales antes de recuperar hechos protegidos; Gestor o Instructor no disponen de permiso universal por su condición. |
| M03 | Synchronous Message | Coordinación de validación de capacitación → Gestor | Solicitar precisión de Instructor y actividad | Dentro de Autorización de validación → [autorizada] | Solicita precisar Instructor, actividad, función, Empresa/ámbito y referencia temporal pertinentes después de la autorización inicial, sin revelar hechos protegidos. |
| M04 | Reply Message | Gestor → Coordinación de validación de capacitación | Aportar Instructor, actividad y alcance | Dentro de Autorización de validación → [autorizada] | Responde con las identidades y alcance pretendidos, sin confirmar asignación o fabricar vigencia y condiciones desconocidas. |
| M05 | Synchronous Message | Coordinación de validación de capacitación → Condiciones exigibles de la actividad | Delimitar Instructor y contexto de actividad | Dentro de Autorización de validación → [autorizada] | Solicita resolver identidades, naturaleza de actividad/función, ámbito y alcance temporal esenciales sin sustituir al Instructor o equiparar titulación de Alumno con capacitación profesional. |
| M06 | Reply Message | Condiciones exigibles de la actividad → Coordinación de validación de capacitación | Devolver contexto y alcance de validación | Dentro de Autorización de validación → [autorizada] | Devuelve contexto interpretable y referencias pertinentes o impedimentos esenciales de identidad/alcance, sin declarar todavía cumplimiento o incumplimiento profesional. |
| M07 | Synchronous Message | Coordinación de validación de capacitación → Condiciones exigibles de la actividad | Determinar momentos exigibles de capacitación | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita determinar cuándo debe cumplirse capacitación según actividad y fuentes; la Fecha de consulta no sustituye el momento exigible ni se impone vigencia durante todo intervalo universalmente. |
| M08 | Reply Message | Condiciones exigibles de la actividad → Coordinación de validación de capacitación | Devolver referencias de vigencia y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve momentos o referencias exigibles sustentados y límites de interpretación, sin completar fechas o duración ficticias; desconocimiento pertinente permanece para valorar cobertura. |
| M09 | Synchronous Message | Coordinación de validación de capacitación → Condiciones exigibles de la actividad | Identificar condiciones y alternativas admitidas | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita condiciones potenciales, fuentes, combinaciones y vías alternativas permitidas para el contexto y momentos determinados, sin imponer lista cerrada, todas acumulativas o equivalencias nuevas. |
| M10 | Reply Message | Condiciones exigibles de la actividad → Coordinación de validación de capacitación | Devolver condiciones, alternativas y cobertura | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve condiciones identificadas, composición y cobertura conocida o limitada; un conjunto vacío o desconocido no prueba capacitación ni su ausencia. |
| M11 | Synchronous Message | Coordinación de validación de capacitación → Condiciones exigibles de la actividad | Determinar aplicabilidad de la condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Solicita aplicabilidad contextual, temporal y normativa de una condición antes de recuperar sus hechos protegidos. |
| M12 | Reply Message | Condiciones exigibles de la actividad → Coordinación de validación de capacitación | Devolver aplicabilidad y fundamento | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Devuelve aplicable, no aplicable o indeterminada con fundamento permitido; desconocer exigencia no equivale a no exigencia o prueba favorable. |
| M13 | Synchronous Message | Coordinación de validación de capacitación → Hechos y acreditaciones del Instructor | Consultar hechos y acreditaciones existentes | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] | Solicita sólo hechos/acreditaciones existentes pertinentes y autorizados para condición confirmada aplicable, con sujeto/contexto, validez, vigencia y límites; no inicia CU-013 o aportación/subsanación de evidencia. |
| M14 | Reply Message | Hechos y acreditaciones del Instructor → Coordinación de validación de capacitación | Devolver hechos y límites de acreditación | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] | Devuelve hechos y acreditaciones utilizables y sus límites de recuperación, suficiencia, coherencia, sujeto, contexto o vigencia; pendiente o información ausente no equivalen automáticamente a incumplimiento material. |
| M15 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Valorar cumplimiento contextual de la condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [suficientes y coherentes] | Solicita valorar condición con hechos suficientes y coherentes según fuentes y momentos exigibles, sin convertir su resultado aislado en habilitación o veto universal de alternativas. |
| M16 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver comprobación y alcance de condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [suficientes y coherentes] | Devuelve cumplimiento o incumplimiento fundado de la condición, alcance y límites pertinentes, sin decidir aún la capacitación conjunta o crear una acreditación. |
| M17 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Delimitar incertidumbre de la condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [insuficientes o incoherentes] | Solicita delimitar fuentes, hechos, acreditaciones, vigencia o acceso insuficientes sin tratar pendiente o recuperación fallida como incumplimiento profesional. |
| M18 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver límites de comprobación | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [insuficientes o incoherentes] | Devuelve conocimiento y lagunas de la condición, incluida necesidad de actuación especializada cuando proceda, sin ejecutarla o inventar una equivalencia. |
| M19 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Identificar condición no aplicable | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [no aplicable] | Solicita incorporar no aplicabilidad y fundamento sin recuperar hechos como aplicables ni tratarla como incumplimiento o prueba favorable de capacitación. |
| M20 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver no aplicabilidad fundamentada | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [no aplicable] | Devuelve no aplicabilidad y contexto para relacionarlos con el resto de comprobaciones, sin concluir cumplimiento global. |
| M21 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Delimitar aplicabilidad indeterminada | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada] | Solicita delimitar incertidumbre de aplicabilidad sin consultar por esta rama los hechos cuya pertinencia no se ha establecido. |
| M22 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver límites de aplicabilidad | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada] | Devuelve límites de fuentes, contexto o tiempo que impiden decidir exigencia, sin convertirlos en no exigencia o falta de capacitación. |
| M23 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Relacionar condición, fundamento y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Solicita relacionar condición, fuentes, hechos/acreditaciones usados, momentos exigibles, conclusión y límites antes de repetir; no impone registro persistente, instantánea o Auditoria por iteración. |
| M24 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Confirmar fundamento de la condición | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Devuelve la relación interpretable de comprobación y límites como aportación a la valoración conjunta, sin nueva acreditación o modificación de fuentes. |
| M25 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Interpretar condiciones y alternativas admitidas | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Solicita integrar condiciones comunes, vías admitidas y cobertura. Una vía íntegra válida puede sustentar capacitación cuando el resto necesario sea suficiente; sólo se concluye incumplimiento si resulta decisivo conforme a fuentes y alternativas, y en otro caso se delimitan incertidumbres. |
| M26 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver validación, fundamento y alcance | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Devuelve cumplimiento sustentado, incumplimiento decisivo o validación limitada con Instructor, actividad, función, ámbito, referencia temporal y fundamento. Un dato desfavorable aislado o cero condiciones conocidas no bastan; no habilitación general, disponibilidad o asignación inferidas. |
| M27 | Self Message síncrono | Coordinación de validación de capacitación → Coordinación de validación de capacitación | Revalidar alcance y autorización de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] | Revalida identidades/contexto, actividad/función, referencia temporal, vigencia del fundamento y facultad sobre respuesta y límites; no garantiza condiciones futuras, reserva Instructor o repite automáticamente la consulta. |
| M28 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Atender fundamento y conservación exigibles | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Solicita atender fundamento e histórico realmente exigibles de la validación revalidada, sin imponer nuevo registro, acreditación, instantánea íntegra o Auditoria universales. |
| M29 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver conservación y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Devuelve conservación satisfecha o límites de parcialidad, fallo o indeterminación; puede satisfacerse sin nuevo registro y sus límites no recalculan capacitación material como incumplida. |
| M30 | Reply Message | Coordinación de validación de capacitación → Gestor | Informar validación, fundamento y límites | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] | Responde a la solicitud inicial con validación revalidada y alcance, fundamento y límites permitidos, incluidos los de conservación si existen; sin cierre íntegro ficticio, habilitación general, asignación o recepción acreditada. |
| M31 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Atender motivo del impedimento de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Solicita atender motivo y trazabilidad permitidos/exigibles cuando ya no puede presentarse respuesta vigente y autorizada, sin evaluar otra identidad o tiempo. |
| M32 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver fundamento del impedimento de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Devuelve motivo permitido y límites de conservación del impedimento sobrevenido sin presentar la validación preparada como actual. |
| M33 | Reply Message | Coordinación de validación de capacitación → Gestor | Informar impedimento de respuesta | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente] | Responde a la solicitud inicial con impedimento permitido y límites, sin atribuir por ello incumplimiento profesional o repetir automáticamente. |
| M34 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Atender motivo del impedimento de contexto | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable] | Solicita atender impedimento de Instructor, actividad o alcance esenciales no interpretables, sin recuperar hechos especializados o inventar un contexto alternativo. |
| M35 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver fundamento del impedimento de contexto | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable] | Devuelve motivo permitido y conservación exigible o sus límites sin fabricar Instructor, actividad, función o referencia temporal. |
| M36 | Reply Message | Coordinación de validación de capacitación → Gestor | Informar impedimento de contexto | Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable] | Responde a la solicitud inicial con contexto impedido y límites permitidos, sin afirmar falta de capacitación del Instructor. |
| M37 | Synchronous Message | Coordinación de validación de capacitación → Valoración de capacitación y fundamento | Atender motivo del impedimento de autorización | Dentro de Autorización de validación → [no autorizada] | Solicita atender sólo motivo y trazabilidad permitidos/exigibles de facultad insuficiente, sin acceder a hechos protegidos de capacitación. |
| M38 | Reply Message | Valoración de capacitación y fundamento → Coordinación de validación de capacitación | Devolver fundamento del impedimento de autorización | Dentro de Autorización de validación → [no autorizada] | Devuelve motivo y límites permitidos de la denegación de facultad sin revelar hechos profesionales protegidos. |
| M39 | Reply Message | Coordinación de validación de capacitación → Gestor | Informar impedimento de autorización | Dentro de Autorización de validación → [no autorizada] | Responde a la solicitud inicial con falta de facultad y límites permitidos, sin concluir incumplimiento material, habilitar o asignar al Instructor. |


| Mensaje | Posición relativa |
| --- | --- |
| Solicitar validación de capacitación (M01) | Al inicio de Nivel principal — fuera de cualquier Combined Fragment. Antes de Comprobar autorización de validación. |
| Comprobar autorización de validación (M02) | Después de Solicitar validación de capacitación. Antes de abrir Autorización de validación. |
| Solicitar precisión de Instructor y actividad (M03) | Al inicio de Dentro de Autorización de validación → [autorizada]. Antes de Aportar Instructor, actividad y alcance. |
| Aportar Instructor, actividad y alcance (M04) | Después de Solicitar precisión de Instructor y actividad. Antes de Delimitar Instructor y contexto de actividad. |
| Delimitar Instructor y contexto de actividad (M05) | Después de Aportar Instructor, actividad y alcance. Antes de Devolver contexto y alcance de validación. |
| Devolver contexto y alcance de validación (M06) | Después de Delimitar Instructor y contexto de actividad. Antes de abrir Contexto interpretable. |
| Determinar momentos exigibles de capacitación (M07) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable]. Antes de Devolver referencias de vigencia y límites. |
| Devolver referencias de vigencia y límites (M08) | Después de Determinar momentos exigibles de capacitación. Antes de Identificar condiciones y alternativas admitidas. |
| Identificar condiciones y alternativas admitidas (M09) | Después de Devolver referencias de vigencia y límites. Antes de Devolver condiciones, alternativas y cobertura. |
| Devolver condiciones, alternativas y cobertura (M10) | Después de Identificar condiciones y alternativas admitidas. Antes de abrir Comprobación por condición. |
| Determinar aplicabilidad de la condición (M11) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar]. Antes de Devolver aplicabilidad y fundamento. |
| Devolver aplicabilidad y fundamento (M12) | Después de Determinar aplicabilidad de la condición. Antes de abrir Aplicabilidad de la condición. |
| Consultar hechos y acreditaciones existentes (M13) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable]. Antes de Devolver hechos y límites de acreditación. |
| Devolver hechos y límites de acreditación (M14) | Después de Consultar hechos y acreditaciones existentes. Antes de abrir Hechos interpretables. |
| Valorar cumplimiento contextual de la condición (M15) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [suficientes y coherentes]. Antes de Devolver comprobación y alcance de condición. |
| Devolver comprobación y alcance de condición (M16) | Después de Valorar cumplimiento contextual de la condición. Final de este operando. |
| Delimitar incertidumbre de la condición (M17) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Hechos interpretables → [insuficientes o incoherentes]. Antes de Devolver límites de comprobación. |
| Devolver límites de comprobación (M18) | Después de Delimitar incertidumbre de la condición. Final de este operando. |
| Identificar condición no aplicable (M19) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [no aplicable]. Antes de Devolver no aplicabilidad fundamentada. |
| Devolver no aplicabilidad fundamentada (M20) | Después de Identificar condición no aplicable. Final de este operando. |
| Delimitar aplicabilidad indeterminada (M21) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada]. Antes de Devolver límites de aplicabilidad. |
| Devolver límites de aplicabilidad (M22) | Después de Delimitar aplicabilidad indeterminada. Final de este operando. |
| Relacionar condición, fundamento y límites (M23) | Después de cerrar Aplicabilidad de la condición. Antes de Confirmar fundamento de la condición. Tras cerrar Aplicabilidad de la condición y su hijo Hechos interpretables, aún dentro de Comprobación por condición. |
| Confirmar fundamento de la condición (M24) | Después de Relacionar condición, fundamento y límites. Final de este operando. Repetir sólo si quedan condiciones; Interpretar condiciones y alternativas admitidas queda después de cerrar el loop. |
| Interpretar condiciones y alternativas admitidas (M25) | Después de cerrar Comprobación por condición. Antes de Devolver validación, fundamento y alcance. |
| Devolver validación, fundamento y alcance (M26) | Después de Interpretar condiciones y alternativas admitidas. Antes de Revalidar alcance y autorización de respuesta. |
| Revalidar alcance y autorización de respuesta (M27) | Después de Devolver validación, fundamento y alcance. Antes de abrir Continuidad de la respuesta. |
| Atender fundamento y conservación exigibles (M28) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada]. Antes de Devolver conservación y límites. |
| Devolver conservación y límites (M29) | Después de Atender fundamento y conservación exigibles. Antes de Informar validación, fundamento y límites. |
| Informar validación, fundamento y límites (M30) | Después de Devolver conservación y límites. Final de este operando. Respuesta terminal alternativa a Solicitar validación de capacitación, sin continuación por operandos hermanos. |
| Atender motivo del impedimento de respuesta (M31) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [sin vigencia o autorización suficiente]. Antes de Devolver fundamento del impedimento de respuesta. |
| Devolver fundamento del impedimento de respuesta (M32) | Después de Atender motivo del impedimento de respuesta. Antes de Informar impedimento de respuesta. |
| Informar impedimento de respuesta (M33) | Después de Devolver fundamento del impedimento de respuesta. Final de este operando. Respuesta terminal alternativa a Solicitar validación de capacitación, sin continuación por operandos hermanos. |
| Atender motivo del impedimento de contexto (M34) | Al inicio de Dentro de Autorización de validación → [autorizada] → Contexto interpretable → [no interpretable]. Antes de Devolver fundamento del impedimento de contexto. |
| Devolver fundamento del impedimento de contexto (M35) | Después de Atender motivo del impedimento de contexto. Antes de Informar impedimento de contexto. |
| Informar impedimento de contexto (M36) | Después de Devolver fundamento del impedimento de contexto. Final de este operando. Respuesta terminal alternativa a Solicitar validación de capacitación, sin continuación por operandos hermanos. |
| Atender motivo del impedimento de autorización (M37) | Al inicio de Dentro de Autorización de validación → [no autorizada]. Antes de Devolver fundamento del impedimento de autorización. |
| Devolver fundamento del impedimento de autorización (M38) | Después de Atender motivo del impedimento de autorización. Antes de Informar impedimento de autorización. |
| Informar impedimento de autorización (M39) | Después de Devolver fundamento del impedimento de autorización. Final de este operando. Respuesta terminal alternativa a Solicitar validación de capacitación, sin continuación por operandos hermanos. |

## 6. Correspondencia de replies y recorridos

| Reply | Solicitud a la que responde | Extremos |
| --- | --- | --- |
| Aportar Instructor, actividad y alcance (M04) | Solicitar precisión de Instructor y actividad (M03) | Gestor → Coordinación de validación de capacitación |
| Devolver contexto y alcance de validación (M06) | Delimitar Instructor y contexto de actividad (M05) | Condiciones exigibles de la actividad → Coordinación de validación de capacitación |
| Devolver referencias de vigencia y límites (M08) | Determinar momentos exigibles de capacitación (M07) | Condiciones exigibles de la actividad → Coordinación de validación de capacitación |
| Devolver condiciones, alternativas y cobertura (M10) | Identificar condiciones y alternativas admitidas (M09) | Condiciones exigibles de la actividad → Coordinación de validación de capacitación |
| Devolver aplicabilidad y fundamento (M12) | Determinar aplicabilidad de la condición (M11) | Condiciones exigibles de la actividad → Coordinación de validación de capacitación |
| Devolver hechos y límites de acreditación (M14) | Consultar hechos y acreditaciones existentes (M13) | Hechos y acreditaciones del Instructor → Coordinación de validación de capacitación |
| Devolver comprobación y alcance de condición (M16) | Valorar cumplimiento contextual de la condición (M15) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Devolver límites de comprobación (M18) | Delimitar incertidumbre de la condición (M17) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Devolver no aplicabilidad fundamentada (M20) | Identificar condición no aplicable (M19) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Devolver límites de aplicabilidad (M22) | Delimitar aplicabilidad indeterminada (M21) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Confirmar fundamento de la condición (M24) | Relacionar condición, fundamento y límites (M23) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Devolver validación, fundamento y alcance (M26) | Interpretar condiciones y alternativas admitidas (M25) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Devolver conservación y límites (M29) | Atender fundamento y conservación exigibles (M28) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Informar validación, fundamento y límites (M30) | Solicitar validación de capacitación (M01) | Coordinación de validación de capacitación → Gestor |
| Devolver fundamento del impedimento de respuesta (M32) | Atender motivo del impedimento de respuesta (M31) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Informar impedimento de respuesta (M33) | Solicitar validación de capacitación (M01) | Coordinación de validación de capacitación → Gestor |
| Devolver fundamento del impedimento de contexto (M35) | Atender motivo del impedimento de contexto (M34) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Informar impedimento de contexto (M36) | Solicitar validación de capacitación (M01) | Coordinación de validación de capacitación → Gestor |
| Devolver fundamento del impedimento de autorización (M38) | Atender motivo del impedimento de autorización (M37) | Valoración de capacitación y fundamento → Coordinación de validación de capacitación |
| Informar impedimento de autorización (M39) | Solicitar validación de capacitación (M01) | Coordinación de validación de capacitación → Gestor |


| Fuente CU/DA | Colaboración de DS-021 |
| --- | --- |
| CU-094 §§4–7; DA-093 N02–N07 | Solicitud, autorización y precisión del Gestor; delimitar Instructor/contexto y devolver alcance |
| DA-093 N08–N09 | Determinar y devolver momentos exigibles; identificar condiciones/alternativas y devolver cobertura |
| DA-093 N10–N13 | Recorrer condiciones y devolver aplicabilidad/fundamento antes de consultar hechos |
| DA-093 N14–N20 | Consultar hechos/acreditaciones sólo en aplicable; valorar condición o delimitar incertidumbre; no aplicable/indeterminada con fundamento |
| DA-093 N21 → N10 | Relacionar condición, fundamento y límites y reply dentro del loop, después del alt, antes de repetir |
| DA-093 N22–N28 | Interpretar conjuntamente y devolver cumplimiento, incumplimiento decisivo o límites, fuera del loop |
| DA-093 N29–N34 | Revalidar; atender conservación y responder al Gestor. Resultado y límites de conservación son contenidos del mismo intercambio, sin alt artificial adicional |
| DA-093 N35–N37 | Atender motivo permitido y responder impedimento inicial, contextual o sobrevenido |

No conversión uno a uno de nodos en mensajes. La capacitación sustentada requiere condiciones comunes y vía íntegra admitida o conjunto necesario suficientemente comprobado. Un dato desfavorable sólo es decisivo según sus fuentes y alternativas; desconocimiento o acreditación pendiente no significan incumplimiento. Ningún intercambio aporta, renueva o reconoce evidencia: la consulta de resultados existentes mantiene frontera con CU-013/PRC-013. La validación tampoco ejecuta asignación CU-011/PRC-011.

## 7. Semántica, trazabilidad y activaciones

Los participantes internos son responsabilidades conceptuales; no clases, servicios, endpoints, tablas, capas o autoridades externas. Gestor reutiliza Actor canónico y conserva Documentation general. Instructor es sujeto de la comprobación y no se convierte en Actor/lifeline por aparecer en los datos. No se crean participantes por cada Documento, condición o alternativa.

Dos self-messages expresan comprobaciones internas relevantes: autorización inicial y revalidación antes de respuesta. Veinte replies responden a llamadas con extremos inversos; cuatro replies terminales alternativos responden a Solicitar validación de capacitación. Aportar Instructor, actividad y alcance responde a Solicitar precisión de Instructor y actividad, sin confirmar una asignación. Hechos interpretables sólo está en aplicable; ni no aplicable ni indeterminada consulta esos hechos.

Fundamento por condición se relaciona antes de repetir; no impone registro persistente. Valoración conjunta considera fuentes, momentos, combinaciones, alternativas y cobertura sin crear una acreditación. La conservación final sólo atiende obligaciones reales y sus límites no cambian capacitación material. Emitir respuesta no acredita recepción; consulta de Auditoria sólo Administrador del Sistema, independiente del histórico funcional. No se inventan equivalencias, exigencias profesionales, títulos o parámetros normativos.

Sin opt/par/break, concurrencia, creación/destrucción de lifelines o bloqueos confirmados. Activaciones automáticas de Visual Paradigm admitidas como presentación conceptual, sin número fijo o modificaciones imposibles exigidas. Anchura del marco no sustituye pertenencia: ambos eventos de cada mensaje deben estar en el operando declarado. Diferentes conclusiones y límites de conservación varían el contenido de la respuesta; no necesitan por sí mismos fragmentos adicionales.

Fuentes RF-INS-002/RN-INS-002–005, RN-REC-002, DOM-003 §§5.5–5.7 y las fuentes temporales/documentales/normativas de CU-094. Sin nuevas RF/RN/PRC o catálogo Tipo.

## 8. Construcción, comprobación y estado

**1.0 — Consolidado.** Primera consolidación de CU-094/DA-093/DS-021 y guías DA/DS (§26.388), tras fase 0.1 En revisión guardada (§26.387), contrastes materiales cerrados (§26.384/386) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado; futura vista CU independiente.

Guía específica (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-secuencia/DS-021-Implementacion-Visual-Paradigm.md`). Contrastar nombres/tipos, Documentation, replies, guardas, jerarquía, orden y ambos eventos por operando; no declarar materialización por existir esta fuente.

## 9. Cierre del contraste material

**Contraste material cerrado 2026-10-26 (§26.386):** inspeccionados visualmente **DS-021 — Validar la capacitación de un Instructor para una actividad.jpg** y estructuralmente **fav(2).xmi** de esta aportación. Conformes **cinco participantes, 39 mensajes —19 síncronos, incluidos dos self-messages, y 20 replies—, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Nombres, tipos de mensaje, extremos, Documentation del diagrama, participantes, mensajes, fragmentos y operandos, guardas, jerarquía, pertenencia de ambos eventos y orden vertical conformes. Replies con extremos inversos a sus solicitudes; cuatro respuestas terminales alternativas a la misma solicitud inicial. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

La imagen confirma precisión del Gestor, momentos exigibles y condiciones/alternativas antes del recorrido, aplicabilidad antes de consultar hechos y acreditaciones existentes y Hechos interpretables sólo dentro de [aplicable]. Relacionar condición, fundamento y límites y su reply están dentro del loop después del alt; valoración conjunta y revalidación están fuera. M30 — Informar validación, fundamento y límites es Reply Message hacia Gestor, como respuesta a M01. M33, M36 y M39 son las otras respuestas terminales alternativas. Conservación exigible y sus límites no alteran por sí solos la capacitación material. Activaciones automáticas aceptadas como presentación conceptual, sin número fijo o ajustes imposibles exigidos. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir una omisión editable; la del diagrama está comprobada.

CU-094, DA-093, DS-021 y sus guías mantienen **0.1 — En elaboración**. Ambos contrastes materiales cerrados: DA-093 §26.384 y DS-021 §26.386. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 / DS-000 §17 y global ARQ-000 §21.18 de la unidad, con fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambios de comportamiento o Documentation canónica ni modificación de los archivos aportados.

Evidencia: imagen libfile_9cc314f587dc8191942defa1f8d40091; XMI libfile_63848d3166988191a967f34482a46b4f, SHA-256 1a1c75735d825bc3ca5ca55263035648bb2d9659a16f0f03fd931a64a7e8f5a4. fav(2).xmi identifica esta aportación concreta, sin confundir exportaciones anteriores con igual nombre.

## 10. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | DS §§1–2: fuentes CU-094/DA-093, nivel conceptual y colaboración justificada. Condiciones/momentos, hechos existentes y valoración conjunta tienen responsabilidades comprensibles. |
| 7–9 | Conforme | Gestor reutilizado; Instructor, Documento o condición no se convierten automáticamente en lifelines. Cuatro responsabilidades internas no implican clases, servicios o autoridades externas. |
| 10–12 | Conforme | 39 mensajes de intención conceptual. Self-messages de autorización inicial y revalidación temporalmente significativos. Veinte replies responden a solicitudes identificadas, con extremos inversos; cuatro terminales alternativos a M01. |
| 13–16 | Conforme | Orden, cinco alt/un loop y doce guardas coherentes: momentos antes de condiciones, aplicabilidad antes de hechos, fundamento por iteración y síntesis fuera del loop. |
| 17 | No aplicable | Sin operandos funcionalmente vacíos; ningún intercambio añadido para rellenarlos. |
| 18–21 | Conforme | Ambos eventos de cada mensaje pertenecen al operando declarado; jerarquía XMI conforme. Repetición de motivos/replies en ramas excluyentes intencionada; límites de hechos y conservación distintos de incumplimiento material. |
| 22–24 | Conforme | Nivel conceptual uniforme, trazabilidad y correspondencia CU/DA sin convertir cada Action o clasificación de resultado en mensaje/alt adicional. |
| 25–28 | Conforme | Cierre material §26.386; Actor canónico sin duplicación conceptual o dependencia tecnológica. Responsabilidades conceptuales de esta interacción sin identidad técnica impuesta. |
| 29–31 | Conforme | Aporta colaboración temporal; guía lineal con datos y Documentation locales de participantes, fragmentos, operandos y 39 mensajes. |
| 32–34 | Conforme | Ubicación completa y posición relativa explícitas en cada mensaje/reply, incluido nivel principal. Ausencia de ubicación no se usa como convención. |
| 35–38 | Conforme | Mapa completo antes de construir marcos, sangría por padre/operando y nombres humanos. Fragmentos anidados con camino completo y posición; códigos sólo auxiliares. |
| 39–40 | Conforme | Datos operativos y Documentation junto a cada paso; cinco comprobaciones amplias tras mensajes 10/24/27/33/39. Activaciones automáticas aceptadas sin cantidad impuesta. |
| 41–45 | Conforme | XMI verifica jerarquía y pertenencia de ambos eventos; revisión visual complementaria. Nombres, extremos, Documentation, 39 mensajes, seis fragmentos y doce operandos trazables; índice actualizado. |

**Balance:** 44 conformes y uno no aplicable de 45.

**Fuentes y alcance:** RF-INS-002, RN-INS-002/003/004/005 y DOM-003 §§5.5–5.7 contrastados en sus textos vigentes; RN-REC-002 conserva naturaleza/función de Instructor como posible Recurso. CU-011, flujo principal pasos 12/16, y PRC-011 mantienen comprobación especializada y revalidación antes de asignar; CU-013/PRC-013 conserva aportación/acreditación nueva. RN-SEG-001 y RN-AUD-001/002/003 preservan autorización y trazabilidad, sin consulta de Auditoria por Gestor. Precedentes e históricos contrastados en §26.382/383: DA-010/012/019 y DS-010/016; DS-020 sólo como precedente operativo de guía/replies, sin importar sus reglas de disponibilidad. Contraste acotado, sin nueva revisión material de modelos anteriores. CU-091/092/093 mantienen disponibilidad, compatibilidad y procedencia retributiva independientes. NOM-001 §14.4, NOM-002/004 y especialmente NOM-004 §§10.3–10.4 aplicables. Sin nueva normativa profesional externa, equivalencias, catálogos Tipo, RF/RN/PRC, clases o atributos. No se certifica legislación externa ni capacitación real de una persona concreta.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Validación contextual de capacitación sin conceder habilitación ni asignar. |
| Alcance | Conforme: Un Instructor, actividad, función, Empresa/ámbito y referencia temporal; alternativas según fuentes responsables. |
| Estructura | Conforme: Cabeceras completas, índices y fuentes/guías físicamente separadas conforme a NOM-004. |
| Coherencia interna | Conforme: Diez pasos, seis alternativas, cinco excepciones y resultados CU corresponden a DA/DS sin exigir igualdad de elementos. |
| Coherencia con otros documentos | Conforme: RF/RN/DOM conservan naturaleza profesional y fronteras de asignación/acreditación/participación. |
| Referencias | Conforme: Fuentes responsables y precedentes identificados, históricos sólo como apoyo; futura vista CU no declarada construida. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de los seis documentos comprobados; carpetas CU-03 y DA02 y rama DS existentes. Sin certificación universal de enlaces históricos/externos. |
| Dependencias | Conforme: No se exige capacitación positiva, documentación completa o asignación previa; autorización/interpretabilidad se comprueban y carencias conservan límites. |
| Terminología | Conforme: Instructor, capacitación, función, condición, alternativa y acreditación con significado estable; por defecto distinto de exigencia obligatoria. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; vista CU temática y primera consolidación pendientes independientes. |
| Ejemplos y escenarios | Conforme: Vía alternativa válida con otra limitada, condición común incumplida, documento caducado no decisivo, cero condiciones, tiempo desconocido, acceso parcial y conservación limitada revisados. |
| Estado | Conforme: CU/DA/DS y guías DA/DS 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y futura vista pendiente. |
| Versión | Conforme: 0.1 anterior a primera 1.0, sin Consolidado anticipado. |
| Fecha de revisión | Conforme: 2026-10-26; fechas de creación preservadas. |
| Trazabilidad relevante | Conforme: Selección §26.382, desarrollo §26.383/385, cierres materiales §26.384/386 y revisión §26.387 relacionados. |
| Normas aplicables | Conforme: 48 criterios CU, 43 DA y 45 DS cubiertos por aplicabilidad; 20 comprobaciones CU §19 y guía autocontenida verificadas. |
| Estructura activa del repositorio | Conforme: Fuentes e implementaciones por tipo y grupo, índices coordinados; sin nuevos paquetes estructurales o implementación. |


**Revisión formal y global 2026-10-26 (§26.387):** CU-094: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-093: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. DS-021: **45 criterios, 44 conformes y uno no aplicable (17)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos del alcance.

CU-094, DA-093, DS-021 y guías DA/DS pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Contrastes materiales cerrados DA §26.384 y DS §26.386. Sin cambios de nombres, Documentation canónica, guardas, tipos o conexiones y sin nueva exportación requerida. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-26 (§26.388):** CU-094, DA-093, DS-021 y guías DA/DS alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.387), contrastes materiales cerrados DA §26.384 / DS §26.386 y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). DS: 45 criterios, 44 conformes y uno no aplicable (17). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

La validación se limita a Instructor, actividad, función, Empresa/ámbito y referencia temporal interpretables. Condiciones, combinaciones, alternativas admitidas y momentos exigibles proceden de fuentes responsables. Aplicabilidad antes de consultar hechos/acreditaciones existentes, fundamento por condición antes de repetir y valoración conjunta fuera del bucle. Cumplimiento sustentado exige condiciones comunes y vía íntegra admitida o conjunto necesario suficientemente comprobado; una vía válida no se descarta automáticamente por lagunas de otra no utilizada. Incumplimiento sólo cuando resulta decisivo según fuentes y alternativas. Sin conclusión material suficientemente fundada se conserva validación limitada; cero condiciones o un expediente vacío no acreditan capacidad ni su ausencia.

DA conserva **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**, incluida Documentation exacta de Fin comprobada en XMI. DS conserva **cinco participantes, 39 mensajes —19 síncronos, incluidos dos self-messages, y 20 replies—, seis fragmentos —cinco alt y un loop— y doce operandos/guardas**. Ambos eventos de mensajes y fragmentos anidados mantienen pertenencia y orden conformes; cuatro replies terminales alternativos responden a M01. Activaciones automáticas admitidas sin número fijo. Sin cambios adicionales de nombres, tipos, Documentation, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. La consolidación no concede habilitaciones, acredita evidencia nueva, asigna Instructor ni cierra su gestión profesional integral.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-INS-002, RN-INS-002/003/004/005 y DOM-003 §§5.5–5.7 mantienen capacitación contextual y vigencia en los momentos exigibles. RN-REC-002 conserva naturaleza del Instructor; condición profesional distinta de Actor, Rol, Permiso o capacidad universal. CU-011/PRC-011 mantienen comprobación especializada y revalidación antes de asignar; CU-013/PRC-013 conserva acreditación nueva. Disponibilidad CU-091, compatibilidad CU-092, participación y retribución CU-093 siguen independientes. Contraste histórico y de diagramas anteriores de §26.382/383 acotado, sin nueva revisión integral ni importación automática de modelos.

Comprobados escenarios de autorización inicial/final insuficiente, sujeto/actividad/tiempo esenciales no interpretables, aplicabilidad desconocida, condición no aplicable, hechos insuficientes/incoherentes, acceso parcial, vigencia distinta de Fecha de consulta, alternativas válidas con otras limitadas, condición común necesaria incumplida, documento caducado aislado no decisivo, cobertura desconocida, conjunto vacío y conservación parcial/fallida/indeterminada. No se inventan composiciones acumulativas, equivalencias, exigencias profesionales o reglas legales externas. Revalidación antes de respuesta; conservación sólo exigible y distinta del resultado material. Emisión no acredita recepción y consulta de Auditoria sólo por Administrador del Sistema, independiente del histórico funcional. Primera 1.0 conforme a NOM-001 §14.4; guías conforme a NOM-004 §§10.3–10.4, sin modificación del modelo material.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
