# Turnaround Time (TAT) Stop Clock System

## Overview
A case management system with **Turnaround Time (TAT) Stop Clock** functionality built with PHP 7.2 and JSON file-based storage, designed for deployment on IIS with CodeIgniter 3-style routing.

## Features
- **Dashboard** — Real-time overview of all cases with TAT metrics
- **Case Management** — Create, view, and manage cases with full status tracking
- **Stop Clock Mechanism** — Automatically pause/resume TAT counter based on case status
- **TAT Calculation** — Active TAT vs Calendar TAT with visual breakdown bars
- **TAT Reports** — Comprehensive reporting with efficiency percentages
- **Audit Trail** — Full logging of all stop clock and status change events
- **JSON Storage** — No database required; all data stored in JSON files

## Requirements
- **IIS** (Internet Information Services) with URL Rewrite module
- **PHP 7.2** (configured as FastCGI handler in IIS)
- Write permissions on the `data/` directory

## Installation on IIS

### 1. Copy Files
Copy the entire `tat/` folder to your IIS web root, for example:
```
C:\inetpub\wwwroot\tat\
```

### 2. Ensure URL Rewrite Module
Install the **IIS URL Rewrite Module** from:
https://www.iis.net/downloads/microsoft/url-rewrite

The included `web.config` handles all routing automatically.

### 3. Set PHP Handler
Make sure PHP 7.2 is configured as a FastCGI handler in IIS:
- Open **IIS Manager**
- Select your site → **Handler Mappings**
- Verify `*.php` maps to PHP FastCGI

### 4. Set Directory Permissions
Grant **IIS_IUSRS** write permissions on the `data/` folder:
```
icacls "C:\inetpub\wwwroot\tat\data" /grant "IIS_IUSRS:(OI)(CI)M"
```

### 5. Access the System
Open your browser and navigate to:
```
http://localhost/tat/
```

## Directory Structure
```
tat/
├── index.php                     # Front controller / router
├── web.config                    # IIS URL rewrite rules
├── .htaccess                     # Apache fallback
├── data/                         # JSON data storage (auto-created)
│   ├── cases.json
│   ├── statuses.json
│   ├── stop_clocks.json
│   └── audit_logs.json
└── application/
    ├── controllers/
    │   ├── BaseController.php
    │   ├── Dashboard.php
    │   ├── Cases.php
    │   ├── Api.php
    │   ├── Reports.php
    │   └── Audit.php
    ├── models/
    │   └── Case_model.php
    ├── views/
    │   ├── layout/
    │   │   ├── header.php
    │   │   └── footer.php
    │   ├── dashboard/
    │   │   └── index.php
    │   ├── cases/
    │   │   ├── index.php
    │   │   ├── view.php
    │   │   └── create.php
    │   ├── reports/
    │   │   └── index.php
    │   └── audit/
    │       └── index.php
    └── helpers/
        └── json_db_helper.php
```

## Stop Clock Statuses
These statuses automatically trigger the Stop Clock:
- **Awaiting Documents** — Waiting for client submission
- **Coordinating with External Unit** — External agency coordination
- **On Hold - Client Request** — Client-initiated hold

Active statuses (clock running):
- **New**, **Under Review**, **In Progress**

Closed statuses:
- **Resolved**, **Closed**

## TAT Calculation Logic
```
Active TAT = Calendar Days − Total Stop Clock Days
Efficiency  = (Active TAT ÷ Calendar Days) × 100%
```

## API Endpoints
| Method | URL                         | Description              |
|--------|-----------------------------|--------------------------|
| POST   | /api/update_status          | Change case status       |
| POST   | /api/create_case            | Create a new case        |
| GET    | /api/get_case/{id}          | Get case details         |
| GET    | /api/get_cases              | List all cases           |
| GET    | /api/get_stats              | Dashboard statistics     |
| GET    | /api/get_audit_logs         | Audit trail entries      |

## Backlog ID
**TAT202603001** — TAT Stop Clock Feature
