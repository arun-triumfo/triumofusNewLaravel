# Environment Variables Configuration

**IMPORTANT**: All environment variables are REQUIRED. No fallback values are provided. You must configure all values in your `.env` file.

## Application Settings
```
APP_NAME="Your Company Name"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=https://yourdomain.com  # Your website URL - REQUIRED
```

## Company Information (REQUIRED)
```
COMPANY_STREET_ADDRESS="Your Street Address"
COMPANY_CITY="Your City"
COMPANY_STATE="Your State"
COMPANY_POSTAL_CODE="Your Postal Code"
COMPANY_COUNTRY="Your Country Code"
COMPANY_PHONE="Your Phone Number"
```

## Mail Configuration (REQUIRED)
```
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Your Company Name"
MAIL_TO_ADDRESS=contact@yourdomain.com
MAIL_BCC_ADDRESS_1=  # Optional - leave empty if not needed
MAIL_BCC_ADDRESS_2=  # Optional - leave empty if not needed
MAIL_BCC_ADDRESS_3=  # Optional - leave empty if not needed
MAIL_DISABLE_SEND=false  # Set to true to disable email sending (for testing)
```

## Database Configuration
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## Important Notes
- **NO FALLBACK VALUES**: All environment variables must be set in `.env` file
- **NO STATIC LINKS**: All website URLs use `APP_URL` from .env
- **NO STATIC EMAILS**: All email addresses must be configured in .env
- **NO HARDCODED CREDENTIALS**: All SMTP credentials must be in .env
- This setup is domain-agnostic and can be used on any domain
- BCC email addresses are optional - leave empty if not needed

