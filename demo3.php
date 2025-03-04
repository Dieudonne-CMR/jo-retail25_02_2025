<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Dynamique</title>
    <script>
        let rowCount = 0;

        function addRow() {
            rowCount++;
            const container = document.getElementById('dynamic-rows');
            const newRow = document.createElement('div');
            newRow.innerHTML = `
                <label for="name${rowCount}">Nom:</label>
                <input type="text" id="name${rowCount}" name="names[]" required>
                <label for="email${rowCount}">Email:</label>
                <input type="email" id="email${rowCount}" name="emails[]" required>
                <br><br>
            `;
            container.appendChild(newRow);
        }
    </script>
</head>
<body>
    <h1>Formulaire Dynamique</h1>
    <form action="process_form.php" method="POST">
        <div id="dynamic-rows">
            <!-- Les lignes dynamiques seront ajoutées ici -->
        </div>
        <button type="button" onclick="addRow()">Ajouter une ligne</button>
        <br><br>
        <button type="submit">Valider le formulaire</button>
    </form>
</body>
</html>