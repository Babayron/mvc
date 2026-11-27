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
                      <th>Valor</th>
                      <th>Fecha</th>
                      <th></th>
                  </tr>
              </thead>
              <tbody>
                  <?php foreach ($ventas as $venta): ?>
                      <tr>
                          <td><?php echo $venta->id ?></td>
                          <td><?php echo $venta->fecha ?></td>
                          <td><?php echo $venta->valor_total ?></td>
                          <td class="="text-end text-nowrap>
                            <a href="?c=venta&a=formulario&id=<?=$venta->id?>" class="btn btn-primary">
                                Editar
                            </a>
                            <a href="?c=venta&a=borrar&id=<?=$venta->id?>" class="btn btn-primary">
                                Eliminar
                            </a>
                          </td>
                      </tr>
                  <?php endforeach; ?>
              </tbody>
          </table>
          <div>
              <a class="btn btn-success" href="?c=venta&a=formulario">Agregar venta</a>
          </div>
