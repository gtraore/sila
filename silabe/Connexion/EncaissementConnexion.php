<?php
	class EncaissementConnexion {

		private $objetConnexion;
		private $obtenirEncaissementParIdRequete;
		private $obtenirEncaissementListeRequete;
		private $modifierEncaissementRequete;
		private $modifierEncaissementSansDateRequete;

		public function __construct() {
			$this->objetConnexion = Connexion::RetounerConnexion();
			
			$this->obtenirEncaissementParIdRequete = $this->objetConnexion->prepare("SELECT Id, IdFacture, Montant, TypePaiement, Apparie, ReferenceExterne, CONVERT(varchar(11), DateReference, 103) AS DateReference, NumeroAnnee, Statut, DateCreation FROM Encaissement WHERE Id = ?");
			
			$this->obtenirEncaissementListeRequete = $this->objetConnexion->prepare("SELECT Id, IdFacture, Montant, TypePaiement, Apparie, ReferenceExterne, CONVERT(varchar(11), DateReference, 103) AS DateReference, NumeroAnnee, Statut, DateCreation FROM Encaissement WHERE Statut = 'actif' ORDER BY DateCreation DESC");
			
			$this->modifierEncaissementRequete = $this->objetConnexion->prepare("UPDATE Encaissement SET TypePaiement = ?, Apparie = ?, ReferenceExterne = ?, DateReference = CONVERT(datetime, ?, 103) WHERE Id = ?");

			$this->modifierEncaissementSansDateRequete = $this->objetConnexion->prepare("UPDATE Encaissement SET TypePaiement = ?, Apparie = ?, ReferenceExterne = ? WHERE Id = ?");
		}

		public function __destruct() {
			$this->objetConnexion = null;
		}

		public function obtenirEncaissementParId($idEncaissement) {
			$encaissement = null;
			$this->obtenirEncaissementParIdRequete->execute(array($idEncaissement));
			$result = $this->obtenirEncaissementParIdRequete->fetch(PDO::FETCH_ASSOC);
			if ($result)
			{
				$encaissement = Encaissement::create()
					->modifierId($result['Id'])
					->modifierIdFacture($result['IdFacture'])
					->modifierMontant($result['Montant'])
					->modifierTypePaiement($result['TypePaiement'])
					->modifierApparie($result['Apparie'])
					->modifierReferenceExterne($result['ReferenceExterne'])
					->modifierDateReference($result['DateReference'])
					->modifierNumeroAnnee($result['NumeroAnnee'])
					->modifierStatut($result['Statut']);
			}
			return $encaissement;
		}

		public function obtenirEncaissementListe() {
			$encaissementListe = array();
			$this->obtenirEncaissementListeRequete->execute();
			while ($result = $this->obtenirEncaissementListeRequete->fetch(PDO::FETCH_ASSOC))
			{
				$encaissement = Encaissement::create()
					->modifierId($result['Id'])
					->modifierIdFacture($result['IdFacture'])
					->modifierMontant($result['Montant'])
					->modifierTypePaiement($result['TypePaiement'])
					->modifierApparie($result['Apparie'])
					->modifierReferenceExterne($result['ReferenceExterne'])
					->modifierDateReference($result['DateReference'])
					->modifierNumeroAnnee($result['NumeroAnnee'])
					->modifierStatut($result['Statut']);
				$encaissementListe[$result['Id']] = $encaissement;
			}
			return $encaissementListe;
		}

		public function modifierEncaissement($encaissement) {
			if($encaissement->obtenirDateReference()){
				$this->modifierEncaissementRequete->execute(array(
					$encaissement->obtenirTypePaiement(),
					$encaissement->obtenirApparie(),
					$encaissement->obtenirReferenceExterne(),
					$encaissement->obtenirDateReference(),
					$encaissement->obtenirId()
				));	
			}
			else{
				$this->modifierEncaissementSansDateRequete->execute(array(
					$encaissement->obtenirTypePaiement(),
					$encaissement->obtenirApparie(),
					$encaissement->obtenirReferenceExterne(),
					$encaissement->obtenirId()
				));	
			}
			return $encaissement;
		}

		public function construireListeEncaissementsRequete($critere) {
			
			if (isset($critere->liste)) {
				$requeteSQL = "SELECT E.Matricule, E.Nom, E.Prenoms, En.Id, En.Montant, En.IdFacture, En.TypePaiement, En.Apparie, En.ReferenceExterne, CONVERT(varchar(11), En.DateReference, 103) AS DateReference, En.NumeroAnnee, En.Statut, En.DateCreation";
			} else {
				$requeteSQL = "SELECT COUNT(*) AS Nombre";
			}
			
			$requeteSQL = $requeteSQL .	" FROM Encaissement En LEFT JOIN Facture F ON En.IdFacture = F.Id LEFT JOIN Eleve E ON F.IdEleve = E.Id WHERE 1=1 AND E.Statut <> 'desinscrit' ";

			if (isset($critere->id)) {
				$requeteSQL = $requeteSQL . " AND En.Id = :id ";
			}
			if (isset($critere->montant)) {
				$requeteSQL = $requeteSQL . " AND Montant = :montant ";
			}
			if (isset($critere->idFacture)) {
				$requeteSQL = $requeteSQL . " AND IdFacture = :idFacture ";
			}
			if (isset($critere->typePaiement)) {
				$requeteSQL = $requeteSQL . " AND TypePaiement = :typePaiement ";
			}
			if (isset($critere->apparie)) {
				$requeteSQL = $requeteSQL . " AND Apparie = :apparie ";
			}
			if (isset($critere->referenceExterne)) {
				$critere->referenceExterne = '%' . $critere->referenceExterne . '%';
				$requeteSQL = $requeteSQL . " AND ReferenceExterne LIKE :referenceExterne ";
			}
			if (isset($critere->dateReference)) {
				$requeteSQL = $requeteSQL . " AND DateReference = :dateReference ";
			}
			if (isset($critere->numeroAnnee)) {
				$critere->numeroAnnee = '%' . $critere->numeroAnnee . '%';
				$requeteSQL = $requeteSQL . " AND NumeroAnnee LIKE :numeroAnnee ";
			}
			if (isset($critere->statut)) {
				$requeteSQL = $requeteSQL . " AND En.Statut = :statut ";
			}
			if (isset($critere->matricule)) {
				$critere->matricule = '%' . $critere->matricule . '%';
				$requeteSQL = $requeteSQL . " AND E.Matricule LIKE :matricule ";
			}
			if (isset($critere->nom)) {
				$critere->nom = '%' . $critere->nom . '%';
				$requeteSQL = $requeteSQL . " AND E.Nom LIKE :nom ";
			}
			if (isset($critere->prenoms)) {
				$critere->prenoms = '%' . $critere->prenoms . '%';
				$requeteSQL = $requeteSQL . " AND E.Prenoms LIKE :prenoms ";
			}
			if (isset($critere->liste)) {
				$requeteSQL = $requeteSQL . " ORDER BY En.DateCreation DESC ";
			}
			if (isset($critere->ligneParPage)) {
				$requeteSQL = $requeteSQL . " OFFSET :poffset ROWS FETCH NEXT :perpage ROWS ONLY";
			}
			
			$requete = $this->objetConnexion->prepare($requeteSQL);

			if (isset($critere->id)) {
				$requete->bindValue(':id', $critere->id, PDO::PARAM_STR);
			}
			if (isset($critere->montant)) {
				$requete->bindValue(':montant', $critere->montant, PDO::PARAM_STR);
			}
			if (isset($critere->idFacture)) {
				$requete->bindValue(':idFacture', $critere->idFacture, PDO::PARAM_STR);
			}
			if (isset($critere->typePaiement)) {
				$requete->bindValue(':typePaiement', $critere->typePaiement, PDO::PARAM_STR);
			}
			if (isset($critere->apparie)) {
				$requete->bindValue(':apparie', $critere->apparie, PDO::PARAM_INT);
			}
			if (isset($critere->referenceExterne)) {
				$requete->bindValue(':referenceExterne', $critere->referenceExterne, PDO::PARAM_STR);
			}
			if (isset($critere->dateReference)) {
				$requete->bindValue(':dateReference', $critere->dateReference, PDO::PARAM_STR);
			}
			if (isset($critere->numeroAnnee)) {
				$requete->bindValue(':numeroAnnee', $critere->numeroAnnee, PDO::PARAM_STR);
			}
			if (isset($critere->statut)) {
				$requete->bindValue(':statut', $critere->statut, PDO::PARAM_STR);
			}
			if (isset($critere->matricule)) {
				$requete->bindValue(':matricule', $critere->matricule, PDO::PARAM_STR);
			}
			if (isset($critere->nom)) {
				$requete->bindValue(':nom', $critere->nom, PDO::PARAM_STR);
			}
			if (isset($critere->prenoms)) {
				$requete->bindValue(':prenoms', $critere->prenoms, PDO::PARAM_STR);
			}
			if (isset($critere->ligneParPage)) {
				$requete->bindValue(':poffset', ($critere->numPage - 1) * $critere->ligneParPage, PDO::PARAM_INT);
				$requete->bindValue(':perpage', $critere->ligneParPage, PDO::PARAM_INT);
			}
			return $requete;
		}

		public function obtenirNombreEncaissementsFiltre($critere) {
			$requete = $this->construireListeEncaissementsRequete($critere, null);
			$requete->execute();
			$result = $requete->fetch(PDO::FETCH_ASSOC);
			$requete = null;
			return $result['Nombre'];
		}
		
		public function obtenirListeEncaissementsFiltre($critere) { 
			$encaissementListe = array();
			$critere->liste = true;
			$requete = $this->construireListeEncaissementsRequete($critere);
			$requete->execute();
			while ($result = $requete->fetch(PDO::FETCH_ASSOC))
			{
				$encaissementListe[$result['Id']] = $this->convertirEnEncaissement($result);
			}
			$requete = null;
			return $encaissementListe;
		}
		
		private function convertirEnEncaissement($result) {
			return $result == null ? null : Encaissement::create()
					->modifierId($result['Id'])
					->modifierIdFacture($result['IdFacture'])
					->modifierMontant($result['Montant'])
					->modifierTypePaiement($result['TypePaiement'])
					->modifierApparie($result['Apparie'])
					->modifierReferenceExterne($result['ReferenceExterne'])
					->modifierDateReference($result['DateReference'])
					->modifierNumeroAnnee($result['NumeroAnnee'])
					->modifierStatut($result['Statut'])
					->modifierMatricule($result['Matricule'])
					->modifierNom($result['Nom'])
					->modifierPrenoms($result['Prenoms']);
		}
	}
?>
