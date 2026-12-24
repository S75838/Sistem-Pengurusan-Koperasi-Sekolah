
<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
$role = $_SESSION["role"] ?? "";

$menus = [
    "PRESIDEN" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "presiden.php"]
        ],
        "Pengurusan" => [
            ["label" => "Pengguna", "icon" => "fa-users", "url" => "#"],
            ["label" => "Murid", "icon" => "fa-user-graduate", "url" => "#"],
            ["label" => "Keahlian", "icon" => "fa-id-card", "url" => "#"],
            ["label" => "Mesyuarat", "icon" => "fa-calendar", "url" => "#"]
        ],
        "Laporan" => [
            ["label" => "Laporan Koperasi", "icon" => "fa-file-lines", "url" => "#"]
        ]
    ],

    "IBU_BAPA" => [
        "Utama" => [
            ["label" => "Dashboard", "icon" => "fa-house", "url" => "ibu-bapa.php"]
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
                   class="<?php echo $currentPage === $item["url"] ? 'active' : ''; ?>">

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
