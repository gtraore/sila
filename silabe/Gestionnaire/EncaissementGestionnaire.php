<?php
	class EncaissementGestionnaire {

		private $encaissementConnexion;

		public function __construct() {
			$this->encaissementConnexion = new EncaissementConnexion();
		}

		public function __destruct() {
			$this->encaissementConnexion = null;
		}
		
		public function obtenirEncaissement($Id) {
			return $this->encaissementConnexion->obtenirEncaissementParId($Id);
		}

		public function modifierEncaissement($encaissement) {
			return $this->encaissementConnexion->modifierEncaissement($encaissement);
		}

		public function obtenirListeEncaissements() {
			return $this->encaissementConnexion->obtenirEncaissementListe();
		}

        public function obtenirNombreEncaissementsFiltre($critere) {
            return $this->encaissementConnexion->obtenirNombreEncaissementsFiltre($critere);
        }

        public function obtenirListeEncaissementsFiltre($critere) {
            return $this->encaissementConnexion->obtenirListeEncaissementsFiltre($critere);
        }
	}
?>
