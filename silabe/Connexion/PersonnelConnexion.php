<?php
	class PersonnelConnexion {
		
		private $objetConnexion;
		private $insererPersonnelRequete;
		private $obtenirPersonnelParIdRequete;
		private $obtenirPersonnelParIdUtilisateurRequete;
		private $obtenirPersonnelParIdentifiantRequete;
		private $obtenirPersonnelListeRequete;
		private $existeIdentifiantRequete;
		private $existeAutreIdentifiantRequete;
		private $modifierPersonnelRequete;
		private $supprimerPersonnelRequete;
		
		public function __construct() {
			$this->objetConnexion = Connexion::RetounerConnexion();
			$this->insererPersonnelRequete = $this->objetConnexion->prepare("INSERT Personnel (IdUtilisateur, Identifiant, Acces) OUTPUT inserted.Id VALUES (?, ?, ?)");
			$this->obtenirPersonnelParIdRequete = $this->objetConnexion->prepare("SELECT * FROM Personnel WHERE Id = ?");
            $this->obtenirPersonnelParIdUtilisateurRequete = $this->objetConnexion->prepare("SELECT * FROM Personnel WHERE IdUtilisateur = ?");
            $this->obtenirPersonnelParIdentifiantRequete = $this->objetConnexion->prepare("SELECT * FROM Personnel WHERE Identifiant = ?");
            $this->obtenirPersonnelListeRequete = $this->objetConnexion->prepare("SELECT * FROM Personnel");
			$this->existeIdentifiantRequete = $this->objetConnexion->prepare("SELECT * FROM Personnel WHERE Identifiant = ?");
			$this->existeAutreIdentifiantRequete = $this->objetConnexion->prepare("SELECT * FROM Personnel WHERE Identifiant = ? AND Id <> ?");
			$this->modifierPersonnelRequete = $this->objetConnexion->prepare("UPDATE Personnel SET Identifiant = ?, Acces = ? WHERE Id = ?");
			$this->supprimerPersonnelRequete = $this->objetConnexion->prepare("DELETE Personnel WHERE Id = ?");
		}
		
		public function __destruct() {
			$this->objetConnexion = null;
		}
		
		public function ajouterPersonnel($personnel) {
			
			$this->insererPersonnelRequete->execute(array($personnel->obtenirIdUtilisateur(),$personnel->obtenirIdentifiant(), $personnel->obtenirAcces()));
			
			$result = $this->insererPersonnelRequete->fetch(PDO::FETCH_ASSOC);
			
			$personnel->modifierId($result['Id']);
			
			return $personnel;
		}
		
		public function obtenirPersonnelParId($idPersonnel) { 
			
			$personnel = null;
			
			$this->obtenirPersonnelParIdRequete->execute(array($idPersonnel));
			
			$result = $this->obtenirPersonnelParIdRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$personnel = new Personnel($result['Id'], "", "", "", "", "", $result['IdUtilisateur'], $result['Identifiant'], $result['Acces']);
			}
			
			return $personnel;
		}
		
		public function obtenirPersonnelParIdUtilisateur($idUtilisateur) { 
			
			$personnel = null;
			
			$this->obtenirPersonnelParIdUtilisateurRequete->execute(array($idUtilisateur));
			
			$result = $this->obtenirPersonnelParIdUtilisateurRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$personnel = new Personnel($result['Id'], "", "", "", "", "", $result['IdUtilisateur'], $result['Identifiant'], $result['Acces']);
			}
			
			return $personnel;
		}
		
		public function obtenirPersonnelParIdentifiant($identifiantPersonnel) { 
		
			$personnel = null;
			
			$this->obtenirPersonnelParIdentifiantRequete->execute(array($identifiantPersonnel));
			
			$result = $this->obtenirPersonnelParIdentifiantRequete->fetch(PDO::FETCH_ASSOC);
			
			if($result)
			{
				$personnel = new Personnel($result['Id'], "", "", "", "", "", $result['IdUtilisateur'], $result['Identifiant'], $result['Acces']);
			}
			
			return $personnel;
		}
		
		public function obtenirPersonnelListe() { 
		
			$personnelListe = array();
			
			$this->obtenirPersonnelListeRequete->execute();
			
			while($result = $this->obtenirPersonnelListeRequete->fetch(PDO::FETCH_ASSOC))
			{
				$personnel = new Personnel($result['Id'], "", "", "", "", "", $result['IdUtilisateur'], $result['Identifiant'], $result['Acces']);
				$personnelListe[$result['Id']] = $personnel;
			}
			
			return $personnelListe;
		}
		
		public function existeIdentifiant($identifiantPersonnel) {
			
			$personnelExist = false;
			
			$this->existeIdentifiantRequete->execute(array($identifiantPersonnel));
			
			$nRows = $this->existeIdentifiantRequete->fetchColumn();

			if($nRows)
			{
				$personnelExist = true;
			}
		
			return $personnelExist;
		}
		
		public function existeAutreIdentifiant($identifiantPersonnel, $idPersonnel) {
			
			$personnelExist = false;
			
			$this->existeAutreIdentifiantRequete->execute(array($identifiantPersonnel, $idPersonnel));
			
			$nRows = $this->existeAutreIdentifiantRequete->fetchColumn();

			if($nRows)
			{
				$personnelExist = true;
			}
		
			return $personnelExist;
		}
		
		public function modifierPersonnel($personnel) { 
		
			$this->modifierPersonnelRequete->execute(array($personnel->obtenirIdentifiant(), $personnel->obtenirAcces(), $personnel->obtenirId()));
			
			return $personnel;
		}
		
		public function supprimerPersonnel($personnel) {
			
			$succes = true;
			
			$this->supprimerPersonnelRequete->execute(array($personnel->obtenirId()));
					
			return $succes;
		}
	}
?>
