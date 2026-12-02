# Homezy Mock Server

A temporary REST API backend using [json-server](https://github.com/typicode/json-server) for frontend development without a live Laravel backend.

## Setup

```bash
cd mock-server
npm install
npm start
```

Server runs at: `http://localhost:3001`

## Available Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/services` | List all services |
| GET | `/api/services/:id` | Get a service |
| GET | `/api/providers` | List all providers |
| GET | `/api/providers/:id` | Get a provider |
| GET | `/api/bookings` | List all bookings |
| POST | `/api/bookings` | Create a booking |
| PATCH | `/api/bookings/:id` | Update booking status |
| GET | `/api/applications` | List all applications |
| POST | `/api/applications` | Submit an application |
| PATCH | `/api/applications/:id` | Update application status |
| GET | `/api/users` | List users |
| GET | `/api/stats/summary` | Get platform stats |

## Filtering & Querying

```bash
# Filter by field
GET /api/providers?available=true
GET /api/bookings?status=pending
GET /api/services?category=trade

# Pagination
GET /api/services?_page=1&_limit=6

# Sort
GET /api/providers?_sort=rating&_order=desc
```

## Notes

- Data is persisted in `db.json` — changes via POST/PATCH/DELETE are saved automatically.
- This server is for **development only**. Replace with the Laravel API before production.
- Routes prefixed with `/api/` are mapped via `routes.json`.
