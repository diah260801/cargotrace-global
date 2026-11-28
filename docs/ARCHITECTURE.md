# System Architecture

CargoTrace Global adheres to modern enterprise separation of concerns with a dedicated Service Layer, Policy Authorization, and immutable append-only telemetry.

```
       [ HTTP Clients / Browsers / Postman ]
                        │
                        ▼
            [ SecurityHeaders Middleware ]
            [ SetLocale Middleware (i18n) ]
            [ Rate Limiting (Throttle) ]
                        │
       ┌────────────────┴────────────────┐
       ▼                                 ▼
[ Web Controllers (Blade) ]    [ REST API Controllers (Sanctum) ]
       │                                 │
       └────────────────┬────────────────┘
                        │
                        ▼
             [ FormRequest Validation ]
             [ Policy Layer (ShipmentPolicy) ]
                        │
                        ▼
          ┌───────────────────────────┐
          │       SERVICE LAYER       │
          ├───────────────────────────┤
          │ • EtaService              │ (Pure calculation, no DB dependencies)
          │ • TrackingService         │ (DB transactions, state machine, append-only)
          │ • ShipmentService         │ (Business rules, lifecycle guard)
          │ • ExceptionService        │ (Incident triage & resolution)
          │ • WeatherService          │ (Open-Meteo HTTP client + fallback)
          │ • NewsService             │ (RSS parser & XML namespace handler)
          │ • CarbonFootprintService  │ (Maritime & Aviation ESG CO2 factors)
          └─────────────┬─────────────┘
                        │
                        ▼
             [ Eloquent Models & DB ]
      (Protected $fillable & Append-Only Tables)
                        │
                        ▼
       [ SQLite / MySQL 8.4 Relational Database ]
```

### Key Architectural Pillars

1. **Pure Computational Service (`EtaService`)**:
   - `EtaService` contains zero direct SQL calls. It takes expected timestamps and integer delay variables, outputting immutable Carbon dates and severity tiers (`ON_TIME`, `LOW`, `MEDIUM`, `HIGH`).
   - Easily unit tested in isolation.

2. **Immutable Append-Only Tracking**:
   - Tracking events (`tracking_events`) omit `$updated_at`. Once recorded, physical history cannot be mutated.
   - Enforces chronological timestamps: prevents retroactive insertion earlier than the latest event.

3. **Mass-Assignment Guard**:
   - `Shipment::$fillable` strictly excludes `status` and `actual_arrival`. These attributes can only be modified through validated state machine transitions in `TrackingService`.

4. **Public Tracking Data Redaction**:
   - The public `/track/{token}` and `/api/track/{token}` endpoints use a dedicated sanitized resource transformer that strips commercial consignee identity, gross weights, itemized financial values, and internal incident discussions.
