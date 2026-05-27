<?php
    session_start();
    if(!isset($_SESSION['login'])){
        header("Location: /auth/");
        exit;
    }
    include "../inc/header.php";
?>
<div class="wrapper">
<section class="page">
    <div class="container p-3">
        <h1 class="text-center mb-3 text-success-emphasis display-1">Подача заявления</h1>
        <form action="/admin/controllers/add_application.php" method="post" class="m-auto needs-validation" novalidate>
            <div class="mb-3">
                <label for="number" class="form-label fs-5">Наименование кабинета</label>
                <input type="text" class="form-control shadow-sm  p-3 rounded-pill" id="number" name="number" required>
                <div class="invalid-feedback">
                    Поле обязательно для заполнения.
                </div>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label fs-5">Опишите Вашу проблему</label>
                <textarea class="form-control shadow-sm  p-3 rounded-5" id="message" name="message" rows="5" required></textarea>
                <div class="invalid-feedback">
                    Поле обязательно для заполнения.
                </div>
            </div>
            <input type="submit" class="btn btn-primary mb-3 mt-3 w-100 shadow-sm  p-3 fs-2 rounded-pill fw-bold" value="Отправить">
        </form>
    </div>
</section></div>
<?php
    include "../inc/footer.php";
?>