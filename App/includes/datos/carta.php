<?php
// Carta de [Nombre]: fuente única de platos y precios para /es/carta y /eu/karta.
// Cada sección conserva el mismo id en los dos idiomas: lo usan los anclajes
// (#pintxos) y el libro de escritorio (src/assets/js/resources/_artCarta01.js).
// Cada plato: [nombre es, nombre eu, precio]. "numerada" muestra 1., 2., 3.…

return [
    [
        "id" => "pintxos",
        "es" => "Pintxos calientes",
        "eu" => "Pintxo beroak",
        "platos" => [
            ["Croquetón (jamón, hongos o bacalao)", "Kroketoia (urdaiazpikoa, onddoak edo bakailaoa)", "2,70"],
            ["Txipirón Pelayo", "Txipiroi Pelayo", "4,30"],
            ["Risotto de hongos", "Onddo-risottoa", "5,50"],
            ["Risotto de parmesano", "Parmesano-risottoa", "5,50"],
            ["Risotto de hongos y langostinos", "Onddo eta otarrainxka risottoa", "5,50"],
            ["Taco de bacalao encebollado", "Bakailao-takoa tipularekin", "6,00"],
            ["Brocheta de langostinos y txipirones Pelayo", "Otarrainxka eta txipiroi Pelayo brotxeta", "5,00"],
            [
                "Chupa Chups: langostino en tempura con salsa de parmesano",
                "Chupa Chups: otarrainxka tenpuran parmesano-saltsarekin",
                "6,50",
            ],
        ],
    ],
    [
        "id" => "raciones",
        "es" => "Raciones",
        "eu" => "Errazioak",
        "platos" => [
            ["Aceitunas", "Olibak", "2,50"],
            ["Ensaladilla rusa", "Errusiar entsalada", "8,50"],
            ["Bravas de la casa", "Etxeko patata brabak", "8,00"],
            ["Patatas fritas", "Patata frijituak", "5,00"],
            ["Patatas fritas con salsa de hongos", "Patata frijituak onddo-saltsarekin", "5,50"],
            ["Croqueta de jamón (5 unidades)", "Urdaiazpiko-kroketak (5 ale)", "13,90"],
            ["Calamares de la casa", "Etxeko kalamarrak", "10,00"],
            ["Tiras de pollo crujiente con salsa de hongos", "Oilasko kurruskari zerrendak onddo-saltsarekin", "8,50"],
            [
                "Chupa Chups: langostino en tempura con salsa de parmesano",
                "Chupa Chups: otarrainxka tenpuran parmesano-saltsarekin",
                "16,00",
            ],
            ["Tortilla de patata (entera)", "Patata-tortilla (osoa)", "18,50"],
            ["Tortilla de patata rellena (entera)", "Patata-tortilla betea (osoa)", "25,50"],
        ],
    ],
    [
        "id" => "tostas",
        "es" => "Tostas",
        "eu" => "Tostadak",
        "platos" => [
            ["De jamón con tumaca", "Urdaiazpikoarekin eta tomatearekin", "10,00"],
            [
                "De salmón ahumado, pimiento verde, cebolla, anchoa y vinagreta de la casa",
                "Izokin ketua, piper berdea, tipula, antxoa eta etxeko ozpin-olioa",
                "10,00",
            ],
            ["De foie, jamón y hongos", "Foie, urdaiazpiko eta onddoekin", "10,00"],
            [
                "De carpaccio de solomillo con virutas de foie y reducción de vino tinto",
                "Solomo-carpaccioa, foie txirbilak eta ardo beltzaren erredukzioa",
                "10,00",
            ],
            [
                "De carpaccio de solomillo con parmesano y vinagreta de miel y mostaza",
                "Solomo-carpaccioa, parmesanoa eta ezti eta ziape ozpin-olioa",
                "10,00",
            ],
        ],
    ],
    [
        "id" => "para-compartir",
        "es" => "Entrantes",
        "eu" => "Sarrerak",
        "platos" => [
            ["Jamón ibérico", "Urdaiazpiko iberikoa", "20,00"],
            ["Jamón ibérico con tumaca", "Urdaiazpiko iberikoa tomatearekin", "24,50"],
            ["Espárragos 2 salsas (mahonesa y vinagreta)", "Zainzuriak 2 saltsarekin (maionesa eta ozpin-olioa)", "12,50"],
            ["Espárragos rebozados con salsa de ajetes", "Zainzuri arrautzaztatuak baratxuri berde saltsarekin", "15,50"],
            ["Gambas frescas a la plancha", "Ganba freskoak plantxan", "19,00"],
            [
                "Carpaccio de solomillo con virutas de foie y reducción de vino tinto",
                "Solomo-carpaccioa foie txirbilekin eta ardo beltzaren erredukzioarekin",
                "19,00",
            ],
            [
                "Carpaccio de solomillo con parmesano y vinagreta de miel y mostaza",
                "Solomo-carpaccioa parmesanoarekin eta ezti eta ziape ozpin-olioarekin",
                "18,00",
            ],
        ],
    ],
    [
        "id" => "ensaladas",
        "es" => "Ensaladas",
        "eu" => "Entsaladak",
        "platos" => [
            [
                "Queso de cabra, pasas, frutos rojos y vinagreta de miel",
                "Ahuntz-gazta, mahaspasak, fruitu gorriak eta ezti-ozpin-olioa",
                "16,00",
            ],
            ["Templada de txipis y langostinos", "Txipiroi eta otarrainxka entsalada epela", "17,00"],
            ["Tomate y bonito", "Tomatea eta hegaluzea", "11,50"],
            ["Mixta de la casa", "Etxeko entsalada mistoa", "11,00"],
            [
                "Arroz, lechuga, jamón york, queso, maíz, cebolla y atún",
                "Arroza, letxuga, york urdaiazpikoa, gazta, artoa, tipula eta atuna",
                "11,50",
            ],
            [
                "Pollo a la plancha, lechuga, maíz, tomate y huevo cocido",
                "Oilaskoa plantxan, letxuga, artoa, tomatea eta arrautza egosia",
                "12,00",
            ],
            [
                "Pollo crujiente, lechuga, bacon, tomate, texturas de maíz y vinagreta",
                "Oilasko kurruskaria, letxuga, hirugiharra, tomatea, arto-testurak eta ozpin-olioa",
                "12,50",
            ],
        ],
    ],
    [
        "id" => "risotto",
        "es" => "Risotto",
        "eu" => "Risottoa",
        "platos" => [
            ["De hongos y langostinos", "Onddo eta otarrainxkekin", "17,00"],
            ["De bacalao", "Bakailaoarekin", "17,00"],
        ],
    ],
    [
        "id" => "pescados",
        "es" => "Pescados",
        "eu" => "Arrainak",
        "platos" => [
            ["Merluza a la plancha sobre cama de patata panadera", "Legatza plantxan, patata okin-erakoarekin", "17,00"],
            ["Merluza a la plancha con hongos y langostinos", "Legatza plantxan onddo eta otarrainxkekin", "20,50"],
            ["Bacalao a la portuguesa", "Bakailaoa portugaldar erara", "20,50"],
            ["Bacalao a la plancha con piperrada", "Bakailaoa plantxan piperradarekin", "19,50"],
            ["Txipirón a la plancha sobre cama de patata panadera", "Txipiroia plantxan, patata okin-erakoarekin", "19,50"],
        ],
    ],
    [
        "id" => "carnes",
        "es" => "Carnes",
        "eu" => "Haragiak",
        "platos" => [
            [
                "Solomillo con patatas fritas y pimientos del piquillo",
                "Solomoa patata frijitu eta piquillo piperrekin",
                "19,50",
            ],
            [
                "Solomillo al foie sobre cama de patata panadera y reducción de vino tinto",
                "Solomoa foiearekin, patata okin-erakoarekin eta ardo beltzaren erredukzioarekin",
                "20,50",
            ],
            [
                "Entrecot a la plancha con patatas fritas y ensalada verde",
                "Entrekota plantxan patata frijitu eta entsalada berdearekin",
                "20,50",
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
                "Mar y tierra: gambón plancha, merluza plancha, txipirón Pelayo, costilla de ternera, ensalada verde y patatas fritas",
                "Itsasoa eta lurra: ganba handia plantxan, legatza plantxan, txipiroi Pelayo, txahal-saihetsa, entsalada berdea eta patata frijituak",
                "17,00",
            ],
            [
                "Pechuga de pollo crujiente con ensalada verde y patatas fritas",
                "Oilasko-bular kurruskaria entsalada berde eta patata frijituekin",
                "11,50",
            ],
            [
                "Pechuga de pollo a la plancha con patatas fritas, croquetón de jamón y ensaladilla rusa",
                "Oilasko-bularra plantxan patata frijituekin, urdaiazpiko-kroketoiarekin eta errusiar entsaladarekin",
                "12,50",
            ],
            ["Alitas de pollo con patatas fritas y ensalada verde", "Oilasko-hegalak patata frijitu eta entsalada berdearekin", "11,50"],
            [
                "Filete de ternera a la plancha con huevo frito, patatas fritas y ensalada verde",
                "Txahal-xerra plantxan arrautza frijitu, patata frijitu eta entsalada berdearekin",
                "12,50",
            ],
            [
                "Escalope de ternera con patatas fritas y pimientos del piquillo",
                "Txahal-eskalopea patata frijitu eta piquillo piperrekin",
                "11,50",
            ],
            [
                "Lomo plancha con huevo frito, patatas fritas y pimientos del piquillo",
                "Lomoa plantxan arrautza frijitu, patata frijitu eta piquillo piperrekin",
                "12,50",
            ],
            [
                "Costilla de ternera a la plancha con ensalada verde y patatas fritas",
                "Txahal-saihetsa plantxan entsalada berde eta patata frijituekin",
                "14,50",
            ],
            ["Huevos rotos con jamón", "Arrautza apurtuak urdaiazpikoarekin", "11,00"],
            ["Huevos rotos con jamón y foie", "Arrautza apurtuak urdaiazpiko eta foiearekin", "12,50"],
            [
                "Huevos con jamón, tomate casero y patatas fritas",
                "Arrautzak urdaiazpikoarekin, etxeko tomatearekin eta patata frijituekin",
                "12,50",
            ],
        ],
    ],
    [
        "id" => "entre-pan",
        "es" => "Entre pan",
        "eu" => "Ogi artean",
        "platos" => [
            ["Hamburguesa grande de la casa", "Etxeko hanburgesa handia", "13,00"],
            [
                "Bocadillo de la casa: setas, bacon, pechuga de pollo a la plancha y huevo frito",
                "Etxeko ogitartekoa: perretxikoak, hirugiharra, oilasko-bularra plantxan eta arrautza frijitua",
                "10,00",
            ],
            [
                "Bocadillo de pechuga de pollo a la plancha, lechuga, tomate y mahonesa",
                "Ogitartekoa: oilasko-bularra plantxan, letxuga, tomatea eta maionesa",
                "10,50",
            ],
            [
                "Bocadillo de pollo crujiente, lechuga, mahonesa y queso",
                "Ogitartekoa: oilasko kurruskaria, letxuga, maionesa eta gazta",
                "10,50",
            ],
            ["Bocadillo de lomo a la plancha, queso y pimientos", "Ogitartekoa: lomoa plantxan, gazta eta piperrak", "10,50"],
            ["Bocadillo de bacon, setas y queso", "Ogitartekoa: hirugiharra, perretxikoak eta gazta", "10,50"],
            ["Bocadillo de jamón ibérico con tumaca", "Ogitartekoa: urdaiazpiko iberikoa tomatearekin", "10,50"],
            [
                "Bocadillo de jamón ibérico con tumaca y huevo frito",
                "Ogitartekoa: urdaiazpiko iberikoa tomatearekin eta arrautza frijituarekin",
                "10,50",
            ],
            [
                "Bocadillo Riberas: lomo a la plancha, bacon, queso y huevo",
                "Riberas ogitartekoa: lomoa plantxan, hirugiharra, gazta eta arrautza",
                "10,50",
            ],
            [
                "Bocadillo tortillas variadas: espárragos, langostinos, jamón, queso, setas, hongos, patatas, bacon, queso de cabra, parmesano, jamón york",
                "Tortilla askotariko ogitartekoa: zainzuriak, otarrainxkak, urdaiazpikoa, gazta, perretxikoak, onddoak, patatak, hirugiharra, ahuntz-gazta, parmesanoa, york urdaiazpikoa",
                "10,50",
            ],
            ["Sándwich mixto", "Sandwich mistoa", "6,50"],
            ["Sándwich mixto con huevo frito", "Sandwich mistoa arrautza frijituarekin", "7,50"],
            [
                "Sándwich de pechuga de pollo, lechuga, tomate, mahonesa y huevo frito",
                "Sandwicha: oilasko-bularra, letxuga, tomatea, maionesa eta arrautza frijitua",
                "8,50",
            ],
        ],
    ],
    [
        "id" => "txikis",
        "es" => "Para los txikis",
        "eu" => "Txikientzat",
        "platos" => [
            ["Pechuga de pollo a la plancha con patatas fritas", "Oilasko-bularra plantxan patata frijituekin", "8,50"],
            ["Lomo a la plancha con patatas fritas", "Lomoa plantxan patata frijituekin", "8,50"],
            ["Huevos fritos con patatas fritas", "Arrautza frijituak patata frijituekin", "8,50"],
        ],
    ],
];
