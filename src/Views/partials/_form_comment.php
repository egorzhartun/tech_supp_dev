<div id="replyForm" class="card mt-2 mb-2" style="display:none;">
    
    <div class="card-header">
        Обновление
    </div>

    <div class="card-body">

        <?php
            if($user['role'] === 'client')
            {
        ?>
            <h4 id="idTask"></h4>

            <div class="mb-3">
                <textarea class="form-control" placeholder="Ответ" id="replyMessage" style="height: 100px" disabled></textarea>
            </div>
        <?php
            } else {
        ?>

            <h4 id="idTask"></h4>

            <div class="mb-3">
                <textarea class="form-control" placeholder="Ответ" id="replyMessage" style="height: 100px"></textarea>
            </div>

        <?php
            }
        ?>

        <label for="" class="form-label">Выбрать статус заявки</label>

        <div class="form-check">
            <input class="form-check-input" type="radio" name="tags[]" id="tag1" value="1">
            <label class="form-check-label" for="tag1">
                Техническая проблема
            </label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="radio" name="tags[]" id="tag2" value="1">
            <label class="form-check-label" for="tag2">
                Технический вопрос
            </label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="radio" name="tags[]" id="tag3" value="1">
            <label class="form-check-label" for="tag3">
                Фатальная ошибка
            </label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="radio" name="tags[]" id="tag4" value="1">
            <label class="form-check-label" for="tag4">
                Вопрос о продажах
            </label>
        </div>

        <button id="sendReplyBtn" type="button" class="btn btn-dark mt-3">Отправить</button>
    </div>
</div>