# もぎたて

## 環境構築

### 1. リポジトリをクローン
```bash
git clone git@github.com:ayako1179/product-test.git
cd product-test
```

### 2. DockerDesktopアプリを立ち上げる
`docker-compose up -d --build`

### 3. Laravel設定
- `docker-compose exec php bash`
- `composer install`
- 「.env.example」ファイルを「.env」ファイルに命名を変更。または、新しく.envファイルを作成
- .envに以下の環境変数を追加
``` text
APP_URL=http://localhost:8081

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```

### 4. マイグレーション&シーディング
``` bash
php artisan migrate --seed
```

### 5. ストレージリンク
``` bash
php artisan storage:link
```

## 使用技術（実行環境）
- Laravel 8.83.8
- PHP 7.4.9
- MariaDB 10.3.39(MySQL互換)
- Nginx 1.21.1
- Docker / docker-compose

## ER図
![ER図](./docs/er.png)

## URL
- 開発環境：http://localhost:8081/
- phpMyAdmin：http://localhost:8080/
