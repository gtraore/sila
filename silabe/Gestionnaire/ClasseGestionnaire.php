<?php   
    class ClasseGestionnaire {

        private $classeConnexion;

        public function __construct() {
            $this->classeConnexion = new ClasseConnexion();
        }

        public function __destruct() {
            $this->classeConnexion = null;
        }

        public function existeNom($nom, $idAnneeScolaire, $idNiveau) {
            return $this->classeConnexion->existeNom($nom, $idAnneeScolaire, $idNiveau);
        }

        public function existeAutreNom($nom, $idAnneeScolaire, $idNiveau, $id) {
            return $this->classeConnexion->existeAutreNom($nom, $idAnneeScolaire, $idNiveau, $id);
        }
        
        public function creerClasse($classe) {
            return $this->classeConnexion->ajouterClasse($classe);
        }
        
        public function obtenirClasse($Id) {
            return $this->classeConnexion->obtenirClasseParId($Id);
        }

        public function obtenirClasseParNom($nom, $idAnnee) {
            return $this->classeConnexion->obtenirClasseParNom($nom, $idAnnee);
        }
        
        public function modifierClasse($classe) {
            return $this->classeConnexion->modifierClasse($classe);
        }

        public function obtenirListeClasses() {
            return $this->classeConnexion->obtenirClasseListe();
        }

        public function obtenirListeClassesParSection($idSection) {
            return $this->classeConnexion->obtenirListeClassesParSection($idSection);
        }

        public function obtenirListeClassesParNiveau($idNiveau) {
            return $this->classeConnexion->obtenirListeClassesParNiveau($idNiveau);
        }

        public function obtenirListeInactifClasses() {
            return $this->classeConnexion->obtenirClasseInactifListe();
        }

        public function obtenirListeClassesPourSelection($idAnneeScolaire) {
            return $this->classeConnexion->obtenirListeClassesPourSelection($idAnneeScolaire);
        }

        public function obtenirNombreClassesFiltre($critere) {
            return $this->classeConnexion->obtenirNombreClassesFiltre($critere);
        }

        public function obtenirListeClassesFiltre($critere) {
            return $this->classeConnexion->obtenirListeClassesFiltre($critere);
        }

        public function initialiserAnneeScolaire($idAnneeScolaire) {
            return $this->classeConnexion->initialiserAnneeScolaire($idAnneeScolaire);
        }
    }
?>
