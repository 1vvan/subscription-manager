# Subscription Manager — Tasks

## Phase 0: Setup

### T1. Инициализация репозитория и моно-структуры
- Создать репо, добавить `README.md`, `.gitignore`.
- Создать папки `frontend/` и `backend/`.
- Добавить корневой `docker-compose.yml` для MySQL 8.

**Готово, когда:** `docker compose up -d` поднимает MySQL, к нему можно подключиться извне.

### T2. Инициализация Laravel
- `composer create-project laravel/laravel backend`.
- Настроить `.env` на локальный MySQL из docker-compose.
- Установить Sanctum (`composer require laravel/sanctum`), опубликовать конфиги, прогнать миграции.

**Готово, когда:** `php artisan serve` поднимается, `/api/user` отвечает 401 без токена.

### T3. Инициализация Vue 3 + Vuetify
- В папке `frontend/` создать Vite-проект с Vue 3.
- Установить Vuetify 3, Vue Router 4, Vuex 4, axios, vue-chartjs.
- Настроить Options API как стиль по умолчанию.
- Создать пустые модули Vuex (auth, subscriptions, categories, dashboard).

**Готово, когда:** `npm run dev` запускает приложение, рендерится App-shell с Vuetify-навигацией.

---

## Phase 1: Backend — Auth & Users

### T4. Модель User, миграция полей профиля
- Добавить в `users` миграцию: `currency`, `timezone`, `reminder_days`.
- Сидер с тестовым пользователем.

**Готово, когда:** миграция применяется, в БД виден тестовый user с заполненными полями.

### T5. AuthController — register / login / logout / me
- Эндпоинты: `POST /api/auth/register`, `POST /api/auth/login`, `POST /api/auth/logout`, `GET /api/auth/me`.
- Возвращают Sanctum-токен.
- FormRequest-классы для валидации.

**Готово, когда:** через Postman: register создаёт пользователя и токен, login возвращает токен, me возвращает данные, logout инвалидирует токен.

### T6. Settings endpoint
- `PUT /api/settings` для обновления `currency`, `timezone`, `reminder_days`.

**Готово, когда:** через Postman поля обновляются, валидация работает (например, валюта — 3 символа, timezone — валидная IANA-строка).

---

## Phase 2: Backend — Categories & Subscriptions

### T7. Модели и миграции Categories и Subscriptions
- Создать миграции для `categories` и `subscriptions` по схеме из plan.md.
- FK `subscriptions.category_id → categories.id ON DELETE SET NULL`.
- Eloquent-модели с отношениями.
- Factory + seeder с тестовыми данными.

**Готово, когда:** миграции применяются, сидер создаёт у тестового пользователя 3 категории и 8 подписок.

### T8. CategoryController CRUD
- Эндпоинты: `GET /categories`, `POST`, `PUT /{id}`, `DELETE /{id}`, `GET /{id}/impact`.
- FormRequest, Resource, политика «только свои».

**Готово, когда:** Postman-коллекция проходит все 5 эндпоинтов, чужие категории недоступны (403).

### T9. SubscriptionController CRUD
- Эндпоинты: `GET /subscriptions` с фильтрами `?status=&category_id=`, `POST`, `GET /{id}`, `PUT /{id}`, `DELETE /{id}`, `POST /{id}/cancel`.
- FormRequest, Resource, политика «только свои».

**Готово, когда:** все эндпоинты работают, фильтры корректны, cancel меняет статус и проставляет `cancelled_at`.

### T10. BillingCalculator service
- Класс с методами: `toMonthly(price, period)`, `toYearly(price, period)`, `advanceDate(date, period)`.
- Юнит-тесты.

**Готово, когда:** тесты проходят, ленивая логика покрыта (годовая → /12 в месяц, недельная → ×4.345 и т.д., точная формула в коде).

### T11. Ленивый сдвиг next_billing_date
- В `SubscriptionController@index` и других read-эндпоинтах: если `next_billing_date < сегодня` (по timezone пользователя), сдвигать вперёд через BillingCalculator, сохранять.

**Готово, когда:** подписка с датой в прошлом после GET автоматически получает свежую дату.

---

## Phase 3: Backend — Dashboard

### T12. DashboardController — summary
- `GET /dashboard/summary` возвращает `{monthly_total, yearly_total, by_category[], upcoming[]}`.
- `upcoming` — 5 ближайших активных подписок по `next_billing_date`.

**Готово, когда:** эндпоинт отдаёт корректные суммы для сидерных данных, проверено вручную.

### T13. DashboardController — trend
- `GET /dashboard/trend?months=6` возвращает суммы по месяцам за последние N месяцев.
- Использует BillingCalculator.

**Готово, когда:** для тестового пользователя возвращается массив `[{month: '2026-01', total: 45.50}, ...]`.

### T14. ReminderService + endpoint
- Сервис ищет активные подписки пользователя с `next_billing_date` в окне `[today, today + reminder_days]` (по timezone).
- `GET /dashboard/reminders`.

**Готово, когда:** при `reminder_days=3` подписка с датой через 2 дня попадает в ответ, через 5 дней — нет.

---

## Phase 4: Frontend — Auth flow

### T15. Axios client + Vuex auth module
- `api/client.js` — axios с base URL, интерсептор подставляет токен из localStorage, обрабатывает 401 (редирект на /login).
- Vuex auth: state `{user, token}`, actions `login/register/logout/fetchMe`.

