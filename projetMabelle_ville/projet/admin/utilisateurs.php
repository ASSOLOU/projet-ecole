<?php require_once "include/head.php"; 
require_once "../database/database.php";
session_start(); // Démarrer la session

// Vérification et récupération du message d'erreur
$messageError = isset($_SESSION['messageError']) ? $_SESSION['messageError'] : null;

// Supprimer le message de la session après l'avoir affiché
unset($_SESSION['messageError']);
?>


<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php require_once "include/sidebar.php"; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require_once "include/topbar.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Gestion des utilisateurs</h1>

<?php if(isset($messageError)) echo "<center style = 'color:red;'>$messageError</center><br><br>";
?>
    
        <!-- DataTales articles -->
        <div class="row justify-content-center text-gray-900">
         <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Utilisateur</h6>
                </div>
                <div class="card-body text-gray-900">
                    <div class="table-responsive">
                        <table class="table table-bordered text-gray-900" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    
                                    <th>Prenom</th>
                                    <th>Email</th>
                                    <th>Type de demande</th>
                                    <th>Commentaire</th>
                                    <th>Supprimer</th>
                                    

                                </tr>
                            </thead>
                                  
                                    <tbody>
                                        <?php
                                        


                                        $requeteClient = "SELECT * FROM kpalime_contact.contact ORDER BY id_contact ASC";
                                        $resultAClient = $bdd->query($requeteClient);
                                    
                                        if (!$resultAClient) {
                                            $messageAClient = "Erreur lors de la récupération des utilisateurs";
                                        } else {
                                            while ($lignesAClient = $resultAClient->fetch(PDO::FETCH_ASSOC)) {
                                                $nom = $lignesAClient['nom'];
                                                $prenom = $lignesAClient['prenom'];
                                                $email = $lignesAClient['email'];
                                                $type_demande = $lignesAClient['type_demande'];
                                                $commentaire = $lignesAClient['commentaire'];
                                    
                                    
                                                $id = $lignesAClient['id_contact'];
                                    
                                                echo " <tr  class='text-gray-900'>
                                                <td>$nom</td> 
                                                <td>$prenom</td> 
                                                <td>$email</td> 
                                                 <td>$type_demande</td>
                                                  <td>$commentaire</td> 
                                                
                                               
                                    
                                                <td><a href='supprimer_user.php?supprimer=$id' class='btn btn-danger'>Supprimer</a></td>
                                               
                                                </tr>
                                                ";
                                            }
                                        }
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    <?php require_once "include/footer.php"; ?>
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<?php require_once "include/mode_deconnexion.php"; ?>
<!-- Bootstrap core JavaScript-->
<?php require_once "include/jsFile.php"; ?>

</body>

</html>