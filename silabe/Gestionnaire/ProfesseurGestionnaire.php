<?php
	class ProfesseurGestionnaire {

		private $professeurConnexion;

		public function __construct() {
			$this->professeurConnexion = new ProfesseurConnexion();
		}

		public function __destruct() {
			$this->professeurConnexion = null;
		}

		public function creerProfesseur($professeur) {
			return $this->professeurConnexion->ajouterProfesseur($professeur);
		}
		
		public function obtenirProfesseur($Id) {
			return $this->professeurConnexion->obtenirProfesseurParId($Id);
		}

		public function obtenirProfesseurParNom($nom) {
            return $this->professeurConnexion->obtenirProfesseurParNom($nom);
        }

		public function modifierProfesseur($professeur) {
			return $this->professeurConnexion->modifierProfesseur($professeur);
		}

		public function obtenirListeProfesseurs() {
			return $this->professeurConnexion->obtenirProfesseurListe();
		}

        public function obtenirListeInactifProfesseurs() {
            return $this->professeurConnexion->obtenirProfesseurInactifListe();
        }

        public function obtenirNombreProfesseursFiltre($critere) {
            return $this->professeurConnexion->obtenirNombreProfesseursFiltre($critere);
        }

        public function obtenirListeProfesseursFiltre($critere) {
            return $this->professeurConnexion->obtenirListeProfesseursFiltre($critere);
        }

        public function supprimerProfesseur($idProfesseur) {
            return $this->professeurConnexion->supprimerProfesseur($idProfesseur);
        }
	}
?>
