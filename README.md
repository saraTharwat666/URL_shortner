<div align="center">

![URL Shortener Banner](https://readme-typing-svg.herokuapp.com?font=Fira+Code&size=28&pause=1000&color=00D9FF&center=true&vCenter=true&width=600&lines=URL+Shortener+%F0%9F%94%97;Production-Grade+DevOps+Project;Docker+%7C+Laravel+%7C+Redis+%7C+MySQL)

<br/>

[![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com/)
[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Redis](https://img.shields.io/badge/Redis-DC382D?style=for-the-badge&logo=redis&logoColor=white)](https://redis.io/)
[![Nginx](https://img.shields.io/badge/Nginx-009639?style=for-the-badge&logo=nginx&logoColor=white)](https://nginx.org/)
[![Prometheus](https://img.shields.io/badge/Prometheus-E6522C?style=for-the-badge&logo=prometheus&logoColor=white)](https://prometheus.io/)
[![Grafana](https://img.shields.io/badge/Grafana-F46800?style=for-the-badge&logo=grafana&logoColor=white)](https://grafana.com/)

<br/>

> **A production-like URL shortener service built to simulate real-world DevOps workflows.**  
> 10 services. One command. Full observability.

</div>

---

## 📸 Architecture Overview

```
                        ┌─────────────────────────────────────────────┐
                        │              Docker Network                  │
                        │                                              │
 User Request           │  ┌──────────┐        ┌──────────────────┐   │
──────────────────────► │  │  Nginx   │───────►│  Laravel (PHP)   │   │
 http://localhost:8080   │  │  :8080   │        │  :9000 (FPM)     │   │
                        │  └──────────┘        └────────┬─────────┘   │
                        │                               │              │
                        │              ┌────────────────┴───────────┐  │
                        │              │                            │  │
                        │      ┌───────▼──────┐    ┌───────────────▼┐ │
                        │      │    Redis     │    │     MySQL      │ │
                        │      │  (Cache ⚡)  │    │  (Storage 🗄️)  │ │
                        │      │  :6379       │    │  :3306         │ │
                        │      └──────────────┘    └────────────────┘ │
                        │                                              │
                        │  ┌────────────┐  ┌──────────────────────┐   │
                        │  │ Prometheus │  │       Grafana        │   │
                        │  │  :9090     │  │       :3000          │   │
                        │  └────────────┘  └──────────────────────┘   │
                        │                                              │
                        │  ┌──────────────────────────────────────┐   │
                        │  │  Exporters: Redis • MySQL • Nginx    │   │
                        │  └──────────────────────────────────────┘   │
                        │                                              │
                        │  ┌──────────────────────────────────────┐   │
                        │  │   Alertmanager → Telegram 📱         │   │
                        │  └──────────────────────────────────────┘   │
                        └─────────────────────────────────────────────┘
```

---

## 💡 What Is This Project?

This project simulates how a real company like **bit.ly** or **tinyurl.com** works behind the scenes.

```
POST /api/shorten  {"url": "https://very-long-url.com/with/many/params"}
                                        ↓
                        { "short_url": "http://localhost:8080/FhiweD" }
```

**The caching flow:**
```
User clicks short link
        ↓
    Laravel checks Redis first     ⚡ (microseconds)
        ↓
    Found? → Return immediately
        ↓
    Not found? → Query MySQL → Save to Redis → Return
```

---

## 🧰 Tech Stack

| Service | Technology | Role |
|---|---|---|
| **App** | Laravel 11 (PHP 8.4) | API logic — shorten & redirect |
| **Web Server** | Nginx 1.25 | Reverse proxy |
| **Database** | MySQL 8.0 | Permanent URL storage |
| **Cache** | Redis 7.2 | In-memory fast cache |
| **Monitoring** | Prometheus v2.48 | Metrics collection |
| **Dashboard** | Grafana 10.2 | Real-time visualization |
| **Alerting** | Alertmanager | Sends alerts |
| **Notifications** | Telegram Bot | Instant alerts on phone 📱 |
| **Exporters** | Redis + MySQL + Nginx | Bridge services to Prometheus |
| **Containers** | Docker + Compose | Orchestration |

---

## 🚀 Getting Started

### Prerequisites

```bash
docker --version        # Docker 24+
docker compose version  # Compose v2+
```

### 1. Clone the project

```bash
git clone https://github.com/your-username/url-shortener.git
cd url-shortener
```

### 2. Set up environment variables

```bash
cp .env.example .env
```

### 3. Install Laravel dependencies

```bash
docker run --rm -v $(pwd)/app:/app composer install
```

### 4. Start all services

```bash
docker compose up -d
```

### 5. Run database migrations

```bash
docker compose exec app php artisan migrate
```

### 6. Done! 🎉

```bash
docker compose ps   # check all 10 services are running
```

---

## 🌐 Access Points

| Service | URL | Credentials |
|---|---|---|
| **App** | http://localhost:8080 | — |
| **Grafana** | http://localhost:3000 | admin / admin123 |
| **Prometheus** | http://localhost:9090 | — |
| **Alertmanager** | http://localhost:9093 | — |

---

## 📡 API Endpoints

### Shorten a URL
```bash
curl -X POST http://localhost:8080/api/shorten \
  -H "Content-Type: application/json" \
  -d '{"url": "https://www.google.com"}'
```
```json
{
  "short_url": "http://localhost:8080/FhiweD",
  "original_url": "https://www.google.com"
}
```

### Redirect
```bash
curl http://localhost:8080/FhiweD
# → 302 redirect to https://www.google.com
```

### Stats
```bash
curl http://localhost:8080/api/stats/FhiweD
```
```json
{
  "short_code": "FhiweD",
  "original_url": "https://www.google.com",
  "clicks": 5,
  "created_at": "2026-05-20T08:33:55.000000Z"
}
```

---

## 📊 Monitoring & Alerts

### Grafana Dashboards

| Dashboard | ID | What it shows |
|---|---|---|
| Redis | 763 | Memory, hits, connections |
| MySQL | 7362 | Queries, connections, uptime |
| Nginx | 12708 | Requests, response times |

### Alert Rules

| Alert | Condition | Severity |
|---|---|---|
| `ServiceDown` | Any service is unreachable for 30s | 🔴 Critical |
| `RedisHighMemory` | Redis memory > 200MB for 1m | 🟡 Warning |
| `MySQLHighConnections` | MySQL connections > 100 for 1m | 🟡 Warning |

### Telegram Notification Example
```
🚨 Alert: ServiceDown
Status: firing
• Service redis is down!
```

---

## 📁 Project Structure

```
url-shortener/
│
├── docker-compose.yml          # All 10 services defined here
├── .env                        # Secrets & config (not committed)
├── .env.example                # Template for .env
│
├── app/                        # Laravel application
│   ├── Dockerfile              # PHP 8.4-fpm-alpine image
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   └── UrlController.php   # shorten, redirect, stats
│   │   └── Models/
│   │       └── Url.php             # URL model
│   ├── database/migrations/
│   │   └── *_create_urls_table.php
│   └── routes/
│       ├── api.php             # POST /shorten, GET /stats
│       └── web.php             # GET /{shortCode} redirect
│
├── nginx/
│   └── conf.d/
│       └── default.conf        # Nginx reverse proxy config
│
├── mysql/
│   ├── init.sql                # DB initialization
│   └── my.cnf                  # MySQL exporter credentials
│
└── monitoring/
    ├── prometheus/
    │   ├── prometheus.yml      # Scrape config + alerting
    │   └── alerts.yml          # Alert rules
    ├── alertmanager/
    │   └── alertmanager.yml    # Telegram notification config
    └── grafana/                # Dashboard configs
```

---

## 🔧 Useful Commands

```bash
# View all running services
docker compose ps

# View live logs
docker compose logs -f

# View logs for one service
docker compose logs -f app

# Restart a service
docker compose restart redis

# Enter a container
docker compose exec app bash
docker compose exec mysql mysql -u root -p

# Check Redis cache
docker compose exec redis redis-cli KEYS "*"

# Stop everything
docker compose down

# Stop and wipe all data
docker compose down -v
```

---

## 🧠 Key Concepts Learned

- ✅ Writing a **Dockerfile** for a PHP/Laravel application
- ✅ How **Nginx** acts as a reverse proxy in front of PHP-FPM
- ✅ Why **Redis** exists and the caching pattern (`cache-aside`)
- ✅ **Docker Compose** networking with service name DNS
- ✅ **Health checks** and `depends_on` conditions
- ✅ How **Prometheus exporters** bridge services to metrics
- ✅ Building **Grafana dashboards** from real data
- ✅ Writing **alert rules** and routing to **Telegram**
- ✅ Managing secrets with **environment variables**

---

## 📝 Environment Variables

| Variable | Description | Example |
|---|---|---|
| `DB_HOST` | MySQL container name | `mysql` |
| `DB_DATABASE` | Database name | `urlshortener` |
| `DB_USERNAME` | MySQL user | `laravel` |
| `DB_PASSWORD` | MySQL password | `secret123` |
| `DB_ROOT_PASSWORD` | MySQL root password | `rootsecret123` |
| `REDIS_HOST` | Redis container name | `redis` |
| `CACHE_DRIVER` | Laravel cache driver | `redis` |
| `GRAFANA_PASSWORD` | Grafana admin password | `admin123` |
| `GRAFANA_USER` | Grafana admin username | `admin` |

---

<div align="center">

**Built with ❤️ as a hands-on DevOps learning project**

`Docker` · `Docker Compose` · `Nginx` · `Laravel` · `PHP-FPM` · `Redis` · `MySQL` · `Prometheus` · `Grafana` · `Alertmanager` · `Telegram`

</div>