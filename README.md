# Release Gatekeeper

Release Gatekeeper is a small PHP web application for managing deployment requests through explicit technical release gates.

The project models a controlled deployment flow: a release request must satisfy technical checks before it can be marked as ready, deployed or rolled back.

It is designed to run locally with Docker and demonstrates PHP backend structure, business rules, SQLite persistence, automated tests, a JSON API and CI with GitHub Actions.

**[View portfolio case study](https://joseantoniocgonzalez.org/proyectos/release-gatekeeper/)**

## Screenshots

### Deployment queue

![Deployment queue](docs/screenshots/deployment-list.png)

### Deployment detail

![Deployment detail](docs/screenshots/deployment-detail-ready.png)

### New deployment request

![New deployment request](docs/screenshots/create-deployment.png)

## Problem

Deployment requests should not move forward only because a record exists in a database.

A release process usually requires basic technical checks:

- tests must be passed;
- a rollback plan must exist;
- database migrations must be reviewed when required;
- configuration changes must be reviewed when required;
- monitoring must be checked;
- deployments must only run from the correct state;
- rollback must only be possible after a completed deployment.

Release Gatekeeper centralizes these rules and prevents invalid state transitions.

## Features

- Deployment request listing.
- Deployment request creation.
- Guided test presets for quick demo usage.
- Deployment detail page.
- Technical checklist.
- Gate review action.
- Automatic `READY` or `BLOCKED` status after review.
- Deployment action only from `READY`.
- Rollback action only from `DEPLOYED`.
- JSON API.
- SQLite persistence.
- PHPUnit test suite.
- GitHub Actions workflow.

## Deployment states

| State | Meaning |
|---|---|
| `DRAFT` | The request has been created but not reviewed yet. |
| `BLOCKED` | The request is blocked because one or more required checks are missing. |
| `READY` | The request satisfies the release gates and can be deployed. |
| `DEPLOYED` | The deployment has been completed. |
| `ROLLED_BACK` | The deployment has been rolled back. |

## Business rules

The core rules are implemented in application services, not in the templates.

Implemented rules:

- A request cannot be approved if tests are missing.
- A request cannot be approved without a rollback plan.
- If a database migration is required, it must be reviewed.
- If configuration changes are required, they must be reviewed.
- Monitoring must be checked.
- Missing critical checks move the request to `BLOCKED`.
- Only `READY` requests can be deployed.
- Only `DEPLOYED` requests can be rolled back.

## Tech stack

- PHP 8.3
- Slim Framework
- Composer
- SQLite
- PDO
- PHPUnit
- Docker Compose
- GitHub Actions
- HTML/CSS
- Vanilla JavaScript

## Architecture

Main structure:

```text
app/
├── Controllers/
│   ├── DeploymentApiController.php
│   └── DeploymentWebController.php
├── Domain/
│   ├── DeploymentRequest.php
│   ├── DeploymentStatus.php
│   └── InvalidDeploymentTransition.php
├── Repositories/
│   └── DeploymentRequestRepository.php
├── Services/
│   ├── DeploymentWorkflow.php
│   └── ReleaseGatekeeper.php
└── Support/
    └── View.php

database/
├── schema.sql
├── setup.php
└── seeders/
    └── sample_data.sql

public/
├── index.php
└── assets/

resources/
└── views/

tests/
├── DeploymentWorkflowTest.php
└── ReleaseGatekeeperTest.php
```

Main responsibilities:

| Component | Responsibility |
|---|---|
| `DeploymentRequest` | Represents a deployment request. |
| `DeploymentStatus` | Defines the allowed states. |
| `ReleaseGatekeeper` | Evaluates technical release gates. |
| `DeploymentWorkflow` | Applies state transitions. |
| `DeploymentRequestRepository` | Handles SQLite persistence. |
| `DeploymentWebController` | Handles the web interface. |
| `DeploymentApiController` | Handles the JSON API. |

## Running locally with Docker

Clone the repository:

```bash
git clone https://github.com/joseantoniocgonzalez/release-gatekeeper.git
cd release-gatekeeper
```

Build and start the application:

```bash
docker compose up --build
```

Initialize the SQLite database with sample data:

```bash
docker compose exec app php database/setup.php
```

Open the application:

```text
http://localhost:8080
```

## Demo data

The application includes sample data and form presets to demonstrate the full review, deployment and rollback flow.

These records are test scenarios. They do not represent real production deployments.

## Running tests

With the container running:

```bash
docker compose exec app composer test
```

Expected result:

```text
OK (11 tests, 19 assertions)
```

## JSON API

### List deployment requests

```http
GET /api/deployments
```

Example:

```bash
curl http://localhost:8080/api/deployments
```

### Show one deployment request

```http
GET /api/deployments/{id}
```

Example:

```bash
curl http://localhost:8080/api/deployments/3
```

### Review gates

```http
POST /api/deployments/{id}/review
```

Example:

```bash
curl -X POST http://localhost:8080/api/deployments/1/review
```

### Deploy

```http
POST /api/deployments/{id}/deploy
```

Example:

```bash
curl -X POST http://localhost:8080/api/deployments/3/deploy
```

### Rollback

```http
POST /api/deployments/{id}/rollback
```

Example:

```bash
curl -X POST http://localhost:8080/api/deployments/4/rollback
```

Invalid transitions return `409 Conflict` with the blocking details.

## Suggested demo flow

1. Start the application with Docker.
2. Initialize the database with sample data.
3. Open `http://localhost:8080`.
4. Open a `READY` request.
5. Click `Deploy`.
6. Check that the request moves to `DEPLOYED`.
7. Click `Rollback`.
8. Check that the request moves to `ROLLED_BACK`.
9. Create a new request using a preset.
10. Click `Review gates`.
11. Check whether the request moves to `READY` or `BLOCKED`.

## Technical decisions

### Slim Framework

Slim was chosen because the project needs a clear and lightweight PHP structure focused on routes, controllers, services and business rules. A larger framework was not necessary for this scope.

### SQLite

SQLite keeps the demo local and reproducible without requiring an external database server. The generated database is stored under `data/` and is not committed to Git.

### Docker Compose

Docker Compose provides a repeatable local environment with PHP, Composer dependencies and SQLite support.

### Business logic separation

Business rules are not implemented in the views. They live in dedicated services and are covered by automated tests.

### Tests

The test suite covers two levels:

- pure business rules in `ReleaseGatekeeperTest`;
- workflow transitions with SQLite in memory in `DeploymentWorkflowTest`.

### GitHub Actions

The CI workflow installs dependencies and runs the PHPUnit suite on push and pull request events.

## Excluded scope

Release Gatekeeper does not include:

- login;
- users;
- roles;
- permissions;
- notifications;
- real Jenkins, GitHub or GitLab integration;
- VPS deployment;
- real deployment execution.

The project focuses on deployment request management, technical release gates and controlled state transitions.
