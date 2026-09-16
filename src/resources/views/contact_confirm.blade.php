@extends('layouts.common')

@section('css')
  @vite(['resources/css/contactConfirm.css'])
@endsection

@section('content')
<div class="page-content">
  <h1>お問い合わせ内容の確認</h1>

  <div class="contact-confirm">
    <form method="POST" action="{{ route('contact.comp') }}">
    @csrf

      <table>
        <tr>
          <th>名前</th>
          <td>{{ $name }}</td>
          <input type="hidden" name="name" value="{{ $name }}">
        </tr>
        <tr>
          <th>メールアドレス</th>
          <td>{{ $email }}</td>
          <input type="hidden" name="email" value="{{ $email }}">
        </tr>
        <tr>
          <th>電話番号</th>
          <td>{{ $tel }}</td>
          <input type="hidden" name="tel" value="{{ $tel }}">
        </tr>
        <tr>
          <th>内容</th>
          <td>{{ $content }}</td>
          <input type="hidden" name="content" value="{{ $content }}">
        </tr>
      </table>
      <div class="comp-btn">
        <button type="submit">送信</button>
      </div>
    </form>
  </div>
</div>

@endsection