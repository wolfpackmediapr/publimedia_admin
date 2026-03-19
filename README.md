# PubliMedia Admin

Legacy PHP administration panel for media monitoring and advertising tracking system.

## Overview

PubliMedia Admin is a comprehensive media tracking and management system designed for monitoring advertisements, news coverage, and media placements across multiple channels (press, radio, TV).

## Features

- **Client Management** - Track clients and their media campaigns
- **Advertisement Tracking** - Monitor ads across press, radio, and TV
- **News Monitoring** - Track news mentions and coverage
- **Tariff Management** - Manage advertising rates and pricing
- **Reporting** - Generate detailed reports on media coverage and ad performance
- **Multi-media Support** - Press, radio, and TV tracking in one platform
- **User Management** - Role-based access control and user administration

## Tech Stack

- **Backend**: PHP with MySQLi
- **Database**: MySQL/MariaDB
- **Frontend**: HTML/CSS with custom panel styling
- **JavaScript**: Custom scripts for data visualization and UI interactions

## Project Structure

```
publimedia_admin/
├── images/           # UI assets and icons
├── lib/             # Third-party libraries
├── lang/            # Language files (Spanish)
├── calendar/        # Calendar component
├── *.php            # Application pages and modules
└── db.php           # Database connection layer
```

## Key Modules

- **Clientes** (Clients) - Client database and management
- **Anuncios** (Advertisements) - Ad tracking for press/radio/TV
- **Noticias** (News) - News monitoring and clipping
- **Tarifas** (Rates) - Advertising rate management
- **Reportes** (Reports) - Analytics and reporting
- **Usuarios** (Users) - User and permissions management

## Security Notes

- This is a legacy application - review all user inputs for SQL injection vulnerabilities
- Session management uses basic PHP sessions
- Authentication handled via `advsecu.php`
- Database credentials should be stored in `ewconfig.php` (not in repo)

## Development

This is a legacy codebase maintained for historical client data access. New features should be developed in modern frameworks.

## Maintenance

- Regular security updates recommended
- PHP 7.4+ required (mysqli functions)
- MySQL 5.7+ or MariaDB 10.2+

---

**WolfPack Media PR** - Media Monitoring & Analytics
