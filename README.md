# Weather API Wrapper Service

A simple PHP service to wrap weather API calls, providing a unified interface for weather data retrieval.

---

## 1. Requirements
- PHP 7.4 or higher
- Composer

## 2. Installation
Clone the repository and install dependencies:

```bash
git clone https://github.com/yourusername/weather-api-wrapper-service.git
cd weather-api-wrapper-service
composer install
```

## 3. Running the Project
Start the built-in PHP server:

```bash
php -S localhost:8000 -t public
```
Access the service at [http://localhost:8000](http://localhost:8000)

---

## 4. Project Roadmap
See the full roadmap at [roadmap.sh](https://roadmap.sh/projects/weather-api-wrapper-service).

---

## 5. Future Features
- **Rate Limiting (Native):** Add native rate limiting to control API usage.
- **Unit Testing:** Implement unit tests for core functionality.
- **Minimalist Frontend:** Create a minimal frontend for quick weather queries.
- **CLI Version:** Provide a command-line interface for weather data retrieval.

---

## 6. API Documentation

### 6.1 Overview
The Timeline Weather API provides unified access to weather data across the globe. It supports fast performance, global coverage, and hyperlocal accuracy. You can retrieve weather data for any time range (past, present, or future) using a single API call.

### 6.2 Base URL
```
https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/
```

### 6.3 Endpoints
- `/timeline/[location]` – Forecast queries.
- `/timeline/[location]/[date1]/[date2]` – Queries for a specific date range.

### 6.4 Example Requests
- Forecast for next 15 days:
  ```
  https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/London,UK?key=YOUR_API_KEY
  ```
- Forecast by latitude/longitude:
  ```
  https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/38.9697,-77.385?key=YOUR_API_KEY
  ```
- Date range request:
  ```
  https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/London,UK/2020-10-01/2020-12-31?key=YOUR_API_KEY
  ```
- Specific time request:
  ```
  https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/London,UK/2020-12-15T13:00:00?key=YOUR_API_KEY
  ```
- Dynamic period request:
  ```
  https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/London,UK/last30days?key=YOUR_API_KEY
  ```

### 6.5 Main Parameters
- `location` (required): Address, partial address, latitude/longitude, or ZIP code.
- `date1` (optional): Start date (yyyy-MM-dd or UNIX time or dynamic period).
- `date2` (optional): End date (yyyy-MM-dd or UNIX time).

### 6.6 Query Parameters
- `key` (required): Your API key.
- `unitGroup` (optional): us, uk, metric, base.
- `lang` (optional): Output language (e.g., en, es, fr, etc.).
- `include` (optional): Sections to include (days, hours, minutes, alerts, current, obs, fcst, stats, etc.).
- `elements` (optional): Specific weather elements (e.g., tempmax, tempmin, temp).
- `options` (optional): Additional options (nonulls, noheaders).
- `contentType` (optional): Output format (json, flatjson, csv).
- `iconSet` (optional): Icon set for weather conditions.
- `timezone` (optional): Timezone for input/result dates.
- `maxDistance`, `maxStations`, `elevationDifference`, `locationNames`, `forecastBasisDate`, `forecastBasisDay`: Advanced options.

### 6.7 Response Format
Responses are returned in JSON (default), flatjson, or CSV. Example JSON response:

```json
{
   "queryCost": 168,
   "latitude": 38.9598,
   "longitude": -77.3545,
   "resolvedAddress": "Reston, VA, United States",
   "address": "Reston,VA",
   "timezone": "America/New_York",
   "tzoffset": -4.0,
   "days": [
      {
         "datetime": "2025-06-01",
         "tempmax": 68.0,
         "tempmin": 44.9,
         "temp": 58.6,
         "humidity": 56.4,
         "precip": 0.0,
         "windspeed": 14.4,
         "pressure": 1009.5,
         "cloudcover": 61.6,
         "sunrise": "05:45:46",
         "sunset": "20:29:24",
         "conditions": "Partially cloudy",
         "icon": "partly-cloudy-day",
         "stations": ["KIAD", "KJYO"],
         "hours": [ ... ]
      }
   ],
   "stations": { ... }
}
```

### 6.8 Response Elements
Common elements include:
- `cloudcover`, `conditions`, `description`, `datetime`, `datetimeEpoch`, `dew`, `feelslike`, `humidity`, `icon`, `moonphase`, `precip`, `precipprob`, `preciptype`, `pressure`, `snow`, `snowdepth`, `sunrise`, `sunset`, `temp`, `tempmax`, `tempmin`, `uvindex`, `visibility`, `winddir`, `windgust`, `windspeed`, etc.

### 6.9 Error Handling
HTTP response codes:
- 200 OK: Success
- 400 BAD_REQUEST: Invalid request/parameters
- 401 UNAUTHORIZED: API key/account issue
- 404 NOT_FOUND: Invalid endpoint
- 429 TOO_MANY_REQUESTS: Rate limit exceeded
- 500 INTERNAL_SERVER_ERROR: General error

### 6.10 OpenAPI Specification
For integration with OpenAPI/Swagger tools:
- [OpenAPI JSON](https://www.visualcrossing.com/weather/specs/visualcrossing-weather-api-openapi.json)
- [OpenAPI YAML](https://www.visualcrossing.com/weather/specs/visualcrossing-weather-api-openapi.yaml)
- [Swagger JSON](https://www.visualcrossing.com/weather/specs/visualcrossing-weather-api-swagger.json)

---

For more details, visit the official [Visual Crossing Weather API Documentation](https://www.visualcrossing.com/weather-data-documentation).

---

## 7. License
MIT
