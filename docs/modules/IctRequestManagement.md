# ICT Request Management Module

## Overview
This module handles the submission, tracking, and resolution of ICT (Information and Communications Technology) service requests and technical support tickets.

## Key Components

### Models
- **IctRequest**: Represents a support ticket or service request.
- **RequestType**: High-level categorization of requests (e.g., Hardware, Software, Network).
- **SubRequestType**: Specific issue types within a category.
- **RequestStatusType**: Tracks the lifecycle of a request (e.g., Pending, In Progress, Resolved).

### Key Features
- **Ticket Management**: unique `ticket_no` for every request.
- **Workflow Tracking**:
  - Assigns a **Technical Support Representative (TSR)** to handle the request.
  - Logs findings, actions taken, and timestamps for resolution or cancellation.
- **Auditing**: Tracks who created, updated, or acted upon a request.
- **Search**: Flexible search functionality allowing lookup by ticket number, details, status, requester, or assigned TSR.

## Relationships
- An **IctRequest** belongs to a **RequestType**, **SubRequestType**, and **RequestStatusType**.
- It is assigned to a **User** (Technical Support Representative).