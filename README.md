# Template App Laravel

ZackeyLabにおけるLaravelアプリケーションの開発・運用テンプレート。

## コンテナ構成

### Dockerfile構成内容

|項目|設定|
|:-|:-|
|PHP|8.5|
|Webサーバー|Apache|
|Composer|2系|
|Node.js|24系|
|HTTPポート|80|
|Viteポート|5173|
|作業ディレクトリ|/var/www/html|
|公開ディレクトリ|/var/www/html/public|

### Docker Compose構成内容

|項目|設定|
|:-|:-|
|サービス名|app|
|バインドIPアドレス|BIND_IP|
|公開ポート番号|APP_PORT|
|マウント方式|バインドマウント|
|環境変数ファイル|.env|
|再起動ポリシー|RESTART_POLICY|

## 環境構築

Docker及びDocker Composeが導入されていることを前提とする。

### 1. 環境変数ファイルの作成

```bash
cp .env.example .env
```

使用する環境に合わせて `.env` を編集する。

|設定項目|開発環境|本番環境|
|:-|:-|:-|
|BIND_IP|127.0.0.1|0.0.0.0|
|APP_PORT|8001～8999|8001～8999|
|RESTART_POLICY|no|unless-stopped|
|APP_ENV|local|production|
|APP_DEBUG|true|false|
|APP_URL|http://${BIND_IP}:${APP_PORT}|公開URL|
|LOG_LEVEL|debug|error|

データベースやメールを使用する場合は、接続情報を設定する。

### 2. コンテナのビルド・起動

```bash
docker compose up -d --build
```

### 3. PHP依存パッケージのインストール

開発環境：

```bash
docker compose exec app composer install
```

本番環境：

```bash
docker compose exec app composer install --no-dev --optimize-autoloader
```

### 4. アプリケーションキーの生成

初回構築時のみ実行する。

```bash
docker compose exec app php artisan key:generate
docker compose up -d --force-recreate
```

### 5. 書き込み権限の設定

```bash
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
docker compose exec app chmod -R ug+rwX storage bootstrap/cache
```

### 6. フロントエンドのビルド

```bash
docker compose exec app npm ci
docker compose exec app npm run build
```

※ package-lock.jsonが存在しない場合は、npm ciの代わりにnpm installを実行する。

### 7. データベースの初期化（任意）

データベースを使用する場合のみ実行する。

開発環境：

```bash
docker compose exec app php artisan migrate
```

本番環境：

```bash
docker compose exec app php artisan migrate --force
```

### 8. ストレージリンクの作成（任意）

公開ストレージを使用する場合のみ実行する。

```bash
docker compose exec app php artisan storage:link
```

### 9. アプリケーションの最適化（本番環境のみ）

```bash
docker compose exec --user www-data app php artisan optimize
```

### 10. 動作確認

ブラウザから `.env` の `APP_URL` に設定したURLへアクセスする。

## 起動・停止

|操作|コマンド|
|:-|:-|
|起動|`docker compose up -d`|
|停止|`docker compose stop`|
|再起動|`docker compose restart`|
|再作成|`docker compose up -d --force-recreate`|
|再ビルド|`docker compose up -d --build`|
|停止・削除|`docker compose down`|
|稼働状態の確認|`docker compose ps`|
|ログの確認|`docker compose logs -f app`|
|コンテナ内への接続|`docker compose exec app bash`|