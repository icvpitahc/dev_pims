# Document Management Module

## Overview
The Document Management module is designed to track and manage the flow of documents within the organization. It handles document creation, routing, and status tracking through a detailed logging system.

## Key Components

### Models
- **Document**: The core entity representing a document.
- **DocumentType**: Categorizes documents (e.g., Memo, Letter).
- **DocumentSubType**: Provides more specific categorization.
- **DocumentRoute**: Defines the path or location where a document is currently situated or headed.
- **DocumentLog**: Records the history of actions taken on a document (e.g., created, forwarded, received).
- **DocumentTrackingRole**: Associates users with specific document routes, determining their ability to receive or act on documents at certain stages.

### Key Features
- **Document Tracking**: Real-time tracking of document location (`CurrentLocation`) and status (`Status`).
- **Routing**: Documents are routed between different offices or designated stops (`DocumentRoute`).
- **Status Logic**:
  - **Completed**: The document workflow is finished.
  - **Cancelled**: The document has been cancelled.
  - **Pending**: The document is at the user's station/route and needs action.
  - **Ongoing**: The document is in circulation but not currently at the user's station.
- **Action Management**:
  - `isPendingReception()`: Checks if a document has been forwarded to the user's route but not yet acknowledged.
  - `isReadyForAction()`: Checks if a document has been received and is waiting for the next step (e.g., approval, forwarding).
- **Auditing**: Full history of changes and deletions is maintained.

## Relationships
- A **Document** belongs to a **DocumentType**, **DocumentSubType**, **Office**, and **DocumentRoute**.
- A **Document** has many **DocumentLogs**.
- **DocumentLogs** track the `from` and `to` routes, actions taken, and timestamps.