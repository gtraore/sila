<?php
    class FichierConnexion {

        private $objetConnexion;
        private $insererFichierRequete;
        private $obtenirFichierParIdRequete;
        private $obtenirFichierListeRequete;
        private $existeNomRequete;
		private $existeAutreNomRequete;
        private $existeRacineNomRequete;
		private $existeRacineAutreNomRequete;
        private $modifierFichierRequete;
        private $obtenirListeFichiersParDossierRequete;
        private $rechercheFichierParNomRequete;
        private $supprimerFichierRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererFichierRequete = $this->objetConnexion->prepare("INSERT Fichier (Nom, Description, IdDossier, Type, Lien, Statut, DerniereModification, DateCreation) OUTPUT inserted.Id VALUES (?, ?, ?, ?, ?, ?, getdate(), getdate())");

            $this->obtenirFichierParIdRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdDossier, Type, Lien, Statut, DerniereModification, DateCreation FROM Fichier WHERE Id = ?");

            $this->obtenirFichierListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdDossier, Type, Lien, Statut, DerniereModification, DateCreation FROM Fichier WHERE Statut = 'actif' ORDER BY Nom");
			
            $this->existeNomRequete = $this->objetConnexion->prepare("SELECT Id FROM Fichier WHERE Nom = ? AND IdDossier = ?");
		
			$this->existeAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM Fichier WHERE Nom = ? AND Id <> ? AND IdDossier = ?");

            $this->existeRacineNomRequete = $this->objetConnexion->prepare("SELECT Id FROM Fichier WHERE Nom = ? AND IdDossier IS NULL");
		
			$this->existeRacineAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM Fichier WHERE Nom = ? AND Id <> ? AND IdDossier IS NULL");

            $this->modifierFichierRequete = $this->objetConnexion->prepare(
                "UPDATE Fichier ".
                "SET Nom = ?, Description = ?, IdDossier = ?, Type = ?, Lien = ?, DerniereModification = getdate() ".
                "WHERE Id = ?"
            );

            $this->obtenirListeFichiersParDossierRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdDossier, Type, Lien, Statut, DerniereModification, DateCreation FROM Fichier WHERE Statut = 'actif' AND IdDossier = ? ORDER BY Nom");
            
            $this->supprimerFichierRequete = $this->objetConnexion->prepare("DELETE FROM RevisionFichier WHERE IdFichier = ?;DELETE FROM Fichier WHERE Id = ?");
        
            $this->rechercheFichierParNomRequete = $this->objetConnexion->prepare("SELECT Id, Nom, Description, IdDossier, Type, Lien, Statut, DerniereModification, DateCreation FROM Fichier WHERE Statut = 'actif' AND IdDossier = ? AND Nom LIKE ? ORDER BY Nom");
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterFichier($fichier) {
            $this->insererFichierRequete->execute(array(
                $fichier->obtenirNom(), 
                $fichier->obtenirDescription(), 
                $fichier->obtenirIdDossier(), 
                "notDefined", 
                $fichier->obtenirLien(), 
                $fichier->obtenirStatut()
            ));
            $result = $this->insererFichierRequete->fetch(PDO::FETCH_ASSOC);
            return $fichier->modifierId($result['Id']);
        }
        
        public function obtenirFichierParId($idFichier) { 
            $fichier = null;
            $this->obtenirFichierParIdRequete->execute(array($idFichier));
            $result = $this->obtenirFichierParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $fichier = Fichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierType($result['Type'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
            }
            return $fichier;
        }
        
        public function obtenirFichierListe() { 
            $fichierListe = array();
            $this->obtenirFichierListeRequete->execute();
            while ($result = $this->obtenirFichierListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $fichier = Fichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierType($result['Type'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $fichierListe[$result['Id']] = $fichier;
            }
            return $fichierListe;
        }
        
        public function obtenirListeFichiersParDossier($idDossier) { 
            $fichierListe = array();
            $this->obtenirListeFichiersParDossierRequete->execute(array($idDossier));
            while ($result = $this->obtenirListeFichiersParDossierRequete->fetch(PDO::FETCH_ASSOC))
            {
                $fichier = Fichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierType($result['Type'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $fichierListe[$result['Id']] = $fichier;
            }
            return $fichierListe;
        }
        
        public function rechercheFichierParNom($idDossier, $nom) { 
            $fichierListe = array();
            $this->rechercheFichierParNomRequete->execute(array($idDossier, '%'.$nom.'%'));
            while ($result = $this->rechercheFichierParNomRequete->fetch(PDO::FETCH_ASSOC))
            {
                $fichier = Fichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierType($result['Type'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
                $fichierListe[$result['Id']] = $fichier;
            }
            return $fichierListe;
        }

        public function existeNom($nomFichier, $idParent) {
            $fichierExist = false;
            $this->existeNomRequete->execute(array($nomFichier, $idParent));
            $nRows = $this->existeNomRequete->fetchColumn();

            if ($nRows)
            {
                $fichierExist = true;
            }
            return $fichierExist;
        }
		
		public function existeAutreNom($nomFichier, $idFichier, $idParent) {
			
			$fichierExist = false;
			
			$this->existeAutreNomRequete->execute(array($nomFichier, $idFichier, $idParent));
			
			$nRows = $this->existeAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$fichierExist = true;
			}
		
			return $fichierExist;
		}

        public function existeRacineNom($nomFichier) {
            $fichierExist = false;
            $this->existeRacineNomRequete->execute(array($nomFichier));
            $nRows = $this->existeRacineNomRequete->fetchColumn();

            if ($nRows)
            {
                $fichierExist = true;
            }
            return $fichierExist;
        }
		
		public function existeRacineAutreNom($nomFichier, $idFichier) {
			
			$fichierExist = false;
			
			$this->existeRacineAutreNomRequete->execute(array($nomFichier, $idFichier));
			
			$nRows = $this->existeRacineAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$fichierExist = true;
			}
		
			return $fichierExist;
		}
        
        public function modifierFichier($fichier) { 
            $this->modifierFichierRequete->execute(array(
                $fichier->obtenirNom(), 
                $fichier->obtenirDescription(), 
                $fichier->obtenirIdDossier(),
                $fichier->obtenirType(),
                $fichier->obtenirLien(),
                $fichier->obtenirId()
            ));
            return $fichier;
        }
        
        public function supprimerFichier($id) { 
            $this->supprimerFichierRequete->execute(array(
                $id, 
                $id
            ));
            return $id;
        }

		public function construireListeFichiersRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, Description, IdDossier, Type, Lien, Statut, DerniereModification, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Fichier WHERE 1=1";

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

		public function obtenirNombreFichiersFiltre($critere) {
			$requete = $this->construireListeFichiersRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeFichiersFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeFichiersRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnFichier($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnFichier($result) {
			return $result == null ? null : Fichier::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDescription($result['Description'])
                                    ->modifierIdDossier($result['IdDossier'])
                                    ->modifierType($result['Type'])
                                    ->modifierLien($result['Lien'])
                                    ->modifierStatut($result['Statut'])
                                    ->modifierDerniereModification($result['DerniereModification']);
		}
    }
?>
