<?php	
    class SystemeGestionnaire {
		
		private $systemeConnexion;
		
		public function __construct() {
			$this->systemeConnexion = new SystemeConnexion();
		}
		
		public function __destruct() {
			$this->systemeConnexion = null;
		}
		
		public function ajouterValeurSysteme($attribut, $typeDonnee, $valeurDonnee) {
			return $this->systemeConnexion->ajouterValeurSysteme($attribut, $typeDonnee, $valeurDonnee);
		}

		public function obtenirValeurSysteme($attribut, $typeDonnee) { 
			return $this->systemeConnexion->obtenirValeurSysteme($attribut, $typeDonnee);
		}

		public function modifierValeurSysteme($attribut, $typeDonnee, $valeurDonnee) {
			if(!$this->systemeConnexion->obtenirValeurSysteme($attribut, $typeDonnee)){
				return $this->systemeConnexion->ajouterValeurSysteme($attribut, $typeDonnee, $valeurDonnee);
			}
			else{
				return $this->systemeConnexion->modifierValeurSysteme($attribut, $typeDonnee, $valeurDonnee);
			}
		}

		public function obtenirListeValeursSysteme() { 
			return $this->systemeConnexion->obtenirListeValeursSysteme();
		}

		public function supprimerValeurSysteme($attribut) {
			return $this->systemeConnexion->supprimerValeurSysteme($attribut);
		}
	}
?>
