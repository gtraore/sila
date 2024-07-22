<?php
    class SectionConnexion {

        private $objetConnexion;
        private $insererSectionRequete;
        private $obtenirSectionParIdRequete;
        private $obtenirSectionParNomRequete;
        private $obtenirSectionListeRequete;
        private $obtenirSectionInactifListeRequete;
        private $existeNomRequete;
		private $existeAutreNomRequete;
        private $modifierSectionRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererSectionRequete = $this->objetConnexion->prepare("INSERT Section (Nom, Description, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, getdate())");

            $this->obtenirSectionParIdRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, Statut, DateCreation FROM Section WHERE Id = ?");

            $this->obtenirSectionParNomRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, Statut, DateCreation FROM Section WHERE Nom = ?");

            $this->obtenirSectionListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, Statut, DateCreation FROM Section WHERE Statut = 'actif' ORDER BY Nom");
			
            $this->obtenirSectionInactifListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, Statut, DateCreation FROM Section WHERE Statut = 'inactif' ORDER BY Nom");

            $this->existeNomRequete = $this->objetConnexion->prepare("SELECT Id FROM Section WHERE Nom = ?");
		
			$this->existeAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM Section WHERE Nom = ? AND Id <> ?");

            $this->modifierSectionRequete = $this->objetConnexion->prepare(
                "UPDATE Section ".
                "SET Nom = ?, Description = ?, Statut = ? ".
                "WHERE Id = ?"
            );
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterSection($section) {
            $this->insererSectionRequete->execute(array(
                $section->obtenirNom(), 
                $section->obtenirDescription(), 
                $section->obtenirStatut()
            ));
            $result = $this->insererSectionRequete->fetch(PDO::FETCH_ASSOC);
            return $section->modifierId($result['Id']);
        }
        
        public function obtenirSectionParId($idSection) { 
            $section = null;
            $this->obtenirSectionParIdRequete->execute(array($idSection));
            $result = $this->obtenirSectionParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $section = Section::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierStatut($result['Statut']);
            }
            return $section;
        }
        
        public function obtenirSectionParNom($nomSection) { 
            $section = null;
            $this->obtenirSectionParNomRequete->execute(array($nomSection));
            $result = $this->obtenirSectionParNomRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $section = Section::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierStatut($result['Statut']);
            }
            return $section;
        }
        
        public function obtenirSectionListe() { 
            $sectionListe = array();
            $this->obtenirSectionListeRequete->execute();
            while ($result = $this->obtenirSectionListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $section = Section::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierStatut($result['Statut']);
                $sectionListe[$result['Id']] = $section;
            }
            return $sectionListe;
        }
        
        public function obtenirSectionInactifListe() { 
            $sectionListe = array();
            $this->obtenirSectionInactifListeRequete->execute();
            while ($result = $this->obtenirSectionInactifListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $section = Section::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierStatut($result['Statut']);
                $sectionListe[$result['Id']] = $section;
            }
            return $sectionListe;
        }
        
        public function existeNom($nomSection) {
            $sectionExist = false;
            $this->existeNomRequete->execute(array($nomSection));
            $nRows = $this->existeNomRequete->fetchColumn();

            if ($nRows)
            {
                $sectionExist = true;
            }
            return $sectionExist;
        }
		
		public function existeAutreNom($nomSection, $idSection) {
			
			$sectionExist = false;
			
			$this->existeAutreNomRequete->execute(array($nomSection, $idSection));
			
			$nRows = $this->existeAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$sectionExist = true;
			}
		
			return $sectionExist;
		}
        
        public function modifierSection($section) { 
            $this->modifierSectionRequete->execute(array(
                $section->obtenirNom(), 
                $section->obtenirDescription(), 
                $section->obtenirStatut(),
                $section->obtenirId()
            ));
            return $section;
        }

		public function construireListeSectionsRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, Description, Statut, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Section WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND Nom LIKE :nom ";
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
			if (isset($critere->statut)) {
				$requete->bindValue(':statut', $critere->statut, PDO::PARAM_STR);
			}
			if (isset($critere->ligneParPage)) {
				$requete->bindValue(':poffset', ($critere->numPage - 1) * $critere->ligneParPage, PDO::PARAM_INT);
				$requete->bindValue(':perpage', $critere->ligneParPage, PDO::PARAM_INT);
			}
			return $requete;
		}

		public function obtenirNombreSectionsFiltre($critere) {
			$requete = $this->construireListeSectionsRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeSectionsFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeSectionsRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnSection($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnSection($result) {
			return $result == null ? null : Section::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierStatut($result['Statut']);
		}
    }
?>
