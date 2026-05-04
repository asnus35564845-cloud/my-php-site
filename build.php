<?php
// build.php
ob_start();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PHP結果表示</title>
</head>
<body>
    <h1>PHPで生成されたページ</h1>
    <p>現在の日時: <?php echo date('Y年m月d日 H:i:s'); ?></p>
    
    <?php
    // ここにあなたのPHP処理を書く場所
    $result = "Hello from PHP on WSL!";
    echo "<p>処理結果: $result</p>";
    ?>
</body>
</html>
<?php
// HTMLファイルとして保存
$content = ob_get_clean();
file_put_contents('index.html', $content);
echo "✅ index.html を生成しました！\n";
?>