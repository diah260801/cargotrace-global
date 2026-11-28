# 7-Minute Presentation Script & Examiner Q&A Guide

## ⏱️ 7-Minute Live Demo Timeline

| Time | Agenda & Visual Focus | Script Notes |
| :--- | :--- | :--- |
| **00:00 - 01:00** | **Problem & Value Proposition** | "Good morning lecturers. Indonesian exporters of coffee, textiles, teak, and spices struggle with fragmented tracking and lack of transparent delay calculations. CargoTrace Global solves this by uniting real-time visibility, automated ETA calculations, and ESG decarbonization metrics." |
| **01:00 - 02:30** | **Interactive World Map & Replay** | "Here on our SVG Mercator World Map, we display 17 export shipments from 7 Indonesian ports. Notice the realistic relief textures and radial oceanic gradient. Let's search 'Germany'—the map flies directly to Hamburg, displaying port specs, local time, and custom tariffs. Now watch the voyage replay slider as our coffee consignment moves along the shipping lane." |
| **02:30 - 03:45** | **Delayed Shipment & Pure `EtaService`** | "Let's inspect shipment `CT-2411-0004` to Los Angeles. Notice the red polyline indicating a delay. Our `EtaService` transparently computes: `ETA = expected + manual shift + active exceptions`. With 48h total delay, it exceeds our Group Scenario B threshold (18h), triggering a **HIGH** severity badge." |
| **03:45 - 04:45** | **Order Calculator & Incoterm Matrix** | "On the Global Orders screen, exporters can input cargo weight and value. Our engine instantly compares Sea vs Air vs Multimodal with 'Cheapest / Fastest / Greenest' badges, calculating landed costs, insurance, and exact CO2 emissions ($gCO_2/ton\cdot km$)." |
| **04:45 - 05:45** | **Digital Documents & Public Tracking** | "Under export compliance, we generate printable Commercial Invoices, Packing Lists, Bills of Lading, and Customs Checklists with dynamic QR codes. Demonstrating security: Staff can generate a 32-character public tracking token. The public view redacts consignee identity, gross weights, and internal incident logs." |
| **05:45 - 06:30** | **Automated Maritime News Syndication** | "In our news service, a scheduled background worker synchronizes RSS feeds from Antara, CNBC Indonesia, FreightWaves, and BBC Business every 30 minutes, automatically extracting images and filtering relevant supply chain keywords." |
| **06:30 - 07:00** | **Architecture, Tests & Conclusion** | "CargoTrace Global is built with Laravel 12 on a clean Service Layer. We have **27 automated tests passing with 99 assertions**, zero console errors, and full Docker deployment support. Thank you, we are ready for questions." |

---

## 🎓 5 Expected Lecturer Questions & Expert Answers

### Q1: "Why did you separate `EtaService` from the Eloquent Database model?"
> **Answer**:  
> "Separating `EtaService` as a pure computational service ensures that ETA and delay severity calculations have zero database side-effects and can be tested with 100% determinism. It allows us to easily test edge boundaries (e.g. exactly 6 hours for LOW, exactly 18 hours for MEDIUM in Scenario B) in unit tests without having to seed or mock database records."

### Q2: "How do you guarantee that public tracking links do not leak sensitive business data?"
> **Answer**:  
> "We enforce data protection on two levels: First, public tokens are generated using cryptographically secure random 32-character strings (`Str::random(32)`), with revocation logging an audit trail. Second, the controller passes data through a dedicated public sanitizer that deliberately excludes customer foreign keys, customer names, corporate phone numbers, package gross weights, and item pricing, exposing only transport mode, reference, status, and NORMAL waypoint events."

### Q3: "What prevents an operator from recording conflicting or backward timestamps in the tracking history?"
> **Answer**:  
> "In `TrackingService`, every event creation runs within a database transaction with a row-level write lock (`lockForUpdate()`). Before committing, the service queries the latest recorded event. If the new event timestamp is earlier than the previous event, the service throws an `InvalidArgumentException` and rolls back the transaction. Furthermore, `tracking_events` omits `updated_at`, ensuring the log is strictly append-only."

### Q4: "How does the system ensure that one failing RSS news feed does not bring down the rest of the application?"
> **Answer**:  
> "Our `NewsService` wraps each feed request in individual try-catch blocks with a 5-second HTTP timeout. If one feed (e.g., Supply Chain Dive) returns an HTTP 500 or network timeout, the exception is logged as a non-fatal warning while the loop proceeds to process Antara, CNBC, and FreightWaves. We verified this resilience using `Http::fake()` in `NewsTest`."

### Q5: "What makes your implementation stand out beyond the basic brief requirements?"
> **Answer**:  
> "We implemented three high-impact innovations:  
> 1. An **ESG Maritime Decarbonization Engine** that calculates real carbon emissions ($gCO_2/ton\cdot km$) with Green Logistics ratings and tree-offset counts.  
> 2. A **Global Maritime Strategic Chokepoint Radar** monitoring live congestion in the Strait of Malacca, Suez Canal, and Bab-el-Mandeb.  
> 3. **Dual Map Architecture**: Leaflet + OpenStreetMap for granular detail, paired with a custom Mercator SVG map supporting x24 zoom and live voyage replays."
