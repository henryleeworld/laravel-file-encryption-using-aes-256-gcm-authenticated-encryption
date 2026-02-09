# Laravel 12 採用進階加密標準演算法 256 位元金鑰的 Galois／計數器模式檔案加密

引入 ercsctt 的 laravel-file-encryption 套件來擴增採用進階加密標準（AES）演算法 256 位元金鑰的 Galois／計數器模式（GCM）檔案加密，專為安全有效率地加密和解密任何大小的檔案而設計，並支援串流處理，可實現大型檔案的記憶體高效管理。

## 使用方式
- 把整個專案複製一份到你的電腦裡，這裡指的「內容」不是只有檔案，而是指所有整個專案的歷史紀錄、分支、標籤等內容都會複製一份下來。
```sh
$ git clone
```
- 將 __.env.example__ 檔案重新命名成 __.env__，如果應用程式金鑰沒有被設定的話，你的使用者 sessions 和其他加密的資料都是不安全的！
- 當你的專案中已經有 composer.lock，可以直接執行指令以讓 Composer 安裝 composer.lock 中指定的套件及版本。
```sh
$ composer install
```
- 產生 Laravel 要使用的一組 32 字元長度的隨機字串 APP_KEY 並存在 .env 內。
```sh
$ php artisan key:generate
```
- 產生以 Base64 編碼的隨機加密金鑰 FILE_ENCRYPTION_KEY 並存在 .env 內。
```sh
$ php artisan tinker --execute="echo 'base64:'.base64_encode(random_bytes(32));"
```
- 執行 __Artisan__ 指令的 __migrate__ 來執行所有未完成的遷移。
```sh
$ php artisan migrate
```
- 在瀏覽器中輸入已定義的路由 URL 來訪問，例如：http://127.0.0.1:8000。
- 你可以經由 `/file/` 來進行檔案處理。

----

## 畫面截圖
![](https://i.imgur.com/bNLJFtS.png)
> 產生加密金鑰

![](https://i.imgur.com/zasfEjp.png)
> 查看已加密的檔案
