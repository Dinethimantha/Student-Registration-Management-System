 Student Registration Management System

A simple and responsive **Student Registration Management System** developed using PHP, HTML, and CSS for a training institute. This project allows users to register students, manage student records, and search for registered students through a user-friendly dashboard.

 Features

- Student Registration
- View All Registered Students
- Update Student Details
- Delete Student Records
- Search Students by ID, Name, Course, Email, and Contact Number
- Automatic Student ID Generation
- Dashboard Statistics
  - Total Students
  - Male Students
  - Female Students
- Form Validation
- Success and Error Notifications
- Responsive and Colorful User Interface

Technologies Used

- PHP
- HTML5
- CSS3
- JavaScript
- SweetAlert2
- PHP Sessions

 Project Structure

```text
StudentRegistration/
│
├── index.php
├── style.css
└── README.md
```

 Installation and Setup

1. Install [XAMPP](https://www.apachefriends.org/).
2. Clone or download this repository.
3. Copy the project folder into the XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\StudentRegistration
```

4. Open the XAMPP Control Panel.
5. Start the Apache server.
6. Open your browser and visit:

```text
http://localhost/StudentRegistration/
```

 Data Storage

This project uses PHP Sessions to temporarily store student records. It does not require a MySQL database.

Note: Student records are temporary and may be lost when the session expires or ends.

 Future Improvements

- MySQL Database Integration
- Student Profile Management
- User Authentication
- Export Student Records
- Advanced Search and Filtering

 Author

Developed as a PHP practical project for a training institute.

 License

This project is created for educational purposes.