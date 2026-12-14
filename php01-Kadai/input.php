<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>アンケート入力</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
  <header class="site-header">
    <h1 class="site-logo">アンケート集計</h1>
    <nav class="site-nav" aria-label="メインナビゲーション">
      <ul>
        <li><a href="input.php" aria-current="page">入力フォーム</a></li>
        <li><a href="read.php">登録一覧</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="content-panel" aria-labelledby="page-title">
      <p class="eyebrow">QUESTIONNAIRE</p>
      <h2 class="page-title" id="page-title">アンケート入力</h2>
      <p class="page-intro">各項目を入力して、アンケートを登録してください。簡易CSV形式のため、カンマ（,）は入力できません。</p>

      <form class="questionnaire-form" action="write.php" method="post">
        <div class="form-field">
          <label for="name">お名前</label>
          <input id="name" type="text" name="name" required>
        </div>
        <div class="form-field">
          <label for="mail">Email</label>
          <input id="mail" type="email" name="mail" required>
        </div>
        <div class="form-field">
          <label for="score">満足度</label>
          <select id="score" name="score" required>
            <option value="5">5 とても満足</option>
            <option value="4">4 満足</option>
            <option value="3">3 普通</option>
            <option value="2">2 やや不満</option>
            <option value="1">1 不満</option>
          </select>
        </div>
        <div class="form-field">
          <label for="comment">感想</label>
          <input id="comment" type="text" name="comment" required>
        </div>
        <div class="form-submit">
          <button class="primary-button" type="submit">送信する</button>
        </div>
      </form>

      <div class="page-actions">
        <a href="read.php">登録一覧を見る</a>
        <a href="index.php">トップページへ戻る</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <small>アンケート集計</small>
  </footer>
</body>
</html>
