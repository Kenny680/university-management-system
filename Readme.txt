For testing you can use 
Email: kunalkhadka85@gmail.com
Password: 123456789

or you can follow the signup page also by clicking the signup.

# This is a University Student Management System (SMS) - a web-based administrative platform for managing:

Student records
Course catalog
Student enrollments
Department information
User authentication

PURPOSE:
This web-based system enables university staff to:
- Manage student records and enrollments
- Maintain course catalog
- Track academic progress
- Generate enrollment reports
- Coordinate between departments

#Primary Users: University Staff/Administrators 
1.Add Student (add_student.php)

Only staff should register new students
Requires department assignment, GPA, academic status
Students shouldn't add themselves


2.Add Course (add_course.php)

Only administrators create course catalogs
Requires course codes, credits
Students shouldn't create courses


3.Enroll Students (enroll_student.php)

Current design: Staff enrolls students into courses
Requires selecting student + course
Academic advisors/registrars typically do this


4.View All Students (view_students.php)

Shows ALL students with filters
Privacy concern if students could see this
Should be staff-only


5.View All Courses (view_courses.php)

Shows course catalog
Could be viewable by both staff and students


#Secondary Users: Students (Login/Signup - Create account
 View Courses - Browse available courses)

JUSTIFICATION:
The system is designed for administrative use because:
1. Centralized data management ensures accuracy
2. Staff oversight maintains data integrity
3. Privacy controls protect student information
4. Workflow matches university registration processes