<?php // Gambar gerbang sekolah. Warna langit, gunung, dan gelapnya malam diatur dari situs.css (.pagi .siang .sore .malam) ?>
<svg class="gerbang" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMax slice" role="img" aria-label="Gambar gerbang SD Negeri 1 Sumampir berdinding hijau dengan Gunung Slamet di belakangnya">
    <defs><linearGradient id="gelap" x2="0" y2="1"><stop offset=".05" stop-color="#0b1338" stop-opacity="0" /><stop offset=".35" stop-color="#0b1338" /></linearGradient></defs>
    <g>
        <circle class="surya" cx="1270" cy="250" r="52" />
        <path class="gunung" d="M-500 730C280 650 540 500 730 372Q762 350 790 362Q815 372 848 352C1040 470 1310 650 2100 710V900H-500Z" />
        <path class="gunung-sisi" d="M848 352C1040 470 1310 650 2100 710V900H980C960 700 900 520 822 366Z" />
        <path class="bukit" d="M-500 660C160 590 330 610 520 640S980 560 1180 600S1500 580 2100 630V900H-500Z" />

        <g fill="#7a4a2c"><path d="M68 830L82 680H104L120 830Z" /><path d="M1452 830L1462 590H1480L1494 830Z" /></g>
        <g transform="translate(-60 120)"><path fill="#2c6b34" d="M30 560C10 480 70 440 100 430C110 370 210 360 230 420C290 430 310 510 270 560C250 620 60 630 30 560Z" />
        <path fill="#4b8f43" d="M60 510C60 460 110 440 130 440C150 400 210 410 215 450C190 440 160 460 150 490C120 480 80 490 60 510Z" /></g>
        <path fill="#2c6b34" d="M1370 590C1350 530 1390 500 1420 490C1440 440 1530 450 1540 500C1590 520 1590 600 1540 620C1490 640 1390 640 1370 590Z" />

        <rect x="150" y="610" width="1300" height="220" fill="#178050" />
        <rect x="150" y="760" width="1300" height="70" fill="#0d6443" />
        <rect x="150" y="610" width="1300" height="16" fill="#084a31" opacity=".55" />
        <path fill="#a8492f" d="M100 620L190 515H1410L1500 620Z" />
        <path fill="none" stroke="#7f3220" stroke-width="4" d="M172 536H1428M154 557H1446M136 578H1464M118 599H1482" />
        <path fill="#c8623f" d="M190 509H1410V521H190Z" />

        <path fill="#0d6443" d="M640 610L800 490L960 610V830H640Z" />
        <path fill="#c8623f" d="M800 440L1050 606L1030 628L800 476L570 628L550 606Z" />
        <path fill="#8d3a25" d="M800 476L1030 628L1016 636L800 496L584 636L570 628Z" />
        <circle cx="800" cy="556" r="21" fill="#2aa3dd" stroke="#fcfdfb" stroke-width="4" />
        <path fill="#fcfdfb" d="M788 562Q800 548 812 562L800 570Z" />

        <g fill="#a9aba4"><rect x="596" y="566" width="54" height="264" /><rect x="950" y="566" width="54" height="264" /></g>
        <g fill="#83857f"><rect x="634" y="566" width="16" height="264" /><rect x="988" y="566" width="16" height="264" /></g>
        <g fill="#c9cbc4"><rect x="586" y="552" width="74" height="18" /><rect x="940" y="552" width="74" height="18" /></g>

        <g fill="#d8c94e"><rect x="-500" y="782" width="1096" height="48" /><rect x="1004" y="782" width="1096" height="48" /></g>
        <path fill="none" stroke="#24302b" stroke-width="5" d="M-500 744H596M-500 766H596M1004 744H2100M1004 766H2100" />
        <path fill="none" stroke="#24302b" stroke-width="5" stroke-dasharray="5 27" stroke-dashoffset="0" d="M-500 763H596M1004 763H2100" style="stroke-width:40" />
        <path fill="#c7bda8" d="M-500 830H2100V900H-500Z" />
        <path fill="#e2dac8" d="M650 830H950L1060 900H540Z" />

        <rect class="gelap" x="-500" y="430" width="2600" height="470" />

        <g class="jendela"><?php foreach (array(200, 320, 440, 1050, 1170, 1290) as $x): ?><path d="M<?php echo $x; ?> 645h82v82h-82z" /><?php endforeach; ?></g>
        <path fill="none" stroke="#fcfdfb" stroke-width="6" d="<?php foreach (array(200, 320, 440, 1050, 1170, 1290) as $x) echo "M$x 645h82v82h-82zM" . ($x + 41) . ' 645v82'; ?>" />

        <rect x="250" y="688" width="270" height="122" fill="#1f2523" stroke="#b9a349" stroke-width="7" />
        <g fill="#ffc928" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif" font-weight="700">
            <text x="385" y="746" font-size="19.500">SD NEGERI 1 SUMAMPIR</text>
            <text x="385" y="780" font-size="15">KEC. PURWOKERTO UTARA</text>
        </g>

        <path class="halaman-dalam" d="M650 640H950V830H650Z" />
        <g class="daun kiri"><path d="M654 700Q730 664 798 700V826H654Z" /><path d="M672 692V826M694 684V826M716 680V826M738 680V826M760 684V826M782 692V826M654 770H798" /></g>
        <g class="daun kanan"><path d="M802 700Q870 664 946 700V826H802Z" /><path d="M818 692V826M840 684V826M862 680V826M884 680V826M906 684V826M928 692V826M802 770H946" /></g>
        <rect x="600" y="586" width="400" height="60" fill="#1f2523" />
        <text x="800" y="628" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif" font-weight="700" font-size="31" fill="#ffc928">SD NEGERI 1 SUMAMPIR</text>

        <path fill="#e9ece8" d="M1127 392H1134V826H1127Z" /><circle cx="1130.500" cy="388" r="7" fill="#ffc928" />
        <g class="bendera"><path fill="#d5344a" d="M1134 400C1170 388 1200 414 1244 400V434C1200 448 1170 422 1134 434Z" /><path fill="#fcfdfb" d="M1134 434C1170 422 1200 448 1244 434V468C1200 482 1170 456 1134 468Z" /></g>
    </g>
</svg>
