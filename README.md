# 💬 Анонимный чат / Anonymous Chat

> Приватное общение без регистрации /
> Private messaging without registration

[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![Vue](https://img.shields.io/badge/Vue-3-4FC08D?style=flat&logo=vue.js)](https://vuejs.org)
[![Reverb](https://img.shields.io/badge/Laravel_Reverb-WebSocket-6C3EF4?style=flat)](https://reverb.laravel.com)
[![Redis](https://img.shields.io/badge/Redis-Storage-DC382D?style=flat&logo=redis)](https://redis.io)

---

## 🇷🇺 Русский

### О проекте

Анонимный чат в реальном времени – создай комнату, поделись кодом, общайся. Без аккаунтов, без логов, без следов. Комната самоуничтожается по истечении времени.

### Стек технологий

- **Laravel 12** – backend, очереди, события
- **Vue 3 + Inertia.js** – реактивный SPA без отдельного API
- **Laravel Reverb** – WebSocket сервер для real-time функциональности
- **Redis** – хранение сообщений и онлайн-участников
- **PostgreSQL** – хранение комнат и участников
- **Tailwind CSS 4** – стилизация в ретро-терминальном стиле
- **Docker + Caddy** – деплой с автоматическим SSL

### Функциональность

- Создание комнат с настраиваемым временем жизни (1-24 часа)
- Опциональная защита паролем
- Real-time чат через WebSocket (Laravel Reverb)
- Presence channels – отслеживание онлайн-участников
- Индикатор печати в реальном времени
- Уведомление об истечении комнаты
- Автоматическое удаление комнат и данных через Jobs
- Управление звуком уведомлений с сохранением в localStorage
- Полностью адаптивный интерфейс

### Архитектурные решения

**Анонимность без Auth** – вместо стандартной авторизации Laravel используется сессионный доступ. Presence channels авторизуются через кастомный роут с HMAC-SHA256 подписью.

**Redis как основное хранилище чата** – сообщения хранятся в Redis списках с TTL равным времени жизни комнаты. При удалении комнаты данные очищаются автоматически.

**Jobs для фоновых задач** – `DeleteExpiredRoomJob` удаляет комнату и все связанные данные по истечении времени. `NotifyRoomExpiringJob` уведомляет участников за 10 минут до конца.

### Локальный запуск

```bash
git clone https://github.com/igorb05/anonymous-chat
cd anonymous-chat

cp .env.example .env
sail up
sail npm install

sail artisan key:generate
sail artisan migrate

sail npm run dev
sail artisan reverb:start --debug
sail artisan queue:work
```

### Деплой

Проект деплоится через Docker Compose. Caddy автоматически получает SSL сертификат.

```bash
cp .env.example .env
# заполни .env для production

docker compose -f docker-compose.prod.yml up -d --build
```
### Переменные окружения

| Переменная          | Описание                        |
| ------------------- |---------------------------------|
| `REVERB_APP_KEY`    | Ключ приложения Reverb          |
| `REVERB_APP_SECRET` | Секрет приложения Reverb        |
| `REVERB_HOST`       | Хост Reverb (`reverb` в Docker) |
| `REVERB_SCHEME`     | `http` внутри, `https` снаружи  |
| `SESSION_DRIVER`    | `redis` для продакшена          |
| `QUEUE_CONNECTION`  | `redis` для продакшена          |

---

## 🇬🇧 English

### About

A real-time anonymous chat application — create a room, share the code, start chatting. No accounts, no logs, no traces. Rooms self-destruct after expiration.

### Tech Stack

- **Laravel 12** – backend, queues, events
- **Vue 3 + Inertia.js** – reactive SPA without a separate API layer
- **Laravel Reverb** – WebSocket server for real-time functionality
- **Redis** – message storage and online participant tracking
- **PostgreSQL** – rooms and participants persistence
- **Tailwind CSS 4** – retro-terminal UI aesthetic
- **Docker + Caddy** – deployment with automatic SSL

### Features

- Room creation with configurable TTL (1-24 hours)
- Optional password protection
- Real-time chat via WebSocket (Laravel Reverb)
- Presence channels – live online participant tracking
- Real-time typing indicator
- Room expiration warning notification
- Automatic room and data cleanup via background Jobs
- Notification sound toggle with localStorage persistence
- Fully responsive interface

### Notable Technical Decisions

**Anonymity without Auth** – instead of Laravel's standard authentication, session-based access control is used throughout. Presence channels are authorized via a custom route with HMAC-SHA256 signing — no `Auth::user()` required.

**Redis as primary chat storage** – messages are stored in Redis lists with TTL matching the room's lifetime. All data is automatically purged when the room expires, leaving no traces.

**Queue-based cleanup** – `DeleteExpiredRoomJob` removes the room and all associated data on schedule. `NotifyRoomExpiringJob` broadcasts a warning to participants 10 minutes before expiration.

### Local Setup

```bash
git clone https://github.com/igorb05/anonymous-chat
cd anonymous-chat

cp .env.example .env
sail up
sail npm install

sail artisan key:generate
sail artisan migrate

sail npm run dev
sail artisan reverb:start --debug
sail artisan queue:work
```

### Production Deployment

The project uses Docker Compose for deployment. Caddy handles reverse proxying and automatically provisions SSL certificates via Let's Encrypt.

```bash
cp .env.example .env
# fill in production values

docker compose -f docker-compose.prod.yml up -d --build
```

### Environment Variables

| Variable | Description |
|---|---|
| `REVERB_APP_KEY` | Reverb application key |
| `REVERB_APP_SECRET` | Reverb application secret |
| `REVERB_HOST` | Reverb host (`reverb` in Docker) |
| `REVERB_SCHEME` | `http` internally, `https` externally |
| `SESSION_DRIVER` | `redis`  for production |
| `QUEUE_CONNECTION` | `redis`  for production |

---

## Screenshots

<p style="display: flex; justify-content: space-between;">
  <img src="public/screenshots/home.png" width="49%"/>
  <img src="public/screenshots/chat.png" width="49%"/>
</p>

---

## License

MIT
