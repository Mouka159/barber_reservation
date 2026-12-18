<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employés</title>
<link rel="stylesheet" href="../css/employe.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="container">

    <div class="header">

        <h1>Employés</h1>

        <button class="btn-add">
            <i class="fas fa-plus"></i>
            Ajouter un employé
        </button>

    </div>

    <!-- STATISTIQUES -->

    <div class="stats">

        <div class="stat-card">
            <h2>8</h2>
            <p>Employés</p>
        </div>

        <div class="stat-card">
            <h2>5</h2>
            <p>Présents</p>
        </div>

        <div class="stat-card">
            <h2>3</h2>
            <p>Absents</p>
        </div>

        <div class="stat-card">
            <h2>157</h2>
            <p>Clients Servis</p>
        </div>

    </div>

    <!-- RECHERCHE -->

    <div class="search-box">

        <input
        type="text"
        placeholder="Rechercher un employé...">

    </div>

    <!-- EMPLOYES -->

    <div class="employees">

        <div class="employee-card">

            <img src="https://i.pravatar.cc/200?img=1">

            <h3>
                <?php
                 $stmt = $pdo ->query(SELECT )
                
                ?>
            </h3>

            <span class="role">
                Barbier Senior
            </span>

            <div class="info">
                <p><i class="fas fa-phone"></i> 90112233</p>
                <p><i class="fas fa-envelope"></i> barber@gmail.com</p>
                <p><i class="fas fa-users"></i> 42 Clients</p>
            </div>

            <div class="status online">
                Disponible
            </div>

            <div class="actions">
                <button class="view">
                    <i class="fas fa-eye"></i>
                </button>

                <button class="edit">
                    <i class="fas fa-pen"></i>
                </button>

                <button class="delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

        </div>

        <div class="employee-card">

            <img src="https://i.pravatar.cc/200?img=3">

            <h3>Jean Kodjo</h3>

            <span class="role">
                Coiffeur
            </span>

            <div class="info">
                <p><i class="fas fa-phone"></i> 98887766</p>
                <p><i class="fas fa-envelope"></i> jean@gmail.com</p>
                <p><i class="fas fa-users"></i> 35 Clients</p>
            </div>

            <div class="status offline">
                Absent
            </div>

            <div class="actions">
                <button class="view">
                    <i class="fas fa-eye"></i>
                </button>

                <button class="edit">
                    <i class="fas fa-pen"></i>
                </button>

                <button class="delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

        </div>

    </div>

</div>

</body>
</html>