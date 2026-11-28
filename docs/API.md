# REST API Reference (Laravel Sanctum)

All API responses return structured JSON. Protected routes require `Authorization: Bearer <sanctum_token>`.

### Authentication Endpoints

| Method | Endpoint | Throttle | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | 5/min | Authenticate user and issue Sanctum token |
| `POST` | `/api/register` | 5/min | Register as customer exporter |
| `GET` | `/api/user` | Auth | Get current authenticated user details |
| `POST` | `/api/logout` | Auth | Invalidate current access token |

### Shipments & Visibility Operations

| Method | Endpoint | Authorization | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/shipments` | Auth | List shipments (scoped to customer; operators & admin see all) |
| `POST` | `/api/shipments` | Auth | Book a new export shipment |
| `GET` | `/api/shipments/{id}` | Policy `view` | View shipment details with calculated ETA |
| `PUT` | `/api/shipments/{id}` | Policy `update` | Update details (handler operator or admin only; rejected if terminal) |
| `DELETE` | `/api/shipments/{id}` | Policy `delete` | Delete shipment (only allowed for `CREATED`, `BOOKED`, `CANCELLED`) |
| `POST` | `/api/shipments/{id}/tracking` | Policy `update` | Append tracking event & transition status with row lock |
| `POST` | `/api/shipments/{id}/exceptions`| Policy `update` | Raise exception incident (`CUSTOMS_HOLD`, etc.) |
| `PUT` | `/api/exceptions/{id}/resolve` | Policy `update` | Mark exception as resolved |
| `POST` | `/api/shipments/{id}/share` | Staff only | Generate cryptographically secure 32-char public token |
| `DELETE` | `/api/shipments/{id}/share` | Staff only | Revoke public tracking token |

### Master Data & Utilities

| Method | Endpoint | Access | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/carriers` | Auth | List registered shipping lines and airlines |
| `GET` | `/api/locations` | Auth | List Indonesian origin ports and foreign destinations |
| `GET` | `/api/weather?lat=&lon=` | Auth | Open-Meteo live port weather or labeled simulation |
| `GET` | `/api/co2-analysis/{id}` | Auth | ESG CO2 footprint and Green Logistics score |
| `GET` | `/api/audit-logs` | Admin only | Audit trail logs with JSON old/new diffs |

### Public Tracking (Unauthenticated)

| Method | Endpoint | Throttle | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/track/{token}` | 60/min | Public tracking via 32-char token (redacted sensitive data) |
| `GET` | `/api/track-ref/{reference}` | 60/min | Public search by reference format (CT-YYMM-NNNN) |
| `GET` | `/api/news?region=id\|intl` | Public | Curated trade and maritime news |
