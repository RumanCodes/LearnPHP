# AGENTS.md

## Running the app

```bash
php -S localhost:8000
```

- Access at `http://localhost:8000/index.php`
- No build step required

## Architecture

- Plain PHP app (no framework)
- Data stored in text files under `includes/*.txt` — no database
- Entry points: `index.php`, `use_database.php`, `use_form_data.php`, etc.

## Verification

- `curl http://localhost:8000` returns 200 if running
- No test suite, linting, or type checking configured