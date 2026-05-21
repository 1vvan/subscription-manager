# Subscription Manager — Technical Plan

## Tech Stack

**Frontend:**
- Vue 3 (Options API)
- Vuex 4 — state management
- Vue Router 4 — клиентский роутинг
- Vuetify 3 — UI-библиотека
- Axios — HTTP-клиент
- Chart.js (через vue-chartjs) — графики на дашборде
- Vite — сборщик

**Backend:**
- Laravel 11 (PHP 8.2+)
- Laravel Sanctum (API-токены) — аутентификация
- Eloquent ORM
- MySQL 8

**Инструменты:**
- Composer — PHP-зависимости
- npm — JS-зависимости
- Laravel Pint / ESLint + Prettier — форматирование

## Architecture

Классический SPA + REST API.

```
┌──────────────────┐         HTTP/JSON          ┌────────────────────┐
│   Vue 3 SPA      │ ◄────────────────────────► │  Laravel API       │
│   (Vuetify UI)   │   Authorization: Bearer    │  (Sanctum)         │
│                  │                            │                    │
│   Vuex store     │                            │  Controllers       │
│   Vue Router     │                            │  Services          │
│   Axios          │                            │  Eloquent Models   │
└──────────────────┘                            └─────────┬──────────┘
                                                          │
                                                          ▼
                                                   ┌──────────────┐
                                                   │  MySQL 8     │
                                                   └──────────────┘
```

Фронт и бэк живут в одном репозитории в папках `frontend/` и `backend/`, но являются независимыми приложениями и общаются исключительно через REST API.

## Repository Structure

```
subscription-manager/
├── README.md
├── docker-compose.yml          # MySQL + опционально nginx
├── frontend/
│   ├── package.json
│   ├── vite.config.js
│   ├── public/
│   └── src/
│       ├── main.js
│       ├── App.vue
│       ├── router/
│       │   └── index.js
│       ├── store/
│       │   ├── index.js
│       │   └── modules/
│       │       ├── auth.js
│       │       ├── subscriptions.js
│       │       ├── categories.js
│       │       └── dashboard.js
│       ├── api/
│       │   ├── client.js       # axios instance
│       │   ├── auth.js
│       │   ├── subscriptions.js
│       │   └── categories.js
│       ├── views/
│       │   ├── LoginView.vue
│       │   ├── RegisterView.vue
│       │   ├── DashboardView.vue
│       │   ├── SubscriptionsView.vue
│       │   ├── SubscriptionDetailView.vue
│       │   ├── CategoriesView.vue
│       │   └── SettingsView.vue
│       ├── components/
│       │   ├── layout/
│       │   │   ├── AppHeader.vue
│       │   │   ├── AppSidebar.vue
│       │   │   ├── AppBottomNav.vue    # mobile bottom navigation
│       │   │   └── ReminderBanner.vue
│       │   ├── subscriptions/
│       │   │   ├── SubscriptionForm.vue
│       │   │   ├── SubscriptionList.vue
│       │   │   └── SubscriptionFilters.vue
│       │   └── dashboard/
│       │       ├── TotalsWidget.vue
│       │       ├── CategoryPieChart.vue
│       │       ├── MonthlyTrendChart.vue
│       │       └── UpcomingChargesList.vue
│       └── utils/
│           ├── currency.js
│           └── date.js
└── backend/
    ├── composer.json
    ├── .env.example
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   │   ├── AuthController.php
    │   │   │   ├── SubscriptionController.php
    │   │   │   ├── CategoryController.php
    │   │   │   └── DashboardController.php
    │   │   ├── Requests/
    │   │   │   ├── StoreSubscriptionRequest.php
    │   │   │   └── ...
    │   │   └── Resources/
    │   │       ├── SubscriptionResource.php
    │   │       └── CategoryResource.php
    │   ├── Models/
    │   │   ├── User.php
    │   │   ├── Subscription.php
    │   │   └── Category.php
    │   └── Services/
    │       ├── BillingCalculator.php   # суммы в месяц/год, сдвиг дат
    │       └── ReminderService.php     # подписки в окне напоминания
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    └── routes/
        └── api.php
```

## Data Model

### Таблица `users`
| Поле | Тип | Примечание |
|---|---|---|
| id | bigint PK | |
| email | string unique | |
| password | string | bcrypt |
| name | string | |
| currency | string(3) | ISO 4217, выбирается при регистрации |
| timezone | string | IANA, например `Europe/Kyiv`, по умолчанию `UTC` |
| reminder_days | int | по умолчанию 3 |
| created_at, updated_at | timestamp | |

### Таблица `categories`
| Поле | Тип | Примечание |
|---|---|---|
| id | bigint PK | |
| user_id | bigint FK → users | |
| name | string | |
| color | string(7) | hex, например `#FF5733` |
| created_at, updated_at | timestamp | |

### Таблица `subscriptions`
| Поле | Тип | Примечание |
|---|---|---|
| id | bigint PK | |
| user_id | bigint FK → users | |
| category_id | bigint FK → categories nullable, ON DELETE SET NULL | |
| name | string | |
| price | decimal(10,2) | |
| billing_period | enum | `weekly`, `monthly`, `yearly` |
| next_billing_date | date | |
| status | enum | `active`, `cancelled` |
| cancelled_at | date nullable | |
| note | text nullable | |
| created_at, updated_at | timestamp | |

**Связи:** User has many Subscriptions, User has many Categories, Subscription belongs to Category (опционально).

## API Design

Все эндпоинты под префиксом `/api`, требуют `Authorization: Bearer {token}` кроме `/auth/*`.

