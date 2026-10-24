<?php
 
 require_once "../admis/db.php";

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Barber</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <div class="container">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">
                <h2>BarberPro</h2>
                <!--img src="..\img\logo.png" class="profile" alt="logo"-->
            </div>

            <ul>
                <li class="active">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </li>

                <li>
                    <i class="fas fa-calendar-check"></i>
                    <span>Réservations</span>
                </li>

                <li>
                    <i class="fas fa-users"></i>
                    <span>Clients</span>
                </li>

                <li>
                    <i class="fas fa-scissors"></i>
                    <span>Services</span>
                </li>

                <li>
                    <i class="fas fa-credit-card"></i>
                    <span>image de la coupe</span>
                </li>

                <li>
                    <i class="fas fa-user-tie"></i>
                    <span>Barbiers</span>
                </li>

                <li>
                    <i class="fas fa-cog"></i>
                    <span>Paramètres</span>
                </li>
            </ul>
        </aside>

        <!-- MAIN -->
        <main class="main-content">
           
         <!---card--->
         <section class="cards">

                <div class="card">
                    <i class="fas fa-calendar-check"></i>
                    <h3>
                   <?php
               $stmt = $pdo->query(
                 "SELECT COUNT(*) AS total_reservations FROM reservation"
                 );

                     $data = $stmt->fetch(PDO::FETCH_ASSOC);

                     echo $data['total_reservations'];
                      ?>
                        
                    </h3>
                    <p>Réservations</p>
                </div>

                <div class="card">
                    <i class="fas fa-users"></i>
                    <h3>+
                        <?php
                        $stmt= $pdo ->query ("SELECT COUNT(*) As total_client FROM utilisateurs");
                        $client=$stmt ->fetch(PDO :: FETCH_ASSOC);
                        echo $client['total_client'];
                        ?>
                    </h3>
                    <p>Clients</p>
                </div>

                <div class="card">
                    <i class="fas fa-scissors"></i>
                    <h3>
                        <?php
                         $stmt= $pdo ->query("SELECT COUNT(*) As total_service FROM services");
                         $service = $stmt ->fetch(PDO ::FETCH_ASSOC);
                         echo $service['total_service'];
                        ?>
                    </h3>
                    <p>Services</p>
                </div>
            </section>
  <!--svg-->
            <div class="chart-card">
    <div class="chart-header">
        <h3>Évolution de la clientèle</h3>
        <span>2026</span>
    </div>

    <svg viewBox="0 0 800 300" class="chart">

        <!-- Lignes horizontales -->
        <line x1="50" y1="250" x2="750" y2="250" class="grid"/>
        <line x1="50" y1="200" x2="750" y2="200" class="grid"/>
        <line x1="50" y1="150" x2="750" y2="150" class="grid"/>
        <line x1="50" y1="100" x2="750" y2="100" class="grid"/>
        <line x1="50" y1="50" x2="750" y2="50" class="grid"/>

        <!-- Courbe -->
        <polyline
            fill="none"
            stroke="#e63946"
            stroke-width="5"
            points="
            80,220
            150,190
            220,180
            290,150
            360,130
            430,110
            500,90
            570,100
            640,70
            710,45
            "
        />

        <!-- Zone sous la courbe -->
        <polygon
            points="
            80,220
            150,190
            220,180
            290,150
            360,130
            430,110
            500,90
            570,100
            640,70
            710,45
            710,250
            80,250
            "
            fill="rgba(230,57,70,0.15)"
        />

        <!-- Points -->
        <circle cx="80" cy="220" r="6" fill="#e63946"/>
        <circle cx="150" cy="190" r="6" fill="#e63946"/>
        <circle cx="220" cy="180" r="6" fill="#e63946"/>
        <circle cx="290" cy="150" r="6" fill="#e63946"/>
        <circle cx="360" cy="130" r="6" fill="#e63946"/>
        <circle cx="430" cy="110" r="6" fill="#e63946"/>
        <circle cx="500" cy="90" r="6" fill="#e63946"/>
        <circle cx="570" cy="100" r="6" fill="#e63946"/>
        <circle cx="640" cy="70" r="6" fill="#e63946"/>
        <circle cx="710" cy="45" r="6" fill="#e63946"/>

        <!-- Mois -->
        <text x="70" y="280">Jan</text>
        <text x="140" y="280">Fév</text>
        <text x="210" y="280">Mar</text>
        <text x="280" y="280">Avr</text>
        <text x="350" y="280">Mai</text>
        <text x="420" y="280">Jun</text>
        <text x="490" y="280">Jul</text>
        <text x="560" y="280">Aoû</text>
        <text x="630" y="280">Sep</text>
        <text x="700" y="280">Oct</text>

    </svg>
</div>
        </main>

    </div>

</body>
</html>