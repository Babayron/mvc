      <!--begin::App Main-->
      <main class="app-main">
          <!--begin::App Content Header-->
          <div class="app-content-header">
              <!--begin::Container-->
              <div class="container-fluid">
                  <!--begin::Row-->
                  <div class="row">
                      <div class="col-sm-6">
                          <h1 class="mb-0 fs-3">Marcas</h1>
                      </div>
                      <div class="col-sm-6">
                          <nav aria-label="breadcrumb">
                              <ol class="breadcrumb float-sm-end">
                                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                                  <li class="breadcrumb-item"><a href="?c=marca&a=mostrartodo">Marcas</a></li>
                                  <li class="breadcrumb-item active" aria-current="page"><?= $marca ? 'Editar' : 'Crear' ?></li>
                              </ol>
                          </nav>
                      </div>
                  </div>
                  <!--end::Row-->
              </div>
              <!--end::Container-->
          </div>
          <!--end::App Content Header-->

          <form action="?c=marca&a=Guardar" method="post">
              <h3><?= $marca ? 'Editar Marca' : 'Crear Marca' ?></h3>

              <input type="hidden" name="id" value="<?= (int)($marca->id ?? 0) ?>">

              <label for="nombre">Nombre:</label>
              <input type="text" id="nombre" name="nombre" required
                     value="<?= htmlspecialchars($marca->nombre ?? '', ENT_QUOTES, 'UTF-8') ?>">

              <label for="descripcion">Descripción:</label>
              <input type="text" id="descripcion" name="descripcion"
                     value="<?= htmlspecialchars($marca->descripcion ?? '', ENT_QUOTES, 'UTF-8') ?>">

              <button type="submit">Guardar</button>
              <a href="?c=marca&a=mostrartodo">Cancelar</a>
          </form>
