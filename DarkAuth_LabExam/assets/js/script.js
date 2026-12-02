document.querySelectorAll('.toggle-password').forEach((button) => {
  button.addEventListener('click', () => {
    const field = document.getElementById(button.dataset.target);
    if (!field) return;
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    button.textContent = show ? 'Hide' : 'Show';
  });
});

const registerForm = document.getElementById('registerForm');
if (registerForm) {
  registerForm.addEventListener('submit', (event) => {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    if (password !== confirm) {
      event.preventDefault();
      alert('Your password confirmation does not match.');
    }
  });
}
