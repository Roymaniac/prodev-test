# ProDev Technical Test (React + Laravel)

- api: Laravel backend
- web: React frontend

## Setup

Needs a system running on PHP 8.4+, Composer, Node v22+.

From the project root run the first command below to set up the backend.
then run the second command to start both application.

```bash
    npm run setup     # first time only; resets and reseeds the database
    npm run dev       # API on <http://127.0.0.1:8000>, UI on <http://localhost:5173>

```

Open the UI address. Ctrl+C stops both.

## Automated Check Tests

```bash
    npm run test
```

## API

| Method | Path | Result |
| --- | --- | --- |
| GET | /api/positions | Positions |
| GET | /api/positions/{position}/applications?status= | One position's queue |
| PATCH | /api/applications/{application}/status | 200 saved, 422 invalid value, 409 already decided |

## Assumptions

- Single recruiter, no authentication.
- If a save succeeds but the response is lost, the retry returns 409 with the saved record, and the row corrects itself.
- No pagination at this data size.

## Key decision

A decision is written with `UPDATE ... WHERE status = 'new'`. Only New applications can change,
and a double click cannot overwrite an earlier decision made. The UI does not update
optimistically, so a failed save leaves the last saved status on screen.

## One-hour checkpoint

- Implemented schema and migrations for applications and positions.
- Implemented models and relationships for Application and Position.
- Implemented API endpoints for positions.
- Implemented API endpoints for applications.
- Fixed the ApplicationResource to include position details and status query.
- Implemented the Queue component to display applications with position and status.

## Time spent and status

About 2 hours

## AI usage

- Assisted in debugging and fixing issues with API integration.
