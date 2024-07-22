<?php
    class DossierConnexion {

        private $objetConnexion;
        private $insererDossierRequete;
        private $obtenirDossierParIdRequete;
        private $obtenirDossierListeRequete;
        private $existeNomRequete;
		private $existeAutreNomRequete;
        private $existeRacineNomRequete;
		private $existeRacineAutreNomRequete;
        private $modifierDossierRequete;
        private $obtenirListeDossiersParDossierRequete;
        private $obtenirListeDossiersRacineRequete;
        private $obtenirModeAccessDossierRequete;
        private $obtenirListeDossiersParentRequete;
        private $rechercheDossierParNomRequete;
        private $rechercheDossierRacineParNomRequete;
        private $supprimerDossierRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererDossierRequete = $this->objetConnexion->prepare("INSERT Dossier (Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, getdate(), getdate())");

            $this->obtenirDossierParIdRequete = $this->objetConnexion->prepare("SELECT Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation FROM Dossier WHERE Id = ?");

            $this->obtenirDossierListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation FROM Dossier WHERE Statut = 'actif' ORDER BY Nom");
			
            $this->existeNomRequete = $this->objetConnexion->prepare("SELECT Id FROM Dossier WHERE Nom = ? AND IdDossier = ?");
		
			$this->existeAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM Dossier WHERE Nom = ? AND Id <> ? AND IdDossier = ?");

            $this->existeRacineNomRequete = $this->objetConnexion->prepare("SELECT Id FROM Dossier WHERE Nom = ? AND IdDossier IS NULL");
		
			$this->existeRacineAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM Dossier WHERE Nom = ? AND Id <> ? AND IdDossier IS NULL");

            $this->modifierDossierRequete = $this->objetConnexion->prepare(
                "UPDATE Dossier ".
                "SET Nom = ?, IdDossier = ?, DerniereModification = getdate() ".
                "WHERE Id = ?"
            );

            $this->obtenirListeDossiersParDossierRequete = $this->objetConnexion->prepare("SELECT Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation FROM Dossier WHERE Statut = 'actif' AND IdDossier = ? ORDER BY Nom");
            
            $this->obtenirListeDossiersRacineRequete = $this->objetConnexion->prepare("SELECT Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation FROM Dossier WHERE Statut = 'actif' AND Id IN (SELECT IdDossier FROM AccesDossier WHERE Acces = ?) ORDER BY Nom");

            $this->obtenirModeAccessDossierRequete = $this->objetConnexion->prepare("SELECT Mode FROM AccesDossier WHERE Acces = ? AND IdDossier = ?");

            $this->supprimerDossierRequete = $this->objetConnexion->prepare("DELETE FROM RevisionFichier WHERE IdFichier IN (SELECT Id FROM Fichier WHERE IdDossier = ?);DELETE FROM Fichier WHERE IdDossier = ?;DELETE FROM Dossier WHERE Id = ?");
            
            $this->rechercheDossierParNomRequete = $this->objetConnexion->prepare("SELECT Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation FROM Dossier WHERE Statut = 'actif' AND IdDossier = ? AND Nom LIKE ? ORDER BY Nom");
            
            $this->rechercheDossierRacineParNomRequete = $this->objetConnexion->prepare("SELECT Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation FROM Dossier WHERE Statut = 'actif' AND IdDossier IS NULL AND Nom LIKE ? ORDER BY Nom");
            
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterDossier($dossier) {
            $this->insererDossierRequete->execute(array(
                $dossier->obtenirNom(), 
                $dossier->obtenirIdDossier(), 
                $dossier->obtenirLien(), 
                $dossier->obtenirStatut()
            ));
            $result = $this->insererDossierRequete->fetch(PDO::FETCH_ASSOC);
            return $dossier->modifierId($result['Id']);
        }
        
        public function obtenirDossierParId($idDossier) { 
            $dossier = null;
            $this->obtenirDossierParIdRequete->execute(array($idDossier));
            $result = $this->obtenirDossierParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $dossier = Dossier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
            }
            return $dossier;
        }
        
        public function obtenirDossierListe() { 
            $dossierListe = array();
            $this->obtenirDossierListeRequete->execute();
            while ($result = $this->obtenirDossierListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $dossier = Dossier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $dossierListe[$result['Id']] = $dossier;
            }
            return $dossierListe;
        }
        
        public function obtenirListeDossiersParDossier($idDossier) { 
            $dossierListe = array();
            $this->obtenirListeDossiersParDossierRequete->execute(array($idDossier));
            while ($result = $this->obtenirListeDossiersParDossierRequete->fetch(PDO::FETCH_ASSOC))
            {
                $dossier = Dossier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $dossierListe[$result['Id']] = $dossier;
            }
            return $dossierListe;
        }
        
        public function obtenirListeDossiersRacine($acces) { 
            $dossierListe = array();
            $this->obtenirListeDossiersRacineRequete->execute(array($acces));
            while ($result = $this->obtenirListeDossiersRacineRequete->fetch(PDO::FETCH_ASSOC))
            {
                $dossier = Dossier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $dossierListe[$result['Id']] = $dossier;
            }
            return $dossierListe;
        }

        public function obtenirModeAccessDossier($acces, $idDossier) { 
            $dossier = null;
            $this->obtenirModeAccessDossierRequete->execute(array($acces, $idDossier));
            $result = $this->obtenirModeAccessDossierRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                return $result['Mode'];
            }
            return null;
        }
        
        public function obtenirListeDossiersParent($idDossier) { 
            $dossierListe = array();
            $this->obtenirDossierParIdRequete->execute(array($idDossier));
            $result = $this->obtenirDossierParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result && $result['IdDossier'])
            {
                $this->obtenirListeDossiersParDossierRequete->execute(array($result['IdDossier']));
                while ($item = $this->obtenirListeDossiersParDossierRequete->fetch(PDO::FETCH_ASSOC))
                {
                    $dossier = Dossier::create()
                                        ->modifierId($item['Id'])
                                        ->modifierNom($item['Nom'])
                                        ->modifierIdDossier($item['IdDossier'])
                                        ->modifierLien($item['Lien'])
                                        ->modifierStatut($item['Statut'])
                                        ->modifierDerniereModification($item['DerniereModification']);
                    $dossierListe[$item['Id']] = $dossier;
                }
                return $dossierListe;
            }

            return null;
        }
        
        public function rechercheDossierParNom($idDossier, $nom) { 
            $dossierListe = array();
            $this->rechercheDossierParNomRequete->execute(array($idDossier, '%'.$nom.'%'));
            while ($result = $this->rechercheDossierParNomRequete->fetch(PDO::FETCH_ASSOC))
            {
                $dossier = Dossier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $dossierListe[$result['Id']] = $dossier;
            }
            return $dossierListe;
        }
        
        public function rechercheDossierRacineParNom($nom) { 
            $dossierListe = array();
            $this->rechercheDossierRacineParNomRequete->execute(array('%'.$nom.'%'));
            while ($result = $this->rechercheDossierRacineParNomRequete->fetch(PDO::FETCH_ASSOC))
            {
                $dossier = Dossier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $dossierListe[$result['Id']] = $dossier;
            }
            return $dossierListe;
        }

        public function existeNom($nomDossier, $idParent) {
            $dossierExist = false;
            $this->existeNomRequete->execute(array($nomDossier, $idParent));
            $nRows = $this->existeNomRequete->fetchColumn();

            if ($nRows)
            {
                $dossierExist = true;
            }
            return $dossierExist;
        }
		
		public function existeAutreNom($nomDossier, $idDossier, $idParent) {
			
			$dossierExist = false;
			
			$this->existeAutreNomRequete->execute(array($nomDossier, $idDossier, $idParent));
			
			$nRows = $this->existeAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$dossierExist = true;
			}
		
			return $dossierExist;
		}

        public function existeRacineNom($nomDossier) {
            $dossierExist = false;
            $this->existeRacineNomRequete->execute(array($nomDossier));
            $nRows = $this->existeRacineNomRequete->fetchColumn();

            if ($nRows)
            {
                $dossierExist = true;
            }
            return $dossierExist;
        }
		
		public function existeRacineAutreNom($nomDossier, $idDossier) {
			
			$dossierExist = false;
			
			$this->existeRacineAutreNomRequete->execute(array($nomDossier, $idDossier));
			
			$nRows = $this->existeRacineAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$dossierExist = true;
			}
		
			return $dossierExist;
		}
        
        public function modifierDossier($dossier) { 
            $this->modifierDossierRequete->execute(array(
                $dossier->obtenirNom(), 
                $dossier->obtenirIdDossier(),
                $dossier->obtenirId()
            ));
            return $dossier;
        }
        
        public function supprimerDossier($id) { 
            $this->supprimerDossierRequete->execute(array(
                $id, 
                $id,
                $id
            ));
            return $id;
        }

		public function construireListeDossiersRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, IdDossier, Lien, Statut, DerniereModification, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Dossier WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND Nom LIKE :nom ";
			}
			if (isset($critere->idDossier)) {
				$requeteSQL = $requeteSQL . " AND IdDossier = :idDossier ";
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
			if (isset($critere->idDossier)) {
				$requete->bindValue(':idDossier', $critere->idDossier, PDO::PARAM_STR);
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

		public function obtenirNombreDossiersFiltre($critere) {
			$requete = $this->construireListeDossiersRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeDossiersFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeDossiersRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnDossier($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnDossier($result) {
			return $result == null ? null : Dossier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
		}
    }
?>
