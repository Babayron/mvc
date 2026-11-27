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
                                  <li class="breadcrumb-item active" aria-current="page">Marcas</li>
                              </ol>
                          </nav>
                      </div>
                  </div>
                  <!--end::Row-->
              </div>
              <!--end::Container-->
          </div>
          <!--end::App Content Header-->

          <h1>listado de marcas</h1>

          <table class="table table-striped">
              <thead>
                  <tr>
                      <th>ID</th>
                      <th>Nombre</th>
                      <th>Descripción</th>
                      <th></th>
                  </tr>
              </thead>
              <tbody>
                  <?php $marcas = $marcas ?? []; ?>
                  <?php foreach ($marcas as $m): ?>
                      <tr>
                          <td><?= htmlspecialchars($m->id, ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($m->nombre, ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($m->descripcion ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                          <td>
                              <a href="?c=marca&a=formulario&id=<?= (int)$m->id ?>" class="btn btn-primary">Editar</a>
                              <form action="?c=marca&a=borrar" method="post" style="display:inline"
                                    onsubmit="return confirm('¿Eliminar esta marca?');">
                                  <input type="hidden" name="id" value="<?= (int)$m->id ?>">
                                  <button type="submit" class="btn btn-danger">Eliminar</button>
                              </form>
                          </td>
                      </tr>
                  <?php endforeach; ?>
              </tbody>
          </table>
          <div>
              <a class="btn btn-success" href="?c=marca&a=formulario">Agregar Marca</a>
          </div>
