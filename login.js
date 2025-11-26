document.addEventListener('DOMContentLoaded', () => {
    const teacherBtn = document.getElementById('teacher-login');
    const studentBtn = document.getElementById('student-login');
    const loginForm = document.getElementById('login-form');

    teacherBtn.addEventListener('click', () => {
        loginForm.style.display = 'block';
        teacherBtn.classList.add('active');
        studentBtn.classList.remove('active');
    });

    studentBtn.addEventListener('click', () => {
        loginForm.style.display = 'block';
        studentBtn.classList.add('active');
        teacherBtn.classList.remove('active');
    });

    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        // PHP will handle authentication
        window.location.href = 'login.php';
    });
});