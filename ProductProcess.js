$(function () {
    //partie du sidebar
    $(document).ready(function () {
        $('#menu-toggle').click(function () {
            $('#sidebar-wrapper').toggleClass('toggled');
        });
    });

    //.....Partie des produits...//

    //creer un produit
    $('#createProduct').on('click', function (e) {
        e.preventDefault(); // Empêche le rechargement de la page
        let formProduct = $('#formProduct'); // Récupère le formulaire

        if (formProduct[0].checkValidity()) { // Vérifie si le formulaire est valide
            let formData = new FormData(formProduct[0]); // Crée un objet FormData
            formData.append('action', 'createProduct'); // Ajoute l'action

            $.ajax({
                url: 'ProductProcess.php',
                type: 'POST',
                data: formData,
                processData: false, // Ne pas traiter les données (FormData gère ça)
                contentType: false, // Ne pas définir le type de contenu (FormData le fait automatiquement)
                success: function (response) {
                console.log("Réponse AJAX :", response);
                    if (response.trim().toLowerCase().includes('perfect')) {
                            Swal.fire({
                                title: "Produit ajouté avec succès !",
                                icon: "success"
                            });
                            formProduct[0].reset();
                            $('#createModalProduct').modal('hide');
                            getProducts();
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
                            text: "Une erreur est survenue lors de la création du produit.",
                            icon: "error"
                        });
                    }
            });

        } else {
                Swal.fire({
                    title: "Formulaire invalide",
                    text: "Veuillez remplir tous les champs requis.",
                    icon: "warning"
                });
        }
    });

    // recuperer les produits
    getProducts(); // Appel initial pour charger les produits
    function getProducts(){
        $.ajax({
            url: 'ProductProcess.php',
            type: 'POST',
            data: { action: 'fetchProducts' },
            success: function (response) {
                $('#productTable').html(response); // Met à jour le tableau avec les données reçues
                $('table').DataTable({
                    order : [[0, 'desc']], // Tri par défaut sur la première colonne (ID)
                });
            },
            error: function (xhr, status, error) {
                console.error("Erreur AJAX :", status, error); // log des erreurs AJAX
                console.log("Réponse du serveur :", xhr.responseText); // Log de la réponse du serveur
                Swal.fire({
                    title: "Erreur",
                    text: "Une erreur est survenue lors de la récupération des produits.",
                    icon: "error"
                });
            }
        });
    }
    

    //recuperation des anciens infos sur le formulaire pour les modifiers 
    $('body').on('click', '.editBtnProduct', function (e) {
        e.preventDefault();
        document.querySelector('#productsTable').focus(); 
        // const workingId = $(this).data('id'); // Récupère l'ID de la facture
        // console.log("ID récupéré :", workingId); // Vérifiez que l'ID est bien récupéré

        $.ajax({
            url: 'ProductProcess.php',
            type: 'post',
            data: { workId: this.dataset.id }, // Utilise l'ID de la facture pour récupérer les informations
            success: function (response) {
                console.log("Réponse AJAX :", response); // Vérifiez la réponse dans la console
                let ProductInfo = JSON.parse(response); // Parse la réponse JSON
                $('#product_id').val(ProductInfo.id); // Met à jour la valeur de l'input caché
                $('#imageUpdate').val(ProductInfo.image);
                $('#nameUpdate').val(ProductInfo.name);
                $('#priceUpdate').val(ProductInfo.price);
                $('#quantityUpdate').val(ProductInfo.quantity);
                $('#categoryUpdate').val(ProductInfo.category);
            },
            error: function (xhr, status, error) {
                console.error("Erreur AJAX :", status, error);
                alert('Une erreur est survenue lors de la récupération des informations de la facture.');
            }
        });
    });

    // .....Debut de la Partie de modification du produit... /

    // Quand on clique sur "Modifier", remplir la modal
    $(document).on('click', '.editBtnProduct', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const price = $(this).data('price');
        const quantity = $(this).data('quantity');
        const category = $(this).data('category');
        const image = $(this).data('image');

        console.log("Remplissage du formulaire :", {id, name, price, quantity, category, image});

        $('#product_id').val(id);
        $('#productNameUpdate').val(name);
        $('#productPriceUpdate').val(price);
        $('#quantityUpdate').val(quantity);
        $('#categoryUpdate').val(category);
        $('#currentImageName').text("Image actuelle : " + image);
    });

    // Soumission du formulaire de mise à jour
    $('#updateProduct').on('click', function (e) {
        e.preventDefault();

        const form = $('#updateFormProduct')[0];
        const formData = new FormData(form);
        formData.append('action', 'updateProduct');

        if (form.checkValidity()) {
            $.ajax({
                url: 'ProductProcess.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    console.log("Réponse AJAX :", response);
                    if (response.trim().toLowerCase().includes('perfect')) {
                        Swal.fire({
                            title: "Produit mis à jour avec succès !",
                            icon: "success"
                        });
                        form.reset();
                        $('#updateModalProduct').modal('hide');
                        getProducts(); // recharge le tableau
                    } else {
                        Swal.fire({
                            title: "Erreur",
                            text: response,
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        title: "Erreur",
                        text: "Une erreur est survenue lors de la mise à jour.",
                        icon: "error"
                    });
                }
            });
        } else {
            Swal.fire({
                title: "Formulaire invalide",
                text: "Veuillez remplir tous les champs requis.",
                icon: "warning"
            });
        }
    });

    // .....Fin de la Partie de modification du produit... /


    // information détaillée du produit
    $('body').on('click', '.infoBtnProduct', function (e) {
        e.preventDefault();
        const productId = $(this).data('id');
        console.log("Information du produit ID :", productId);
    });

    //information detaillées du produit 2
    $('body').on('click', '.infoBtnProduct', function (e) {
        e.preventDefault();
        // const workingId = $(this).data('id'); // Récupère l'ID de la facture
        // console.log("ID récupéré :", workingId); // Vérifiez que l'ID est bien récupéré

        $.ajax({
            url: 'ProductProcess.php',
            type: 'POST',
            data: { choiceId: this.dataset.id }, // Utilise l'ID de la facture pour récupérer les informations
            success: function (response) {
                console.log(response); // Vérifiez la réponse dans la console  
                let informations = JSON.parse(response);
                Swal.fire({
                    title: `<strong>Information du produit N° ${informations.id}</strong>`,
                    icon: "info",
                    html: `
                        <p>image :<strong> ${informations.image}</strong></p>
                        <p>nom :<strong> ${informations.name}</strong></p>
                        <p>prix : <strong> ${informations.price} Fcfa </strong></p>
                        <p>quantité :<strong> ${informations.quantity}</strong></p>
                        <p>categorie :<strong> ${informations.category}</strong> </p>
                        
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

    // supprimer un produit
    $('body').on('click','.deleteBtnProduct', function(e){
        e.preventDefault();
        let deleteProductId = this.dataset.id; // Récupère l'ID de la facture à supprimer

        Swal.fire({
            title: 'Êtes-vous sûr de vouloir supprimer le produit ' + this.dataset.id + '?',
            text: " Attention, Cette action est irréversible !!!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimez-la !'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ProductProcess.php',
                    type: 'post',
                    data: { deleteProductId: deleteProductId }, // Envoie l'ID de la facture à supprimer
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
});  