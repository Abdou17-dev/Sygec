<?php

session_start(); // Démarrer la session

?>

<!DOCTYPE html>

<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Segoe UI", sans-serif; }
    body { display: flex; min-height: 100vh; background: #f4f6f8; color: #333; transition: margin-left 0.3s ease; }


/* Sidebar */
aside {
  width: 240px;
  background: #fff;
  border-right: 1px solid #ddd;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  position: fixed;
  left: 0;
  top: 0;
  bottom: 0;
  transition: width 0.3s ease;
  z-index: 10;
}
aside.collapsed { width: 70px; }
aside h2 {
  text-align: center;
  padding: 20px;
  font-size: 20px;
  border-bottom: 1px solid #eee;
  transition: opacity 0.3s;
}
aside.collapsed h2 span { display: none; }

.menu { padding: 10px; }
.menu-item {
  padding: 10px 15px;
  margin: 4px 0;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.2s;
  display: flex;
  align-items: center;
  gap: 10px;
}
.menu-item:hover { background: #eef2ff; }
.menu-item i { width: 20px; text-align: center; color: #e9e9f0ff; }

.user {
  border-top: 1px solid #eee;
  padding: 15px;
  text-align: center;
  transition: opacity 0.3s;
}
.logout {
  background: #16a34a;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 13px;
  margin-top: 10px;
}

/* Main */
main {
  flex: 1;
  margin-left: 240px;
  padding: 25px;
  transition: margin-left 0.3s ease;
}
.collapsed + main { margin-left: 70px; }

header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}
header h1 { font-size: 24px; }
.search {
  padding: 8px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  width: 250px;
}
.btn-primary {
  background: #16a34a;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
}
.toggle-btn {
  background: none;
  border: none;
  font-size: 22px;
  cursor: pointer;
  margin-right: 10px;
  color: #4f46e5;
}

/* KPI cards */
.kpis {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 15px;
  margin-bottom: 25px;
}
.kpi {
  background: white;
  border-radius: 8px;
  padding: 15px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.kpi h3 { font-size: 14px; color: #666; margin-bottom: 6px; }
.kpi-value { font-size: 22px; font-weight: bold; }

/* Layout grid */
.grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 20px;
}

.card {
  background: white;
  border-radius: 8px;
  padding: 15px;
  margin-bottom: 20px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}
.card h2 { font-size: 16px; margin-bottom: 10px; }

/* Graphique */
.chart {
  height: 200px;
  display: flex;
  align-items: flex-end;
  justify-content: space-around;
  gap: 10px;
  padding: 10px;
  background: #f9fafb;
  border-radius: 6px;
}
.bar {
  width: 25px;
  background: #4f46e5;
  border-radius: 4px 4px 0 0;
  transition: height 0.8s ease;
}

/* Modules */
.modules {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
  gap: 10px;
}
.module {
  border: 1px solid #ddd;
  border-radius: 6px;
  padding: 10px;
  text-align: center;
  font-size: 13px;
  transition: background 0.2s;
  cursor: pointer;
}
.module:hover { background: #f3f4f6; }

.activity ul { list-style: none; }
.activity li {
  padding: 8px 0;
  border-bottom: 1px solid #eee;
  font-size: 13px;
}

footer {
  text-align: center;
  margin-top: 20px;
  font-size: 12px;
  color: #777;
}

@media(max-width: 900px) {
  aside { position: fixed; z-index: 100; }
  main { margin-left: 0; }
  .grid { grid-template-columns: 1fr; }
}

  </style>
</head>
<body>

    <aside id="sidebar">
        <div>
            <div class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase border-bottom">
                <i class="fas fa-user-secret me-2"></i>SYGEC
            </div>
        <div class="menu">
            <a href="#" class="menu-item"><i>💰</i><span>Ventes</span></a>
            <a href="products.php" class="menu-item"><i>📦</i><span>Stocks</span></a>
            <a href="index.php" class="menu-item"><i>🛒</i><span>Achats</span></a>
            <a href="#" class="menu-item"><i>📘</i><span>Comptabilité</span></a>
            <a href="users.php" class="menu-item"><i>👥</i><span>Utilisateurs</span></a>
            <a href="factures1.php" class="menu-item"><i>📁</i><span>facturation</span></a>
        </div>
        </div>
        <div class="user">
        <div><strong><?php echo $_SESSION['username']; ?></strong></div>
        <button class="logout"><a href="logout.php"><strong>Deconnexion</strong></a></button>
        </div>
    </aside>

  <main>
    <header>
      <div style="display:flex; align-items:center;">
        <button class="toggle-btn" id="toggleSidebar">☰</button>
        <div>
          <h1>Tableau de bord</h1>
          <small>Vue d’ensemble — gestion centralisée des modules du système</small>
        </div>
      </div>
      <div>
        <input class="search" placeholder="Rechercher...">
        <button class="btn-primary">Nouveau</button>
      </div>
    </header>


<section class="kpis">
  <div class="kpi">
    <h3>Chiffre d’affaires (30j)</h3>
    <div class="kpi-value">€124,5k</div>
    <small>+8,2%</small>
  </div>
  <div class="kpi">
    <h3>Commandes</h3>
    <div class="kpi-value">1 342</div>
    <small>+2,1%</small>
  </div>
  <div class="kpi">
    <h3>Stocks faibles</h3>
    <div class="kpi-value">24</div>
    <small>-5%</small>
  </div>
  <div class="kpi">
    <h3>Projets actifs</h3>
    <div class="kpi-value">7</div>
    <small>+12%</small>
  </div>
</section>

<div class="grid">
  <div>
    <div class="card">
      <h2>Ventes mensuelles</h2>
      <div class="chart" id="chart">
        <!-- barres générées par JS -->
      </div>
    </div>

    <div class="card">
      <h2>Modules rapides</h2>
      <div class="modules">
        <a href="#" class="module">Ventes</a>
        <a href="products.php" class="module">Stocks</a>
        <a href="index.php" class="module">Achats</a>
        <a href="#" class="module">Comptabilité</a>
        <a href="users.php" class="module">Utilisateurs</a>
        <a href="factures1.php" class="module">Facturation</a>
      </div>
    </div>

    <div class="card activity">
      <h2>Activité récente</h2>
      <ul>
        <li>📦 Commande #2031 créée par A. Diop</li>
        <li>📊 Stock SKU-112 mis à jour par M. Abdoulaye</li>
        <li>👤 Nouvel employé ajouté : <?php echo $_SESSION['username']; ?></li>
      </ul>
    </div>
  </div>

  <div>
    <div class="card">
      <h2>Tâches à venir</h2>
      <ul>
        <li>✅ Valider facture #2025 — Aujourd’hui</li>
        <li>🕓 Réapprovisionner SKU-112 — 2 jours</li>
        <li>🗂️ Clôturer projet CRM — Cette semaine</li>
      </ul>
    </div>

    <div class="card">
      <h2>Notifications</h2>
      <p>Aucune notification critique.</p>
    </div>
  </div>
</div>

<footer>© 2025 AbdMama — Tous droits réservés</footer>

  </main>

  <script>
    // --- Graphique dynamique ---
    const data = [40, 55, 80, 65, 90, 70, 100, 60, 85, 50];
    const chart = document.getElementById('chart');
    data.forEach(value => {
      const bar = document.createElement('div');
      bar.classList.add('bar');
      bar.style.height = '0px';
      chart.appendChild(bar);
      // animation
      setTimeout(() => {
        bar.style.height = value * 2 + 'px';
      }, Math.random() * 800);
    });

    // --- Sidebar toggle ---
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      document.body.classList.toggle('collapsed');
    });
  </script>

</body>
</html>
