<?php
    session_start();
    include "inc/header.php";
?>
<link rel="stylesheet" href="/assets/style/style.css">
<body class="bg-success">
	
<div class="wrapper">

<div class="container p-3 text-center">
    <h1 class="mt-3 mb-4 text-dark display-1">Уважаемые коллеги!</h1>
    <p class="p-1 pt-4 display-6 text-dark">При возникновении технических неполадок оставьте заявку. Системный администратор свяжется с Вами в ближайшее время.</p>
</div>


<div class="container p-2 mb-5 text-center">
    <a href="/auth/" class="btn btn-info text-dark-emphasis bg-light w-75 p-3 fs-2 rounded-pill fw-bold shadow-lg">Подать заявку</a>
    <h2 class="display-4 mt-5 text-dark">Спасибо за понимание!</h2>
</div>
</div>
<?php
    include "inc/footer.php";
?>