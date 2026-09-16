@extends('layouts.common')

@section('css')
  @vite(['resources/css/contact.css'])
@endsection

@section('content')
<div class="page-con">
  <h1 class="top">お問い合わせ</h1>
  <p>制作のご依頼やご相談など、お気軽にお問い合わせください。</p>

  <div class="each-con">
    <form action="{{ route('contact.confirm') }}" method="post">
      @csrf
      <div class="form-group">
        <table>
          <tr class="form-con-name">
            <td class="left">
              <label for="name">お名前 <span class="badge-required">必須</span></label>
            </td>
            <td class="right">
              <input type="text" id="name" class="input-name" name="name" value="{{ old('name') }}" placeholder="山田 太郎">
              @error('name')
                <span class="error">{{ $message }}</span>
              @enderror
            </td>
          </tr>

          <tr class="form-con-mail">
            <td class="left">
              <label>メールアドレス <span class="badge-required">必須</span></label>
            </td>
            <td class="right">
              <div class="input-group">
                <input type="text" class="email_domain" name="email_domain" value="{{ old('email_domain') }}" placeholder="sample">
                <span class="at-mark">@</span>
                <input type="text" class="email_tld" name="email_tld" value="{{ old('email_tld') }}" placeholder="sample.com">
              </div>
              @if ($errors->hasAny(['email_domain', 'email_tld','email']))
                <span class="error">
                  {{ $errors->first('email_domain') ?: ($errors->first('email_tld') ?: $errors->first('email')) }}
                </span>
              @endif
            </td>
          </tr>

          <tr class="form-con-tel">
            <td class="left">
              <label>お電話番号</label>
            </td>
            <td class="right">
              <div class="input-group">
                <input type="tel" class="tel1" name="tel1" value="{{ old('tel1') }}" placeholder="012">
                <span class="hyphen">-</span>
                <input type="tel" class="tel2" name="tel2" value="{{ old('tel2') }}" placeholder="3456">
                <span class="hyphen">-</span>
                <input type="tel" class="tel3" name="tel3" value="{{ old('tel3') }}" placeholder="7890">
              </div>
              @if ($errors->hasAny(['tel1', 'tel2', 'tel3', 'tel_raw', 'tel']))
                <span class="error">
                  {{ $errors->first('tel1') ?: ($errors->first('tel2') ?: ($errors->first('tel3') ?: ($errors->first('tel_raw') ?: $errors->first('tel')))) }}
                </span>
              @endif
            </td>
          </tr>

          <tr class="form-con-detail">
            <td class="left">
              <label for="content">お問い合わせ詳細 <span class="badge-required">必須</span></label>
            </td>
            <td class="right">
              <textarea id="content" name="content" placeholder="具体的なご相談内容や納期、ご予算などをご記入ください">{{ old('content') }}</textarea>
              @error('content')
                <span class="error">{{ $message }}</span>
              @enderror
            </td>
          </tr>
        </table>
      </div>

      <button class="form-button" type="submit">確認画面へ進む</button>
    </form>
  </div>
</div>
@endsection