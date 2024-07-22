<?php   
    class NiveauGestionnaire {

        private $niveauConnexion;

        public function __construct() {
            $this->niveauConnexion = new NiveauConnexion();
        }

        public function __destruct() {
            $this->niveauConnexion = null;
        }

        public function existeNom($nom) {
            return $this->niveauConnexion->existeNom($nom);
        }

        public function existeAutreNom($nom, $id) {
            return $this->niveauConnexion->existeAutreNom($nom, $id);
        }
        
        public function creerNiveau($niveau) {
            return $this->niveauConnexion->ajouterNiveau($niveau);
        }
        
        public function obtenirNiveau($Id) {
            return $this->niveauConnexion->obtenirNiveauParId($Id);
        }

        public function obtenirNiveauParNom($nom) {
            return $this->niveauConnexion->obtenirNiveauParNom($nom);
        }
        
        public function modifierNiveau($niveau) {
            return $this->niveauConnexion->modifierNiveau($niveau);
        }

        public function obtenirListeNiveaux() {
            return $this->niveauConnexion->obtenirNiveauListe();
        }

        public function obtenirListeInactifNiveaux() {
            return $this->niveauConnexion->obtenirNiveauInactifListe();
        }

        public function obtenirListeNiveauxParSection($idSection) {
            return $this->niveauConnexion->obtenirListeNiveauxParSection($idSection);
        }

        public function obtenirNombreNiveauxFiltre($critere) {
            return $this->niveauConnexion->obtenirNombreNiveauxFiltre($critere);
        }

        public function obtenirListeNiveauxFiltre($critere) {
            return $this->niveauConnexion->obtenirListeNiveauxFiltre($critere);
        }
    }
?>
