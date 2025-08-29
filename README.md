# アプリケーション名
完成後確認

## 環境構築
**Dockerビルド**
1. gitクローンのコード（クローンした時に確認して記述する）
2. DockerDesktopアプリを立ち上げる
3. `docker-compose up -d --build`
- Docker のビルド
- マイグレーション
- シーディング
- （必要ならセットアップコマンド例を書く）

**Laravel環境構築**
1. `docker-compose exec php bash`
2. `composer install`
3. 「.env.example」ファイルを「.env」ファイルに命名を変更。または、新しく.envファイルを作成
4. .envに以下の環境変数を追加
``` text
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```
5. アプリケーションキーの作成
``` bash
php artisan key:generate
```
6. マイグレーションの実行
``` bash
php artisan migrate
```
7.シーディングの実行
``` bash
php artisan db:seed
```

## 使用技術（実行環境）
- Laravel 8.×
- PHP 8.×
- MySQL 8.×
- Nginx / Docker

## ER図
![ER図](./docs/er.png)

## URL
- 開発環境：http://localhost:8081/
- phpMyAdmin：http://localhost:8080/

memo
・ポート8081に変更していることを書くか
　書くならどこにどのように書くか
・storage:link の記述をどこに挿入すれば良いか