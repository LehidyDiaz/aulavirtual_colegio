<?php
require_once __DIR__ . '/../../controllers/docentes/listar.php';
?>

<div class="docentes">
    <div class="header-section" style="margin-top: 40px; margin-bottom: 40px;">
        <h2 style="margin-top: 0;">Gestión de Docentes</h2>
        <a href="?id=docente&action=crear" class="btn btn-primary" style="margin-top: 20px; background-color: #ea9ab2; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;">Nuevo Docente</a>
        <a href="?id=docente&action=eliminados" class="btn btn-primary" style="margin-top: 20px; background-color: #ea9ab2; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;">Docente Eliminado</a>
    </div>

    <div class="search-section" style="margin-top: 20px;">
        <form method="GET">
            <input type="hidden" name="id" value="docente">
            <input type="text" name="buscar" placeholder="Buscar docente..."
                value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>"
                style="padding: 5px 10px; border-radius: 4px; border: 1px solid #ea9ab2; outline: none; width: 200px;">
            <button type="submit"
                style="background-color: #ea9ab2; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">Buscar</button>
        </form>
    </div>

    <div class="table-container" style="margin-top: 30px;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>DNI</th>
                    <th>Telefono</th>
                    <th>Email</th>
                    <th>Especialidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $contador = 1; // Inicializa el contador ?>
                <?php foreach ($docentes as $docente): ?>
                    <tr>
                        <td><?php echo $contador++; ?></td>
                        <td><?php echo htmlspecialchars($docente['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($docente['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($docente['dni']); ?></td>
                        <td><?php echo htmlspecialchars($docente['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($docente['email']); ?></td>
                        <td><?php echo htmlspecialchars($docente['especialidad']); ?></td>
                        <td class="actions">
                            <a href="?id=docente&action=editar&docente_id=<?php echo $docente['id']; ?>"
                                class="btn-edit" style="background-color: #ea9ab2; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;">Editar</a>
                            <a href="?id=docente&action=eliminar&docente_id=<?php echo $docente['id']; ?>"
                                class="btn-delete" style="background-color: #ea9ab2; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px;" onclick="return confirm('¿Está seguro de eliminar este docente?')">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (isset($_GET['message'])): ?>
    <div class="alert <?php echo $_GET['message'] === 'error' ? 'alert-danger' : 'alert-success'; ?>" style="margin-top: 20px;">
        <?php
        switch ($_GET['message']) {
            case 'created':
                echo "Docente creado exitosamente.";
                break;
            case 'updated':
                echo "Docente actualizado exitosamente.";
                break;
            case 'deleted':
                echo "Docente eliminado exitosamente.";
                break;
            case 'error':
                echo htmlspecialchars($_GET['error'] ?? "Ha ocurrido un error.");
                break;
        }
        ?>
    </div>
<?php endif; ?>
