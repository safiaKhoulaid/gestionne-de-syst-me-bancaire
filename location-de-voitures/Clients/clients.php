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
                <li><a href="#">Voitures</a></li>
                <li> <a href="#">Clients</a></li>
                <li><a href="#">Contrats</a></li>
            </ul>
        </div>
    </nav>
    <section>
        <div class="container">
            <table>
                <thead>
                    <tr>
                        <th>Num</th>
                        <th>Nom</th>
                        <th>Adresse</th>
                        <th>Telephone</th>
                        <th>Supprimer</th>
                        <th>Modifier</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include("C:\Users\ycode\location-de-voitures\configuration\connection.php");
                    $sql="SELECT * FROM clients";
                    $result=$conn->query($sql);
                    if(!$result)
                    die('Erreur : ' .$conn->connect_error);

                    while($row=$result->fetch_assoc()){
                      
                        echo `
                        <tr>
                        <td>{$row['Num']}</td>
                        <td>{$row['Nom']}</td>
                        <td>{$row['Adresse']}</td>
                        <td>{$row['Tel']}</td>
                        <td>
                            <a href="/Clients/delete.php" id="$row[Num]">Spprimer</a>
                        </td>
                        <td>
                            <a href="/Clients/update.php" id="$row[Num]">Modifier</a>
                        </td>
                    </tr>
                    `;
                    }
                    ?>
                    
                </tbody>
            </table>
        </div>
    </section>
</body>

</html>