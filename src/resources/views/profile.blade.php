@extends('layouts.common')

@section('css')
  @vite(['resources/css/profile.css'])
@endsection

@section('content')
<div class="profile-container">

  <h1 class="section-title">PROFILE</h1>

  <div class="profile-layout">
    <div class="profile-block1">
      <section class="profile-card">
        <h2>自己紹介</h2>
        <p>こんにちは、平田晋一郎です。ご訪問ありがとうございます。</p>
        <p>PCを通して様々な業務効率化等に役立てることを目標に、フリーランスエンジニアとして活動しています。</p>
        <p>このウェブサイトでは、私のポートフォリオや経歴について紹介しています。</p>
      </section>
      <div class="profile-card profile-image-wrapper">
        <img src="{{ asset('images/samoyed.png') }}" alt="Profile Image" class="profile-image">
      </div>
    </div>

    <div class="profile-block2">
      <section class="profile-card">
        <h2>私について</h2>
        <div class="motto-grid">
          <div class="inner-item motto-box">
            <h3>モットー</h3>
            <p>「課題の根本原因を見極め、シンプルで扱いやすい仕組みを作る」</p>
          </div>
          <div class="inner-item strength-box">
            <h3>強み・人柄</h3>
            <ul>
              <li><strong>粘り強い探究心:</strong> エラーや課題に諦めず根本解決を図ります。</li>
              <li><strong>丁寧な対話:</strong> 認識のズレを作らない丁寧なコミュニケーション。</li>
            </ul>
          </div>
        </div>
      </section>
    </div>
    
    <div class="profile-block3">
      <section class="profile-card">
        <h2>学歴・職歴</h2>

        <details class="career-accordion">
          <summary class="accordion-header">
            <span>職歴</span>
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
                  <td>2026年4月～現在</td>
                  <td>Web開発 / 個人事業</td>
                  <td>Web開発</td>
                </tr>                
                <tr>
                  <td>2016年4月～2026年3月</td>
                  <td>綾部市役所</td>
                  <td>一般事務：主事・主任</td>
                </tr>
                <tr>
                  <td>2011年4月〜2014年9月</td>
                  <td>株式会社さとう</td>
                  <td>一般職</td>
                </tr>                
              </tbody>
            </table>
          </div>
        </details>

        <details class="career-accordion" style="margin-top: 12px;">
          <summary class="accordion-header">
            <span>学歴</span>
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
                  <td>2007年4月<br>～<br>2011年3月</td>
                  <td>鳥取大学</td>
                  <td>農学部<br>生物資源環境学科</td>
                </tr>
                <tr>
                  <td>2004年4月<br>～<br>2007年3月</td>
                  <td>京都府立<br>綾部高等学校</td>
                  <td>普通科</td>
                </tr>
              </tbody>
            </table>
          </div>
        </details>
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
    </div>
  </div> 
</div>
@endsection