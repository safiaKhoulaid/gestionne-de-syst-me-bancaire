<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="wNumth=device-wNumth, initial-scale=1.0">
    <title>CarFlex</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <nav class="navbar">
        <div class="logo"><a href="#"><img src="/img/CarFlex.png" alt=""></a></div>
        <div>
            <ul class="section">
            <li><a href="/voitures/voitures.php">Voitures</a></li>
                <li> <a href="/Clients/clients.php">Clients</a></li>
                <li><a href="/contrats/contrat.php">Contrats</a></li>
            </ul>
        </div>
    </nav>
    <section>
        <div class="container">
           <div class="entete">
           <h1>Liste des clients:</h1>
           <button><a href="/Clients/create.php">ajouter un clients</a></button>
           </div>
            <table>
                <thead>
                    <tr>
                        <th>Num de Contrat</th>
                        <th>Date De Debut</th>
                        <th>Date De Fin</th>
                        <th>Duree</th>
                        <th>Num de Client</th>
                        <th>Num d'Immatriculation</th>
                        <th>Supprimer</th>
                        <th>Modifier</th>
                    </tr>
                </thead>
                <tbody>
                <?php
    include("C:/Users/ycode/location-de-voitures/configuration/connection.php");

    $sql = "SELECT * FROM contrat";
    $result = $conn->query($sql);

    if (!$result) {
        die('Erreur : ' . $conn->connect_error);
    }

    while ($row = $result->fetch_assoc()) {
        
        echo "
        <tr>
            <td>{$row['NumContrat']}</td>
            <td>{$row['DateDebut']}</td>
            <td>{$row['DateFin']}</td>
            <td>{$row['Duree']}</td>
            <td>{$row['Num']}</td>
            <td>{$row['NumImmatriculation']}</td>
            <td>
                <a href='/contrats/delete.php?id={$row['NumContrat']}'>Supprimer</a>
            </td>
            <td>
                <a href='/Clients/update.php?id={$row['NumContrat']}'>Modifier</a>
            </td>
        </tr>
        ";
    }
?>

                </tbody>
            </table>
        </div>
    </section>
</body>

</html>