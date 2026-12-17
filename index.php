
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Campus Management System</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f3f6fb;
    color: #1e293b;
}

.navbar {
    background: #142b4a;
    color: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 22px;
    font-weight: 700;
}

.navbar span {
    color: #a9c9f4;
    font-size: 13px;
}

.container {
    max-width: 1150px;
    margin: 35px auto;
    padding: 0 20px;
}

.heading {
    margin-bottom: 25px;
}

.heading h1 {
    font-size: 28px;
    color: #142b4a;
    margin-bottom: 7px;
}

.heading p {
    color: #64748b;
}

.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    flex: 1;
    background: white;
    padding: 22px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.stat-card p {
    color: #64748b;
    font-size: 14px;
}

.stat-card h2 {
    margin-top: 10px;
    font-size: 28px;
    color: #1d4ed8;
}

.main-grid {
    display: grid;
    grid-template-columns: 360px 1fr;
    gap: 22px;
    align-items: start;
}

.card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
}

.card h2 {
    font-size: 19px;
    margin-bottom: 8px;
    color: #142b4a;
}

.subtitle {
    color: #64748b;
    font-size: 13px;
    margin-bottom: 22px;
}

label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin: 15px 0 7px;
}

input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #dbe2ea;
    border-radius: 7px;
    font-size: 14px;
    outline: none;
    background: #fff;
}

input:focus, select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px #dbeafe;
}

.primary-btn {
    width: 100%;
    background: #1d4ed8;
    color: white;
    border: none;
    padding: 13px;
    border-radius: 7px;
    margin-top: 22px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
}

.primary-btn:hover {
    background: #1e40af;
}

