
<?php
// index.php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "users_db";

// إنشاء اتصال
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// إذا تم إرسال الفورم
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO users (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $prenom, $nom, $email, $password);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    // بعد التسجيل نعرض صفحة "أحسنت"
    echo '<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>فضاء الولي</title>
<style>
body, html { margin:0; padding:0; height:100%; display:flex; justify-content:center; align-items:center; background:#f0f0f0; font-family: Arial, sans-serif; }
h1 { font-size: 5em; color: #2c3e50; }
</style>
</head>
<body>
<h1>أحسنت</h1>
</body>
</html>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>فضاء الولي</title>
<style>
body, html { margin: 0; padding: 0; font-family: Arial, sans-serif; height: 100%; background: #f5f5f5; display:flex; justify-content:center; align-items:center; }
#login-box { background: #2c3e50; color: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 0 20px rgba(0,0,0,0.3); width: 320px; text-align: center; }
#login-box h2 { margin-bottom: 20px; color: #ecf0f1; }
#login-box input { width: 90%; padding: 10px; margin: 10px 0; border: none; border-radius: 8px; }
#login-box button { padding: 10px 20px; border: none; border-radius: 8px; background: #e74c3c; color: #fff; font-weight: bold; cursor: pointer; transition: 0.3s; }
#login-box button:hover { background: #c0392b; }
#error-message { color:red; font-weight:bold; margin-top:10px; display:none; }
</style>
</head>
<body>

<div id="login-box">
  <h2>تسجيل دخول إداري</h2>
  <input type="text" id="prenom" placeholder="الاسم الشخصي">
  <input type="text" id="nom" placeholder="اللقب">
  <input type="email" id="email" placeholder="البريد الإلكتروني">
  <input type="password" id="password" placeholder="كلمة المرور">
  <button onclick="submitForm()">تسجيل الدخول</button>
  <div id="error-message">يرجى تعبئة جميع الحقول بشكل صحيح</div>
</div>

<script>
function submitForm() {
    const prenom = document.getElementById('prenom').value.trim();
    const nom = document.getElementById('nom').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const errorBox = document.getElementById('error-message');

    errorBox.style.display = 'none';
    if(!prenom || !nom || !email || !password) { 
        errorBox.innerText = "يرجى تعبئة جميع الحقول"; 
        errorBox.style.display='block'; 
        return; 
    }
    if(email.indexOf('@')===-1 && isNaN(email)) { 
        errorBox.innerText="البريد الإلكتروني غير صالح"; 
        errorBox.style.display='block'; 
        return; 
    }

    // إرسال الفورم عن طريق POST
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = <input name="prenom" value="${prenom}"><input name="nom" value="${nom}"><input name="email" value="${email}"><input name="password" value="${password}">;
    document.body.appendChild(form);
    form.submit();
}
</script>
</body>
</html>