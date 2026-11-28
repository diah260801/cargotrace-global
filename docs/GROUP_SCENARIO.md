# Group Scenario Configuration

In accordance with the Web Programming 2 course brief:
- **Scenario A**: Threshold = 12 Hours
- **Scenario B**: Threshold = 18 Hours *(Selected Baseline)*
- **Scenario C**: Threshold = 24 Hours

### Active Configuration: Scenario B (18 Hours)

```ini
CARGO_DELAY_LOW_MAX_HOURS=6
CARGO_DELAY_THRESHOLD_HOURS=18
CARGO_GROUP_SCENARIO=B
```

### Delay Severity Matrix

$$\text{Severity} = \begin{cases}
\text{ON\_TIME}, & \text{Delay} \le 0 \text{ hours} \\
\text{LOW}, & 0 < \text{Delay} \le 6 \text{ hours} \\
\text{MEDIUM}, & 6 < \text{Delay} \le 18 \text{ hours} \\
\text{HIGH}, & \text{Delay} > 18 \text{ hours}
\end{cases}$$

### Active Test Case Verification

1. **Shipment `CT-2411-0004` (Surabaya &rarr; Los Angeles)**:
   - Exception: `PORT_CONGESTION` (+28h delay) + Manual Shift (+20h).
   - Total Delay = 48 hours &gt; 18h &rarr; **HIGH SEVERITY**.
2. **Shipment `CT-2411-0002` (Jakarta &rarr; Hamburg - Air Cargo)**:
   - Exception: `CUSTOMS_HOLD` (+12h delay) + Manual Shift (+6h).
   - Total Delay = 18 hours = 18h &rarr; **MEDIUM SEVERITY** (exact boundary test).
3. **Shipment `CT-2411-0003` (Jakarta &rarr; Dubai - Air Cargo)**:
   - Exception: `WEATHER_DELAY` (+5h delay).
   - Total Delay = 5 hours &le; 6h &rarr; **LOW SEVERITY**.
4. **Shipment `CT-2411-0001` (Belawan &rarr; Rotterdam)**:
   - Total Delay = 0 hours &rarr; **ON_TIME**.
