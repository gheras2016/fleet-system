<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام الحركة والنقل</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Cairo", sans-serif;
            height: 100vh;
            margin: 0;
            background: url('<?php echo e(asset("logo2.jpg")); ?>') no-repeat center center fixed;
            background-size: cover;
        }

        .login-wrapper {
            height: 100vh;
            display: flex;
            justify-content: flex-end; /* ← أقصى الشمال في RTL */
            align-items: center;
            padding-left: 60px;
        }

        /* بطاقة شفافة جدًا */
        .login-card {
            width: 420px;
            padding: 35px;
            border-radius: 18px;

            background: rgba(255, 255, 255, 0.03); /* ← شفافية أعلى */
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);

            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        }

        .logo {
            width: 160px;
            display: block;
            margin: 0 auto 20px auto;
        }

        .system-title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.4);
        }

        /* الحقول شفافة ومضبوطة */
        .form-control {
            height: 48px;
            padding-right: 45px;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: #fff;
            border-radius: 10px;
        }

        .form-control::placeholder {
            color: #ccc;
        }

        /* أيقونة العين — أقصى اليسار داخل الحقل */
        .toggle-password {
            position: absolute;
            top: 50%;
            left: 14px; /* ← أقصى اليسار */
            transform: translateY(-50%);
            font-size: 1.3rem;
            color: #fff;
            cursor: pointer;
            z-index: 10;
        }

        /* زر الدخول */
        .btn-main {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-weight: 700;
            height: 48px;
            font-size: 1.1rem;
            border-radius: 10px;
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.25);
        }

        .btn-main:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        label {
            color: #fff;
            font-weight: 700;
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <!-- Logo -->
        <img src="<?php echo e(asset('logo.png')); ?>" class="logo" alt="Logo">

        <div class="system-title">نظام الحركة والنقل</div>

        <h5 class="text-center mb-4 fw-bold text-white">تسجيل الدخول</h5>

        <form action="<?php echo e(route('login')); ?>" method="POST" autocomplete="off">
            <?php echo csrf_field(); ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger text-center">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="mb-3 position-relative">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label">كلمة المرور</label>

                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>

                <i class="bi bi-eye-fill toggle-password" onclick="togglePassword()"></i>
            </div>

            <button class="btn btn-main w-100 mt-2">دخول</button>

        </form>

    </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.querySelector(".toggle-password");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-fill");
        icon.classList.add("bi-eye-slash-fill");
    } else {
        input.type = "password";
        icon.classList.remove("bi-eye-slash-fill");
        icon.classList.add("bi-eye-fill");
    }
}
</script>

</body>
</html>
<?php /**PATH C:\Users\A\Desktop\fleet-system\resources\views/auth/login.blade.php ENDPATH**/ ?>