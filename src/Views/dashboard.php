<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /login');
    exit;
}
$user = $_SESSION['user'];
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
        <?php include __DIR__ . '/partials/_create_task.php'; ?>

        <hr>
        <?php include __DIR__ . '/partials/_form_update.php'; ?>
        <?php include __DIR__ . '/partials/_form_update.php'; ?>

        <hr>

        <?php
            echo 'Ваша роль:' . $user['role'];

            if($user['role'] === 'admin')
            {
                include __DIR__ . '/partials/_form_comment.php'; 
            }
        ?>

        <hr>

        <table class="table table-striped table-hover" id="taskTable">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Заголовок</th>
                    <th scope="col">Описание</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Создана</th>
                    <th scope="col">Обновлена</th>
                    <th scope="col">Действие</th>
                    <th scope="col">Администратор</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="./js/client.js"></script>

    <script>

        let currentTaskId = null;
        const user = <?= json_encode($user) ?>;


        function loadTasks() {
            const statusId = $('#statusFilter').val();

            $.get('/api/tasks', { user_id: user.id, status_id: statusId }, function(data) {


                if (!Array.isArray(data)) {
                alert('Ошибка при загрузке задач');
                return;
                }

                console.log(data)

                const rows = data.map(task => `
                <tr>
                    <td>${task.id}</td>
                    <td>${task.title}</td>
                    <td>${task.description}</td>
                    <td>${task.status_name}</td>
                    <td>${task.created_at}</td>
                    <td>${task.updated_at}</td>
                    
                    <td>
                    <button class="btn btn-light editBtn" data-id="${task.id}">Редактировать</button>
                    <button class="btn btn-light deleteBtn" data-id="${task.id}">Удалить</button>
                    </td>

                    <td>
                        <button class="btn btn-light sendBtn" data-id="${task.id}">Ответить</button>
                    </td>
                </tr>
                `);
                $('#taskTable tbody').html(rows.join(''));
            });
        }


        $('#statusFilter').on('change', function() {
            loadTasks();
        });




        $('#taskTable').on('click', '.deleteBtn', function() {
            const taskId = $(this).data('id');

            if (!confirm('Удалить задачу?')) return;

            $.ajax({
                    url: `/api/tasks/${taskId}`,
                    method: 'DELETE',
                    success: function() {
                    loadTasks();
                },

                error: function(xhr) {
                    alert('Ошибка при удалении задачи');
                }
            });
        });


        $('#createBtn').click(function() {
        $.ajax({
            url: '/api/tasks',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
            user_id: user.id,
            title: $('#title').val(),
            description: $('#description').val()
            }),
            success: function() {
            loadTasks();
            $('#title').val('');
            $('#description').val('');
            },
            error: function(xhr) {
            alert('Ошибка при создании задачи');
            }
        });
        });


        //EDIT
        $('#taskTable').on('click', '.editBtn', function() {
            currentTaskId = $(this).data('id');

            // Получить данные задачи (можно из уже загруженного списка или через GET)
            $.get(`/api/tasks/${currentTaskId}`, function(task) {
                $('#editTitle').val(task.title);
                $('#editDescription').val(task.description);
                $('#editStatus').val(task.status_id);
                $('#editForm').show();
            });
        });

        //EDIT DATA TO DATABASE
        $('#saveEditBtn').on('click', function() {
            const updatedTask = {
                title: $('#editTitle').val(),
                description: $('#editDescription').val(),
                status_id: $('#editStatus').val()
            };

            $.ajax({
                url: `/api/tasks/${currentTaskId}`,
                method: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify(updatedTask),
                success: function() {
                $('#editForm').hide();
                    loadTasks();
                },
                error: function() {
                alert('Ошибка при обновлении задачи');
                }
            });
        });

        //FORM ADMIN
        //GET FORM (ADMIN)
        $('#taskTable').on('click', '.sendBtn', function() {
            currentTaskId = $(this).data('id');

            $.get(`/api/tasks/${currentTaskId}`, function(task) {
                $('#idTask').text("Задача #" + task.id);
                $('#replyForm').show();
            });
        });

        $('#sendReplyBtn').on('click', function () {
            const selectedTagId = $('input[name="tags[]"]:checked').val();
            const message = $('#replyMessage').val();
            const taskId = currentTaskId;
            const adminId = user.id;
            
            if (!selectedTagId) {
                alert('Пожалуйста, выберите статус заявки.');
                return;
            }

            if (!message.trim()) {
                alert('Введите сообщение.');
                return;
            }

            const payload = {
                task_id: taskId,
                admin_id: adminId,
                message: message,
                tag_ids: [parseInt(selectedTagId)]
            };

            $.ajax({
                url: '/api/tasks/respond',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(payload),
                success: function () {

                    console.log(payload)
                    $('#replyForm').hide();
                    $('#replyMessage').val('');
                    $('input[name="tags[]"]').prop('checked', false);
                    loadTasks(); 
                },
                error: function () {
                    alert('Ошибка при отправке ответа.');
                }
            });
        });


        $(document).ready(function() {

            if (!user || !user.id) {
            alert('Пользователь не найден. Пожалуйста, войдите заново.');
            window.location.href = '/login';
            } else {
            loadTasks();
            }
        });
    </script>
  </body>
</html>