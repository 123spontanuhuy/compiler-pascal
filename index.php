<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pascal Compiler (Web Version)</title>

    <style>
    :root {
        --bg: #f7f7f7;
        --text: #222;
        --textarea-bg: #ffffff;
        --textarea-border: #ccc;
        --btn-bg: #007bff;
        --btn-hover: #0056cc;
        --output-bg: #111;
        --output-text: #0f0;
        --card-bg: #fff;
    }

    body.dark {
        --bg: #1e1e1e;
        --text: #f5f5f5;
        --textarea-bg: #2b2b2b;
        --textarea-border: #555;
        --btn-bg: #0d6efd;
        --btn-hover: #0a58ca;
        --output-bg: #000;
        --output-text: #0f0;
        --card-bg: #2a2a2a;
    }

    body {
        background: var(--bg);
        color: var(--text);
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        transition: background 0.3s, color 0.3s;
        font-size: 18px; /* Default desktop */
    }

    .container {
        width: 90%;
        max-width: 900px;
        margin: auto;
        padding: 20px;
    }

    h2 {
        text-align: center;
        margin-top: 25px;
        font-size: 26px;
    }

    .top-bar {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 10px;
    }

    .mode-toggle {
        background: var(--btn-bg);
        color: white;
        padding: 10px 20px;
        border: none;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
    }

    textarea {
        width: 100%;
        min-height: 280px;
        padding: 12px;
        font-size: 16px;
        font-family: Consolas, monospace;
        background: var(--textarea-bg);
        color: var(--text);
        border-radius: 8px;
        border: 1px solid var(--textarea-border);
        box-sizing: border-box;
        transition: 0.3s;
    }

    .run-btn {
        width: 100%;
        background: var(--btn-bg);
        padding: 14px;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 18px;
        cursor: pointer;
        margin-top: 15px;
        transition: 0.2s;
    }

    .run-btn:hover {
        background: var(--btn-hover);
    }

    .output-title {
        margin-top: 30px;
        font-size: 22px;
        font-weight: bold;
    }

    .output-box {
        margin-top: 10px;
        padding: 15px;
        background: var(--output-bg);
        color: var(--output-text);
        font-family: monospace;
        font-size: 17px;
        border-radius: 6px;
        overflow-x: auto;
        white-space: pre-wrap;
    }

    /* =======================
       📱 TABLET SCREEN
       ======================= */
    @media screen and (max-width: 768px) {
        body { font-size: 20px; }
        textarea { min-height: 330px; font-size: 19px; }
        .run-btn { padding: 16px; font-size: 20px; }
        .output-box { font-size: 19px; padding: 18px; }
        h2 { font-size: 28px; }
        .mode-toggle { font-size: 18px; padding: 12px 22px; }
    }

    /* =======================
       📱📱 MOBILE SCREEN
       ======================= */
    @media screen and (max-width: 450px) {
        body { font-size: 100px; }
        textarea { min-height: 400px; font-size: 100px; }
        .run-btn { padding: 18px; font-size: 100px; }
        .output-box { font-size: 100px; }
        h2 { font-size: 30px; }
        .mode-toggle { font-size: 100px; padding: 14px 26px; }
    }
</style>

</head>
<body>

<div class="container">

    <div class="top-bar">
        <button id="modeButton" class="mode-toggle">🌙 Dark Mode</button>
    </div>

    <h2>Pascal Online Compiler</h2>

    <form method="POST">
        <textarea name="code" placeholder="Write your Pascal code here..."><?=
            !empty($_POST['code']) ? htmlspecialchars($_POST['code']) : ""
        ?></textarea>

        <button type="submit" class="run-btn">Run Pascal Code</button>
    </form>

    <?php
    if (!empty($_POST['code'])) {

        // Simpan kode Pascal sementara
        $tempFile = "temp_source.pas";
        file_put_contents($tempFile, $_POST['code']);

        echo "<div class='output-title'>Output:</div>";

        // Set variabel agar pascal.php tahu file sumbernya
        $pascal_source_file = $tempFile;

        // Tangkap output interpreter
        ob_start();
        include "pascal.php";
        $output = ob_get_clean();

        echo "<div class='output-box'>" . htmlspecialchars($output) . "</div>";
    }
    ?>

</div>

<script>
    // ==========================
    // Dark Mode / Light Mode
    // ==========================

    const body = document.body;
    const btn = document.getElementById("modeButton");

    // cek apakah ada preferensi dari localStorage
    if (localStorage.getItem("theme") === "dark") {
        body.classList.add("dark");
        btn.textContent = "☀️ Light Mode";
    }

    btn.addEventListener("click", () => {
        body.classList.toggle("dark");

        if (body.classList.contains("dark")) {
            btn.textContent = "☀️ Light Mode";
            localStorage.setItem("theme", "dark");
        } else {
            btn.textContent = "🌙 Dark Mode";
            localStorage.setItem("theme", "light");
        }
    });
</script>

</body>
</html>
