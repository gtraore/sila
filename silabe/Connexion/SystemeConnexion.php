<?php
	class SystemeConnexion {
		
		private $ajouterValeurSystemeNumeriqueRequete;
		private $ajouterValeurSystemeTextuelleRequete;
		private $ajouterValeurSystemeCalendriereRequete;
		private $ajouterValeurSystemeBinaireRequete;
		private $ajouterSystemeReferenceRequete;
		private $obtenirValeurSystemeNumeriqueRequete;
		private $obtenirValeurSystemeTextuelleRequete;
		private $obtenirValeurSystemeCalendriereRequete;
		private $obtenirValeurSystemeBinaireRequete;
		private $obtenirSystemeReferenceRequete;
		private $modifierValeurSystemeNumeriqueRequete;
		private $modifierValeurSystemeTextuelleRequete;
		private $modifierValeurSystemeCalendriereRequete;
		private $modifierValeurSystemeBinaireRequete;
		private $modifierSystemeReferenceRequete;
		private $obtenirListeValeursSystemeRequete;
		private $supprimerValeurSystemeRequete;
		
		public function __construct() {
			$this->objetConnexion = Connexion::RetounerConnexion();
			$this->ajouterValeurSystemeNumeriqueRequete = $this->objetConnexion->prepare("INSERT Systeme (Attribut, TypeDonnee, ValeurNumerique, DateCreation) VALUES (?, 'numerique', ?, getdate())");
			$this->ajouterValeurSystemeTextuelleRequete = $this->objetConnexion->prepare("INSERT Systeme (Attribut, TypeDonnee, ValeurTextuelle, DateCreation) VALUES (?, 'textuelle', ?, getdate())");
			$this->ajouterValeurSystemeCalendriereRequete = $this->objetConnexion->prepare("INSERT Systeme (Attribut, TypeDonnee, ValeurCalendriere, DateCreation) VALUES (?, 'calendriere', CONVERT(datetime, ?, 111), getdate())");
			$this->ajouterSystemeReferenceRequete = $this->objetConnexion->prepare("INSERT Systeme (Attribut, TypeDonnee, IdReference, DateCreation) VALUES (?, 'reference', ?, getdate())");
			$this->obtenirValeurSystemeNumeriqueRequete = $this->objetConnexion->prepare("SELECT Attribut, TypeDonnee, ValeurNumerique FROM Systeme WHERE Attribut = ?");
			$this->obtenirValeurSystemeTextuelleRequete = $this->objetConnexion->prepare("SELECT Attribut, TypeDonnee, ValeurTextuelle FROM Systeme WHERE Attribut = ?");
			$this->obtenirValeurSystemeCalendriereRequete = $this->objetConnexion->prepare("SELECT Attribut, TypeDonnee, CONVERT(calendriere, ValeurCalendriere, 103) AS DateFormatee FROM Systeme WHERE Attribut = ?");
			$this->obtenirSystemeReferenceRequete = $this->objetConnexion->prepare("SELECT Attribut, TypeDonnee, IdReference FROM Systeme WHERE Attribut = ?");
			$this->modifierValeurSystemeNumeriqueRequete = $this->objetConnexion->prepare("UPDATE Systeme SET ValeurNumerique = ? WHERE Attribut = ?");
			$this->modifierValeurSystemeTextuelleRequete = $this->objetConnexion->prepare("UPDATE Systeme SET ValeurTextuelle = ? WHERE Attribut = ?");
			$this->modifierValeurSystemeCalendriereRequete = $this->objetConnexion->prepare("UPDATE Systeme SET ValeurCalendriere = CONVERT(datetime, ?, 111) WHERE Attribut = ?");
			$this->modifierSystemeReferenceRequete = $this->objetConnexion->prepare("UPDATE Systeme SET IdReference = ? WHERE Attribut = ?");
			$this->obtenirListeValeursSystemeRequete = $this->objetConnexion->prepare("SELECT * FROM Systeme");
			$this->supprimerValeurSystemeRequete = $this->objetConnexion->prepare("DELETE Systeme WHERE Attribut = ?");
		}
		
		public function __destruct() {
			$this->objetConnexion = null;
		}
		
		public function ajouterValeurSysteme($attribut, $typeDonnee, $valeurDonnee) {
			$succes = true;
			
			if($typeDonnee == 'numerique'){
				$this->ajouterValeurSystemeNumeriqueRequete->execute(array($attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'textuelle'){
				$this->ajouterValeurSystemeTextuelleRequete->execute(array($attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'calendriere'){
				$this->ajouterValeurSystemeCalendriereRequete->execute(array($attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'binaire'){
				$this->ajouterValeurSystemeBinaireRequete->execute(array($idCours,$attribut,$valeurDonnee));
			}
			else if($typeDonnee == 'reference'){
				$this->ajouterReferenceRequete->execute(array($attribut,$valeurDonnee));
			}
			
			return $succes;
		}

		public function obtenirValeurSysteme($attribut, $typeDonnee) { 
			$valeurDonnee = null;
			
			if($typeDonnee == 'numerique'){
				$this->obtenirValeurSystemeNumeriqueRequete->execute(array($attribut));
				$result = $this->obtenirValeurSystemeNumeriqueRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['ValeurNumerique'];
				}
			}
			else if($typeDonnee == 'textuelle'){
				$this->obtenirValeurSystemeTextuelleRequete->execute(array($attribut));
				$result = $this->obtenirValeurSystemeTextuelleRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['ValeurTextuelle'];
				}
			}
			else if($typeDonnee == 'calendriere'){
				$this->obtenirValeurSystemeCalendriereRequete->execute(array($attribut));
				$result = $this->obtenirValeurSystemeCalendriereRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['DateFormatee'];
				}
			}
			else if($typeDonnee == 'binaire'){
				$this->obtenirValeurSystemeBinaireRequete->execute(array($attribut));
				$result = $this->obtenirValeurSystemeBinaireRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['DateFormatee'];
				}
			}
			else if($typeDonnee == 'reference'){
				$this->obtenirSystemeReferenceRequete->execute(array($attribut));
				$result = $this->obtenirSystemeReferenceRequete->fetch(PDO::FETCH_ASSOC);
				if($result){
					$valeurDonnee = $result['IdReference'];
				}
			}
			return $valeurDonnee;
		}

		public function modifierValeurSysteme($attribut, $typeDonnee, $valeurDonnee) {
			$succes = true;
			
			if($typeDonnee == 'numerique'){
				$this->modifierValeurSystemeNumeriqueRequete->execute(array($valeurDonnee,$attribut));
			}
			else if($typeDonnee == 'textuelle'){
				$this->modifierValeurSystemeTextuelleRequete->execute(array($valeurDonnee,$attribut));
			}
			else if($typeDonnee == 'calendriere'){
				$this->modifierValeurSystemeCalendriereRequete->execute(array($valeurDonnee,$attribut));
			}
			else if($typeDonnee == 'binaire'){
				$this->modifierValeurSystemeBinaireRequete->execute(array($valeurDonnee,$attribut));
			}
			else if($typeDonnee == 'reference'){
				$this->modifierSystemeReferenceRequete->execute(array($valeurDonnee,$attribut));
			}
			
			return $succes;
		}

		public function obtenirListeValeursSysteme() { 

			$listeValeursSysteme = array();
			
			$this->obtenirListeValeursSystemeRequete->execute();
			
			while($result = $this->obtenirListeValeursSystemeRequete->fetch(PDO::FETCH_ASSOC)){
				if($result['TypeDonnee'] == 'numerique'){
					$listeValeursSysteme[$result['Attribut']] = $result['ValeurNumerique'];
				}
				else if($result['TypeDonnee'] == 'textuelle'){
					$listeValeursSysteme[$result['Attribut']] = $result['ValeurTextuelle'];
				}
				else if($result['TypeDonnee'] == 'calendriere'){
					$listeValeursSysteme[$result['Attribut']] = $result['ValeurCalendriere'];
				}
				else if($result['TypeDonnee'] == 'binaire'){
					$listeValeursSysteme[$result['Attribut']] = $result['ValeurBinaire'];
				}
				else if($result['TypeDonnee'] == 'reference'){
					$listeValeursSysteme[$result['Attribut']] = $result['IdReference'];
				}
			}
			
			return $listeValeursSysteme;
		}

		public function supprimerValeurSysteme($attribut) {
			
			$succes = true;
			
			$this->supprimerValeurSystemeRequete->execute(array($attribut));
			
			return $succes;
		}
	}
?>
