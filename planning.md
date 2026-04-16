# Project Planning

## Current Status
- **Phase**: Maintenance & Feature Expansion
- **Active Task**: Reverse engineering project architecture for better planning and compliance.

## Project Architecture (Reverse Engineered)
Based on the current codebase, the application is divided into several distinct functional modules managed via Livewire components:

### 1. Core / Authentication
- **Entry Point**: Login/Register (Standard Laravel Auth)
- **Dashboard**: `Pages\Home`
- **Module Selector**: `Pages\ModuleSelector` (Central hub for navigating between different systems)
- **User Profile**: `Pages\User\Profile`
- **Access Control**: 
  - Middleware: `auth`, `verified`, `activated.account`, `admin.access`
  - Error Pages: `NoAccess`, `NoAdminAccess`, `InactiveAccount`

### 2. Admin Management (`Pages\Admin`)
- **User Management**: `ListUsers` (CRUD for system users)
- **Settings & References**: `Settings`, `References` (System-wide configurations)
- **Roles**: `ListDocumentTrackingRoles`

### 3. Customer Satisfaction Survey (CSS) (`Pages\Css`)
- **Public/Internal Form**: `CssForm`
- **Response Management**: 
  - `ListCssResponses`: View all submitted surveys.
  - `ViewCssResponse`: Detailed view of a single response.
- **Analytics & Results**:
  - `CssResults`, `CssResultsTransactingOffice`
  - Extensive reporting endpoints in `CssResultsController` (Demographics, Awareness, Visibility, Helpfulness, etc.)

### 4. Document Tracking System (DTS) (`Pages\DocumentTracking`)
- **Dashboard**: `Dashboard`
- **Document Management**: `ListDocuments`
- **Public Access**: `documents.public.show` (Public tracking via link/QR code)
- **Printing**: QR Code generation and Document History printing.

### 5. ICT Request System (`Pages\IctRequest`)
- **Dashboard**: `Dashboard`
- **Request Management**: `ListIctRequests`

### 6. Issuances (`Pages\Issuance`)
- **Management**: `ListIssuances`

## Active Tasks
- [x] Create project-specific rules.
- [x] Implement security restrictions for sensitive files.
- [x] Establish initial project documentation files.
- [ ] **[Analysis]** Verify database schema alignment with these modules.
- [ ] **[Refactor]** Ensure all Livewire components strictly follow the "Controller for Logic / View for Display" separation.

## Future Roadmap
- [ ] **Testing**: Implement feature tests for the Critical Paths (CSS Form Submission, Document Creation).
- [ ] **Refactoring**: Move complex controller logic in `CssResultsController` to dedicated Service classes.
- [ ] **Standardization**: Ensure all modules use the preferred `rappasoft/laravel-livewire-tables`.