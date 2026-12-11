# DS-016 — Determinar la situación académica de un AlumnoActa

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-016 — Determinar la situación académica de un AlumnoActa.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-016 — Determinar la situación académica de un AlumnoActa |
| **Identificador** | `DS-016` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-01 |
| **Última revisión** | 2026-10-01 |
| **Descripción** | Ordena aplicabilidad, consulta de hechos, síntesis conjunta y fundamento reconstruible. |
| **Documentos relacionados** | `CU-020` · `DA-019` · `DS-000` · `PRC-007` · `NOM-004` |
| **Dependencias** | `CU-020` · `PRC-007` · `DS-000` |
| **Palabras clave** | situación académica, AlumnoActa, aplicabilidad, evidencias, síntesis, trazabilidad |

---

## Índice

- [1. Propósito, nivel y participantes](#1-propósito-nivel-y-participantes)
- [2. Organización anidada de fragmentos](#2-organización-anidada-de-fragmentos)
- [3. Mensajes y respuestas](#3-mensajes-y-respuestas)
- [4. Resultados, fronteras y revisión](#4-resultados-fronteras-y-revisión)
- [5. Revisión documental formal](#5-revisión-documental-formal)

---

## 1. Propósito, nivel y participantes

**Nivel:** conceptual o de análisis. Fuente principal: CU-020; fuentes directas PRC-007 §§2/5/8–10, RF-ALU-006, RN-ALU-012, RN-NOR-005/008 y DOM-003 §§4.2/4.3 y §§8.19–8.22. DS-000 y NOM-002 gobiernan la interacción; NOM-004 su materialización.

El DS aporta la dependencia temporal entre determinar aplicabilidad, consultar hechos solo cuando corresponde, reunir fundamentos de todas las condiciones y obtener una síntesis conjunta antes de comunicarla. El DA mantiene las decisiones del recorrido; no existe correspondencia obligatoria entre sus nodos y estos mensajes.

**Documentation exacta del diagrama:** Representa la colaboración temporal para determinar la situación académica individual, comprobando primero la aplicabilidad de cada condición y después sus hechos cuando corresponde, y obteniendo una síntesis conjunta con fundamentos reconstruibles antes de responder al Gestor.

| Orden | Participante | Tipo | Documentation contextual exacta |
| --- | --- | --- | --- |
| 1 | Gestor | Actor reutilizado | Solicita y recibe la determinación académica individual dentro de su ámbito de autorización efectiva. |
| 2 | Gestión de determinación académica | Lifeline conceptual | Coordina autorización, comprobación por condición, síntesis conjunta y comunicación de la determinación sin modificar los hechos académicos de origen. |
| 3 | Contexto y condiciones académicas | Lifeline conceptual | Proporciona el contexto individual y las condiciones potenciales y determina su aplicabilidad temporal, normativa y contextual sin hacerlas exigibles automáticamente. |
| 4 | Hechos y evidencias académicas | Lifeline conceptual | Proporciona los hechos académicos y sus evidencias, procedencia y límites de validez para comprobar una condición aplicable sin crear ni alterar antecedentes. |
| 5 | Síntesis académica y trazabilidad | Lifeline conceptual | Interpreta conjuntamente las comprobaciones y sus límites, determina la síntesis y su carácter final o no final y conserva o permite reconstruir sus fundamentos e histórico cuando corresponda. |

Gestor conserva su definición general compartida; su descripción contextual solo corresponde a esta interacción. Las otras líneas de vida son responsabilidades conceptuales del Sistema, justificadas por las colaboraciones anteriores; no comprometen clases, servicios, capas técnicas ni una entidad de situación académica. La coordinación comprueba autorización sin introducir un servicio técnico. La recuperación inicial se limita al contexto necesario para interpretar la actuación y no sustituye la autorización exigida para la comprobación posterior.

## 2. Organización anidada de fragmentos

- Nivel principal: solicitar determinación académica; obtener contexto académico; devolver contexto académico; comprobar autorización efectiva; **Autorización**.
- **Autorización** (`alt`):
  - `[autorizado]`: identificar condiciones potenciales; devolver condiciones potenciales; **Contexto interpretable**.
    - **Contexto interpretable** (`alt`):
      - `[interpretable]`: **Comprobación por condición**; después, obtener síntesis académica; devolver síntesis y alcance; conservar fundamentos e histórico; confirmar fundamento reconstruible; devolver determinación académica.
        - **Comprobación por condición** (`loop`), `[quedan condiciones por comprobar]`: determinar aplicabilidad; devolver aplicabilidad; **Aplicabilidad de la condición**; después, relacionar condición y fundamento y repetir.
          - **Aplicabilidad de la condición** (`alt`):
            - `[aplicable]`: obtener hechos y evidencias; devolver hechos y evidencias; **Fiabilidad de hechos**.
              - **Fiabilidad de hechos** (`alt`):
                - `[fiables]`: determinar cumplimiento de la condición.
                - `[insuficientes o incoherentes]`: identificar limitaciones de cumplimiento.
            - `[no aplicable]`: identificar condición no aplicable.
            - `[indeterminada]`: identificar aplicabilidad indeterminada.
      - `[no interpretable]`: devolver impedimento de contexto.
  - `[sin autorización]`: devolver impedimento de autorización.

```mermaid
flowchart TD
    A["Autorización: alt"] --> B["autorizado: Contexto interpretable"]
    A --> X["sin autorización: impedimento"]
    B --> C["interpretable: Comprobación por condición, loop"]
    B --> Y["no interpretable: impedimento"]
    C --> D["Aplicabilidad de la condición: alt"]
    D --> E["aplicable: Fiabilidad de hechos, alt"]
    D --> F["no aplicable o indeterminada: identificar causa"]
    E --> G["fiables: determinar cumplimiento"]
    E --> H["insuficientes o incoherentes: identificar límites"]
```

| Fragmento | Operador | Padre y operando | Posición | Documentation exacta |
| --- | --- | --- | --- | --- |
| Autorización | alt | nivel principal, fuera de cualquier Combined Fragment | después de comprobar autorización efectiva | Separa la actuación autorizada de la denegación de acceso sin interpretar esta última como incumplimiento académico. |
| Contexto interpretable | alt | Autorización → [autorizado] | después de devolver condiciones potenciales | Distingue el contexto suficiente para iniciar la comprobación del impedimento que no permite interpretar la participación y sus fuentes. |
| Comprobación por condición | loop | Autorización → [autorizado] → Contexto interpretable → [interpretable] | antes de obtener síntesis académica | Repite la comprobación para cada condición potencial pendiente de considerar, conservando su fundamento antes de continuar con la siguiente. |
| Aplicabilidad de la condición | alt | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | después de devolver aplicabilidad; antes de relacionar condición y fundamento | Distingue condición aplicable, no aplicable y aplicabilidad indeterminada; solo la rama aplicable consulta los hechos necesarios para comprobar su cumplimiento. |
| Fiabilidad de hechos | alt | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] | después de devolver hechos y evidencias | Distingue los hechos que permiten evaluar la condición de la información insuficiente o incoherente, sin confundir desconocimiento con incumplimiento. |

| Fragmento | Guarda | Documentation exacta del operando |
| --- | --- | --- |
| Autorización | [autorizado] | Permite identificar condiciones y continuar la comprobación individual dentro de la autorización efectiva. |
| Autorización | [sin autorización] | Devuelve el impedimento de acceso sin producir una conclusión académica. |
| Contexto interpretable | [interpretable] | Comprueba las condiciones consideradas y obtiene la síntesis justificable. |
| Contexto interpretable | [no interpretable] | Devuelve el impedimento contextual sin atribuir satisfacción ni incumplimiento. |
| Comprobación por condición | [quedan condiciones por comprobar] | Considera una condición en cada iteración y conserva su comprobación y fundamento antes de repetir. |
| Aplicabilidad de la condición | [aplicable] | Consulta hechos y evidencias pertinentes y comprueba si permiten evaluar el cumplimiento. |
| Aplicabilidad de la condición | [no aplicable] | Identifica la condición que no es exigible sin tratarla como incumplida. |
| Aplicabilidad de la condición | [indeterminada] | Conserva la imposibilidad de establecer aplicabilidad sin inventar una conclusión. |
| Fiabilidad de hechos | [fiables] | Determina satisfacción, pendiente o no satisfacción conforme a hechos válidos y reglas aplicables. |
| Fiabilidad de hechos | [insuficientes o incoherentes] | Identifica las limitaciones que impiden comprobar cumplimiento sin alterar antecedentes. |

La repetición comprende una condición por iteración y termina antes de la síntesis. «Relacionar condición y fundamento» queda dentro del loop, después del alt de aplicabilidad y fuera de sus operandos. La síntesis y su trazabilidad quedan fuera del loop, dentro del contexto interpretable. No se introduce un alt para cada clase de síntesis: la misma colaboración devuelve un contenido diferente sin cambiar sus participantes ni su orden.

## 3. Mensajes y respuestas

Orden vertical de ocurrencias; los códigos son auxiliares y no se copian a nombres o Documentation UML. Cada alternativa terminal responde a la misma solicitud inicial y nunca se ejecuta junto con otra respuesta terminal.

| Paso | Tipo | Origen → destino | Nombre visible | Ubicación | Documentation exacta |
| --- | --- | --- | --- | --- | --- |
| M01 | Message | Gestor → Gestión de determinación académica | solicitar determinación académica | nivel principal, fuera de cualquier Combined Fragment | Solicita determinar la situación académica de una participación individual de Alumno en un Acta. |
| M02 | Message | Gestión de determinación académica → Contexto y condiciones académicas | obtener contexto académico | nivel principal, fuera de cualquier Combined Fragment | Solicita recuperar la participación individual, el Acta, el Titulo y la información mínima necesaria para interpretar el contexto de la actuación; no inicia la comprobación académica protegida. |
| M03 | Reply Message | Contexto y condiciones académicas → Gestión de determinación académica | devolver contexto académico | nivel principal, fuera de cualquier Combined Fragment | Devuelve el contexto recuperado y sus límites de identificación e interpretación. |
| M04 | Self Message | Gestión de determinación académica → Gestión de determinación académica | comprobar autorización efectiva | nivel principal, fuera de cualquier Combined Fragment | Comprueba si el Gestor está autorizado para determinar la situación académica de la participación en este contexto. |
| M05 | Message | Gestión de determinación académica → Contexto y condiciones académicas | identificar condiciones potenciales | Autorización → [autorizado] | Solicita identificar el conjunto de condiciones potencialmente relevantes y sus fuentes dentro del contexto académico e histórico. |
| M06 | Reply Message | Contexto y condiciones académicas → Gestión de determinación académica | devolver condiciones potenciales | Autorización → [autorizado] | Devuelve las condiciones potenciales y si las fuentes y el contexto permiten iniciar una comprobación válida, sin declarar aplicables todas las condiciones. |
| M07 | Message | Gestión de determinación académica → Contexto y condiciones académicas | determinar aplicabilidad | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Solicita determinar la aplicabilidad de la condición considerada mediante reglas, Fechas, vigencia, ámbito y excepciones pertinentes. |
| M08 | Reply Message | Contexto y condiciones académicas → Gestión de determinación académica | devolver aplicabilidad | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Devuelve si la condición es aplicable, no aplicable o indeterminada y el fundamento temporal y normativo correspondiente. |
| M09 | Message | Gestión de determinación académica → Hechos y evidencias académicas | obtener hechos y evidencias | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] | Solicita los hechos válidos y evidencias pertinentes para comprobar la condición aplicable, incluidos Resultados, realizaciones, reconocimientos o acreditaciones cuando correspondan. |
| M10 | Reply Message | Hechos y evidencias académicas → Gestión de determinación académica | devolver hechos y evidencias | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] | Devuelve los hechos y su procedencia, validez, correspondencia y coherencia temporal, o las limitaciones que impiden una comprobación fiable. |
| M11 | Self Message | Gestión de determinación académica → Gestión de determinación académica | determinar cumplimiento de la condición | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Fiabilidad de hechos → [fiables] | Determina satisfacción, pendiente o no satisfacción cuando corresponda conforme a los hechos válidos y las reglas de la condición aplicable. |
| M12 | Self Message | Gestión de determinación académica → Gestión de determinación académica | identificar limitaciones de cumplimiento | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [aplicable] → Fiabilidad de hechos → [insuficientes o incoherentes] | Identifica la información que impide comprobar cumplimiento sin atribuir satisfacción o incumplimiento ficticios. |
| M13 | Self Message | Gestión de determinación académica → Gestión de determinación académica | identificar condición no aplicable | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [no aplicable] | Identifica que la condición no es exigible en este contexto sin tratarla como incumplida ni favorecer artificialmente la síntesis. |
| M14 | Self Message | Gestión de determinación académica → Gestión de determinación académica | identificar aplicabilidad indeterminada | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] → Aplicabilidad de la condición → [indeterminada] | Identifica por qué no puede determinarse la aplicabilidad de la condición con la información disponible. |
| M15 | Self Message | Gestión de determinación académica → Gestión de determinación académica | relacionar condición y fundamento | Autorización → [autorizado] → Contexto interpretable → [interpretable] → Comprobación por condición → [quedan condiciones por comprobar] | Relaciona la comprobación individual con sus hechos, reglas y limitaciones, manteniendo el fundamento antes de continuar con la siguiente condición. |
| M16 | Message | Gestión de determinación académica → Síntesis académica y trazabilidad | obtener síntesis académica | Autorización → [autorizado] → Contexto interpretable → [interpretable] | Solicita comprobar la coherencia del conjunto de comprobaciones y obtener la síntesis justificable con su contexto y limitaciones; cuando es fiable, solicita determinar si corresponde carácter final o en curso. |
| M17 | Reply Message | Síntesis académica y trazabilidad → Gestión de determinación académica | devolver síntesis y alcance | Autorización → [autorizado] → Contexto interpretable → [interpretable] | Devuelve una síntesis fiable final o en curso, o una síntesis parcial con limitaciones cuando no puede concluirse globalmente; carácter final no implica resultado favorable ni obtención del Titulo. |
| M18 | Message | Gestión de determinación académica → Síntesis académica y trazabilidad | conservar fundamentos e histórico | Autorización → [autorizado] → Contexto interpretable → [interpretable] | Solicita conservar o permitir reconstruir las condiciones, hechos, Fechas, contexto normativo, fundamento y limitaciones de la determinación y preservar interpretaciones históricas cuando corresponda. |
| M19 | Reply Message | Síntesis académica y trazabilidad → Gestión de determinación académica | confirmar fundamento reconstruible | Autorización → [autorizado] → Contexto interpretable → [interpretable] | Confirma la disponibilidad del fundamento y contexto necesarios para reconstruir la determinación sin alterar los hechos de origen. |
| M20 | Reply Message | Gestión de determinación académica → Gestor | devolver determinación académica | Autorización → [autorizado] → Contexto interpretable → [interpretable] | Responde a la solicitud del Gestor con la determinación disponible, su carácter final o no final y sus condiciones y limitaciones; no cierra el Acta ni otorga el Titulo. |
| M21 | Reply Message | Gestión de determinación académica → Gestor | devolver impedimento de contexto | Autorización → [autorizado] → Contexto interpretable → [no interpretable] | Responde a la solicitud del Gestor indicando el impedimento contextual que no permite iniciar una determinación válida, sin emitir una conclusión académica. |
| M22 | Reply Message | Gestión de determinación académica → Gestor | devolver impedimento de autorización | Autorización → [sin autorización] | Responde a la solicitud del Gestor comunicando la falta de autorización efectiva sin atribuir invalidez académica ni modificar antecedentes. |

**Correspondencia de replies:**

- «devolver contexto académico» responde directamente a «obtener contexto académico».
- «devolver condiciones potenciales» responde directamente a «identificar condiciones potenciales».
- «devolver aplicabilidad» responde directamente a «determinar aplicabilidad».
- «devolver hechos y evidencias» responde directamente a «obtener hechos y evidencias».
- «devolver síntesis y alcance» responde directamente a «obtener síntesis académica».
- «confirmar fundamento reconstruible» responde directamente a «conservar fundamentos e histórico».
- «devolver determinación académica» responde directamente a «solicitar determinación académica».
- «devolver impedimento de contexto» responde directamente a «solicitar determinación académica».
- «devolver impedimento de autorización» responde directamente a «solicitar determinación académica».

Los seis self-messages representan la comprobación interna de autorización, las conclusiones alternativas por condición y la reunión del fundamento antes de la siguiente iteración. No son mensajes para rellenar operandos. Los mensajes no aplicable e indeterminada no consultan hechos académicos. No se supone satisfecho el conjunto cuando el loop tenga cero iteraciones: la síntesis exige contexto interpretable y coherencia global.

## 4. Resultados, fronteras y revisión

No se crean hechos, Resultados, reconocimientos ni acreditaciones; no se cierra el Acta ni se expide el Titulo. La economía permanece separada salvo dependencia explícita. El fundamento funcional e histórico no se reduce a Auditoria técnica ni fija almacenamiento físico.

**Contraste material cerrado:** la imagen y fav(3).xmi confirmaron cinco participantes, 22 mensajes, nueve ReplyAction, seis self-messages, extremos, Documentation de mensajes, lifelines conceptuales, fragmentos y diez operandos con guardas. Gestor conserva su descripción general compartida. Relacionar condición y fundamento queda dentro del loop y fuera del alt de aplicabilidad; síntesis y trazabilidad quedan fuera del loop. La Documentation del diagrama coincide. fav(5).xmi confirma los cinco nombres funcionales corregidos y conserva el resto de la interacción.

**Estado: 1.0 — Consolidado.** Contraste material y revisión documental formal cerrados el 2026-10-01. El ajuste de convergencia de DA-019 conserva el mismo comportamiento y no exige modificar esta interacción.

## 5. Revisión documental formal

Evaluados los 45 criterios de DS-000 §17 según aplicabilidad con CU-020, PRC-007 §§2/5/8–10, RF-ALU-006, RN-ALU-012, RN-NOR-005/008, DOM-003, NOM-001, NOM-002, NOM-004 y ARQ-000.

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–9 | Colaboración adicional justificada; nivel conceptual declarado. Gestor reutilizado; responsabilidades internas justificadas por contexto, condiciones, hechos y síntesis, sin comprometer clases o servicios técnicos. |
| 10–13 | Intención y orden temporal claros. Seis self-messages relevantes; nueve replies son respuestas directas a solicitudes previas con extremos inversos. Las tres respuestas terminales son alternativas de una misma solicitud. |
| 14–20 | Cuatro alt y un loop con guardas funcionales; pertenencia real de fragmentos y mensajes confirmada en XMI. Limitaciones por condición no se confunden con impedimentos de inicio. No hay operandos de relleno. |
| 21–29 | Síntesis diferenciada de su fundamento y comunicación. Final no implica favorable; no se inventan hechos. El nivel conceptual evita persistencia y tecnologías. Correspondencia funcional con CU y DA sin transformación uno a uno. |
| 30–39 | Guía autocontenida y lineal con mapa previo completo, nombres humanos, tipo, extremos, ubicación, posición y Documentation. Cada fragmento identifica padre y operando; corregidos los títulos operativos que inducían el prefijo Crear. |
| 40–43 | Checkpoints por bloques significativos; imagen y XMI complementarios. El contraste final de nombres en fav(5).xmi conserva mensajes, respuestas, guardas y jerarquía. |
| 44–45 | Identificador estable y fuente canónica localizable; índice actualizado a Consolidado 1.0. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
