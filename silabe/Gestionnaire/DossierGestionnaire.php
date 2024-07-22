<?php   
    class DossierGestionnaire {

        private $dossierConnexion;

        public function __construct() {
            $this->dossierConnexion = new DossierConnexion();
        }

        public function __destruct() {
            $this->dossierConnexion = null;
        }
		
        public function existeNom($nom, $idParent) {
            return $this->dossierConnexion->existeNom($nom, $idParent);
        }

        public function existeAutreNom($nom, $id, $idParent) {
            return $this->dossierConnexion->existeAutreNom($nom, $id, $idParent);
        }
		
        public function existeRacineNom($nom) {
            return $this->dossierConnexion->existeRacineNom($nom);
        }

        public function existeRacineAutreNom($nom, $id) {
            return $this->dossierConnexion->existeRacineAutreNom($nom, $id);
        }
        
        public function creerDossier($dossier) {
            return $this->dossierConnexion->ajouterDossier($dossier);
        }
        
        public function obtenirDossier($Id) {
            return $this->dossierConnexion->obtenirDossierParId($Id);
        }
        
        public function modifierDossier($dossier) {
            return $this->dossierConnexion->modifierDossier($dossier);
        }
        
        public function supprimerDossier($id) {
            return $this->dossierConnexion->supprimerDossier($id);
        }

        public function obtenirListeDossiers() {
            return $this->dossierConnexion->obtenirDossierListe();
        }

        public function obtenirListeDossiersRacine($acces) {
            return $this->dossierConnexion->obtenirListeDossiersRacine($acces);
        }

        public function obtenirModeAccessDossier($acces, $idDossier) {
            return $this->dossierConnexion->obtenirModeAccessDossier($acces, $idDossier);
        }

        public function obtenirListeDossiersParDossier($idDossier) {
            return $this->dossierConnexion->obtenirListeDossiersParDossier($idDossier);
        }

        public function obtenirListeDossiersParent($idDossier) {
            return $this->dossierConnexion->obtenirListeDossiersParent($idDossier);
        }

        public function rechercheDossierParNom($idDossier, $nom) {
            return $this->dossierConnexion->rechercheDossierParNom($idDossier, $nom);
        }

        public function rechercheDossierRacineParNom($nom) {
            return $this->dossierConnexion->rechercheDossierRacineParNom($nom);
        }

        public function obtenirNombreDossiersFiltre($critere) {
            return $this->dossierConnexion->obtenirNombreDossiersFiltre($critere);
        }

        public function obtenirListeDossiersFiltre($critere) {
            return $this->dossierConnexion->obtenirListeDossiersFiltre($critere);
        }
    }
?>
