## 安裝流程
##### git clone https://git.chc.edu.tw/boe/boe.git
##### 至專案目錄 composer install
##### sudo chmod 777 -R storage bootstrap/cache
##### cp .env.example .env
##### php artisan key:generate
##### 新增資料庫 boe
##### 修改 .env 內有關資料庫的設定
##### php artisan migrate
##### php artisan db:seed
