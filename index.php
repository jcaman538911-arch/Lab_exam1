<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Student Records</title>
  <style>
    /* Reset */
    * {
      box-sizing: border-box;
    }
    body {
      background-color: #121212;
      color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px;
    }
    h1 {
      color: #f44336; /* Red header */
      text-align: center;
    }
    button {
      background-color: #f44336;
      border: none;
      color: white;
      padding: 10px 15px;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background-color: #d32f2f;
    }
    .add-btn {
      display: block;
      margin: 15px auto;
      width: 200px;
      text-align: center;
      border: 2px solid #f44336;
      background: transparent;
      color: #f44336;
    }
    .add-btn:hover {
      background: #f44336;
      color: #fff;
    }
    .student-card {
      background-color: #1f1f1f;
      border: 1px solid #f44336;
      border-radius: 6px;
      padding: 15px 20px;
      margin-bottom: 15px;
      box-shadow: 0 0 10px #f44336aa;
      position: relative;
    }
    .student-card h3 {
      margin: 0 0 8px;
      color: #ff7961;
    }
    .student-details p {
      margin: 3px 0;
      color: #ddd;
      font-size: 14px;
    }
    .menu-btn {
      position: absolute;
      top: 15px;
      right: 20px;
      background: transparent;
      border: none;
      color: #f44336;
      font-size: 20px;
      cursor: pointer;
    }
    .dropdown {
      display: none;
      position: absolute;
      top: 40px;
      right: 20px;
      background-color: #2c2c2c;
      border: 1px solid #f44336;
      border-radius: 5px;
      z-index: 100;
      min-width: 120px;
      box-shadow: 0 8px 16px rgba(244, 67, 54, 0.5);
    }
    .dropdown button {
      width: 100%;
      padding: 10px;
      background: none;
      border: none;
      color: #f44336;
      font-weight: 600;
      text-align: left;
      cursor: pointer;
      border-bottom: 1px solid #f44336;
    }
    .dropdown button:last-child {
      border-bottom: none;
    }
    .dropdown button:hover {
      background-color: #f44336;
      color: white;
    }

    /* Modal styles */
    .modal-bg {
      display: none;
      position: fixed;
      z-index: 200;
      left: 0;top: 0;width: 100%;height: 100%;
      background-color: rgba(0,0,0,0.8);
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .modal {
      background-color: #1e1e1e;
      border: 2px solid #f44336;
      border-radius: 8px;
      padding: 25px 30px;
      width: 400px;
      color: white;
      box-shadow: 0 0 15px #f44336aa;
      position: relative;
    }
    .modal h2 {
      margin-top: 0;
      color: #f44336;
      text-align: center;
    }
    .modal label {
      margin-top: 15px;
      display: block;
      font-weight: 600;
    }
    .modal input {
      width: 100%;
      padding: 8px 10px;
      margin-top: 5px;
      border-radius: 4px;
      border: none;
      outline: none;
      font-size: 16px;
      background-color: #333;
      color: white;
      box-shadow: inset 0 0 5px #f44336aa;
    }
    .modal-buttons {
      margin-top: 25px;
      display: flex;
      justify-content: space-between;
    }
    .modal button {
      flex: 1;
      margin: 0 5px;
    }
  </style>
</head>
<body>
  <h1>Student Records</h1>
  <button class="add-btn" id="openAddModal">Add Student +</button>

  <div id="studentList"></div>

  <!-- Modal for Add and Edit -->
  <div class="modal-bg" id="modalBg">
    <div class="modal" id="modal">
      <h2 id="modalTitle">Add Student Record</h2>
      <form id="studentForm">
        <label for="student_id">ID Number</label>
        <input type="text" id="student_id" name="student_id" required />

        <label for="name">Name</label>
        <input type="text" id="name" name="name" required />

        <label for="email">Email</label>
        <input type="email" id="email" name="email" />

        <label for="course">Course</label>
        <input type="text" id="course" name="course" />

        <div class="modal-buttons">
          <button type="submit" id="submitBtn">Add Student</button>
          <button type="button" id="cancelBtn">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const apiURL = ''; // Adjust to your backend URL if needed
    const studentList = document.getElementById('studentList');
    const modalBg = document.getElementById('modalBg');
    const modalTitle = document.getElementById('modalTitle');
    const studentForm = document.getElementById('studentForm');
    const submitBtn = document.getElementById('submitBtn');

    let students = [];
    let editMode = false;
    let editId = null;

    // Fetch and show students from backend
    async function fetchStudents() {
      try {
        const response = await fetch('fetch_students.php');
        students = await response.json();
        renderStudents();
      } catch (error) {
        alert('Error fetching students: ' + error);
      }
    }

    // Render students list
    function renderStudents() {
      studentList.innerHTML = '';
      students.forEach(student => {
        const card = document.createElement('div');
        card.className = 'student-card';

        card.innerHTML = `
          <h3>${student.name}</h3>
          <div class="student-details">
            <p><strong>Email:</strong> ${student.email || '-'}</p>
            <p><strong>ID Number:</strong> ${student.student_id}</p>
            <p><strong>Course:</strong> ${student.course || '-'}</p>
          </div>
          <button class="menu-btn" aria-label="Menu Options">&#8942;</button>
          <div class="dropdown" role="menu">
            <button class="edit-btn" aria-label="Edit Student">✏️ Edit</button>
            <button class="delete-btn" aria-label="Delete Student">🗑️ Delete</button>
          </div>
        `;

        // Dropdown toggle
        const menuBtn = card.querySelector('.menu-btn');
        const dropdown = card.querySelector('.dropdown');
        menuBtn.addEventListener('click', (e) => {
          // Close other open dropdowns
          document.querySelectorAll('.dropdown').forEach(d => {
            if (d !== dropdown) d.style.display = 'none';
          });
          dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
        // Close dropdown if click outside
        document.addEventListener('click', (e) => {
          if (!card.contains(e.target)) {
            dropdown.style.display = 'none';
          }
        });

        // Edit action
        card.querySelector('.edit-btn').addEventListener('click', () => {
          openModal(true, student);
          dropdown.style.display = 'none';
        });

        // Delete action
        card.querySelector('.delete-btn').addEventListener('click', async () => {
          dropdown.style.display = 'none';
          if (confirm(`Delete record for '${student.name}'?`)) {
            await deleteStudent(student.id);
            await fetchStudents();
          }
        });

        studentList.appendChild(card);
      });

      if (students.length === 0) {
        studentList.innerHTML = '<p style="text-align:center;color:#f44336;">No student records found.</p>';
      }
    }

    // Open modal for Add or Edit
    function openModal(isEdit, student = {}) {
      editMode = isEdit;
      editId = isEdit ? student.id : null;

      modalTitle.textContent = isEdit ? 'Edit Student Record' : 'Add Student Record';
      submitBtn.textContent = isEdit ? 'Save Student' : 'Add Student';

      // Fill inputs
      studentForm.student_id.value = student.student_id || '';
      studentForm.name.value = student.name || '';
      studentForm.email.value = student.email || '';
      studentForm.course.value = student.course || '';

      modalBg.style.display = 'flex';
    }

    // Close Modal
    function closeModal() {
      modalBg.style.display = 'none';
      studentForm.reset();
      editMode = false;
      editId = null;
    }

    // Submit form handler
    studentForm.addEventListener('submit', async (e) => {
      e.preventDefault();

      const formData = {
        student_id: studentForm.student_id.value.trim(),
        name: studentForm.name.value.trim(),
        email: studentForm.email.value.trim(),
        course: studentForm.course.value.trim(),
      };

      try {
        let url = 'add_student.php';
        if (editMode) {
          url = 'update_student.php';
          formData.id = editId;
        }

        const res = await fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(formData)
        });

        const data = await res.json();

        if (data.success) {
          await fetchStudents();
          closeModal();
        } else {
          alert('Operation failed!');
        }
      } catch (error) {
        alert('Error: ' + error);
      }
    });

    // Delete student function
    async function deleteStudent(id) {
      try {
        const res = await fetch('delete_student.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({ id: id }),
        });
        const data = await res.json();
        if (!data.success) {
          alert('Failed to delete student record');
        }
      } catch (error) {
        alert('Error deleting student: ' + error);
      }
    }

    // Event Listeners
    document.getElementById('openAddModal').addEventListener('click', () => openModal(false));
    document.getElementById('cancelBtn').addEventListener('click', closeModal);

    // Initial fetch
    fetchStudents();
  </script>
</body>
</html>