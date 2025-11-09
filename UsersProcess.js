$(function () {

    // creer une facture
    $('#createUser').on('click', function (e) {
        console.log("Bouton 'Ajouter' cliqué"); // Vérifiez si ce message s'affiche
        e.preventDefault(); // Empêche le comportement par défaut du bouton
        let formUser = $('#formUser'); // Assurez-vous que l'ID du formulaire est correct

        if (formUser[0].checkValidity()) { // Vérifie si le formulaire est valide
            console.log("Formulaire valide");
            console.log("Données envoyées :", formUser.serialize() + '&action=createUser');
            $.ajax({
                url: 'processUsers.php',
                type: 'post',
                data: formUser.serialize() + '&action=createUser', // Ajoute l'action "createUser"
                success: function (response) {
                    console.log("Réponse AJAX :", response); // Log de la réponse pour déboguer
                    if (response.trim().toLowerCase().includes('perfect')) {
                        Swal.fire({
                            title: "Utilisateur crée avec succès !",
                            icon: "success"
                        });
                        formUser[0].reset(); // Réinitialise le formulaire
                        $('#createModal').modal('hide'); // Ferme la modal
                        getUsers() // Recharge les users
                    } else {
                        console.error("Erreur détectée :", response); // Log uniquement pour déboguer
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Erreur AJAX :", status, error);
                    Swal.fire({
                        title: "Erreur",
                        text: "Une erreur est survenue lors de la création de l'utilisateur.",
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
    getUsers(); // Appel initial pour charger les factures
    function getUsers(){
        $.ajax({
            url: 'processUsers.php',
            type: 'post',
            data: { action: 'fetch' },
            success: function (response) {
                $('#UserTable').html(response); // Met à jour le tableau avec les données reçues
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
    $('body').on('click', '.editBtnU', function (e) {
        e.preventDefault();
        // const workingId = $(this).data('id'); // Récupère l'ID de la facture
        // console.log("ID récupéré :", workingId); // Vérifiez que l'ID est bien récupéré

        $.ajax({
            url: 'processUsers.php',
            type: 'post',
            data: { workingId: this.dataset.id }, // Utilise l'ID de la facture pour récupérer les informations
            success: function (response) {
                console.log("Réponse AJAX :", response); // Vérifiez la réponse dans la console
                let UserInfo = JSON.parse(response); // Parse la réponse JSON
                $('#user_id').val(UserInfo.id); // Met à jour la valeur de l'input caché
                $('#Updateusername').val(UserInfo.username);
                $('#Updatepassword').val(UserInfo.password);
                $('#Updaterole').val(UserInfo.role);
            },
            error: function (xhr, status, error) {
                console.error("Erreur AJAX :", status, error);
                alert('Une erreur est survenue lors de la récupération des informations de la facture.');
            }
        });
    });

    // modifier une facture
    $('#updateUser').on('click', function (e) {
        console.log("Bouton 'Mise à jour' cliqué"); // Vérifiez si ce message s'affiche
        e.preventDefault(); // Empêche le comportement par défaut du bouton
        let updateFormUser = $('#updateFormUser'); // Assurez-vous que l'ID du formulaire est correct
    
        if (updateFormUser[0].checkValidity()) { // Vérifie si le formulaire est valide
            console.log("Formulaire valide");
            console.log("ID de la facture :", $('#user_id').val());
            console.log("Données envoyées :", updateFormUser.serialize() + '&action=updateUser');
            $.ajax({
                url: 'processUsers.php',
                type: 'post',
                data: updateFormUser.serialize() + '&action=updateUser', // Ajoute l'action "update"
                success: function (response) {
                    console.log("Réponse AJAX :", response); // Log de la réponse pour déboguer
                    if (response.trim().toLowerCase().includes('perfect')) {
                        Swal.fire({
                            title: "Utilisateur modifié Avec succès !",
                            icon: "success"
                        });
                        updateFormUser[0].reset(); // Réinitialise le formulaire
                        $('#updateModal').modal('hide'); // Ferme la modal
                        getUsers(); // Recharge les factures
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
    $('body').on('click', '.infoBtnU', function (e) {
        e.preventDefault();
        // const workingId = $(this).data('id'); // Récupère l'ID de la facture
        // console.log("ID récupéré :", workingId); // Vérifiez que l'ID est bien récupéré

        $.ajax({
            url: 'processUsers.php',
            type: 'post',
            data: { informationId: this.dataset.id }, // Utilise l'ID de la facture pour récupérer les informations
            success: function (response) {
                console.log(response); // Vérifiez la réponse dans la console  
                let informations = JSON.parse(response);
                Swal.fire({
                    title: `<strong>Information de l'utilisateur N° ${informations.id}</strong>`,
                    icon: "info",
                    html: `
                        <p>Nom :<strong> ${informations.username}</strong></p>
                        <p>Mot de passe :<strong> ${informations.password} </strong></p>
                        <p>Role : <strong> ${informations.role} </strong></p>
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
    $('body').on('click','.deleteBtnU', function(e){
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
                    url: 'processUsers.php',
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
                            getUsers(); // Recharge les factures après suppression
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

    //partie du sidebar
    $(document).ready(function () {
    $('#menu-toggle').click(function () {
        $('#sidebar-wrapper').toggleClass('toggled');
    });
    });
    
});  