| Метод | Путь | Назначение |
|---|---|---|
| POST | `/auth/register` | Регистрация, возвращает токен |
| POST | `/auth/login` | Логин, возвращает токен |
| POST | `/auth/logout` | Удаление текущего токена |
| GET | `/auth/me` | Текущий пользователь |
| GET | `/subscriptions` | Список с фильтрами `?status=&category_id=` |
| POST | `/subscriptions` | Создание |
| GET | `/subscriptions/{id}` | Детали |
| PUT | `/subscriptions/{id}` | Обновление |
| DELETE | `/subscriptions/{id}` | Удаление (hard delete) |
| POST | `/subscriptions/{id}/cancel` | Отметка как отменённая |
| GET | `/categories` | Список |
| POST | `/categories` | Создание |
| PUT | `/categories/{id}` | Обновление |
| DELETE | `/categories/{id}` | Удаление |
| GET | `/categories/{id}/impact` | Количество подписок, у которых очистится категория |
| GET | `/dashboard/summary` | `{monthly_total, yearly_total, by_category[], upcoming[]}` |
| GET | `/dashboard/trend?months=6` | Траты по месяцам |
| GET | `/dashboard/reminders` | Подписки в окне напоминания |
| PUT | `/settings` | Обновление профиля (валюта, timezone, reminder_days) |

## Key Components

**Backend services:**
- **`BillingCalculator`** — нормализация цены к месячному/годовому представлению с учётом `billing_period`. Также сдвигает `next_billing_date` на следующий период.
- **`ReminderService`** — возвращает подписки с `next_billing_date` в диапазоне `[сегодня, сегодня + reminder_days]` по таймзоне пользователя.

**Frontend store (Vuex modules):**
- **`auth`** — токен в localStorage, текущий user, login/register/logout actions.
- **`subscriptions`** — список, фильтры, CRUD-actions.
- **`categories`** — список, CRUD.
- **`dashboard`** — кэшированные данные summary/trend/reminders.

**Frontend layout:**
- **`AppLayout`** — переключает режимы: на ≥960 px рендерит `AppSidebar`; на <960 px рендерит `v-app-bar` (шапка) и `AppBottomNav` (нижняя панель).
- **`AppSidebar`** — постоянный боковой ящик навигации, виден только на ≥960 px.
- **`AppBottomNav`** — нижняя навигационная панель для мобильных (<960 px), заменяет sidebar.
- **`ReminderBanner`** — баннер сверху с ближайшими списаниями, рендерится на любой странице, если есть данные в `dashboard/reminders`.

**Адаптивные паттерны фронтенда:**
- Брейкпоинт переключения: `$vuetify.display.smAndDown` (<960 px) → мобильный режим.
- `SubscriptionList` — таблица на desktop, карточки на mobile.
- `SubscriptionForm` / диалоги категорий — `fullscreen` на mobile, модальное окно на desktop.
- Кнопка «Add/Create» — FAB (floating action button) на mobile, кнопка в заголовке на desktop.

## Technical Decisions

- **Решение:** Sanctum API-токены, а не SPA cookie-сессии.
  **Почему:** проще в моно-репо без общего домена, нет возни с CSRF и CORS для cookie, легче дебажить через Postman.

- **Решение:** хранить все цены в валюте пользователя без конвертации.
  **Почему:** Non-goal по мультивалютности — упрощает модель и логику агрегации.

- **Решение:** при отметке подписки как `cancelled` оставлять её в БД, не делать soft delete.
  **Почему:** статусная модель проще, чем soft delete + статус. История трат прозрачнее.

- **Решение:** сдвигать `next_billing_date` лениво — только когда дата уже прошла на момент запроса, а не через cron.
  **Почему:** не нужен фоновый воркер, упрощает развёртывание. Минус — точка сдвига привязана к моменту запроса, но для in-app логики это приемлемо.

- **Решение:** напоминания вычисляются на бэкенде, фронт только отображает.
  **Почему:** единая логика расчёта, фронт не дублирует доменные правила.

- **Решение:** Vuex 4, а не Pinia.
  **Почему:** соответствие выбранному стеку Options API; единообразие с привычными ученическими/легаси-проектами.

- **Решение:** при удалении категории все её подписки получают `category_id = null` (`ON DELETE SET NULL`).
  **Почему:** удаление категории не должно вести к потере подписок. Пользователь сможет перекатегоризовать «осиротевшие» подписки или оставить их без категории. На UI они отображаются в группе «Без категории». Перед удалением фронт показывает результат `GET /categories/{id}/impact`, чтобы пользователь понимал последствия.

- **Решение:** таймзона хранится в профиле пользователя и определяется автоматически при регистрации.
  **Почему:** все доменные расчёты (даты списаний, окно напоминаний) делаются на бэкенде в таймзоне пользователя, чтобы избежать расхождений между фронтом и бэком. Фронт определяет таймзону через `Intl.DateTimeFormat().resolvedOptions().timeZone` и передаёт при регистрации.

- **Решение:** брейкпоинт <960 px (`smAndDown`) как граница мобильного режима.
  **Почему:** экраны 600–959 px (небольшие планшеты, large phones landscape) слишком узкие для боковой панели; 960 px — стандартный md-брейкпоинт Vuetify.

## Risks & Open Questions

Все вопросы стартовой фазы закрыты:

- **Часовые пояса** → поле `timezone` в `users`, определяется автоматически при регистрации, бэкенд использует его во всех расчётах.
- **Удаление категории** → `ON DELETE SET NULL`, подписки сохраняются как «Без категории». Эндпоинт `/categories/{id}/impact` показывает последствия.
- **Дата в прошлом** → разрешено, бэкенд автоматически сдвигает вперёд при первом запросе через `BillingCalculator`.
- **Лимит подписок/категорий** → без лимита для MVP.