**Готово, когда:** в DevTools видна работа стора, токен сохраняется в localStorage.

### T16. LoginView и RegisterView
- Формы на Vuetify с валидацией.
- Регистрация просит email, пароль, валюту (select), часовая зона определяется автоматически через `Intl.DateTimeFormat().resolvedOptions().timeZone`.
- При успехе — редирект на `/`.

**Готово, когда:** Scenario 1 из spec.md проходит end-to-end.

### T17. Router guards и AppLayout
- `router/index.js` с защищёнными роутами (требуют auth).
- AppLayout с `AppSidebar` (Dashboard / Subscriptions / Categories / Settings) и `AppHeader`.

**Готово, когда:** неавторизованный пользователь не может попасть на `/`, видит `/login`.

---

## Phase 5: Frontend — Categories

### T18. CategoriesView
- Список категорий с цветовыми чипами.
- Кнопка «Создать» открывает диалог с формой.
- Edit/delete через меню элемента.
- Перед удалением — модалка с результатом `/categories/{id}/impact` («У N подписок будет очищена категория»).

**Готово, когда:** CRUD категорий работает, удаление подтверждается с предупреждением.

---

## Phase 6: Frontend — Subscriptions

### T19. SubscriptionsView + список
- Vuex модуль `subscriptions`: state `{items, filters}`, actions для CRUD.
- `SubscriptionList.vue` — таблица или карточки с подписками.
- `SubscriptionFilters.vue` — фильтры по статусу и категории.

**Готово, когда:** список отображается, фильтры работают, данные приходят с бэка.

### T20. SubscriptionForm + создание
- Форма: название, цена, периодичность (select), дата следующего списания, категория, заметка.
- Открывается в диалоге.

**Готово, когда:** Scenario 2 проходит — после создания подписка появляется в списке.

### T21. SubscriptionDetailView + редактирование и отмена
- Отдельный экран или drawer с деталями.
- Кнопки «Редактировать» и «Отменить».

**Готово, когда:** Scenarios 4 и 5 проходят.

---

## Phase 7: Frontend — Dashboard

### T22. DashboardView + TotalsWidget
- Загрузка `/dashboard/summary` через Vuex.
- Виджеты: «В месяц», «В год», количество активных подписок.

**Готово, когда:** на дашборде корректно отображаются суммы.

### T23. CategoryPieChart
- Круговая диаграмма по `summary.by_category` через vue-chartjs.
- Цвета берутся из категорий.

**Готово, когда:** диаграмма отображается, сегменты соответствуют категориям с правильными цветами.

### T24. MonthlyTrendChart
- Линейный или столбчатый график по `/dashboard/trend?months=6`.

**Готово, когда:** график отображается с данными за 6 месяцев.

### T25. UpcomingChargesList
- Список 5 ближайших списаний из `summary.upcoming`.

**Готово, когда:** список отображается, отсортирован по дате.

### T26. ReminderBanner
- Глобальный компонент в AppLayout.
- Загружает `/dashboard/reminders`, отображает Vuetify alert сверху, если есть данные.
- Закрываемый (на сессию).

**Готово, когда:** Scenario 6 проходит — баннер появляется для подписок в окне напоминания.

---

## Phase 8: Settings & Polish

### T27. SettingsView
- Форма для валюты, часовой зоны, `reminder_days`.
- PUT на `/settings`.

**Готово, когда:** изменения сохраняются и применяются (форматирование валюты на дашборде меняется).

### T28. Утилиты форматирования
- `utils/currency.js` — формат суммы по валюте пользователя через `Intl.NumberFormat`.
- `utils/date.js` — формат даты по таймзоне пользователя.
- Применить везде в UI.

**Готово, когда:** валюта и даты везде отображаются единообразно.

### T29. Финальная проверка
- Прогнать все 6 user scenarios из `spec.md`.
- Проверить все FR из `spec.md`.
- Обновить `README.md` инструкцией по запуску.

**Готово, когда:** все сценарии и FR проходят, README позволяет развернуть проект с нуля.

---

## Phase 9: Mobile Responsive Layout

### T30. Адаптивный layout и компоненты (FR11)

**AppLayout:**
- На ≥960 px: постоянный `AppSidebar`, без app-bar.
- На <960 px: `v-app-bar` (заголовок приложения) + `AppBottomNav` внизу, без sidebar.

**AppBottomNav (`components/layout/AppBottomNav.vue`):**
- `v-bottom-navigation` с 4 пунктами: Dashboard, Subscriptions, Categories, Settings.
- Активный пункт синхронизируется с текущим маршрутом.

**SubscriptionList:**
- `smAndDown`: список карточек — имя, цена, следующая дата, категория, меню действий.
- `mdAndUp`: таблица (текущий вид).

**SubscriptionForm:**
- `smAndDown`: `fullscreen` диалог с `v-toolbar` (кнопки закрыть / сохранить).
- `mdAndUp`: модальное окно max-width 560 (текущий вид).

**SubscriptionsView / CategoriesView:**
- `smAndDown`: FAB (floating action button) вместо кнопки в заголовке.
- Диалоги подтверждения — `fullscreen` на `smAndDown`.

**CategoriesView:**
- Диалог формы категории — `fullscreen` на `smAndDown`.

**Готово, когда:** приложение полноценно работает на экране 375 px (iPhone SE): навигация через bottom bar, список подписок в виде карточек, формы — в полноэкранных диалогах.
