<?php   
    class SectionGestionnaire {

        private $sectionConnexion;

        public function __construct() {
            $this->sectionConnexion = new SectionConnexion();
        }

        public function __destruct() {
            $this->sectionConnexion = null;
        }

        public function existeNom($nom) {
            return $this->sectionConnexion->existeNom($nom);
        }

        public function existeAutreNom($nom, $id) {
            return $this->sectionConnexion->existeAutreNom($nom, $id);
        }
        
        public function creerSection($section) {
            return $this->sectionConnexion->ajouterSection($section);
        }
        
        public function obtenirSection($Id) {
            return $this->sectionConnexion->obtenirSectionParId($Id);
        }

        public function obtenirSectionParNom($nom) {
            return $this->sectionConnexion->obtenirSectionParNom($nom);
        }
        
        public function modifierSection($section) {
            return $this->sectionConnexion->modifierSection($section);
        }

        public function obtenirListeSections() {
            return $this->sectionConnexion->obtenirSectionListe();
        }

        public function obtenirListeInactifSections() {
            return $this->sectionConnexion->obtenirSectionInactifListe();
        }

        public function obtenirNombreSectionsFiltre($critere) {
            return $this->sectionConnexion->obtenirNombreSectionsFiltre($critere);
        }

        public function obtenirListeSectionsFiltre($critere) {
            return $this->sectionConnexion->obtenirListeSectionsFiltre($critere);
        }
    }
?>
