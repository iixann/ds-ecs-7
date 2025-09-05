
    <h1>Registrar Estudiante</h1>
    <form action="<?= BASE_URL ?>/estudiantes/guardar" method="POST">
        <label for="id">Id:</label>
        <input type="number" name="id" required><br>

        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" required><br>

        <label for="apellido">Apellido:</label>
        <input type="text" name="apellido" required><br>

        <label for="edad">Edad:</label>
        <input type="number" name="edad" required><br>

        <label for="curso">Curso:</label>
        <input type="text" name="curso" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" required><br>

        <button type="submit">Registrar</button>
    </form>
