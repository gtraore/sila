<?php   
    class ParentGestionnaire {

        private $parentConnexion;

        public function __construct() {
            $this->parentConnexion = new ParentConnexion();
        }

        public function __destruct() {
            $this->parentConnexion = null;
        }

        public function creerParent($parent) {
            return $this->parentConnexion->ajouterParent($parent);
        }
        
        public function obtenirParent($Id) {
            return $this->parentConnexion->obtenirParentParId($Id);
        }
        
        public function obtenirParentParInfos($NomParent, $PrenomsParent, $TelParent) {
            return $this->parentConnexion->obtenirParentParInfos($NomParent, $PrenomsParent, $TelParent);
        }

        public function modifierParent($parent) {
            return $this->parentConnexion->modifierParent($parent);
        }
        
        public function obtenirListeParents() {
            return $this->parentConnexion->obtenirParentListe();
        }

        public function obtenirListeParentsPourEleve($idEleve) {
            return $this->parentConnexion->obtenirParentListePourEleve($idEleve);
        }

        public function obtenirListeInactifParents() {
            return $this->parentConnexion->obtenirParentInactifListe();
        }

        public function ajouterRelationParent($relationParentEleve) {
            return $this->parentConnexion->ajouterRelationParent($relationParentEleve);
        }

        public function obtenirRelationParentParType($idParent, $type) {
            return $this->parentConnexion->obtenirRelationParentParType($idParent, $type);
        }

        public function obtenirListeRelationParent($idParent) {
            return $this->parentConnexion->obtenirListeRelationParent($idParent);
        }

        public function supprimerRelationParent($idParent) {
            return $this->parentConnexion->supprimerRelationParent($idParent);
        }

        public function obtenirNombreParentsFiltre($critere) {
            return $this->parentConnexion->obtenirNombreParentsFiltre($critere);
        }

        public function obtenirListeParentsFiltre($critere) {
            return $this->parentConnexion->obtenirListeParentsFiltre($critere);
        }

        public function supprimerParent($idParent) {
            return $this->parentConnexion->supprimerParent($idParent);
        }
    }
?>
