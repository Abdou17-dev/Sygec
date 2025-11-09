<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer une facture</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
  <style>
    * { box-sizing: border-box; font-family: "Segoe UI", sans-serif; }
    body { background: #f8f9fa; padding: 20px; }
    h1 { text-align: center; margin-bottom: 20px; }
    .facture-form { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); max-width: 700px; margin: auto; }
    input, button { padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; width: 100%; }
    button { background-color: #007bff; color: white; cursor: pointer; }
    button:hover { background-color: #0056b3; }
    .produit-row { display: flex; gap: 10px; margin-bottom: 10px; }
    .produit-row input { flex: 1; min-width: 0; }
    .produit-row button { width: auto; padding: 0 10px; }
    .total { font-weight: bold; margin-top: 10px; }
    footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
  </style>
</head>
<body>

  <h1>Créer une nouvelle facture</h1>

  <div class="facture-form">
    <form id="factureForm" method="POST">
      <label>Nom du client</label>
      <input type="text" name="client_nom" required>

      <label>Email du client</label>
      <input type="email" name="client_email" required>

      <label>Date de facture</label>
      <input type="date" name="date_facture" required>

      <h3>Produits</h3>
      <div id="produits-container">
        <div class="produit-row">
          <input type="text" name="produit_nom[]" placeholder="Nom du produit" required>
          <input type="number" name="quantite[]" placeholder="Quantité" min="1" required oninput="calculerTotal()">
          <input type="number" name="prix_unitaire[]" placeholder="Prix unitaire" step="0.01" required oninput="calculerTotal()">
          <button type="button" onclick="this.parentElement.remove(); calculerTotal()">❌</button>
        </div>
      </div>

      <button type="button" onclick="ajouterProduit()">+ Ajouter un produit</button>
      <br><br>

      <label>TVA (%)</label>
      <input type="number" name="tva" value="0" step="0.01" oninput="calculerTotal()">

      <div class="total">Total TTC: <span id="totalTTC">0.00</span> Fcfa</div>

      <button type="submit" id="createFacture">Enregistrer la facture</button>
    </form>
  </div>

  <script>
    function ajouterProduit() {
      const container = document.getElementById('produits-container');
      const row = document.createElement('div');
      row.classList.add('produit-row');
      row.innerHTML = `
        <input type="text" name="produit_nom[]" placeholder="Nom du produit" required>
        <input type="number" name="quantite[]" placeholder="Quantité" min="1" required oninput="calculerTotal()">
        <input type="number" name="prix_unitaire[]" placeholder="Prix unitaire" step="0.01" required oninput="calculerTotal()">
        <button type="button" onclick="this.parentElement.remove(); calculerTotal()">❌</button>
      `;
      container.appendChild(row);
      calculerTotal();
    }

    function calculerTotal() {
      const lignes = document.querySelectorAll('.produit-row');
      let totalHT = 0;
      lignes.forEach(ligne => {
        const q = parseFloat(ligne.querySelector('input[name="quantite[]"]').value) || 0;
        const p = parseFloat(ligne.querySelector('input[name="prix_unitaire[]"]').value) || 0;
        totalHT += q * p;
      });
      const tva = parseFloat(document.querySelector('input[name="tva"]').value) || 0;
      const totalTTC = totalHT * (1 + tva / 100);
      document.getElementById('totalTTC').textContent = totalTTC.toFixed(2);
    }

    $(function(){
      $('#factureForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        formData.append('action', 'createFacture');

        $.ajax({
          url: 'FacturesProcess.php', // ✅ ton fichier PHP de traitement
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          success: function (response) {
            console.log("Réponse du serveur :", response);

            if (response.trim().toLowerCase().includes('success')) {
              Swal.fire({
                title: "Facture enregistrée avec succès !",
                icon: "success",
                timer: 2000,
                showConfirmButton: false
              }).then(() => {
                window.location.href = "factures1.php"; // ✅ redirection après succès
              });
            } else {
              Swal.fire({
                title: "Erreur d'enregistrement",
                text: response,
                icon: "error"
              });
            }
          },
          error: function (xhr, status, error) {
            console.error("Erreur AJAX :", status, error);
            Swal.fire({
              title: "Erreur serveur",
              text: "Impossible d'enregistrer la facture.",
              icon: "error"
            });
          }
        });
      });
    });

    calculerTotal();
  </script>

  <footer>© 2025 Mlab — Tous droits réservés</footer>
</body>
</html>
