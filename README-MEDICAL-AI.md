# Medical Services AI Laravel App

This Laravel app is built for government hospital help desks, OPD counters, lab report review, and X-ray explanation support.

## Setup

Add a fresh OpenAI key to `.env`:

```env
OPENAI_API_KEY=your_new_key_here
OPENAI_MODEL=gpt-4.1-mini
```

Do not use any API key that was pasted into chat. Revoke exposed keys and create a new one.

## Run

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Open:

```text
http://127.0.0.1:8000
```

## Features

- Laravel 12 project structure
- Upload PDF, JPG, PNG, WEBP medical files
- Lab report, prescription, discharge summary, and X-ray support
- X-ray output is limited to review points and specialist questions
- Suggested hospital department
- Urgent flags for critical visible findings
- Responsive hospital-friendly UI
- Clear AI-generated disclaimer

## Medical Safety

This is not a diagnostic system. It must not replace a doctor, radiologist, pathologist, or emergency clinician. For severe symptoms or critical values, route the patient to urgent medical care.
