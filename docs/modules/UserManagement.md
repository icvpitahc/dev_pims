# User Management Module

## Overview
The User Management module is responsible for handling all user-related operations within the system. It manages user accounts, roles, and organizational hierarchy (offices and divisions).

## Key Components

### Models
- **User**: The central entity representing a system user.
- **Userlevel**: Defines the access level or role of the user (e.g., Admin, User).
- **Position**: Represents the job title or position of the user.
- **Office**: Represents the office or department the user belongs to.
- **Division**: Represents the specific division within an office.
- **StatusType**: Indicates the current status of the user account (e.g., Active, Inactive).

### Key Features
- **Authentication**: Uses standard Laravel authentication with email verification.
- **Auditing**: Changes to user records are tracked using `owen-it/laravel-auditing`.
- **Soft Deletes**: Users are soft-deleted to preserve historical data.
- **Search**: Advanced search capability filtering by name, email, office, division, user level, and status.
- **Dynamic Attributes**: 
  - `SignatureName`: Formats the user's name for official documents (Initials + Last Name).
  - `ProfileInitials`: Generates initials for UI avatars.

## Relationships
- A **User** belongs to one **Position**, **Office**, **Division**, **Userlevel**, and **StatusType**.
- A **User** can be associated with multiple **DocumentRoutes** via `document_tracking_roles`.