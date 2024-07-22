<?php
    class RevisionFichier {

        private $Id;
        private $IdFichier;
        private $NumeroRevision;
        private $Lien;
        private $DateCreation;

        public static function create() {
            $instance = new self();
            return $instance;
        }

        public function __construct() {

        }

		public function obtenirId() {
			return $this->Id;
		}
		public function obtenirIdFichier() {
			return $this->IdFichier;
		}
		public function obtenirNumeroRevision() {
			return $this->NumeroRevision;
		}
		public function obtenirLien() {
			return $this->Lien;
		}
		public function obtenirDateCreation() {
			return $this->DateCreation;
		}
		
		public function modifierId($Id) {
            $this->Id = $Id;
            return $this;
		}
		public function modifierIdFichier($IdFichier) {
			$this->IdFichier = $IdFichier;
            return $this;
		}
		public function modifierNumeroRevision($NumeroRevision) {
			$this->NumeroRevision = $NumeroRevision;
            return $this;
		}
		public function modifierLien($Lien) {
			$this->Lien = $Lien;
            return $this;
		}
		public function modifierDateCreation($DateCreation) {
			$this->DateCreation = $DateCreation;
            return $this;
		}
    }
?>
