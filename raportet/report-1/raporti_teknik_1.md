# Jeta Kryeziu - Driving School Management System

## DRIVING SCHOOL MANAGEMENT SYSTEM

### Technical Report 1 – Analysis, Requirements, and Technical Design

### 1. Introduction and Problem Statement

Managing the activities of a driving school involves registering candidates, assigning instructors, organizing schedules, reserving vehicles, and tracking student progress. When these processes are managed manually or through disjointed tools, schedule ambiguities, communication delays, and data tracking difficulties frequently arise.

The objective of this project is to develop a web application that centralizes these processes and provides students, instructors, and administrators with access to their respective functions. The system aims to improve work organization, communication, and progress tracking during preparation for obtaining a driver's license.

### 2. System Users and Roles

* **Visitor:** Can view information about the driving school and submit a registration request or contact query.
* **Student:** Can manage their own profile, view schedules, receive notifications, practice theoretical tests, and track results.
* **Instructor:** Can view assigned students, organize schedules, request vehicle reservations, send invitations, and track student progress.
* **Administrator:** Can review registration applications, approve or reject requests, manage users, and oversee key system data.

### 3. Functional Requirements

Functional requirements describe the actions the system must support. They serve as the baseline for implementation and testing.

| ID / Requirement | Description |
| :--- | :--- |
| **FR-01 – Authentication** | The system must allow users to register or log in with valid credentials. |
| **FR-02 – Role Management** | The system must separate functionalities based on user roles: student, instructor, and administrator. |
| **FR-03 – Registration Application** | Visitors must be able to fill out and submit registration application forms. |
| **FR-04 – Application Review** | Administrators must be able to review applications and approve or reject them, saving the decision status. |
| **FR-05 – Instructor Assignment** | Instructors must be able to send invitations to candidates, and candidates must be able to review instructor details and choose from allowed options. |
| **FR-06 – Schedule Management** | Instructors must be able to create or modify slots by specifying date, time, category, level, and transmission type. |
| **FR-07 – Vehicle Reservation** | The system must display available vehicles and prevent overlapping reservations for the same vehicle. |
| **FR-08 – Schedule View** | Students must be able to view their schedules, including lesson times and exam dates recorded in the system. |
| **FR-09 – Learning Materials** | Students must be able to view learning materials containing traffic rules and explanations. |
| **FR-10 – Practice Tests** | Students must be able to complete theoretical tests, receive results, and view their attempt history. |
| **FR-11 – Progress Tracking** | Instructors must be able to view data and results of their assigned students. |
| **FR-12 – Notifications** | The system must notify students of changes in their schedules and updates regarding their registration status. |
| **FR-13 – Administrative Management** | Administrators must be able to manage administrative data and requests based on their privileges. |

### 4. Non-Functional Requirements

| ID / Requirement | Description |
| :--- | :--- |
| **NFR-01 – Password Security** | Passwords must not be stored in plain text; secure hashing algorithms must be used. |
| **NFR-02 – Access Control** | Private pages and actions must be accessible only to authenticated users with the appropriate role. |
| **NFR-03 – Unique Identification** | Every account and core entity must have a unique identifier. |
| **NFR-04 – Responsiveness** | The user interface must adapt seamlessly to mobile, tablet, and desktop screens. |
| **NFR-05 – Usability** | Navigation, labels, and forms must be clear, intuitive, and user-friendly. |
| **NFR-06 – Data Integrity** | Database relationships and constraints must prevent invalid data entry and broken foreign key links. |
| **NFR-07 – Input Validation** | Form input data must be validated server-side prior to database storage. |
| **NFR-08 – Secure Communication** | In production environments, the application must operate over HTTPS. |

### 5. Proposed Technologies

* **Frontend – HTML, CSS, JavaScript, and Bootstrap:** For creating pages, forms, navigation, and responsive user interfaces for each role.
* **Backend – PHP:** For handling authentication, role management, data validation, registrations, schedules, reservations, and practice tests.
* **Database – MySQL/MariaDB:** For relational data storage of users, students, instructors, vehicles, appointments, applications, and test results.
* **Development Environment – XAMPP:** For executing the PHP web application locally and managing the MySQL database during development.

These technologies were chosen because they enable the low-cost development of a web application while aligning with the developer's existing skills in HTML, CSS, JavaScript, PHP, and SQL. The application will be organized as a modular monolith: a single application divided into modules based on functionality.

### 6. System Architecture

