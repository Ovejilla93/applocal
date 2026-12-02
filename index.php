<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/conexion.php';

$stmt = $pdo->query('SELECT id, nombre, email, telefono, fecha_registro FROM usuarios ORDER BY id DESC');
$usuarios = $stmt->fetchAll();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AppLocal - Gestión de Usuarios</title>

  <!-- Google Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <!-- Materialize CSS CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

  <style>
    html {
      scroll-behavior: smooth;
    }
    body {
      background-color: #f5f5f5;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1 0 auto;
    }
    .hero-section {
      background: linear-gradient(135deg, #00796b 0%, #009688 100%);
      color: #ffffff;
      padding: 64px 20px;
      text-align: center;
      margin-bottom: 30px;
    }
    .hero-section h1 {
      font-size: 2.8rem;
      font-weight: 500;
      margin-top: 0;
      margin-bottom: 16px;
    }
    .hero-section p {
      font-size: 1.2rem;
      font-weight: 300;
      max-width: 720px;
      margin: 0 auto 28px auto;
      opacity: 0.95;
    }
    .card-title-custom {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 1.5rem;
      font-weight: 500;
      margin-bottom: 20px;
    }
    .acciones-cell {
      white-space: nowrap;
    }
    .acciones-cell .btn-small {
      padding: 0 10px;
      margin-right: 4px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <header>
    <nav class="teal darken-3">
      <div class="nav-wrapper container">
        <a href="#inicio" class="brand-logo">
          <i class="material-icons left">cloud</i>AppLocal
        </a>
        <a href="#" data-target="mobile-nav" class="sidenav-trigger">
          <i class="material-icons">menu</i>
        </a>
        <ul class="right hide-on-med-and-down">
          <li><a href="#inicio">Inicio</a></li>
          <li><a href="#registro">Registro</a></li>
          <li><a href="#registros">Registros</a></li>
        </ul>
      </div>
    </nav>

    <ul class="sidenav" id="mobile-nav">
      <li><a href="#inicio">Inicio</a></li>
      <li><a href="#registro">Registro</a></li>
      <li><a href="#registros">Registros</a></li>
    </ul>
  </header>

  <main>
    <!-- Sección Hero -->
    <section id="inicio" class="hero-section z-depth-1">
      <div class="container">
        <h1>Gestión de Usuarios en Tiempo Real</h1>
        <p>Guarda, edita y administra tu información directamente en nuestra base de datos MySQL.</p>
        <a href="#registro" class="btn-large waves-effect waves-light orange darken-1">
          <i class="material-icons left">person_add</i>COMENZAR REGISTRO
        </a>
      </div>
    </section>

    <!-- Contenedor principal -->
    <div class="container">
      <div class="row">

        <!-- Tarjeta izquierda: Nuevo Registro -->
        <div class="col s12 m5" id="registro">
          <div class="card">
            <div class="card-content">
              <div class="card-title-custom teal-text">
                <i class="material-icons">assignment</i>
                <span>Nuevo Registro</span>
              </div>

              <form action="guardar.php" method="POST" autocomplete="off">
                <div class="row" style="margin-bottom: 0;">
                  <div class="input-field col s12">
                    <i class="material-icons prefix">account_circle</i>
                    <input id="nombre" name="nombre" type="text" maxlength="100" required class="validate">
                    <label for="nombre">Nombre completo</label>
                  </div>

                  <div class="input-field col s12">
                    <i class="material-icons prefix">email</i>
                    <input id="email" name="email" type="email" maxlength="100" required class="validate">
                    <label for="email">Correo Electrónico</label>
                  </div>

                  <div class="input-field col s12">
                    <i class="material-icons prefix">phone</i>
                    <input id="telefono" name="telefono" type="tel" maxlength="20" required class="validate">
                    <label for="telefono">Teléfono</label>
                  </div>

                  <div class="col s12" style="margin-top: 10px;">
                    <button type="submit" class="btn waves-effect waves-light teal" style="width: 100%;">
                      <i class="material-icons left">save</i>Guardar Registro
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Tarjeta derecha: Usuarios Registrados -->
        <div class="col s12 m7" id="registros">
          <div class="card">
            <div class="card-content">
              <div class="card-title-custom teal-text">
                <i class="material-icons">format_list_bulleted</i>
                <span>Usuarios Registrados</span>
              </div>

              <table class="highlight responsive-table" id="tabla-usuarios">
                <thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($usuarios)): ?>
                    <tr id="fila-vacia">
                      <td colspan="4" class="center-align grey-text">No hay usuarios registrados aún.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($usuarios as $u): ?>
                      <tr id="usuario-<?= (int)$u['id'] ?>">
                        <td><?= htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="acciones-cell">
                          <button
                            type="button"
                            class="btn-small amber darken-2 waves-effect waves-light btn-editar"
                            data-id="<?= (int)$u['id'] ?>"
                            data-nombre="<?= htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                            data-email="<?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?>"
                            data-telefono="<?= htmlspecialchars($u['telefono'], ENT_QUOTES, 'UTF-8') ?>"
                            title="Editar usuario">
                            <i class="material-icons">edit</i>
                          </button>
                          <button
                            type="button"
                            class="btn-small blue waves-effect waves-light btn-enviar-correo"
                            data-id="<?= (int)$u['id'] ?>"
                            title="Enviar correo">
                            <i class="material-icons">email</i>
                          </button>
                          <button
                            type="button"
                            class="btn-small red waves-effect waves-light btn-eliminar"
                            data-id="<?= (int)$u['id'] ?>"
                            data-nombre="<?= htmlspecialchars($u['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                            title="Eliminar">
                            <i class="material-icons">delete</i>
                          </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div id="modal-editar-usuario" class="modal">
      <div class="modal-content">
        <h4>Editar usuario</h4>
        <form action="editar.php" method="POST" autocomplete="off">
          <input id="editar-id" name="id" type="hidden">
          <div class="input-field">
            <input id="editar-nombre" name="nombre" type="text" maxlength="100" required>
            <label for="editar-nombre">Nombre completo</label>
          </div>
          <div class="input-field">
            <input id="editar-email" name="email" type="email" maxlength="100" required>
            <label for="editar-email">Correo electrónico</label>
          </div>
          <div class="input-field">
            <input id="editar-telefono" name="telefono" type="tel" maxlength="20" required>
            <label for="editar-telefono">Teléfono</label>
          </div>
          <button type="submit" class="btn teal waves-effect waves-light">
            <i class="material-icons left">save</i>Guardar cambios
          </button>
          <button type="button" class="modal-close btn-flat">Cancelar</button>
        </form>
      </div>
    </div>
  </main>

  <!-- Materialize JS CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      M.Sidenav.init(document.querySelectorAll('.sidenav'));
      const modal = M.Modal.init(document.querySelector('#modal-editar-usuario'));

      <?php if ($flash): ?>
      M.toast({
        html: <?= json_encode($flash['message'], JSON_UNESCAPED_UNICODE) ?>,
        classes: <?= json_encode($flash['type'] === 'success' ? 'green darken-1' : 'red darken-1') ?>
      });
      <?php endif; ?>

      const tbody = document.querySelector('#tabla-usuarios tbody');
      const escapeHtml = (value) => {
        const element = document.createElement('span');
        element.textContent = String(value);
        return element.innerHTML;
      };

      const verificarTablaVacia = () => {
        if (tbody.querySelectorAll('tr').length === 0) {
          tbody.innerHTML = '<tr id="fila-vacia"><td colspan="4" class="center-align grey-text">No hay usuarios registrados aún.</td></tr>';
        }
      };

      document.querySelectorAll('.btn-editar').forEach((btn) => {
        btn.addEventListener('click', () => {
          document.querySelector('#editar-id').value = btn.dataset.id;
          document.querySelector('#editar-nombre').value = btn.dataset.nombre;
          document.querySelector('#editar-email').value = btn.dataset.email;
          document.querySelector('#editar-telefono').value = btn.dataset.telefono;
          M.updateTextFields();
          modal.open();
        });
      });

      // Enviar correo
      document.querySelectorAll('.btn-enviar-correo').forEach((btn) => {
        btn.addEventListener('click', async () => {
          const id = btn.dataset.id;
          const originalHTML = btn.innerHTML;
          btn.disabled = true;
          btn.innerHTML = '<i class="material-icons">hourglass_empty</i>';

          try {
            const body = new URLSearchParams({ id });
            const res = await fetch('enviar_correo.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body
            });
            const data = await res.json();

            M.toast({
              html: escapeHtml(data.message || 'Operación completada.'),
              classes: data.success ? 'green darken-1' : 'red darken-1'
            });
          } catch (err) {
            M.toast({ html: 'Error de red al intentar enviar el correo.', classes: 'red darken-1' });
          } finally {
            btn.disabled = false;
            btn.innerHTML = originalHTML;
          }
        });
      });

      // Eliminar usuario
      document.querySelectorAll('.btn-eliminar').forEach((btn) => {
        btn.addEventListener('click', async () => {
          const id = btn.dataset.id;
          const nombre = btn.dataset.nombre;

          if (!confirm(`¿Seguro que deseas eliminar a "${nombre}"?`)) {
            return;
          }

          btn.disabled = true;

          try {
            const body = new URLSearchParams({ id });
            const res = await fetch('eliminar.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body
            });
            const data = await res.json();

            if (data.success) {
              const row = document.getElementById(`usuario-${id}`);
              if (row) row.remove();
              verificarTablaVacia();
              M.toast({ html: escapeHtml(data.message), classes: 'green darken-1' });
            } else {
              btn.disabled = false;
              M.toast({ html: escapeHtml(data.message || 'No se pudo eliminar.'), classes: 'red darken-1' });
            }
          } catch (err) {
            btn.disabled = false;
            M.toast({ html: 'Error de red al intentar eliminar.', classes: 'red darken-1' });
          }
        });
      });
    });
  </script>
</body>
</html>
