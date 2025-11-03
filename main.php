<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // データベース接続情報
    $host = 'localhost';
    $dbname = 'database1';
    $user = 'root';
    $password = 'Scarz23Shinami!';
try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // POSTされたデータを安全に取得
        $subject = htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8');
        $kind = htmlspecialchars($_POST['kind'] ?? '', ENT_QUOTES, 'UTF-8');
        $text = htmlspecialchars($_POST['text'] ?? '', ENT_QUOTES, 'UTF-8');
        $fileexplain= htmlspecialchars($_POST['fileexplain'] ?? '', ENT_QUOTES, 'UTF-8');
        $file = htmlspecialchars($_POST['file']?? '', ENT_QUOTES, 'UTF-8'); 
        $name=$_SESSION['name'];

        $sql = "INSERT INTO main (subject, kind, text, fileexplain, file, name) VALUES (:subject, :kind, :text, :fileexplain, :file, :name)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':subject', $subject, PDO::PARAM_STR);
        $stmt->bindParam(':kind', $kind, PDO::PARAM_STR);
        $stmt->bindParam(':text', $text, PDO::PARAM_STR);
        $stmt->bindParam(':fileexplain', $fileexplain, PDO::PARAM_STR);
        $stmt->bindParam(':file', $file, PDO::PARAM_STR);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);

        $stmt->execute();

        echo "感想を送信しました！ありがとうございます。";
        echo '<a href="main.html">戻る</a>';
        echo "あ、$file$name";
    exit;
    } catch (PDOException $e) {
        echo "エラーが発生しました: " . $e->getMessage();
    }
} else {
    //POST以外のアクセスには405エラーを返す
    http_response_code(405);
    echo "このページはフォームからのみアクセスできます。";
}
?>