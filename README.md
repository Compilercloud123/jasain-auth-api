# jasain-auth-api

Authentication & JWT service (login, register, verify, JWKS)

## Overview

AWS Lambda function for JASAIN platform.

- **Runtime**: PHP 8.3 (Bref)
- **Framework**: Laravel
- **Entry Point**: public/index.php

## Project Structure

```
jasain-auth-api/
├── public/
│   └── index.php          # Lambda entry point
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── Providers/
├── config/
├── database/
│   └── migrations/
├── routes/
│   └── api.php
├── bootstrap/
├── artisan
├── composer.json
├── .gitignore
├── LICENSE
└── README.md
```

## Deployment

### Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### Package for Lambda

```bash
zip -r jasain-auth-api.zip . -x "vendor/*" -x ".*" -x "tests/*" -x "storage/*"
```

### Deploy via AWS CLI

```bash
aws lambda update-function-code \
    --function-name jasain-auth \
    --zip-file fileb://jasain-auth-api.zip \
    --region ap-southeast-3
```

## Environment Variables

See `.env.example` for required variables. Copy to `.env` and fill in values.

⚠️ **Never commit `.env` to version control.**

## License

MIT