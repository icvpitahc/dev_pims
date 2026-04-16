# Customer Satisfaction Survey (CSS) Module

## Overview
The CSS module collects and analyzes feedback from clients regarding the services provided by the organization. It tracks various dimensions of service quality such as responsiveness, reliability, and facility access.

## Key Components

### Models
- **CssResponse**: The main entity storing individual survey responses.
- **ClientGroup**: Classifies the client (e.g., Student, Employee, Outsider).
- **ClientType**: Further categorizes the client type.
- **AvailedService**: The specific service the client used.
- **ServiceType** & **ServiceCategory**: Hierarchical classification of services.
- **Rating**: Standardized rating scale (e.g., 5-Star, Likert scale values).
- **Region, Province, City, Barangay**: Geographic location data of the client.
- **TransactingOffice**: The specific office the client interacted with.

### Key Features
- **Comprehensive Feedback**: Collects ratings on:
  - Responsiveness
  - Reliability
  - Facility Access
  - Communication
  - Cost
  - Integrity
  - Assurance
  - Outcome
  - Overall Satisfaction
- **Impact Assessment**: Tracks Awareness, Visibility, and Helpfulness through dedicated response models.
- **Demographics**: Captures client demographics including sex, location, and group affiliation.
- **Search & Reporting**: Powerful search scope to filter responses by almost any attribute, including client details, ratings, and service types.

## Relationships
- **CssResponse** connects to almost all lookup tables (Ratings, Services, Locations, Client Types) to provide a rich dataset for analysis.
- It uses `belongsTo` relationships for all these dimensions, facilitating easy retrieval of related descriptive data.