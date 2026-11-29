# Initial database model (Report 1)

The first model contains the entities identified from the requirements. Every table has a primary key; relations are implemented with foreign keys. *The model was refined in Report 2 – see `../report-2-database-backend-api/database-schema.md` for the changes and their reasons.*

![Initial ER model](er-initial.png)

| Table | Responsibility | Key fields |
|---|---|---|
| `users` | Accounts: e-mail, password hash, role | PK `id`, UNIQUE `email` |
| `students` | Student-specific data; linked to the user account | PK `id`, FK `user_id → users.id` (UNIQUE ⇒ 1:1), FK `category_id` |
| `instructors` | Instructor-specific data; linked to the user account | PK `id`, FK `user_id → users.id` (UNIQUE ⇒ 1:1) |
| `categories` | Licence categories (AM, A, B, C, D) | PK `id`, UNIQUE `code` |
| `vehicles` | Vehicles, category, transmission, availability status | PK `id`, UNIQUE `plate`, FK `category_id` |
| `registrations` | Enrolment applications, date, review status | PK `id`, FK `student_id` |
| `instructor_requests` | Invitations / requests linking a student and an instructor | PK `id`, FK `student_id`, FK `instructor_id` |
| `lessons` | Lessons: student, instructor, vehicle, date and time | PK `id`, FK `student_id`, `instructor_id`, `vehicle_id` |
| `exams` | Theory and practical exams, dates and status | PK `id`, FK `student_id` |
| `questions` | Theory test questions | PK `id` |
| `answers` | Possible answers and the correct flag | PK `id`, FK `question_id` |
| `test_attempts` | Student attempts, points, results | PK `id`, FK `student_id` |
| `notifications` | Notifications for users about system events | PK `id`, FK `user_id` |
| `approvals` | Requests or changes that require administrative review | PK `id`, FK `reviewed_by` |

## Main relationships and why

| Relationship | Cardinality | Reasoning |
|---|---|---|
| users – students | 1 : 0..1 | Only accounts with role *student* have a profile; `UNIQUE(user_id)` enforces at most one. Keeping profiles separate avoids many NULL columns in `users`. |
| users – instructors | 1 : 0..1 | Same pattern for instructors. |
| students – lessons | 1 : N | A driving lesson is individual; a student has many lessons over time. |
| instructors – lessons | 1 : N | An instructor teaches many lessons, but never two at the same time (rule enforced by the application). |
| vehicles – lessons | 1 : N | A vehicle is used in many lessons, never in the same time interval. Theory lessons have no vehicle (nullable FK). |
| categories – vehicles | 1 : N | Each vehicle belongs to exactly one licence category. |
| questions – answers | 1 : N | A question has several possible answers, exactly one correct. |
| students – test_attempts | 1 : N | A student can practise as many times as they like. |
| users – notifications | 1 : N | Every user can receive many notifications. |

**Open question noted in Report 1:** if the system must keep a history of instructor assignments or allow several requests, a junction/history table is needed rather than only a column → resolved in Report 2 with `instructor_requests` (history) + `students.instructor_id` (current assignment).
