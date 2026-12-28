# TechblogApp

ZackeyLabにおける技術ブログの記事作成・編集・
公開管理を行うコンテンツ管理システム（CMS）。

## 主な機能

- 記事の作成・編集・削除
- Markdownによる記事管理
- 即時公開・予約公開・非公開化
- カテゴリ・タグ管理
- メディア管理・サムネイル設定
- 検索・フィルタ・ソート
- ユーザー管理・権限制御
- レスポンシブ・ダークモード対応

## 使用技術

| 項目 | 技術 |
|---|---|
| 言語 | PHP 8.5 / JavaScript |
| フレームワーク | Laravel 13 |
| フロントエンド | Blade / Alpine.js |
| CSS | Tailwind CSS v4 |
| ビルドツール | Vite |
| 認証 | Laravel Fortify |
| アイコン | Lucide |
| データベース | MySQL |
| Webサーバー | Apache |
| 実行環境 | Docker / Docker Compose |

## ディレクトリ構成

```text
techblog-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   ├── Models/
│   └── Policies/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── docker/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── Dockerfile
├── compose.yaml
└── .env.example
```

## コンテナ構成

| サービス名 | イメージ・ビルド | 用途 |
|---|---|---|
| app | Dockerfile | Laravelアプリケーション |

## ポート構成

| サービス | プロトコル | 内部ポート | ホストポート |
|---|---|---:|---:|
| app | TCP | 80 | 8001 |

## 環境変数

| 環境変数 | 用途 |
|---|---|
| APP_PORT | ホスト側の公開ポート |
| APP_URL | アプリケーションのURL |
| ADMIN_NAME | 初期管理者の名前 |
| ADMIN_EMAIL | 初期管理者のメールアドレス |
| ADMIN_PASSWORD | 初期管理者のパスワード |
| DB_HOST | データベースの接続先 |
| DB_DATABASE | データベース名 |
| DB_USERNAME | データベースの接続ユーザー |
| DB_PASSWORD | データベースのパスワード |

## ルーティング

| メソッド | パス | 認証・権限 | 概要 |
|---|---|---|---|
| GET | / | 不要 | ホーム |
| GET | /articles | 必要 | 記事一覧 |
| GET | /articles/{article} | 必要 | 記事詳細 |
| POST | /articles | 必要 | 記事作成 |
| PUT | /articles/{article} | 作成者 | 記事更新 |
| DELETE | /articles/{article} | 作成者 | 記事削除 |
| PATCH | /articles/{article}/publish | 作成者 | 即時公開 |
| PATCH | /articles/{article}/unpublish | 作成者 | 非公開化 |
| PATCH | /articles/{article}/schedule | 作成者 | 公開予約 |
| PATCH | /articles/{article}/cancel-schedule | 作成者 | 予約取消 |

カテゴリ（`/categories`）、タグ（`/tags`）、
メディア（`/media`）、ユーザー（`/users`）についても
一覧・詳細・登録・更新・削除のルートを持つ。

## データベース構成

| テーブル名 | 用途 |
|---|---|
| users | ユーザー情報 |
| articles | 技術記事情報 |
| categories | カテゴリ情報 |
| tags | タグ情報 |
| article_tag | 記事とタグの中間テーブル |
| media | メディア情報 |

主要テーブルの主キーにはULIDを使用する。

### 記事の公開状態

| 状態 | is_published | published_at |
|---|---|---|
| 下書き | false | null |
| 公開予約 | true | 未来 |
| 公開中 | true | 現在または過去 |
| 非公開 | false | 過去 |

公開予約は日時に基づいて判定するため、
スケジューラーによる公開処理は必要としない。

## 認証・権限

Laravel Fortifyによるセッション認証を使用する。

- 新規ユーザー登録は管理者のみ可能。
- 記事の編集・削除・公開設定は作成者本人のみ可能。
- 公開中の記事は編集・削除不可。
- 使用中のカテゴリ・タグ・メディアは削除不可。

## ストレージ

アップロードされた画像は `storage/app/public/media/`
に保存する。

初回構築時に公開ストレージのリンクを作成する。

```bash
docker compose exec app php artisan storage:link
```

## 関連システム

- [DatabaseServer](https://github.com/ZackeyLab/database-server)
- TechblogPage（開発予定）

## 関連ドキュメント

環境構築、開発およびコンテナ操作については、
以下の共通ドキュメントを参照する。

- [初回構築手順](https://github.com/ZackeyLab/.github/blob/main/docs/setup.md)
- [開発手順](https://github.com/ZackeyLab/.github/blob/main/docs/development.md)
- [コンテナ操作](https://github.com/ZackeyLab/.github/blob/main/docs/operation.md)
- [Laravel固有手順](https://github.com/ZackeyLab/.github/blob/main/docs/laravel.md)