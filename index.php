<?php
session_start();

if (($_SERVER["REQUEST_METHOD"]) === "POST") {
    $pdo = new PDO("mysql:host=localhost;dbname=database1;charset=utf8", "root", "Scarz23Shinami!");
    
    $name =($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $designationPassword = $_POST["pass"] ?? "";
    
    //　ユーザー認証
    $sql = "SELECT * FROM userlist WHERE name = :name";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ($designationPassword === "1234") {
        $_SESSION['name'] = $name;
        header('Location:subjectchoice.html');
        exit;

    } else {
        echo "指定パスワードまたはユーザー名またはパスワードが間違っています。";
        echo '<a href="index.html">ログイン画面に戻る</a>';
    exit;
    }
    }
}
?>