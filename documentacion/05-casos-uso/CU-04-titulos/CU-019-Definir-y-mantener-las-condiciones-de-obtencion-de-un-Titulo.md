# CU-019 — Definir y mantener las condiciones de obtención de un Titulo

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-019 — Definir y mantener las condiciones de obtención de un Titulo |
| **Identificador** | `CU-019` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-30 |
| **Última revisión** | 2026-09-30 |
| **Descripción** | Define condiciones generales y su evolución temporal conservando contextos históricos. |
| **Documentos relacionados** | `CU-000` · `PRC-001` · `DA-018` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `PRC-001` · `RF-TIT-001/002/003` · `RN-TIT-001/002/003/004` |
| **Palabras clave** | Titulo, condiciones generales, Normativa, vigencia, ámbito, histórico |

---

## Índice

- [1. Objetivo e identificación](#1-objetivo-e-identificación)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas](#5-alternativas)
- [6. Excepciones](#6-excepciones)
- [7. Postcondiciones](#7-postcondiciones)
- [8. Fuentes y selección del objetivo](#8-fuentes-y-selección-del-objetivo)
- [9. Correspondencia UML y diagramas](#9-correspondencia-uml-y-diagramas)
- [10. Aceptación, revisión y estado](#10-aceptación-revisión-y-estado)

---

## 1. Objetivo e identificación

Establecer o revisar un conjunto interpretable y trazable de condiciones generales de obtención de un Titulo. Se documenta un único objetivo con recorridos de definición inicial y evolución, porque ambos entregan el mismo resultado general y utilizan la misma responsabilidad funcional. No se fragmenta el objetivo en un caso por categoría de requisito.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-04-titulos |
| Actor principal | Gestor, con responsabilidad y autorización efectiva para definir o revisar las condiciones |
| Actor secundario | Ninguno confirmado; Normativa es fuente, no participante externo |
| Resultado | Conjunto general conservado con aplicación e histórico interpretables, o impedimento comunicado |

PRC-001 no fija un actor único. La selección de Gestor se fundamenta en el criterio operativo vigente de CU-000 §9.5 bis para gestión y definición funcional; no concede permisos universales ni convierte esta actuación en administración del Sistema.

## 2. Alcance y fronteras

Incluye identificar el Titulo, determinar fuentes y aplicación, definir requisitos y prerrequisitos, formación, prácticas exigidas, Examen y su estructura cuando corresponda, y condiciones médicas, documentales, administrativas, económicas u otras justificadas. Incluye comprobar coherencia, mínimos, variación permitida y conservación temporal antes de confirmar y conservar el conjunto.

La definición del prerrequisito incluye el momento funcional en que deba encontrarse satisfecho; no acredita su cumplimiento. La práctica exigida se distingue de su realización. Los módulos o materias solo se definen cuando el Examen y su detalle resulten exigibles. Una categoría no aplicable no genera un requisito artificial.

Quedan fuera el alta técnica del Titulo, modificar la Normativa como autoridad externa, asignar permisos, crear o preparar un Acta, adaptar sus condiciones concretas, matricular alumnos, acreditar o reconocer cumplimiento individual, registrar prácticas realizadas, convocatorias o Resultados, determinar situación académica y otorgar el Titulo. Tampoco se fija aquí una estrategia de almacenamiento, versionado físico o recalculo masivo.

La revisión puede cambiar una obligación cuando una nueva fuente aplicable lo justifique; no permite rebajar un mínimo que siga siendo obligatorio. La aplicación a contextos posteriores se determina por vigencia y ámbito, sin modificar automáticamente condiciones históricas ya fijadas para Actas anteriores.

## 3. Disparador y precondiciones

**Disparador:** se necesita definir por primera vez, completar o revisar las condiciones generales de un Titulo por una fuente funcional o normativa aplicable.

**Precondiciones:** existe un Titulo identificable y el Gestor dispone de identidad y contexto verificables. Si se trata de revisión, existen condiciones anteriores recuperables. La autorización efectiva, suficiencia de fuentes, adecuación de la modalidad, vigencia, ámbito y validez del conjunto se comprueban en el recorrido.

## 4. Flujo principal

1. El Gestor identifica el Titulo y solicita definir o revisar sus condiciones generales.
2. El Sistema recupera el Titulo y el contexto y comprueba la autorización efectiva.
3. El Gestor aporta las fuentes y el alcance temporal y funcional de aplicación, indicando qué necesita establecer o cambiar.
4. El Sistema comprueba suficiencia de fuentes y contexto y prepara la definición inicial o recupera el conjunto anterior para su revisión.
5. El Gestor define las condiciones realmente aplicables y su contenido interpretable: requisitos, prerrequisitos y momento de exigencia, formación, prácticas y demás categorías justificadas.
6. Si se exige Examen, el Gestor define sus condiciones generales y el detalle de módulos o materias necesario. Si no se exige, el conjunto no incorpora una exigencia artificial de Examen.
7. El Sistema comprueba coherencia del conjunto, vigencia y ámbito, obligaciones y mínimos aplicables y variación permitida; verifica además la preservación de los contextos históricos.
8. El Sistema presenta el conjunto y su aplicación comprobados; el Gestor confirma.
9. El Sistema conserva condiciones, fuentes, vigencia, ámbito y evolución necesaria sin modificar automáticamente condiciones históricas ni hechos anteriores.
10. El Sistema comunica el conjunto conservado y su aplicación, sin afirmar cumplimiento individual ni obtención del Titulo.

## 5. Alternativas

| ID | Condición y recorrido |
| --- | --- |
| A1 | Primera definición: se prepara el contexto inicial sin inventar condiciones anteriores. |
| A2 | Revisión: se recuperan condiciones anteriores y se conserva qué cambia, por qué, desde cuándo y en qué ámbito. |
| A3 | No hay prerrequisito, práctica o una categoría determinada: no se genera una exigencia artificial. |
| A4 | El Titulo no exige Examen: se conserva un conjunto sin esa exigencia; no se eliminan antecedentes históricos de examen. |
| A5 | Examen exigido sin necesidad de detalle modular o por materia: no se impone esa estructura. |
| A6 | Cambia una fuente: la evolución respeta su nueva aplicación y preserva contextos anteriores; no se interpreta como autorización para eludir obligaciones todavía exigibles. |

## 6. Excepciones

| ID | Motivo y efecto |
| --- | --- |
| E1 | Falta autorización efectiva: no se conserva la definición o revisión protegida. |
| E2 | Fuentes insuficientes, vigencia o ámbito necesarios indeterminados, o modalidad incompatible con el contexto: se comunica el impedimento sin aplicar una condición injustificada. |
| E3 | Condiciones insuficientes o contradictorias, pertenencia incorrecta o reducción de obligación mínima vigente: no se conserva el conjunto como válido. |
| E4 | La evolución no permite preservar la interpretación de condiciones o hechos anteriores: se comunica el impedimento y no se aplica una sustitución retroactiva automática. |

## 7. Postcondiciones

En éxito existe un conjunto general asociado al Titulo con contenido, fuentes, aplicación y evolución interpretables. Las Actas determinan posteriormente sus condiciones concretas desde sus fuentes responsables. No se crea cumplimiento individual ni se da por obtenido el Titulo.

En impedimento se conservan las condiciones anteriores y los contextos históricos válidos. El histórico funcional permanece independiente de Auditoria técnica.

## 8. Fuentes y selección del objetivo

| Fuente | Aplicación |
| --- | --- |
| PRC-001 §§2–10 | Objetivo general, definición inicial y revisión, categorías, decisiones, coherencia y evolución |
| RF-TIT-001/002/003 | Condiciones generales, prerrequisitos y evolución por vigencia y ámbito |
| RN-TIT-001/002/003/004 | Independencia respecto de Actas, categorías, prerrequisitos y preservación histórica |
| RN-NOR-001/002/003/004/006/008 | Fuente normativa, aplicación, referencias, no retroactividad, mínimos y momento de exigencia |
| DOM-003 §§6.1/6.2/6.9 y §§8.16–8.18 | Condiciones del Titulo, prerrequisitos, práctica exigida y estructura de Examen |
| RN-AUD-001/002/008 | Histórico interpretable independiente de la auditoría |
| CU-000 §9.5 bis | Gestor como actor funcional de gestión con autorización comprobada |
| CU-009/013/015/017/018 | Fronteras con Acta, acreditación, reconocimiento y hechos evaluativos |

El inventario §16.5 identificaba este objetivo sin cobertura propia. Se selecciona por madurez de PRC-001, RF y RN y porque reduce incertidumbre sobre las condiciones que consumen la preparación de Actas y la determinación académica. PRC-007 y PRC-017 siguen candidatos distintos; no se selecciona por numeración de procesos ni se presume cierre del área de Examen.

## 9. Correspondencia UML y diagramas

**Use Case:** `Definir y mantener las condiciones de obtención de un Titulo`.

**Documentation exacta:** Permite al Gestor autorizado definir o revisar las condiciones generales de obtención de un Titulo, justificando los requisitos aplicables, su vigencia y ámbito y conservando su evolución sin modificar automáticamente condiciones históricas de Actas ni hechos académicos anteriores.

**Actor:** reutilizar `Gestor` y su Documentation general de CU-000 §9.5 bis.

**Association:** Gestor — Definir y mantener las condiciones de obtención de un Titulo. **Documentation exacta:** El Gestor aporta las fuentes y las condiciones generales propuestas y confirma el conjunto comprobado dentro de su ámbito de autorización efectiva.

No se confirma include ni extend; las dependencias entre condiciones generales, Actas y cumplimiento individual no constituyen esas relaciones por sí mismas. Los elementos se materializarán en una futura vista temática útil, sin crear ahora un UCD individual.

**DA-018** se justifica por definición inicial o revisión, fuentes, Examen exigible, validez y conservación histórica. **DS:** no confirmado por ahora; la interacción Gestor/Sistema y estas decisiones quedan explicadas por CU y DA. No se han identificado participantes internos o colaboración temporal adicional que aporten valor suficiente; no se reserva un identificador DS.

## 10. Aceptación, revisión y estado

1. Las condiciones son generales del Titulo y no condiciones de un Acta concreta.
2. Solo existen categorías, prerrequisitos, prácticas y Examen justificados.
3. Los mínimos y obligaciones aplicables se respetan.
4. La aplicación por vigencia y ámbito es interpretable.
5. La evolución no cambia automáticamente las condiciones históricas de Actas.
6. Definición no equivale a cumplimiento individual ni otorgamiento del Titulo.
7. La guía conserva nombres y Documentation legibles, sin códigos internos en descripciones.

**Revisión documental formal de 2026-09-30 — CU-000 §25:** evaluados los 48 criterios según su aplicabilidad.

| Criterios | Evidencia y dictamen |
| --- | --- |
| 1–10 | Un objetivo de condiciones generales con definición inicial y evolución; Gestor externo bajo autorización efectiva. Normativa es fuente, sin actor secundario artificial. Fronteras distintas de alta técnica, Acta y cumplimiento individual. Conforme. |
| 11–17 | Disparador y precondiciones previos al recorrido; comprobaciones en el flujo. Alternativas justificadas por categorías, Examen y evolución; excepciones y postcondiciones compatibles con conservación o impedimento. Conforme. |
| 18–25 | PRC-001, RF-TIT-001/002/003, RN-TIT-001/002/003/004, RN-NOR y DOM-003 sustentan contenido y aplicación. Histórico funcional independiente de Auditoria; comunicación del resultado explícita. La referencia al proceso no crea una correspondencia obligatoria ni duplica íntegramente su contenido. Conforme. |
| 26–30 | Dependencias con Actas y cumplimiento diferenciadas de relaciones UML. No se confirma include o extend ni se conecta por orden temporal. Conforme; justificación de relaciones inexistentes no aplicable. |
| 31–34 | No se impone framework, clase técnica ni estrategia física de versionado. No se incorpora automáticamente una solución histórica y no se exige consultar el histórico para comprender el caso. Conforme. |
| 35–42 | Necesidad UCD evaluada y diferida a una vista temática; DA-018 aporta alternativas y tiene contraste cerrado. DS adicional no aporta colaboración confirmada suficiente. Guía prepara Gestor reutilizado, Use Case y Association con Documentation canónica. Su unicidad y contraste material se comprobarán al construir la vista, sin declararlos realizados ahora. |
| 43–48 | Derivados coherentes, índices e inventario actualizados y primera consolidación 1.0 conforme a NOM-001. Terminología e identidad estables, sin cuestiones abiertas que impidan interpretar el objetivo. Conforme; revisión por cambio de un CU previamente consolidado no aplicable a esta primera consolidación. |

**Contraste transversal:** PRC-001 §§2–10, RF-TIT-001/002/003, RN-TIT-001/002/003/004, RN-NOR-001/002/003/004/006/008, RN-AUD-001/002/008 y DOM-003 §§6.1/6.2/6.9 y §§8.16–8.18. Se mantienen fuente única y separación funcional/diseño/implementación conforme a ARQ-000 §§2.4–2.7, utilidad de diagramas conforme a NOM-002 §24 y estructura de guías conforme a NOM-004 §§10–10.3. NOM-001 §§13.4/13.7 y §14 permite esta primera consolidación sin imponer una fase intermedia de estado.

La definición de un prerrequisito conserva el momento de exigencia, sin acreditarlo para un Alumno. Una evolución justificada por nuevas fuentes no habilita la reducción de mínimos que sigan siendo exigibles. La exigencia de Examen y su estructura se mantienen separadas de convocatorias y Resultados. La definición inicial no exige inventar condiciones anteriores para comprobar la preservación histórica.

**Estado: 1.0 — Consolidado.** Revisión documental cerrada. El contraste material de DA-018 permanece cerrado mediante imagen y `fav(1).xmi` adjunto el 2026-09-30. No se requieren cambios en Visual Paradigm. La guía CU queda 0.1 En elaboración únicamente por la futura materialización y contraste del Use Case y Association en una vista temática útil.
