<?php
    class RelationParentEleve {
		
        private $IdParent;
        private $IdEleve;
        private $Type;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }

        public function obtenirIdParent() {
            return $this->IdParent;
        }
        public function obtenirIdEleve() {
            return $this->IdEleve;
        }
        public function obtenirType() {
            return $this->Type;
        }
        public function modifierIdParent($IdParent) {
            $this->IdParent = $IdParent;
            return $this;
        }
        public function modifierIdEleve($IdEleve) {
            $this->IdEleve = $IdEleve;
            return $this;
        }
        public function modifierType($Type) {
            $this->Type = $Type;
            return $this;
		}
    }
?>
