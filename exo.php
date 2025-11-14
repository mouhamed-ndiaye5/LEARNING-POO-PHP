<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>FORMULAIRE DE CONTACT</h2>
    <form action="traitement.php" method="POST">
        NOM : <input type="text" name="nom"><br><br>
         PRENOM : <input type="text" name="prenom"><br><br>
         Ville : <select name="ville" >
            <option value="">Choisir une ville</option>
            <option value="Dakar">Dakar</option>
            <option value="Thies">Thies</option>
            <option value="Mbour">Mbour</option>
            <option value="Fatick">Fatick</option>
            <option value="Kaolack">Kaolack</option>
         </select> <br><br>
         Age : <input type="number" name="age"><br><br>
         Telephone : <input type="tel" name="phone"><br><br>
          <input type="submit" value="envoyer">
    </form>
   
</body>
</html>