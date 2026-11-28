# CargoTrace Global: Global Shipment Visibility & Tracking Platform

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%20%7C%208.3-777BB4?style=flat&logo=php)](https://php.net)
[![Tests](https://img.shields.io/badge/Tests-27%20Passed%20(99%20Assertions)-10B981?style=flat)]()
[![License](https://img.shields.io/badge/License-MIT-blue.svg)]()

> Final Academic Project (UAS) for **Web Programming 2** (Bachelor of Information Systems).  
> A high-reliability export logistics visibility platform designed to track Indonesian agricultural, textile, spice, and mineral commodities across global maritime corridors and international air cargo routes.

---

## 🌟 Problem Statement & Solution

Indonesian exporters face significant friction when monitoring high-value agricultural and handcrafted goods (such as Gayo Arabica Coffee, Solo Silk Batik, Jepara Solid Teak, and Maluku Spices) bound for Europe, North America, the Middle East, and Asia. Traditional tracking portals are fragmented, obscure supply chain chokepoint risks (e.g. Suez Canal, Bab-el-Mandeb, and Malacca Strait), and lack transparent ETA calculation when maritime incidents occur.

**CargoTrace Global** solves this through:
1. **Mathematical ETA Calculation Engine (`EtaService`)**: A transparent, pure calculation service factoring expected schedule, operator manual shift, and active exception delays.
2. **Strict Append-Only Event Sourcing (`TrackingService`)**: Enforces state machine transitions (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`), rejects out-of-order timestamps, and logs audit trails.
3. **Live Open-Meteo Integration**: Real-time destination port weather and maritime gale risk assessments with graceful simulation fallbacks.
4. **Automated Maritime News Syndication (`NewsService`)**: Scheduled RSS parsing from Antara, CNBC Indonesia, FreightWaves, and BBC Business with keyword filtering.
5. **Interactive Mercator SVG & Leaflet Visualizers**: Dual map support (SVG with up to x24 zoom, latitudinal relief gradients, voyage replays, and Leaflet + OSM).
6. **Carbon ESG Impact Assessment**: Automated CO2 footprint estimation ($gCO_2/ton\cdot km$) with Green Logistics Ratings (Grade A to D).
7. **Digital Document Generation**: Automated generation of Commercial Invoices, Packing Lists, Bills of Lading / Air Waybills, and Customs Checklists with dynamic QR codes.

---

## 🛠️ Tech Stack & Architecture

- **Backend**: Laravel 12.73 (PHP 8.2+), Eloquent ORM, Service Layer Pattern, Policy Authorization.
- **REST API**: Laravel Sanctum with token authentication and route-level rate limiting (`throttle:5,1` and `throttle:60,1`).
- **Database**: SQLite (out-of-the-box local development & zero-config testing) & MySQL 8.4 (production & Docker).
- **Frontend**: Laravel Blade, Tailwind CSS (inline responsive layout, zero build step required), Chart.js, Leaflet.js.
- **Testing**: PHPUnit / Pest test suite (27 feature & unit test methods, 99 assertions).
- **DevOps**: Multi-stage Dockerfile, Docker Compose with MySQL 8.4 & background scheduler, GitHub Actions CI.

---

## 🚀 Quick Setup & Installation

### Option 1: Local PHP Development (SQLite Zero-Config)
```bash
# 1. Clone repository & enter directory
git clone https://github.com/your-repo/cargotrace-global.git
cd cargotrace-global

# 2. Install dependencies
composer install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Migrate database and seed 17 Indonesian export shipments
php artisan migrate:fresh --seed

# 5. Start development server
php artisan serve
```
Visit **http://localhost:8000** in your browser.

### Option 2: Docker Compose (MySQL 8.4 + Scheduler)
```bash
docker-compose up -d --build
```

---

## 👥 Demo Examiner Credentials

All seeded accounts use password: `password`

| Role | Email | Permissions / Focus |
| :--- | :--- | :--- |
| **Admin** | `admin@cargotrace.test` | Full platform visibility, audit logs, share token management |
| **Maritime Operator** | `operator1@cargotrace.test` | Port of Tanjung Priok & Belawan maritime operations |
| **Air Cargo Operator**| `operator2@cargotrace.test` | Soekarno-Hatta Air Cargo terminal operations |
| **Indo Exporter** | `exporter@nusantara.id` | PT Nusantara Mandiri Ekspor (Customer view: own shipments only) |
| **European Buyer** | `buyer.eu@eurogourmet.de` | European Gourmet B.V. (Rotterdam & Hamburg imports) |
| **Asian Buyer** | `buyer.asia@pacifickargo.jp` | Pacific Trading Tokyo Co. (Japan & East Asia imports) |

---

## 🧪 Running Automated Tests

```bash
# Execute full test suite
php artisan test
```

---

## 📚 Project Documentation

- [Entity Relationship Diagram (ERD)](docs/ERD.md)
- [System Architecture](docs/ARCHITECTURE.md)
- [REST API Reference](docs/API.md)
- [Group Scenario Definition](docs/GROUP_SCENARIO.md)
- [Deployment Guide](docs/DEPLOY.md)
- [7-Minute Presentation Script & Lecturer Q&A](docs/PRESENTATION_GUIDE.md)
- [Known Limitations](docs/KNOWN_LIMITATIONS.md)

---

## ⚖️ Attribution & Data Disclosures

This platform adheres to open data governance and attribution guidelines:
- **Map Tiles & Satellite Imagery**:
  - **Esri World Imagery**: Tiles &copy; Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community.
  - **CartoDB & OpenStreetMap**: Map tiles &copy; [CARTO](https://carto.com/attributions), data &copy; [OpenStreetMap contributors](https://www.openstreetmap.org/copyright).
  - **OpenSeaMap**: Seamark and nautical data &copy; OpenSeaMap contributors.
  - **3D Globe Engine**: [MapLibre GL JS](https://maplibre.org/) (BSD 3-Clause).
- **Meteorological Telemetry**:
  - **Open-Meteo**: Free weather and marine wave API under Attribution-NonCommercial 4.0 International (CC BY-NC 4.0).
- **Currencies & Trade Benchmarks**:
  - **Frankfurter API**: Live reference currency exchange rates published by the European Central Bank (ECB).
  - **Drewry World Container Index (WCI)** & **Marine Bunker Fuel**: Quoted based on verified public maritime freight reports.
- **Geopolitical & Country Metadata**:
  - **REST Countries**: Open country metadata and geocoding.
  - **FlagCDN**: High-definition national flag vectors.
- **News Syndication**:
  - Headlines, summaries, and images hotlinked to verified RSS feeds from Antara Ekonomi, CNBC Indonesia, FreightWaves, Supply Chain Dive, gCaptain, The Loadstar, and BBC Business. All copyright remains with the original publishers.
- **AI Collaboration & Assistance**:
  - Architectural scaffolding, mathematical ETA formulas, realistic maritime corridor waypoints, and test coverage synthesized with AI assistance (Google DeepMind Antigravity) in accordance with academic project guidelines.
