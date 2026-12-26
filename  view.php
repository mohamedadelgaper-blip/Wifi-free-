<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>سجل الزوار</title>
    <style>
        body { font-family: sans-serif; background: #1a1a1a; color: white; padding: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
        .card { background: #333; padding: 10px; border-radius: 8px; text-align: center; }
        .card img { width: 100%; height: auto; border-radius: 5px; }
        .info { font-size: 0.8em; color: #aaa; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>البيانات المسجلة</h1>
    <div class="grid">
        <?php
        // قراءة جميع الصور من المجلد وعرضها
        if ($handle = opendir('uploads/')) {
            while (false !== ($entry = readdir($handle))) {
                if ($entry != "." && $entry != "..") {
                    echo "<div class='card'>";
                    echo "<img src='uploads/$entry' alt='صورة الضحية'>";
                    echo "<div class='info'>$entry</div>";
                    echo "</div>";
                }
            }
            closedir($handle);
        } else {
            echo "<p>لا توجد صور حتى الآن.</p>";
        }
        ?>
    </div>
</body>
</html>