.secondary-btn {
    background: #64748b;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 6px;
    cursor: pointer;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.search {
    max-width: 210px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    text-align: left;
}

th {
    background: #f1f5f9;
    color: #475569;
    padding: 13px 10px;
}

td {
    padding: 14px 10px;
    border-bottom: 1px solid #edf0f4;
}

.action-btn {
    padding: 7px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin: 2px;
}

.edit-btn {
    background: #dcfce7;
    color: #166534;
}

.delete-btn {
    background: #fee2e2;
    color: #b91c1c;
}

.message {
    margin-top: 15px;
    font-size: 13px;
    color: #166534;
    min-height: 18px;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #94a3b8;
}

@media(max-width: 850px) {
    .main-grid {
        grid-template-columns: 1fr;
    }

    .stats {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<header class="navbar">
    <div class="logo">Campus<span>Connect</span></div>
    <span>Student Management Portal</span>
</header>

<div class="container">

    <div class="heading">
        <h1>Campus Management Dashboard</h1>
        <p>Manage student registrations and academic information.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <p>Total Registered Students</p>
            <h2 id="totalStudents">0</h2>
        </div>

        <div class="stat-card">
            <p>Available Courses</p>
            <h2>4</h2>
        </div>
    </div>

    <div class="main-grid">

        <!-- Registration Form -->
        <div class="card">

            <h2 id="formTitle">Student Registration</h2>

            <p class="subtitle">
                Enter student details to register.
            </p>

            <form id="studentForm">

                <input type="hidden" id="studentId">

                <label>Full Name</label>
                <input type="text" id="name"
                       placeholder="Enter full name" required>

                <label>Email Address</label>
                <input type="email" id="email"
                       placeholder="student@example.com" required>

                <label>Phone Number</label>
                <input type="tel" id="phone"
                       placeholder="10-digit mobile number"
                       pattern="[0-9]{10}" required>

                <label>Course</label>
                <select id="course" required>
                    <option value="">Select course</option>
                    <option value="MCA">MCA</option>
                    <option value="BCS">BCS</option>
                    <option value="BCA">BCA</option>
                    <option value="MBA">MBA</option>
                </select>

                <button type="submit" class="primary-btn"
                        id="submitBtn">
                    Register Student
                </button>

                <button type="button" class="secondary-btn"
                        id="cancelBtn"
                        style="display:none; width:100%; margin-top:10px;"
                        onclick="resetForm()">
                    Cancel Edit
                </button>

                <div class="message" id="message"></div>

            </form>
        </div>

        <!-- Student Records -->
        <div class="card">

            <div class="table-header">
                <div>
                    <h2>Student Records</h2>
                    <p class="subtitle">View and manage students.</p>
                </div>

                <input type="search" class="search"
                       id="search"
                       placeholder="Search students...">
            </div>

            <div class="table-wrap">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="studentList">
                    </tbody>
                </table>

            </div>

        </div>

    </div>

</div>

<script>

const API = 'api.php';

let studentData = [];

// Display message
function showMessage(text) {
    document.getElementById('message').textContent = text;
}

// GET - Fetch all students
async function loadStudents() {

    try {
        const response = await fetch(API);

        if (!response.ok) {
            throw new Error('Unable to load students');
        }

        studentData = await response.json();

        document.getElementById('totalStudents').textContent =
            studentData.length;

        displayStudents(studentData);

    } catch (error) {
        showMessage(error.message);
    }
}

// Display student records
function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[char]);
}

function displayStudents(data) {

    const list = document.getElementById('studentList');

    list.innerHTML = '';

    if (data.length === 0) {
        list.innerHTML =
            '<tr><td colspan="5" class="empty">No students found</td></tr>';
        return;
    }

    data.forEach(student => {

        list.innerHTML += `
            <tr>
                <td>${student.id}</td>
                <td>${escapeHTML(student.name)}</td>
                <td>${escapeHTML(student.course)}</td>
                <td>${escapeHTML(student.email)}</td>
                <td>
                    <button class="action-btn edit-btn"
                        onclick="editStudent(${student.id})">
                        Edit
                    </button>

                    <button class="action-btn delete-btn"
                        onclick="deleteStudent(${student.id})">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    });
}

// POST - Register student
// PUT - Update student
document.getElementById('studentForm')
.addEventListener('submit', async function(event) {

    event.preventDefault();

    const id = document.getElementById('studentId').value;

    const student = {
        name: document.getElementById('name').value.trim(),
        email: document.getElementById('email').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        course: document.getElementById('course').value
    };

    const method = id ? 'PUT' : 'POST';

    const url = id ? `${API}?id=${id}` : API;

    try {

        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(student)
        });

        const result = await response.json();

        showMessage(result.message);

        if (!response.ok) return;

        resetForm();
        await loadStudents();

    } catch (error) {
        showMessage('Server connection failed');
    }

});

// Edit student
function editStudent(id) {

    const student = studentData.find(s => s.id === id);

    if (!student) return;

    document.getElementById('studentId').value = student.id;
    document.getElementById('name').value = student.name;
    document.getElementById('email').value = student.email;
    document.getElementById('phone').value = student.phone;
    document.getElementById('course').value = student.course;

    document.getElementById('formTitle').textContent =
        'Update Student Details';

    document.getElementById('submitBtn').textContent =
        'Update Student';

    document.getElementById('cancelBtn').style.display =
        'block';

    document.getElementById('message').textContent = '';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// DELETE - Remove student
async function deleteStudent(id) {

    if (!confirm('Are you sure you want to delete this student?')) {
        return;
    }

    try {

        const response = await fetch(`${API}?id=${id}`, {
            method: 'DELETE'
        });

        const result = await response.json();

        showMessage(result.message);

        if (response.ok) {
            await loadStudents();
        }

    } catch (error) {
        showMessage('Unable to delete student');
    }
}

// Reset registration form
function resetForm() {

    document.getElementById('studentForm').reset();

    document.getElementById('studentId').value = '';

    document.getElementById('formTitle').textContent =
        'Student Registration';

    document.getElementById('submitBtn').textContent =
        'Register Student';

    document.getElementById('cancelBtn').style.display =
        'none';
}

// Search students
document.getElementById('search')
.addEventListener('input', function() {

    const keyword = this.value.toLowerCase();

    const filtered = studentData.filter(student =>
        student.name.toLowerCase().includes(keyword) ||
        student.email.toLowerCase().includes(keyword) ||
        student.course.toLowerCase().includes(keyword)
    );

    displayStudents(filtered);

});

// Load students on page open
loadStudents();

</script>

</body>
</html>
