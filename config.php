<?php
/*
 * Service Information System - Config & Monochrome Layout (config.php)
 * Establishes one PDO connection named $pdo and provides shared B&W minimalist helpers.
 */

$dbHost = '127.0.0.1';
$dbName = 'sumlay2450116';
$dbUser = 'sumlay2450116';
$dbPass = 'sumlay2450116';
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database connection failed. Please import database.sql into MySQL (service_db).';
    exit;
}

function escapeHtml($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function parsePositiveId($raw): ?int
{
    $text = trim((string)$raw);
    if ($text === '' || !ctype_digit($text)) {
        return null;
    }
    $id = (int)$text;
    return $id > 0 ? $id : null;
}

function renderPageTop(string $pageTitle): void
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escapeHtml($pageTitle); ?> | Service Information System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bgCanvas: #FFFFFF;
            --bgSurface: #F4F4F5;
            --inkPrimary: #09090B;
            --inkMuted: #52525B;
            --lineSubtle: #E4E4E7;
            --lineStrong: #18181B;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: 'DM Sans', system-ui, sans-serif; background: var(--bgCanvas); color: var(--inkPrimary); line-height: 1.55; }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 2px solid var(--lineStrong); outline-offset: 2px; }
        .topNav { border-bottom: 1.5px solid var(--lineStrong); background: var(--bgCanvas); }
        .container { width: min(1040px, 100%); margin: 0 auto; padding: 0 1.25rem; }
        .topNavRow { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.95rem 0; }
        .brandTitle { font-family: 'Space Grotesk', system-ui, sans-serif; font-weight: 700; font-size: 1.02rem; }
        .navLinks { display: flex; flex-wrap: wrap; gap: 1rem; font-family: 'Space Grotesk', system-ui, sans-serif; font-size: 0.9rem; font-weight: 600; }
        .navLinks a:hover { text-decoration: underline; text-underline-offset: 4px; }
        .mainWrap { padding: 2.2rem 0 3.2rem; }
        .pageHeaderBar { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--lineSubtle); margin-bottom: 1.65rem; }
        .pageTitle { margin: 0; font-family: 'Space Grotesk', system-ui, sans-serif; font-size: clamp(1.6rem, 3.2vw, 2.25rem); letter-spacing: -0.03em; line-height: 1.1; }
        .subtitleText { margin: 0.45rem 0 0; color: var(--inkMuted); font-size: 0.95rem; }
        .contentCard { border: 1.5px solid var(--lineStrong); background: var(--bgCanvas); padding: 1.5rem; }
        .tableWrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.94rem; }
        th, td { text-align: left; padding: 0.85rem 0.75rem; border-bottom: 1px solid var(--lineSubtle); }
        th { font-family: 'Space Grotesk', system-ui, sans-serif; font-weight: 700; background: var(--bgSurface); border-bottom: 1.5px solid var(--lineStrong); }
        tr:last-child td { border-bottom: 0; }
        .rowActions { display: flex; flex-wrap: wrap; gap: 0.45rem; }
        .btnPrimary, .btnOutline, .actionLink { display: inline-flex; align-items: center; justify-content: center; font-family: 'Space Grotesk', system-ui, sans-serif; font-weight: 600; border: 1.5px solid var(--lineStrong); cursor: pointer; transition: background-color 140ms ease, color 140ms ease; }
        .btnPrimary { background: var(--inkPrimary); color: var(--bgCanvas); padding: 0.65rem 1.15rem; font-size: 0.9rem; }
        .btnPrimary:hover { background: var(--bgCanvas); color: var(--inkPrimary); }
        .btnOutline { background: var(--bgCanvas); color: var(--inkPrimary); padding: 0.65rem 1.15rem; font-size: 0.9rem; }
        .btnOutline:hover { background: var(--inkPrimary); color: var(--bgCanvas); }
        .actionLink { padding: 0.3rem 0.65rem; font-size: 0.82rem; border-width: 1px; }
        .actionLink:hover { background: var(--inkPrimary); color: var(--bgCanvas); }
        .formGrid { display: grid; gap: 1.1rem; max-width: 560px; }
        .fieldGroup { display: flex; flex-direction: column; gap: 0.35rem; }
        .fieldLabel { font-family: 'Space Grotesk', system-ui, sans-serif; font-weight: 600; font-size: 0.9rem; }
        .fieldInput { width: 100%; padding: 0.65rem 0.8rem; border: 1.5px solid var(--lineStrong); background: var(--bgCanvas); font: inherit; }
        .errorBox { border: 1.5px solid var(--lineStrong); background: var(--bgSurface); padding: 1rem 1.15rem; margin-bottom: 1.25rem; }
        .errorBox p { margin: 0 0 0.45rem; font-weight: 700; }
        .errorBox ul { margin: 0; padding-left: 1.2rem; }
        .detailList { margin: 0; display: grid; gap: 0.8rem; }
        .detailRow { display: grid; grid-template-columns: 180px minmax(0, 1fr); gap: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--lineSubtle); }
        .detailRow:last-child { border-bottom: 0; padding-bottom: 0; }
        .detailRow dt { font-family: 'Space Grotesk', system-ui, sans-serif; font-weight: 700; }
        .detailRow dd { margin: 0; color: var(--inkMuted); }
        .actionRow { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.4rem; }
        .emptyState { margin: 0; color: var(--inkMuted); padding: 1rem 0; }
        @media (max-width: 640px) { .detailRow { grid-template-columns: 1fr; gap: 0.25rem; } }
    </style>
</head>
<body>
    <header class="topNav">
        <div class="container topNavRow">
            <a class="brandTitle" href="index.php">Service Information System</a>
            <nav class="navLinks" aria-label="System navigation">
                <a href="index.php">Records</a>
                <a href="create.php">Add New</a>
                <a href="../../mini-projects.php">Back to Sumlay</a>
            </nav>
        </div>
    </header>
    <main class="container mainWrap">
    <?php
}

function renderPageBottom(): void
{
    ?>
    </main>
</body>
</html>
    <?php
}
