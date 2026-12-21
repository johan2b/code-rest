<?php
// Carta de [Nombre]: fuente única de platos y precios para /es/carta y /eu/karta.
// Cada sección conserva el mismo id en los dos idiomas: lo usan los anclajes
// (#pintxos) y el libro de escritorio (src/assets/js/resources/_artCarta01.js).
// Cada plato: [nombre es, nombre eu, precio]. "numerada" muestra 1., 2., 3.…
// Carta de ejemplo: platos y precios ficticios.

return [
    [
        "id" => "pintxos",
        "es" => "Pintxos calientes",
        "eu" => "Pintxo beroak",
        "platos" => [
            ["Croqueta casera (jamón o boletus)", "Etxeko kroketa (urdaiazpikoa edo boletusa)", "2,50"],
            ["Brocheta de gambas al ajillo", "Ganba-brotxeta baratxuriarekin", "4,00"],
            ["Tortilla de bacalao", "Bakailao-tortilla", "3,80"],
            ["Champiñón relleno de jamón", "Txanpinoi betea urdaiazpikoarekin", "3,20"],
            ["Mini hamburguesa con cebolla caramelizada", "Hanburgesa txikia tipula karamelizatuarekin", "4,50"],
            ["Pimiento relleno de carne", "Piper betea haragiarekin", "3,90"],
            ["Brocheta de pollo al curry", "Oilasko-brotxeta curryarekin", "4,20"],
            [
                "Langostino envuelto en pasta kataifi con mahonesa de lima",
                "Otarrainxka kataifi-orean bilduta, lima-maionesarekin",
                "5,80",
            ],
        ],
    ],
    [
        "id" => "raciones",
        "es" => "Raciones",
        "eu" => "Errazioak",
        "platos" => [
            ["Gildas (3 unidades)", "Gildak (3 ale)", "4,50"],
            ["Ensaladilla con ventresca", "Entsalada errusiarra hegaluze-sabelarekin", "9,00"],
            ["Patatas con alioli y salsa picante", "Patatak alioliarekin eta saltsa pikantearekin", "7,50"],
            ["Patatas fritas caseras", "Etxeko patata frijituak", "4,50"],
            ["Patatas fritas con huevo y pimentón", "Patata frijituak arrautza eta piperrautsarekin", "6,00"],
            ["Croquetas caseras (6 unidades)", "Etxeko kroketak (6 ale)", "12,00"],
            ["Rabas de calamar", "Txipiroi-rabak", "11,00"],
            ["Alitas de pollo con salsa barbacoa", "Oilasko-hegalak barbakoa-saltsarekin", "9,00"],
            [
                "Langostinos en tempura con salsa agridulce",
                "Otarrainxkak tenpuran saltsa gozo-mingotsarekin",
                "14,50",
            ],
            ["Tortilla de patata con cebolla (entera)", "Patata-tortilla tipularekin (osoa)", "16,00"],
            ["Tortilla de patata con pimientos (entera)", "Patata-tortilla piperrekin (osoa)", "19,00"],
        ],
    ],
    [
        "id" => "tostas",
        "es" => "Tostas",
        "eu" => "Tostadak",
        "platos" => [
            ["De anchoas con tomate rallado", "Antxoekin eta tomate birrinduarekin", "9,00"],
            [
                "De queso de cabra, cebolla caramelizada y nueces",
                "Ahuntz-gazta, tipula karamelizatua eta intxaurrak",
                "9,50",
            ],
            ["De lomo, pimiento verde y queso", "Lomoa, piper berdea eta gazta", "9,00"],
            [
                "De salmón ahumado, crema de queso, eneldo y alcaparras",
                "Izokin ketua, gazta-krema, aneta eta alkaparrak",
                "10,50",
            ],
            [
                "De setas salteadas, jamón y huevo de codorniz",
                "Perretxiko salteatuak, urdaiazpikoa eta galeper-arrautza",
                "10,00",
            ],
        ],
    ],
    [
        "id" => "para-compartir",
        "es" => "Entrantes",
        "eu" => "Sarrerak",
        "platos" => [
            ["Tabla de quesos", "Gazta-ohola", "16,00"],
            ["Tabla de embutidos ibéricos", "Hestebete iberikoen ohola", "18,50"],
            ["Pimientos del piquillo confitados", "Piquillo piper konfitatuak", "10,50"],
            ["Alcachofas a la plancha con jamón", "Orburuak plantxan urdaiazpikoarekin", "14,00"],
            ["Mejillones al vapor", "Muskuiluak lurrunetan", "12,00"],
            [
                "Pulpo a la brasa con parmentier de patata y pimentón",
                "Olagarroa txingarretan patata-parmentierrarekin eta piperrautsarekin",
                "21,00",
            ],
            [
                "Tartar de salmón con aguacate y vinagreta de soja",
                "Izokin-tartarra ahuakatearekin eta soja-ozpin-olioarekin",
                "17,50",
            ],
        ],
    ],
    [
        "id" => "ensaladas",
        "es" => "Ensaladas",
        "eu" => "Entsaladak",
        "platos" => [
            [
                "Burrata, tomate de temporada, pesto y piñones",
                "Burrata, sasoiko tomatea, pestoa eta pinaziak",
                "14,50",
            ],
            ["Templada de setas y langostinos", "Perretxiko eta otarrainxka entsalada epela", "15,50"],
            ["Tomate con ventresca y cebolleta", "Tomatea hegaluze-sabelarekin eta tipulinarekin", "13,00"],
            ["Verde con aceitunas y cebolla", "Entsalada berdea olibekin eta tipularekin", "8,50"],
            [
                "Pasta, lechuga, atún, huevo cocido, maíz y tomate",
                "Pasta, letxuga, atuna, arrautza egosia, artoa eta tomatea",
                "11,00",
            ],
            [
                "César con pollo a la plancha, picatostes y parmesano",
                "Zesar entsalada oilasko plantxan, ogi frijitu eta parmesanoarekin",
                "12,50",
            ],
            [
                "Quinoa, aguacate, garbanzos, pepino y vinagreta de limón",
                "Kinoa, ahuakatea, txitxirioak, pepinoa eta limoi-ozpin-olioa",
                "12,00",
            ],
        ],
    ],
    [
        "id" => "risotto",
        "es" => "Risotto",
        "eu" => "Risottoa",
        "platos" => [
            ["De setas y trufa", "Perretxiko eta trufarekin", "16,00"],
            ["De calabaza y queso azul", "Kalabaza eta gazta urdinarekin", "15,50"],
        ],
    ],
    [
        "id" => "pescados",
        "es" => "Pescados",
        "eu" => "Arrainak",
        "platos" => [
            ["Lubina a la plancha con verduras salteadas", "Lupia plantxan barazki salteatuekin", "18,50"],
            ["Rape en salsa verde con almejas", "Zapoa saltsa berdean txirlekin", "22,00"],
            ["Bacalao confitado con pisto", "Bakailao konfitatua pistoarekin", "19,00"],
            ["Salmón al horno con salsa de eneldo", "Izokina labean aneta-saltsarekin", "17,50"],
            ["Calamares en su tinta con arroz blanco", "Txipiroiak bere tintan arroz zuriarekin", "18,00"],
        ],
    ],
    [
        "id" => "carnes",
        "es" => "Carnes",
        "eu" => "Haragiak",
        "platos" => [
            [
                "Secreto ibérico con patatas fritas y pimientos asados",
                "Sekretu iberikoa patata frijitu eta piper erreekin",
                "18,00",
            ],
            [
                "Carrilleras de ternera estofadas con puré de patata",
                "Txahal-masailak estofatuak patata-purearekin",
                "19,50",
            ],
            [
                "Chuletón a la brasa con patatas fritas y ensalada verde (500 g)",
                "Txuleta txingarretan patata frijitu eta entsalada berdearekin (500 g)",
                "28,00",
            ],
        ],
    ],
    [
        "id" => "combinados",
        "es" => "Platos combinados",
        "eu" => "Plater konbinatuak",
        "numerada" => true,
        "platos" => [
            [
                "Del puerto: gambas a la plancha, rabas, merluza rebozada, ensalada verde y patatas fritas",
                "Portukoa: ganbak plantxan, txipiroi-rabak, legatza arrautzaztatua, entsalada berdea eta patata frijituak",
                "16,50",
            ],
            [
                "Pollo empanado con ensalada verde y patatas fritas",
                "Oilasko ogiztatua entsalada berde eta patata frijituekin",
                "11,00",
            ],
            [
                "Pechuga de pollo a la plancha con patatas fritas, croqueta casera y pimientos",
                "Oilasko-bularra plantxan patata frijituekin, etxeko kroketarekin eta piperrekin",
                "12,00",
            ],
            ["Salchichas con huevo frito y patatas fritas", "Saltxitxak arrautza frijitu eta patata frijituekin", "10,50"],
            [
                "Hamburguesa al plato con huevo frito, patatas fritas y ensalada verde",
                "Hanburgesa platerean arrautza frijitu, patata frijitu eta entsalada berdearekin",
                "12,00",
            ],
            [
                "Merluza rebozada con patatas fritas y ensalada verde",
                "Legatza arrautzaztatua patata frijitu eta entsalada berdearekin",
                "12,50",
            ],
            [
                "Lomo adobado con huevo frito, patatas fritas y pimientos asados",
                "Lomo ondua arrautza frijitu, patata frijitu eta piper erreekin",
                "12,00",
            ],
            [
                "Costillas de cerdo al horno con ensalada verde y patatas fritas",
                "Txerri-saihetsak labean entsalada berde eta patata frijituekin",
                "14,00",
            ],
            ["Huevos rotos con chistorra", "Arrautza apurtuak txistorrarekin", "10,50"],
            ["Huevos rotos con gulas y gambas", "Arrautza apurtuak gula eta ganbekin", "12,00"],
            [
                "Huevos fritos con chorizo, pimientos y patatas fritas",
                "Arrautza frijituak txorizoarekin, piperrekin eta patata frijituekin",
                "11,50",
            ],
        ],
    ],
    [
        "id" => "entre-pan",
        "es" => "Entre pan",
        "eu" => "Ogi artean",
        "platos" => [
            ["Hamburguesa de ternera con queso y bacon", "Txahal-hanburgesa gazta eta hirugiharrarekin", "12,50"],
            [
                "Bocadillo completo: lomo, pimientos asados, queso y huevo frito",
                "Ogitarteko osoa: lomoa, piper erreak, gazta eta arrautza frijitua",
                "9,50",
            ],
            [
                "Bocadillo de pollo a la plancha, lechuga, tomate y alioli",
                "Ogitartekoa: oilaskoa plantxan, letxuga, tomatea eta alioli",
                "9,50",
            ],
            [
                "Bocadillo de pollo empanado, lechuga y salsa de yogur",
                "Ogitartekoa: oilasko ogiztatua, letxuga eta jogurt-saltsa",
                "9,50",
            ],
            ["Bocadillo de calamares", "Txipiroi-ogitartekoa", "9,00"],
            ["Bocadillo de tortilla de patata", "Patata-tortilla ogitartekoa", "7,50"],
            ["Bocadillo de jamón serrano con tomate", "Ogitartekoa: urdaiazpiko serranoa tomatearekin", "9,00"],
            [
                "Bocadillo de jamón serrano con tomate y queso manchego",
                "Ogitartekoa: urdaiazpiko serranoa tomatearekin eta Mantxako gaztarekin",
                "10,00",
            ],
            [
                "Bocadillo vegetal: lechuga, tomate, espárragos, huevo cocido y mahonesa",
                "Ogitarteko begetala: letxuga, tomatea, zainzuriak, arrautza egosia eta maionesa",
                "8,50",
            ],
            [
                "Bocadillo de tortilla al gusto: patata, setas, jamón, queso, espinacas, gambas, chorizo o atún",
                "Tortilla-ogitartekoa nahi bezala: patata, perretxikoak, urdaiazpikoa, gazta, espinakak, ganbak, txorizoa edo atuna",
                "9,00",
            ],
            ["Sándwich de jamón york y queso", "York urdaiazpiko eta gazta sandwicha", "5,50"],
            ["Sándwich de jamón york y queso con huevo", "York urdaiazpiko eta gazta sandwicha arrautzarekin", "6,50"],
            [
                "Sándwich club: pollo, bacon, lechuga, tomate, huevo y mahonesa",
                "Club sandwicha: oilaskoa, hirugiharra, letxuga, tomatea, arrautza eta maionesa",
                "9,00",
            ],
        ],
    ],
    [
        "id" => "txikis",
        "es" => "Para los txikis",
        "eu" => "Txikientzat",
        "platos" => [
            ["Nuggets de pollo con patatas fritas", "Oilasko-nuggetak patata frijituekin", "8,00"],
            ["Macarrones con tomate y queso", "Makarroiak tomate eta gaztarekin", "7,50"],
            ["Mini hamburguesa con patatas fritas", "Hanburgesa txikia patata frijituekin", "8,00"],
        ],
    ],
];
