# AI Assistant Laravel Projects

This workspace contains two separate Laravel 11 applications:

- `frontend/` – Laravel V11 Blade + Tailwind CSS interface
- `backend/` – Laravel V11 API controller and route for OpenAI integration

## Requirements

- PHP 8.1+ (PHP 8.5 recommended)
- Composer
- Node.js and npm
- OpenAI API key

## Setup

### 1. Backend

1. Open `backend/.env` and set your OpenAI API key:

```env
OPENAI_API_KEY=your_openai_api_key_here
OPENAI_API_URL=https://api.openai.com/v1
```

2. Install PHP dependencies:

```bash
cd backend
composer install
```

3. Start the backend server:

```bash
php artisan serve --port=8001
```

### 2. Frontend

1. Open `frontend/.env` and confirm the backend URL:

```env
BACKEND_API_URL=http://127.0.0.1:8001
```

2. Install frontend dependencies and run Vite:

```bash
cd frontend
npm install
npm run dev
```

3. Access the frontend UI in the browser at:

```bash
cd frontend
composer install
php artisan serve --port=8000
```

```text
http://127.0.0.1:8000
```

## Usage

1. Paste raw text into the input area.
2. Click input under `Original Prompt`.
3. The frontend sends the text to the backend.
4. The backend calls OpenAI `gpt-4o-mini` and returns parsed JSON.
5. The frontend displays the results in two distinct sections.

## Notes

- `frontend` is a Blade + Tailwind UI app.
- `backend` is a Laravel controller route that handles the OpenAI request.
- This project is not using MySql.
- For local development, run the backend on port `8001` and the frontend on Vite's default port.
