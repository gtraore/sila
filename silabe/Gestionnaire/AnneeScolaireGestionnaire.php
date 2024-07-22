<?php   
    class AnneeScolaireGestionnaire {

        private $anneeScolaireConnexion;

        public function __construct() {
            $this->anneeScolaireConnexion = new AnneeScolaireConnexion();
        }

        public function __destruct() {
            $this->anneeScolaireConnexion = null;
        }

        public function existeNom($nom) {
            return $this->anneeScolaireConnexion->existeNom($nom);
        }

        public function existeStatut($statut) {
            return $this->anneeScolaireConnexion->existeStatut($statut);
        }

        public function existeNouvelle() {
            return $this->anneeScolaireConnexion->existeNouvelle();
        }

        public function existeAutreNom($nom, $id) {
            return $this->anneeScolaireConnexion->existeAutreNom($nom, $id);
        }
        
        public function creerAnneeScolaire($anneeScolaire) {
            return $this->anneeScolaireConnexion->ajouterAnneeScolaire($anneeScolaire);
        }
        
        public function obtenirAnneeScolaire($Id) {
            return $this->anneeScolaireConnexion->obtenirAnneeScolaireParId($Id);
        }

        public function obtenirAnneeScolaireParNom($nom) {
            return $this->anneeScolaireConnexion->obtenirAnneeScolaireParNom($nom);
        }

        public function obtenirAnneeScolaireParStatut($statut) {
            return $this->anneeScolaireConnexion->obtenirAnneeScolaireParStatut($statut);
        }
        
        public function modifierAnneeScolaire($anneeScolaire) {
            return $this->anneeScolaireConnexion->modifierAnneeScolaire($anneeScolaire);
        }
        
        public function fermerAncienneAnneeScolaire() { 
            $this->anneeScolaireConnexion->fermerAncienneAnneeScolaire();
        }
        
        public function demarrerNouvelleAnneeScolaire() { 
            $this->anneeScolaireConnexion->demarrerNouvelleAnneeScolaire();
        }

        public function obtenirListeAnneeScolaires() {
            return $this->anneeScolaireConnexion->obtenirAnneeScolaireListe();
        }

        public function obtenirListeAnneeScolairesPourSelection() {
            return $this->anneeScolaireConnexion->obtenirAnneeScolaireListePourSelection();
        }

        public function obtenirNombreAnneesScolaireFiltre($critere) {
            return $this->anneeScolaireConnexion->obtenirNombreAnneesScolaireFiltre($critere);
        }

        public function obtenirListeAnneesScolaireFiltre($critere) {
            return $this->anneeScolaireConnexion->obtenirListeAnneesScolaireFiltre($critere);
        }
    }
?>
