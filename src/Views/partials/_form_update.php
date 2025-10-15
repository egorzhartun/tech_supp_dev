<div id="editForm" class="card mt-2 mb-2" style="display:none;">
    
    <div class="card-header">
        Обновление
    </div>

    <div class="card-body">

        <?php
            if($user['role'] === 'admin')
            {
        ?>
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Заголовок" id="editTitle" aria-describedby="emailHelp" disabled>
            </div>

            <div class="mb-3">
                <textarea class="form-control" placeholder="Описание задачи" id="editDescription" style="height: 100px" disabled></textarea>
            </div>
        <?php
            } else {
        ?>

            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Заголовок" id="editTitle" aria-describedby="emailHelp">
            </div>

            <div class="mb-3">
                <textarea class="form-control" placeholder="Описание задачи" id="editDescription" style="height: 100px"></textarea>
            </div>

        <?php
            }
        ?>

        <label for="" class="form-label">Выбрать статус заявки</label>
        <select id="editStatus" class="form-select" aria-label="Default select example">

        <option selected value="1">К выполнению</option>
            <option value="2">В процессе</option>
            <option value="3">Готово к проверке</option>
            <option value="4">Выполнено</option>

        </select>

        <button id="saveEditBtn" type="button" class="btn btn-dark mt-3">Обновить</button>
    </div>
</div>