<select class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" id="login-test-user" required>
    <option value='{"email":"","password":""}' selected>Teszt felhasználók (opcionális)</option>
    <option value='{"email":"test.admin@example.com","password":"Password1234"}'>Adminisztrátor</option>
    <option value='{"email":"test.customer@example.com","password":"Password1234"}'>Felhasználó</option>
</select>

<script>
    document.getElementById('login-test-user').addEventListener('change', function() {
        const user = JSON.parse(this.value);
        document.getElementById('login-email').value = user.email;
        document.getElementById('login-password').value = user.password;
    });
</script>