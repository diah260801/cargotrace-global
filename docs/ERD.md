# Entity Relationship Diagram (ERD) & Database Schema

The database design strictly enforces normalized relational integrity, append-only event logs, and role-based data isolation.

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "customer books"
    USERS ||--o{ SHIPMENTS : "operator handles"
    USERS ||--o{ USER_NOTIFICATIONS : "receives"
    USERS ||--o{ AUDIT_LOGS : "triggers"
    CARRIERS ||--o{ SHIPMENTS : "operates"
    LOCATIONS ||--o{ SHIPMENTS : "origin port"
    LOCATIONS ||--o{ SHIPMENTS : "destination port"
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "records (append-only)"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "encounters"
    SHIPMENTS ||--o{ USER_NOTIFICATIONS : "references"

    USERS {
        bigint id PK
        string name
        string email UK
        string role "admin | operator | customer"
        string company_name
        string phone
        string password
        timestamps created_at
    }

    CARRIERS {
        bigint id PK
        string code UK "NSL, PMR, OCA, SKB, ATL"
        string name
        string mode "SEA | AIR | MULTIMODAL"
        string contact
        boolean active
    }

    LOCATIONS {
        bigint id PK
        string code UK "UN/LOCODE e.g. IDJKT, NLRTM"
        string name
        string city
        string country_code
        string country_name
        decimal latitude
        decimal longitude
        string timezone
        string currency
        decimal customs_duty_rate
        boolean is_origin
    }

    SHIPMENTS {
        bigint id PK
        string reference UK "CT-YYMM-NNNN"
        bigint customer_id FK
        bigint handler_id FK
        bigint carrier_id FK
        bigint origin_id FK
        bigint destination_id FK
        string cargo_type
        decimal weight_kg
        decimal volume_m3
        datetime expected_departure
        datetime expected_arrival
        datetime actual_arrival
        int manual_shift_hours
        string status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, CANCELLED"
        string share_token UK
        timestamps created_at
    }

    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string description
        string hs_code
        int quantity
        string unit
        decimal unit_value
        decimal total_value
    }

    TRACKING_EVENTS {
        bigint id PK
        bigint shipment_id FK
        string kind "NORMAL | EXCEPTION"
        string status_at_time
        string location_name
        decimal latitude
        decimal longitude
        int milestone_percentage "25, 50, 75, 100"
        text description
        datetime recorded_at
        timestamp created_at "Strictly Append-Only"
    }

    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        string type "CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION, DAMAGED, MISROUTED, DOCUMENTATION_ISSUE"
        string severity "LOW | MEDIUM | HIGH"
        int delay_hours
        string status "OPEN | INVESTIGATING | RESOLVED"
        text description
        datetime resolved_at
    }

    NEWS_ITEMS {
        bigint id PK
        string url UK
        string title
        text image_url
        string source
        string region "id | intl"
        string category
        text summary
        datetime published_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string entity_type
        bigint entity_id
        json old_values
        json new_values
        string ip_address
        timestamp created_at
    }
```
