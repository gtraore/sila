<?php
	class ProfesseurConnexion {

		private $objetConnexion;
		private $insererProfesseurRequete;
		private $insererProfesseurCompletRequete;
		private $obtenirProfesseurParIdRequete;
        private $obtenirProfesseurParNomRequete;
		private $obtenirProfesseurListeRequete;
        private $obtenirProfesseurInactifListeRequete;
		private $modifierProfesseurRequete;
		private $modifierProfesseurCompletRequete;
		private $supprimerProfesseurRequete;

		public function __construct() {
			$this->objetConnexion = Connexion::RetounerConnexion();
			
			$this->insererProfesseurRequete = $this->objetConnexion->prepare("INSERT Professeur (Prenoms, Nom, Mobilite, Discipline, IdSection, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, getdate())");
			
			$this->insererProfesseurCompletRequete = $this->objetConnexion->prepare("INSERT Professeur (Prenoms, Nom, Mobilite, Discipline, IdSection, IdNiveau, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, ?, getdate())");
			
			$this->obtenirProfesseurParIdRequete = $this->objetConnexion->prepare("SELECT * FROM Professeur WHERE Id = ?");
			
            $this->obtenirProfesseurParNomRequete = $this->objetConnexion->prepare("SELECT * FROM Professeur WHERE Nom = ?");
			
			$this->obtenirProfesseurListeRequete = $this->objetConnexion->prepare("SELECT * FROM Professeur WHERE Statut = 'actif' ORDER BY Nom");
			
            $this->obtenirProfesseurInactifListeRequete = $this->objetConnexion->prepare("SELECT * FROM Professeur WHERE Statut = 'inactif' ORDER BY Nom");
			
			$this->modifierProfesseurRequete = $this->objetConnexion->prepare("UPDATE Professeur SET Prenoms = ?, Nom = ?, Mobilite = ?, Discipline = ?, IdSection = ?, IdNiveau = NULL, Statut = ? WHERE Id = ?");
			
			$this->modifierProfesseurCompletRequete = $this->objetConnexion->prepare("UPDATE Professeur SET Prenoms = ?, Nom = ?, Mobilite = ?, Discipline = ?, IdSection = ?, IdNiveau = ?, Statut = ? WHERE Id = ?");
			
			$this->supprimerProfesseurRequete = $this->objetConnexion->prepare("UPDATE Classe SET IdProfesseur = NULL WHERE IdProfesseur = ?;DELETE FROM Professeur WHERE Id = ?");
		}

		public function __destruct() {
			$this->objetConnexion = null;
		}

		public function ajouterProfesseur($professeur) {
			if($professeur->obtenirIdNiveau()){
				$this->insererProfesseurCompletRequete->execute(array(
					$professeur->obtenirPrenoms(),
					$professeur->obtenirNom(),
					$professeur->obtenirMobilite(),
					$professeur->obtenirDiscipline(),
					$professeur->obtenirIdSection(),
					$professeur->obtenirIdNiveau(),
					$professeur->obtenirStatut()
				));
				$result = $this->insererProfesseurCompletRequete->fetch(PDO::FETCH_ASSOC);

			}
			else{
				$this->insererProfesseurRequete->execute(array(
					$professeur->obtenirPrenoms(),
					$professeur->obtenirNom(),
					$professeur->obtenirMobilite(),
					$professeur->obtenirDiscipline(),
					$professeur->obtenirIdSection(),
					$professeur->obtenirStatut()
				));
				$result = $this->insererProfesseurRequete->fetch(PDO::FETCH_ASSOC);

			}
			return $professeur->modifierId($result['Id']);
		}

		public function obtenirProfesseurParId($idProfesseur) {
			$professeur = null;
			$this->obtenirProfesseurParIdRequete->execute(array($idProfesseur));
			$result = $this->obtenirProfesseurParIdRequete->fetch(PDO::FETCH_ASSOC);
			if ($result)
			{
				$professeur = Professeur::create()
					->modifierId($result['Id'])
					->modifierPrenoms($result['Prenoms'])
					->modifierNom($result['Nom'])
					->modifierMobilite($result['Mobilite'])
					->modifierDiscipline($result['Discipline'])
					->modifierIdSection($result['IdSection'])
					->modifierIdNiveau($result['IdNiveau'])
					->modifierStatut($result['Statut']);
			}
			return $professeur;
		}
        
        public function obtenirProfesseurParNom($nomProfesseur) { 
            $professeur = null;
            $this->obtenirProfesseurParNomRequete->execute(array($nomProfesseur));
            $result = $this->obtenirProfesseurParNomRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
				$professeur = Professeur::create()
					->modifierId($result['Id'])
					->modifierPrenoms($result['Prenoms'])
					->modifierNom($result['Nom'])
					->modifierMobilite($result['Mobilite'])
					->modifierDiscipline($result['Discipline'])
					->modifierIdSection($result['IdSection'])
					->modifierIdNiveau($result['IdNiveau'])
					->modifierStatut($result['Statut']);
            }
            return $professeur;
        }

		public function obtenirProfesseurListe() {
			$professeurListe = array();
			$this->obtenirProfesseurListeRequete->execute();
			while ($result = $this->obtenirProfesseurListeRequete->fetch(PDO::FETCH_ASSOC))
			{
				$professeur = Professeur::create()
					->modifierId($result['Id'])
					->modifierPrenoms($result['Prenoms'])
					->modifierNom($result['Nom'])
					->modifierMobilite($result['Mobilite'])
					->modifierDiscipline($result['Discipline'])
					->modifierIdSection($result['IdSection'])
					->modifierIdNiveau($result['IdNiveau'])
					->modifierStatut($result['Statut']);
				$professeurListe[$result['Id']] = $professeur;
			}
			return $professeurListe;
		}
        
        public function obtenirProfesseurInactifListe() { 
            $professeurListe = array();
            $this->obtenirProfesseurInactifListeRequete->execute();
            while ($result = $this->obtenirProfesseurInactifListeRequete->fetch(PDO::FETCH_ASSOC))
            {
				$professeur = Professeur::create()
					->modifierId($result['Id'])
					->modifierPrenoms($result['Prenoms'])
					->modifierNom($result['Nom'])
					->modifierMobilite($result['Mobilite'])
					->modifierDiscipline($result['Discipline'])
					->modifierIdSection($result['IdSection'])
					->modifierIdNiveau($result['IdNiveau'])
					->modifierStatut($result['Statut']);
				$professeurListe[$result['Id']] = $professeur;
            }
            return $professeurListe;
        }

		public function modifierProfesseur($professeur) {
			if($professeur->obtenirIdNiveau()){	
				$this->modifierProfesseurCompletRequete->execute(array(
					$professeur->obtenirPrenoms(),
					$professeur->obtenirNom(),
					$professeur->obtenirMobilite(),
					$professeur->obtenirDiscipline(),
					$professeur->obtenirIdSection(),
					$professeur->obtenirIdNiveau(),
					$professeur->obtenirStatut(),
					$professeur->obtenirId()
				));
			}
			else{			
				$this->modifierProfesseurRequete->execute(array(
					$professeur->obtenirPrenoms(),
					$professeur->obtenirNom(),
					$professeur->obtenirMobilite(),
					$professeur->obtenirDiscipline(),
					$professeur->obtenirIdSection(),
					$professeur->obtenirStatut(),
					$professeur->obtenirId()
				));
			}		
			return $professeur;
		}
        
        public function supprimerProfesseur($idProfesseur) {
            $this->supprimerProfesseurRequete->execute(array(
                $idProfesseur,
                $idProfesseur
            ));
        }

		public function construireListeProfesseursRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, Prenoms, Mobilite, Discipline, IdSection, IdNiveau, Statut, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Professeur WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND Nom LIKE :nom ";
			}
			if (isset($critere->prenoms)) {
				$critere->prenoms = '%' . $critere->prenoms . '%';
				$requeteSQL = $requeteSQL . " AND Prenoms LIKE :prenoms ";
			}
			if (isset($critere->mobilite)) {
				$requeteSQL = $requeteSQL . " AND Mobilite = :mobilite ";
			}
			if (isset($critere->discipline)) {
				$requeteSQL = $requeteSQL . " AND Discipline = :discipline ";
			}
			if (isset($critere->idSection)) {
				$requeteSQL = $requeteSQL . " AND IdSection = :idSection ";
			}
			if (isset($critere->idNiveau)) {
				$requeteSQL = $requeteSQL . " AND IdNiveau = :idNiveau ";
			}
			if (isset($critere->statut)) {
				$requeteSQL = $requeteSQL . " AND Statut = :statut ";
			}
			if (isset($critere->liste)) {
				$requeteSQL = $requeteSQL . " ORDER BY Nom ";
			}
			if (isset($critere->ligneParPage)) {
				$requeteSQL = $requeteSQL . " OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY";
			}
			
			$requete = $this->objetConnexion->prepare($requeteSQL);

			if (isset($critere->id)) {
				$requete->bindValue(':id', $critere->id, PDO::PARAM_STR);
			}
			if (isset($critere->nom)) {
				$requete->bindValue(':nom', $critere->nom, PDO::PARAM_STR);
			}
			if (isset($critere->prenoms)) {
				$requete->bindValue(':prenoms', $critere->prenoms, PDO::PARAM_STR);
			}
			if (isset($critere->mobilite)) {
				$requete->bindValue(':mobilite', $critere->mobilite, PDO::PARAM_STR);
			}
			if (isset($critere->discipline)) {
				$requete->bindValue(':discipline', $critere->discipline, PDO::PARAM_STR);
			}
			if (isset($critere->idSection)) {
				$requete->bindValue(':idSection', $critere->idSection, PDO::PARAM_STR);
			}
			if (isset($critere->idNiveau)) {
				$requete->bindValue(':idNiveau', $critere->idNiveau, PDO::PARAM_STR);
			}
			if (isset($critere->statut)) {
				$requete->bindValue(':statut', $critere->statut, PDO::PARAM_STR);
			}
			if (isset($critere->ligneParPage)) {
				$requete->bindValue(':poffset', ($critere->numPage - 1) * $critere->ligneParPage, PDO::PARAM_INT);
				$requete->bindValue(':perpage', $critere->ligneParPage, PDO::PARAM_INT);
			}
			return $requete;
		}

		public function obtenirNombreProfesseursFiltre($critere) {
			$requete = $this->construireListeProfesseursRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeProfesseursFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeProfesseursRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnProfesseur($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnProfesseur($result) {
			return $result == null ? null : Professeur::create()
					->modifierId($result['Id'])
					->modifierPrenoms($result['Prenoms'])
					->modifierNom($result['Nom'])
					->modifierMobilite($result['Mobilite'])
					->modifierDiscipline($result['Discipline'])
					->modifierIdSection($result['IdSection'])
					->modifierIdNiveau($result['IdNiveau'])
					->modifierStatut($result['Statut']);
		}
	}
?>
