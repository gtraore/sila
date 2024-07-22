<?php
    class AnneeScolaireConnexion {

        private $objetConnexion;
        private $insererAnneeScolaireRequete;
        private $obtenirAnneeScolaireParIdRequete;
        private $obtenirAnneeScolaireParNomRequete;
        private $obtenirAnneeScolaireParStatutRequete;
        private $obtenirAnneeScolaireListeRequete;
        private $obtenirAnneeScolaireListePourSelectionRequete;
        private $existeNomRequete;
        private $existeStatutRequete;
        private $existeNouvelleRequete;
		private $existeAutreNomRequete;
        private $modifierAnneeScolaireRequete;
        private $fermerAncienneAnneeScolaireRequete;
        private $demarrerNouvelleAnneeScolaireRequete;

        public function __construct() {
            $this->objetConnexion = Connexion::RetounerConnexion();

            $this->insererAnneeScolaireRequete = $this->objetConnexion->prepare("INSERT AnneeScolaire (Nom, DateDebut, DateFin, Statut, DateCreation) OUTPUT inserted.Id VALUES (?, CONVERT(datetime, ?, 103), CONVERT(datetime, ?, 103), ?, getdate())");

            $this->obtenirAnneeScolaireParIdRequete = $this->objetConnexion->prepare("SELECT Id, Nom, CONVERT(varchar(11), DateDebut, 103) AS DateDebut, CONVERT(varchar(11), DateFin, 103) AS DateFin, Statut, DateCreation FROM AnneeScolaire WHERE Id = ?");

            $this->obtenirAnneeScolaireParNomRequete = $this->objetConnexion->prepare("SELECT Id, Nom, CONVERT(varchar(11), DateDebut, 103) AS DateDebut, CONVERT(varchar(11), DateFin, 103) AS DateFin, Statut, DateCreation FROM AnneeScolaire WHERE Nom = ?");

            $this->obtenirAnneeScolaireParStatutRequete = $this->objetConnexion->prepare("SELECT Id, Nom, CONVERT(varchar(11), DateDebut, 103) AS DateDebut, CONVERT(varchar(11), DateFin, 103) AS DateFin, Statut, DateCreation FROM AnneeScolaire WHERE Statut = ?");

            $this->obtenirAnneeScolaireListeRequete = $this->objetConnexion->prepare("SELECT Id, Nom, CONVERT(varchar(11), DateDebut, 103) AS DateDebut, CONVERT(varchar(11), DateFin, 103) AS DateFin, Statut, DateCreation FROM AnneeScolaire ORDER BY DateDebut DESC");

            $this->obtenirAnneeScolaireListePourSelectionRequete = $this->objetConnexion->prepare("SELECT Id, Nom, CONVERT(varchar(11), DateDebut, 103) AS DateDebut, CONVERT(varchar(11), DateFin, 103) AS DateFin, Statut, DateCreation FROM AnneeScolaire WHERE Statut = 'nouvelle' OR Statut = 'suivante' OR Statut = 'enCours' OR Statut = 'aFermer' ORDER BY DateDebut DESC");

            $this->existeNomRequete = $this->objetConnexion->prepare("SELECT Id FROM AnneeScolaire WHERE Nom = ?");
			
            $this->existeStatutRequete = $this->objetConnexion->prepare("SELECT Id FROM AnneeScolaire WHERE Statut = ?");
			
            $this->existeNouvelleRequete = $this->objetConnexion->prepare("SELECT Id FROM AnneeScolaire WHERE Statut = 'nouvelle' OR Statut = 'suivante'");
			
			$this->existeAutreNomRequete = $this->objetConnexion->prepare("SELECT * FROM AnneeScolaire WHERE Nom = ? AND Id <> ?");

            $this->modifierAnneeScolaireRequete = $this->objetConnexion->prepare(
                "UPDATE AnneeScolaire ".
                "SET ".
                "Nom = ?, ".
                "DateDebut = CONVERT(datetime, ?, 103), ".
                "DateFin = CONVERT(datetime, ?, 103), ".
				"Statut = ? ".
                "WHERE Id = ?"
            );

            $this->fermerAncienneAnneeScolaireRequete = $this->objetConnexion->prepare(
                "UPDATE AnneeScolaire ".
                "SET ".
				"Statut = 'fermee' ".
                "WHERE Statut = 'aFermer'"
            );

            $this->demarrerNouvelleAnneeScolaireRequete = $this->objetConnexion->prepare(
                "UPDATE AnneeScolaire ".
                "SET ".
				"Statut = 'enCours' ".
                "WHERE Statut = 'suivante'".
                ";UPDATE Inscription SET Statut = 'ancienne' WHERE Statut = 'actuelle';UPDATE Inscription SET Statut = 'actuelle' WHERE Statut = 'aVenir'"
            );
        }
        
        public function __destruct() {
            $this->objetConnexion = null;
        }
        
        public function ajouterAnneeScolaire($anneeScolaire) {
            $this->insererAnneeScolaireRequete->execute(array(
                $anneeScolaire->obtenirNom(), 
                $anneeScolaire->obtenirDateDebut(), 
                $anneeScolaire->obtenirDateFin(),
				$anneeScolaire->obtenirStatut()
            ));
            $result = $this->insererAnneeScolaireRequete->fetch(PDO::FETCH_ASSOC);
            return $anneeScolaire->modifierId($result['Id']);
        }
        
        public function obtenirAnneeScolaireParId($idAnneeScolaire) { 
            $anneeScolaire = null;
            $this->obtenirAnneeScolaireParIdRequete->execute(array($idAnneeScolaire));
            $result = $this->obtenirAnneeScolaireParIdRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $anneeScolaire = AnneeScolaire::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDateDebut($result['DateDebut'])
                                    ->modifierDateFin($result['DateFin'])
									->modifierStatut($result['Statut']);
            }
            return $anneeScolaire;
        }
        
        public function obtenirAnneeScolaireParNom($nomAnneeScolaire) { 
            $anneeScolaire = null;
            $this->obtenirAnneeScolaireParNomRequete->execute(array($nomAnneeScolaire));
            $result = $this->obtenirAnneeScolaireParNomRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $anneeScolaire = AnneeScolaire::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDateDebut($result['DateDebut'])
                                    ->modifierDateFin($result['DateFin'])
									->modifierStatut($result['Statut']);
            }
            return $anneeScolaire;
        }
        
        public function obtenirAnneeScolaireParStatut($statutAnneeScolaire) { 
            $anneeScolaire = null;
            $this->obtenirAnneeScolaireParStatutRequete->execute(array($statutAnneeScolaire));
            $result = $this->obtenirAnneeScolaireParStatutRequete->fetch(PDO::FETCH_ASSOC);
            if ($result)
            {
                $anneeScolaire = AnneeScolaire::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDateDebut($result['DateDebut'])
                                    ->modifierDateFin($result['DateFin'])
									->modifierStatut($result['Statut']);
            }
            return $anneeScolaire;
        }

        public function obtenirAnneeScolaireListe() { 
            $anneeScolaireListe = array();
            $this->obtenirAnneeScolaireListeRequete->execute();
            while ($result = $this->obtenirAnneeScolaireListeRequete->fetch(PDO::FETCH_ASSOC))
            {
                $anneeScolaire = AnneeScolaire::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDateDebut($result['DateDebut'])
                                    ->modifierDateFin($result['DateFin'])
									->modifierStatut($result['Statut']);
                $anneeScolaireListe[$result['Id']] = $anneeScolaire;
            }
            return $anneeScolaireListe;
        }
        
        public function obtenirAnneeScolaireListePourSelection() { 
            $anneeScolaireListe = array();
            $this->obtenirAnneeScolaireListePourSelectionRequete->execute();
            while ($result = $this->obtenirAnneeScolaireListePourSelectionRequete->fetch(PDO::FETCH_ASSOC))
            {
                $anneeScolaire = AnneeScolaire::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDateDebut($result['DateDebut'])
                                    ->modifierDateFin($result['DateFin'])
									->modifierStatut($result['Statut']);
                $anneeScolaireListe[$result['Id']] = $anneeScolaire;
            }
            return $anneeScolaireListe;
        }
        
        public function existeNom($nomAnneeScolaire) {
            $anneeScolaireExist = false;
            $this->existeNomRequete->execute(array($nomAnneeScolaire));
            $nRows = $this->existeNomRequete->fetchColumn();

            if ($nRows)
            {
                $anneeScolaireExist = true;
            }
            return $anneeScolaireExist;
        }

        public function existeStatut($statutAnneeScolaire) {
            $anneeScolaireExist = false;
            $this->existeStatutRequete->execute(array($statutAnneeScolaire));
            $nRows = $this->existeStatutRequete->fetchColumn();

            if ($nRows)
            {
                $anneeScolaireExist = true;
            }
            return $anneeScolaireExist;
        }
        
        public function existeNouvelle() {
            $anneeScolaireExist = false;
            $this->existeNouvelleRequete->execute();
            $nRows = $this->existeNouvelleRequete->fetchColumn();

            if ($nRows)
            {
                $anneeScolaireExist = true;
            }
            return $anneeScolaireExist;
        }
		
		public function existeAutreNom($nomAnneeScolaire, $idAnneeScolaire) {
			
			$anneeScolaireExist = false;
			
			$this->existeAutreNomRequete->execute(array($nomAnneeScolaire, $idAnneeScolaire));
			
			$nRows = $this->existeAutreNomRequete->fetchColumn();

			if($nRows)
			{
				$anneeScolaireExist = true;
			}
		
			return $anneeScolaireExist;
		}
        
        public function modifierAnneeScolaire($anneeScolaire) { 
            $this->modifierAnneeScolaireRequete->execute(array(
                $anneeScolaire->obtenirNom(), 
                $anneeScolaire->obtenirDateDebut(), 
                $anneeScolaire->obtenirDateFin(),
				$anneeScolaire->obtenirStatut(),
                $anneeScolaire->obtenirId()
            ));
            return $anneeScolaire;
        }
        
        public function fermerAncienneAnneeScolaire() { 
            $this->fermerAncienneAnneeScolaireRequete->execute();
        }

        public function demarrerNouvelleAnneeScolaire() { 
            $this->demarrerNouvelleAnneeScolaireRequete->execute();
        }

		public function construireListeAnneesScolaireRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT Id, Nom, CONVERT(varchar(11), DateDebut, 103) AS DateDebut, CONVERT(varchar(11), DateFin, 103) AS DateFin, Statut, DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM AnneeScolaire WHERE 1=1";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND Id = :id ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND Nom LIKE :nom ";
			}
			if (isset($critere->dateDebut)) {
				$requeteSQL = $requeteSQL . " AND DateDebut = CONVERT(datetime, :dateDebut, 103) ";
			}
			if (isset($critere->dateFin)) {
				$requeteSQL = $requeteSQL . " AND DateFin = CONVERT(datetime, :dateFin, 103) ";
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
			if (isset($critere->dateDebut)) {
				$requete->bindValue(':dateDebut', $critere->dateDebut, PDO::PARAM_STR);
			}
			if (isset($critere->dateFin)) {
				$requete->bindValue(':dateFin', $critere->dateFin, PDO::PARAM_STR);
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

		public function obtenirNombreAnneesScolaireFiltre($critere) {
			$requete = $this->construireListeAnneesScolaireRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeAnneesScolaireFiltre($critere) { 
			$parentListe = array();
			$critere->liste = true;
			$requete = $this->construireListeAnneesScolaireRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$parentListe[$result['Id']] = $this->convertirEnAnneeScolaire($result);
			}
			$requete = null;
			return $parentListe;
		}
		
		private function convertirEnAnneeScolaire($result) {
			return $result == null ? null : AnneeScolaire::create()
                                    ->modifierId($result['Id'])
                                    ->modifierNom($result['Nom'])
                                    ->modifierDateDebut($result['DateDebut'])
                                    ->modifierDateFin($result['DateFin'])
									->modifierStatut($result['Statut']);
		}
    }
?>
