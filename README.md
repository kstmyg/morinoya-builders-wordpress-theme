# Morinoya Builders WordPress Theme

Morinoya Builders is a WordPress theme package for a model portfolio site inspired by a residential construction company.

Morinoya Builders は、住宅工務店のポートフォリオサイトを想定して制作した WordPress テーマ一式です。  
会社名、住所、電話番号、SNSリンク、施工事例、イベント情報などはサンプルデータとして扱っています。実案件で利用する場合は、公開前に実際の情報へ差し替えてください。

## 構成

このリポジトリには、WordPress テーマ本体と、施工事例・イベント機能を登録する Core プラグインを含めています。

```text
morinoya-builders/       WordPress テーマ本体
morinoya-builders-core/  カスタム投稿タイプ・カスタムフィールド用プラグイン
```

## WordPress への配置

テーマフォルダは以下に配置します。

```text
wp-content/themes/morinoya-builders
```

Core プラグインフォルダは以下に配置します。

```text
wp-content/plugins/morinoya-builders-core
```

配置後、WordPress 管理画面で以下を有効化してください。

```text
外観 > テーマ > Morinoya Builders
プラグイン > Morinoya Builders Core
```

## 主なファイル

- `morinoya-builders/front-page.php` - トップページテンプレート
- `morinoya-builders/functions.php` - テーマ設定、CSS/JS 読み込み、管理画面用処理
- `morinoya-builders/header.php` - ヘッダー
- `morinoya-builders/footer.php` - フッター
- `morinoya-builders/page-*.php` - 固定ページ用テンプレート
- `morinoya-builders/single-works.php` - 施工事例詳細テンプレート
- `morinoya-builders/css/` - スタイルシート
- `morinoya-builders/js/` - JavaScript
- `morinoya-builders/img/` - 画像素材
- `morinoya-builders/icon/` - SNS アイコン
- `morinoya-builders-core/` - 施工事例・イベント用 Core プラグイン

## 主な機能

- 固定ページ用テンプレート
- トップページ設定用の管理画面入力欄
- 施工事例のカスタム投稿タイプ
- イベントのカスタム投稿タイプ
- 施工事例・イベント用のカスタムフィールド
- ヘッダー/フッターメニュー対応
- カスタムロゴ対応
- Contact Form 7 などのフォームプラグイン利用を想定

## 固定ページ

以下のスラッグで固定ページを作成すると、専用テンプレートが自動的に適用されます。

```text
house-building
works
performance
flow
news
contact
events
company
privacy-policy
```

トップページは任意の固定ページを作成し、WordPress 管理画面の「設定 > 表示設定」から「ホームページ」に指定してください。

## 施工事例とイベント

施工事例とイベントは、`morinoya-builders-core` プラグインを有効化すると利用できます。

施工事例では、以下の情報を登録できます。

- タイトル
- 本文
- アイキャッチ画像
- 種別
- 地域
- 坪数

イベントでは、以下の情報を登録できます。

- タイトル
- 本文または抜粋
- 開催開始日
- 開催終了日
- 開催場所
- 予約 URL

施工事例の詳細ページが 404 になる場合は、WordPress 管理画面の「設定 > パーマリンク」を開き、設定を変更せずに「変更を保存」を一度クリックしてください。

## SEO / OGP

このテーマでは、SEO 用の meta description、canonical タグ、OGP タグ、構造化データは出力していません。  
必要に応じて、Yoast SEO、Rank Math、All in One SEO、SEOPress などの SEO プラグインで設定してください。

## 素材とライセンス

このテーマでは以下の素材を使用しています。

- SNS アイコン: Instagram、Facebook、YouTube、LINE のブランド素材
- 画像: [Unsplash](https://unsplash.com/ja)

サイト上でのクレジット表記は必須ではありませんが、Unsplash の写真については撮影者へのクレジット表記が推奨されています。  
本番利用する場合は、各サービスの最新のライセンス・ブランドガイドラインを確認してください。

SNS ブランドガイドライン:

- Instagram: https://about.meta.com/brand/resources/instagram/instagram-brand/
- Facebook: https://www.facebook.com/brand/resources/facebookapp/logo/
- YouTube: https://www.youtube.com/howyoutubeworks/resources/brand-resources/
- LINE: https://www.line.me/en/logo

## 公開前の注意

- このサイトはポートフォリオ用のモデルサイトです。
- 会社名、住所、電話番号、SNS リンク、イベント情報などはサンプルデータです。
- 本番利用する場合は、実際の情報に差し替えてください。
- 施工事例とイベントを使用するには、`Morinoya Builders Core` プラグインの有効化が必要です。
- 作業メモやローカルエージェント用ファイルは、公開リポジトリに含めない想定です。
