<?php
    class ClasseConnexion {

        private $objetConnexion;
        private $insererClasseRequete;
        private $insererClasseWithoutProfesseurRequete;
        private $obtenirClasseParIdRequete;
        private $obtenirClasseParNomRequete;
        private $obtenirClasseListeRequete;
        private $obtenirListeClassesParSectionRequete;
        private $obtenirListeClassesParNiveauRequete;
        private $obtenirClasseInactifListeRequete;
		private $obtenirListeClassesPourSelectionRequete;
        private $obtenirListeClassesPourSelectionParAnneeRequete;
        private $existeNomRequete;
		private $existeAutreNomRequete;
        private $modifierClasseRequete;
        private $modifierClasseWithoutProfesseurRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererClasseRequete = $this->objetConnexion->prepare("INSERT Classe (Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, ?, getdate())");

            $this->insererClasseWithoutProfesseurRequete = $this->objetConnexion->prepare("INSERT Classe (Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, getdate())");

            $this->obtenirClasseParIdRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE Id = ?");

            $this->obtenirClasseParNomRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE Nom = ? AND IdAnneeScolaire = ?");

            $this->obtenirClasseListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE Statut = 'actif' ORDER BY Nom");
			
            $this->obtenirListeClassesParSectionRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE Statut = 'actif' AND IdNiveau IN (SELECT Id FROM Niveau WHERE IdSection = ?) AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'suivante' OR Statut = 'enCours' OR Statut = 'aFermer') ORDER BY Nom");
			
            $this->obtenirListeClassesParNiveauRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE Statut = 'actif' AND IdNiveau = ? AND IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'suivante' OR Statut = 'enCours' OR Statut = 'aFermer') ORDER BY Nom");
			
            $this->obtenirClasseInactifListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE Statut = 'inactif' ORDER BY Nom");

            $this->obtenirListeClassesPourSelectionRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'suivante' OR Statut = 'enCours' OR Statut = 'aFermer') ORDER BY Nom");

            $this->obtenirListeClassesPourSelectionParAnneeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation FROM Classe WHERE IdAnneeScolaire = ? ORDER BY Nom");

            $this->existeNomRequete = $this->objetConnexion->prepare("SELECT Id FROM Classe WHERE Nom = ? AND IdAnneeScolaire = ? AND IdNiveau = ?");
		
			$this->existeAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM Classe WHERE Nom = ? AND IdAnneeScolaire = ? AND IdNiveau = ? AND Id <> ?");

            $this->modifierClasseRequete = $this->objetConnexion->prepare(
                "UPDATE Classe ".
                "SET Nom = ?, Description = ?, IdAnneeScolaire = ?, IdNiveau = ?, Capacite = ?, IdProfesseur = ?, Statut = ? ".
                "WHERE Id = ?"
            );
            
            $this->modifierClasseWithoutProfesseurRequete = $this->objetConnexion->prepare(
                "UPDATE Classe ".
                "SET Nom = ?, Description = ?, IdAnneeScolaire = ?, IdNiveau = ?, Capacite = ?, Statut = ? ".
                "WHERE Id = ?"
            );
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterClasse($classe) {
            if($classe->obtenirIdProfesseur())
            {
                $this->insererClasseRequete->execute(array(
                    $classe->obtenirNom(), 
                    $classe->obtenirDescription(), 
                    $classe->obtenirIdAnneeScolaire(), 
                    $classe->obtenirIdNiveau(), 
                    $classe->obtenirCapacite(), 
                    $classe->obtenirIdProfesseur(), 
                    $classe->obtenirStatut()
                ));
                $result = $this->insererClasseRequete->fetch(PDO::FETCH_ASSOC);
            }
            else
            {
                $this->insererClasseWithoutProfesseurRequete->execute(array(
                    $classe->obtenirNom(), 
                    $classe->obtenirDescription(), 
                    $classe->obtenirIdAnneeScolaire(), 
                    $classe->obtenirIdNiveau(), 
                    $classe->obtenirCapacite(), 
                    $classe->obtenirStatut()
                ));
                $result = $this->insererClasseWithoutProfesseurRequete->fetch(PDO::FETCH_ASSOC);
            }
            return $classe->modifierId($result['Id']);
        }
        
        public function obtenirClasseParId($idClasse) { 
            $classe = null;
            $this->obtenirClasseParIdRequete->execute(array($idClasse));
            $result = $this->obtenirClasseParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $classe = Classe::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierCapacite($result['Capacite'])
                                    ->modifierIdProfesseur($result['IdProfesseur'])
                                    ->modifierStatut($result['Statut']);
            }
            return $classe;
        }
        
        public function obtenirClasseParNom($nomClasse, $idAnnee) { 
            $classe = null;
            $this->obtenirClasseParNomRequete->execute(array($nomClasse, $idAnnee));
            $result = $this->obtenirClasseParNomRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $classe = Classe::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierCapacite($result['Capacite'])
                                    ->modifierIdProfesseur($result['IdProfesseur'])
                                    ->modifierStatut($result['Statut']);
            }
            return $classe;
        }
        
        public function obtenirClasseListe() { 
            $classeListe = array();
            $this->obtenirClasseListeRequete->execute();
            while ($result = $this->obtenirClasseListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $classe = Classe::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierCapacite($result['Capacite'])
                                    ->modifierIdProfesseur($result['IdProfesseur'])
                                    ->modifierStatut($result['Statut']);
                $classeListe[$result['Id']] = $classe;
            }
            return $classeListe;
        }

        public function obtenirListeClassesParSection($idSection) { 
            $classeListe = array();
            $this->obtenirListeClassesParSectionRequete->execute(array($idSection));
            while ($result = $this->obtenirListeClassesParSectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $classe = Classe::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierCapacite($result['Capacite'])
                                    ->modifierIdProfesseur($result['IdProfesseur'])
                                    ->modifierStatut($result['Statut']);
                $classeListe[$result['Id']] = $classe;
            }
            return $classeListe;
        }
        
        public function obtenirListeClassesParNiveau($idNiveau) { 
            $classeListe = array();
            $this->obtenirListeClassesParNiveauRequete->execute(array($idNiveau));
            while ($result = $this->obtenirListeClassesParNiveauRequete->fetch(PDO::FETCH_ASSOC))
            {
                $classe = Classe::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierCapacite($result['Capacite'])
                                    ->modifierIdProfesseur($result['IdProfesseur'])
                                    ->modifierStatut($result['Statut']);
                $classeListe[$result['Id']] = $classe;
            }
            return $classeListe;
        }
        
        public function obtenirClasseInactifListe() { 
            $classeListe = array();
            $this->obtenirClasseInactifListeRequete->execute();
            while ($result = $this->obtenirClasseInactifListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $classe = Classe::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierCapacite($result['Capacite'])
                                    ->modifierIdProfesseur($result['IdProfesseur'])
                                    ->modifierStatut($result['Statut']);
                $classeListe[$result['Id']] = $classe;
            }
            return $classeListe;
        }
        
        public function obtenirListeClassesPourSelection($idAnneeScolaire) { 
            $classeListe = array();
			if($idAnneeScolaire)
			{
				$this->obtenirListeClassesPourSelectionParAnneeRequete->execute(array($idAnneeScolaire));
				while ($result = $this->obtenirListeClassesPourSelectionParAnneeRequete->fetch(PDO::FETCH_ASSOC))
				{
					$classe = Classe::create()
										->modifierId($result['Id'])
										->modifierNom($result['Nom'])
										->modifierDescription($result['Description'])
										->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
										->modifierIdNiveau($result['IdNiveau'])
										->modifierCapacite($result['Capacite'])
										->modifierIdProfesseur($result['IdProfesseur'])
										->modifierStatut($result['Statut']);
					$classeListe[$result['Id']] = $classe;
				}
			}
			else
			{
				$this->obtenirListeClassesPourSelectionRequete->execute();
				while ($result = $this->obtenirListeClassesPourSelectionRequete->fetch(PDO::FETCH_ASSOC))
				{
					$classe = Classe::create()
										->modifierId($result['Id'])
										->modifierNom($result['Nom'])
										->modifierDescription($result['Description'])
										->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
										->modifierIdNiveau($result['IdNiveau'])
										->modifierCapacite($result['Capacite'])
										->modifierIdProfesseur($result['IdProfesseur'])
										->modifierStatut($result['Statut']);
					$classeListe[$result['Id']] = $classe;
				}
			}
            return $classeListe;
        }
        
        public function existeNom($nomClasse, $idAnneeScolaire, $idNiveau) {
            $classeExist = false;
            $this->existeNomRequete->execute(array($nomClasse, $idAnneeScolaire, $idNiveau));
            $nRows = $this->existeNomRequete->fetchColumn();

            if ($nRows)
            {
                $classeExist = true;
            }
            return $classeExist;
        }
		
		public function existeAutreNom($nomClasse, $idAnneeScolaire, $idNiveau, $idClasse) {
			
			$classeExist = false;
			
			$this->existeAutreNomRequete->execute(array($nomClasse, $idAnneeScolaire, $idNiveau, $idClasse));
			
			$nRows = $this->existeAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$classeExist = true;
			}
		
			return $classeExist;
		}
        
        public function modifierClasse($classe) {
            if($classe->obtenirIdProfesseur())
            {
                $this->modifierClasseRequete->execute(array(
                    $classe->obtenirNom(), 
                    $classe->obtenirDescription(), 
                    $classe->obtenirIdAnneeScolaire(), 
                    $classe->obtenirIdNiveau(), 
                    $classe->obtenirCapacite(), 
                    $classe->obtenirIdProfesseur(), 
                    $classe->obtenirStatut(),
                    $classe->obtenirId()
                ));
            }
            else
            {
                $this->modifierClasseWithoutProfesseurRequete->execute(array(
                    $classe->obtenirNom(), 
                    $classe->obtenirDescription(), 
                    $classe->obtenirIdAnneeScolaire(), 
                    $classe->obtenirIdNiveau(), 
                    $classe->obtenirCapacite(), 
                    $classe->obtenirStatut(),
                    $classe->obtenirId()
                ));
            }
            return $classe;
        }

		public function construireListeClassesRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Classe WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND Nom LIKE :nom ";
			}
			if (isset($critere->idAnneeScolaire)) {
				$requeteSQL = $requeteSQL . " AND IdAnneeScolaire = :idAnneeScolaire ";
			}
			if (isset($critere->idNiveau)) {
				$requeteSQL = $requeteSQL . " AND IdNiveau = :idNiveau ";
			}
			if (isset($critere->idProfesseur)) {
				$requeteSQL = $requeteSQL . " AND IdProfesseur = :idProfesseur ";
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
			if (isset($critere->idAnneeScolaire)) {
				$requete->bindValue(':idAnneeScolaire', $critere->idAnneeScolaire, PDO::PARAM_STR);
			}
			if (isset($critere->idNiveau)) {
				$requete->bindValue(':idNiveau', $critere->idNiveau, PDO::PARAM_STR);
			}
			if (isset($critere->idProfesseur)) {
				$requete->bindValue(':idProfesseur', $critere->idProfesseur, PDO::PARAM_STR);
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

		public function obtenirNombreClassesFiltre($critere) {
			$requete = $this->construireListeClassesRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeClassesFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeClassesRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnClasse($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnClasse($result) {
			return $result == null ? null : Classe::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdAnneeScolaire($result['IdAnneeScolaire'])
                                    ->modifierIdNiveau($result['IdNiveau'])
                                    ->modifierCapacite($result['Capacite'])
                                    ->modifierIdProfesseur($result['IdProfesseur'])
                                    ->modifierStatut($result['Statut']);
		}
        
        public function initialiserAnneeScolaire($idAnneeScolaire) {
            $succes = true;
            
			$requeteSQL = "INSERT Classe (Nom, Description, IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, DateCreation) SELECT Nom, Description, '" . $idAnneeScolaire . "' AS IdAnneeScolaire, IdNiveau, Capacite, IdProfesseur, Statut, getdate() AS DateCreation FROM Classe WHERE IdAnneeScolaire IN (SELECT Id FROM AnneeScolaire WHERE Statut = 'enCours')";
			$requete = $this->objetConnexion->prepare($requeteSQL);
			$requete->execute();

            return $succes;
        }
    }
?>
