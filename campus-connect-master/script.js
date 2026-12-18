
const API = "api.php";

// Common API function
async function request(resource, method = "GET", id = "", data = null) {

    let url = API + "?resource=" + resource;

    if (id !== "") {
        url += "&id=" + id;
    }

    let options = {
        method: method,
        headers: {
            "Content-Type": "application/json"
        }
    };

    if (data !== null) {
        options.body = JSON.stringify(data);
    }

    let response = await fetch(url, options);
    let result = await response.json();

    if (!response.ok) {
        throw new Error(result.message);
    }

    return result;
}

// Display message
function showMessage(text) {
    document.getElementById("message").textContent = text;
}

// Add student
async function addStudent() {
    try {
        let data = {
            name: document.getElementById("name").value,
            department: document.getElementById("department").value,
            semester: document.getElementById("semester").value
        };

        let result = await request("students", "POST", "", data);

        showMessage(result.message + ". Student ID: " + result.studentId);

        loadStudents();

    } catch (error) {
        showMessage(error.message);
    }
}

// View students
async function loadStudents() {
    try {
        let students = await request("students");
        let output = document.getElementById("students");

        output.innerHTML = "";

        students.forEach(s => {

            let div = document.createElement("div");
            div.className = "record";

            let details = document.createElement("p");
            details.textContent =
                "ID: " + s.studentId +
                " | Name: " + s.name +
                " | Department: " + s.department +
                " | Semester: " + s.semester;

            let edit = document.createElement("button");
            edit.textContent = "Edit";
            edit.onclick = function() {
                document.getElementById("studentId").value = s.studentId;
                document.getElementById("name").value = s.name;
                document.getElementById("department").value = s.department;
                document.getElementById("semester").value = s.semester;
            };

            let del = document.createElement("button");
            del.textContent = "Delete";
            del.className = "delete";
            del.onclick = () => deleteStudent(s.studentId);

            div.append(details, edit, del);
            output.appendChild(div);
        });

    } catch (error) {
        showMessage(error.message);
    }
}

// Update student
async function updateStudent() {
    try {
        let id = document.getElementById("studentId").value;

        if (!id) {
            showMessage("Enter Student ID or click Edit first");
            return;
        }

        let data = {
            name: document.getElementById("name").value,
            department: document.getElementById("department").value,
            semester: document.getElementById("semester").value
        };

        let result = await request("students", "PUT", id, data);

        showMessage(result.message);
        loadStudents();

    } catch (error) {
        showMessage(error.message);
    }
}

// Delete student
async function deleteStudent(id) {
    try {
        let result = await request("students", "DELETE", id);

        showMessage(result.message);
        loadStudents();

    } catch (error) {
        showMessage(error.message);
    }
}

// View courses
async function loadCourses() {
    try {
        let courses = await request("courses");
        let output = document.getElementById("courses");

        output.innerHTML = "";

        courses.forEach(c => {
            let div = document.createElement("div");
            div.className = "record";
            div.textContent =
                c.courseId + " - " + c.courseName +
                " (" + c.department + ")";

            output.appendChild(div);
        });

    } catch (error) {
        showMessage(error.message);
    }
}

// View attendance
async function loadAttendance() {
    try {
        let id = document.getElementById("attendanceId").value;

        if (!id) {
            showMessage("Enter Student ID");
            return;
        }

        let records = await request("attendance", "GET", id);
        let output = document.getElementById("attendance");

        output.innerHTML = "";

        records.forEach(a => {
            let div = document.createElement("div");
            div.className = "record";

            div.textContent =
                "Course: " + a.course +
                " | Date: " + a.date +
                " | Status: " + a.status;

            output.appendChild(div);
        });

        if (records.length === 0) {
            output.textContent = "No attendance records found.";
        }

    } catch (error) {
        showMessage(error.message);
    }
}

// View notices
async function loadNotices() {
    try {
        let notices = await request("notices");
        let output = document.getElementById("notices");

        output.innerHTML = "";

        notices.forEach(n => {
            let div = document.createElement("div");
            div.className = "record";

            let title = document.createElement("h3");
            title.textContent = n.title;

            let description = document.createElement("p");
            description.textContent = n.description;

            let date = document.createElement("small");
            date.textContent = n.date;

            div.append(title, description, date);
            output.appendChild(div);
        });

    } catch (error) {
        showMessage(error.message);
    }
}

// Load students when page opens
loadStudents();
