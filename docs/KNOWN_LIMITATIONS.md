# Known Limitations & Academic Disclaimers

In accordance with academic standards and prompt guidelines:

1. **Educational Simulation Documents**:
   - The Commercial Invoice, Packing List, Bill of Lading, and Customs Clearance Checklists are educational simulation models. While using authentic INCOTERMS 2020 definitions, HS code classifications, and Indonesian PEB structures, they are not registered legal bills of sale.
2. **Open-Meteo & RSS Network Boundaries**:
   - The standalone Web Demo artifact runs client-side inside the browser. In restricted sandboxes where cross-origin network requests (CORS/CSP) are blocked, weather telemetry and news feeds fall back to labeled simulated datasets (`is_simulated = true`). The Laravel backend handles actual live Open-Meteo REST calls and live RSS parsing with Guzzle HTTP client.
3. **Satellite Vessel Position Simulation**:
   - Vessel waypoints along oceanic corridors (e.g. Strait of Malacca, Suez Canal, and Cape of Good Hope) are calculated using Great-Circle and waypoint interpolation rather than expensive paid commercial AIS satellite feeds (such as MarineTraffic / VesselFinder API).
