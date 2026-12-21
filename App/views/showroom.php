<!doctype html>
<html lang="<?= e($lang ?? env("LANG_DEFAULT", "es")) ?>">
    <head>
        <meta charset="UTF-8" />
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <link rel="canonical" href="<?= url("/showroom") ?>" />
        <title>Showroom de resources</title>
        <meta name="description" content="Showroom interno con todos los resources y componentes del stack." />
        <meta name="robots" content="noindex, nofollow" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>

        <header class="header01">
            <img class="header01__media" src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
            <div class="header01__content">
                <p class="header01__eyebrow">Header 01</p>
                <h1>Showroom de resources</h1>
                <p class="header01__text">
                    Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                    simulacrum.
                </p>
                <a href="#showroom-recursos" class="boton">Ver recursos</a>
            </div>
        </header>

        <header class="header02">
            <img class="header02__media" src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
            <div class="header02__content">
                <p class="header02__eyebrow">Header 02</p>
                <h1 class="header02__title">Header 02</h1>
                <p class="header02__text">
                    Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem et realitatem.
                </p>
                <a href="#showroom-recursos" class="boton">Continuar</a>
            </div>
        </header>

        <!-- Recurso [Nombre]: header03 (variante --grande). En el catálogo el título es un p para no crear otro H1. -->
        <header class="header03 header03--grande">
            <img class="header03__media" src="<?= asset("assets/img/bitacora/placeholder-camaron.svg") ?>" width="1000" height="566" alt="" />
            <div class="header03__content">
                <p class="rotulo header03__eyebrow">Header 03 · grande</p>
                <p class="header03__title">Sin prisa.<br />Sin espera.</p>
                <p class="header03__text">Cabecera con foto a sangre y degradado lateral en escritorio.</p>
                <div class="header03__actions">
                    <a class="boton boton--claro" href="#showroom-bitacora">Botón claro</a>
                    <a class="boton boton--contornoClaro" href="#showroom-bitacora">Botón contorno claro</a>
                </div>
            </div>
        </header>

        <!-- Recurso [Nombre]: header04 (portada, interior y compacta). En el catálogo el título es un p para no crear otro H1. -->
        <header class="header04 header04--portada">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Header 04 · portada</p>
                    <p class="header04__title">Sin prisa.<br />Sin espera.</p>
                    <p class="entradilla header04__entradilla">Entradilla corta en Fraunces cursiva.</p>
                </div>
                <figure class="header04__figura">
                    <img class="header04__foto" src="<?= asset("assets/img/bitacora/placeholder-camaron.svg") ?>" width="1000" height="566" alt="Ilustración provisional de un camarón" />
                    <svg class="header04__rosa" viewBox="0 0 100 100" aria-hidden="true">
                    <circle cx="50" cy="50" r="46" fill="none" stroke="#0c1f3d" stroke-width="1.5" />
                    <circle cx="50" cy="50" r="36" fill="none" stroke="#8a7356" stroke-width="1" />
                    <path d="M50 6 56 50 50 94 44 50Z" fill="#0c1f3d" />
                    <path d="M6 50 50 44 94 50 50 56Z" fill="none" stroke="#0c1f3d" stroke-width="1.2" />
                </svg>
                    <figcaption class="header04__pie">Pie de foto en Fraunces.</figcaption>
                </figure>
                <div class="header04__acciones botonera">
                    <a class="boton" href="#showroom-cb">Botón primario</a>
                    <a class="boton boton--secundario" href="#showroom-cb">Botón secundario</a>
                </div>
            </div>
        </header>

        <header class="header04">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Header 04 · interior</p>
                    <p class="header04__title">Cada mesa tiene una historia.</p>
                    <p class="entradilla header04__entradilla">Cabecera de página interior sobre la cuadrícula.</p>
                </div>
            </div>
        </header>

        <header class="header04 header04--compacta">
            <div class="header04__inner">
                <div class="header04__content">
                    <p class="etiquetaCarta">Header 04 · compacta</p>
                    <p class="header04__title">La carta.</p>
                </div>
                <p class="entradilla header04__entradilla">Entradilla a la derecha en escritorio.</p>
            </div>
        </header>

        <main id="contenido">
            <section aria-labelledby="headers-title">
                <h2 id="headers-title">Recursos Header</h2>
            </section>

            <section id="showroom-recursos">
                <h2 class="moduloNikoH2">Módulo Niko H2</h2>
            </section>

            <section class="sect01">
                <div class="h2Especial">
                    <span></span>
                    <h2>Sección 01</h2>
                </div>

                <article>
                    <div>
                        <h3>Sección 01 · Matrix ipsum</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                            simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem.
                        </p>
                        <span></span>
                        <div class="cards">
                            <div class="card">
                                <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                                <h4>Matrix ipsum 01</h4>
                                <p>
                                    Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis
                                    codicem et simulacrum.
                                </p>
                                <a href="" class="moduloBoton01">
                                    <span>Módulo Botón 01</span>
                                    <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" title="" />
                                </a>
                            </div>
                            <div class="card">
                                <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                                <h4>Matrix ipsum 02</h4>
                                <p>
                                    Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem
                                    et realitatem.
                                </p>
                                <a href="" class="moduloBoton01">
                                    <span>Módulo Botón 01</span>
                                    <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" title="" />
                                </a>
                            </div>
                        </div>
                        <a href="" class="moduloBoton02">
                            <span>Módulo Botón 02</span>
                            <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" title="" />
                        </a>
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                    </div>
                </article>
            </section>

            <section class="sect02">
                <div class="h2Especial">
                    <span></span>
                    <h2>Sección 02</h2>
                </div>
                <div class="sect02-content">
                    <ul>
                        <li>
                            <a href="tel:+34000000000" title="Lorem ipsum" target="_blank">
                                <img src="<?= asset("assets/img/icons/call.svg") ?>" alt="Matrix" title="Lorem ipsum" width="20" height="20" />
                                <span>000 000 000</span>
                            </a>
                        </li>

                        <li>
                            <a href="#" title="Lorem ipsum" target="_blank">
                                <img src="<?= asset("assets/img/icons/logo-whatsapp.svg") ?>" alt="Matrix" title="Lorem ipsum" width="20" height="20" />
                                <span>600 123 123</span>
                            </a>
                        </li>

                        <li>
                            <a href="mailto:info@example.com" title="Lorem ipsum" target="_blank">
                                <img src="<?= asset("assets/img/icons/mail-solid.svg") ?>" alt="Matrix" title="Lorem ipsum" width="20" height="20" />
                                <span>correo@correo.com</span>
                            </a>
                        </li>

                        <li>
                            <a href="#" title="Lorem ipsum" target="_blank">
                                <img src="<?= asset("assets/img/icons/location.svg") ?>" alt="Matrix" title="Lorem ipsum" width="20" height="20" />
                                <span>Lorem ipsum<br />Dolor sit amet</span>
                            </a>
                        </li>
                    </ul>

                    <iframe
                        src="about:blank"
                        title="Mapa de ejemplo"
                        width="100%"
                        height="300"
                        style="border: 0"
                        loading="lazy"
                    ></iframe>
                </div>
            </section>

            <section>
                <div class="h2Especial">
                    <span></span>
                    <h2>Artículos 01 a 13</h2>
                </div>

                <article class="art01">
                    <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
                    <div>
                        <h3>Artículo 01</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                            simulacrum.
                        </p>

                        <a href="" class="moduloBoton02">
                            <span>Módulo Botón 02</span>
                            <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" title="" />
                        </a>
                    </div>
                </article>

                <article class="art02">
                    <div class="textos">
                        <h3>Artículo 02</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem,
                            pillula rubra aperiam systema et realitatem.
                        </p>

                        <a href="" class="moduloBoton02">
                            <span>Módulo Botón 02</span>
                            <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" title="" />
                        </a>
                    </div>

                    <div class="imagenes">
                        <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" title="" />
                        <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" title="" />
                        <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" title="" />
                    </div>
                </article>

                <article class="art02-bis">
                    <div class="textos">
                        <h3>Artículo 02-bis</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                            simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem.
                        </p>
                        <a href="<?= url("/es/servicios") ?>" class="moduloBoton02">
                            <span>Módulo Botón 02</span>
                            <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="Matrix" title="Lorem ipsum" />
                        </a>
                    </div>

                    <div class="imagenes">
                        <a href="<?= url("/es/servicios") ?>" title="Lorem ipsum">
                            <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" title="Lorem ipsum" />
                            <h4>Matrix ipsum 01</h4>
                        </a>
                        <a href="<?= url("/es/servicios") ?>" title="Lorem ipsum">
                            <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" title="Lorem ipsum" />
                            <h4>Matrix ipsum 02</h4>
                        </a>
                        <a href="<?= url("/es/servicios") ?>" title="Lorem ipsum">
                            <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" title="Lorem ipsum" />
                            <h4>Matrix ipsum 03</h4>
                        </a>
                    </div>
                </article>

                <article class="art03">
                    <h3>Artículo 03</h3>

                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                        simulacrum. Agent Smith erroribus reiciendis, Zion libertatem defendit.
                    </p>

                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem et
                        realitatem.
                    </p>

                    <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" title="" />
                </article>

                <article class="art04">
                    <h3>Artículo 04</h3>
                    <span class="ralla"></span>
                    <div class="contenedor-fichas">
                        <div class="ficha">
                            <h4>Matrix ipsum 01</h4>
                            <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" title="" />
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis
                                codicem et simulacrum.
                            </p>
                            <span class="ralla"></span>
                        </div>

                        <div class="ficha">
                            <h4>Matrix ipsum 02</h4>
                            <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" title="" />
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem et
                                realitatem.
                            </p>
                            <span class="ralla"></span>
                        </div>

                        <div class="ficha">
                            <h4>Matrix ipsum 03</h4>
                            <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" title="" />
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Agent Smith erroribus
                                reiciendis et systema.
                            </p>
                            <span class="ralla"></span>
                        </div>

                        <div class="ficha">
                            <h4>Matrix ipsum 04</h4>
                            <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" title="" />
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Zion libertatem defendit
                                contra machinas.
                            </p>
                            <span class="ralla"></span>
                        </div>
                    </div>
                </article>

                <article class="art05">
                    <h3>Artículo 05</h3>
                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                        simulacrum.
                    </p>
                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem, pillula
                        rubra aperiam systema et realitatem.
                    </p>
                    <a href="" class="boton">CTA</a>
                </article>

                <article class="art06">
                    <div>
                        <h3>Artículo 06</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Agent Smith erroribus reiciendis,
                            Zion libertatem defendit dum machinae mundum regunt.
                        </p>
                        <a href="#" title="" class="boton">CTA</a>
                    </div>
                </article>

                <article class="art07">
                    <h3>Artículo 07</h3>

                    <img src="<?= asset("assets/img/test/dummy_900.avif") ?>" width="900" alt="" title="" />

                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                        simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem.
                    </p>

                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Agent Smith erroribus reiciendis et
                        Zion libertatem defendit.
                    </p>

                    <a href="" class="boton">CTA</a>
                </article>

                <article class="art08">
                    <h3>Artículo 08</h3>
                    <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                        simulacrum.
                    </p>
                    <a href="#" class="boton">CTA</a>
                </article>

                <article class="art09">
                    <h3>Artículo 09</h3>

                    <div class="art09-content">
                        <div class="contenedor-lista">
                            <h4>Matrix ipsum columna 01</h4>
                            <ul>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: pillula rubra.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: codex revelatus.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: Zion vigilat.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: Neo eligendi.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: machinae quaerunt.</span>
                                </li>
                            </ul>
                        </div>

                        <div class="contenedor-lista">
                            <h4>Matrix ipsum columna 02</h4>
                            <ul>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: simulacrum cadit.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: Morpheus respondet.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: Trinity navigat.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: Agent Smith advenit.</span>
                                </li>
                                <li>
                                    <img src="<?= asset("assets/img/icons/checkmark-circle.svg") ?>" alt="" title="" />
                                    <span>Matrix ipsum: realitas aperitur.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>

                <article class="art10">
                    <h3>Artículo 10</h3>
                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                        simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem.
                    </p>
                    <div class="matrix-items">
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/home-solid.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 01</h4>
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis
                                codicem.
                            </p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/garages.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 02</h4>
                            <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem.</p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/furniture.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 03</h4>
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Pillula rubra aperiam
                                systema.
                            </p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/paint-tool.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 04</h4>
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Agent Smith erroribus
                                reiciendis.
                            </p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/tools-power-drill-sharp.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 05</h4>
                            <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Zion libertatem defendit.</p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/stairs-arch.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 06</h4>
                            <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Machinae mundum regunt.</p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/business.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 07</h4>
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Simulacrum veritatem celat.
                            </p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/house-check-fill.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 08</h4>
                            <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Codex realitatem mutat.</p>
                        </div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/icons/thumbs-up-outline.svg") ?>" alt="" title="" />
                            <h4 class="sub-header">Matrix ipsum 09</h4>
                            <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo systema transcendit.</p>
                        </div>
                    </div>
                </article>

                <article class="art11">
                    <h3>Artículo 11</h3>
                    <div>
                        <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                    </div>
                </article>

                <article class="art12">
                    <h3>Artículo 12</h3>
                    <p>
                        Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                        simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem.
                    </p>
                    <div>
                        <div class="ficha">
                            <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" title="" />
                            <div>
                                <h4>Matrix ipsum 01</h4>
                                <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit.</p>
                                <p>Neo veritatem eligit.</p>
                            </div>
                        </div>

                        <div class="ficha">
                            <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" title="" />
                            <div>
                                <h4>Matrix ipsum 02</h4>
                                <p>
                                    Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat
                                    optionem.
                                </p>
                                <p>Pillula rubra aperit.</p>
                            </div>
                        </div>

                        <div class="ficha">
                            <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" title="" />
                            <div>
                                <h4>Matrix ipsum 03</h4>
                                <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit.</p>
                                <p>Zion libertatem defendit.</p>
                            </div>
                        </div>

                        <div class="ficha">
                            <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" title="" />
                            <div>
                                <h4>Matrix ipsum 04</h4>
                                <p>Matrix ipsum dolor sit amet, consectetur adipisicing elit.</p>
                                <p>Systema simulacrum celat.</p>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="art13">
                    <img alt="" title="" src="<?= asset("assets/img/test/dummy_1200.avif") ?>" />
                    <div>
                        <h3>Artículo 13 · Variante 01</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                            simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem.
                        </p>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Agent Smith erroribus reiciendis
                            et Zion libertatem defendit.
                        </p>
                        <a href="#" class="boton">CTA</a>
                    </div>
                </article>

                <article class="art13 upsidedown">
                    <img alt="" title="" src="<?= asset("assets/img/test/dummy_1200.avif") ?>" />
                    <div>
                        <h3>Artículo 13 · Variante invertida</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem,
                            pillula rubra aperiam systema et realitatem.
                        </p>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                            simulacrum.
                        </p>
                        <a href="#" class="boton">CTA</a>
                    </div>
                </article>

                <article class="artForm02">
                    <h3>artForm02</h3>
                    <div>
                        <div class="contenedor-form">
                            <img src="<?= asset("assets/img/icons/mail-solid.svg") ?>" alt="" />

                            <div id="modal_envio">
                                <h3 id="h3_modal_envio">Matrix ipsum modal</h3>
                                <p id="p_modal_envio">
                                    Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis
                                    codicem et simulacrum.
                                </p>
                                <div class="boton" id="boton_modal_envio">Escribir otra consulta</div>
                            </div>

                            <form id="idForAjax" action="<?= e(app_url("/app/artForm02")) ?>" method="post">
                                <p class="error" id="errorForm02"></p>

                                <label for="nombreAjax">Nombre *</label>
                                <input type="text" id="nombreAjax" name="nombre" placeholder="Lorem ipsum" />

                                <label for="telefonoAjax">Teléfono *</label>
                                <input type="tel" id="telefonoAjax" name="telefono" placeholder="Lorem ipsum" />

                                <label for="emailAjax">Correo Electrónico</label>
                                <input type="email" id="emailAjax" name="email" placeholder="Lorem ipsum" />

                                <label for="mensajeAjax">Escribe tu mensaje</label>
                                <textarea name="mensaje" id="mensajeAjax" placeholder="Lorem ipsum"></textarea>

                                <div class="horizontal">
                                    <label for="terminosAjax" id="consentimiento"
                                        >Acepto el envío de datos de prueba *</label
                                    >
                                    <input type="checkbox" name="terminos" id="terminosAjax" />
                                </div>

                                <label for="respuesta">Resuelve</label>
                                <div class="horizontal">
                                    <span id="num1ajax"></span>
                                    <span id="operadorajax"></span>
                                    <span id="num2ajax"></span>
                                    <input
                                        type="text"
                                        name="respUser"
                                        id="respuestaajax"
                                        placeholder="Lorem ipsum"
                                        autocomplete="off"
                                    />
                                    <input type="hidden" name="respSystem" id="respSystemajax" value="" />
                                </div>

                                <input type="hidden" name="url" value="<?= e($url) ?>" />
                                <input type="hidden" name="lang" value="<?= e($lang) ?>" />

                                <input type="submit" class="boton" value="Enviar" id="botonEnviarAjax" />
                            </form>

                            <div class="moduloLoader01" id="moduloLoader01">
                                <svg
                                    version="1.1"
                                    id="L7"
                                    xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink"
                                    x="0px"
                                    y="0px"
                                    viewBox="0 0 100 100"
                                    enable-background="new 0 0 100 100"
                                    xml:space="preserve"
                                >
                                    <path
                                        fill="#000000"
                                        d="M31.6,3.5C5.9,13.6-6.6,42.7,3.5,68.4c10.1,25.7,39.2,38.3,64.9,28.1l-3.1-7.9c-21.3,8.4-45.4-2-53.8-23.3
                            c-8.4-21.3,2-45.4,23.3-53.8L31.6,3.5z"
                                    >
                                        <animateTransform
                                            attributeName="transform"
                                            attributeType="XML"
                                            type="rotate"
                                            dur="2s"
                                            from="0 50 50"
                                            to="360 50 50"
                                            repeatCount="indefinite"
                                        />
                                    </path>
                                    <path
                                        fill="#000000"
                                        d="M42.3,39.6c5.7-4.3,13.9-3.1,18.1,2.7c4.3,5.7,3.1,13.9-2.7,18.1l4.1,5.5c8.8-6.5,10.6-19,4.1-27.7
                            c-6.5-8.8-19-10.6-27.7-4.1L42.3,39.6z"
                                    >
                                        <animateTransform
                                            attributeName="transform"
                                            attributeType="XML"
                                            type="rotate"
                                            dur="1s"
                                            from="0 50 50"
                                            to="-360 50 50"
                                            repeatCount="indefinite"
                                        />
                                    </path>
                                    <path
                                        fill="#000000"
                                        d="M82,35.7C74.1,18,53.4,10.1,35.7,18S10.1,46.6,18,64.3l7.6-3.4c-6-13.5,0-29.3,13.5-35.3s29.3,0,35.3,13.5
                            L82,35.7z"
                                    >
                                        <animateTransform
                                            attributeName="transform"
                                            attributeType="XML"
                                            type="rotate"
                                            dur="2s"
                                            from="0 50 50"
                                            to="360 50 50"
                                            repeatCount="indefinite"
                                        />
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <div class="contenedor-info">
                            <ul>
                                <li>
                                    <a href="tel:+34000000000" target="_blank">
                                        <img src="<?= asset("assets/img/icons/tel.svg") ?>" alt="" title="" />
                                        <span>000 000 000</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="mailto:info@example.com" target="_blank">
                                        <img src="<?= asset("assets/img/icons/mail-solid.svg") ?>" alt="" title="" />
                                        <span>info@example.com</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" target="_blank">
                                        <img src="<?= asset("assets/img/icons/wa.svg") ?>" alt="" title="" />
                                        <span>000 000 000</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" target="_blank">
                                        <img src="<?= asset("assets/img/icons/map-pin-solid.svg") ?>" alt="" title="" />
                                        <span>Lorem ipsum dolor sit amet</span>
                                    </a>
                                </li>
                            </ul>
                            <iframe
                                src="about:blank"
                                title="Mapa de ejemplo"
                                width="100%"
                                height="300"
                                style="border: 0"
                                loading="lazy"
                            ></iframe>
                        </div>
                    </div>
                </article>
            </section>

            <section id="section2">
                <h2>Artículos 14 y 15</h2>

                <article class="art14">
                    <div class="content">
                        <h3>Artículo 14</h3>
                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                            simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Agent
                            Smith recusandae Zion, dum machinae architecto mundum regunt et Trinity viam demonstrat.
                        </p>
                        <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
                    </div>
                </article>

                <article class="art15">
                    <div>
                        <h3>Artículo 15</h3>
                        <p>Matrix ipsum dolor sit amet. Neo eligendi veritatis codicem et simulacrum.</p>
                        <p>
                            Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Agent Smith custodit
                            Matrix, sed Trinity et Neo per codicem navigant. Zion resistit machinis dum oraculum
                            responsum revelat.
                        </p>
                    </div>

                    <div>
                        <a href="" class="item">
                            <h4>Matrix ipsum 01</h4>
                            <p>Neo eligendi veritatis codicem, dum pillula rubra realitatem aperit.</p>
                            <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" width="700" height="700" />
                        </a>

                        <a href="" class="item">
                            <h4>Matrix ipsum 02</h4>
                            <p>Morpheus quaerat optionem et Trinity per simulacrum navigat.</p>
                            <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                        </a>

                        <a href="" class="item">
                            <h4>Matrix ipsum 03</h4>
                            <p>Agent Smith codicem custodit, sed Zion machinis resistit.</p>
                            <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                        </a>
                    </div>

                    <div class="modulePersonal01">
                        <div>
                            <img src="<?= asset("assets/img/icons/truck.svg") ?>" alt="" />
                            <h4>modulePersonal01 · Item 01</h4>
                        </div>
                        <div>
                            <img src="<?= asset("assets/img/icons/tools.svg") ?>" alt="" />
                            <h4>modulePersonal01 · Item 02</h4>
                        </div>
                        <div>
                            <img src="<?= asset("assets/img/icons/clip.svg") ?>" alt="" />
                            <h4>modulePersonal01 · Item 03</h4>
                        </div>
                        <div>
                            <img src="<?= asset("assets/img/icons/bag.svg") ?>" alt="" />
                            <h4>modulePersonal01 · Item 04</h4>
                        </div>
                        <div>
                            <img src="<?= asset("assets/img/icons/money.svg") ?>" alt="" />
                            <h4>modulePersonal01 · Item 05</h4>
                        </div>
                    </div>
                </article>

                <article class="artAcordeon01">
                    <div class="cabecera">
                        <div>
                            <h3>artAcordeon01</h3>
                            <p>
                                Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis
                                codicem et simulacrum.
                            </p>
                            <p>
                                Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Trinity navigat
                                dum Agent Smith codicem custodit.
                            </p>
                        </div>
                        <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
                    </div>
                    <div class="contenedor">
                        <div class="ficha">
                            <h4>Matrix quaestio 01</h4>
                            <p class="respuesta">
                                Matrix ipsum dolor sit amet. Neo eligendi pillulam rubram et veritatem post codicem
                                invenit.
                            </p>
                            <span class="mostrar boton">Mostrar más</span>
                        </div>
                        <div class="ficha">
                            <h4>Matrix quaestio 02</h4>
                            <p class="respuesta">
                                Morpheus quaerat optionem et simulacrum aperit. Machinae codicem regunt, sed Zion
                                resistit.
                            </p>
                            <span class="mostrar boton">Mostrar más</span>
                        </div>
                        <div class="ficha">
                            <h4>Matrix quaestio 03</h4>
                            <p class="respuesta">Trinity per systema navigat, dum Neo leges simulacri mutare discit.</p>
                            <span class="mostrar boton">Mostrar más</span>
                        </div>
                        <div class="ficha">
                            <h4>Matrix quaestio 04</h4>
                            <p class="respuesta">Agent Smith recusandae libertatem et multiplicat se intra Matrix.</p>
                            <span class="mostrar boton">Mostrar más</span>
                        </div>
                        <div class="ficha">
                            <h4>Matrix quaestio 05</h4>
                            <p class="respuesta">Oraculum responsum non imponit; electio viam ante Neo revelat.</p>
                            <span class="mostrar boton">Mostrar más</span>
                        </div>
                        <div class="ficha">
                            <h4>Matrix quaestio 06</h4>
                            <p class="respuesta">
                                Zion vigilat et homines contra machinas ultimam realitatem defendunt.
                            </p>
                            <span class="mostrar boton">Mostrar más</span>
                        </div>
                    </div>
                </article>
            </section>

            <section id="section3">
                <h2>Artículo 16</h2>

                <article class="art16">
                    <div>
                        <h3>Artículo 16 · Variante 01</h3>

                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatis codicem et
                            simulacrum. Morpheus quaerat optionem, pillula rubra aperiam systema et realitatem. Trinity
                            navigat per lineas codicis dum machinae architecto mundum regunt.
                        </p>

                        <p>Agent Smith recusandae libertatem, sed Zion veritatem defendit.</p>

                        <a href="#" class="boton">CTA</a>
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
                    </div>
                </article>

                <article class="art16 invert">
                    <div>
                        <h3>Artículo 16 · Variante invertida</h3>

                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Morpheus quaerat optionem et Neo
                            codicem sequitur. Pillula rubra simulacrum frangit, dum Trinity ostium ad realitatem
                            invenit.
                        </p>

                        <p>Machinae systema custodiunt, sed electio cursum mutat.</p>

                        <a href="#" class="boton">CTA</a>
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
                    </div>
                </article>

                <article class="art16">
                    <div>
                        <h3>Artículo 16 · Variante 03</h3>

                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Neo eligendi veritatem et leges
                            mundi virtualis superat. Oraculum quaestionem relinquit, Morpheus fidem servat et Zion
                            vigilat.
                        </p>

                        <p>Codex fluit et simulacrum novam viam demonstrat.</p>

                        <a href="#" class="boton">CTA</a>
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                    </div>
                </article>

                <article class="art16 invert">
                    <div>
                        <h3>Artículo 16 · Variante invertida 04</h3>

                        <p>
                            Matrix ipsum dolor sit amet, consectetur adipisicing elit. Trinity codicem legit et Agent
                            Smith intra systema multiplicatur. Neo autem realitatem eligit et machinarum ordinem
                            recusat.
                        </p>

                        <p>Pillula rubra viam aperit; nulla electio sine consequentia manet.</p>

                        <a href="#" class="boton">CTA</a>
                    </div>

                    <div>
                        <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                    </div>
                </article>
            </section>

            <section id="section4">
                <h2>artSlider01</h2>

                <article class="artSlider01" aria-label="Carrusel de productos">
                    <div class="artSlider01__visor">
                        <div class="artSlider01__pista">
                            <div class="artSlider01__slide">
                                <h3>Matrix ipsum 01</h3>
                                <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
                            </div>
                            <div class="artSlider01__slide">
                                <h3>Matrix ipsum 02</h3>
                                <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                            </div>

                            <div class="artSlider01__slide">
                                <h3>Matrix ipsum 03</h3>
                                <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                            </div>
                        </div>
                    </div>

                    <button class="artSlider01__arrow artSlider01__arrow--prev">&lsaquo;</button>
                    <button class="artSlider01__arrow artSlider01__arrow--next">&rsaquo;</button>

                    <div class="artSlider01__track">
                        <div class="artSlider01__track__dot active"></div>
                        <div class="artSlider01__track__dot"></div>
                        <div class="artSlider01__track__dot"></div>
                    </div>
                </article>
            </section>

            <section id="section5">
                <h2 data-lang="encabezado">artGrid</h2>

                <article class="artGrid">
                    <div>
                        <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
                    </div>
                    <div>
                        <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
                    </div>
                    <div>
                        <img src="<?= asset("assets/img/test/dummy03.avif") ?>" alt="Matrix" />
                    </div>
                    <div>
                        <img src="<?= asset("assets/img/test/dummy04.avif") ?>" alt="Matrix" />
                    </div>
                    <div>
                        <img src="<?= asset("assets/img/test/dummy01.avif") ?>" alt="Matrix" />
                    </div>
                    <div>
                        <img src="<?= asset("assets/img/test/dummy02.avif") ?>" alt="Matrix" />
                    </div>
                </article>

                <div class="modulePersonal01">
                    <div>
                        <h4 data-lang>modulePersonal01 · Item 01</h4>
                        <img src="<?= asset("assets/img/icons/truck.svg") ?>" alt="" />
                    </div>
                    <div>
                        <h4>modulePersonal01 · Item 02</h4>
                        <img src="<?= asset("assets/img/icons/tools.svg") ?>" alt="" />
                    </div>
                    <div>
                        <h4>modulePersonal01 · Item 03</h4>
                        <img src="<?= asset("assets/img/icons/clip.svg") ?>" alt="" />
                    </div>
                    <div>
                        <h4>modulePersonal01 · Item 04</h4>
                        <img src="<?= asset("assets/img/icons/bag.svg") ?>" alt="" />
                    </div>
                    <div>
                        <h4>modulePersonal01 · Item 05</h4>
                        <img src="<?= asset("assets/img/icons/money.svg") ?>" alt="" />
                    </div>
                </div>
            </section>
            <!-- ===================== Recursos [Nombre] ===================== -->
            <section id="showroom-bitacora" aria-labelledby="showroom-bitacora-title">
                <h2 id="showroom-bitacora-title">Recursos [Nombre] · módulos</h2>

                <article aria-labelledby="showroom-botones-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-botones-title">.boton y variantes · moduloBoton03</h3>
                    <div class="showroom-bitacora__fila">
                        <a class="boton" href="#showroom-bitacora">Botón</a>
                        <a class="boton boton--secundario" href="#showroom-bitacora">Botón secundario</a>
                        <a class="moduloBoton03" href="#showroom-bitacora">
                            Enlace con flecha
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </div>
                </article>

                <article aria-labelledby="showroom-platos-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-platos-title">moduloPlatos01 · normal y --destacados</h3>
                    <ul class="moduloPlatos01" role="list">
                        <li class="moduloPlatos01__fila">
                            <span class="moduloPlatos01__num">1.</span>
                            <span class="moduloPlatos01__nombre">Plato numerado de ejemplo</span>
                            <span class="moduloPlatos01__precio">12,50 €</span>
                        </li>
                        <li class="moduloPlatos01__fila">
                            <span class="moduloPlatos01__nombre">Plato sin número</span>
                            <span class="moduloPlatos01__precio">8,00 €</span>
                        </li>
                    </ul>
                    <ul class="moduloPlatos01 moduloPlatos01--destacados" role="list">
                        <li class="moduloPlatos01__fila">
                            <span class="moduloPlatos01__nombre">Pintxo destacado</span>
                            <span class="moduloPlatos01__precio">2,70 €</span>
                        </li>
                        <li class="moduloPlatos01__fila">
                            <span class="moduloPlatos01__nombre">Otro pintxo destacado</span>
                            <span class="moduloPlatos01__precio">4,30 €</span>
                        </li>
                    </ul>
                </article>

                <article aria-labelledby="showroom-horario-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-horario-title">moduloHorario01 · dos instancias</h3>
                    <div class="showroom-bitacora__fila">
                        <?php require app_path("includes/modulos/moduloHorario01.php"); ?>
                        <?php require app_path("includes/modulos/moduloHorario01.php"); ?>
                    </div>
                </article>

                <article aria-labelledby="showroom-aviso-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-aviso-title">moduloAviso01 · moduloFotoPendiente01</h3>
                    <p class="moduloAviso01">Aviso de ejemplo con <a href="#showroom-bitacora">un enlace</a>.</p>
                    <div class="moduloFotoPendiente01" role="img" aria-label="Foto pendiente de ejemplo" data-texto="Foto"></div>
                </article>
            </section>

            <section class="sect03" aria-labelledby="showroom-sect03-title">
                <h2 id="showroom-sect03-title">sect03 · tarjetas de destino</h2>
                <div class="sect03__grid">
                    <article class="sect03__tarjeta" aria-labelledby="showroom-sect03-a">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Foto pendiente" data-texto="Foto"></div>
                        <h3 class="sect03__titulo" id="showroom-sect03-a">Tarjeta 01</h3>
                        <p class="sect03__texto">Texto breve de la tarjeta.</p>
                        <a class="moduloBoton03" href="#showroom-bitacora">Enlace <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
                    </article>
                    <article class="sect03__tarjeta" aria-labelledby="showroom-sect03-b">
                        <img src="<?= asset("assets/img/bitacora/placeholder-camaron.svg") ?>" width="640" height="362" alt="Ilustración provisional de un camarón" loading="lazy" />
                        <h3 class="sect03__titulo" id="showroom-sect03-b">Tarjeta 02 · con foto</h3>
                        <p class="sect03__texto">La foto real sustituye al hueco pendiente.</p>
                        <a class="moduloBoton03" href="#showroom-bitacora">Enlace <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
                    </article>
                    <article class="sect03__tarjeta" aria-labelledby="showroom-sect03-c">
                        <div class="moduloFotoPendiente01" role="img" aria-label="Foto pendiente" data-texto="Foto"></div>
                        <h3 class="sect03__titulo" id="showroom-sect03-c">Tarjeta 03</h3>
                        <p class="sect03__texto">Texto breve de la tarjeta.</p>
                        <a class="moduloBoton03" href="#showroom-bitacora">Enlace <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
                    </article>
                </div>
            </section>

            <section class="sect04" aria-labelledby="showroom-sect04-title">
                <h2 id="showroom-sect04-title">sect04 · valores numerados</h2>
                <div class="sect04__grid">
                    <article class="sect04__valor" aria-labelledby="showroom-sect04-a">
                        <p class="rotulo sect04__numero" aria-hidden="true">01</p>
                        <h3 class="sect04__titulo" id="showroom-sect04-a">Valor uno</h3>
                        <p class="sect04__texto">Explicación breve del valor.</p>
                    </article>
                    <article class="sect04__valor" aria-labelledby="showroom-sect04-b">
                        <p class="rotulo sect04__numero" aria-hidden="true">02</p>
                        <h3 class="sect04__titulo" id="showroom-sect04-b">Valor dos</h3>
                        <p class="sect04__texto">Explicación breve del valor.</p>
                    </article>
                    <article class="sect04__valor" aria-labelledby="showroom-sect04-c">
                        <p class="rotulo sect04__numero" aria-hidden="true">03</p>
                        <h3 class="sect04__titulo" id="showroom-sect04-c">Valor tres</h3>
                        <p class="sect04__texto">Explicación breve del valor.</p>
                    </article>
                </div>
            </section>

            <section class="sect05" aria-labelledby="showroom-sect05-title">
                <div class="sect05__content">
                    <div>
                        <h2 class="sect05__titulo" id="showroom-sect05-title">sect05 · banda de acción</h2>
                        <p class="sect05__texto">Entradilla de la banda.</p>
                    </div>
                    <div class="sect05__actions">
                        <a class="boton boton--claro" href="#showroom-bitacora">Acción principal</a>
                        <a class="boton boton--contornoClaro" href="#showroom-bitacora">Acción secundaria</a>
                    </div>
                </div>
            </section>

            <div class="showroom-bitacora__menu" data-sect06-menus>
                <?php require app_path("includes/modulos/sect06.php"); ?>
                <p class="moduloAviso01" data-sect06-aviso role="status" hidden></p>
            </div>

            <!-- Recurso [Nombre]: sect08, menú del día y fin de semana en dos hojas moduloHoja01. -->
            <div class="banda fondoEscama" data-sect08-menus>
                <div class="banda__inner">
                    <p class="moduloAviso01" data-sect08-aviso role="status" hidden></p>
                    <?php require app_path("includes/modulos/sect08.php"); ?>
                </div>
            </div>

            <section class="sect07" aria-labelledby="showroom-sect07-title">
                <div class="sect07__content">
                    <div>
                        <h2 class="sect07__titulo" id="showroom-sect07-title">sect07 · dónde estamos</h2>
                        <ul class="sect07__datos" role="list">
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z" /><circle cx="12" cy="10" r="3" /></svg>
                                <div><strong>Dato principal</strong><span>Dato secundario</span></div>
                            </li>
                        </ul>
                        <div class="sect07__acciones">
                            <a class="boton" href="#showroom-bitacora">Acción</a>
                        </div>
                    </div>
                    <a class="sect07__mapa" href="#showroom-bitacora">
                        <div><p>Abrir en el mapa</p><p class="nota">Dirección de ejemplo</p></div>
                    </a>
                </div>
            </section>

            <div class="banda fondoEscama">
                <div class="banda__inner">
                    <?php require app_path("includes/modulos/artReserva01.php"); ?>
                </div>
            </div>


            <!-- ===================== Recursos [Nombre] · carta náutica con pizarra ===================== -->
            <section id="showroom-cb" aria-labelledby="showroom-cb-title">
                <h2 id="showroom-cb-title">Recursos [Nombre] · carta náutica con pizarra</h2>

                <article aria-labelledby="showroom-nav-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-nav-title">nav02 y footer02 · cabecera y pie de esta página</h3>
                    <p>La navegación y el pie de esta página son los recursos nav02 y footer02 (includes de idioma).</p>
                </article>

                <article aria-labelledby="showroom-nav01-title" class="showroom-bitacora__ejemplo showroom-bitacora__original">
                    <h3 id="showroom-nav01-title">nav01 y footer01 · versión original</h3>
                    <nav class="nav01" aria-label="Ejemplo de nav01" data-nav01>
                        <div class="nav01__inner">
                            <a class="nav01__brand" href="<?= url("/es") ?>" aria-label="[Nombre], ir al inicio" title="[Nombre], ir al inicio">
                                <img class="nav01__brandSimbolo" src="<?= asset("assets/img/bitacora/bitacora-simbolo-tinta.svg") ?>" alt="" width="48" height="40" />
                                <img class="nav01__brandLetra" src="<?= asset("assets/img/bitacora/bitacora-letra-tinta.svg") ?>" alt="" width="171" height="26" />
                            </a>

                            <button
                                class="nav01__toggle"
                                type="button"
                                aria-controls="nav01-menu-showroom"
                                aria-expanded="false"
                                aria-label="Abrir menú"
                                data-nav01-toggle
                                data-nav01-label-open="Abrir menú"
                                data-nav01-label-close="Cerrar menú"
                            >
                                <span class="nav01__toggleLine"></span>
                                <span class="nav01__toggleLine"></span>
                                <span class="nav01__toggleLine"></span>
                            </button>

                            <div class="nav01__panel" id="nav01-menu-showroom" data-nav01-menu>
                                <div class="nav01__panelInner">
                                    <?php require app_path("includes/es/enlaces.php"); ?>

                                    <div class="nav01__langs" aria-label="Idiomas">
                                        <a
                                            class="nav01__lang is-active"
                                            href="<?= url(ruta_homologa($url ?? null, "es")) ?>"
                                            lang="es"
                                            hreflang="es"
                                            aria-current="true"
                                            title="Castellano"
                                            >ES</a
                                        >
                                        <a
                                            class="nav01__lang"
                                            href="<?= url(ruta_homologa($url ?? null, "eu")) ?>"
                                            lang="eu"
                                            hreflang="eu"
                                            title="Euskara"
                                            >EU</a
                                        >
                                    </div>

                                    <a class="boton nav01__cta" href="<?= url("/es/contacto") ?>#reservar" title="Reservar mesa en [Nombre]">Reservar</a>
                                </div>
                            </div>
                        </div>
                    </nav>
                    <?php $bitacora = require app_path("includes/datos/bitacora.php"); ?>
                    <footer class="footer01">
                        <div class="footer01__inner">
                            <section class="footer01__column" aria-labelledby="showroom-footer01-marca">
                                <h4 class="footer01__title" id="showroom-footer01-marca">
                                    <img
                                        class="footer01__marca"
                                        src="<?= asset("assets/img/bitacora/bitacora-letra-blanco.svg") ?>"
                                        alt="[Nombre]"
                                        width="171"
                                        height="26"
                                        loading="lazy"
                                    />
                                </h4>
                                <address class="footer01__address">
                                    <a class="footer01__link" href="<?= e($bitacora["mapa"]) ?>" target="_blank" rel="noopener" title="Ver [Nombre] en el mapa">
                                        <span><?= e($bitacora["calle"]) ?>, <?= e($bitacora["cp_ciudad"]) ?></span>
                                    </a>
                                    <a class="footer01__link" href="<?= e($bitacora["telefono_href"]) ?>" title="Llamar a [Nombre]">
                                        <span><?= e($bitacora["telefono"]) ?></span>
                                    </a>
                                </address>
                            </section>
                            <section class="footer01__column" aria-labelledby="showroom-footer01-nav">
                                <h4 class="footer01__title" id="showroom-footer01-nav">Navegación</h4>
                                <?php require app_path("includes/es/enlaces.php"); ?>
                            </section>
                            <section class="footer01__column" aria-labelledby="showroom-footer01-visita">
                                <h4 class="footer01__title" id="showroom-footer01-visita">Visítanos</h4>
                                <p class="footer01__text">Martes a domingo. Lunes cerrado.</p>
                                <p class="footer01__text">Pregúntanos por cualquier alérgeno.</p>
                                <a class="footer01__link" href="<?= url("/es/contacto") ?>" title="Horario completo y cómo llegar">Horario y cómo llegar</a>
                            </section>
                        </div>
                        <div class="footer01__bottom">
                            <p>[Nombre] · Bar &copy; <?= date("Y") ?></p>
                        </div>
                    </footer>
                </article>

                <article aria-labelledby="showroom-motivos-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-motivos-title">Motivos · .fondoCarta · .fondoEscama · .cuerda · .marcoDoble · .etiquetaCarta</h3>
                    <div class="showroom-bitacora__fila">
                        <div class="fondoCarta showroom-bitacora__muestra"><span class="rotulo">.fondoCarta</span></div>
                        <div class="fondoEscama showroom-bitacora__muestra"><span class="rotulo">.fondoEscama</span></div>
                        <div class="marcoDoble showroom-bitacora__muestra"><span class="rotulo">.marcoDoble</span></div>
                    </div>
                    <span class="cuerda" aria-hidden="true"></span>
                    <p><span class="etiquetaCarta">43°19′ N · 1°59′ O · Donostia</span></p>
                    <p class="entradilla">.entradilla: nota corta en Fraunces cursiva.</p>
                    <div class="botonera">
                        <a class="boton" href="#showroom-cb">.boton</a>
                        <a class="boton boton--secundario" href="#showroom-cb">.boton--secundario</a>
                        <a class="enlaceFlecha" href="#showroom-cb">
                            .enlaceFlecha
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </a>
                    </div>
                    <div class="botonera fondoNoche showroom-bitacora__noche">
                        <a class="boton boton--cuerda" href="#showroom-cb">.boton--cuerda</a>
                        <a class="boton boton--claro" href="#showroom-cb">.boton--claro</a>
                        <a class="boton boton--contornoClaro" href="#showroom-cb">.boton--contornoClaro</a>
                    </div>
                </article>

                <article aria-labelledby="showroom-hoja-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-hoja-title">moduloHoja01 · dos instancias (normal y --derecha)</h3>
                    <div class="sect06">
                        <div class="moduloHoja01">
                            <div class="moduloHoja01__cabeza">
                                <p class="rotulo moduloHoja01__dias">Martes a viernes</p>
                                <span class="moduloHoja01__hoy">Hoy</span>
                            </div>
                            <div class="moduloHoja01__titular">
                                <h4 class="moduloHoja01__titulo">Hoja con título</h4>
                                <p class="moduloHoja01__precio">00 €</p>
                            </div>
                            <p class="rotulo moduloHoja01__grupoTitulo">Primeros</p>
                            <ul class="moduloHoja01__platos" role="list">
                                <li>Plato de ejemplo</li>
                                <li>Otro plato de ejemplo</li>
                            </ul>
                            <p class="moduloHoja01__nota">Nota al pie de la hoja.</p>
                        </div>
                        <div class="moduloHoja01 moduloHoja01--derecha">
                            <div class="moduloHoja01__titular">
                                <p class="rotulo moduloHoja01__dias">Hoy · cabecera con fecha</p>
                            </div>
                            <p class="rotulo moduloHoja01__grupoTitulo">Platos en línea</p>
                            <ul class="moduloHoja01__platos moduloHoja01__platos--enLinea" role="list">
                                <li>Plato uno</li>
                                <li>Plato dos</li>
                                <li>Plato tres</li>
                            </ul>
                        </div>
                    </div>
                </article>

                <article aria-labelledby="showroom-mareas-title" class="showroom-bitacora__ejemplo">
                    <h3 id="showroom-mareas-title">moduloMareas01 · dos instancias</h3>
                    <div class="showroom-bitacora__fila">
                        <div class="showroom-bitacora__mareas">
                            <?php require app_path("includes/modulos/moduloMareas01.php"); ?>
                            <p class="moduloMareas01__estado" aria-live="polite"></p>
                        </div>
                        <div class="showroom-bitacora__mareas" data-mareas-zona>
                            <p class="moduloMareas01__estado" aria-live="polite"></p>
                            <?php require app_path("includes/modulos/moduloMareas01.php"); ?>
                        </div>
                    </div>
                </article>
            </section>

            <section class="banda fondoEscama" aria-labelledby="showroom-pizarra-precios">
                <div class="banda__inner moduloPizarra01">
                    <div class="moduloPizarra01__cabeza">
                        <h2 class="moduloPizarra01__titulo" id="showroom-pizarra-precios">moduloPizarra01<br />precios</h2>
                        <div class="moduloPizarra01__notas">
                            <p class="moduloPizarra01__nota">Nota en Fraunces sobre la pizarra.</p>
                            <p class="rotulo moduloPizarra01__rotulo">Rótulo secundario</p>
                        </div>
                    </div>
                    <ol class="moduloPizarra01__lista" role="list">
                        <li class="moduloPizarra01__fila"><span class="moduloPizarra01__num" aria-hidden="true">01</span><span class="moduloPizarra01__nombre">Plato de ejemplo</span><span class="moduloPizarra01__precio">0,00<span> €</span></span></li>
                        <li class="moduloPizarra01__fila"><span class="moduloPizarra01__num" aria-hidden="true">02</span><span class="moduloPizarra01__nombre">Otro plato con un nombre más largo</span><span class="moduloPizarra01__precio">0,00<span> €</span></span></li>
                    </ol>
                    <div class="moduloPizarra01__pie">
                        <a class="enlaceFlecha" href="#showroom-cb">Enlace en cuerda <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a>
                        <p class="moduloPizarra01__pieNota">Nota del pie.</p>
                    </div>
                </div>
            </section>

            <section class="banda fondoEscama" aria-labelledby="showroom-pizarra-eventos">
                <div class="banda__inner moduloPizarra01">
                    <div class="moduloPizarra01__cabeza">
                        <h2 class="moduloPizarra01__titulo" id="showroom-pizarra-eventos">moduloPizarra01<br />eventos</h2>
                        <p class="moduloPizarra01__nota">Variante de artículos.</p>
                    </div>
                    <div class="moduloPizarra01__lista">
                        <article class="moduloPizarra01__evento" aria-labelledby="showroom-evento-a">
                            <p class="moduloPizarra01__fecha">1 ene 2000</p>
                            <h3 class="moduloPizarra01__eventoTitulo" id="showroom-evento-a">Evento de ejemplo <span class="moduloPizarra01__etiqueta">Por completar</span></h3>
                            <p class="moduloPizarra01__texto">Texto del evento.</p>
                        </article>
                        <article class="moduloPizarra01__evento" aria-labelledby="showroom-evento-b">
                            <p class="moduloPizarra01__fecha">2000</p>
                            <h3 class="moduloPizarra01__eventoTitulo" id="showroom-evento-b">Otro evento</h3>
                            <p class="moduloPizarra01__texto">Texto del evento.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="showroom-bitacora__form" aria-labelledby="showroom-form-papel">
                <div class="artForm02 artForm02--papel">
                    <h2 id="showroom-form-papel">artForm02 · variante --papel (solo aspecto)</h2>
                    <div>
                        <div class="contenedor-form">
                            <form aria-label="Formulario de ejemplo">
                                <label for="showroom-papel-nombre">Nombre *</label>
                                <input type="text" id="showroom-papel-nombre" placeholder="Tu nombre" />
                                <div class="horizontal">
                                    <label for="showroom-papel-ok">Acepto las condiciones de ejemplo *</label>
                                    <input type="checkbox" id="showroom-papel-ok" />
                                </div>
                                <button class="boton" type="button">Enviar</button>
                            </form>
                        </div>
                        <div class="contenedor-info">
                            <h3>Texto lateral</h3>
                            <p>Párrafo de ejemplo del lateral del formulario.</p>
                        </div>
                    </div>
                </div>
            </section>

            <?php require app_path("includes/modulos/artLineaTiempo01.php"); ?>

            <!-- Recurso [Nombre]: artLineaTiempo02, cuerda arrastrable con GSAP en escritorio. -->
            <?php require app_path("includes/modulos/artLineaTiempo02.php"); ?>

            <?php require app_path("includes/modulos/artCarta01.php"); ?>

        </main>

        <?php require app_path("includes/es/footer.php"); ?>
    </body>
</html>
