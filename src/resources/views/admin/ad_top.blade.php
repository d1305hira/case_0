<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @vite('resources/css/admin.css')
  <title>管理ページ</title>
</head>
<body>
  <div class="admin-container">
    <h1>管理ページ</h1>
    <h2>問い合わせ一覧</h2>

    <div class="admin-table-wrapper">
      <table class="admin-table">
        <thead>
          <tr>
            <th>問い合わせ番号</th>
            <th>名前</th>
            <th>メールアドレス</th>
            <th>電話番号</th>
            <th>問い合わせ内容</th>
            <th>作成日</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contacts as $contact)
          <tr>
            <td>{{ $contact->id }}</td>
            <td>{{ $contact->name }}</td>
            <td>{{ $contact->email }}</td>
            <td>{{ $contact->tel }}</td>
            <td>{{ $contact->content }}</td>
            <td>{{ $contact->created_at }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>