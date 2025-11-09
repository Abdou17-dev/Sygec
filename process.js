$(function () {

    // creer une facture
    $('#create').on('click', function (e) {
        console.log("Bouton 'Ajouter' cliqué"); // Vérifiez si ce message s'affiche
        e.preventDefault(); // Empêche le comportement par défaut du bouton
        let formOrder = $('#formOrder'); // Assurez-vous que l'ID du formulaire est correct

        if (formOrder[0].checkValidity()) { // Vérifie si le formulaire est valide
            console.log("Formulaire valide");
            console.log("Données envoyées :", formOrder.serialize() + '&action=create');
            $.ajax({
                url: 'process.php',
                type: 'post',
                data: formOrder.serialize() + '&action=create', // Ajoute l'action "create"
                success: function (response) {
                    console.log("Réponse AJAX :", response); // Log de la réponse pour déboguer
                    if (response.trim().toLowerCase().includes('perfect')) {
                        Swal.fire({
                            title: "Commande créée avec succès !",
                            icon: "success"
                        });
                        formOrder[0].reset(); // Réinitialise le formulaire
                        $('#createModal').modal('hide'); // Ferme la modal
                        getBills() // Recharge les factures
                    } else {
                        console.error("Erreur détectée :", response); // Log uniquement pour déboguer
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Erreur AJAX :", status, error);
                    Swal.fire({
                        title: "Erreur",
                        text: "Une erreur est survenue lors de la création de la facture.",
                        icon: "error"
                    });
                }
            });
        } else {
            console.log("Formulaire invalide");
            Swal.fire({
                title: "Formulaire invalide",
                text: "Veuillez remplir tous les champs requis.",
                icon: "warning"
            });
        }
    });

    // recuperer les factures
    getBills(); // Appel initial pour charger les factures
    function getBills(){
        $.ajax({
            url: 'process.php',
            type: 'post',
            data: { action: 'fetch' },
            success: function (response) {
                $('#orderTable').html(response); // Met à jour le tableau avec les données reçues
                $('table').DataTable({
                    order : [[0, 'desc']], // Tri par défaut sur la première colonne (ID)
                }); 

            },
            error: function (xhr, status, error) {
                console.error("Erreur AJAX :", status, error);
                alert('Une erreur est survenue lors de la récupération des factures.');
            }
        });
    }    

    //recuperation des anciens infos sur le formulaire pour les modifiers  
    $('body').on('click', '.editBtn', function (e) {
        e.preventDefault();
        // const workingId = $(this).data('id'); // Récupère l'ID de la facture
        // console.log("ID récupéré :", workingId); // Vérifiez que l'ID est bien récupéré

        $.ajax({
            url: 'process.php',
            type: 'post',
            data: { workingId: this.dataset.id }, // Utilise l'ID de la facture pour récupérer les informations
            success: function (response) {
                console.log("Réponse AJAX :", response); // Vérifiez la réponse dans la console
                let billInfo = JSON.parse(response); // Parse la réponse JSON
                $('#bill_id').val(billInfo.id); // Met à jour la valeur de l'input caché
                $('#custumerUpdate').val(billInfo.custumer);
                $('#cashierUpdate').val(billInfo.cashier);
                $('#amountUpdate').val(billInfo.amount);
                $('#receivedUpdate').val(billInfo.received);
                $('#stateUpdate').val(billInfo.state);
            },
            error: function (xhr, status, error) {
                console.error("Erreur AJAX :", status, error);
                alert('Une erreur est survenue lors de la récupération des informations de la facture.');
            }
        });
    });

    // modifier une facture
    $('#update').on('click', function (e) {
        console.log("Bouton 'Mise à jour' cliqué"); // Vérifiez si ce message s'affiche
        e.preventDefault(); // Empêche le comportement par défaut du bouton
        let updateFormOrder = $('#updateFormOrder'); // Assurez-vous que l'ID du formulaire est correct
    
        if (updateFormOrder[0].checkValidity()) { // Vérifie si le formulaire est valide
            console.log("Formulaire valide");
            console.log("ID de la facture :", $('#bill_id').val());
            console.log("Données envoyées :", updateFormOrder.serialize() + '&action=update');
            $.ajax({
                url: 'process.php',
                type: 'post',
                data: updateFormOrder.serialize() + '&action=update', // Ajoute l'action "update"
                success: function (response) {
                    console.log("Réponse AJAX :", response); // Log de la réponse pour déboguer
                    if (response.trim().toLowerCase().includes('perfect')) {
                        Swal.fire({
                            title: "Facture modifiée Avec succès !",
                            icon: "success"
                        });
                        updateFormOrder[0].reset(); // Réinitialise le formulaire
                        $('#updateModal').modal('hide'); // Ferme la modal
                        getBills(); // Recharge les factures
                    } else {
                        Swal.fire({
                            title: "Erreur",
                            text: response,
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Erreur AJAX :", status, error);
                    Swal.fire({
                        title: "Erreur",
                        text: "Une erreur est survenue lors de la modification de la facture.",
                        icon: "error"
                    });
                }
            });
        } else {
            console.log("Formulaire invalide");
            Swal.fire({
                title: "Formulaire invalide",
                text: "Veuillez remplir tous les champs requis.",
                icon: "warning"
            });
        }
    });

    // information de la facture
    $('body').on('click', '.infoBtn', function (e) {
        e.preventDefault();
        // const workingId = $(this).data('id'); // Récupère l'ID de la facture
        // console.log("ID récupéré :", workingId); // Vérifiez que l'ID est bien récupéré

        $.ajax({
            url: 'process.php',
            type: 'post',
            data: { informationId: this.dataset.id }, // Utilise l'ID de la facture pour récupérer les informations
            success: function (response) {
                console.log(response); // Vérifiez la réponse dans la console  
                let informations = JSON.parse(response);
                Swal.fire({
                    title: `<strong>Information de la commande N° ${informations.id}</strong>`,
                    icon: "info",
                    html: `
                        <p>Client :<strong> ${informations.custumer}</strong></p>
                        <p>Montant :<strong> ${informations.amount} Fcfa</strong></p>
                        <p>Reçu : <strong> ${informations.received} Fcfa </strong></p>
                        <p>État de la commande :<strong> ${informations.state}</strong></p>
                        <p>Etablie par :<strong>${informations.cashier}</strong> </p>
                        
                    `,
                    showCloseButton: true,
                    focusConfirm: false,
                    confirmButtonText: `
                      <i class="fa fa-thumbs-up"></i> Super!!
                    `,
                    confirmButtonAriaLabel: "Thumbs up, great!",
                  });
            },
            error: function (xhr, status, error) {
                console.error("Erreur AJAX :", status, error);
                alert('Une erreur est survenue lors de la récupération des informations de la facture.');
            }
        });
    });

    // supprimer une facture
    $('body').on('click','.deleteBtn', function(e){
        e.preventDefault();
        let deleteId = this.dataset.id; // Récupère l'ID de la facture à supprimer

        Swal.fire({
            title: 'Êtes-vous sûr de vouloir supprimer la facture ' + this.dataset.id + '?',
            text: " Attention, Cette action est irréversible !!!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimez-la !'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'process.php',
                    type: 'post',
                    data: { deleteId: deleteId }, // Envoie l'ID de la facture à supprimer
                    success: function (response) {
                        console.log("Réponse AJAX :", response); // Log de la réponse
                        if (response == 1) {
                            Swal.fire(
                                'Supprimée !',
                                'La facture a été supprimée avec succès.',
                                'success'
                            );
                            getBills(); // Recharge les factures après suppression
                        } else {
                            Swal.fire({
                                title: "Erreur",
                                text: response,
                                icon: "error"
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Erreur AJAX :", status, error);
                        Swal.fire({
                            title: "Erreur",
                            text: "Une erreur est survenue lors de la suppression de la facture.",
                            icon: "error"
                        });
                    }
                });
            }
        });

    });

    // telechargement de la facture en pdf
    $('body').on('click', '.downloadBtn', function (e) {
        e.preventDefault(); // Empêche le comportement par défaut du lien
        const billId = $(this).data('id'); // Récupère l'ID de la facture
        console.log("Téléchargement de la facture ID :", billId);
    
        // Redirige vers l'URL de téléchargement
        window.location.href = `process.php?action=download&id=${billId}`;
    });

    //partie du sidebar
    $(document).ready(function () {
    $('#menu-toggle').click(function () {
        $('#sidebar-wrapper').toggleClass('toggled');
    });
    });
    
});    