<?php
session_start();
if (isset($_SESSION['user'])) {
  header('Location: /dashboard');
  exit;
} else{
  $user = null;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <?php include __DIR__ . '/partials/_header.php'; ?>

    <div class="container mt-5">

      <div id="message" class="alert alert-danger" style="display:none;" role="alert"></div>


      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Имя пользователя</label>
        <input type="text" class="form-control" id="username" aria-describedby="emailHelp">
      </div>

      <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label">Пароль</label>
        <input type="password" class="form-control" id="password">
      </div>

      <button id="registerBtn" type="submit" class="btn btn-primary">Зарегистрироваться</button>


    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="./js/client.js"></script>

  </body>
</html>