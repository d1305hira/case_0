@extends('layouts.common')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('content')
<div class="profile-container">

  <h1 class="section-title">PROFILE</h1>

  <div class="profile-layout">
    <div class="profile-left-col">
      
      <div class="profile-card profile-image-wrapper">
        <img src="{{ asset('images/samoyed.png') }}" alt="Profile Image" class="profile-image">
      </div>

      <section class="profile-card">
        <h2>私について / モットー</h2>
        <div class="inner-item">
          <h3>モットー</h3>
          <p>「課題の根本原因を見極め、シンプルで扱いやすい仕組みを作る」</p>
        </div>
        <div class="inner-item">
          <h3>強み・人柄</h3>
          <ul>
            <li><strong>粘り強い探究心:</strong> エラーや課題に諦めず根本解決を図ります。</li>
            <li><strong>丁寧な対話:</strong> 認識のズレを作らない丁寧なコミュニケーション。</li>
          </ul>
        </div>
      </section>
    </div>

    <div class="profile-right-col">
      <section class="profile-card">
        <h2>自己紹介</h2>
        <p>こんにちは、平田晋一郎です。ご訪問ありがとうございます。</p>
        <p>PCを通して様々な業務効率化等に役立てることを目標に、フリーランスエンジニアとして活動しています。</p>
        <p>このウェブサイトでは、私のポートフォリオや経歴について紹介しています。</p>
      </section>

      <section class="profile-card">
        <h2>スキル</h2>
        <ul class="skill-list">
          <li>PHP / Laravel</li>
          <li>JavaScript</li>
          <li>Docker</li>
          <li>MySQL</li>
          <li>HTML / CSS</li>
        </ul>
      </section>

      <section class="profile-card">
        <h2>略歴</h2>

        <details class="career-accordion">
          <summary class="accordion-header">
            <span>職歴を見る</span>
            <span class="accordion-icon">＋</span>
          </summary>
          <div class="table-wrapper">
            <table class="profile-table">
              <thead>
                <tr>
                  <th>期間</th>
                  <th>会社名</th>
                  <th>役職・担当業務</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>2026年〜現在</td>
                  <td>フリーランス</td>
                  <td>Webアプリケーション開発</td>
                </tr>
                <tr>
                  <td>経験2の期間</td>
                  <td>経験2の会社名</td>
                  <td>経験2の役職</td>
                </tr>
              </tbody>
            </table>
          </div>
        </details>

        <details class="career-accordion" style="margin-top: 12px;">
          <summary class="accordion-header">
            <span>学歴を見る</span>
            <span class="accordion-icon">＋</span>
          </summary>
          <div class="table-wrapper">
            <table class="profile-table">
              <thead>
                <tr>
                  <th>期間</th>
                  <th>学校名</th>
                  <th>学部・学科・学位</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>学歴1の期間</td>
                  <td>学歴1の学校名</td>
                  <td>学歴1の学位</td>
                </tr>
              </tbody>
            </table>
          </div>
        </details>

      </section>
    </div>
  </div> 
</div>
@endsection