<!-- Button trigger modal -->
<button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Создать задачу
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Новая задача</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">



        <h3>Создать новую задачу</h3>

        <div class="mb-3">
            <input type="text" class="form-control" placeholder="Заголовок" id="title" aria-describedby="emailHelp">
        </div>

        <div class="mb-3">
            <textarea class="form-control" placeholder="Описание задачи" id="description" style="height: 100px"></textarea>
        </div>

      </div>
      <div class="modal-footer">
        <button id="createBtn" type="button" class="btn btn-primary">Создать</button>
      </div>
    </div>
  </div>
</div>