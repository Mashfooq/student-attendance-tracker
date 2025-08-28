# Student Attendance Tracker

A Laravel application for managing student attendance with a clean, modern interface.

## Features

- **Student Management**: Add, edit, and delete students
- **Daily Attendance**: Mark present/absent for all students on any given day
- **Attendance Reports**: View detailed attendance history for individual students
- **Validation**: Prevents duplicate attendance entries and ensures data integrity
- **Responsive Design**: Modern Bootstrap-based UI that works on all devices

## Requirements

- PHP 8.1 or higher
- Composer
- SQLite

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/Mashfooq/student-attendance-tracker.git
   cd student-attendance-tracker
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

6. **Access the application**
   Open your browser and navigate to `http://localhost:8000`

## Routes

### Student Routes
- `GET /students` - List all students
- `GET /students/create` - Show create student form
- `POST /students` - Store new student
- `GET /students/{id}/edit` - Show edit student form
- `PUT /students/{id}` - Update student
- `DELETE /students/{id}` - Delete student

### Attendance Routes
- `GET /attendance/today` - Show today's attendance form
- `POST /attendance/today` - Store today's attendance
- `GET /attendance/{student}` - Show attendance report for specific student

## Database Schema

### Students Table
- `id` - Primary key
- `name` - Student name (minimum 3 characters)
- `roll_number` - Unique roll number
- `created_at` - Timestamp
- `updated_at` - Timestamp

### Attendances Table
- `id` - Primary key
- `student_id` - Foreign key to students table
- `date` - Attendance date
- `status` - Enum: 'present' or 'absent'
- `created_at` - Timestamp
- `updated_at` - Timestamp

## Validations

### Student Validations
- Name must be at least 3 characters long
- Roll number must be unique across all students

### Attendance Validations
- Attendance status must be either 'present' or 'absent'
- Duplicate attendance entries for the same student on the same date are prevented
- All students must have attendance marked when submitting the form

## Usage

### Adding Students
1. Navigate to the Students page
2. Click "Add New Student"
3. Fill in the name (minimum 3 characters) and roll number
4. Submit the form

### Marking Daily Attendance
1. Navigate to "Today's Attendance" from the navigation menu
2. For each student, select either "Present" or "Absent"
3. Click "Save Attendance" to submit

### Viewing Attendance Reports
1. From the Students list, click "View Attendance" for any student
2. The report shows:
   - Student information
   - Attendance summary (total days, present/absent counts, percentage)
   - Detailed attendance history

## Key Features Implementation

### Eloquent Relationships
- `Student` has many `Attendance` records
- `Attendance` belongs to `Student`

### Date Handling
- Uses Carbon for date operations
- `Carbon::today()` for current date filtering
- Proper date formatting in views

### Form Handling
- Array-based form inputs: `attendance[student_id] = status`
- Pre-populated forms for existing attendance data
- Proper validation and error display

### Database Constraints
- Unique constraint on `student_id` and `date` combination
- Foreign key constraints with cascade delete
- Enum constraint on attendance status

## Assumptions

1. **Single Admin User**: The application assumes a single admin user managing all students
2. **Daily Attendance**: Attendance is marked once per day per student
3. **No Authentication**: For simplicity, no user authentication is implemented
4. **SQLite Database**: Uses SQLite by default for easy setup

## Known Limitations

1. **No User Authentication**: Anyone with access to the application can manage students and attendance
2. **No Date Range Reports**: Currently only shows individual student reports, not date range reports
3. **No Export Functionality**: Attendance data cannot be exported to CSV/Excel
4. **No Bulk Operations**: Students must be added individually

## Future Enhancements

- User authentication and authorization
- Date range attendance reports
- Export functionality (CSV, Excel)
- Bulk student import
- Email notifications for absent students
- Dashboard with attendance analytics
- API endpoints for mobile applications

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
