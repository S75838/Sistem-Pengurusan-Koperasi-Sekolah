
<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
$role = $_SESSION["role"] ?? "";

$menus = [

    "president" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "../dashboards/presiden.php"]
        ],
        "Pengurusan" => [
            ["label" => "Pengguna", "icon" => "fa-users", "url" => "../pages/senarai-pengguna.php"],
            ["label" => "Murid", "icon" => "fa-user-graduate", "url" => "#"],
            ["label" => "Keahlian", "icon" => "fa-id-card", "url" => "#"],
            ["label" => "Mesyuarat", "icon" => "fa-calendar", "url" => "#"]
        ],
        "Laporan" => [
            ["label" => "Laporan Koperasi", "icon" => "fa-file-lines", "url" => "#"]
        ]
    ],

    "secretary" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "setiausaha.php"]
        ],
        "Pengurusan" => [
            ["label" => "Mesyuarat", "icon" => "fa-calendar", "url" => "#"],
            ["label" => "Minit Mesyuarat", "icon" => "fa-file-lines", "url" => "#"]
        ]
    ],

   
    "treasurer" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "../dashboards/bendahari.php"]
        ],
        "Pengurusan Keahlian" => [
            ["label" => "Senarai Keahlian", "icon" => "fa-users", "url" => "../pages/senarai-keahlian.php"]
        ],
        "Pengurusan Kewangan" => [
            ["label" => "Yuran", "icon" => "fa-coins", "url" => "#"],
            ["label" => "Dividen", "icon" => "fa-chart-column", "url" => "#"],
            ["label" => "Laporan Kewangan", "icon" => "fa-file-lines", "url" => "#"]
        ]
    ],


    "committee" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "ajk.php"]
        ]
    ],

    "staff" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "staf.php"]
        ]
    ],

    
    "teacher" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "../dashboards/guru.php"]
        ],
        "Akaun" => [
            ["label" => "Profil Saya", "icon" => "fa-user-pen", "url" => "../pages/profil.php"]
        ],
        "Rekod Koperasi" => [
            ["label" => "Keahlian", "icon" => "fa-id-card", "url" => "#"],
            ["label" => "Yuran", "icon" => "fa-coins", "url" => "#"],
            ["label" => "Dividen", "icon" => "fa-chart-column", "url" => "#"]
        ]
    ],


    "parent" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "../dashboards/ibu-bapa.php"]
        ],
        "Akaun" => [
            ["label" => "Profil Saya", "icon" => "fa-user-pen", "url" => "../pages/profil.php"]
        ],
        "Pengurusan Anak" => [
            ["label" => "Maklumat Anak", "icon" => "fa-child", "url" => "../pages/tambah-anak.php"]
        ],
        "Rekod Koperasi" => [
            ["label" => "Keahlian", "icon" => "fa-id-card", "url" => "#"],
            ["label" => "Yuran", "icon" => "fa-coins", "url" => "#"],
            ["label" => "Dividen", "icon" => "fa-chart-column", "url" => "#"]
        ]
    ]

];

$roleMenus = $menus[$role] ?? [];
?>

<aside class="sidebar">

    <div class="sidebar-brand">
        <img src="../assets/images/logo-koperasi.png"
             alt="Logo Koperasi">

        <div>
            <h3>Koperasi SMKTM2</h3>
            <p>Sistem Pengurusan</p>
        </div>
    </div>

    <nav class="sidebar-menu">

        <?php foreach ($roleMenus as $section => $items): ?>

            <p><?php echo htmlspecialchars($section); ?></p>

            <?php foreach ($items as $item): ?>

                <a href="<?php echo htmlspecialchars($item["url"]); ?>"
                   class="<?php echo $currentPage === basename($item["url"]) ? 'active' : ''; ?>">

                    <i class="fa-solid <?php echo htmlspecialchars($item["icon"]); ?>"></i>

                    <span>
                        <?php echo htmlspecialchars($item["label"]); ?>
                    </span>

                </a>

            <?php endforeach; ?>

        <?php endforeach; ?>

    </nav>

    <div class="sidebar-logout">
        <a href="../pages/logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Log Keluar</span>
        </a>
    </div>

</aside>
