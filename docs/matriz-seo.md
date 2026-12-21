# Matriz de intención por URL · [Nombre]

Matriz de trabajo de la skill `seo-content` para el rediseño «carta náutica con pizarra».
Solo usa datos confirmados en `App/includes/datos/` (dirección, teléfono, horario, carta,
menú, historia). Lo que el cliente no ha entregado figura como pendiente; no se inventan
servicios, cifras ni claims. Los textos en euskera nuevos están pendientes de revisión.

Localidad: Donostia (un único topónimo, el confirmado en la dirección). No se añaden
barrios, provincias ni otros municipios.

## Páginas indexables

De momento todas llevan `<meta name="robots" content="noindex, follow" />`, porque la web está en pruebas y su
contenido es de ejemplo. Al publicarla, volver a `index, follow` en las diez vistas de esta tabla.

| URL es / eu | Finalidad | Intención | Terminología principal (es / eu) | Vectores | Alcance: desarrolla · delega | Relacionadas y posible solapamiento |
| --- | --- | --- | --- | --- | --- | --- |
| `/es` · `/eu` | Presentar el bar y llevar a reservar, a la carta o al menú | Marca y local | bar de pintxos en Donostia / pintxo-taberna Donostian | Producto: pintxos calientes, menú del día. Atributo: «sin prisa, sin espera», desde 2003. Localidad: Donostia | Resumen de pintxos (6), menú de hoy, avance de la historia, horario · Delega carta completa, menú, historia y reservas | Comparte «pintxos» con la carta y «menú del día» con su página: aquí solo hay avance y enlace |
| `/es/carta` · `/eu/karta` | Consultar platos y precios | Comercial / informativa | carta, pintxos, raciones, pescados, carnes / karta, pintxoak, errazioak, arrainak, haragiak | Producto: secciones de `carta.php`. Atributo: precios y alérgenos | Carta completa y alérgenos · Delega reservas a contacto | Concentra la terminología de platos; inicio y menú enlazan aquí (`#pintxos`) |
| `/es/menu-del-dia` · `/eu/eguneko-menua` | Ver qué hay hoy y reservar mesa al mediodía | Transaccional local | menú del día, menú de fin de semana / eguneko menua, asteburuko menua | Producto: primero, segundo, postre (y bebidas de martes a viernes). Tiempo: martes a viernes, sábado y domingo. Localidad: Donostia | El menú que toca hoy (del día o de fin de semana) con su fecha, y horas de mesa (de `horas_reserva`) · Delega pintxos a la carta y reservas a contacto | Inicio muestra solo el menú de hoy, sin título propio de página |
| `/es/historia-y-eventos` · `/eu/historia-eta-ekitaldiak` | Contar la historia y anunciar eventos | Informativa / marca | historia, eventos, desde 2003 / historia, ekitaldiak, 2003tik | Marca: aperturas y cumpleaños. Tiempo: próximos eventos | Próximos eventos y línea de tiempo completa · Delega reservas | Inicio solo muestra 5 momentos con enlace aquí |
| `/es/contacto` · `/eu/harremanetarako` | Llegar, llamar, reservar o escribir | Transaccional local | contacto, reservas, cómo llegar / harremanetarako, erreserbak, nola iritsi | Localidad: [Calle y número], Donostia. Tiempo: horario. Acción: reservar mesa, consulta de grupos | Dirección, horario, formulario de reserva y de consulta · No delega | Inicio y pie repiten horario y teléfono como dato, sin competir por la intención «reservar» |

## Páginas técnicas (noindex, follow; fuera del sitemap)

| URL es / eu | Finalidad | Notas |
| --- | --- | --- |
| `/es/aviso-legal` · `/eu/lege-oharra` | Información legal del titular (LSSI-CE) | Texto redactado; datos del titular marcados como pendientes |
| `/es/politica-privacidad` · `/eu/pribatutasun-politika` | Tratamiento de datos (RGPD y LOPDGDD) | Texto redactado; datos del responsable marcados como pendientes. Enlaza a la política de cookies |
| `/es/cookies` · `/eu/cookieak` | Cookies usadas y gestión del consentimiento | «Gestión de cookies» del pie enlaza aquí |
| `/es/404` · `/eu/404`, `/showroom` | Técnicas | No se evalúan como copy de publicación |

## Comprobación de metadatos (HTML servido)

| URL | title | description | H1 |
| --- | --- | --- | --- |
| `/es` | 51 | 156 | Sin prisa. Sin espera. |
| `/eu` | 48 (excepción) | 156 | Presarik gabe. Itxaron gabe. |
| `/es/carta` · `/eu/karta` | 55 · 57 | 152 · 154 | La carta. · Karta. |
| `/es/menu-del-dia` · `/eu/eguneko-menua` | 59 · 55 | 151 · 159 | Hoy en la mesa. · Gaur mahaian. |
| `/es/historia-y-eventos` · `/eu/historia-eta-ekitaldiak` | 55 · 55 | 150 · 146 | Cada mesa tiene una historia. · Mahai bakoitzak bere historia du. |
| `/es/contacto` · `/eu/harremanetarako` | 56 · 60 | 150 · 159 | Ven a vernos. · Etorri gu ikustera. |
| `/es/aviso-legal` · `/eu/lege-oharra` | 54 · 54 | 151 · 143 | Aviso legal · Lege-oharra |
| `/es/politica-privacidad` · `/eu/pribatutasun-politika` | 59 · 52 | 158 · 157 | Política de privacidad · Pribatutasun-politika |
| `/es/cookies` · `/eu/cookieak` | 56 · 46 | 149 · 154 | Política de cookies · Cookie-politika |

Excepción justificada: el title de `/eu` («[Nombre] · Pintxo-taberna Donostian»,
48 caracteres) ya contiene marca, producto y localidad; alargarlo hasta 50 obligaría a
añadir relleno. Se mantiene.

## Pendiente antes de publicar

- Sustituir `example.com` del sitemap por el dominio real y revisar `robots.txt`.
- Textos legales, precios del menú y momentos «Por completar» de la historia.
- Revisión nativa de los textos nuevos en euskera.
