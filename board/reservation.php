<?php

  require_once "../admis/db.php";

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Barber - Réservations</title>
    <link rel="stylesheet" href="../css/reservationdas.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
   

<div class="container">

    <div class="header">
        <h1>Gestion des Réservations</h1>

        <button class="btn-scan">
              <button class="btn-retour">retour<button>
        </button>
    </div>

    <!-- Statistiques -->

    <div class="stats">

        <div class="card">
            <i class="fas fa-calendar-check"></i>
            <h2>
                <?php
                    $stmt=$pdo ->query("SELECT COUNT(*) As total_reservation FROM reservation");
                    $reserve = $stmt-> fetch(PDO::FETCH_ASSOC);
                    echo $reserve['total_reservation'];
                ?>
            </h2>
            <p>Total Réservations</p>
        </div>

        <div class="card">
            <i class="fas fa-clock"></i>
            <h2>8</h2>
            <p>En attente</p>
        </div>

        <div class="card">
            <i class="fas fa-check-circle"></i>
            <h2>120</h2>
            <p>Confirmées</p>
        </div>

        <div class="card">
            <i class="fas fa-times-circle"></i>
            <h2>28</h2>
            <p>Annulées</p>
        </div>

    </div>

    <!-- Recherche -->

    <div class="top-tools">

        <input
        type="text"
        placeholder="Rechercher un client...">

        <select>
            <option>Tous les statuts</option>
            <option>Confirmée</option>
            <option>En attente</option>
            <option>Annulée</option>
        </select>

        <input type="date">

    </div>

    <!-- Tableau -->

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>#001</td>
                    <td>Kossi</td>
                    <td>90112233</td>
                    <td>Coupe Homme</td>
                    <td>23/10/2026</td>
                    <td>10:00</td>

                    <td>
                        <span class="badge success">
                            Confirmée
                        </span>
                    </td>

                    <td>
                        <button class="action view">
                            <i class="fas fa-eye"></i>
                        </button>

                        <button class="action edit">
                            <i class="fas fa-edit"></i>
                        </button>

                        <button class="action delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>

                <tr>
                    <td>#002</td>
                    <td>Jean</td>
                    <td>99887766</td>
                    <td>Barbe</td>
                    <td>23/10/2026</td>
                    <td>11:30</td>

                    <td>
                        <span class="badge waiting">
                            En attente
                        </span>
                    </td>

                    <td>
                        <button class="action view">
                            <i class="fas fa-eye"></i>
                        </button>

                        <button class="action edit">
                            <i class="fas fa-edit"></i>
                        </button>

                        <button class="action delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>