* **Users:** Visitor • Student • Instructor • Administrator
* **Frontend:** HTML • CSS • JavaScript • Bootstrap
* **Backend:** PHP – Authentication, authorization, and business logic
* **Database:** MySQL/MariaDB – Relational data storage

**Main Data Flow:** The user interacts with the user interface; requests are processed by PHP; the backend verifies authorization and validates data before querying or modifying the MySQL/MariaDB database. In production, communications must be secured using HTTPS.

### 7. Initial Database Schema

The initial database model consists of core entities derived from the requirements. The schema can be expanded during detailed design. Every table will have a primary key; connections between tables will be established via foreign keys where appropriate.

| Table | Description / Responsibility |
| :--- | :--- |
| **users** | User accounts, email addresses, password hashes, and roles. |
| **students** | Specific candidate data; linked to corresponding user account in `users`. |
| **instructors** | Specific instructor data; linked to corresponding user account in `users`. |
| **categories** | Driver's license categories (e.g., Category B, A, C). |
| **vehicles** | Vehicle details, category, transmission, and availability status. |
| **registrations** | Registration applications, application dates, and review statuses. |
| **instructor_requests** | Invitations and requests connecting candidates with instructors. |
| **lessons** | Lesson time slots, student ID, instructor ID, vehicle ID, date, and time. |
| **exams** | Information regarding theoretical and practical exams, dates, and statuses. |
| **questions** | Theoretical exam questions. |
| **answers** | Answer choices for questions and correct answer indicators. |
| **test_attempts** | Student test attempts, scores, and results. |
| **notifications** | Notifications linked to users and system events. |
| **approvals** | Requests or updates requiring administrative review. |

### 8. Key Entity Relationships

* **users – students:** One user account with the 'student' role links to one student profile.
* **users – instructors:** One user account with the 'instructor' role links to one instructor profile.
* **students – lessons:** A student can have multiple lesson time slots.
* **instructors – lessons:** An instructor can conduct multiple lessons, provided time slots do not overlap.
* **vehicles – lessons:** A vehicle can be used across multiple time slots, but never simultaneously.
* **categories – vehicles:** A category can be associated with multiple vehicles supporting that category.
* **questions – answers:** A question can have multiple candidate answer choices.
* **students – test_attempts:** A student can make multiple test attempts.
* **users – notifications:** A user can receive multiple notifications.

### 9. Application Modules

* **User Management Module:** Registration, authentication, user profiles, and role-based access control.
* **Registration Module:** Applications, review, approval/rejection, and instructor assignment.
* **Scheduling & Vehicle Module:** Time slots, availability checks, and schedule conflict prevention.
* **Learning Module:** Theoretical materials, question banks, practice tests, and scoring.
* **Notification Module:** Schedule updates and application status notifications.
* **Administrative Module:** User management, administrative requests, and basic reporting.

### 10. Work Plan

Implementation will take place in phases over an 8-week period:

| Period | Activities |
| :--- | :--- |
| **Week 1** | Requirements analysis, role definition, technical design, and initial database schema design. |
| **Week 2** | Database creation, frontend layout structure, and navigation design. |
| **Week 3** | Authentication system, session handling, password hashing, and role-based access control. |
| **Week 4** | Registration forms, approval workflow, schedule, and vehicle management features. |
| **Week 5** | Learning materials, theoretical practice tests, and test results storage. |
| **Week 6–7** | Notifications, automated emails, administrative management, and basic reports. |
| **Week 8** | System integration, thorough testing, bug fixes, and technical documentation finalization. |

### 11. Testing and Acceptance Criteria

* Users can log in only with valid, verified credentials.
* Students cannot access administrative functions or private data belonging to other students.
* New registration applications are saved with an initial status of "Pending" and can be approved or rejected by an administrator.
* The system prevents overlapping lesson reservations for the same instructor or vehicle.
* Test scores and histories are stored securely and displayed only to authorized users.
* Schedule modifications trigger an automated notification to the affected student.
* Core pages and forms are responsive across mobile, tablet, and desktop devices.

### 12. Expected Deliverables for Report 1

By the conclusion of Phase 1, the problem, user roles, functional/non-functional requirements, technology choices, system architecture, and initial database model have been formally documented:

* Technical report detailing problem analysis and requirements.
* Project repository initialized with basic file directory structure.
* System architecture visual model.
* Entity-Relationship (ER) diagram / initial database model.
* List of application modules and implementation work plan.
* Summary of functionalities targeted for completion prior to Technical Report 2.
