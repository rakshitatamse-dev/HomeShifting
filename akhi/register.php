<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
</head>
<body>

<h2>User Registration</h2>

<form name="registerForm" action="register_save.php" method="POST" onsubmit="return validatePassword();">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

    <label>Email:</label>
    <input type="text" name="email" id="email" required placeholder="e.g. user@example.com" />

    <label>Name:</label>
    <input type="text" name="name" id="name" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed" />

    <label>Address:</label>
    <input type="text" name="address" id="address" required />

    <label>State:</label>
    <select name="state" id="state" required onchange="loadCities()">
        <option value="">-- Select State --</option>
        <option value="State1">State1</option>
        <option value="State2">State2</option>
    </select>

    <label>City:</label>
    <select name="city" id="city" required>
        <option value="">-- Select City --</option>
    </select>

    <label>Password:</label>
    <input type="password" name="password" id="password" required placeholder="Min 6 chars, letters, numbers & symbols" />

    <label>Re-enter Password:</label>
    <input type="password" name="repassword" id="repassword" required />

    <br><br>
    <input type="submit" name="submit" value="Register" />
</form>

<script>
function loadCities() {
    const state = document.getElementById("state").value;
    const city = document.getElementById("city");
    city.innerHTML = '<option value="">-- Select City --</option>';

    const cities = {
        "State1": ["CityA", "CityB"],
        "State2": ["CityC", "CityD"]
    };

    if (cities[state]) {
        cities[state].forEach(c => {
            const opt = document.createElement("option");
            opt.value = c;
            opt.textContent = c;
            city.appendChild(opt);
        });
    }
}

function validatePassword() {
    const password = document.getElementById('password').value;
    const repassword = document.getElementById('repassword').value;

    const pwdPattern = /^(?=.*[a-zA-Z])(?=.*\d)(?=.*[!@#$%^&*]).{6,}$/;

    if (!pwdPattern.test(password)) {
        alert('Password must be at least 6 characters and include letters, numbers, and symbols.');
        return false;
    }

    if (password !== repassword) {
        alert('Passwords do not match.');
        return false;
    }

    return true;
}
</script>

</body>
</html>
