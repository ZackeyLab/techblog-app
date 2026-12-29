# TechblogApp

ZackeyLabにおける技術ブログの記事作成・編集・
公開管理を行うコンテンツ管理システム（CMS）。

## 主な機能

- 記事の作成・編集・削除
- Markdownによる記事管理
- 即時公開・予約公開・非公開化
- カテゴリ・タグ管理
- メディア管理・サムネイル設定
- RustFSによる画像ファイル管理
- 検索・フィルタ・ソート
- ユーザー管理・権限制御
- レスポンシブ・ダークモード対応

## 使用技術

| 項目 | 技術 |
|:-|:-|
| 言語 | PHP 8.5 / JavaScript |
| フレームワーク | Laravel 13 |
| フロントエンド | Blade / Alpine.js |
| CSS | Tailwind CSS v4 |
| ビルドツール | Vite |
| 認証 | Laravel Fortify |
| アイコン | Lucide |
| データベース | MySQL |
| ストレージ | RustFS（S3互換） |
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
|:-|:-|:-|
| app | Dockerfile | Laravelアプリケーション |

## ポート構成

| サービス | 内部ポート | 公開ポート |
|:-|:-|:-|
| app | 80 | 8001 |

公開ポートは環境変数ファイルで変更可能。

## 環境変数

### アプリケーション設定

| 環境変数 | 用途 |
|:-|:-|
| APP_PORT | ホスト側の公開ポート |
| APP_URL | アプリケーションのURL |

### 認証設定

| 環境変数 | 用途 |
|:-|:-|
| ADMIN_NAME | 初期管理者の名前 |
| ADMIN_EMAIL | 初期管理者のメールアドレス |
| ADMIN_PASSWORD | 初期管理者のパスワード |

### データベース設定

| 環境変数 | 用途 |
|:-|:-|
| DB_CONNECTION | データベースドライバー |
| DB_HOST | 接続先ホスト |
| DB_PORT | 接続先ポート |
| DB_DATABASE | データベース名 |
| DB_USERNAME | 接続ユーザー名 |
| DB_PASSWORD | 接続パスワード |

### ストレージ設定

| 環境変数 | 用途 |
|:-|:-|
| FILESYSTEM_DISK | 既定のストレージディスク |
| AWS_ENDPOINT | 接続先URL |
| AWS_DEFAULT_REGION | リージョン |
| AWS_BUCKET | バケット名 |
| AWS_USE_PATH_STYLE_ENDPOINT | パス形式のエンドポイントの使用 |
| AWS_ACCESS_KEY_ID | アクセスキー |
| AWS_SECRET_ACCESS_KEY | シークレットキー |

### マネージャー設定

| 環境変数 | 用途 |
|:-|:-|
| MANAGER_URL | マネージャーの接続先URL |
| MANAGER_API_KEY | API認証キー |

## ルーティング

| メソッド | パス | 認証・権限 | 概要 |
|:-|:-|:-|:-|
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
| GET | /media/{media}/file | 必要 | 画像ファイルの取得 |

カテゴリ（`/categories`）、タグ（`/tags`）、
メディア（`/media`）、ユーザー（`/users`）についても
一覧・詳細・登録・更新・削除のルートを持つ。

## データベース構成

| テーブル名 | 用途 |
|:-|:-|
| users | ユーザー情報 |
| articles | 技術記事情報 |
| categories | カテゴリ情報 |
| tags | タグ情報 |
| article_tag | 記事とタグの中間テーブル |
| media | メディア情報 |

主要テーブルの主キーにはULIDを使用する。

### 記事の公開状態

| 状態 | is_published | published_at |
|:-|:-|:-|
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

画像ファイルの保存及び取得には、
StorageServer（RustFS）を使用する。

### 保存構成

| 項目 | 設定値 |
|:-|:-|
| ドライバー | s3 |
| バケット名 | techblog-app |
| 保存ディレクトリ | media/ |

### データ管理

| 保存対象 | 保存先 |
|:-|:-|
| 画像ファイル | RustFS |
| 画像名 | MySQL |
| ファイルパス | MySQL |

画像ファイルはLaravelのStorageファサードを使用して操作する。

画像の表示には認証済みルートを使用し、
Laravelを経由してファイルを取得する。

### 接続設定

事前にStorageServerで対象バケットを作成し、
必要な権限を持つアクセスキーを発行する。

| 設定項目 | 開発環境 | 本番環境（例） |
|:-|:-|:-|
| FILESYSTEM_DISK | s3 | s3 |
| AWS_ENDPOINT | http://host.docker.internal:3307 | http://192.168.1.101:3307 |
| AWS_DEFAULT_REGION | us-east-1 | us-east-1 |
| AWS_BUCKET | techblog-app | techblog-app |
| AWS_USE_PATH_STYLE_ENDPOINT | true | true |
| AWS_ACCESS_KEY_ID | アクセスキー | アクセスキー |
| AWS_SECRET_ACCESS_KEY | シークレットキー | シークレットキー |

### 設定の反映

環境変数の変更が反映されない場合は、
コンテナを再作成し、設定キャッシュを削除する。

```bash
docker compose up -d --force-recreate app
docker compose exec app php artisan config:clear
```

### 保存先の確認

```bash
docker compose exec app php artisan tinker --execute="dump(config('filesystems.default'));"
```

`s3` が表示されることを確認する。

### 注意事項

- 管理者用の認証情報をアプリケーションで使用しない。
- 認証情報をGitの管理対象としない。
- 画像配信用のシンボリックリンク（storage:link）は不要。
- 保存先を変更しても既存ファイルは自動移行されない。

## 関連システム

- [DatabaseServer](https://github.com/ZackeyLab/database-server)
- [StorageServer](https://github.com/ZackeyLab/storage-server)
- TechblogPage（開発予定）

## 関連ドキュメント

環境構築、開発およびコンテナ操作については、
以下の共通ドキュメントを参照する。

- [初回構築手順](https://github.com/ZackeyLab/.github/blob/main/docs/setup.md)
- [開発手順](https://github.com/ZackeyLab/.github/blob/main/docs/development.md)
- [コンテナ操作](https://github.com/ZackeyLab/.github/blob/main/docs/operation.md)
- [Laravel固有手順](https://github.com/ZackeyLab/.github/blob/main/docs/laravel.md)