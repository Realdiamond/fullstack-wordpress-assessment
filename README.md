# Technical Assessment Submission

This repository contains my solutions for:

- Section A2 (WordPress Plugin Development)
- Section B Question 1 (Fullstack Blog Post Viewer with Pagination and Search)

## Project Structure

```text
fullstack-wordpress-assessment/
  backend/
  frontend/
  wordpress/
    realdiamond-settings/
```

## Requirements Met

- Frontend runs on port 3000 (`react-scripts start` default)
- Backend default port is 5000
- WordPress plugin includes:
  - Admin settings page
  - Saved option (company name)
  - Frontend shortcode output

## Backend Setup (Node.js/Express)

```bash
cd backend
npm install
npm start
```

Default backend URL:

```text
http://localhost:5000
```

API endpoint:

```text
GET /posts?page=1&limit=5&search=keyword
```

## Frontend Setup (React)

```bash
cd frontend
npm install
npm start
```

Default frontend URL:

```text
http://localhost:3000
```

The frontend calls the backend at:

```text
http://localhost:5000
```

## WordPress Plugin Setup (Section A2)

1. Copy `wordpress/realdiamond-settings` into your WordPress install at `wp-content/plugins/`.
2. Activate `Realdiamond Settings` from the Plugins screen.
3. Open `Studio Settings` in wp-admin.
4. Save the company name option.
5. Use shortcode `[company_name]` in a page or post.

## Local macOS Port 5000 Conflict (Optional)

If port 5000 is unavailable on your machine, run backend and frontend with these overrides:

Backend:

```bash
cd backend
PORT=5050 npm start
```

Frontend (new terminal):

```bash
cd frontend
REACT_APP_API_BASE_URL=http://localhost:5050 npm start
```

This override is only for local development. Submission defaults remain frontend 3000 and backend 5000.
