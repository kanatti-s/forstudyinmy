
<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "このページはフォームからのみアクセスできます。";
    exit;
}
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
        $name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
        $password_raw = $_POST['password'] ?? '';
        $password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);

        // ユーザー名の重複チェック
$checkSql = "SELECT COUNT(*) FROM userlist WHERE name = :name";
$checkStmt = $pdo->prepare($checkSql);
$checkStmt->bindParam(':name', $Name, PDO::PARAM_STR);
$checkStmt->execute();
$count = $checkStmt->fetchColumn();

if ($count > 0) {
    echo "このユーザー名はすでに使われています。別の名前を選んでください。";
    echo '<a href="first.html">登録画面に戻る</a>';
    exit;
}


        $sql = "INSERT INTO userlist (name, password) VALUES (:name, :password)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $Name, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password_hashed, PDO::PARAM_STR);
        $stmt->execute();

        echo "登録を完了しました！ありがとうございます。";
        echo '<a href="index.html">ログイン画面に戻る</a>';

    } catch (PDOException $e) {
        echo "エラーが発生しました: " . $e->getMessage();
    }
} else {
    //POST以外のアクセスには405エラーを返す
    http_response_code(405);
    echo "このページはフォームからのみアクセスできます。";
}
?>