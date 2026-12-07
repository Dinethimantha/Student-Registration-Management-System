
<?php
session_start();

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

if (!isset($_SESSION['next_id'])) {
    $_SESSION['next_id'] = 1;
}

function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function findStudentIndex($id) {
    foreach ($_SESSION['students'] as $index => $student) {
        if ($student['id'] === $id) {
            return $index;
        }
    }
    return false;
}

$success = "";
$error = "";

// Register or Update Student
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_student'])) {

    $name = trim($_POST['full_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $age = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT);
    $gender = $_POST['gender'] ?? '';
    $course = $_POST['course'] ?? '';
    $contact = trim($_POST['contact'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $edit_id = $_POST['edit_id'] ?? '';

    $allowedGenders = ['Male', 'Female', 'Other'];
    $allowedCourses = [
        'Information Technology',
        'Software Engineering',
        'Web Development',
        'Business Management',
        'English'
    ];

    if (
        $name === '' ||
        $address === '' ||
        !$age || $age < 1 || $age > 120 ||
        !in_array($gender, $allowedGenders, true) ||
        !in_array($course, $allowedCourses, true) ||
        $contact === '' ||
        !preg_match('/^[0-9+\-\s]{7,15}$/', $contact) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $error = "Please enter valid information in all fields.";
    } else {

        $studentData = [
            "name" => $name,
            "address" => $address,
            "age" => $age,
            "gender" => $gender,
            "course" => $course,
            "contact" => $contact,
            "email" => $email
        ];

        if ($edit_id !== '') {

            $index = findStudentIndex($edit_id);

            if ($index !== false) {
                $_SESSION['students'][$index] = array_merge(
                    $_SESSION['students'][$index],
                    $studentData
                );

                $success = "Student details updated successfully!";
            } else {
                $error = "Student record not found.";
            }

        } else {

            $studentData['id'] = "STU" . str_pad(
                $_SESSION['next_id'],
                3,
                "0",
                STR_PAD_LEFT
            );

            $_SESSION['next_id']++;

            $_SESSION['students'][] = $studentData;

            $success = "New student registered successfully!";
        }
    }
}

// Delete Student
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_student'])) {

    $delete_id = $_POST['delete_id'] ?? '';
    $index = findStudentIndex($delete_id);

    if ($index !== false) {
        array_splice($_SESSION['students'], $index, 1);
        $success = "Student deleted successfully!";
    } else {
        $error = "Student record not found.";
    }
}

// Clear Search / Cancel Edit
if (isset($_GET['clear'])) {
    header("Location: index.php");
    exit;
}

// Edit Student
$editStudent = null;

if (isset($_GET['edit'])) {
    $index = findStudentIndex($_GET['edit']);

    if ($index !== false) {
        $editStudent = $_SESSION['students'][$index];
    }
}

// Search Students
$search = trim($_GET['search'] ?? '');

$filteredStudents = array_filter(
    $_SESSION['students'],
    function ($student) use ($search) {

        if ($search === '') {
            return true;
        }

        $searchable = implode(' ', [
            $student['id'],
            $student['name'],
            $student['course'],
            $student['email'],
            $student['contact']
        ]);

        return stripos($searchable, $search) !== false;
    }
);

$totalStudents = count($_SESSION['students']);
$maleCount = 0;
$femaleCount = 0;

foreach ($_SESSION['students'] as $student) {
    if ($student['gender'] === 'Male') {
        $maleCount++;
    } elseif ($student['gender'] === 'Female') {
        $femaleCount++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">S</div>

            <div>
                <h2>StudentHub</h2>
                <span>Management System</span>
            </div>
        </div>

        <div class="menu-label">MAIN MENU</div>

        <a href="index.php" class="menu-item active">
            <span>▦</span> Dashboard
        </a>

        <a href="#registration" class="menu-item">
            <span>＋</span> Add Student
        </a>

        <a href="#students" class="menu-item">
            <span>♙</span> Students
        </a>

        <div class="sidebar-bottom">
            <div class="sidebar-info">
                <div class="info-icon">✓</div>
                <div>
                    <strong>Training Institute</strong>
                    <small>Student Portal</small>
                </div>
            </div>

            <p>StudentHub © 2026</p>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Dashboard Overview</h2>
                <p>Welcome to Student Management System</p>
            </div>

            <div class="topbar-right">
                <div class="admin-avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin Panel</small>
                </div>
            </div>

        </header>

        <section class="page-heading">

            <div>
                <span class="eyebrow">STUDENT MANAGEMENT</span>
                <h1>Dashboard</h1>
                <p>Manage your student registrations in one place.</p>
            </div>

            <a href="#registration" class="add-btn">
                + Add New Student
            </a>

        </section>

        <!-- Statistics -->
        <section class="stats-grid">

            <div class="stat-card blue">
                <div class="stat-top">
                    <span>Total Students</span>
                    <div class="stat-icon">♙</div>
                </div>
                <h2><?php echo $totalStudents; ?></h2>
                <p>All registered students</p>
            </div>

            <div class="stat-card green">
                <div class="stat-top">
                    <span>Male Students</span>
                    <div class="stat-icon">♂</div>
                </div>
                <h2><?php echo $maleCount; ?></h2>
                <p>Registered male students</p>
            </div>

            <div class="stat-card pink">
                <div class="stat-top">
                    <span>Female Students</span>
                    <div class="stat-icon">♀</div>
                </div>
                <h2><?php echo $femaleCount; ?></h2>
                <p>Registered female students</p>
            </div>

        </section>

        <!-- Registration Form -->
        <section class="content-card" id="registration">

            <div class="card-heading">

                <div class="heading-icon">
                    <?php echo $editStudent ? '✎' : '+'; ?>
                </div>

                <div>
                    <h2>
                        <?php echo $editStudent ? 'Update Student Details' : 'Student Registration'; ?>
                    </h2>

                    <p>
                        <?php echo $editStudent
                            ? 'Edit the selected student information.'
                            : 'Enter the information to register a new student.'; ?>
                    </p>
                </div>

            </div>

            <form method="POST" action="index.php" class="student-form">

                <input type="hidden" name="edit_id"
                    value="<?php echo clean($editStudent['id'] ?? ''); ?>">

                <div class="form-section-title">
                    <span>01</span> Personal Information
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Full Name <span>*</span></label>
                        <input
                            type="text"
                            name="full_name"
                            placeholder="Enter student's full name"
                            value="<?php echo clean($editStudent['name'] ?? ''); ?>"
                            maxlength="100"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Age <span>*</span></label>
                        <input
                            type="number"
                            name="age"
                            placeholder="Enter age"
                            min="1"
                            max="120"
                            value="<?php echo clean($editStudent['age'] ?? ''); ?>"
                            required>
                    </div>

                    <div class="form-group full-width">
                        <label>Address <span>*</span></label>
                        <textarea
                            name="address"
                            placeholder="Enter complete residential address"
                            maxlength="1000"
                            required><?php echo clean($editStudent['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Gender <span>*</span></label>

                        <select name="gender" required>
                            <option value="">Select Gender</option>

                            <?php foreach (['Male', 'Female', 'Other'] as $genderOption) { ?>
                                <option value="<?php echo $genderOption; ?>"
                                    <?php echo (($editStudent['gender'] ?? '') === $genderOption) ? 'selected' : ''; ?>>
                                    <?php echo $genderOption; ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Course <span>*</span></label>

                        <select name="course" required>
                            <option value="">Select Course</option>

                            <?php
                            $courses = [
                                'Information Technology',
                                'Software Engineering',
                                'Web Development',
                                'Business Management',
                                'English'
                            ];

                            foreach ($courses as $courseOption) {
                            ?>
                                <option value="<?php echo clean($courseOption); ?>"
                                    <?php echo (($editStudent['course'] ?? '') === $courseOption) ? 'selected' : ''; ?>>
                                    <?php echo clean($courseOption); ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                </div>

                <div class="form-section-title contact-title">
                    <span>02</span> Contact Information
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Contact Number <span>*</span></label>

                        <input
                            type="tel"
                            name="contact"
                            placeholder="07XXXXXXXX"
                            value="<?php echo clean($editStudent['contact'] ?? ''); ?>"
                            maxlength="15"
                            pattern="[0-9+\-\s]{7,15}"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Email Address <span>*</span></label>

                        <input
                            type="email"
                            name="email"
                            placeholder="example@gmail.com"
                            value="<?php echo clean($editStudent['email'] ?? ''); ?>"
                            maxlength="100"
                            required>
                    </div>

                </div>

                <div class="form-actions">

                    <?php if ($editStudent) { ?>

                        <a href="index.php" class="cancel-btn">
                            Cancel
                        </a>

                        <button type="submit" name="save_student" class="update-btn">
                            ✓ Update Student
                        </button>

                    <?php } else { ?>

                        <button type="reset" class="reset-btn">
                            Clear Form
                        </button>

                        <button type="submit" name="save_student" class="submit-btn">
                            + Register Student
                        </button>

                    <?php } ?>

                </div>

            </form>

        </section>

        <!-- Student List -->
        <section class="content-card students-card" id="students">

            <div class="list-heading">

                <div>
                    <h2>Registered Students</h2>
                    <p>View, search, edit and manage student records.</p>
                </div>

                <div class="total-badge">
                    <?php echo $totalStudents; ?> Students
                </div>

            </div>

            <!-- Search -->
            <form method="GET" action="index.php" class="search-form">

                <div class="search-box">
                    <span>⌕</span>

                    <input
                        type="text"
                        name="search"
                        placeholder="Search by ID, name, course, email or contact..."
                        value="<?php echo clean($search); ?>">
                </div>

                <button type="submit" class="search-btn">
                    Search
                </button>

                <?php if ($search !== '') { ?>
                    <a href="index.php#students" class="clear-search">
                        Clear
                    </a>
                <?php } ?>

            </form>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>STUDENT ID</th>
                            <th>STUDENT DETAILS</th>
                            <th>AGE / GENDER</th>
                            <th>COURSE</th>
                            <th>CONTACT DETAILS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($filteredStudents) > 0) { ?>

                            <?php foreach ($filteredStudents as $student) { ?>

                                <tr>

                                    <td>
                                        <span class="student-id">
                                            <?php echo clean($student['id']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="student-details">
                                            <div class="student-avatar">
                                                <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                                            </div>

                                            <div>
                                                <strong><?php echo clean($student['name']); ?></strong>
                                                <small><?php echo clean($student['address']); ?></small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <strong><?php echo clean($student['age']); ?> Years</strong>
                                        <small class="gender-text">
                                            <?php echo clean($student['gender']); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <span class="course-badge">
                                            <?php echo clean($student['course']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong><?php echo clean($student['contact']); ?></strong>
                                        <small class="email-text">
                                            <?php echo clean($student['email']); ?>
                                        </small>
                                    </td>

                                    <td>
                                        <div class="action-buttons">

                                            <a
                                                href="index.php?edit=<?php echo urlencode($student['id']); ?>#registration"
                                                class="edit-btn"
                                                title="Edit Student">
                                                ✎
                                            </a>

                                            <button
                                                type="button"
                                                class="delete-btn"
                                                title="Delete Student"
                                                onclick="confirmDelete('<?php echo clean($student['id']); ?>', '<?php echo clean($student['name']); ?>')">
                                                ×
                                            </button>

                                        </div>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div>♙</div>

                                        <h3>
                                            <?php echo $search !== ''
                                                ? 'No Matching Students Found'
                                                : 'No Students Registered Yet'; ?>
                                        </h3>

                                        <p>
                                            <?php echo $search !== ''
                                                ? 'Try another search keyword.'
                                                : 'Register your first student using the form above.'; ?>
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </section>

        <footer>
            © 2026 StudentHub | Student Registration Management System
        </footer>

    </main>

</div>

<!-- Delete Confirmation Form -->
<form method="POST" action="index.php" id="deleteForm" style="display:none;">
    <input type="hidden" name="delete_id" id="deleteId">
    <input type="hidden" name="delete_student" value="1">
</form>

<?php if ($success !== '') { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: <?php echo json_encode($success); ?>,
    confirmButtonColor: '#2563eb',
    timer: 2500
});
</script>
<?php } ?>

<?php if ($error !== '') { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Oops!',
    text: <?php echo json_encode($error); ?>,
    confirmButtonColor: '#ef4444'
});
</script>
<?php } ?>

<script>
function confirmDelete(id, name) {

    Swal.fire({
        title: 'Delete Student?',
        text: 'Are you sure you want to delete ' + name + '?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (result.isConfirmed) {
            document.getElementById('deleteId').value = id;
            document.getElementById('deleteForm').submit();
        }

    });
}
</script>

</body>
</html>
