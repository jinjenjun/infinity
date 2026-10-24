# Repository Guidelines

## 協作與代理規則

- 一律使用繁體中文回答。
- 修改前先了解現有程式碼、相關設定與慣例，沿用既有架構。
- 修改完成後執行相關測試，並說明結果；若無法執行，明確交代原因與尚未驗證的部分。
- 不確定的專案資訊不要自行編造；先查閱程式碼與文件，必要時向使用者確認。

## 專案結構與模組

本專案為 Laravel 13、PHP 8.3+、Vue 3 與 Inertia.js 電商平台，後台使用 Filament 4。

- `app/`：模型、控制器、權限與商業邏輯；`app/Filament/`：後台資源。
- `routes/`：網頁、驗證與 API 路由；`database/`：遷移、工廠與種子資料。
- `resources/js/`：Vue 頁面、元件與版型；`resources/store/`：Vuex 模組，位於 `js/` 外。
- `resources/scss/`：樣式；`public/`：公開資源；`lang/`：翻譯。
- `tests/Feature/`、`tests/Unit/`：功能與單元測試。
- `docs/plans/`：開發計畫；完成後移至 `docs/plans/archive/`。

## 建置與開發指令

- `composer run setup`：安裝依賴、建立環境設定、產生金鑰、執行遷移與前端建置；先確認資料庫設定。
- `composer run dev`：啟動 Laravel、佇列監聽、日誌與 Vite。
- `npm run dev:full`：啟動連接埠 8085 的 Laravel 伺服器與 Vite。
- `npm run build`：建置正式環境前端資源。
- `php artisan migrate`：套用資料庫遷移。
- `./vendor/bin/pint`：格式化 PHP；`npm run lint`：檢查並自動修正 JS/Vue。

## 程式風格與命名

依 `.editorconfig` 使用 UTF-8、LF、四個空白縮排與檔尾換行；YAML 通常使用兩個空白。PHP 遵循 Pint 與 PSR-4；類別及 Vue 元件使用 PascalCase，例如 `ProductCategory`、`PlatformLayout.vue`。前端沿用 ESLint 與 Prettier 設定，包括單引號、匯入排序與 Tailwind 類別排序。

## 測試規範

使用 Pest 與 Laravel 測試工具，檔名採 `*Test.php`，測試名稱描述可觀察行為。功能測試使用 `RefreshDatabase` 並載入角色種子資料；`phpunit.xml` 設定 SQLite 記憶體資料庫。目前未設定最低覆蓋率門檻。

- `composer test`：清除設定快取並執行完整測試。
- `php artisan test --filter=OrderScopeTest`：執行指定測試。

修改權限、訂單或會員功能時，補上正常流程與拒絕存取案例；前端修改另執行建置並確認畫面。

## 提交與 Pull Request

既有提交使用 `feat:`、`fix:` 前綴搭配簡短描述；延續此格式，每次提交聚焦單一變更。PR 應說明目的、行為差異、測試結果及相關議題；畫面變更附截圖，資料庫或環境設定變更附操作說明。

## 架構與設定注意事項

商品與分類公開網址使用 UUID，查詢須套用 `visibleTo($viewer)`。頁面沿用 `Inertia::render()`；Filament 資源沿用 Pages、Schemas、Tables 與 Resource 類別結構。修改結帳流程須維持庫存與訂單一致性，保留 `order_items.product_name` 快照。不得提交 `.env`、金鑰或憑證。
