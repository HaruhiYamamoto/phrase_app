<?php
session_start();


if (!isset($_SESSION['phrases'])) {
  $_SESSION['phrases'] = [];
}


if (!empty($_POST['text'])) {
  $text = htmlspecialchars($_POST['text'], ENT_QUOTES, 'UTF-8');
  $_SESSION['phrases'][] = $text;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>フレーズ管理WEBアプリ</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
  <h1>フレーズ管理WEBアプリ</h1>
</header>

<main>


  <section class="input-area">
    <h2>フレーズ登録</h2>
    <form method="post">
      <input type="text" name="text" placeholder="コピーしたいフレーズ" required>
      <button type="submit">登録</button>
    </form>
  </section>


  <section class="history">
    <h2>フレーズ一覧</h2>

    <?php foreach ($_SESSION['phrases'] as $phrase): ?>
      <div class="history-item">
        <p class="phrase-text"><?= $phrase ?></p>
        <div class="buttons">
          <button type="button">お気に入り</button>
          <button type="button">再コピー</button>
        </div>
      </div>
    <?php endforeach; ?>

  </section>

</main>

</body>
</html>
