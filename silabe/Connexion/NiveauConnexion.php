<?php
    class NiveauConnexion {

        private $objetConnexion;
        private $insererNiveauRequete;
        private $obtenirNiveauParIdRequete;
        private $obtenirNiveauParNomRequete;
        private $obtenirNiveauListeRequete;
        private $obtenirNiveauInactifListeRequete;
        private $existeNomRequete;
		private $existeAutreNomRequete;
        private $modifierNiveauRequete;
        private $obtenirListeNiveauxParSectionRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererNiveauRequete = $this->objetConnexion->prepare("INSERT Niveau (Nom, Description, IdSection, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, getdate())");

            $this->obtenirNiveauParIdRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdSection, Statut, DateCreation FROM Niveau WHERE Id = ?");

            $this->obtenirNiveauParNomRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdSection, Statut, DateCreation FROM Niveau WHERE Nom = ?");

            $this->obtenirNiveauListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdSection, Statut, DateCreation FROM Niveau WHERE Statut = 'actif' ORDER BY Nom");
			
            $this->obtenirNiveauInactifListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdSection, Statut, DateCreation FROM Niveau WHERE Statut = 'inactif' ORDER BY Nom");

            $this->existeNomRequete = $this->objetConnexion->prepare("SELECT Id FROM Niveau WHERE Nom = ?");
		
			$this->existeAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM Niveau WHERE Nom = ? AND Id <> ?");

            $this->modifierNiveauRequete = $this->objetConnexion->prepare(
                "UPDATE Niveau ".
                "SET Nom = ?, Description = ?, IdSection = ?, Statut = ? ".
                "WHERE Id = ?"
            );

            $this->obtenirListeNiveauxParSectionRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdSection, Statut, DateCreation FROM Niveau WHERE Statut = 'actif' AND IdSection = ? ORDER BY Nom");
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterNiveau($niveau) {
            $this->insererNiveauRequete->execute(array(
                $niveau->obtenirNom(), 
                $niveau->obtenirDescription(), 
                $niveau->obtenirIdSection(), 
                $niveau->obtenirStatut()
            ));
            $result = $this->insererNiveauRequete->fetch(PDO::FETCH_ASSOC);
            return $niveau->modifierId($result['Id']);
        }
        
        public function obtenirNiveauParId($idNiveau) { 
            $niveau = null;
            $this->obtenirNiveauParIdRequete->execute(array($idNiveau));
            $result = $this->obtenirNiveauParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $niveau = Niveau::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierStatut($result['Statut']);
            }
            return $niveau;
        }
        
        public function obtenirNiveauParNom($nomNiveau) { 
            $niveau = null;
            $this->obtenirNiveauParNomRequete->execute(array($nomNiveau));
            $result = $this->obtenirNiveauParNomRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $niveau = Niveau::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierStatut($result['Statut']);
            }
            return $niveau;
        }
        
        public function obtenirNiveauListe() { 
            $niveauListe = array();
            $this->obtenirNiveauListeRequete->execute();
            while ($result = $this->obtenirNiveauListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $niveau = Niveau::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierStatut($result['Statut']);
                $niveauListe[$result['Id']] = $niveau;
            }
            return $niveauListe;
        }
        
        public function obtenirListeNiveauxParSection($idSection) { 
            $niveauListe = array();
            $this->obtenirListeNiveauxParSectionRequete->execute(array($idSection));
            while ($result = $this->obtenirListeNiveauxParSectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $niveau = Niveau::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierStatut($result['Statut']);
                $niveauListe[$result['Id']] = $niveau;
            }
            return $niveauListe;
        }

        public function obtenirNiveauInactifListe() { 
            $niveauListe = array();
            $this->obtenirNiveauInactifListeRequete->execute();
            while ($result = $this->obtenirNiveauInactifListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $niveau = Niveau::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierStatut($result['Statut']);
                $niveauListe[$result['Id']] = $niveau;
            }
            return $niveauListe;
        }
        
        public function existeNom($nomNiveau) {
            $niveauExist = false;
            $this->existeNomRequete->execute(array($nomNiveau));
            $nRows = $this->existeNomRequete->fetchColumn();

            if ($nRows)
            {
                $niveauExist = true;
            }
            return $niveauExist;
        }
		
		public function existeAutreNom($nomNiveau, $idNiveau) {
			
			$niveauExist = false;
			
			$this->existeAutreNomRequete->execute(array($nomNiveau, $idNiveau));
			
			$nRows = $this->existeAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$niveauExist = true;
			}
		
			return $niveauExist;
		}
        
        public function modifierNiveau($niveau) { 
            $this->modifierNiveauRequete->execute(array(
                $niveau->obtenirNom(), 
                $niveau->obtenirDescription(), 
                $niveau->obtenirIdSection(),
                $niveau->obtenirStatut(),
                $niveau->obtenirId()
            ));
            return $niveau;
        }

		public function construireListeNiveauxRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, Description, IdSection, Statut, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Niveau WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND Nom LIKE :nom ";
			}
			if (isset($critere->idSection)) {
				$requeteSQL = $requeteSQL . " AND IdSection = :idSection ";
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
			if (isset($critere->idSection)) {
				$requete->bindValue(':idSection', $critere->idSection, PDO::PARAM_STR);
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

		public function obtenirNombreNiveauxFiltre($critere) {
			$requete = $this->construireListeNiveauxRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeNiveauxFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeNiveauxRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnNiveau($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnNiveau($result) {
			return $result == null ? null : Niveau::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdSection($result['IdSection'])
                                    ->modifierStatut($result['Statut']);
		}
    }
?>
