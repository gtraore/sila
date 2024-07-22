<?php
	header("Access-Control-Allow-Origin: *");
	require("../config.php");
	require("../Modele/Utilisateur.php");
    require("../Modele/Personnel.php");
	require("../Modele/Dossier.php");
	require("../Modele/Fichier.php");
	require("../Modele/RevisionFichier.php");
    require("../Modele/AnneeScolaire.php");
    require("../Modele/Eleve.php");
    require("../Modele/Parent.php");
	require("../Modele/Section.php");
	require("../Modele/Niveau.php");
	require("../Modele/Professeur.php");
	require("../Modele/Classe.php");
	require("../Modele/Frais.php");
	require("../Modele/RelationParentEleve.php");
	require("../Modele/HistoriqueScolarite.php");
	require("../Modele/FicheSante.php");
	require("../Modele/Encaissement.php");
	
	require("../Connexion/Connexion.php");
    require("../Connexion/UtilisateurConnexion.php");
    require("../Connexion/PersonnelConnexion.php");
	require("../Connexion/DossierConnexion.php");
	require("../Connexion/FichierConnexion.php");
	require("../Connexion/RevisionFichierConnexion.php");
    require("../Connexion/AnneeScolaireConnexion.php");
    require("../Connexion/EleveConnexion.php");
    require("../Connexion/ParentConnexion.php");
	require("../Connexion/SectionConnexion.php");
	require("../Connexion/NiveauConnexion.php");
	require("../Connexion/ProfesseurConnexion.php");
	require("../Connexion/ClasseConnexion.php");
	require("../Connexion/FraisConnexion.php");
	require("../Connexion/SystemeConnexion.php");
	require("../Connexion/EncaissementConnexion.php");
	
    require("../Gestionnaire/NotificationGestionnaire.php");
    require("../Gestionnaire/PersonnelGestionnaire.php");
	require("../Gestionnaire/DossierGestionnaire.php");
	require("../Gestionnaire/FichierGestionnaire.php");
	require("../Gestionnaire/AnneeScolaireGestionnaire.php");
    require("../Gestionnaire/EleveGestionnaire.php");
	require("../Gestionnaire/ParentGestionnaire.php");
	require("../Gestionnaire/SectionGestionnaire.php");
	require("../Gestionnaire/NiveauGestionnaire.php");
	require("../Gestionnaire/ProfesseurGestionnaire.php");
	require("../Gestionnaire/ClasseGestionnaire.php");
	require("../Gestionnaire/FraisGestionnaire.php");
	require("../Gestionnaire/SystemeGestionnaire.php");
	require("../Gestionnaire/EncaissementGestionnaire.php");

	require("../Helpers/JwtHelper.php");
	require("../Helpers/Logger.php");
	require("./RecaptchaValidation.php");

	if($_SERVER["REQUEST_METHOD"] == "POST")
	{
		if(!empty($_POST['service']))
		{
			if($_POST['service'] == 'televerserFichier')
			{
				TeleverserFichier();
			}
		}
		else
		{
			$json = file_get_contents('php://input');
			$obj = json_decode(base64_decode($json));

			Logger::logInfo("IP=".Logger::obtenirAdresseIP()."|service=".$obj->service);

			if (isset($obj->cleSecurite))
			{
				try 
				{
					$decoded = decodeAccessToken($obj->cleSecurite);
					$id = $decoded->id;
					$utilisateurId = $decoded->userId;
					$userType = $decoded->userType;

					Logger::logInfo("User=".$utilisateurId."|service=".$obj->service);

					if ($userType == 'staff') 
					{
						if(strip_tags($obj->service) == 'creerPersonnel')
						{
							CreerComptePersonnel(strip_tags($obj->nom), strip_tags($obj->prenom), strip_tags($obj->email), strip_tags($obj->motDePasse), strip_tags($obj->identifiant), strip_tags($obj->acces));
						}
						else if(strip_tags($obj->service) == 'modifierPersonnel')
						{
							ModifierPersonnel(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->prenom), strip_tags($obj->email), strip_tags($obj->identifiant), strip_tags($obj->acces), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'obtenirListePersonnel')
						{
							ObtenirListePersonnel();
						}
						else if(strip_tags($obj->service) == 'obtenirListePersonnelInactif')
						{
							ObtenirListePersonnelInactif();
						}
						else if(strip_tags($obj->service) == 'modifierMDPPersonnel')
						{
							ModifierMDPPersonnel($id, strip_tags($obj->motDePasseActuel), strip_tags($obj->nouveauMotDePasse));
						}
						else if(strip_tags($obj->service) == 'obtenirPersonnel')
						{
							ObtenirPersonnel($obj->id);
						}
						else if(strip_tags($obj->service) == 'creerDossier')
						{
							CreerDossier(strip_tags($obj->nom), strip_tags($obj->idDossier), strip_tags($obj->lien));
						}
						else if(strip_tags($obj->service) == 'modifierDossier')
						{
							ModifierDossier(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->idDossier));
						}
						else if(strip_tags($obj->service) == 'supprimerDossier')
						{
							SupprimerDossier(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirDossier')
						{
							ObtenirDossier(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeDossiersRacine')
						{
							ObtenirListeDossiersRacine(strip_tags($obj->acces));
						}
						else if(strip_tags($obj->service) == 'obtenirListeDossiersParDossier')
						{
							ObtenirListeDossiersParDossier(strip_tags($obj->idDossier));
						}
						else if(strip_tags($obj->service) == 'obtenirListeDossiersParent')
						{
							ObtenirListeDossiersParent(strip_tags($obj->idDossier));
						}
						else if(strip_tags($obj->service) == 'rechercheDossierParNom')
						{
							RechercheDossierParNom(strip_tags($obj->idDossier), strip_tags($obj->nom));
						}
						else if(strip_tags($obj->service) == 'rechercheDossierRacineParNom')
						{
							RechercheDossierRacineParNom(strip_tags($obj->nom));
						}
						else if(strip_tags($obj->service) == 'obtenirListeDossiers')
						{
							ObtenirListeDossiers();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreDossiersFiltre')
						{
							ObtenirNombreDossiersFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeDossiersFiltre')
						{
							ObtenirListeDossiersFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'creerFichier')
						{
							CreerFichier(strip_tags($obj->nom), strip_tags($obj->description), strip_tags($obj->idDossier), strip_tags($obj->lien));
						}
						else if(strip_tags($obj->service) == 'modifierFichier')
						{
							ModifierFichier(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->description), strip_tags($obj->idDossier));
						}
						else if(strip_tags($obj->service) == 'supprimerFichier')
						{
							SupprimerFichier(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirFichier')
						{
							ObtenirFichier(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'telechargerFichier')
						{
							TelechargerFichier(strip_tags($obj->lien));
						}
						else if(strip_tags($obj->service) == 'obtenirListeRevisionsFichierParFichier')
						{
							ObtenirListeRevisionsFichierParFichier(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'ajouterVersionFichier')
						{
							AjouterVersionFichier(strip_tags($obj->id), strip_tags($obj->lien));
						}
						else if(strip_tags($obj->service) == 'supprimerVersionFichier')
						{
							SupprimerVersionFichier(strip_tags($obj->id), strip_tags($obj->numero));
						}
						else if(strip_tags($obj->service) == 'obtenirListeFichiersParDossier')
						{
							ObtenirListeFichiersParDossier(strip_tags($obj->idDossier));
						}
						else if(strip_tags($obj->service) == 'rechercheFichierParNom')
						{
							RechercheFichierParNom(strip_tags($obj->idDossier), strip_tags($obj->nom));
						}
						else if(strip_tags($obj->service) == 'obtenirListeFichiers')
						{
							ObtenirListeFichiers();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreFichiersFiltre')
						{
							ObtenirNombreFichiersFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeFichiersFiltre')
						{
							ObtenirListeFichiersFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'creerAnneeScolaire')
						{
							CreerAnneeScolaire(strip_tags($obj->nom), strip_tags($obj->dateDebut), strip_tags($obj->dateFin));
						}
						else if(strip_tags($obj->service) == 'modifierAnneeScolaire')
						{
							ModifierAnneeScolaire(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->dateDebut), strip_tags($obj->dateFin), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'demarrerAnneeScolaire')
						{
							DemarrerAnneeScolaire(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'fermerAnneeScolaire')
						{
							FermerAnneeScolaire(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirAnneeScolaire')
						{
							ObtenirAnneeScolaire(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeAnneeScolaires')
						{
							ObtenirListeAnneeScolaires();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreAnneesScolaireFiltre')
						{
							ObtenirNombreAnneesScolaireFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeAnneesScolaireFiltre')
						{
							ObtenirListeAnneesScolaireFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeAnneeScolairesPourSelection')
						{
							ObtenirListeAnneeScolairesPourSelection();
						}
						else if(strip_tags($obj->service) == 'creerEleve')
						{
							CreerEleve(strip_tags($obj->nom), strip_tags($obj->prenoms), strip_tags($obj->sexe), strip_tags($obj->dateNaissance), strip_tags($obj->lieuNaissance), strip_tags($obj->villeNaissance), strip_tags($obj->nationalite), strip_tags($obj->secondeNationalite), strip_tags($obj->reductionBoursiere), strip_tags($obj->idNiveau), strip_tags($obj->classeActuelle), strip_tags($obj->nomPrenomsContactUrgence), strip_tags($obj->telephoneContactUrgence), strip_tags($obj->nomNiveau), strip_tags($obj->forcerAjout));
						}
						else if(strip_tags($obj->service) == 'importerEleve')
						{
							ImporterEleve(strip_tags($obj->matricule), strip_tags($obj->nom), strip_tags($obj->prenoms), strip_tags($obj->sexe), strip_tags($obj->dateNaissance), strip_tags($obj->villeNaissance), strip_tags($obj->lieuNaissance), strip_tags($obj->nationalite), strip_tags($obj->nomNiveau), strip_tags($obj->nomsPere), strip_tags($obj->nationalitePere), strip_tags($obj->professionPere), strip_tags($obj->contactPere), strip_tags($obj->nomsMere), strip_tags($obj->nationaliteMere), strip_tags($obj->professionMere), strip_tags($obj->contactMere), strip_tags($obj->reductionBoursiere), strip_tags($obj->statut), strip_tags($obj->nomPrenomsContactUrgence), strip_tags($obj->telephoneContactUrgence), strip_tags($obj->secondeNationalite), strip_tags($obj->nomClasse), strip_tags($obj->nomAnnee), strip_tags($obj->forcerAjout));
						}
						else if(strip_tags($obj->service) == 'modifierEleve')
						{
							ModifierEleve(strip_tags($obj->id), strip_tags($obj->matricule), strip_tags($obj->nom), strip_tags($obj->prenoms), strip_tags($obj->sexe), strip_tags($obj->dateNaissance), strip_tags($obj->lieuNaissance), strip_tags($obj->villeNaissance), strip_tags($obj->nationalite), strip_tags($obj->secondeNationalite), strip_tags($obj->reductionBoursiere), strip_tags($obj->idNiveau), strip_tags($obj->classeActuelle), strip_tags($obj->statut), strip_tags($obj->nomPrenomsContactUrgence), strip_tags($obj->telephoneContactUrgence), strip_tags($obj->repriseNiveau));
						}
						else if(strip_tags($obj->service) == 'obtenirEleve')
						{
							ObtenirEleve(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeEleves')
						{
							ObtenirListeEleves();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreElevesFiltre')
						{
							ObtenirNombreElevesFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeElevesFiltre')
						{
							ObtenirListeElevesFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirNombreElevesAAffecter')
						{
							ObtenirNombreElevesAAffecter($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeElevesAffectes')
						{
							obtenirListeElevesAffectes($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeElevesAAffecter')
						{
							ObtenirListeElevesAAffecter($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeElevesAvecAbonnement')
						{
							ObtenirListeElevesAvecAbonnement($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeElevesSansAbonnement')
						{
							ObtenirListeElevesSansAbonnement($obj);
						}
						else if(strip_tags($obj->service) == 'creerParent')
						{
							CreerParent(strip_tags($obj->nom), strip_tags($obj->prenoms), strip_tags($obj->nationalite), strip_tags($obj->profession), strip_tags($obj->adresse), strip_tags($obj->telephonePortable), strip_tags($obj->telephoneFixe), strip_tags($obj->email), strip_tags($obj->idEleve), strip_tags($obj->typeRelation));
						}
						else if(strip_tags($obj->service) == 'modifierParent')
						{
							ModifierParent(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->prenoms), strip_tags($obj->nationalite), strip_tags($obj->profession), strip_tags($obj->adresse), strip_tags($obj->telephonePortable), strip_tags($obj->telephoneFixe), strip_tags($obj->email), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'obtenirParent')
						{
							ObtenirParent(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeParents')
						{
							ObtenirListeParents();
						}
						else if(strip_tags($obj->service) == 'obtenirListeInactifParents')
						{
							ObtenirListeInactifParents();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreParentsFiltre')
						{
							ObtenirNombreParentsFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeParentsFiltre')
						{
							ObtenirListeParentsFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'creerSection')
						{
							CreerSection(strip_tags($obj->nom), strip_tags($obj->description));
						}
						else if(strip_tags($obj->service) == 'modifierSection')
						{
							ModifierSection(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->description), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'obtenirSection')
						{
							ObtenirSection(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeSections')
						{
							ObtenirListeSections();
						}
						else if(strip_tags($obj->service) == 'obtenirListeInactifSections')
						{
							ObtenirListeInactifSections();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreSectionsFiltre')
						{
							ObtenirNombreSectionsFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeSectionsFiltre')
						{
							ObtenirListeSectionsFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'creerNiveau')
						{
							CreerNiveau(strip_tags($obj->nom), strip_tags($obj->description), strip_tags($obj->idSection));
						}
						else if(strip_tags($obj->service) == 'modifierNiveau')
						{
							ModifierNiveau(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->description), strip_tags($obj->idSection), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'obtenirNiveau')
						{
							ObtenirNiveau(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeNiveaux')
						{
							ObtenirListeNiveaux();
						}
						else if(strip_tags($obj->service) == 'obtenirListeInactifNiveaux')
						{
							ObtenirListeInactifNiveaux();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreNiveauxFiltre')
						{
							ObtenirNombreNiveauxFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeNiveauxFiltre')
						{
							ObtenirListeNiveauxFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'creerProfesseur')
						{
							CreerProfesseur(strip_tags($obj->prenoms), strip_tags($obj->nom), strip_tags($obj->mobilite), strip_tags($obj->discipline), strip_tags($obj->idSection), strip_tags($obj->idNiveau), strip_tags($obj->nomSection));
						}
						else if(strip_tags($obj->service) == 'obtenirProfesseur')
						{
							ObtenirProfesseur(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'modifierProfesseur')
						{
							ModifierProfesseur(strip_tags($obj->id), strip_tags($obj->prenoms), strip_tags($obj->nom), strip_tags($obj->mobilite), strip_tags($obj->discipline), strip_tags($obj->idSection), strip_tags($obj->idNiveau), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'obtenirListeProfesseurs')
						{
							ObtenirListeProfesseurs();
						}
						else if(strip_tags($obj->service) == 'obtenirListeInactifProfesseurs')
						{
							ObtenirListeInactifProfesseurs();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreProfesseursFiltre')
						{
							ObtenirNombreProfesseursFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeProfesseursFiltre')
						{
							ObtenirListeProfesseursFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'creerClasse')
						{
							CreerClasse(strip_tags($obj->nom), strip_tags($obj->description), strip_tags($obj->idAnneeScolaire), strip_tags($obj->idNiveau), strip_tags($obj->capacite), strip_tags($obj->idProfesseur), strip_tags($obj->nomAnneeScolaire), strip_tags($obj->nomNiveau), strip_tags($obj->nomProfesseur));
						}
						else if(strip_tags($obj->service) == 'modifierClasse')
						{
							ModifierClasse(strip_tags($obj->id), strip_tags($obj->nom), strip_tags($obj->description), strip_tags($obj->idAnneeScolaire), strip_tags($obj->idNiveau), strip_tags($obj->capacite), strip_tags($obj->idProfesseur), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'obtenirClasse')
						{
							ObtenirClasse(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeClasses')
						{
							ObtenirListeClasses();
						}
						else if(strip_tags($obj->service) == 'obtenirListeInactifClasses')
						{
							ObtenirListeInactifClasses();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreClassesFiltre')
						{
							ObtenirNombreClassesFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeClassesFiltre')
						{
							ObtenirListeClassesFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeClassesPourSelection')
						{
							ObtenirListeClassesPourSelection(strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'creerFrais')
						{
							CreerFrais(strip_tags($obj->type), strip_tags($obj->nom), strip_tags($obj->montant), strip_tags($obj->frequence), strip_tags($obj->idSection), strip_tags($obj->idNiveau), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'modifierFrais')
						{
							ModifierFrais(strip_tags($obj->id), strip_tags($obj->type), strip_tags($obj->nom), strip_tags($obj->montant), strip_tags($obj->frequence), strip_tags($obj->idSection), strip_tags($obj->idNiveau), strip_tags($obj->idAnneeScolaire), strip_tags($obj->statut));
						}
						else if(strip_tags($obj->service) == 'obtenirFrais')
						{
							ObtenirFrais(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeFrais')
						{
							ObtenirListeFrais();
						}
						else if(strip_tags($obj->service) == 'obtenirListeInactifFrais')
						{
							ObtenirListeInactifFrais();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreFraisFiltre')
						{
							ObtenirNombreFraisFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeFraisFiltre')
						{
							ObtenirListeFraisFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeFraisPourSelection')
						{
							ObtenirListeFraisPourSelection();
						}
						else if(strip_tags($obj->service) == 'obtenirFraisPourEleve')
						{
							ObtenirFraisPourEleve(strip_tags($obj->idFrais), strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'obtenirListeFraisPourEleve')
						{
							ObtenirListeFraisPourEleve(strip_tags($obj->listeFrais), strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'obtenirListeFraisParEleve')
						{
							ObtenirListeFraisParEleve(strip_tags($obj->idEleve), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'modifierRelationPourParent')
						{
							ModifierRelationPourParent(strip_tags($obj->idParent), strip_tags($obj->listeRelations));
						}
						else if(strip_tags($obj->service) == 'modifierRelationPourEleve')
						{
							ModifierRelationPourEleve(strip_tags($obj->idEleve), strip_tags($obj->listeRelations));
						}
						else if(strip_tags($obj->service) == 'obtenirRelationsPourParent')
						{
							ObtenirRelationsPourParent(strip_tags($obj->idParent));
						}
						else if(strip_tags($obj->service) == 'obtenirRelationsPourEleve')
						{
							ObtenirRelationsPourEleve(strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'obtenirFratriePourEleve')
						{
							ObtenirFratriePourEleve(strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'obtenirListeElevesPourParent')
						{
							ObtenirListeElevesPourParent(strip_tags($obj->idParent));
						}
						else if(strip_tags($obj->service) == 'obtenirListeParentsPourEleve')
						{
							ObtenirListeParentsPourEleve(strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'obtenirInscriptionsParClasse')
						{
							ObtenirInscriptionsParClasse(strip_tags($obj->idClasse));
						}
						else if(strip_tags($obj->service) == 'modifierInscriptionsParClasse')
						{
							ModifierInscriptionsParClasse(strip_tags($obj->idClasse), strip_tags($obj->listeAffectations), strip_tags($obj->listeDesaffectations));
						}
						else if(strip_tags($obj->service) == 'modifierInscriptionsMass')
						{
							ModifierInscriptionsMass(strip_tags($obj->matricule), strip_tags($obj->idClasse), strip_tags($obj->classeActuelle), strip_tags($obj->nomAnnee), strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'obtenirAbonnementsParFrais')
						{
							ObtenirAbonnementsParFrais(strip_tags($obj->idFrais));
						}
						else if(strip_tags($obj->service) == 'modifierAbonnementParFrais')
						{
							ModifierAbonnementParFrais(strip_tags($obj->idFrais), strip_tags($obj->listeAffectations), strip_tags($obj->listeDesaffectations));
						}
						else if(strip_tags($obj->service) == 'encaisserFrais')
						{
							EncaisserFrais(strip_tags($obj->idEleve), strip_tags($obj->idFacture), strip_tags($obj->montant), strip_tags($obj->typePaiement), strip_tags($obj->referenceExterne), strip_tags($obj->dateReference), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'encaisserPlusieursFrais')
						{
							EncaisserPlusieursFrais(strip_tags($obj->idEleve), strip_tags($obj->idsFrais), strip_tags($obj->montant), strip_tags($obj->typePaiement), strip_tags($obj->referenceExterne), strip_tags($obj->dateReference), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'rembourserFrais')
						{
							RembourserFrais(strip_tags($obj->idEleve), strip_tags($obj->idFacture), strip_tags($obj->montant), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'modifierEncaissementFrais')
						{
							ModifierEncaissementFrais(strip_tags($obj->montant), strip_tags($obj->typePaiement), strip_tags($obj->referenceExterne), strip_tags($obj->dateReference), strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'modifierRemboursementFrais')
						{
							ModifierRemboursementFrais(strip_tags($obj->montant), strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirListeTransactionsParEleve')
						{
							ObtenirListeTransactionsParEleve(strip_tags($obj->idEleve), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'ajouterHistoriqueScolarite')
						{
							AjouterHistoriqueScolarite(strip_tags($obj->idEleve), strip_tags($obj->nomEtablissement), strip_tags($obj->anneeDebut), strip_tags($obj->anneeFin), strip_tags($obj->section), strip_tags($obj->niveau));
						}
						else if(strip_tags($obj->service) == 'obtenirHistoriqueScolarite')
						{
							ObtenirHistoriqueScolarite(strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'modifierHistoriqueScolarite')
						{
							ModifierHistoriqueScolarite(strip_tags($obj->idEleve), strip_tags($obj->nomEtablissement), strip_tags($obj->anneeDebut), strip_tags($obj->anneeFin), strip_tags($obj->section), strip_tags($obj->niveau), strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'supprimerHistoriqueScolarite')
						{
							SupprimerHistoriqueScolarite(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirFicheSante')
						{
							ObtenirFicheSante(strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'modifierFicheSante')
						{
							ModifierFicheSante(strip_tags($obj->id), strip_tags($obj->idEleve), strip_tags($obj->poids), strip_tags($obj->taille), strip_tags($obj->problemesMedicauxFamille), strip_tags($obj->difficultesEnfance), strip_tags($obj->crisesPaludisme), strip_tags($obj->difficultesParticulieresActuelles), strip_tags($obj->traitementMedicalActuel), strip_tags($obj->medecineTraditionnelle), strip_tags($obj->interventionsChirurgicales), strip_tags($obj->maladiesAnterieures), strip_tags($obj->allergiesMedicaments), strip_tags($obj->allergiesAliments), strip_tags($obj->autresAllergies), strip_tags($obj->vaccinationsEffectuees), strip_tags($obj->nomCompletMedecin), strip_tags($obj->adresseMedecin), strip_tags($obj->telephoneMedecin), strip_tags($obj->etablissementSoinsSouhaite));
						}
						else if(strip_tags($obj->service) == 'obtenirEtatFinancier')
						{
							ObtenirEtatFinancier($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirDonneesGraphiqueParSection')
						{
							ObtenirDonneesGraphiqueParSection(strip_tags($obj->idSection), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'obtenirDonneesGraphiqueParNiveau')
						{
							ObtenirDonneesGraphiqueParNiveau(strip_tags($obj->idNiveau), strip_tags($obj->idSection), strip_tags($obj->idAnneeScolaire));
						}
						else if(strip_tags($obj->service) == 'obtenirListeNiveauxParSection')
						{
							ObtenirListeNiveauxParSection(strip_tags($obj->idSection));
						}
						else if(strip_tags($obj->service) == 'obtenirListeNiveauxAAffecter')
						{
							ObtenirListeNiveauxAAffecter(strip_tags($obj->idNiveau));
						}
						else if(strip_tags($obj->service) == 'obtenirListeFraisParSection')
						{
							ObtenirListeFraisParSection(strip_tags($obj->idSection));
						}
						else if(strip_tags($obj->service) == 'obtenirListeFraisParNiveau')
						{
							ObtenirListeFraisParNiveau(strip_tags($obj->idNiveau), strip_tags($obj->idSection));
						}
						else if(strip_tags($obj->service) == 'desinscrireEleve')
						{
							DesinscrireEleve($utilisateurId, strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'commencerInscriptionEleve')
						{
							CommencerInscriptionEleve(strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'obtenirListeClassesParSection')
						{
							ObtenirListeClassesParSection(strip_tags($obj->idSection));
						}
						else if(strip_tags($obj->service) == 'obtenirListeClassesParNiveau')
						{
							ObtenirListeClassesParNiveau(strip_tags($obj->idNiveau));
						}
						else if(strip_tags($obj->service) == 'modifierConfigurationSysteme')
						{
							ModifierConfigurationSysteme($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirConfigurationSysteme')
						{
							ObtenirConfigurationSysteme();
						}
						else if(strip_tags($obj->service) == 'reglerToutesLesFactures')
						{
							ReglerToutesLesFactures();
						}
						else if(strip_tags($obj->service) == 'repartirCredit')
						{
							RepartirCredit(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'obtenirRapportElevesParSection')
						{
							ObtenirRapportElevesParSection($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirRapportElevesParNiveaux')
						{
							ObtenirRapportElevesParNiveaux($obj);
						}
						else if(strip_tags($obj->service) == 'supprimerEleve')
						{
							SupprimerEleve(strip_tags($obj->identifiant), strip_tags($obj->motDePasse), strip_tags($obj->idEleve));
						}
						else if(strip_tags($obj->service) == 'supprimerParent')
						{
							SupprimerParent(strip_tags($obj->identifiant), strip_tags($obj->motDePasse), strip_tags($obj->idParent));
						}
						else if(strip_tags($obj->service) == 'supprimerProfesseur')
						{
							SupprimerProfesseur(strip_tags($obj->identifiant), strip_tags($obj->motDePasse), strip_tags($obj->idProfesseur));
						}
						else if(strip_tags($obj->service) == 'obtenirEncaissement')
						{
							ObtenirEncaissement(strip_tags($obj->id));
						}
						else if(strip_tags($obj->service) == 'modifierEncaissement')
						{
							ModifierEncaissement(strip_tags($obj->id), strip_tags($obj->typePaiement), strip_tags($obj->apparie), strip_tags($obj->referenceExterne), strip_tags($obj->dateReference));
						}
						else if(strip_tags($obj->service) == 'obtenirListeEncaissements')
						{
							ObtenirListeEncaissements();
						}
						else if(strip_tags($obj->service) == 'obtenirNombreEncaissementsFiltre')
						{
							ObtenirNombreEncaissementsFiltre($obj);
						}
						else if(strip_tags($obj->service) == 'obtenirListeEncaissementsFiltre')
						{
							ObtenirListeEncaissementsFiltre($obj);
						}
					}
					else {
						throw new Exception('API authorization denied');
					}
				}
				catch (Exception $e) {
					Logger::logError('Caught exception: '.$e);
				    http_response_code(401);
				    echo json_encode(array(
				        "message" => "Access denied.",
				        "error" => $e->getMessage()
				    ));
				}
			}
			else if(strip_tags($obj->service) == 'connecter')
			{
				ConnecterPersonnel(strip_tags($obj->identifiant), strip_tags($obj->motDePasse), strip_tags($obj->response));
			}
			else if(strip_tags($obj->service) == 'recupererMotDePasse')
			{
				RecupererMotDePasse(strip_tags($obj->identifiant), strip_tags($obj->email));
			}
			else if(strip_tags($obj->service) == 'creerPersonnel')
			{
				CreerComptePersonnel(strip_tags($obj->nom), strip_tags($obj->prenom), strip_tags($obj->email), strip_tags($obj->motDePasse), strip_tags($obj->identifiant), strip_tags($obj->acces));
			}
			else {
				http_response_code(400);
			    echo json_encode(array(
			        "message" => "No Service found",
			    ));
			}
		}
    }
	
	function CreerComptePersonnel($Nom, $Prenom, $Email, $MotDePasse, $Identifiant, $Acces)
    {
        try
        {
			$reponse = array();
			
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			if($personnelGestionnaire->existeEmail($Email))
			{
				$reponse['message'] = "Email déjà existant";
			}
			else if($personnelGestionnaire->existeIdentifiant($Identifiant))
			{
				$reponse['message'] = "Identifiant déjà existant";
			}
			else
			{
				$personnel = new Personnel("","","","","","","","","");
				
				if($MotDePasse == "aDeterminer")
				{
					$notificationGestionnaire = new NotificationGestionnaire();
					$MotDePasse = $notificationGestionnaire->genererCaracteresAleatoires(9, false, 'luds');
					
					$destinataire = $Email;
					$sujet = "Création de compte";
					$corps = "Bonjour " . $Prenom . " " . $Nom . ",<br><br>Un nouveau compte a été créé pour vous. Vos informations de connexion sont les suivantes :<br><br>Identifiant : " . $Identifiant . "<br>Mot de passe temporaire : " . $MotDePasse . "<br><br>N'oubliez pas de changer votre mot de passe lors de la première connexion.<br><br>L'équipe de support,";
					
					$notificationGestionnaire->envoyerEmail($destinataire, $sujet, $corps);
					
					$notificationGestionnaire = null;
				}
				
				$personnel->modifierNom($Nom);
				$personnel->modifierPrenom($Prenom);
				$personnel->modifierEmail($Email);
				$personnel->modifierMotDePasse($MotDePasse);
				$personnel->modifierStatut("actif");
				$personnel->modifierIdentifiant($Identifiant);
				$personnel->modifierAcces($Acces);
				
				$personnel = $personnelGestionnaire->creerPersonnel($personnel);
				
				$reponse['id'] = $personnel->obtenirId();
				$reponse['name'] = $personnel->obtenirNom();
				$reponse['firstname'] = $personnel->obtenirPrenom();
				$reponse['email'] = $personnel->obtenirEmail();
				$reponse['status'] = $personnel->obtenirStatut();
				$reponse['identifier'] = $personnel->obtenirIdentifiant();
				$reponse['access'] = $personnel->obtenirAcces();
			}
			
			$personnelGestionnaire = null;
			
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierPersonnel($Id, $Nom, $Prenom, $Email, $Identifiant, $Acces, $Statut)
    {
        try
        {
			$reponse = array();
			
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			$personnelPourIdUtilisateur = $personnelGestionnaire->obtenirPersonnelParId($Id);
			
			if($personnelGestionnaire->existeAutreEmail($Email, $personnelPourIdUtilisateur->obtenirIdUtilisateur()))
			{
				$reponse['message'] = "Email déjà existant";
			}
			else if($personnelGestionnaire->existeAutreIdentifiant($Identifiant, $Id))
			{
				$reponse['message'] = "Identifiant déjà existant";
			}
			else
			{
				$personnel = $personnelGestionnaire->obtenirPersonnelParId($Id);
			
				$personnel->modifierNom($Nom);
				$personnel->modifierPrenom($Prenom);
				$personnel->modifierEmail($Email);
				$personnel->modifierIdentifiant($Identifiant);
				$personnel->modifierAcces($Acces);
				$personnel->modifierStatut($Statut);
				
				$personnel = $personnelGestionnaire->modifierPersonnel($personnel);
				
				$reponse['id'] = $personnel->obtenirId();
				$reponse['name'] = $personnel->obtenirNom();
				$reponse['firstname'] = $personnel->obtenirPrenom();
				$reponse['email'] = $personnel->obtenirEmail();
				$reponse['status'] = $personnel->obtenirStatut();
				$reponse['identifier'] = $personnel->obtenirIdentifiant();
				$reponse['access'] = $personnel->obtenirAcces();
			}
			
			$personnelGestionnaire = null;
			
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
        
    function ObtenirListePersonnel()
    {
        try
        {
			$listePersonnel = array();
			
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			$listeIntermediaire = $personnelGestionnaire->obtenirListePersonnel('actif');
			
			foreach ($listeIntermediaire as $personnel){
				$personnelInfo = array();
				$personnelInfo['id'] = $personnel->obtenirId();
				$personnelInfo['name'] = $personnel->obtenirNom();
				$personnelInfo['firstname'] = $personnel->obtenirPrenom();
				$personnelInfo['email'] = $personnel->obtenirEmail();
				$personnelInfo['status'] = $personnel->obtenirStatut();
				$personnelInfo['identifier'] = $personnel->obtenirIdentifiant();
				$personnelInfo['access'] = $personnel->obtenirAcces();
				
				$listePersonnel[$personnel->obtenirId()] = $personnelInfo;
			}
			
			$personnelGestionnaire = null;
			
			echo json_encode($listePersonnel, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
        
    function ObtenirListePersonnelInactif()
    {
        try
        {
			$listePersonnel = array();
			
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			$listeIntermediaire = $personnelGestionnaire->obtenirListePersonnel('inactif');
			
			foreach ($listeIntermediaire as $personnel){
				$personnelInfo = array();
				$personnelInfo['id'] = $personnel->obtenirId();
				$personnelInfo['name'] = $personnel->obtenirNom();
				$personnelInfo['firstname'] = $personnel->obtenirPrenom();
				$personnelInfo['email'] = $personnel->obtenirEmail();
				$personnelInfo['status'] = $personnel->obtenirStatut();
				$personnelInfo['identifier'] = $personnel->obtenirIdentifiant();
				$personnelInfo['access'] = $personnel->obtenirAcces();
				
				$listePersonnel[$personnel->obtenirId()] = $personnelInfo;
			}
			
			$personnelGestionnaire = null;
			
			echo json_encode($listePersonnel, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierMDPPersonnel($Id, $MotDePasseActuel, $NouveauMotDePasse)
    {
        try
        {
			$reponse = array();
			
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			$personnel = $personnelGestionnaire->obtenirPersonnelParId($Id);
			
			if(password_verify($MotDePasseActuel, $personnel->obtenirMotDePasse()))
			{
				$personnel->modifierMotDePasse($NouveauMotDePasse);
				
				$personnel = $personnelGestionnaire->modifierPersonnelAvecMDP($personnel);
				
				$reponse['id'] = $personnel->obtenirId();
			}
			else
			{
				$reponse['message'] = "Le mot de passe saisi est incorrect";
			}
			
			$personnelGestionnaire = null;
			
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirPersonnel($id)
    {
        try
        {
			$reponse = array();
			
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			$personnel = $personnelGestionnaire->obtenirPersonnelParId($id);
	
			$reponse['id'] = $personnel->obtenirId();
			$reponse['name'] = $personnel->obtenirNom();
			$reponse['firstname'] = $personnel->obtenirPrenom();
			$reponse['email'] = $personnel->obtenirEmail();
			$reponse['status'] = $personnel->obtenirStatut();
			$reponse['identifier'] = $personnel->obtenirIdentifiant();
			$reponse['access'] = $personnel->obtenirAcces();
			
			$personnelGestionnaire = null;
	
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ConnecterPersonnel($Identifiant, $MotDePasse, $Response)
    {
        try
        {
			$reponse = array();
			//$recaptchaResultat = json_decode(ReCaptchaValidator::validate($Response), true);
			//if ($recaptchaResultat['success'] && $recaptchaResultat['score'] > 0.5 &&
        		//$recaptchaResultat['action'] == 'login') {

				$personnelGestionnaire = new PersonnelGestionnaire();
				$personnel = $personnelGestionnaire->obtenirPersonnelParIdentifiant($Identifiant);
				
				if($personnel == null)
				{
					$reponse['message'] = "Données de connexion incorrectes";
				}
				else
				{
					if(password_verify($MotDePasse, $personnel->obtenirMotDePasse()))
					{
						//InitialiserSatutNational();
						//InitialiserListeElevesSansClasse();
						//CorrigerFacturation();
						//CorrigerFactures();
						//CorrigerClasses();
						$reponse['id'] = $personnel->obtenirIdentifiant();
						$reponse['name'] = $personnel->obtenirNom();
						$reponse['firstname'] = $personnel->obtenirPrenom();
						$reponse['email'] = $personnel->obtenirEmail();
						$reponse['status'] = $personnel->obtenirStatut();
						$token = encodeAccessToken($personnel->obtenirId(), 
							$personnel->obtenirIdUtilisateur(), 'staff', $personnel->obtenirAcces(), null);
						$reponse['accessToken'] = $token['accessToken'];
						$reponse['expirationTime'] = $token['expirationTime'];
					}
					else
					{
						$reponse['message'] = "Données de connexion incorrectes";
					}
				}
				$personnelGestionnaire = null;
			//} else {
				//$reponse['message'] = "Recaptcha challenge failed";
			//}
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function RecupererMotDePasse($Identifiant, $Email)
	{
        try
        {
			$reponse = array();
			
			$personnelGestionnaire = new PersonnelGestionnaire();
			$notificationGestionnaire = new NotificationGestionnaire();
			
			$personnel = $personnelGestionnaire->obtenirPersonnelParIdentifiant($Identifiant);
			
			if($personnel == null)
			{
				$reponse['message'] = "L'identifiant rentré est inexistant dans notre base de données";
			}
			else
			{
				if($personnel->obtenirEmail() == $Email)
				{
					$nouveauMotDePasse = $notificationGestionnaire->genererCaracteresAleatoires(9, false, 'luds');
					$personnel->modifierMotDePasse($nouveauMotDePasse);
					
					$personnel = $personnelGestionnaire->modifierPersonnelAvecMDP($personnel);
					
					$destinataire = $Email;
					$sujet = "Récupération de mot de passe";
					$corps = "Bonjour " . $personnel->obtenirPrenom() . " " . $personnel->obtenirNom() . ",<br><br>Suite à votre demande de récupération de mot de passe, nous vous en avons généré un nouveau que voici et que vous pourrez utiliser pour vous connecter dès à présent :<br><br>" . $nouveauMotDePasse . "<br><br>L'équipe de support,";					
					
					$notificationGestionnaire->envoyerEmail($destinataire, $sujet, $corps);
					
					$reponse['id'] = $personnel->obtenirId();
				}
				else
				{
					$reponse['message'] = "L'Email rentré ne correspond pas aux informations de notre base de données";
				}
			}
			
			$personnelGestionnaire = null;
			$notificationGestionnaire = null;
			
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}				
	
	function CreerDossier($Nom, $IdDossier, $Lien)
    {
        try
        {
			$reponse = array();
			$dossierGestionnaire = new DossierGestionnaire();
			if ($IdDossier && $dossierGestionnaire->existeNom($Nom, $IdDossier))
			{
				$reponse['message'] = "Dossier déjà existant";
			}
			else if (!$IdDossier && $dossierGestionnaire->existeRacineNom($Nom))
			{
				$reponse['message'] = "Dossier déjà existant";
			}
			else
			{
				$dossier = Dossier::create()
									->modifierNom($Nom)
									->modifierIdDossier($IdDossier)
									->modifierLien($Lien)
									->modifierStatut("actif");
				$dossier = $dossierGestionnaire->creerDossier($dossier);
				$reponse['id'] = $dossier->obtenirId();
			}
			$dossierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierDossier($Id, $Nom, $IdDossier)
    {
        try
        {
			$reponse = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			if($IdDossier && $dossierGestionnaire->existeAutreNom($Nom, $Id, $IdDossier))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else if(!$IdDossier && $dossierGestionnaire->existeRacineAutreNom($Nom, $Id))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else
			{
				$dossier = Dossier::create()
									->modifierId($Id)
									->modifierNom($Nom)
									->modifierIdDossier($IdDossier);
				$dossier = $dossierGestionnaire->modifierDossier($dossier);
				$reponse['id'] = $dossier->obtenirId();

			}
			$dossierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function SupprimerDossier($Id)
    {
        try
        {
			$reponse = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			$Id = $dossierGestionnaire->supprimerDossier($Id);
			$reponse['id'] = $Id;

			$dossierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirDossier($Id)
    {
        try
        {
			$reponse = array();
			$dossierGestionnaire = new DossierGestionnaire();
			$dossier = $dossierGestionnaire->obtenirDossier($Id);
			if ($dossier)
			{
				$reponse['id'] = $dossier->obtenirId();
				$reponse['name'] = $dossier->obtenirNom();
				$reponse['folderId'] = $dossier->obtenirIdDossier();
			}
			$dossierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function ObtenirListeDossiersRacine($Acces)
    {
        try
        {
			$listeDossiers = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			$listeIntermediaire = $dossierGestionnaire->obtenirListeDossiersRacine($Acces);
			foreach ($listeIntermediaire as $dossier) {
				$dossierInfo = array();
				$dossierInfo['id'] = $dossier->obtenirId();
				$dossierInfo['name'] = $dossier->obtenirNom();
				$dossierInfo['folderId'] = $dossier->obtenirIdDossier();
				
				$modeAcces = $dossierGestionnaire->obtenirModeAccessDossier($Acces, $dossier->obtenirId());
				$dossierInfo['accessMode'] = $modeAcces;
				
				$listeDossiers[$dossier->obtenirId()] = $dossierInfo;
			}
			$dossierGestionnaire = null;
			echo json_encode($listeDossiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function ObtenirListeDossiersParDossier($IdDossier)
    {
        try
        {
			$listeDossiers = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			$listeIntermediaire = $dossierGestionnaire->obtenirListeDossiersParDossier($IdDossier);
			foreach ($listeIntermediaire as $dossier) {
				$dossierInfo = array();
				$dossierInfo['id'] = $dossier->obtenirId();
				$dossierInfo['name'] = $dossier->obtenirNom();
				$dossierInfo['folderId'] = $dossier->obtenirIdDossier();
				
				$listeDossiers[$dossier->obtenirId()] = $dossierInfo;
			}
			$dossierGestionnaire = null;
			echo json_encode($listeDossiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function ObtenirListeDossiersParent($IdDossier)
    {
        try
        {
			$listeDossiers = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			$listeIntermediaire = $dossierGestionnaire->obtenirListeDossiersParent($IdDossier);

			if(!$listeIntermediaire)
			{
				$reponse = array();
				$reponse['notFound'] = true;
				echo json_encode($reponse, JSON_FORCE_OBJECT);
			}

			foreach ($listeIntermediaire as $dossier) {
				$dossierInfo = array();
				$dossierInfo['id'] = $dossier->obtenirId();
				$dossierInfo['name'] = $dossier->obtenirNom();
				$dossierInfo['folderId'] = $dossier->obtenirIdDossier();
				
				$listeDossiers[$dossier->obtenirId()] = $dossierInfo;
			}
			$dossierGestionnaire = null;
			echo json_encode($listeDossiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function RechercheDossierParNom($IdDossier, $Nom)
    {
        try
        {
			$listeDossiers = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			$listeIntermediaire = $dossierGestionnaire->rechercheDossierParNom($IdDossier, $Nom);
			foreach ($listeIntermediaire as $dossier) {
				$dossierInfo = array();
				$dossierInfo['id'] = $dossier->obtenirId();
				$dossierInfo['name'] = $dossier->obtenirNom();
				$dossierInfo['folderId'] = $dossier->obtenirIdDossier();
				
				$listeDossiers[$dossier->obtenirId()] = $dossierInfo;
			}
			$dossierGestionnaire = null;
			echo json_encode($listeDossiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function RechercheDossierRacineParNom($Nom)
    {
        try
        {
			$listeDossiers = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			$listeIntermediaire = $dossierGestionnaire->rechercheDossierRacineParNom($Nom);
			foreach ($listeIntermediaire as $dossier) {
				$dossierInfo = array();
				$dossierInfo['id'] = $dossier->obtenirId();
				$dossierInfo['name'] = $dossier->obtenirNom();
				$dossierInfo['folderId'] = $dossier->obtenirIdDossier();
				
				$modeAcces = $dossierGestionnaire->obtenirModeAccessDossier($Acces, $dossier->obtenirId());
				$dossierInfo['accessMode'] = $modeAcces;
				
				$listeDossiers[$dossier->obtenirId()] = $dossierInfo;
			}
			$dossierGestionnaire = null;
			echo json_encode($listeDossiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function ObtenirListeDossiers()
    {
        try
        {
			$listeDossiers = array();
			$dossierGestionnaire = new DossierGestionnaire();
			
			$listeIntermediaire = $dossierGestionnaire->obtenirListeDossiers();
			foreach ($listeIntermediaire as $dossier) {
				$dossierInfo = array();
				$dossierInfo['id'] = $dossier->obtenirId();
				$dossierInfo['name'] = $dossier->obtenirNom();
				$dossierInfo['folderId'] = $dossier->obtenirIdDossier();
				
				$listeDossiers[$dossier->obtenirId()] = $dossierInfo;
			}
			$dossierGestionnaire = null;
			echo json_encode($listeDossiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreDossiersFiltre($critere)
    {
        try
        {
			$reponse = array();
			$dossierGestionnaire = new DossierGestionnaire();
			$nombreDossiers = $dossierGestionnaire->obtenirNombreDossiersFiltre($critere);
			$reponse['total'] = $nombreDossiers;
			$dossierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeDossiersFiltre($critere)
    {
        try
        {
			$listeDossiers = array();
			$dossierGestionnaire = new DossierGestionnaire();
			$listeIntermediaire = $dossierGestionnaire->obtenirListeDossiersFiltre($critere);
			foreach ($listeIntermediaire as $dossier) {
				$dossierInfo = array();
				$dossierInfo['id'] = $dossier->obtenirId();
				$dossierInfo['name'] = $dossier->obtenirNom();
				$dossierInfo['folderId'] = $dossier->obtenirIdDossier();
				
				$listeDossiers[$dossier->obtenirId()] = $dossierInfo;
			}
			$dossierGestionnaire = null;
			echo json_encode($listeDossiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }	
	
	function CreerFichier($Nom, $Description, $IdDossier, $Lien)
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			if ($IdDossier && $fichierGestionnaire->existeNom($Nom, $IdDossier))
			{
				$reponse['message'] = "Fichier déjà existant";
			}
			else if (!$IdDossier && $fichierGestionnaire->existeRacineNom($Nom))
			{
				$reponse['message'] = "Fichier déjà existant";
			}
			else
			{
				$fichier = Fichier::create()
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierIdDossier($IdDossier)
									->modifierLien($Lien)
									->modifierStatut("actif");
				$fichier = $fichierGestionnaire->creerFichier($fichier);
				$reponse['id'] = $fichier->obtenirId();
			}
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierFichier($Id, $Nom, $Description, $IdDossier, $Type, $Lien)
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			if($IdDossier && $fichierGestionnaire->existeAutreNom($Nom, $Id, $IdDossier))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else if(!$IdDossier && $fichierGestionnaire->existeRacineAutreNom($Nom, $Id))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else
			{
				$fichier = Fichier::create()
									->modifierId($Id)
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierIdDossier($IdDossier)
									->modifierType($Type)
									->modifierLien($Lien);
				$fichier = $fichierGestionnaire->modifierFichier($fichier);
				$reponse['id'] = $fichier->obtenirId();

			}
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function SupprimerFichier($Id)
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			$Id = $fichierGestionnaire->supprimerFichier($Id);
			$reponse['id'] = $Id;
			
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function TeleverserFichier()
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			$fichier = $fichierGestionnaire->obtenirFichier($_POST["id"]);
			if ($fichier)
			{
				$listeVersions = $fichierGestionnaire->obtenirListeRevisionsFichierParFichier($_POST["id"]);
				
				//get the file
				$ori_fname=$_FILES['file']['name'];
				$type=$_FILES['file']['type'];

				//get file extension
				$ext = pathinfo($ori_fname, PATHINFO_EXTENSION);
				
				//target folder
				$target_path = "../Documents".$_POST["path"];
				//$target_path = "../Documents/";
				if (!file_exists($target_path)) {
					mkdir($target_path, 0777, true);
				}
				
				//replace special chars in the file name
				$actual_fname=$_FILES['file']['name'];
				$actual_fname=preg_replace('/[^A-Za-z0-9\-]/', '', $actual_fname);
				$modified_fname=uniqid(rand(10,200)).str_replace('-', '', strtolower($fichier->obtenirId())).(count($listeVersions)+1);
				
				//set target file path
				$target_path = $target_path . basename($modified_fname).".".$ext;
				
				//move the file to target folder
				if (move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {
					$fichier->modifierType($type);
					$fichier->modifierLien($target_path);
					$fichierGestionnaire->modifierFichier($fichier);
					$fichierGestionnaire->ajouterRevisionFichier($_POST["id"], $_POST["update"], $target_path);
					$reponse["status"]=1;
				}else{
					$reponse["status"]=0;
				}
			}
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function TelechargerFichier($Lien)
    {
        try
        {
			if (file_exists($Lien)) 
			{
				header('Content-Description: File Transfer');
				header("Content-Type: application/octet-stream");
				header('Content-Disposition: attachment; filename=' . basename($Lien));
				header('Expires: 0');
				header('Pragma: public');
				header('Cache-Control: must-revalidate');
				header('Content-Length: ' . filesize($Lien));
				flush(); 
				readfile($Lien);
			} else {
				header("HTTP/1.0 404 Not Found");
			}
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirFichier($Id)
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			$fichier = $fichierGestionnaire->obtenirFichier($Id);
			if ($fichier)
			{
				$reponse['id'] = $fichier->obtenirId();
				$reponse['name'] = $fichier->obtenirNom();
				$reponse['description'] = $fichier->obtenirDescription();
				$reponse['folderId'] = $fichier->obtenirIdDossier();
				$reponse['type'] = $fichier->obtenirType();
				$reponse['link'] = $fichier->obtenirLien();
			}
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeRevisionsFichierParFichier($Id)
    {
        try
        {
			$listeRevisions = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			$listeIntermediaire = $fichierGestionnaire->obtenirListeRevisionsFichierParFichier($Id);
			foreach ($listeIntermediaire as $revision) {
				$revisionInfo = array();
				$revisionInfo['id'] = $revision->obtenirId();
				$revisionInfo['fileId'] = $revision->obtenirIdFichier();
				$revisionInfo['version'] = $revision->obtenirNumeroRevision();
				$revisionInfo['link'] = $revision->obtenirLien();
				$revisionInfo['creationDate'] = $revision->obtenirDateCreation();
				
				$listeRevisions[$revision->obtenirId()] = $revisionInfo;
			}
			$fichierGestionnaire = null;
			echo json_encode($listeRevisions, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function AjouterVersionFichier($Id, $Lien)
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			$Id = $fichierGestionnaire->ajouterVersionFichier($Id, $Lien);
			$reponse['id'] = $Id;
			
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

	function SupprimerVersionFichier($Id, $Numero)
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			$Id = $fichierGestionnaire->supprimerVersionFichier($Id, $Numero);
			$reponse['id'] = $Id;
			
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeFichiersParDossier($IdDossier)
    {
        try
        {
			$listeFichiers = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			$listeIntermediaire = $fichierGestionnaire->obtenirListeFichiersParDossier($IdDossier);
			foreach ($listeIntermediaire as $fichier) {
				$fichierInfo = array();
				$fichierInfo['id'] = $fichier->obtenirId();
				$fichierInfo['name'] = $fichier->obtenirNom();
				$fichierInfo['description'] = $fichier->obtenirDescription();
				$fichierInfo['folderId'] = $fichier->obtenirIdDossier();
				$fichierInfo['type'] = $fichier->obtenirType();
				$fichierInfo['link'] = $fichier->obtenirLien();
				
				$listeFichiers[$fichier->obtenirId()] = $fichierInfo;
			}
			$fichierGestionnaire = null;
			echo json_encode($listeFichiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function RechercheFichierParNom($IdDossier, $Nom)
    {
        try
        {
			$listeFichiers = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			$listeIntermediaire = $fichierGestionnaire->rechercheFichierParNom($IdDossier, $Nom);
			foreach ($listeIntermediaire as $fichier) {
				$fichierInfo = array();
				$fichierInfo['id'] = $fichier->obtenirId();
				$fichierInfo['name'] = $fichier->obtenirNom();
				$fichierInfo['description'] = $fichier->obtenirDescription();
				$fichierInfo['folderId'] = $fichier->obtenirIdDossier();
				$fichierInfo['type'] = $fichier->obtenirType();
				$fichierInfo['link'] = $fichier->obtenirLien();
				
				$listeFichiers[$fichier->obtenirId()] = $fichierInfo;
			}
			$fichierGestionnaire = null;
			echo json_encode($listeFichiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeFichiers()
    {
        try
        {
			$listeFichiers = array();
			$fichierGestionnaire = new FichierGestionnaire();
			
			$listeIntermediaire = $fichierGestionnaire->obtenirListeFichiers();
			foreach ($listeIntermediaire as $fichier) {
				$fichierInfo = array();
				$fichierInfo['id'] = $fichier->obtenirId();
				$fichierInfo['name'] = $fichier->obtenirNom();
				$fichierInfo['description'] = $fichier->obtenirDescription();
				$fichierInfo['folderId'] = $fichier->obtenirIdDossier();
				$fichierInfo['type'] = $fichier->obtenirType();
				$fichierInfo['link'] = $fichier->obtenirLien();
				
				$listeFichiers[$fichier->obtenirId()] = $fichierInfo;
			}
			$fichierGestionnaire = null;
			echo json_encode($listeFichiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreFichiersFiltre($critere)
    {
        try
        {
			$reponse = array();
			$fichierGestionnaire = new FichierGestionnaire();
			$nombreFichiers = $fichierGestionnaire->obtenirNombreFichiersFiltre($critere);
			$reponse['total'] = $nombreFichiers;
			$fichierGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeFichiersFiltre($critere)
    {
        try
        {
			$listeFichiers = array();
			$fichierGestionnaire = new FichierGestionnaire();
			$listeIntermediaire = $fichierGestionnaire->obtenirListeFichiersFiltre($critere);
			foreach ($listeIntermediaire as $fichier) {
				$fichierInfo = array();
				$fichierInfo['id'] = $fichier->obtenirId();
				$fichierInfo['name'] = $fichier->obtenirNom();
				$fichierInfo['description'] = $fichier->obtenirDescription();
				$fichierInfo['folderId'] = $fichier->obtenirIdDossier();
				$fichierInfo['type'] = $fichier->obtenirType();
				$fichierInfo['link'] = $fichier->obtenirLien();
				
				$listeFichiers[$fichier->obtenirId()] = $fichierInfo;
			}
			$fichierGestionnaire = null;
			echo json_encode($listeFichiers, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function CreerAnneeScolaire($Nom, $DateDebut, $DateFin)
    {
        try
        {
			$reponse = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			if ($anneeScolaireGestionnaire->existeNom($Nom))
			{
				$reponse['message'] = "Année scolaire déjà existante";
			}
			else if ($anneeScolaireGestionnaire->existeNouvelle())
			{
				$reponse['message'] = "Une nouvelle année scolaire déjà existante, veuillez la modifier plutôt que d'en créer une nouvelle";
			}
			else
			{
				$anneeScolaire = AnneeScolaire::create()
									->modifierNom($Nom)
									->modifierDateDebut($DateDebut)
									->modifierDateFin($DateFin)
									->modifierStatut("nouvelle");
				$anneeScolaire = $anneeScolaireGestionnaire->creerAnneeScolaire($anneeScolaire);

				$classeGestionnaire->initialiserAnneeScolaire($anneeScolaire->obtenirId());
				$fraisGestionnaire->initialiserAnneeScolaire($anneeScolaire->obtenirId());

				$reponse['id'] = $anneeScolaire->obtenirId();
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ModifierAnneeScolaire($Id, $Nom, $DateDebut, $DateFin, $Statut)
    {
        try
        {
			$reponse = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			
			if($anneeScolaireGestionnaire->existeAutreNom($Nom, $Id))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else
			{
				$anneeScolaire = AnneeScolaire::create()
									->modifierId($Id)
									->modifierNom($Nom)
									->modifierDateDebut($DateDebut)
									->modifierDateFin($DateFin)
									->modifierStatut($Statut);
				$anneeScolaire = $anneeScolaireGestionnaire->modifierAnneeScolaire($anneeScolaire);
				$reponse['id'] = $anneeScolaire->obtenirId();
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function DemarrerAnneeScolaire($Id)
    {
        try
        {
			$reponse = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			
			$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($Id);
			if ($anneeScolaire && $anneeScolaire->obtenirStatut() == 'nouvelle')
			{
				$anneeScolaireGestionnaire->fermerAncienneAnneeScolaire();
				$critere->statut = 'inscrit';
				$listeEleves = $eleveGestionnaire->obtenirListeElevesFiltre($critere);
				foreach ($listeEleves as $eleve) {
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());

					if($niveau)
					{
						$reductionBoursiere = $eleve->obtenirReductionBoursiere();
						if(!$reductionBoursiere)
						{
							$reductionBoursiere = 0;
						}
						
						if($eleve->obtenirRepriseNiveau())
						{
							$eleve->modifierStatut('aReinscrire');
							$niveauSuivant = $niveau;
							$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
							
							if($niveauSuivant)
							{
								$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
							}
						}
						else
						{
							if($niveau->obtenirNom() != "Terminale")
							{
								$eleve->modifierStatut('aReinscrire');
								
								if($niveau->obtenirNom() == "TPS")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("PS");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "PS")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("MS");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "MS")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("GS");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "GS")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CP");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "CP")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CE1");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "CE1")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CE2");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "CE2")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CM1");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "CM1")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CM2");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "CM2")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("6e");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "6e")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("5e");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "5e")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("4e");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "4e")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("3e");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "3e")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("2nde");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "2nde")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("1ere");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
								else if($niveau->obtenirNom() == "1ere")
								{
									$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("Terminale");
									$section = $sectionGestionnaire->obtenirSection($niveauSuivant->obtenirIdSection());
									if($niveauSuivant)
									{
										$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve->obtenirId(), $reductionBoursiere, $niveauSuivant->obtenirId(), $niveauSuivant->obtenirIdSection(), $Id, $eleve->obtenirStatut(), $section->obtenirNom(), $niveauSuivant->obtenirNom());
									}
								}
							}
							else
							{
								$eleve->modifierStatut('aTerminer');
							}
						}
						$eleve = $eleveGestionnaire->modifierEleve($eleve);
					}
				}

				$anneeScolaire->modifierStatut('suivante');
				$anneeScolaire = $anneeScolaireGestionnaire->modifierAnneeScolaire($anneeScolaire);

				$reponse['id'] = $anneeScolaire->obtenirId();
				$reponse['name'] = $anneeScolaire->obtenirNom();
				$reponse['startDate'] = $anneeScolaire->obtenirDateDebut();
				$reponse['endDate'] = $anneeScolaire->obtenirDateFin();
				$reponse['status'] = $anneeScolaire->obtenirStatut();
			}
			else
			{
				$reponse['message'] = "L'année scolaire ne peut pas être démarrée";
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function FermerAnneeScolaire($Id)
    {
        try
        {
			$reponse = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();

			$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($Id);
			if ($anneeScolaire && $anneeScolaire->obtenirStatut() == 'enCours')
			{
				$critere->anciennete = 'ancien';
				$critere->repriseNiveau = 'continuite';
				$listeEleves = $eleveGestionnaire->obtenirListeElevesFiltre($critere);
				foreach ($listeEleves as $eleve) {
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());

					if($niveau)
					{
						if($niveau->obtenirNom() != "Terminale")
						{
							if($niveau->obtenirNom() == "TPS")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("PS");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "PS")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("MS");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "MS")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("GS");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "GS")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CP");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "CP")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CE1");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "CE1")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CE2");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "CE2")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CM1");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "CM1")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("CM2");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "CM2")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("6e");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "6e")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("5e");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "5e")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("4e");
								
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "4e")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("3e");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "3e")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("2nde");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "2nde")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("1ere");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
							else if($niveau->obtenirNom() == "1ere")
							{
								$niveauSuivant = $niveauGestionnaire->obtenirNiveauParNom("Terminale");
								if($niveauSuivant)
								{
									$eleve->modifierIdNiveau($niveauSuivant->obtenirId());
								}
							}
						}
						$eleve = $eleveGestionnaire->modifierEleve($eleve);
					}
				}

				$anneeScolaire->modifierStatut('aFermer');
				$anneeScolaire = $anneeScolaireGestionnaire->modifierAnneeScolaire($anneeScolaire);

				$anneeScolaireGestionnaire->demarrerNouvelleAnneeScolaire();

				$reponse['id'] = $anneeScolaire->obtenirId();
				$reponse['name'] = $anneeScolaire->obtenirNom();
				$reponse['startDate'] = $anneeScolaire->obtenirDateDebut();
				$reponse['endDate'] = $anneeScolaire->obtenirDateFin();
				$reponse['status'] = $anneeScolaire->obtenirStatut();
			}
			else
			{
				$reponse['message'] = "L'année scolaire ne peut pas être fermée";
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirAnneeScolaire($Id)
    {
        try
        {
			$reponse = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($Id);
			if ($anneeScolaire)
			{
				$reponse['id'] = $anneeScolaire->obtenirId();
				$reponse['name'] = $anneeScolaire->obtenirNom();
				$reponse['startDate'] = $anneeScolaire->obtenirDateDebut();
				$reponse['endDate'] = $anneeScolaire->obtenirDateFin();
				$reponse['status'] = $anneeScolaire->obtenirStatut();

				if($anneeScolaireGestionnaire->existeStatut('suivante') && $anneeScolaire->obtenirStatut() == 'enCours'){
					$reponse['canEnd'] = true;
				}
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
        
    function ObtenirListeAnneeScolaires()
    {
        try
        {
			$listeAnneeScolaires = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$listeIntermediaire = $anneeScolaireGestionnaire->obtenirListeAnneeScolaires();
			foreach ($listeIntermediaire as $anneeScolaire) {
				$anneeScolaireInfo = array();
				$anneeScolaireInfo['id'] = $anneeScolaire->obtenirId();
				$anneeScolaireInfo['name'] = $anneeScolaire->obtenirNom();
				$anneeScolaireInfo['startDate'] = $anneeScolaire->obtenirDateDebut();
				$anneeScolaireInfo['endDate'] = $anneeScolaire->obtenirDateFin();
				$anneeScolaireInfo['status'] = $anneeScolaire->obtenirStatut();
				$listeAnneeScolaires[$anneeScolaire->obtenirId()] = $anneeScolaireInfo;
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($listeAnneeScolaires, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreAnneesScolaireFiltre($critere)
    {
        try
        {
			$reponse = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$nombreAnneesScolaire = $anneeScolaireGestionnaire->obtenirNombreAnneesScolaireFiltre($critere);
			$reponse['total'] = $nombreAnneesScolaire;
			$anneeScolaireGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
        
    function ObtenirListeAnneesScolaireFiltre($critere)
    {
        try
        {
			$listeAnneeScolaires = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$listeIntermediaire = $anneeScolaireGestionnaire->obtenirListeAnneesScolaireFiltre($critere);
			foreach ($listeIntermediaire as $anneeScolaire) {
				$anneeScolaireInfo = array();
				$anneeScolaireInfo['id'] = $anneeScolaire->obtenirId();
				$anneeScolaireInfo['name'] = $anneeScolaire->obtenirNom();
				$anneeScolaireInfo['startDate'] = $anneeScolaire->obtenirDateDebut();
				$anneeScolaireInfo['endDate'] = $anneeScolaire->obtenirDateFin();
				$anneeScolaireInfo['status'] = $anneeScolaire->obtenirStatut();
				$listeAnneeScolaires[$anneeScolaire->obtenirId()] = $anneeScolaireInfo;
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($listeAnneeScolaires, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeAnneeScolairesPourSelection()
    {
        try
        {
			$listeAnneeScolaires = array();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$listeIntermediaire = $anneeScolaireGestionnaire->obtenirListeAnneeScolairesPourSelection();
			foreach ($listeIntermediaire as $anneeScolaire) {
				$anneeScolaireInfo = array();
				$anneeScolaireInfo['id'] = $anneeScolaire->obtenirId();
				$anneeScolaireInfo['name'] = $anneeScolaire->obtenirNom();
				$anneeScolaireInfo['startDate'] = $anneeScolaire->obtenirDateDebut();
				$anneeScolaireInfo['endDate'] = $anneeScolaire->obtenirDateFin();
				$anneeScolaireInfo['status'] = $anneeScolaire->obtenirStatut();
				$listeAnneeScolaires[$anneeScolaire->obtenirId()] = $anneeScolaireInfo;
			}
			$anneeScolaireGestionnaire = null;
			echo json_encode($listeAnneeScolaires, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
    function CreerEleve($Nom, $Prenoms, $Sexe, $DateNaissance, $LieuNaissance, $VilleNaissance, $Nationalite, $SecondeNationalite, $ReductionBoursiere, $IdNiveau, $ClasseActuelle, $NomPrenomsContactUrgence, $TelephoneContactUrgence, $NomNiveau, $ForcerAjout)
    {
        try
        {
			$reponse = array();
			$elevesSimilaires = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$notificationGestionnaire = new NotificationGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();			

			if($ForcerAjout == false){
				$critere->dateNaissance = $DateNaissance;
				$listeElevesDateNaissance = $eleveGestionnaire->obtenirListeElevesFiltre($critere);

				foreach ($listeElevesDateNaissance as $eleveDateNaissance) {
					$similitudeNom = similar_text(mb_strtolower($eleveDateNaissance->obtenirNom(),'UTF-8'), mb_strtolower($Nom,'UTF-8'), $pourcentageNom);
					$similitudePrenom = similar_text(mb_strtolower($eleveDateNaissance->obtenirPrenoms(),'UTF-8'), mb_strtolower($Prenoms,'UTF-8'), $pourcentagePrenom);
					
					if($pourcentageNom >= 80 && $pourcentagePrenom >= 80) {
						$eleveInfo['id'] = $eleveDateNaissance->obtenirId();
						$eleveInfo['matricule'] = $eleveDateNaissance->obtenirMatricule();
						$eleveInfo['name'] = $eleveDateNaissance->obtenirNom();
						$eleveInfo['firstNames'] = $eleveDateNaissance->obtenirPrenoms();
						$elevesSimilaires[$eleveDateNaissance->obtenirId()] = $eleveInfo;
					}
				}
			}

			if (count($elevesSimilaires) > 0)
			{
				$reponse['message'] = "Élèves similaires existants";
				$reponse['similarities'] = $elevesSimilaires;
			}
			else
			{
				if($NomNiveau)
				{
					$niveau = $niveauGestionnaire->obtenirNiveauParNom($NomNiveau);
					if($niveau)
					{
						$IdNiveau = $niveau->obtenirId();
					}
					else
					{
						$reponse['message'] = "Niveau " . $NomNiveau . " non trouvé.";
						http_response_code(424);
						echo json_encode("Niveau non trouvé", JSON_UNESCAPED_UNICODE );
					}
				}

				if($IdNiveau)
				{
					if($Nom == null)
					{
						$reponse['message'] = "Le nom n'est pas présent dans le fichier.";
						http_response_code(424);
						echo json_encode("Le nom n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
					}
					else if($Prenoms == null)
					{
						$reponse['message'] = "Le prénom n'est pas présent dans le fichier.";
						http_response_code(424);
						echo json_encode("Le prénom n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
					}
					else if($Sexe == null)
					{
						$reponse['message'] = "Le sexe n'est pas présent dans le fichier.";
						http_response_code(424);
						echo json_encode("Le sexe n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
					}
					else if($DateNaissance == null)
					{
						$reponse['message'] = "La date de naissance n'est pas présente dans le fichier.";
						http_response_code(424);
						echo json_encode("La date de naissance n'est pas présente dans le fichier.", JSON_UNESCAPED_UNICODE );
					}
					else if($LieuNaissance == null)
					{
						$reponse['message'] = "Le pays de naissance n'est pas présent dans le fichier.";
						http_response_code(424);
						echo json_encode("Le pays de naissance n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
					}
					else if($VilleNaissance == null)
					{
						$reponse['message'] = "Le lieu de naissance n'est pas présent dans le fichier.";
						http_response_code(424);
						echo json_encode("Le lieu de naissance n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
					}
					else if($Nationalite == null)
					{
						$reponse['message'] = "La nationalité n'est pas présente dans le fichier.";
						http_response_code(424);
						echo json_encode("La nationalité n'est pas présente dans le fichier.", JSON_UNESCAPED_UNICODE );
					}
					else
					{
						$matricule = "MAT-" . $notificationGestionnaire->genererCaracteresAleatoires(6, false, 'd');

						while($eleveGestionnaire->existeMatricule($matricule)){
							$matricule = "MAT-" . $notificationGestionnaire->genererCaracteresAleatoires(6, false, 'd');
						}

						$eleve = Eleve::create()
											->modifierMatricule($matricule)
											->modifierNom($Nom)
											->modifierPrenoms($Prenoms)
											->modifierSexe($Sexe)
											->modifierDateNaissance($DateNaissance)
											->modifierLieuNaissance($LieuNaissance)
											->modifierNationalite($Nationalite)
											->modifierIdNiveau($IdNiveau)
											->modifierClasseActuelle($ClasseActuelle)
											->modifierStatut("aInscrire");

						if($VilleNaissance)
						{
							$eleve->modifierVilleNaissance($VilleNaissance);
						}
						if($NomPrenomsContactUrgence)
						{
							$eleve->modifierNomPrenomsContactUrgence($NomPrenomsContactUrgence);
						}
						if($TelephoneContactUrgence)
						{
							$eleve->modifierTelephoneContactUrgence($TelephoneContactUrgence);
						}
						if($SecondeNationalite)
						{
							$eleve->modifierSecondeNationalite($SecondeNationalite);
						}
						if($ReductionBoursiere)
						{
							$eleve->modifierReductionBoursiere($ReductionBoursiere);
						}
						else
						{
							$eleve->modifierReductionBoursiere(0);
						}
						if(!$StatutNational)
						{
							$eleve->modifierStatutNational(ObtenirStatutNational($Nationalite, $SecondeNationalite));
						}
						else
						{
							$eleve->modifierStatutNational($StatutNational);
						}
						if(!$RessortissantUE)
						{
							$eleve->modifierRessortissantUE(EstRessortissantUE($Nationalite, $SecondeNationalite));
						}
						else
						{
							$eleve->modifierRessortissantUE($RessortissantUE);
						}
						if(!$RepriseNiveau)
						{
							$eleve->modifierRepriseNiveau(0);
						}
						else
						{
							$eleve->modifierRepriseNiveau($RepriseNiveau);
						}
						
						$eleve = $eleveGestionnaire->creerEleve($eleve);
						
						$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
						$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
						$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');

						if(!$anneeScolaire)
						{
							$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
						}

						$critere->idNiveau = $niveau->obtenirId();
						$critere->idSection = $section->obtenirId();
						$critere->idAnneeScolaire = $anneeScolaire->obtenirId();
						$listeFrais = $fraisGestionnaire->obtenirListeFraisFiltre($critere);

						foreach ($listeFrais as $frais)
						{
							$InclureFrais = false;
							$reduction = 0;

							if($frais->obtenirType() == 'assurance' || $frais->obtenirType() == 'cotisation' || $frais->obtenirType() == 'scolarite' || $frais->obtenirType() == 'cantine')
							{
								if($frais->obtenirType() == 'scolarite')
								{
									$reduction = $eleve->obtenirReductionBoursiere();
								}
								$InclureFrais = true;
							}
							else if($frais->obtenirType() == 'inscription' && ($eleve->obtenirStatut() == 'enregistre' || $eleve->obtenirStatut() == 'aInscrire'))
							{
								$InclureFrais = true;
							}
							else if($frais->obtenirType() == 'reinscription' && $eleve->obtenirStatut() == 'aReinscrire')
							{
								$InclureFrais = true;
							}
							else if($frais->obtenirType() == 'manuel')
							{
								if($section->obtenirNom() == "Élémentaire" || $section->obtenirNom() == "Collège" || $section->obtenirNom() == "Lycée")
								{
									$InclureFrais = true;
								}
							}
							else if($frais->obtenirType() == 'fourniture')
							{
								if($section->obtenirNom() == "Élémentaire" || ($section->obtenirNom() == "Maternelle" && $niveau->obtenirNom() != "TPS"))
								{
									$InclureFrais = true;
								}
							}

							if($InclureFrais)
							{
								$eleveGestionnaire->ajouterAbonnement($frais->obtenirId(), $eleve->obtenirId(), $frais->obtenirMontant(), $reduction, $anneeScolaire->obtenirId(), $frais->obtenirType(), $frais->obtenirFrequence());
							}
						}

						$reponse['id'] = $eleve->obtenirId();
						$reponse['matricule'] = $eleve->obtenirMatricule();
						$reponse['name'] = $eleve->obtenirNom();
						$reponse['firstNames'] = $eleve->obtenirPrenoms();
						$reponse['sex'] = $eleve->obtenirSexe();
						$reponse['birthDate'] = $eleve->obtenirDateNaissance();
						$reponse['birthCountry'] = $eleve->obtenirLieuNaissance();
						$reponse['nationality'] = $eleve->obtenirNationalite();
						$reponse['levelId'] = $eleve->obtenirIdNiveau();
						$reponse['status'] = $eleve->obtenirStatut();
						$reponse['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
						$reponse['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
						
						if($eleve->obtenirVilleNaissance())
						{
							$reponse['birthPlace'] = $eleve->obtenirVilleNaissance();
						}
						if($eleve->obtenirReductionBoursiere())
						{
							$reponse['grantDiscount'] = $eleve->obtenirReductionBoursiere();
						}
						else
						{
							$reponse['grantDiscount'] = 0;
						}
						if($eleve->obtenirSecondeNationalite())
						{
							$reponse['secondNationality'] = $eleve->obtenirSecondeNationalite();
						}
						if($eleve->obtenirStatutNational())
						{
							$reponse['nationalStatus'] = $eleve->obtenirStatutNational();
						}
						if($eleve->obtenirRessortissantUE())
						{
							$reponse['UEmember'] = $eleve->obtenirRessortissantUE();
						}
						else
						{
							$reponse['UEmember'] = 0;
						}
						if($eleve->obtenirRepriseNiveau())
						{
							$reponse['levelRestart'] = $eleve->obtenirRepriseNiveau();
						}
						else
						{
							$reponse['levelRestart'] = 0;
						}
						if($eleveGestionnaire->estAncienEleve($eleve->obtenirId()))
						{
							$reponse['displayStatus'] = "Ancien";
						}
						else
						{
							$reponse['displayStatus'] = "Nouveau";
						}


						$reponse['levelName'] = $niveau->obtenirNom();
						$reponse['sectionName'] = $section->obtenirNom();

						if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
							$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
						} else {
							$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
						}
					}
				}
			}
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
    function ImporterEleve($Matricule, $Nom, $Prenoms, $Sexe, $DateNaissance, $VilleNaissance, $LieuNaissance, $Nationalite, $NomNiveau, $NomsPere, $NationalitePere, $ProfessionPere, $ContactPere, $NomsMere, $NationaliteMere, $ProfessionMere, $ContactMere, $ReductionBoursiere, $Statut, $NomPrenomsContactUrgence, $TelephoneContactUrgence, $SecondeNationalite, $NomClasse, $NomAnnee, $ForcerAjout)
    {
        try
        {
			$reponse = array();
			$elevesSimilaires = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$notificationGestionnaire = new NotificationGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();	
			$parentGestionnaire = new ParentGestionnaire();		
			$classeGestionnaire = new ClasseGestionnaire();

			if($ForcerAjout == false && !$Matricule){
				$critere->dateNaissance = $DateNaissance;
				$listeElevesDateNaissance = $eleveGestionnaire->obtenirListeElevesFiltre($critere);

				foreach ($listeElevesDateNaissance as $eleveDateNaissance) {
					$similitudeNom = similar_text(mb_strtolower($eleveDateNaissance->obtenirNom(),'UTF-8'), mb_strtolower($Nom,'UTF-8'), $pourcentageNom);
					$similitudePrenom = similar_text(mb_strtolower($eleveDateNaissance->obtenirPrenoms(),'UTF-8'), mb_strtolower($Prenoms,'UTF-8'), $pourcentagePrenom);
					
					if($pourcentageNom >= 80 && $pourcentagePrenom >= 80) {
						$eleveInfo['id'] = $eleveDateNaissance->obtenirId();
						$eleveInfo['matricule'] = $eleveDateNaissance->obtenirMatricule();
						$eleveInfo['name'] = $eleveDateNaissance->obtenirNom();
						$eleveInfo['firstNames'] = $eleveDateNaissance->obtenirPrenoms();
						$elevesSimilaires[$eleveDateNaissance->obtenirId()] = $eleveInfo;
					}
				}
			}

			if (count($elevesSimilaires) > 0)
			{
				http_response_code(424);
				echo json_encode("Élèves similaires existants", JSON_UNESCAPED_UNICODE );
			}
			else
			{
				if($Nom == null)
				{
					http_response_code(424);
					echo json_encode("Le nom n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else if($Prenoms == null)
				{
					http_response_code(424);
					echo json_encode("Le prénom n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else if($Sexe == null)
				{
					http_response_code(424);
					echo json_encode("Le sexe n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else if($DateNaissance == null)
				{
					http_response_code(424);
					echo json_encode("La date de naissance n'est pas présente dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else if($LieuNaissance == null)
				{
					http_response_code(424);
					echo json_encode("Le pays de naissance n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else if($VilleNaissance == null)
				{
					http_response_code(424);
					echo json_encode("Le lieu de naissance n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else if($Nationalite == null)
				{
					http_response_code(424);
					echo json_encode("La nationalité n'est pas présente dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else if($NomNiveau == null)
				{
					http_response_code(424);
					echo json_encode("Le niveau n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
				}
				else
				{
					if(mb_strtolower($Sexe,'UTF-8') == 'm' || mb_strtolower($Sexe,'UTF-8') == 'masculin')
					{
						$Sexe = 'masculin';
					}
					else if(mb_strtolower($Sexe,'UTF-8') == 'f' || mb_strtolower($Sexe,'UTF-8') == 'feminin' || mb_strtolower($Sexe,'UTF-8') == 'féminin')
					{
						$Sexe = 'feminin';
					}
					else
					{
						http_response_code(424);
						echo json_encode("Le sexe n'est pas connu.", JSON_UNESCAPED_UNICODE );
					}
					
					$Nom = ucwords(mb_strtolower($Nom,'UTF-8'));
					$Prenoms = ucwords(mb_strtolower($Prenoms,'UTF-8'));
					$Nationalite = ucwords(mb_strtolower($Nationalite,'UTF-8'));
					$LieuNaissance = ucwords(mb_strtolower($LieuNaissance,'UTF-8'));

					$eleve = Eleve::create()
										->modifierNom($Nom)
										->modifierPrenoms($Prenoms)
										->modifierSexe($Sexe)
										->modifierDateNaissance($DateNaissance)
										->modifierLieuNaissance($LieuNaissance)
										->modifierNationalite($Nationalite)
										->modifierClasseActuelle($ClasseActuelle)
										->modifierStatut("aInscrire");

					$niveau = $niveauGestionnaire->obtenirNiveauParNom($NomNiveau);
					if($niveau)
					{
						$IdNiveau = $niveau->obtenirId();
					}
					else
					{
						http_response_code(424);
						echo json_encode("Niveau non trouvé", JSON_UNESCAPED_UNICODE );
					}

					$eleve->modifierIdNiveau($IdNiveau);

					if($VilleNaissance)
					{
						$eleve->modifierVilleNaissance($VilleNaissance);
					}
					if($Statut)
					{
						$eleve->modifierStatut($Statut);
					}
					if($NomPrenomsContactUrgence)
					{
						$NomPrenomsContactUrgence = ucwords(mb_strtolower($NomPrenomsContactUrgence,'UTF-8'));
						$eleve->modifierNomPrenomsContactUrgence($NomPrenomsContactUrgence);
					}
					if($TelephoneContactUrgence)
					{
						$eleve->modifierTelephoneContactUrgence($TelephoneContactUrgence);
					}
					if($SecondeNationalite)
					{
						$eleve->modifierSecondeNationalite($SecondeNationalite);
					}
					if($ReductionBoursiere)
					{
						$eleve->modifierReductionBoursiere($ReductionBoursiere);
					}
					else
					{
						$eleve->modifierReductionBoursiere(0);
					}
					if(!$StatutNational)
					{
						$eleve->modifierStatutNational(ObtenirStatutNational($Nationalite, $SecondeNationalite));
					}
					else
					{
						$eleve->modifierStatutNational($StatutNational);
					}
					if(!$RessortissantUE)
					{
						$eleve->modifierRessortissantUE(EstRessortissantUE($Nationalite, $SecondeNationalite));
					}
					else
					{
						$eleve->modifierRessortissantUE($RessortissantUE);
					}
					if(!$RepriseNiveau)
					{
						$eleve->modifierRepriseNiveau(0);
					}
					else
					{
						$eleve->modifierRepriseNiveau($RepriseNiveau);
					}

					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');

					if(!$anneeScolaire)
					{
						$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
					}
					
					if($Matricule == null)
					{
						$nouveauMatricule = "MAT-" . $notificationGestionnaire->genererCaracteresAleatoires(6, false, 'd');

						while($eleveGestionnaire->existeMatricule($nouveauMatricule)){
							$nouveauMatricule = "MAT-" . $notificationGestionnaire->genererCaracteresAleatoires(6, false, 'd');
						}
						
						$eleve->modifierMatricule($nouveauMatricule);
						
						$eleve = $eleveGestionnaire->creerEleve($eleve);
						
						$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
						$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
						$critere->idNiveau = $niveau->obtenirId();
						$critere->idSection = $section->obtenirId();
						$critere->idAnneeScolaire = $anneeScolaire->obtenirId();
						$listeFrais = $fraisGestionnaire->obtenirListeFraisFiltre($critere);

						foreach ($listeFrais as $frais) 
						{
							$InclureFrais = false;
							$reduction = 0;

							if($eleve->obtenirStatut() != 'aTerminer')
							{
								if($frais->obtenirType() == 'assurance' || $frais->obtenirType() == 'cotisation' || $frais->obtenirType() == 'scolarite' || $frais->obtenirType() == 'cantine')
								{
									if($frais->obtenirType() == 'scolarite')
									{
										$reduction = $eleve->obtenirReductionBoursiere();
									}
									$InclureFrais = true;
								}
								else if($frais->obtenirType() == 'inscription' && ($eleve->obtenirStatut() == 'enregistre' || $eleve->obtenirStatut() == 'aInscrire'))
								{
									$InclureFrais = true;
								}
								else if($frais->obtenirType() == 'reinscription' && $eleve->obtenirStatut() == 'aReinscrire')
								{
									$InclureFrais = true;
								}
								else if($frais->obtenirType() == 'manuel')
								{
									if($section->obtenirNom() == "Élémentaire" || $section->obtenirNom() == "Collège" || $section->obtenirNom() == "Lycée")
									{
										$InclureFrais = true;
									}
								}
								else if($frais->obtenirType() == 'fourniture')
								{
									if($section->obtenirNom() == "Élémentaire" || ($section->obtenirNom() == "Maternelle" && $niveau->obtenirNom() != "TPS"))
									{
										$InclureFrais = true;
									}
								}
							}

							if($InclureFrais)
							{
								$eleveGestionnaire->ajouterAbonnement($frais->obtenirId(), $eleve->obtenirId(), $frais->obtenirMontant(), $reduction, $anneeScolaire->obtenirId(), $frais->obtenirType(), $frais->obtenirFrequence());
							}
						}
					}
					else
					{
						$eleveId = $eleveGestionnaire->obtenirEleveParMatricule($Matricule);
						$eleve->modifierId($eleveId->obtenirId());
						$eleve = $eleveGestionnaire->modifierEleve($eleve);
					}

					if($NomClasse && $NomAnnee)
					{
						$anneeClasse = $anneeScolaireGestionnaire->obtenirAnneeScolaireParNom($NomAnnee);
					
						if($anneeClasse)
						{
							$eleveGestionnaire->terminerInscription($eleve->obtenirId());
	
							$classe = $classeGestionnaire->obtenirClasseParNom($NomClasse, $anneeClasse->obtenirId());
							if(!$classe)
							{
								$classe = Classe::create()
												->modifierNom($NomClasse)
												->modifierDescription("")
												->modifierIdAnneeScolaire($anneeClasse->obtenirId())
												->modifierIdNiveau($niveau->obtenirId())
												->modifierCapacite(32)
												->modifierStatut("actif");
								$classe = $classeGestionnaire->creerClasse($classe);
							}
							
							if($anneeClasse->obtenirStatut() == "nouvelle" || $anneeClasse->obtenirStatut() == "suivante")
							{
								$eleveGestionnaire->ajouterInscription($eleve->obtenirId(), $classe->obtenirId(), 'aVenir');
							}
							else if($anneeClasse->obtenirStatut() == "enCours")
							{
								$eleveGestionnaire->ajouterInscription($eleve->obtenirId(), $classe->obtenirId(), 'actuelle');
							}
						}
					}
					
					if($NomsPere != null || $NomsMere != null )
					{
						$eleveGestionnaire->supprimerRelationParent($IdEleve);
					}
				
					if($NomsPere != null)
					{
						while(strpos($NomsPere, '  ') !== false)
						{
							$NomsPere = str_replace('  ', ' ', $NomsPere);
						}
						
						$TableNomsPere = explode(' ', trim($NomsPere));
						
						$TailleNomsPere = count($TableNomsPere);
						
						if($TailleNomsPere < 2)
						{
							http_response_code(424);
							echo json_encode("Le nom complet du père n'est pas correctement renseigné.", JSON_UNESCAPED_UNICODE );
						}
						else if($NationalitePere == null)
						{
							http_response_code(424);
							echo json_encode("La nationalité du père n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
						}
						
						$PrenomsPere = str_replace(' ', '', $TableNomsPere[0]);
						
						for($i = 1; $i < $TailleNomsPere - 1 ; $i++)
						{
							$PrenomsPere = $PrenomsPere . " " . str_replace(' ', '', $TableNomsPere[$i]);
						}
						
						$NomPere = str_replace(' ', '', $TableNomsPere[$TailleNomsPere - 1]);
						
						$NomPere = ucwords(mb_strtolower($NomPere,'UTF-8'));
						$PrenomsPere = ucwords(mb_strtolower($PrenomsPere,'UTF-8'));
						$NationalitePere = ucwords(mb_strtolower($NationalitePere,'UTF-8'));
						
						$Pere = null;
						
						if($ContactPere != null)
						{
							$Pere = $parentGestionnaire->obtenirParentParInfos($NomPere, $PrenomsPere, $ContactPere);
						}
						
						if($Pere == null)
						{
							$Pere = ParentDEleve::create()
								->modifierNom($NomPere)
								->modifierPrenoms($PrenomsPere)
								->modifierNationalite($NationalitePere)
								->modifierProfession($ProfessionPere ? $ProfessionPere : "À déterminer")
								->modifierAdresse("À déterminer")
								->modifierTelephonePortable($ContactPere ? $ContactPere : 0)
								->modifierTelephoneFixe(0)
								->modifierEmail("À déterminer")
								->modifierStatut("actif");
								
							$Pere = $parentGestionnaire->creerParent($Pere);
						}
	
						$relationPereEleve = RelationParentEleve::create()
											->modifierIdParent($Pere->obtenirId())
											->modifierIdEleve($eleve->obtenirId())
											->modifierType('pere');
						$eleveGestionnaire->ajouterRelationParent($relationPereEleve);
					}
					
					if($NomsMere != null)
					{
						while(strpos($NomsMere, '  ') !== false) {
							$NomsMere = str_replace('  ', ' ', $NomsMere);
						}
						
						$TableNomsMere = explode(' ', trim($NomsMere));
						
						$TailleNomsMere = count($TableNomsMere);
						
						if($TailleNomsMere < 2)
						{
							http_response_code(424);
							echo json_encode("Le nom complet de la mère n'est pas correctement renseigné.", JSON_UNESCAPED_UNICODE );
						}
						else if($NationaliteMere == null)
						{
							http_response_code(424);
							echo json_encode("La nationalité de la mère n'est pas présent dans le fichier.", JSON_UNESCAPED_UNICODE );
						}
						
						$PrenomsMere = str_replace(' ', '', $TableNomsMere[0]);
						
						for($i = 1; $i < $TailleNomsMere - 1 ; $i++)
						{
							$PrenomsMere = $PrenomsMere . " " . str_replace(' ', '', $TableNomsMere[$i]);
						}
						
						$NomMere = str_replace(' ', '', $TableNomsMere[$TailleNomsMere - 1]);
						
						$NomMere = ucwords(mb_strtolower($NomMere,'UTF-8'));
						$PrenomsMere = ucwords(mb_strtolower($PrenomsMere,'UTF-8'));
						$NationaliteMere = ucwords(mb_strtolower($NationaliteMere,'UTF-8'));

						$Mere = null;
						
						if($ContactMere != null)
						{
							$Mere = $parentGestionnaire->obtenirParentParInfos($NomMere, $PrenomsMere, $ContactMere);
						}
						
						if($Mere == null)
						{
							$Mere = ParentDEleve::create()
								->modifierNom($NomMere)
								->modifierPrenoms($PrenomsMere)
								->modifierNationalite($NationaliteMere)
								->modifierProfession($ProfessionMere ? $ProfessionMere : "À déterminer")
								->modifierAdresse("À déterminer")
								->modifierTelephonePortable($ContactMere ? $ContactMere : 0)
								->modifierTelephoneFixe(0)
								->modifierEmail("À déterminer")
								->modifierStatut("actif");
								
							$Mere = $parentGestionnaire->creerParent($Mere);
						}
						
						$relationMereEleve = RelationParentEleve::create()
											->modifierIdParent($Mere->obtenirId())
											->modifierIdEleve($eleve->obtenirId())
											->modifierType('mere');
						$eleveGestionnaire->ajouterRelationParent($relationMereEleve);
					}
					
					$reponse['id'] = $eleve->obtenirId();
					$reponse['matricule'] = $eleve->obtenirMatricule();
					$reponse['name'] = $eleve->obtenirNom();
					$reponse['firstNames'] = $eleve->obtenirPrenoms();
					$reponse['sex'] = $eleve->obtenirSexe();
					$reponse['birthDate'] = $eleve->obtenirDateNaissance();
					$reponse['birthCountry'] = $eleve->obtenirLieuNaissance();
					$reponse['nationality'] = $eleve->obtenirNationalite();
					$reponse['levelId'] = $eleve->obtenirIdNiveau();
					$reponse['status'] = $eleve->obtenirStatut();
					$reponse['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
					$reponse['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
					
					if($eleve->obtenirVilleNaissance())
					{
						$reponse['birthPlace'] = $eleve->obtenirVilleNaissance();
					}
					if($eleve->obtenirReductionBoursiere())
					{
						$reponse['grantDiscount'] = $eleve->obtenirReductionBoursiere();
					}
					else
					{
						$reponse['grantDiscount'] = 0;
					}
					if($eleve->obtenirSecondeNationalite())
					{
						$reponse['secondNationality'] = $eleve->obtenirSecondeNationalite();
					}
					if($eleve->obtenirStatutNational())
					{
						$reponse['nationalStatus'] = $eleve->obtenirStatutNational();
					}
					if($eleve->obtenirRessortissantUE())
					{
						$reponse['UEmember'] = $eleve->obtenirRessortissantUE();
					}
					else
					{
						$reponse['UEmember'] = 0;
					}
					if($eleve->obtenirRepriseNiveau())
					{
						$reponse['levelRestart'] = $eleve->obtenirRepriseNiveau();
					}
					else
					{
						$reponse['levelRestart'] = 0;
					}
					
					$reponse['levelName'] = $niveau->obtenirNom();
					$reponse['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}
				}
			}
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			http_response_code(424);
			echo json_encode($e->getMessage(), JSON_UNESCAPED_UNICODE );
		
        }
    }

    function ModifierEleve($Id, $Matricule, $Nom, $Prenoms, $Sexe, $DateNaissance, $LieuNaissance, $VilleNaissance, $Nationalite, $SecondeNationalite, $ReductionBoursiere, $IdNiveau, $ClasseActuelle, $Statut, $NomPrenomsContactUrgence, $TelephoneContactUrgence, $RepriseNiveau)
    {
        try
        {
			$eleveGestionnaire = new EleveGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$eleve = Eleve::create()
								->modifierId($Id)
								->modifierMatricule($Matricule)
								->modifierNom($Nom)
								->modifierPrenoms($Prenoms)
								->modifierSexe($Sexe)
								->modifierDateNaissance($DateNaissance)
								->modifierLieuNaissance($LieuNaissance)
								->modifierNationalite($Nationalite)
								->modifierIdNiveau($IdNiveau)
								->modifierClasseActuelle($ClasseActuelle)
								->modifierStatut($Statut);
			
			if($VilleNaissance)
			{
				$eleve->modifierVilleNaissance($VilleNaissance);
			}
			if($NomPrenomsContactUrgence)
			{
				$eleve->modifierNomPrenomsContactUrgence($NomPrenomsContactUrgence);
			}
			if($TelephoneContactUrgence)
			{
				$eleve->modifierTelephoneContactUrgence($TelephoneContactUrgence);
			}
			if($ReductionBoursiere)
			{
				$eleve->modifierReductionBoursiere($ReductionBoursiere);
			}
			if($SecondeNationalite)
			{
				$eleve->modifierSecondeNationalite($SecondeNationalite);
			}

			$eleve->modifierStatutNational(ObtenirStatutNational($Nationalite, $SecondeNationalite));
			$eleve->modifierRessortissantUE(EstRessortissantUE($Nationalite, $SecondeNationalite));

			if($RepriseNiveau && $Statut == 'aTerminer')
			{
				$eleve->modifierStatut('aReinscrire');
			}

			$eleve->modifierRepriseNiveau($RepriseNiveau);

			$eleve = $eleveGestionnaire->modifierEleve($eleve);

			$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
			$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
			$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');
			if(!$anneeScolaire)
			{
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
				$critere->idNiveau = $niveau->obtenirId();
				$critere->idSection = $section->obtenirId();
				$critere->idAnneeScolaire = $anneeScolaire->obtenirId();
				$listeFrais = $fraisGestionnaire->obtenirListeFraisFiltre($critere);
	
				foreach ($listeFrais as $frais) 
				{
					
					$InclureFrais = false;
					$reduction = 0;
	
					if($frais->obtenirType() == 'assurance' || $frais->obtenirType() == 'cotisation' || $frais->obtenirType() == 'scolarite' || $frais->obtenirType() == 'cantine')
					{
						if($frais->obtenirType() == 'scolarite')
						{
							$reduction = $eleve->obtenirReductionBoursiere();
						}
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'inscription' && ($eleve->obtenirStatut() == 'enregistre' || $eleve->obtenirStatut() == 'aInscrire'))
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'reinscription' && $eleve->obtenirStatut() == 'aReinscrire')
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'manuel')
					{
						if($section->obtenirNom() == "Élémentaire" || $section->obtenirNom() == "Collège" || $section->obtenirNom() == "Lycée")
						{
							$InclureFrais = true;
						}
					}
					else if($frais->obtenirType() == 'fourniture')
					{
						if($section->obtenirNom() == "Élémentaire" || ($section->obtenirNom() == "Maternelle" && $niveau->obtenirNom() != "TPS"))
						{
							$InclureFrais = true;
						}
					}
	
					if($InclureFrais)
					{
						$eleveGestionnaire->ajouterAbonnement($frais->obtenirId(), $eleve->obtenirId(), $frais->obtenirMontant(), $reduction, $anneeScolaire->obtenirId(), $frais->obtenirType(), $frais->obtenirFrequence());
					}
				}
			}

			$reponse = array();

			$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));

			$reponse['id'] = $eleve->obtenirId();
			$reponse['matricule'] = $eleve->obtenirMatricule();
			$reponse['name'] = $eleve->obtenirNom();
			$reponse['firstNames'] = $eleve->obtenirPrenoms();
			$reponse['sex'] = $eleve->obtenirSexe();
			$reponse['birthDate'] = $eleve->obtenirDateNaissance();
			$reponse['birthCountry'] = $eleve->obtenirLieuNaissance();
			$reponse['nationality'] = $eleve->obtenirNationalite();
			$reponse['levelId'] = $eleve->obtenirIdNiveau();
			$reponse['actualClass'] = $eleve->obtenirClasseActuelle();
			$reponse['status'] = $eleve->obtenirStatut();
			$reponse['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
			$reponse['contactTel'] = $eleve->obtenirTelephoneContactUrgence();

			if($eleve->obtenirVilleNaissance())
			{
				$reponse['birthPlace'] = $eleve->obtenirVilleNaissance();
			}
			if($eleve->obtenirReductionBoursiere())
			{
				$reponse['grantDiscount'] = $eleve->obtenirReductionBoursiere();
			}
			else
			{
				$reponse['grantDiscount'] = 0;
			}
			if($eleve->obtenirSecondeNationalite())
			{
				$reponse['secondNationality'] = $eleve->obtenirSecondeNationalite();
			}
			if($eleve->obtenirStatutNational())
			{
				$reponse['nationalStatus'] = $eleve->obtenirStatutNational();
			}
			if($eleve->obtenirRessortissantUE())
			{
				$reponse['UEmember'] = $eleve->obtenirRessortissantUE();
			}
			else
			{
				$reponse['UEmember'] = 0;
			}
			if($eleve->obtenirRepriseNiveau())
			{
				$reponse['levelRestart'] = $eleve->obtenirRepriseNiveau();
			}
			else
			{
				$reponse['levelRestart'] = 0;
			}
			if($eleveGestionnaire->estAncienEleve($eleve->obtenirId()))
			{
				$reponse['displayStatus'] = "Ancien";
			}
			else
			{
				$reponse['displayStatus'] = "Nouveau";
			}

			$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');

			if(!$anneeScolaireEnCours)
			{
				$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
			}
			$reponse['actualAcdemicYearName'] = $anneeScolaireEnCours->obtenirNom();
			
			if($eleve->obtenirClasseActuelle()){
				$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
				$reponse['actualClassName'] = $classe->obtenirNom();
			}
			else{
				$reponse['actualClassName'] = "Non déterminé";
			}

			if($eleve->obtenirIdNiveau()){
				$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
				$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
				$reponse['levelName'] = $niveau->obtenirNom();
				$reponse['sectionName'] = $section->obtenirNom();

				if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
					$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
				} else {
					$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
				}

				$anneeScolaireSuivante = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');
				
				$anneechangee = false;

				if(!$anneeScolaireSuivante) {
					$anneeScolaireSuivante= $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
					$anneechangee = true;
				}
				
				$estNouveau = !$eleveGestionnaire->estAncienEleve($eleve->obtenirId());
			
				if($niveau->obtenirNom() != "Terminale" && $anneeScolaireSuivante)
				{
					$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();

					if($eleve->obtenirRepriseNiveau())
					{
						$reponse['nextLevelName'] = $niveau->obtenirNom();
					}
					else if($anneechangee)
					{
						$reponse['nextLevelName'] = $niveau->obtenirNom();
					}
					else if($estNouveau)
					{
						$reponse['nextLevelName'] = $niveau->obtenirNom();
					}
					else
					{
						if($niveau->obtenirNom() == "TPS")
						{
							$reponse['nextLevelName'] = "PS";
						}
						else if($niveau->obtenirNom() == "PS")
						{
							$reponse['nextLevelName'] = "MS";
						}
						else if($niveau->obtenirNom() == "MS")
						{
							$reponse['nextLevelName'] = "GS";
						}
						else if($niveau->obtenirNom() == "GS")
						{
							$reponse['nextLevelName'] = "CP";
						}
						else if($niveau->obtenirNom() == "CP")
						{
							$reponse['nextLevelName'] = "CE1";
						}
						else if($niveau->obtenirNom() == "CE1")
						{
							$reponse['nextLevelName'] = "CE2";
						}
						else if($niveau->obtenirNom() == "CE2")
						{
							$reponse['nextLevelName'] = "CM1";
						}
						else if($niveau->obtenirNom() == "CM1")
						{
							$reponse['nextLevelName'] = "CM2";
						}
						else if($niveau->obtenirNom() == "CM2")
						{
							$reponse['nextLevelName'] = "6e";
						}
						else if($niveau->obtenirNom() == "6e")
						{
							$reponse['nextLevelName'] = "5e";
						}
						else if($niveau->obtenirNom() == "5e")
						{
							$reponse['nextLevelName'] = "4e";
						}
						else if($niveau->obtenirNom() == "4e")
						{
							$reponse['nextLevelName'] = "3e";
						}
						else if($niveau->obtenirNom() == "3e")
						{
							$reponse['nextLevelName'] = "2nde";
						}
						else if($niveau->obtenirNom() == "2nde")
						{
							$reponse['nextLevelName'] = "1ere";
						}
						else if($niveau->obtenirNom() == "1ere")
						{
							$reponse['nextLevelName'] = "Terminale";
						}
					}
				}
				else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirStatut() == "aInscrire")
				{
					$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
					$reponse['nextLevelName'] = "Terminale";
				}
				else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirRepriseNiveau())
				{
					$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
					$reponse['nextLevelName'] = "Terminale";
				}
				else if($niveau->obtenirNom() == "Terminale")
				{
					$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
					$reponse['nextLevelName'] = "Terminale";
				}
			}
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirEleve($Id)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$eleve = $eleveGestionnaire->obtenirEleve($Id);
			if ($eleve)
			{
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				$reponse['id'] = $eleve->obtenirId();
				$reponse['matricule'] = $eleve->obtenirMatricule();
				$reponse['name'] = $eleve->obtenirNom();
				$reponse['firstNames'] = $eleve->obtenirPrenoms();
				$reponse['sex'] = $eleve->obtenirSexe();
				$reponse['birthDate'] = $eleve->obtenirDateNaissance();
				$reponse['birthCountry'] = $eleve->obtenirLieuNaissance();
				$reponse['nationality'] = $eleve->obtenirNationalite();
				$reponse['levelId'] = $eleve->obtenirIdNiveau();
				$reponse['actualClass'] = $eleve->obtenirClasseActuelle();
				$reponse['status'] = $eleve->obtenirStatut();
				$reponse['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$reponse['contactTel'] = $eleve->obtenirTelephoneContactUrgence();

				if($eleve->obtenirVilleNaissance())
				{
					$reponse['birthPlace'] = $eleve->obtenirVilleNaissance();
				}
				if($eleve->obtenirReductionBoursiere())
				{
					$reponse['grantDiscount'] = $eleve->obtenirReductionBoursiere();
				}
				else
				{
					$reponse['grantDiscount'] = 0;
				}
				if($eleve->obtenirSecondeNationalite())
				{
					$reponse['secondNationality'] = $eleve->obtenirSecondeNationalite();
				}
				if($eleve->obtenirStatutNational())
				{
					$reponse['nationalStatus'] = $eleve->obtenirStatutNational();
				}
				if($eleve->obtenirRessortissantUE())
				{
					$reponse['UEmember'] = $eleve->obtenirRessortissantUE();
				}
				else
				{
					$reponse['UEmember'] = 0;
				}
				if($eleve->obtenirRepriseNiveau())
				{
					$reponse['levelRestart'] = $eleve->obtenirRepriseNiveau();
				}
				else
				{
					$reponse['levelRestart'] = 0;
				}
				if($eleveGestionnaire->estAncienEleve($eleve->obtenirId()))
				{
					$reponse['displayStatus'] = "Ancien";
				}
				else
				{
					$reponse['displayStatus'] = "Nouveau";
				}
				
				$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
				$reponse['actualAcdemicYearName'] = $anneeScolaireEnCours->obtenirNom();
				
				if($eleve->obtenirClasseActuelle()){
					$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
					$reponse['actualClassName'] = $classe->obtenirNom();
				}
				else{
					$reponse['actualClassName'] = "Non déterminé";
				}

				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$reponse['levelName'] = $niveau->obtenirNom();
					$reponse['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}

					$anneeScolaireSuivante = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');
					
					$anneechangee = false;

					if(!$anneeScolaireSuivante) {
						$anneeScolaireSuivante= $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
						$anneechangee = true;
					}
				
					$estNouveau = !$eleveGestionnaire->estAncienEleve($eleve->obtenirId());
			
					if($niveau->obtenirNom() != "Terminale" && $anneeScolaireSuivante)
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
					
						if($eleve->obtenirRepriseNiveau())
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else if($anneechangee)
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else if($estNouveau)
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else
						{
							if($niveau->obtenirNom() == "TPS")
							{
								$reponse['nextLevelName'] = "PS";
							}
							else if($niveau->obtenirNom() == "PS")
							{
								$reponse['nextLevelName'] = "MS";
							}
							else if($niveau->obtenirNom() == "MS")
							{
								$reponse['nextLevelName'] = "GS";
							}
							else if($niveau->obtenirNom() == "GS")
							{
								$reponse['nextLevelName'] = "CP";
							}
							else if($niveau->obtenirNom() == "CP")
							{
								$reponse['nextLevelName'] = "CE1";
							}
							else if($niveau->obtenirNom() == "CE1")
							{
								$reponse['nextLevelName'] = "CE2";
							}
							else if($niveau->obtenirNom() == "CE2")
							{
								$reponse['nextLevelName'] = "CM1";
							}
							else if($niveau->obtenirNom() == "CM1")
							{
								$reponse['nextLevelName'] = "CM2";
							}
							else if($niveau->obtenirNom() == "CM2")
							{
								$reponse['nextLevelName'] = "6e";
							}
							else if($niveau->obtenirNom() == "6e")
							{
								$reponse['nextLevelName'] = "5e";
							}
							else if($niveau->obtenirNom() == "5e")
							{
								$reponse['nextLevelName'] = "4e";
							}
							else if($niveau->obtenirNom() == "4e")
							{
								$reponse['nextLevelName'] = "3e";
							}
							else if($niveau->obtenirNom() == "3e")
							{
								$reponse['nextLevelName'] = "2nde";
							}
							else if($niveau->obtenirNom() == "2nde")
							{
								$reponse['nextLevelName'] = "1ere";
							}
							else if($niveau->obtenirNom() == "1ere")
							{
								$reponse['nextLevelName'] = "Terminale";
							}
						}
					}
					else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirStatut() == "aInscrire")
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
					else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirRepriseNiveau())
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
					else if($niveau->obtenirNom() == "Terminale")
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
				}
				$listeTotaux = $fraisGestionnaire->obtenirFactureTotalParEleve($eleve->obtenirId());
				$reponse['debit'] = $listeTotaux['debit'];
				$reponse['credit'] = $listeTotaux['credit'];
			}
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
        
    function ObtenirListeEleves()
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirListeEleves();
			foreach ($listeIntermediaire as $eleve) {
				$eleveInfo = array();
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				$eleveInfo['id'] = $eleve->obtenirId();
				$eleveInfo['matricule'] = $eleve->obtenirMatricule();
				$eleveInfo['name'] = $eleve->obtenirNom();
				$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
				$eleveInfo['sex'] = $eleve->obtenirSexe();
				$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
				$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
				$eleveInfo['nationality'] = $eleve->obtenirNationalite();
				$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
				$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
				$eleveInfo['status'] = $eleve->obtenirStatut();
				$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();

				if($eleve->obtenirVilleNaissance())
				{
					$eleveInfo['birthPlace'] = $eleve->obtenirVilleNaissance();
				}
				if($eleve->obtenirReductionBoursiere())
				{
					$eleveInfo['grantDiscount'] = $eleve->obtenirReductionBoursiere();
				}
				else
				{
					$eleveInfo['grantDiscount'] = 0;
				}
				if($eleve->obtenirSecondeNationalite())
				{
					$eleveInfo['secondNationality'] = $eleve->obtenirSecondeNationalite();
				}
				if($eleve->obtenirStatutNational())
				{
					$eleveInfo['nationalStatus'] = $eleve->obtenirStatutNational();
				}
				if($eleve->obtenirRessortissantUE())
				{
					$eleveInfo['UEmember'] = $eleve->obtenirRessortissantUE();
				}
				else
				{
					$eleveInfo['UEmember'] = 0;
				}
				if($eleve->obtenirRepriseNiveau())
				{
					$eleveInfo['levelRestart'] = $eleve->obtenirRepriseNiveau();
				}
				else
				{
					$eleveInfo['levelRestart'] = 0;
				}
				
				$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
				$eleveInfo['actualAcdemicYearName'] = $anneeScolaireEnCours->obtenirNom();
				
				if($eleve->obtenirClasseActuelle()){
					$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
					$eleveInfo['actualClassName'] = $classe->obtenirNom();
				}
				else{
					$eleveInfo['actualClassName'] = "Non déterminé";
				}
				
				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$eleveInfo['levelName'] = $niveau->obtenirNom();
					$eleveInfo['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}
				}
				
				$listeEleves[$eleve->obtenirId()] = $eleveInfo;
			}
			$classeGestionnaire = null;
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreElevesFiltre($critere)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$nombreEleves = $eleveGestionnaire->obtenirNombreElevesFiltre($critere);
			$reponse['total'] = $nombreEleves;
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeElevesFiltre($critere)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$parentGestionnaire = new ParentGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesFiltre($critere);
			$Index = 0;
			foreach ($listeIntermediaire as $eleve) {
				
				$eleveInfo = array();
				if($eleve->obtenirId())
				{
					$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));	
				}

				$eleveInfo['id'] = $eleve->obtenirId();
				$eleveInfo['matricule'] = $eleve->obtenirMatricule();
				$eleveInfo['name'] = $eleve->obtenirNom();
				$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
				$eleveInfo['sex'] = $eleve->obtenirSexe();
				$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
				$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
				$eleveInfo['nationality'] = $eleve->obtenirNationalite();
				$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
				$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
				$eleveInfo['status'] = $eleve->obtenirStatut();
				$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
				$eleveInfo['email'] = $eleve->obtenirEmail();
				$eleveInfo['parentsTel'] = $eleve->obtenirTelephonesParents();
				
				if($eleve->obtenirVilleNaissance())
				{
					$eleveInfo['birthPlace'] = $eleve->obtenirVilleNaissance();
				}
				if($eleve->obtenirReductionBoursiere())
				{
					$eleveInfo['grantDiscount'] = $eleve->obtenirReductionBoursiere();
				}
				else
				{
					$eleveInfo['grantDiscount'] = 0;
				}
				if($eleve->obtenirSecondeNationalite())
				{
					$eleveInfo['secondNationality'] = $eleve->obtenirSecondeNationalite();
				}
				if($eleve->obtenirStatutNational())
				{
					$eleveInfo['nationalStatus'] = $eleve->obtenirStatutNational();
				}
				if($eleve->obtenirRessortissantUE())
				{
					$eleveInfo['UEmember'] = $eleve->obtenirRessortissantUE();
				}
				else
				{
					$eleveInfo['UEmember'] = 0;
				}
				if($eleve->obtenirRepriseNiveau())
				{
					$eleveInfo['levelRestart'] = $eleve->obtenirRepriseNiveau();
				}
				else
				{
					$eleveInfo['levelRestart'] = 0;
				}
				
				$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
				$eleveInfo['actualAcdemicYearName'] = $anneeScolaireEnCours->obtenirNom();
				
				if($eleve->obtenirClasseActuelle()){
					$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
					$eleveInfo['actualClassName'] = $classe->obtenirNom();
				}
				else{
					$eleveInfo['actualClassName'] = "Non déterminé";
				}
				
				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$eleveInfo['levelName'] = $niveau->obtenirNom();
					$eleveInfo['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}
				}
				
				/*$listeRelation = $eleveGestionnaire->obtenirListeRelationParent($IdEleve);
				
				$mailCounter = 0;
				$listeEmail = "";
				
				foreach ($listeRelation as $relation){
					$parent = $parentGestionnaire->obtenirParent($relation->obtenirIdParent());
					if($parent->obtenirEmail()){
						if($mailCounter == 0){
							$listeEmail = $parent->obtenirEmail();
						}
						else{
							$listeEmail = $listeEmail . "," . $parent->obtenirEmail();
						}
						$mailCounter++;
					}
				}

				if($mailCounter > 0){
					$eleveInfo['emails'] = $listeEmail;
				}*/
				
				$listeEleves[$Index++] = $eleveInfo;
			}
			$classeGestionnaire = null;
			$parentGestionnaire = null;
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreElevesAAffecter($critere)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$nombreEleves = $eleveGestionnaire->obtenirNombreElevesAAffecter($critere);
			$reponse['total'] = $nombreEleves;
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeElevesAffectes($critere)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesAffectes($critere);
			foreach ($listeIntermediaire as $eleve) {
				$eleveInfo = array();
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				$eleveInfo['id'] = $eleve->obtenirId();
				$eleveInfo['matricule'] = $eleve->obtenirMatricule();
				$eleveInfo['name'] = $eleve->obtenirNom();
				$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
				$eleveInfo['sex'] = $eleve->obtenirSexe();
				$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
				$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
				$eleveInfo['nationality'] = $eleve->obtenirNationalite();
				$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
				$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
				$eleveInfo['status'] = $eleve->obtenirStatut();
				$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
				
				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$eleveInfo['levelName'] = $niveau->obtenirNom();
					$eleveInfo['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}
				}
				$listeEleves[$eleve->obtenirId()] = $eleveInfo;
			}
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeElevesAAffecter($critere)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesAAffecter($critere);
			foreach ($listeIntermediaire as $eleve) {
				$eleveInfo = array();
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				$eleveInfo['id'] = $eleve->obtenirId();
				$eleveInfo['matricule'] = $eleve->obtenirMatricule();
				$eleveInfo['name'] = $eleve->obtenirNom();
				$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
				$eleveInfo['sex'] = $eleve->obtenirSexe();
				$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
				$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
				$eleveInfo['nationality'] = $eleve->obtenirNationalite();
				$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
				$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
				$eleveInfo['status'] = $eleve->obtenirStatut();
				$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
				
				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$eleveInfo['levelName'] = $niveau->obtenirNom();
					$eleveInfo['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}
				}
				$listeEleves[$eleve->obtenirId()] = $eleveInfo;
			}
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeElevesAvecAbonnement($critere)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			
			$frais = $fraisGestionnaire->obtenirFrais($critere->idFrais);
			if ($frais)
			{
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesAvecAbonnement($critere);
				foreach ($listeIntermediaire as $eleve) {
					$eleveInfo = array();
					$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
		
					$eleveInfo['id'] = $eleve->obtenirId();
					$eleveInfo['matricule'] = $eleve->obtenirMatricule();
					$eleveInfo['name'] = $eleve->obtenirNom();
					$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
					$eleveInfo['sex'] = $eleve->obtenirSexe();
					$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
					$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
					$eleveInfo['nationality'] = $eleve->obtenirNationalite();
					$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
					$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
					$eleveInfo['status'] = $eleve->obtenirStatut();
					$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
					$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
					$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
					$eleveInfo['totalAmount'] = $eleve->obtenirMontant();

					$InclureFrais = false;

					if($frais->obtenirType() == 'assurance' || $frais->obtenirType() == 'cotisation' || $frais->obtenirType() == 'scolarite' || $frais->obtenirType() == 'cantine')
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'inscription' && ($eleve->obtenirStatut() == 'enregistre' || $eleve->obtenirStatut() == 'aInscrire'))
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'reinscription' && $eleve->obtenirStatut() == 'aReinscrire')
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'manuel')
					{
						if($section->obtenirNom() == "Élémentaire" || $section->obtenirNom() == "Collège" || $section->obtenirNom() == "Lycée")
						{
							$InclureFrais = true;
						}
					}
					else if($frais->obtenirType() == 'fourniture')
					{
						if($section->obtenirNom() == "Élémentaire" || ($section->obtenirNom() == "Maternelle" && $niveau->obtenirNom() != "TPS"))
						{
							$InclureFrais = true;
						}
					}

					if($InclureFrais && $eleve->obtenirReduction())
					{
						$eleveInfo['reduction'] = $eleve->obtenirReduction();
					}
					else
					{
						$eleveInfo['reduction'] = "0";
					}
					
					if($eleve->obtenirIdNiveau()){
						$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
						$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
						$eleveInfo['levelName'] = $niveau->obtenirNom();
						$eleveInfo['sectionName'] = $section->obtenirNom();

						if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
							$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
						} else {
							$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
						}
					}
					$listeEleves[$eleve->obtenirId()] = $eleveInfo;
				}
			}
			$fraisGestionnaire = null;
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeElevesSansAbonnement($critere)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			
			$frais = $fraisGestionnaire->obtenirFrais($critere->idFrais);
			if ($frais)
			{
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesSansAbonnement($critere);
				foreach ($listeIntermediaire as $eleve) {
					$eleveInfo = array();
					$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
		
					$eleveInfo['id'] = $eleve->obtenirId();
					$eleveInfo['matricule'] = $eleve->obtenirMatricule();
					$eleveInfo['name'] = $eleve->obtenirNom();
					$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
					$eleveInfo['sex'] = $eleve->obtenirSexe();
					$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
					$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
					$eleveInfo['nationality'] = $eleve->obtenirNationalite();
					$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
					$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
					$eleveInfo['status'] = $eleve->obtenirStatut();
					$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
					$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
					$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
					$eleveInfo['totalAmount'] = $frais->obtenirMontant();
					
					$InclureFrais = false;

					if($frais->obtenirType() == 'assurance' || $frais->obtenirType() == 'cotisation' || $frais->obtenirType() == 'scolarite' || $frais->obtenirType() == 'cantine')
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'inscription' && ($eleve->obtenirStatut() == 'enregistre' || $eleve->obtenirStatut() == 'aInscrire'))
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'reinscription' && $eleve->obtenirStatut() == 'aReinscrire')
					{
						$InclureFrais = true;
					}
					else if($frais->obtenirType() == 'manuel')
					{
						if($section->obtenirNom() == "Élémentaire" || $section->obtenirNom() == "Collège" || $section->obtenirNom() == "Lycée")
						{
							$InclureFrais = true;
						}
					}
					else if($frais->obtenirType() == 'fourniture')
					{
						if($section->obtenirNom() == "Élémentaire" || ($section->obtenirNom() == "Maternelle" && $niveau->obtenirNom() != "TPS"))
						{
							$InclureFrais = true;
						}
					}

					if($InclureFrais && $eleve->obtenirReduction())
					{
						$eleveInfo['reduction'] = $eleve->obtenirReduction();
					}
					else
					{
						$eleveInfo['reduction'] = "0";
					}
					
					if($eleve->obtenirIdNiveau()){
						$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
						$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
						$eleveInfo['levelName'] = $niveau->obtenirNom();
						$eleveInfo['sectionName'] = $section->obtenirNom();

						if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
							$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
						} else {
							$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
						}
					}
					$listeEleves[$eleve->obtenirId()] = $eleveInfo;
				}
			}
			$fraisGestionnaire = null;
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
    function CreerParent($Nom, $Prenoms, $Nationalite, $Profession, $Adresse, $TelephonePortable, $TelephoneFixe, $Email, $IdEleve, $TypeRelation)
    {
        try
        {
			$reponse = array();
			$parentGestionnaire = new ParentGestionnaire();
			$eleveGestionnaire = new EleveGestionnaire();
			if (false)
			{
				$reponse['message'] = "Parent déjà existant";
			}
			else
			{
				$parent = ParentDEleve::create()
									->modifierNom($Nom)
									->modifierPrenoms($Prenoms)
									->modifierNationalite($Nationalite)
									->modifierProfession($Profession)
									->modifierAdresse($Adresse)
									->modifierTelephonePortable($TelephonePortable)
									->modifierTelephoneFixe($TelephoneFixe)
									->modifierEmail($Email)
									->modifierStatut("actif");
									
				$parent = $parentGestionnaire->creerParent($parent);

				if($IdEleve && $TypeRelation)
				{
					$relationPereEleve = RelationParentEleve::create()
										->modifierIdParent($parent->obtenirId())
										->modifierIdEleve($IdEleve)
										->modifierType($TypeRelation);
					$eleveGestionnaire->ajouterRelationParent($relationPereEleve);
				}

				$reponse['id'] = $parent->obtenirId();
			}
			$eleveGestionnaire = null;
			$parentGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ModifierParent($Id, $Nom, $Prenoms, $Nationalite, $Profession, $Adresse, $TelephonePortable, $TelephoneFixe, $Email, $Statut)
    {
        try
        {
			$parentGestionnaire = new ParentGestionnaire();
			$parent = ParentDEleve::create()
								->modifierId($Id)
								->modifierNom($Nom)
								->modifierPrenoms($Prenoms)
								->modifierNationalite($Nationalite)
								->modifierProfession($Profession)
								->modifierAdresse($Adresse)
								->modifierTelephonePortable($TelephonePortable)
								->modifierTelephoneFixe($TelephoneFixe)
								->modifierEmail($Email)
								->modifierStatut($Statut);
								
			$parent = $parentGestionnaire->modifierParent($parent);
			$reponse = array();
			$reponse['id'] = $parent->obtenirId();
			$parentGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirParent($Id)
    {
        try
        {
			$reponse = array();
			$parentGestionnaire = new ParentGestionnaire();
			$parent = $parentGestionnaire->obtenirParent($Id);
			if ($parent)
			{
				$reponse['id'] = $parent->obtenirId();
				$reponse['name'] = $parent->obtenirNom();
				$reponse['firstNames'] = $parent->obtenirPrenoms();
				$reponse['nationality'] = $parent->obtenirNationalite();
				$reponse['occupation'] = $parent->obtenirProfession();
				$reponse['address'] = $parent->obtenirAdresse();
				$reponse['mobilePhone'] = $parent->obtenirTelephonePortable();
				$reponse['homePhone'] = $parent->obtenirTelephoneFixe();
				$reponse['email'] = $parent->obtenirEmail();
				$reponse['status'] = $parent->obtenirStatut();
			}
			$parentGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeParents()
    {
        try
        {
			$listeParents = array();
			$parentGestionnaire = new ParentGestionnaire();
			$listeIntermediaire = $parentGestionnaire->obtenirListeParents();
			foreach ($listeIntermediaire as $parent) {
				$parentInfo = array();
				$parentInfo['id'] = $parent->obtenirId();
				$parentInfo['name'] = $parent->obtenirNom();
				$parentInfo['firstNames'] = $parent->obtenirPrenoms();
				$parentInfo['nationality'] = $parent->obtenirNationalite();
				$parentInfo['occupation'] = $parent->obtenirProfession();
				$parentInfo['address'] = $parent->obtenirAdresse();
				$parentInfo['mobilePhone'] = $parent->obtenirTelephonePortable();
				$parentInfo['homePhone'] = $parent->obtenirTelephoneFixe();
				$parentInfo['email'] = $parent->obtenirEmail();
				$parentInfo['status'] = $parent->obtenirStatut();
				$parentInfo['fullName'] = $parent->obtenirNom() . " " . $parent->obtenirPrenoms();
				$listeParents[$parent->obtenirId()] = $parentInfo;
			}
			$parentGestionnaire = null;
			echo json_encode($listeParents, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeInactifParents()
    {
        try
        {
			$listeParents = array();
			$parentGestionnaire = new ParentGestionnaire();
			$listeIntermediaire = $parentGestionnaire->obtenirListeInactifParents();
			foreach ($listeIntermediaire as $parent) {
				$parentInfo = array();
				$parentInfo['id'] = $parent->obtenirId();
				$parentInfo['name'] = $parent->obtenirNom();
				$parentInfo['firstNames'] = $parent->obtenirPrenoms();
				$parentInfo['nationality'] = $parent->obtenirNationalite();
				$parentInfo['occupation'] = $parent->obtenirProfession();
				$parentInfo['address'] = $parent->obtenirAdresse();
				$parentInfo['mobilePhone'] = $parent->obtenirTelephonePortable();
				$parentInfo['homePhone'] = $parent->obtenirTelephoneFixe();
				$parentInfo['email'] = $parent->obtenirEmail();
				$parentInfo['status'] = $parent->obtenirStatut();
				$listeParents[$parent->obtenirId()] = $parentInfo;
			}
			$parentGestionnaire = null;
			echo json_encode($listeParents, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreParentsFiltre($critere)
    {
        try
        {
			$reponse = array();
			$parentGestionnaire = new ParentGestionnaire();
			$nombreParents = $parentGestionnaire->obtenirNombreParentsFiltre($critere);
			$reponse['total'] = $nombreParents;
			$parentGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeParentsFiltre($critere)
    {
        try
        {
			$listeParents = array();
			$parentGestionnaire = new ParentGestionnaire();
			$listeIntermediaire = $parentGestionnaire->obtenirListeParentsFiltre($critere);
			foreach ($listeIntermediaire as $parent) {
				$parentInfo = array();
				$parentInfo['id'] = $parent->obtenirId();
				$parentInfo['name'] = $parent->obtenirNom();
				$parentInfo['firstNames'] = $parent->obtenirPrenoms();
				$parentInfo['nationality'] = $parent->obtenirNationalite();
				$parentInfo['occupation'] = $parent->obtenirProfession();
				$parentInfo['address'] = $parent->obtenirAdresse();
				$parentInfo['mobilePhone'] = $parent->obtenirTelephonePortable();
				$parentInfo['homePhone'] = $parent->obtenirTelephoneFixe();
				$parentInfo['email'] = $parent->obtenirEmail();
				$parentInfo['status'] = $parent->obtenirStatut();
				$parentInfo['fullName'] = $parent->obtenirNom() . " " . $parent->obtenirPrenoms();
				$listeParents[$parent->obtenirId()] = $parentInfo;
			}
			$parentGestionnaire = null;
			echo json_encode($listeParents, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function CreerSection($Nom, $Description)
    {
        try
        {
			$reponse = array();
			$sectionGestionnaire = new SectionGestionnaire();
			if ($sectionGestionnaire->existeNom($Nom))
			{
				$reponse['message'] = "Section déjà existante";
			}
			else
			{
				$section = Section::create()
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierStatut("actif");
				$section = $sectionGestionnaire->creerSection($section);
				$reponse['id'] = $section->obtenirId();
			}
			$sectionGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierSection($Id, $Nom, $Description, $Statut)
    {
        try
        {
			$reponse = array();
			$sectionGestionnaire = new SectionGestionnaire();
			
			if($sectionGestionnaire->existeAutreNom($Nom, $Id))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else
			{
				$section = Section::create()
									->modifierId($Id)
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierStatut($Statut);
				$section = $sectionGestionnaire->modifierSection($section);
				$reponse['id'] = $section->obtenirId();
			}
			$sectionGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirSection($Id)
    {
        try
        {
			$reponse = array();
			$sectionGestionnaire = new SectionGestionnaire();
			$section = $sectionGestionnaire->obtenirSection($Id);
			if ($section)
			{
				$reponse['id'] = $section->obtenirId();
				$reponse['name'] = $section->obtenirNom();
				$reponse['description'] = $section->obtenirDescription();
				$reponse['status'] = $section->obtenirStatut();
			}
			$sectionGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeSections()
    {
        try
        {
			$listeSections = array();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $sectionGestionnaire->obtenirListeSections();
			foreach ($listeIntermediaire as $section) {
				$sectionInfo = array();
				$sectionInfo['id'] = $section->obtenirId();
				$sectionInfo['name'] = $section->obtenirNom();
				$sectionInfo['description'] = $section->obtenirDescription();
				$sectionInfo['status'] = $section->obtenirStatut();
				$listeSections[$section->obtenirId()] = $sectionInfo;
			}
			$sectionGestionnaire = null;
			echo json_encode($listeSections, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeInactifSections()
    {
        try
        {
			$listeSections = array();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $sectionGestionnaire->obtenirListeInactifSections();
			foreach ($listeIntermediaire as $section) {
				$sectionInfo = array();
				$sectionInfo['id'] = $section->obtenirId();
				$sectionInfo['name'] = $section->obtenirNom();
				$sectionInfo['description'] = $section->obtenirDescription();
				$sectionInfo['status'] = $section->obtenirStatut();
				$listeSections[$section->obtenirId()] = $sectionInfo;
			}
			$sectionGestionnaire = null;
			echo json_encode($listeSections, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreSectionsFiltre($critere)
    {
        try
        {
			$reponse = array();
			$sectionGestionnaire = new SectionGestionnaire();
			$nombreSections = $sectionGestionnaire->obtenirNombreSectionsFiltre($critere);
			$reponse['total'] = $nombreSections;
			$sectionGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeSectionsFiltre($critere)
    {
        try
        {
			$listeSections = array();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $sectionGestionnaire->obtenirListeSectionsFiltre($critere);
			foreach ($listeIntermediaire as $section) {
				$sectionInfo = array();
				$sectionInfo['id'] = $section->obtenirId();
				$sectionInfo['name'] = $section->obtenirNom();
				$sectionInfo['description'] = $section->obtenirDescription();
				$sectionInfo['status'] = $section->obtenirStatut();
				$listeSections[$section->obtenirId()] = $sectionInfo;
			}
			$sectionGestionnaire = null;
			echo json_encode($listeSections, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function CreerNiveau($Nom, $Description, $IdSection)
    {
        try
        {
			$reponse = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			if ($niveauGestionnaire->existeNom($Nom))
			{
				$reponse['message'] = "Niveau déjà existant";
			}
			else
			{
				$niveau = Niveau::create()
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierIdSection($IdSection)
									->modifierStatut("actif");
				$niveau = $niveauGestionnaire->creerNiveau($niveau);
				$reponse['id'] = $niveau->obtenirId();
			}
			$niveauGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierNiveau($Id, $Nom, $Description, $IdSection, $Statut)
    {
        try
        {
			$reponse = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			if($niveauGestionnaire->existeAutreNom($Nom, $Id))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else
			{
				$niveau = Niveau::create()
									->modifierId($Id)
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierIdSection($IdSection)
									->modifierStatut($Statut);
				$niveau = $niveauGestionnaire->modifierNiveau($niveau);
				$reponse['id'] = $niveau->obtenirId();

			}
			$niveauGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNiveau($Id)
    {
        try
        {
			$reponse = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			$niveau = $niveauGestionnaire->obtenirNiveau($Id);
			if ($niveau)
			{
				$reponse['id'] = $niveau->obtenirId();
				$reponse['name'] = $niveau->obtenirNom();
				$reponse['description'] = $niveau->obtenirDescription();
				$reponse['sectionId'] = $niveau->obtenirIdSection();
				$reponse['status'] = $niveau->obtenirStatut();
			}
			$niveauGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeNiveaux()
    {
        try
        {
			$listeNiveaux = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			
			$listeIntermediaire = $niveauGestionnaire->obtenirListeNiveaux();
			foreach ($listeIntermediaire as $niveau) {
				$niveauInfo = array();
				$niveauInfo['id'] = $niveau->obtenirId();
				$niveauInfo['name'] = $niveau->obtenirNom();
				$niveauInfo['description'] = $niveau->obtenirDescription();
				$niveauInfo['sectionId'] = $niveau->obtenirIdSection();
				$niveauInfo['status'] = $niveau->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
				
				$niveauInfo['sectionName'] = $section->obtenirNom();
				
				$listeNiveaux[$niveau->obtenirId()] = $niveauInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			echo json_encode($listeNiveaux, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeInactifNiveaux()
    {
        try
        {
			$listeNiveaux = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			
			$listeIntermediaire = $niveauGestionnaire->obtenirListeInactifNiveaux();
			foreach ($listeIntermediaire as $niveau) {
				$niveauInfo = array();
				$niveauInfo['id'] = $niveau->obtenirId();
				$niveauInfo['name'] = $niveau->obtenirNom();
				$niveauInfo['description'] = $niveau->obtenirDescription();
				$niveauInfo['sectionId'] = $niveau->obtenirIdSection();
				$niveauInfo['status'] = $niveau->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
				
				$niveauInfo['sectionName'] = $section->obtenirNom();
				
				$listeNiveaux[$niveau->obtenirId()] = $niveauInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			echo json_encode($listeNiveaux, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreNiveauxFiltre($critere)
    {
        try
        {
			$reponse = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			$nombreNiveaux = $niveauGestionnaire->obtenirNombreNiveauxFiltre($critere);
			$reponse['total'] = $nombreNiveaux;
			$niveauGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeNiveauxFiltre($critere)
    {
        try
        {
			$listeNiveaux = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $niveauGestionnaire->obtenirListeNiveauxFiltre($critere);
			foreach ($listeIntermediaire as $niveau) {
				$niveauInfo = array();
				$niveauInfo['id'] = $niveau->obtenirId();
				$niveauInfo['name'] = $niveau->obtenirNom();
				$niveauInfo['description'] = $niveau->obtenirDescription();
				$niveauInfo['sectionId'] = $niveau->obtenirIdSection();
				$niveauInfo['status'] = $niveau->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
				
				$niveauInfo['sectionName'] = $section->obtenirNom();
				
				$listeNiveaux[$niveau->obtenirId()] = $niveauInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			echo json_encode($listeNiveaux, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function CreerProfesseur($Prenoms, $Nom, $Mobilite, $Discipline, $IdSection, $IdNiveau, $NomSection)
	{
		try
		{
			$reponse = array();
			$professeurGestionnaire = new ProfesseurGestionnaire();

			if($NomSection)
			{
				$sectionGestionnaire = new SectionGestionnaire();
				$section = $sectionGestionnaire->obtenirSectionParNom($NomSection);
				if($section)
				{
					$IdSection = $section->obtenirId();
				}
				else
				{
					$reponse['message'] = "Section " . $NomSection . " non trouvée.";
				}
			}
			if($IdSection)
			{
				$professeur = Professeur::create()
					->modifierPrenoms($Prenoms)
					->modifierNom($Nom)
					->modifierMobilite($Mobilite)
					->modifierDiscipline($Discipline)
					->modifierIdSection($IdSection)
					->modifierIdNiveau($IdNiveau)
					->modifierStatut('actif');
				$professeur = $professeurGestionnaire->creerProfesseur($professeur);
				$reponse['id'] = $professeur->obtenirId();
			}
			$professeurGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
		catch(Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}

	function ModifierProfesseur($Id, $Prenoms, $Nom, $Mobilite, $Discipline, $IdSection, $IdNiveau, $Statut)
	{
		try
		{
			$professeurGestionnaire = new ProfesseurGestionnaire();
			$professeur = Professeur::create()
				->modifierId($Id)
				->modifierPrenoms($Prenoms)
				->modifierNom($Nom)
				->modifierMobilite($Mobilite)
				->modifierDiscipline($Discipline)
				->modifierIdSection($IdSection)
				->modifierIdNiveau($IdNiveau)
				->modifierStatut($Statut);
			$professeur = $professeurGestionnaire->modifierProfesseur($professeur);
			$reponse = array();
			$reponse['id'] = $professeur->obtenirId();
			$professeurGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function ObtenirProfesseur($Id)
	{
		try
		{
			$reponse = array();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			$professeur = $professeurGestionnaire->obtenirProfesseur($Id);
			if ($professeur)
			{
				$reponse['id'] = $professeur->obtenirId();
				$reponse['firstNames'] = $professeur->obtenirPrenoms();
				$reponse['name'] = $professeur->obtenirNom();
				$reponse['mobility'] = $professeur->obtenirMobilite();
				$reponse['discipline'] = $professeur->obtenirDiscipline();
				$reponse['sectionId'] = $professeur->obtenirIdSection();
				$reponse['levelId'] = $professeur->obtenirIdNiveau();
				$reponse['status'] = $professeur->obtenirStatut();
			}
			$professeurGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function ObtenirListeProfesseurs()
	{
		try
		{
			$listeProfesseurs = array();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $professeurGestionnaire->obtenirListeProfesseurs();
			foreach ($listeIntermediaire as $professeur) {
				$professeurInfo = array();
				$professeurInfo['id'] = $professeur->obtenirId();
				$professeurInfo['firstNames'] = $professeur->obtenirPrenoms();
				$professeurInfo['name'] = $professeur->obtenirNom();
				$professeurInfo['mobility'] = $professeur->obtenirMobilite();
				$professeurInfo['discipline'] = $professeur->obtenirDiscipline();
				$professeurInfo['sectionId'] = $professeur->obtenirIdSection();
				$professeurInfo['levelId'] = $professeur->obtenirIdNiveau();
				$professeurInfo['status'] = $professeur->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($professeur->obtenirIdSection());
				$professeurInfo['sectionName'] = $section->obtenirNom();
				
				if($professeur->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($professeur->obtenirIdNiveau());
					$professeurInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeProfesseurs[$professeur->obtenirId()] = $professeurInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			$professeurGestionnaire = null;
			echo json_encode($listeProfesseurs, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}

    function ObtenirListeInactifProfesseurs()
    {
        try
        {
			$listeProfesseurs = array();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $professeurGestionnaire->obtenirListeInactifProfesseurs();
			foreach ($listeIntermediaire as $professeur) {
				$professeurInfo = array();
				$professeurInfo['id'] = $professeur->obtenirId();
				$professeurInfo['firstNames'] = $professeur->obtenirPrenoms();
				$professeurInfo['name'] = $professeur->obtenirNom();
				$professeurInfo['mobility'] = $professeur->obtenirMobilite();
				$professeurInfo['discipline'] = $professeur->obtenirDiscipline();
				$professeurInfo['sectionId'] = $professeur->obtenirIdSection();
				$professeurInfo['levelId'] = $professeur->obtenirIdNiveau();
				$professeurInfo['status'] = $professeur->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($professeur->obtenirIdSection());
				$professeurInfo['sectionName'] = $section->obtenirNom();
				
				if($professeur->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($professeur->obtenirIdNiveau());
					$professeurInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeProfesseurs[$professeur->obtenirId()] = $professeurInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			$professeurGestionnaire = null;
			echo json_encode($listeProfesseurs, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreProfesseursFiltre($critere)
    {
        try
        {
			$reponse = array();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			$nombreProfesseurs = $professeurGestionnaire->obtenirNombreProfesseursFiltre($critere);
			$reponse['total'] = $nombreProfesseurs;
			$professeurGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeProfesseursFiltre($critere)
    {
        try
        {
			$listeProfesseurs = array();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$listeIntermediaire = $professeurGestionnaire->obtenirListeProfesseursFiltre($critere);
			foreach ($listeIntermediaire as $professeur) {
				$professeurInfo = array();
				$professeurInfo['id'] = $professeur->obtenirId();
				$professeurInfo['firstNames'] = $professeur->obtenirPrenoms();
				$professeurInfo['name'] = $professeur->obtenirNom();
				$professeurInfo['mobility'] = $professeur->obtenirMobilite();
				$professeurInfo['discipline'] = $professeur->obtenirDiscipline();
				$professeurInfo['sectionId'] = $professeur->obtenirIdSection();
				$professeurInfo['levelId'] = $professeur->obtenirIdNiveau();
				$professeurInfo['status'] = $professeur->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($professeur->obtenirIdSection());
				$professeurInfo['sectionName'] = $section->obtenirNom();
				
				if($professeur->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($professeur->obtenirIdNiveau());
					$professeurInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeProfesseurs[$professeur->obtenirId()] = $professeurInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			$professeurGestionnaire = null;
			echo json_encode($listeProfesseurs, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function CreerClasse($Nom, $Description, $IdAnneeScolaire, $IdNiveau, $Capacite, $IdProfesseur, $NomAnneeScolaire, $NomNiveau, $NomProfesseur)
    {
        try
        {
			$reponse = array();
			$classeGestionnaire = new ClasseGestionnaire();
			if ($classeGestionnaire->existeNom($Nom, $IdAnneeScolaire, $IdNiveau))
			{
				$reponse['message'] = "Classe déjà existante";
			}
			else
			{
				if($NomAnneeScolaire)
				{
					$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParNom($NomAnneeScolaire);
					if($anneeScolaire)
					{
						$IdAnneeScolaire = $anneeScolaire->obtenirId();
					}
					else
					{
						$reponse['message'] = "Année " . $NomAnneeScolaire . " non trouvée.";
					}
				}
				if($NomNiveau)
				{
					$niveauGestionnaire = new NiveauGestionnaire();
					$niveau = $niveauGestionnaire->obtenirNiveauParNom($NomNiveau);
					if($niveau)
					{
						$IdNiveau = $niveau->obtenirId();
					}
					else
					{
						$reponse['message'] = "Niveau " . $NomNiveau . " non trouvé.";
					}
				}
				if($NomProfesseur)
				{
					$professeurGestionnaire = new ProfesseurGestionnaire();
					$professeur = $professeurGestionnaire->obtenirProfesseurParNom($NomProfesseur);
					if($professeur)
					{
						$IdProfesseur = $professeur->obtenirId();
					}
					else
					{
						$reponse['message'] = "Professeur " . $NomProfesseur . " non trouvé.";
					}
				}

				if($IdAnneeScolaire && $IdNiveau)
				{
					$classe = Classe::create()
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierIdAnneeScolaire($IdAnneeScolaire)
									->modifierIdNiveau($IdNiveau)
									->modifierCapacite($Capacite)
									->modifierIdProfesseur($IdProfesseur)
									->modifierStatut("actif");
					$classe = $classeGestionnaire->creerClasse($classe);
					$reponse['id'] = $classe->obtenirId();
				}
			}
			$classeGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierClasse($Id, $Nom, $Description, $IdAnneeScolaire, $IdNiveau, $Capacite, $IdProfesseur, $Statut)
    {
        try
        {
			$reponse = array();
			$classeGestionnaire = new ClasseGestionnaire();
			
			if($classeGestionnaire->existeAutreNom($Nom, $IdAnneeScolaire, $IdNiveau, $Id))
			{
				$reponse['message'] = "Nom déjà existant";
			}
			else
			{
				$classe = Classe::create()
									->modifierId($Id)
									->modifierNom($Nom)
									->modifierDescription($Description)
									->modifierIdAnneeScolaire($IdAnneeScolaire)
									->modifierIdNiveau($IdNiveau)
									->modifierCapacite($Capacite)
									->modifierIdProfesseur($IdProfesseur)
									->modifierStatut($Statut);
				$classe = $classeGestionnaire->modifierClasse($classe);
				$reponse['id'] = $classe->obtenirId();
			}
			$classeGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirClasse($Id)
    {
        try
        {
			$reponse = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$classe = $classeGestionnaire->obtenirClasse($Id);
			if ($classe)
			{
				$reponse['id'] = $classe->obtenirId();
				$reponse['name'] = $classe->obtenirNom();
				$reponse['description'] = $classe->obtenirDescription();
				$reponse['academicYearId'] = $classe->obtenirIdAnneeScolaire();
				$reponse['levelId'] = $classe->obtenirIdNiveau();
				$reponse['capacity'] = $classe->obtenirCapacite();
				$reponse['teacherId'] = $classe->obtenirIdProfesseur();
				$reponse['status'] = $classe->obtenirStatut();
			}
			$classeGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeClasses()
    {
        try
        {
			$listeClasses = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			
			$listeIntermediaire = $classeGestionnaire->obtenirListeClasses();
			foreach ($listeIntermediaire as $classe) {
				$classeInfo = array();
				$classeInfo['id'] = $classe->obtenirId();
				$classeInfo['name'] = $classe->obtenirNom();
				$classeInfo['description'] = $classe->obtenirDescription();
				$classeInfo['academicYearId'] = $classe->obtenirIdAnneeScolaire();
				$classeInfo['levelId'] = $classe->obtenirIdNiveau();
				$classeInfo['capacity'] = $classe->obtenirCapacite();
				$classeInfo['teacherId'] = $classe->obtenirIdProfesseur();
				$classeInfo['status'] = $classe->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
				$niveau = $niveauGestionnaire->obtenirNiveau($classe->obtenirIdNiveau());
				
				$classeInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$classeInfo['levelName'] = $niveau->obtenirNom();
				$classeInfo['fullName'] = $classe->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($classe->obtenirIdProfesseur())
				{
					$professeur = $professeurGestionnaire->obtenirProfesseur($classe->obtenirIdProfesseur());
					$classeInfo['teacherName'] = $professeur->obtenirNom() . " " . $professeur->obtenirPrenoms();
				}
				
				$listeClasses[$classe->obtenirId()] = $classeInfo;
			}
			$classeGestionnaire = null;
			echo json_encode($listeClasses, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeInactifClasses()
    {
        try
        {
			$listeClasses = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			
			$listeIntermediaire = $classeGestionnaire->obtenirListeInactifClasses();
			foreach ($listeIntermediaire as $classe) {
				$classeInfo = array();
				$classeInfo['id'] = $classe->obtenirId();
				$classeInfo['name'] = $classe->obtenirNom();
				$classeInfo['description'] = $classe->obtenirDescription();
				$classeInfo['academicYearId'] = $classe->obtenirIdAnneeScolaire();
				$classeInfo['levelId'] = $classe->obtenirIdNiveau();
				$classeInfo['capacity'] = $classe->obtenirCapacite();
				$classeInfo['teacherId'] = $classe->obtenirIdProfesseur();
				$classeInfo['status'] = $classe->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
				$niveau = $niveauGestionnaire->obtenirNiveau($classe->obtenirIdNiveau());
				
				$classeInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$classeInfo['levelName'] = $niveau->obtenirNom();
				$classeInfo['fullName'] = $classe->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($classe->obtenirIdProfesseur())
				{
					$professeur = $professeurGestionnaire->obtenirProfesseur($classe->obtenirIdProfesseur());
					$classeInfo['teacherName'] = $professeur->obtenirNom() . " " . $professeur->obtenirPrenoms();
				}
				
				$listeClasses[$classe->obtenirId()] = $classeInfo;
			}
			$classeGestionnaire = null;
			echo json_encode($listeClasses, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreClassesFiltre($critere)
    {
        try
        {
			$reponse = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$nombreClasses = $classeGestionnaire->obtenirNombreClassesFiltre($critere);
			$reponse['total'] = $nombreClasses;
			$classeGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeClassesFiltre($critere)
    {
        try
        {
			$listeClasses = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			
			$listeIntermediaire = $classeGestionnaire->obtenirListeClassesFiltre($critere);
			foreach ($listeIntermediaire as $classe) {
				$classeInfo = array();
				$classeInfo['id'] = $classe->obtenirId();
				$classeInfo['name'] = $classe->obtenirNom();
				$classeInfo['description'] = $classe->obtenirDescription();
				$classeInfo['academicYearId'] = $classe->obtenirIdAnneeScolaire();
				$classeInfo['levelId'] = $classe->obtenirIdNiveau();
				$classeInfo['capacity'] = $classe->obtenirCapacite();
				$classeInfo['teacherId'] = $classe->obtenirIdProfesseur();
				$classeInfo['status'] = $classe->obtenirStatut();
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
				$niveau = $niveauGestionnaire->obtenirNiveau($classe->obtenirIdNiveau());
				
				$classeInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$classeInfo['levelName'] = $niveau->obtenirNom();
				$classeInfo['fullName'] = $classe->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($classe->obtenirIdProfesseur())
				{
					$professeur = $professeurGestionnaire->obtenirProfesseur($classe->obtenirIdProfesseur());
					$classeInfo['teacherName'] = $professeur->obtenirNom() . " " . $professeur->obtenirPrenoms();
				}

				$listeClasses[$classe->obtenirId()] = $classeInfo;
			}
			$classeGestionnaire = null;
			echo json_encode($listeClasses, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeClassesPourSelection($IdAnneeScolaire)
    {
        try
        {
			$listeClasses = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			
			$listeIntermediaire = $classeGestionnaire->obtenirListeClassesPourSelection($IdAnneeScolaire);
			foreach ($listeIntermediaire as $classe) {
				$classeInfo = array();
				$classeInfo['id'] = $classe->obtenirId();
				$classeInfo['name'] = $classe->obtenirNom();
				$classeInfo['description'] = $classe->obtenirDescription();
				$classeInfo['academicYearId'] = $classe->obtenirIdAnneeScolaire();
				$classeInfo['levelId'] = $classe->obtenirIdNiveau();
				$classeInfo['capacity'] = $classe->obtenirCapacite();
				$classeInfo['teacherId'] = $classe->obtenirIdProfesseur();
				$classeInfo['status'] = $classe->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
				$niveau = $niveauGestionnaire->obtenirNiveau($classe->obtenirIdNiveau());
				
				$classeInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$classeInfo['levelName'] = $niveau->obtenirNom();
				$classeInfo['fullName'] = $classe->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($classe->obtenirIdProfesseur())
				{
					$professeur = $professeurGestionnaire->obtenirProfesseur($classe->obtenirIdProfesseur());
					$classeInfo['teacherName'] = $professeur->obtenirNom() . " " . $professeur->obtenirPrenoms();
				}

				$listeClasses[$classe->obtenirId()] = $classeInfo;
			}
			$classeGestionnaire = null;
			echo json_encode($listeClasses, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function CreerFrais($Type, $Nom, $Montant, $Frequence, $IdSection, $IdNiveau, $IdAnneeScolaire)
    {
        try
        {
			$reponse = array();
			$fraisGestionnaire = new FraisGestionnaire();
			
			if ($IdNiveau)
			{
				if($fraisGestionnaire->existeFraisSpecifique($Type, $Frequence, $IdSection, $IdNiveau, $IdAnneeScolaire))
				{
					$reponse['message'] = "Frais déjà existant";
				}
				else
				{
					$frais = Frais::create()
									->modifierType($Type)
									->modifierNom($Nom)
									->modifierMontant($Montant)
									->modifierFrequence($Frequence)
									->modifierIdSection($IdSection)
									->modifierIdNiveau($IdNiveau)
									->modifierIdAnneeScolaire($IdAnneeScolaire)
									->modifierStatut("actif");

					$frais = $fraisGestionnaire->creerFrais($frais);
					$reponse['id'] = $frais->obtenirId();
				}
			}
			else if ($fraisGestionnaire->existeFraisGeneral($Type, $Frequence, $IdSection, $IdAnneeScolaire))
			{
				$reponse['message'] = "Frais déjà existant";
			}
			else
			{
				$frais = Frais::create()
								->modifierType($Type)
								->modifierNom($Nom)
								->modifierMontant($Montant)
								->modifierFrequence($Frequence)
								->modifierIdSection($IdSection)
								->modifierIdNiveau($IdNiveau)
								->modifierIdAnneeScolaire($IdAnneeScolaire)
								->modifierStatut("actif");

				$frais = $fraisGestionnaire->creerFrais($frais);
				$reponse['id'] = $frais->obtenirId();
			}
			$fraisGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierFrais($Id, $Type, $Nom, $Montant, $Frequence, $IdSection, $IdNiveau, $IdAnneeScolaire, $Statut)
    {
        try
        {
			$reponse = array();
			$fraisGestionnaire = new FraisGestionnaire();
			
			if ($IdNiveau)
			{
				if ($fraisGestionnaire->existeAutreFraisSpecifique($Type, $Frequence, $IdSection, $IdNiveau, $IdAnneeScolaire, $Id))
				{
					$reponse['message'] = "Frais déjà existant";
				}
				else
				{
					$frais = Frais::create()
									->modifierId($Id)
									->modifierType($Type)
									->modifierNom($Nom)
									->modifierMontant($Montant)
									->modifierFrequence($Frequence)
									->modifierIdSection($IdSection)
									->modifierIdNiveau($IdNiveau)
									->modifierIdAnneeScolaire($IdAnneeScolaire)
									->modifierStatut($Statut);

					$frais = $fraisGestionnaire->modifierFrais($frais);
					$reponse['id'] = $frais->obtenirId();
				}
			}
			else if ($fraisGestionnaire->existeAutreFraisGeneral($Type, $Frequence, $IdSection, $IdAnneeScolaire, $Id))
			{
				$reponse['message'] = "Frais déjà existant";
			}
			else
			{
				$frais = Frais::create()
								->modifierId($Id)
								->modifierType($Type)
								->modifierNom($Nom)
								->modifierMontant($Montant)
								->modifierFrequence($Frequence)
								->modifierIdSection($IdSection)
								->modifierIdNiveau($IdNiveau)
								->modifierIdAnneeScolaire($IdAnneeScolaire)
								->modifierStatut($Statut);

				$frais = $fraisGestionnaire->modifierFrais($frais);
				$reponse['id'] = $frais->obtenirId();
			}

			$fraisGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirFrais($Id)
    {
        try
        {
			$reponse = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$frais = $fraisGestionnaire->obtenirFrais($Id);
			if ($frais)
			{
				$reponse['id'] = $frais->obtenirId();
				$reponse['type'] = $frais->obtenirType();
				$reponse['name'] = $frais->obtenirNom();
				$reponse['amount'] = $frais->obtenirMontant();
				$reponse['frequence'] = $frais->obtenirFrequence();
				$reponse['sectionId'] = $frais->obtenirIdSection();
				$reponse['levelId'] = $frais->obtenirIdNiveau();
				$reponse['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$reponse['status'] = $frais->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());				
				$reponse['academicYearName'] = $anneeScolaire->obtenirNom();
				$reponse['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
			}
			$fraisGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeFrais()
    {
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $fraisGestionnaire->obtenirListeFrais();
			foreach ($listeIntermediaire as $frais) {
				$fraisInfo = array();
				$fraisInfo['id'] = $frais->obtenirId();
				$fraisInfo['type'] = $frais->obtenirType();
				$fraisInfo['name'] = $frais->obtenirNom();
				$fraisInfo['amount'] = $frais->obtenirMontant();
				$fraisInfo['frequence'] = $frais->obtenirFrequence();
				$fraisInfo['sectionId'] = $frais->obtenirIdSection();
				$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
				$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$fraisInfo['status'] = $frais->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				
				$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$fraisInfo['sectionName'] = $section->obtenirNom();
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($frais->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($frais->obtenirIdNiveau());
					$fraisInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeFrais[$frais->obtenirId()] = $fraisInfo;
			}
			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeNiveauxParSection($IdSection)
	{
        try
        {
			$listeNiveaux = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			
			$listeIntermediaire = $niveauGestionnaire->obtenirListeNiveauxParSection($IdSection);
			foreach ($listeIntermediaire as $niveau) {
				$niveauInfo = array();
				$niveauInfo['id'] = $niveau->obtenirId();
				$niveauInfo['name'] = $niveau->obtenirNom();
				$niveauInfo['description'] = $niveau->obtenirDescription();
				$niveauInfo['sectionId'] = $niveau->obtenirIdSection();
				$niveauInfo['status'] = $niveau->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
				
				$niveauInfo['sectionName'] = $section->obtenirNom();
				
				$listeNiveaux[$niveau->obtenirId()] = $niveauInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			echo json_encode($listeNiveaux, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function ObtenirListeNiveauxAAffecter($IdNiveau)
	{
        try
        {
			$listeNiveaux = array();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();

			$niveau = $niveauGestionnaire->obtenirNiveau($IdNiveau);

			if($niveau)
			{
				$niveauInfo = array();
				$niveauInfo['id'] = $niveau->obtenirId();
				$niveauInfo['name'] = $niveau->obtenirNom();
				$niveauInfo['description'] = $niveau->obtenirDescription();
				$niveauInfo['sectionId'] = $niveau->obtenirIdSection();
				$niveauInfo['status'] = $niveau->obtenirStatut();
				
				$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
				
				$niveauInfo['sectionName'] = $section->obtenirNom();
				
				$listeNiveaux[$niveau->obtenirId()] = $niveauInfo;
			
				$niveauPrecedent = null;
			
				if($niveau->obtenirNom() == "PS")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("TPS");
				}
				else if($niveau->obtenirNom() == "MS")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("PS");
				}
				else if($niveau->obtenirNom() == "GS")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("MS");
				}
				else if($niveau->obtenirNom() == "CP")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("GS");
				}
				else if($niveau->obtenirNom() == "CE1")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("CP");
				}
				else if($niveau->obtenirNom() == "CE2")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("CE1");
				}
				else if($niveau->obtenirNom() == "CM1")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("CE2");
				}
				else if($niveau->obtenirNom() == "CM2")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("CM1");
				}
				else if($niveau->obtenirNom() == "6e")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("CM2");
				}
				else if($niveau->obtenirNom() == "5e")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("6e");
				}
				else if($niveau->obtenirNom() == "4e")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("5e");
				}
				else if($niveau->obtenirNom() == "3e")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("4e");
				}
				else if($niveau->obtenirNom() == "2nde")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("3e");
				}
				else if($niveau->obtenirNom() == "1ere")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("2nde");
				}
				else if($niveau->obtenirNom() == "Terminale")
				{
					$niveauPrecedent = $niveauGestionnaire->obtenirNiveauParNom("1ere");
				}
					
				if($niveauPrecedent)
				{
					$niveauPrecedentInfo = array();
					$niveauPrecedentInfo['id'] = $niveauPrecedent->obtenirId();
					$niveauPrecedentInfo['name'] = $niveauPrecedent->obtenirNom();
					$niveauPrecedentInfo['description'] = $niveauPrecedent->obtenirDescription();
					$niveauPrecedentInfo['sectionId'] = $niveauPrecedent->obtenirIdSection();
					$niveauPrecedentInfo['status'] = $niveauPrecedent->obtenirStatut();
					
					$sectionPrecedente = $sectionGestionnaire->obtenirSection($niveauPrecedent->obtenirIdSection());
					
					$niveauPrecedentInfo['sectionName'] = $sectionPrecedente->obtenirNom();
					
					$listeNiveaux[$niveauPrecedent->obtenirId()] = $niveauPrecedentInfo;
				}
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			echo json_encode($listeNiveaux, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeFraisParSection($IdSection)
	{
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $fraisGestionnaire->obtenirListeFraisParSection($IdSection);
			foreach ($listeIntermediaire as $frais) {
				$fraisInfo = array();
				$fraisInfo['id'] = $frais->obtenirId();
				$fraisInfo['type'] = $frais->obtenirType();
				$fraisInfo['name'] = $frais->obtenirNom();
				$fraisInfo['amount'] = $frais->obtenirMontant();
				$fraisInfo['frequence'] = $frais->obtenirFrequence();
				$fraisInfo['sectionId'] = $frais->obtenirIdSection();
				$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
				$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$fraisInfo['status'] = $frais->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				
				$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$fraisInfo['sectionName'] = $section->obtenirNom();
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($frais->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($frais->obtenirIdNiveau());
					$fraisInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeFrais[$frais->obtenirId()] = $fraisInfo;
			}
			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeFraisParNiveau($IdNiveau, $IdSection)
	{
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();

			if($IdSection && $IdSection == 'all'){
				$niveauCible = $niveauGestionnaire->obtenirNiveau($IdNiveau);
				$sectionCible = $sectionGestionnaire->obtenirSection($niveauCible->obtenirIdSection());
				$IdSection = $sectionCible->obtenirId();
			}
			
			$listeIntermediaire = $fraisGestionnaire->obtenirListeFraisParNiveau($IdNiveau, $IdSection);
			foreach ($listeIntermediaire as $frais) {
				$fraisInfo = array();
				$fraisInfo['id'] = $frais->obtenirId();
				$fraisInfo['type'] = $frais->obtenirType();
				$fraisInfo['name'] = $frais->obtenirNom();
				$fraisInfo['amount'] = $frais->obtenirMontant();
				$fraisInfo['frequence'] = $frais->obtenirFrequence();
				$fraisInfo['sectionId'] = $frais->obtenirIdSection();
				$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
				$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$fraisInfo['status'] = $frais->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				
				$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$fraisInfo['sectionName'] = $section->obtenirNom();
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($frais->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($frais->obtenirIdNiveau());
					$fraisInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeFrais[$frais->obtenirId()] = $fraisInfo;
			}
			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
						

    function ObtenirListeInactifFrais()
    {
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $fraisGestionnaire->obtenirListeInactifFrais();
			foreach ($listeIntermediaire as $frais) {
				$fraisInfo = array();
				$fraisInfo['id'] = $frais->obtenirId();
				$fraisInfo['type'] = $frais->obtenirType();
				$fraisInfo['name'] = $frais->obtenirNom();
				$fraisInfo['amount'] = $frais->obtenirMontant();
				$fraisInfo['frequence'] = $frais->obtenirFrequence();
				$fraisInfo['sectionId'] = $frais->obtenirIdSection();
				$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
				$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$fraisInfo['status'] = $frais->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				
				$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$fraisInfo['sectionName'] = $section->obtenirNom();
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($frais->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($frais->obtenirIdNiveau());
					$fraisInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeFrais[$frais->obtenirId()] = $fraisInfo;
			}
			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirNombreFraisFiltre($critere)
    {
        try
        {
			$reponse = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$nombreFrais = $fraisGestionnaire->obtenirNombreFraisFiltre($critere);
			$reponse['total'] = $nombreFrais;
			$fraisGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }

    function ObtenirListeFraisFiltre($critere)
    {
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $fraisGestionnaire->obtenirListeFraisFiltre($critere);
			foreach ($listeIntermediaire as $frais) {
				$fraisInfo = array();
				$fraisInfo['id'] = $frais->obtenirId();
				$fraisInfo['type'] = $frais->obtenirType();
				$fraisInfo['name'] = $frais->obtenirNom();
				$fraisInfo['amount'] = $frais->obtenirMontant();
				$fraisInfo['frequence'] = $frais->obtenirFrequence();
				$fraisInfo['sectionId'] = $frais->obtenirIdSection();
				$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
				$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$fraisInfo['status'] = $frais->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				
				$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$fraisInfo['sectionName'] = $section->obtenirNom();
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($frais->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($frais->obtenirIdNiveau());
					$fraisInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$listeFrais[$frais->obtenirId()] = $fraisInfo;
			}
			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeFraisPourSelection()
    {
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $fraisGestionnaire->obtenirListeFraisPourSelection();
			foreach ($listeIntermediaire as $frais) {
				$fraisInfo = array();
				$fraisInfo['id'] = $frais->obtenirId();
				$fraisInfo['type'] = $frais->obtenirType();
				$fraisInfo['name'] = $frais->obtenirNom();
				$fraisInfo['amount'] = $frais->obtenirMontant();
				$fraisInfo['frequence'] = $frais->obtenirFrequence();
				$fraisInfo['sectionId'] = $frais->obtenirIdSection();
				$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
				$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$fraisInfo['status'] = $frais->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				
				$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$fraisInfo['sectionName'] = $section->obtenirNom();
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($frais->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($frais->obtenirIdNiveau());
					$fraisInfo['levelName'] = $niveau->obtenirNom();
				}
				
				
				$listeFrais[$frais->obtenirId()] = $fraisInfo;
			}
			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirFraisPourEleve($IdFrais, $IdEleve)
    {
        try
        {
			$reponse = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$frais = $fraisGestionnaire->obtenirFraisPourEleve($IdFrais, $IdEleve);
			if ($frais)
			{
				$reponse['id'] = $frais->obtenirId();
				$reponse['type'] = $frais->obtenirType();
				$reponse['name'] = $frais->obtenirNom();
				$reponse['amount'] = $frais->obtenirMontant();
				$reponse['frequence'] = $frais->obtenirFrequence();
				$reponse['sectionId'] = $frais->obtenirIdSection();
				$reponse['levelId'] = $frais->obtenirIdNiveau();
				$reponse['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$reponse['status'] = $frais->obtenirStatut();
				$reponse['billId'] = $frais->obtenirIdFacture();
				$reponse['parentAmount'] = $frais->obtenirPartParent();
                $reponse['ambassyAmount'] = $frais->obtenirPartAmbassade();
				$reponse['debit'] = $frais->obtenirReliquat();
				$reponse['credit'] = $frais->obtenirSurplus();

				if($frais->obtenirIdFacture()){
					$reponse['receiptNumber'] = substr($frais->obtenirIdFacture(), 24);
					$reponse['totalPaid'] = $fraisGestionnaire->obtenirMontantTotalRecu($frais->obtenirIdFacture());
					$reponse['paymentDate'] = $fraisGestionnaire->obtenirDateDePaiementRecu($frais->obtenirIdFacture());
				}
				else{
					$reponse['receiptNumber'] = "Aucun reçu";
					$reponse['totalPaid'] = "0";
					$reponse['paymentDate'] = "Aucun reçu";
				}
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());				
				$reponse['academicYearName'] = $anneeScolaire->obtenirNom();
				$reponse['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
			}
			$fraisGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeFraisPourEleve($ListeFrais, $IdEleve)
    {
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();

			$TableFrais = explode(';', $ListeFrais);
			
			foreach ($TableFrais as $IdFrais) {
				if(!empty($IdFrais)){
					$frais = $fraisGestionnaire->obtenirFraisPourEleve($IdFrais, $IdEleve);
					if ($frais)
					{
						$fraisInfo = array();
						$fraisInfo['id'] = $frais->obtenirId();
						$fraisInfo['type'] = $frais->obtenirType();
						$fraisInfo['name'] = $frais->obtenirNom();
						$fraisInfo['amount'] = $frais->obtenirMontant();
						$fraisInfo['frequence'] = $frais->obtenirFrequence();
						$fraisInfo['sectionId'] = $frais->obtenirIdSection();
						$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
						$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
						$fraisInfo['status'] = $frais->obtenirStatut();
						$fraisInfo['billId'] = $frais->obtenirIdFacture();
						$fraisInfo['parentAmount'] = $frais->obtenirPartParent();
						$fraisInfo['ambassyAmount'] = $frais->obtenirPartAmbassade();
						$fraisInfo['debit'] = $frais->obtenirReliquat();
						$fraisInfo['credit'] = $frais->obtenirSurplus();
		
						if($frais->obtenirIdFacture()){
							$fraisInfo['receiptNumber'] = substr($frais->obtenirIdFacture(), 24);
							$fraisInfo['totalPaid'] = $fraisGestionnaire->obtenirMontantTotalRecu($frais->obtenirIdFacture());
							$fraisInfo['lastPayment'] = $fraisGestionnaire->obtenirDernierPaiementRecu($frais->obtenirIdFacture());
							$fraisInfo['paymentDate'] = $fraisGestionnaire->obtenirDateDePaiementRecu($frais->obtenirIdFacture());
						}
						else{
							$fraisInfo['receiptNumber'] = "Aucun reçu";
							$fraisInfo['totalPaid'] = "0";
							$fraisInfo['lastPayment'] = "0";
							$fraisInfo['paymentDate'] = "Aucun reçu";
						}
						
						$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());				
						$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
						$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
						$listeFrais[$frais->obtenirId()] = $fraisInfo;
					}
				}
			}

			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeFraisParEleve($IdEleve, $IdAnneeScolaire)
    {
        try
        {
			$listeFrais = array();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			
			$listeIntermediaire = $fraisGestionnaire->obtenirListeFraisParEleve($IdEleve, $IdAnneeScolaire);
			foreach ($listeIntermediaire as $frais) {
				$fraisInfo = array();
				$fraisInfo['id'] = $frais->obtenirId();
				$fraisInfo['type'] = $frais->obtenirType();
				$fraisInfo['name'] = $frais->obtenirNom();
				$fraisInfo['amount'] = $frais->obtenirMontant();
				$fraisInfo['frequence'] = $frais->obtenirFrequence();
				$fraisInfo['sectionId'] = $frais->obtenirIdSection();
				$fraisInfo['levelId'] = $frais->obtenirIdNiveau();
				$fraisInfo['academicYearId'] = $frais->obtenirIdAnneeScolaire();
				$fraisInfo['status'] = $frais->obtenirStatut();
				$fraisInfo['billId'] = $frais->obtenirIdFacture();
				$fraisInfo['parentAmount'] = $frais->obtenirPartParent();
				$fraisInfo['ambassyAmount'] = $frais->obtenirPartAmbassade();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($frais->obtenirIdAnneeScolaire());
				$section = $sectionGestionnaire->obtenirSection($frais->obtenirIdSection());
				
				$fraisInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$fraisInfo['sectionName'] = $section->obtenirNom();
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($frais->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($frais->obtenirIdNiveau());
					$fraisInfo['levelName'] = $niveau->obtenirNom();
				}
				
				$fraisInfo['fullName'] = $frais->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				$listeFrais[$frais->obtenirId()] = $fraisInfo;
			}
			$fraisGestionnaire = null;
			echo json_encode($listeFrais, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeClassesParSection($IdSection)
	{
        try
        {
			$listeClasses = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			
			$listeIntermediaire = $classeGestionnaire->obtenirListeClassesParSection($IdSection);
			foreach ($listeIntermediaire as $classe) {
				$classeInfo = array();
				$classeInfo['id'] = $classe->obtenirId();
				$classeInfo['name'] = $classe->obtenirNom();
				$classeInfo['description'] = $classe->obtenirDescription();
				$classeInfo['academicYearId'] = $classe->obtenirIdAnneeScolaire();
				$classeInfo['levelId'] = $classe->obtenirIdNiveau();
				$classeInfo['capacity'] = $classe->obtenirCapacite();
				$classeInfo['teacherId'] = $classe->obtenirIdProfesseur();
				$classeInfo['status'] = $classe->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
				$niveau = $niveauGestionnaire->obtenirNiveau($classe->obtenirIdNiveau());
				
				$classeInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$classeInfo['levelName'] = $niveau->obtenirNom();
				$classeInfo['fullName'] = $classe->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				

				if($classe->obtenirIdProfesseur())
				{
					$professeur = $professeurGestionnaire->obtenirProfesseur($classe->obtenirIdProfesseur());
					$classeInfo['teacherName'] = $professeur->obtenirNom() . " " . $professeur->obtenirPrenoms();
				}

				$listeClasses[$classe->obtenirId()] = $classeInfo;
			}
			$classeGestionnaire = null;
			echo json_encode($listeClasses, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirListeClassesParNiveau($IdNiveau)
	{
        try
        {
			$listeClasses = array();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			
			$listeIntermediaire = $classeGestionnaire->obtenirListeClassesParNiveau($IdNiveau);
			foreach ($listeIntermediaire as $classe) {
				$classeInfo = array();
				$classeInfo['id'] = $classe->obtenirId();
				$classeInfo['name'] = $classe->obtenirNom();
				$classeInfo['description'] = $classe->obtenirDescription();
				$classeInfo['academicYearId'] = $classe->obtenirIdAnneeScolaire();
				$classeInfo['levelId'] = $classe->obtenirIdNiveau();
				$classeInfo['capacity'] = $classe->obtenirCapacite();
				$classeInfo['teacherId'] = $classe->obtenirIdProfesseur();
				$classeInfo['status'] = $classe->obtenirStatut();
				
				$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
				$niveau = $niveauGestionnaire->obtenirNiveau($classe->obtenirIdNiveau());
				
				$classeInfo['academicYearName'] = $anneeScolaire->obtenirNom();
				$classeInfo['levelName'] = $niveau->obtenirNom();
				$classeInfo['fullName'] = $classe->obtenirNom() . " (" . $anneeScolaire->obtenirNom() . ")";
				
				if($classe->obtenirIdProfesseur())
				{
					$professeur = $professeurGestionnaire->obtenirProfesseur($classe->obtenirIdProfesseur());
					$classeInfo['teacherName'] = $professeur->obtenirNom() . " " . $professeur->obtenirPrenoms();
				}

				$listeClasses[$classe->obtenirId()] = $classeInfo;
			}
			$classeGestionnaire = null;
			echo json_encode($listeClasses, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ModifierRelationPourParent($IdParent, $ListeRelations)
    {
        try
        {
			$reponse = array();
			$parentGestionnaire = new ParentGestionnaire();
			
			$parentGestionnaire->supprimerRelationParent($IdParent);
			
			$TableRelations = explode(';', $ListeRelations);
			
			foreach ($TableRelations as $Relation) {
				if(!empty($Relation)){
					list($IdEleve, $Type) = explode(":", $Relation);
					$relationParentEleve = RelationParentEleve::create()
										->modifierIdParent($IdParent)
										->modifierIdEleve($IdEleve)
										->modifierType($Type);
					$parentGestionnaire->ajouterRelationParent($relationParentEleve);
				}
			}
			
			$parentGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierRelationPourEleve($IdEleve, $ListeRelations)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			
			$eleveGestionnaire->supprimerRelationParent($IdEleve);
			
			$TableRelations = explode(';', $ListeRelations);
			
			foreach ($TableRelations as $Relation) {
				if(!empty($Relation)){
					list($IdParent, $Type) = explode(":", $Relation);
					$relationParentEleve = RelationParentEleve::create()
										->modifierIdParent($IdParent)
										->modifierIdEleve($IdEleve)
										->modifierType($Type);
					$eleveGestionnaire->ajouterRelationParent($relationParentEleve);
				}
			}
			
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirRelationsPourParent($IdParent)
    {
        try
        {
			$listeRelations = array();
			$parentGestionnaire = new ParentGestionnaire();
			$eleveGestionnaire = new EleveGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			
			$listeIntermediaire = $parentGestionnaire->obtenirListeRelationParent($IdParent);
			
			$index = 0;
			
			foreach ($listeIntermediaire as $relation){
				$relationInfo = array();
				
				$relationInfo['parentId'] = $relation->obtenirIdParent();
				$relationInfo['studentId'] = $relation->obtenirIdEleve();
				$relationInfo['type'] = $relation->obtenirType();
				
				$eleve = $eleveGestionnaire->obtenirEleve($relation->obtenirIdEleve());
				$relationInfo['id'] = $eleve->obtenirId();
				$relationInfo['name'] = $eleve->obtenirNom();
				$relationInfo['firstNames'] = $eleve->obtenirPrenoms();
				$relationInfo['matricule'] = $eleve->obtenirMatricule();
				$relationInfo['birthDate'] = $eleve->obtenirDateNaissance();
				
				if($eleve->obtenirClasseActuelle()){
					$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
					$relationInfo['actualClassName'] = $classe->obtenirNom();
				}
				else{
					$relationInfo['actualClassName'] = "Non déterminé";
				}
				
				$listeRelations[$index] = $relationInfo;
				$index++;
			}
			
			$eleveGestionnaire = null;
			$parentGestionnaire = null;
			$classeGestionnaire = null;
			echo json_encode($listeRelations, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirRelationsPourEleve($IdEleve)
    {
        try
        {
			$listeRelations = array();
			$parentGestionnaire = new ParentGestionnaire();
			$eleveGestionnaire = new EleveGestionnaire();
			
			$listeIntermediaire = $eleveGestionnaire->obtenirListeRelationParent($IdEleve);
			
			$index = 0;
			
			foreach ($listeIntermediaire as $relation){
				$relationInfo = array();
				
				$relationInfo['parentId'] = $relation->obtenirIdParent();
				$relationInfo['studentId'] = $relation->obtenirIdEleve();
				$relationInfo['type'] = $relation->obtenirType();
				
				$parent = $parentGestionnaire->obtenirParent($relation->obtenirIdParent());
				$relationInfo['id'] = $parent->obtenirId();
				$relationInfo['name'] = $parent->obtenirNom();
				$relationInfo['firstNames'] = $parent->obtenirPrenoms();
				$relationInfo['occupation'] = $parent->obtenirProfession();
				$relationInfo['address'] = $parent->obtenirAdresse();
				$relationInfo['mobilePhone'] = $parent->obtenirTelephonePortable();
				$relationInfo['homePhone'] = $parent->obtenirTelephoneFixe();
				$relationInfo['fullName'] = $parent->obtenirNom() . " " . $parent->obtenirPrenoms();

				$listeRelations[$index] = $relationInfo;
				$index++;
			}
			
			$eleveGestionnaire = null;
			$parentGestionnaire = null;
			echo json_encode($listeRelations, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirFratriePourEleve($IdEleve)
    {
        try
        {
			$listeRelations = array();
			$parentGestionnaire = new ParentGestionnaire();
			$eleveGestionnaire = new EleveGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();

			$listeParents = $eleveGestionnaire->obtenirListeRelationParent($IdEleve);
			
			$index = 0;
			$addedList = array();
			
			foreach ($listeParents as $relation){
				$parent = $parentGestionnaire->obtenirParent($relation->obtenirIdParent());
				$listeIntermediaire = $parentGestionnaire->obtenirListeRelationParent($relation->obtenirIdParent());
			
				foreach ($listeIntermediaire as $relation){
					$relationInfo = array();
					
					$relationInfo['parentId'] = $relation->obtenirIdParent();
					$relationInfo['studentId'] = $relation->obtenirIdEleve();
					$relationInfo['type'] = $relation->obtenirType();
					
					if($IdEleve != $relation->obtenirIdEleve() && !in_array($relation->obtenirIdEleve(), $addedList)){
						array_push($addedList, $relation->obtenirIdEleve());
						$eleve = $eleveGestionnaire->obtenirEleve($relation->obtenirIdEleve());
						$relationInfo['id'] = $eleve->obtenirId();
						$relationInfo['name'] = $eleve->obtenirNom();
						$relationInfo['firstNames'] = $eleve->obtenirPrenoms();
						$relationInfo['matricule'] = $eleve->obtenirMatricule();
						
						if($eleve->obtenirClasseActuelle()){
							$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
							$relationInfo['actualClassName'] = $classe->obtenirNom();
						}
						else{
							$relationInfo['actualClassName'] = "Non déterminé";
						}
						$listeRelations[$index] = $relationInfo;
						$index++;
					}
				}
			}

			$eleveGestionnaire = null;
			$parentGestionnaire = null;
			$classeGestionnaire = null;
			echo json_encode($listeRelations, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
        
    function ObtenirListeElevesPourParent($IdParent)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesPourParent($IdParent);
			foreach ($listeIntermediaire as $eleve) {
				$eleveInfo = array();
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				$eleveInfo['id'] = $eleve->obtenirId();
				$eleveInfo['matricule'] = $eleve->obtenirMatricule();
				$eleveInfo['name'] = $eleve->obtenirNom();
				$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
				$eleveInfo['sex'] = $eleve->obtenirSexe();
				$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
				$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
				$eleveInfo['nationality'] = $eleve->obtenirNationalite();
				$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
				$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
				$eleveInfo['status'] = $eleve->obtenirStatut();
				$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
				$listeEleves[$eleve->obtenirId()] = $eleveInfo;
			}
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
        
    function ObtenirListeParentsPourEleve($IdEleve)
    {
        try
        {
			$listeParents = array();
			$parentGestionnaire = new ParentGestionnaire();
			$listeIntermediaire = $parentGestionnaire->obtenirListeParentsPourEleve($IdEleve);
			foreach ($listeIntermediaire as $parent) {
				$parentInfo = array();
				$parentInfo['id'] = $parent->obtenirId();
				$parentInfo['name'] = $parent->obtenirNom();
				$parentInfo['firstNames'] = $parent->obtenirPrenoms();
				$parentInfo['nationality'] = $parent->obtenirNationalite();
				$parentInfo['occupation'] = $parent->obtenirProfession();
				$parentInfo['address'] = $parent->obtenirAdresse();
				$parentInfo['mobilePhone'] = $parent->obtenirTelephonePortable();
				$parentInfo['homePhone'] = $parent->obtenirTelephoneFixe();
				$parentInfo['email'] = $parent->obtenirEmail();
				$parentInfo['status'] = $parent->obtenirStatut();
				$parentInfo['fullName'] = $parent->obtenirNom() . " " . $parent->obtenirPrenoms();
				$listeParents[$parent->obtenirId()] = $parentInfo;
			}
			$parentGestionnaire = null;
			echo json_encode($listeParents, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirInscriptionsParClasse($IdClasse)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirInscriptionsParClasse($IdClasse);
			foreach ($listeIntermediaire as $eleve) {
				$eleveInfo = array();
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				$eleveInfo['id'] = $eleve->obtenirId();
				$eleveInfo['matricule'] = $eleve->obtenirMatricule();
				$eleveInfo['name'] = $eleve->obtenirNom();
				$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
				$eleveInfo['sex'] = $eleve->obtenirSexe();
				$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
				$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
				$eleveInfo['nationality'] = $eleve->obtenirNationalite();
				$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
				$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
				$eleveInfo['status'] = $eleve->obtenirStatut();
				$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
				
				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$eleveInfo['levelName'] = $niveau->obtenirNom();
					$eleveInfo['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}
				}
				$listeEleves[$eleve->obtenirId()] = $eleveInfo;
			}
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierInscriptionsParClasse($IdClasse, $ListeAffectations, $ListeDesaffectations)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();

			$TableAffectations = explode(';', $ListeAffectations);
			
			foreach ($TableAffectations as $Affectation) {
				if(!empty($Affectation)){
					list($Index, $IdEleve) = explode(":", $Affectation);
					$classe = $classeGestionnaire->ObtenirClasse($IdClasse);
					$anneeClasse = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->ObtenirIdAnneeScolaire());

					if($anneeClasse->obtenirStatut() == "nouvelle" || $anneeClasse->obtenirStatut() == "suivante")
					{
						$eleveGestionnaire->ajouterInscription($IdEleve, $IdClasse, 'aVenir');
					}
					else if($anneeClasse->obtenirStatut() == "enCours")
					{
						$eleveGestionnaire->ajouterInscription($IdEleve, $IdClasse, 'actuelle');
					}
				}
			}
			
			$TableDesaffectations = explode(';', $ListeDesaffectations);
			
			foreach ($TableDesaffectations as $Desaffectation) {
				if(!empty($Desaffectation)){
					list($Index, $IdEleve) = explode(":", $Desaffectation);
					$eleveGestionnaire->supprimerInscription($IdEleve, $IdClasse);
				}
			}
			
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierInscriptionsMass($Matricule, $IdClasse, $ClasseActuelle, $NomAnnee, $IdEleve)
    {
        try
        {
			$reponse = array();
						
			if($ClasseActuelle && $NomAnnee)
			{
				$classeGestionnaire = new ClasseGestionnaire();
				$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();

				$anneeClasse = $anneeScolaireGestionnaire->obtenirAnneeScolaireParNom($NomAnnee);
					
				if($anneeClasse)
				{
					$classe = $classeGestionnaire->obtenirClasseParNom($ClasseActuelle, $anneeClasse->obtenirId());
					if($classe)
					{
						Logger::logError("Classe trouvée ".$classe->obtenirId());
						$IdClasse = $classe->obtenirId();
					}
					else
					{
						Logger::logError("Classe non trouvée");
						http_response_code(424);
						echo json_encode("Classe non trouvée", JSON_UNESCAPED_UNICODE );
					}
				}
				else
				{
					http_response_code(424);
					echo json_encode("Année non trouvée", JSON_UNESCAPED_UNICODE );
				}
				
				if($Matricule)
				{
					$eleveGestionnaire = new EleveGestionnaire();
					$eleve = $eleveGestionnaire->obtenirEleveParMatricule($Matricule);
					if($eleve)
					{
						$eleveGestionnaire->terminerInscription($eleve->obtenirId());

						if($anneeClasse->obtenirStatut() == "nouvelle" || $anneeClasse->obtenirStatut() == "suivante")
						{
							$eleveGestionnaire->ajouterInscription($eleve->obtenirId(), $IdClasse, 'aVenir');
						}
						else if($anneeClasse->obtenirStatut() == "enCours")
						{
							$eleveGestionnaire->ajouterInscription($eleve->obtenirId(), $IdClasse, 'actuelle');
						}
					}
					else
					{
						http_response_code(424);
						echo json_encode("Matricule non trouvé.", JSON_UNESCAPED_UNICODE );
					}
				}
				else
				{
					http_response_code(424);
					echo json_encode("Matricule manquant.", JSON_UNESCAPED_UNICODE );
				}
			}
			else
			{
				http_response_code(424);
				echo json_encode("Classe ou année manquante.", JSON_UNESCAPED_UNICODE );
			}
			
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirAbonnementsParFrais($IdFrais)
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirAbonnementsParFrais($IdFrais);
			foreach ($listeIntermediaire as $eleve) {
				$eleveInfo = array();
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				$eleveInfo['id'] = $eleve->obtenirId();
				$eleveInfo['matricule'] = $eleve->obtenirMatricule();
				$eleveInfo['name'] = $eleve->obtenirNom();
				$eleveInfo['firstNames'] = $eleve->obtenirPrenoms();
				$eleveInfo['sex'] = $eleve->obtenirSexe();
				$eleveInfo['birthDate'] = $eleve->obtenirDateNaissance();
				$eleveInfo['birthCountry'] = $eleve->obtenirLieuNaissance();
				$eleveInfo['nationality'] = $eleve->obtenirNationalite();
				$eleveInfo['levelId'] = $eleve->obtenirIdNiveau();
				$eleveInfo['actualClass'] = $eleve->obtenirClasseActuelle();
				$eleveInfo['status'] = $eleve->obtenirStatut();
				$eleveInfo['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$eleveInfo['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				$eleveInfo['fullName'] = $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms();
				$eleveInfo['totalAmount'] = $eleve->obtenirMontant();
				$eleveInfo['reduction'] = $eleve->obtenirReduction();
				
				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$eleveInfo['levelName'] = $niveau->obtenirNom();
					$eleveInfo['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$eleveInfo['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}
				}
				$listeEleves[$eleve->obtenirId()] = $eleveInfo;
			}
			$eleveGestionnaire = null;
			echo json_encode($listeEleves, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierAbonnementParFrais($IdFrais, $ListeAffectations, $ListeDesaffectations)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();

			$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
			
			$TableAffectations = explode(';', $ListeAffectations);
			
			foreach ($TableAffectations as $Affectation) {
				if(!empty($Affectation)){
					list($Index, $IdEleve, $MontantTotal, $Reduction) = explode(":", $Affectation);
					$frais = $fraisGestionnaire->obtenirFrais($IdFrais);
					$eleveGestionnaire->ajouterAbonnement($IdFrais, $IdEleve, $MontantTotal, $Reduction, $anneeScolaire->obtenirId(), $frais->obtenirType(), $frais->obtenirFrequence());
				}
			}
			
			$TableDesaffectations = explode(';', $ListeDesaffectations);
			
			foreach ($TableDesaffectations as $Desaffectation) {
				if(!empty($Desaffectation)){
					list($Index, $IdEleve, $MontantTotal, $Reduction) = explode(":", $Desaffectation);
					$eleveGestionnaire->supprimerAbonnement($IdFrais, $IdEleve);
				}
			}
			
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function EncaisserFrais($IdEleve, $IdFacture, $Montant, $TypePaiement, $ReferenceExterne, $DateReference, $IdAnneeScolaire)
    {
        try
        {
			$fraisGestionnaire = new FraisGestionnaire();
			
			$reponse = $fraisGestionnaire->encaisserFrais($IdFacture, $Montant, $TypePaiement, $ReferenceExterne, $DateReference);
			
			if($reponse['message'])
			{
				$listeTransactions[0] = $reponse;
			}
			else
			{
				$listeTransactions = $fraisGestionnaire->obtenirListeTransactionsParEleve($IdEleve, $IdAnneeScolaire);
			}
			
			$fraisGestionnaire = null;
			echo json_encode($listeTransactions, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function EncaisserPlusieursFrais($IdEleve, $IdsFrais, $Montant, $TypePaiement, $ReferenceExterne, $DateReference, $IdAnneeScolaire)
    {
        try
        {
			$fraisGestionnaire = new FraisGestionnaire();
			
			$fraisGestionnaire->encaisserPlusieursFrais($IdEleve, $IdsFrais, $Montant, $TypePaiement, $ReferenceExterne, $DateReference);
						
			$listeTransactions = $fraisGestionnaire->obtenirListeTransactionsParEleve($IdEleve, $IdAnneeScolaire);
			
			$fraisGestionnaire = null;
			echo json_encode($listeTransactions, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function RembourserFrais($IdEleve, $IdFacture, $Montant, $IdAnneeScolaire)
    {
        try
        {
			$fraisGestionnaire = new FraisGestionnaire();
			
			$reponse = $fraisGestionnaire->rembourserFrais($IdFacture, $Montant);
			
			if($reponse['message'])
			{
				$listeTransactions[0] = $reponse;
			}
			else
			{
				$listeTransactions = $fraisGestionnaire->obtenirListeTransactionsParEleve($IdEleve, $IdAnneeScolaire);
			}
			
			$fraisGestionnaire = null;
			echo json_encode($listeTransactions, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierEncaissementFrais($Montant, $TypePaiement, $ReferenceExterne, $DateReference, $Id)
    {
        try
        {
			$encaissement = array();
			$fraisGestionnaire = new FraisGestionnaire();
			
			$encaissement = $fraisGestionnaire->modifierEncaissementFrais($Montant, $TypePaiement, $ReferenceExterne, $DateReference, $Id);
			
			$fraisGestionnaire = null;
			echo json_encode($encaissement, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ModifierRemboursementFrais($Montant, $Id)
    {
        try
        {
			$remboursement = array();
			$fraisGestionnaire = new FraisGestionnaire();
			
			$remboursement = $fraisGestionnaire->modifierRemboursementFrais($Montant, $Id);
			
			$fraisGestionnaire = null;
			echo json_encode($remboursement, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeTransactionsParEleve($IdEleve, $IdAnneeScolaire)
    {
        try
        {
			$listeTransactions = array();
			$fraisGestionnaire = new FraisGestionnaire();
			
			$listeTransactions = $fraisGestionnaire->obtenirListeTransactionsParEleve($IdEleve, $IdAnneeScolaire);
			
			$fraisGestionnaire = null;
			echo json_encode($listeTransactions, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function AjouterHistoriqueScolarite($IdEleve, $NomEtablissement, $AnneeDebut, $AnneeFin, $Section, $Niveau)
	{
		try
		{
			$historiqueScolarite = array();
			$eleveGestionnaire = new EleveGestionnaire();

			$scolarite = HistoriqueScolarite::create()
				->modifierIdEleve($IdEleve)
				->modifierNomEtablissement($NomEtablissement)
				->modifierAnneeDebut($AnneeDebut)
				->modifierAnneeFin($AnneeFin)
				->modifierSection($Section)
				->modifierNiveau($Niveau);
			
			$scolarite = $eleveGestionnaire->ajouterHistoriqueScolarite($scolarite);
			
			$listeIntermediaire = $eleveGestionnaire->obtenirHistoriqueScolarite($IdEleve);
			
			$index = 0;
			
			foreach ($listeIntermediaire as $scolarite){
				$scolariteInfo = array();
				
				$scolariteInfo['id'] = $scolarite->obtenirId();
				$scolariteInfo['studentId'] = $scolarite->obtenirIdEleve();
				$scolariteInfo['schoolName'] = $scolarite->obtenirNomEtablissement();
				$scolariteInfo['startYear'] = $scolarite->obtenirAnneeDebut();
				$scolariteInfo['endYear'] = $scolarite->obtenirAnneeFin();
				$scolariteInfo['section'] = $scolarite->obtenirSection();
				$scolariteInfo['level'] = $scolarite->obtenirNiveau();
				
				$historiqueScolarite[$index] = $scolariteInfo;
				$index++;
			}
			
			$eleveGestionnaire = null;
			echo json_encode($historiqueScolarite, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function ObtenirHistoriqueScolarite($IdEleve)
	{
		try
		{
			$historiqueScolarite = array();
			$eleveGestionnaire = new EleveGestionnaire();
			
			$listeIntermediaire = $eleveGestionnaire->obtenirHistoriqueScolarite($IdEleve);
			
			$index = 0;
			
			foreach ($listeIntermediaire as $scolarite){
				$scolariteInfo = array();
				
				$scolariteInfo['id'] = $scolarite->obtenirId();
				$scolariteInfo['studentId'] = $scolarite->obtenirIdEleve();
				$scolariteInfo['schoolName'] = $scolarite->obtenirNomEtablissement();
				$scolariteInfo['startYear'] = $scolarite->obtenirAnneeDebut();
				$scolariteInfo['endYear'] = $scolarite->obtenirAnneeFin();
				$scolariteInfo['section'] = $scolarite->obtenirSection();
				$scolariteInfo['level'] = $scolarite->obtenirNiveau();
				
				$historiqueScolarite[$index] = $scolariteInfo;
				$index++;
			}
			
			$eleveGestionnaire = null;
			echo json_encode($historiqueScolarite, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}

	function ModifierHistoriqueScolarite($IdEleve, $NomEtablissement, $AnneeDebut, $AnneeFin, $Section, $Niveau, $Id)
	{
		try
		{
			$eleveGestionnaire = new EleveGestionnaire();
			
			$historiqueScolarite = HistoriqueScolarite::create()
				->modifierIdEleve($IdEleve)
				->modifierNomEtablissement($NomEtablissement)
				->modifierAnneeDebut($AnneeDebut)
				->modifierAnneeFin($AnneeFin)
				->modifierSection($Section)
				->modifierNiveau($Niveau)
				->modifierId($Id);
			
			$historiqueScolarite = $eleveGestionnaire->modifierHistoriqueScolarite($historiqueScolarite);
			
			$eleveGestionnaire = null;
			echo json_encode($historiqueScolarite, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function ObtenirFicheSante($IdEleve)
	{
		try
		{
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			
			$ficheSante = $eleveGestionnaire->obtenirFicheSante($IdEleve);
			
			$reponse['id'] = $ficheSante->obtenirId();
			$reponse['studentId'] = $ficheSante->obtenirIdEleve();
			$reponse['weight'] = $ficheSante->obtenirPoids();
			$reponse['height'] = $ficheSante->obtenirTaille();
			$reponse['familyMedicalIssues'] = $ficheSante->obtenirProblemesMedicauxFamille();
			$reponse['chilhoodDifficulties'] = $ficheSante->obtenirDifficultesEnfance();
			$reponse['malariaCrisis'] = $ficheSante->obtenirCrisesPaludisme();
			$reponse['actualParticuliarDifficulties'] = $ficheSante->obtenirDifficultesParticulieresActuelles();
			$reponse['actualMedicalTreatment'] = $ficheSante->obtenirTraitementMedicalActuel();
			$reponse['traditionnalMedicalTreatment'] = $ficheSante->obtenirMedecineTraditionnelle();
			$reponse['surgicalProcedures'] = $ficheSante->obtenirInterventionsChirurgicales();
			$reponse['previousIllnesses'] = $ficheSante->obtenirMaladiesAnterieures();
			$reponse['drugAllergies'] = $ficheSante->obtenirAllergiesMedicaments();
			$reponse['foodAllergies'] = $ficheSante->obtenirAllergiesAliments();
			$reponse['otherAllergies'] = $ficheSante->obtenirAutresAllergies();
			$reponse['givenVaccinations'] = $ficheSante->obtenirVaccinationsEffectuees();
			$reponse['doctorName'] = $ficheSante->obtenirNomCompletMedecin();
			$reponse['doctorAddress'] = $ficheSante->obtenirAdresseMedecin();
			$reponse['doctorPhone'] = $ficheSante->obtenirTelephoneMedecin();
			$reponse['wantedHealthcareFacility'] = $ficheSante->obtenirEtablissementSoinsSouhaite();
			
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}

	function ModifierFicheSante($Id, $IdEleve, $Poids, $Taille, $ProblemesMedicauxFamille, $DifficultesEnfance, $CrisesPaludisme, $DifficultesParticulieresActuelles, $TraitementMedicalActuel, $MedecineTraditionnelle, $InterventionsChirurgicales, $MaladiesAnterieures, $AllergiesMedicaments, $AllergiesAliments, $AutresAllergies, $VaccinationsEffectuees, $NomCompletMedecin, $AdresseMedecin, $TelephoneMedecin, $EtablissementSoinsSouhaite)
	{
		try
		{
			$eleveGestionnaire = new EleveGestionnaire();
			
			$ficheSante = FicheSante::create()
				->modifierId($Id)
				->modifierIdEleve($IdEleve)
				->modifierPoids($Poids)
				->modifierTaille($Taille)
				->modifierProblemesMedicauxFamille($ProblemesMedicauxFamille)
				->modifierDifficultesEnfance($DifficultesEnfance)
				->modifierCrisesPaludisme($CrisesPaludisme)
				->modifierDifficultesParticulieresActuelles($DifficultesParticulieresActuelles)
				->modifierTraitementMedicalActuel($TraitementMedicalActuel)
				->modifierMedecineTraditionnelle($MedecineTraditionnelle)
				->modifierInterventionsChirurgicales($InterventionsChirurgicales)
				->modifierMaladiesAnterieures($MaladiesAnterieures)
				->modifierAllergiesMedicaments($AllergiesMedicaments)
				->modifierAllergiesAliments($AllergiesAliments)
				->modifierAutresAllergies($AutresAllergies)
				->modifierVaccinationsEffectuees($VaccinationsEffectuees)
				->modifierNomCompletMedecin($NomCompletMedecin)
				->modifierAdresseMedecin($AdresseMedecin)
				->modifierTelephoneMedecin($TelephoneMedecin)
				->modifierEtablissementSoinsSouhaite($EtablissementSoinsSouhaite);
			
			$ficheSante = $eleveGestionnaire->modifierFicheSante($ficheSante);
			
			$eleveGestionnaire = null;
			echo json_encode($ficheSante, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function SupprimerHistoriqueScolarite($Id, $IdEleve)
	{
		try
		{
			$historiqueScolarite = array();
			$eleveGestionnaire = new EleveGestionnaire();
			
			$eleveGestionnaire->supprimerHistoriqueScolarite($Id);
			
			$listeIntermediaire = $eleveGestionnaire->obtenirHistoriqueScolarite($IdEleve);
			
			$index = 0;
			
			foreach ($listeIntermediaire as $scolarite){
				$scolariteInfo = array();
				
				$scolariteInfo['id'] = $scolarite->obtenirId();
				$scolariteInfo['studentId'] = $scolarite->obtenirIdEleve();
				$scolariteInfo['schoolName'] = $scolarite->obtenirNomEtablissement();
				$scolariteInfo['startYear'] = $scolarite->obtenirAnneeDebut();
				$scolariteInfo['endYear'] = $scolarite->obtenirAnneeFin();
				$scolariteInfo['section'] = $scolarite->obtenirSection();
				$scolariteInfo['level'] = $scolarite->obtenirNiveau();
				
				$historiqueScolarite[$index] = $scolariteInfo;
				$index++;
			}
			
			$eleveGestionnaire = null;
			echo json_encode($historiqueScolarite, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}

	function ObtenirEtatFinancier($critere)
    {
        try
        {
			$fraisGestionnaire = new FraisGestionnaire();
			
			$etatFinancier = $fraisGestionnaire->obtenirEtatFinancier($critere);
			
			$fraisGestionnaire = null;
			echo json_encode($etatFinancier, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function ObtenirDonneesGraphiqueParSection($idSection, $idAnneeScolaire)
    {
        try
        {
			$fraisGestionnaire = new FraisGestionnaire();
			
			$nombreImpayes = array();
			$nombreImpayes["name"] = "Impayés";
			$nombreImpayes["value"] = $fraisGestionnaire->obtenirNombreImpayesParSection($idAnneeScolaire, $idSection);
			
			$nombrePayes = array();
			$nombrePayes["name"] = "Payés";
			$nombrePayes["value"] = $fraisGestionnaire->obtenirNombrePayesParSection($idAnneeScolaire, $idSection);
			
			$nombreSurplus = array();
			$nombreSurplus["name"] = "Payés avec surplus";
			$nombreSurplus["value"] = $fraisGestionnaire->obtenirNombreSurplusParSection($idAnneeScolaire, $idSection);
			
			$etat = array($nombreImpayes, $nombrePayes, $nombreSurplus);
		
			$fraisGestionnaire = null;
			echo json_encode($etat, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function ObtenirDonneesGraphiqueParNiveau($idNiveau, $idSection, $idAnneeScolaire)
    {
        try
        {
			$fraisGestionnaire = new FraisGestionnaire();
			
			$nombreImpayes = array();
			$nombreImpayes["name"] = "Impayés";
			$nombreImpayes["value"] = $fraisGestionnaire->obtenirNombreImpayesParNiveau($idAnneeScolaire, $idNiveau, $idSection);
			
			$nombrePayes = array();
			$nombrePayes["name"] = "Payés";
			$nombrePayes["value"] = $fraisGestionnaire->obtenirNombrePayesParNiveau($idAnneeScolaire, $idNiveau, $idSection);
			
			$nombreSurplus = array();
			$nombreSurplus["name"] = "Payés avec surplus";
			$nombreSurplus["value"] = $fraisGestionnaire->obtenirNombreSurplusParNiveau($idAnneeScolaire, $idNiveau, $idSection);
			
			$etat = array($nombreImpayes, $nombrePayes, $nombreSurplus);
		
			$fraisGestionnaire = null;
			echo json_encode($etat, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function CommencerInscriptionEleve($IdEleve)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$eleve = $eleveGestionnaire->obtenirEleve($IdEleve);
			if ($eleve)
			{
				$eleve = $eleveGestionnaire->commencerInscriptionEleve($eleve);
				
				$reponse['id'] = $eleve->obtenirId();
				$reponse['matricule'] = $eleve->obtenirMatricule();
				$reponse['name'] = $eleve->obtenirNom();
				$reponse['firstNames'] = $eleve->obtenirPrenoms();
				$reponse['sex'] = $eleve->obtenirSexe();
				$reponse['birthDate'] = $eleve->obtenirDateNaissance();
				$reponse['birthCountry'] = $eleve->obtenirLieuNaissance();
				$reponse['nationality'] = $eleve->obtenirNationalite();
				$reponse['levelId'] = $eleve->obtenirIdNiveau();
				$reponse['actualClass'] = $eleve->obtenirClasseActuelle();
				$reponse['status'] = $eleve->obtenirStatut();
				$reponse['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$reponse['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				
				$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
				$reponse['actualAcdemicYearName'] = $anneeScolaireEnCours->obtenirNom();
				
				if($eleve->obtenirClasseActuelle()){
					$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
					$reponse['actualClassName'] = $classe->obtenirNom();
				}
				else{
					$reponse['actualClassName'] = "Non déterminé";
				}

				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$reponse['levelName'] = $niveau->obtenirNom();
					$reponse['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}

					$anneeScolaireSuivante = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');
					
					$anneechangee = false;

					if(!$anneeScolaireSuivante) {
						$anneeScolaireSuivante= $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
						$anneechangee = true;
					}
				
					$estNouveau = !$eleveGestionnaire->estAncienEleve($eleve->obtenirId());
			
					if($niveau->obtenirNom() != "Terminale" && $anneeScolaireSuivante)
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
					
						if($eleve->obtenirRepriseNiveau())
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else if($anneechangee)
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else if($estNouveau)
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else
						{
							if($niveau->obtenirNom() == "TPS")
							{
								$reponse['nextLevelName'] = "PS";
							}
							else if($niveau->obtenirNom() == "PS")
							{
								$reponse['nextLevelName'] = "MS";
							}
							else if($niveau->obtenirNom() == "MS")
							{
								$reponse['nextLevelName'] = "GS";
							}
							else if($niveau->obtenirNom() == "GS")
							{
								$reponse['nextLevelName'] = "CP";
							}
							else if($niveau->obtenirNom() == "CP")
							{
								$reponse['nextLevelName'] = "CE1";
							}
							else if($niveau->obtenirNom() == "CE1")
							{
								$reponse['nextLevelName'] = "CE2";
							}
							else if($niveau->obtenirNom() == "CE2")
							{
								$reponse['nextLevelName'] = "CM1";
							}
							else if($niveau->obtenirNom() == "CM1")
							{
								$reponse['nextLevelName'] = "CM2";
							}
							else if($niveau->obtenirNom() == "CM2")
							{
								$reponse['nextLevelName'] = "6e";
							}
							else if($niveau->obtenirNom() == "6e")
							{
								$reponse['nextLevelName'] = "5e";
							}
							else if($niveau->obtenirNom() == "5e")
							{
								$reponse['nextLevelName'] = "4e";
							}
							else if($niveau->obtenirNom() == "4e")
							{
								$reponse['nextLevelName'] = "3e";
							}
							else if($niveau->obtenirNom() == "3e")
							{
								$reponse['nextLevelName'] = "2nde";
							}
							else if($niveau->obtenirNom() == "2nde")
							{
								$reponse['nextLevelName'] = "1ere";
							}
							else if($niveau->obtenirNom() == "1ere")
							{
								$reponse['nextLevelName'] = "Terminale";
							}
						}

						$eleve->modifierStatut('aReinscrire');
					}
					else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirStatut() == "aInscrire")
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
					else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirRepriseNiveau())
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
					else if($niveau->obtenirNom() == "Terminale")
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
				}
			}
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function DesinscrireEleve($UtilisateurId, $IdEleve)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$notificationGestionnaire = new NotificationGestionnaire();
			$personnelGestionnaire = new PersonnelGestionnaire();
			$eleve = $eleveGestionnaire->obtenirEleve($IdEleve);
			if ($eleve)
			{
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));	
				
				if($eleve->obtenirClasseActuelle()){
					$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
					$reponse['actualClass'] = $eleve->obtenirClasseActuelle();
					$reponse['actualClassName'] = $classe->obtenirNom();
				}
				else{
					$reponse['actualClassName'] = "Non déterminé";
				}

				$eleve = $eleveGestionnaire->desinscrireEleve($eleve);

				$reponse['id'] = $eleve->obtenirId();
				$reponse['matricule'] = $eleve->obtenirMatricule();
				$reponse['name'] = $eleve->obtenirNom();
				$reponse['firstNames'] = $eleve->obtenirPrenoms();
				$reponse['sex'] = $eleve->obtenirSexe();
				$reponse['birthDate'] = $eleve->obtenirDateNaissance();
				$reponse['birthCountry'] = $eleve->obtenirLieuNaissance();
				$reponse['nationality'] = $eleve->obtenirNationalite();
				$reponse['levelId'] = $eleve->obtenirIdNiveau();
				$reponse['status'] = $eleve->obtenirStatut();
				$reponse['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$reponse['contactTel'] = $eleve->obtenirTelephoneContactUrgence();
				
				$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
				$reponse['actualAcdemicYearName'] = $anneeScolaireEnCours->obtenirNom();
				
				if($eleve->obtenirIdNiveau()){
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve->obtenirIdNiveau());
					$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
					$reponse['levelName'] = $niveau->obtenirNom();
					$reponse['sectionName'] = $section->obtenirNom();

					if (file_exists("../" . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg")) {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . $section->obtenirNom() . "/" . $niveau->obtenirNom() . "/" . $eleve->obtenirMatricule() . ".jpg";
					} else {
						$reponse['photoPath'] = APP_LINK . STUDENT_PHOTO_PATH . "default.jpg";
					}

					$anneeScolaireSuivante = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('suivante');
					
					$anneechangee = false;

					if(!$anneeScolaireSuivante) {
						$anneeScolaireSuivante= $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
						$anneechangee = true;
					}
				
					$estNouveau = !$eleveGestionnaire->estAncienEleve($eleve->obtenirId());
			
					if($niveau->obtenirNom() != "Terminale" && $anneeScolaireSuivante)
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
					
						if($eleve->obtenirRepriseNiveau())
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else if($anneechangee)
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else if($estNouveau)
						{
							$reponse['nextLevelName'] = $niveau->obtenirNom();
						}
						else
						{
							if($niveau->obtenirNom() == "TPS")
							{
								$reponse['nextLevelName'] = "PS";
							}
							else if($niveau->obtenirNom() == "PS")
							{
								$reponse['nextLevelName'] = "MS";
							}
							else if($niveau->obtenirNom() == "MS")
							{
								$reponse['nextLevelName'] = "GS";
							}
							else if($niveau->obtenirNom() == "GS")
							{
								$reponse['nextLevelName'] = "CP";
							}
							else if($niveau->obtenirNom() == "CP")
							{
								$reponse['nextLevelName'] = "CE1";
							}
							else if($niveau->obtenirNom() == "CE1")
							{
								$reponse['nextLevelName'] = "CE2";
							}
							else if($niveau->obtenirNom() == "CE2")
							{
								$reponse['nextLevelName'] = "CM1";
							}
							else if($niveau->obtenirNom() == "CM1")
							{
								$reponse['nextLevelName'] = "CM2";
							}
							else if($niveau->obtenirNom() == "CM2")
							{
								$reponse['nextLevelName'] = "6e";
							}
							else if($niveau->obtenirNom() == "6e")
							{
								$reponse['nextLevelName'] = "5e";
							}
							else if($niveau->obtenirNom() == "5e")
							{
								$reponse['nextLevelName'] = "4e";
							}
							else if($niveau->obtenirNom() == "4e")
							{
								$reponse['nextLevelName'] = "3e";
							}
							else if($niveau->obtenirNom() == "3e")
							{
								$reponse['nextLevelName'] = "2nde";
							}
							else if($niveau->obtenirNom() == "2nde")
							{
								$reponse['nextLevelName'] = "1ere";
							}
							else if($niveau->obtenirNom() == "1ere")
							{
								$reponse['nextLevelName'] = "Terminale";
							}
						}

						$eleve->modifierStatut('aReinscrire');
					}
					else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirStatut() == "aInscrire")
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
					else if($niveau->obtenirNom() == "Terminale" && $eleve->obtenirRepriseNiveau())
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
					else if($niveau->obtenirNom() == "Terminale")
					{
						$reponse['nextAcademicYear'] = $anneeScolaireSuivante->obtenirNom();
						$reponse['nextLevelName'] = "Terminale";
					}
				}

				$personnel = $personnelGestionnaire->obtenirPersonnelParIdUtilisateur($UtilisateurId);
				$destinataire = "proviseur@groupescolairelesangelots.com";
				$sujet = "Radiation de " . $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms() . ", " . $reponse['actualClassName'];
				$corps = "Bonjour,<br><br>L'utilisateur " . $personnel->obtenirIdentifiant() . " a procédé à la radiation de l'élève " . $eleve->obtenirNom() . " " . $eleve->obtenirPrenoms() . ", né le " . $eleve->obtenirDateNaissance() . " de la classe de " . $reponse['actualClassName'] . ".<br><br>Message automatique.<br><br>Merci d'avance.<br><br>L'équipe de support,";
				$notificationGestionnaire->envoyerEmail($destinataire, $sujet, $corps);
			}
			$eleveGestionnaire = null;
			$notificationGestionnaire = null;
			$personnelGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ModifierConfigurationSysteme($configuration)
    {
		try
        {
			$reponse = array();
			$systemeGestionnaire = new SystemeGestionnaire();
			
			if (isset($configuration->nomCompletProviseur)) {
				$systemeGestionnaire->modifierValeurSysteme('nomCompletProviseur', 'textuelle', $configuration->nomCompletProviseur);
			}
			if (isset($configuration->sexeProviseur)) {
				$systemeGestionnaire->modifierValeurSysteme('sexeProviseur', 'textuelle', $configuration->sexeProviseur);
			}
			if (isset($configuration->nomsAutorisationPaiement)) {
				$systemeGestionnaire->modifierValeurSysteme('nomsAutorisationPaiement', 'textuelle', $configuration->nomsAutorisationPaiement);
			}
			
			$systemeGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function ObtenirConfigurationSysteme()
    {
        try
        {
			$configuration = array();
			$systemeGestionnaire = new SystemeGestionnaire();
			
			$configuration['proviseurName'] = $systemeGestionnaire->obtenirValeurSysteme('nomCompletProviseur', 'textuelle');
			$configuration['proviseurSex'] = $systemeGestionnaire->obtenirValeurSysteme('sexeProviseur', 'textuelle');
			$configuration['paymentAuth'] = $systemeGestionnaire->obtenirValeurSysteme('nomsAutorisationPaiement', 'textuelle');
			
			$systemeGestionnaire = null;
			echo json_encode($configuration, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function ReglerToutesLesFactures()
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();

			$critere->statut = 'inscrit';
			$listeEleves = $eleveGestionnaire->obtenirListeElevesFiltre($critere);
			
			foreach ($listeEleves as $eleve) 
			{
				$fraisGestionnaire->reglerToutesLesFactures($eleve->obtenirId());
			}

			$eleveGestionnaire = null;
			$fraisGestionnaire = null;
			$reponse['success'] = true;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}
	
	function RepartirCredit($Id)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$classeGestionnaire = new ClasseGestionnaire();
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$eleve = $eleveGestionnaire->obtenirEleve($Id);
			if ($eleve)
			{
				$fraisGestionnaire->repartirCreditSurReliquat($eleve->obtenirId());
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));	

				$reponse['id'] = $eleve->obtenirId();
				$reponse['matricule'] = $eleve->obtenirMatricule();
				$reponse['name'] = $eleve->obtenirNom();
				$reponse['firstNames'] = $eleve->obtenirPrenoms();
				$reponse['sex'] = $eleve->obtenirSexe();
				$reponse['birthDate'] = $eleve->obtenirDateNaissance();
				$reponse['birthCountry'] = $eleve->obtenirLieuNaissance();
				$reponse['nationality'] = $eleve->obtenirNationalite();
				$reponse['levelId'] = $eleve->obtenirIdNiveau();
				$reponse['actualClass'] = $eleve->obtenirClasseActuelle();
				$reponse['status'] = $eleve->obtenirStatut();
				$reponse['contactName'] = $eleve->obtenirNomPrenomsContactUrgence();
				$reponse['contactTel'] = $eleve->obtenirTelephoneContactUrgence();

				if($eleve->obtenirVilleNaissance())
				{
					$reponse['birthPlace'] = $eleve->obtenirVilleNaissance();
				}
				if($eleve->obtenirReductionBoursiere())
				{
					$reponse['grantDiscount'] = $eleve->obtenirReductionBoursiere();
				}
				else
				{
					$reponse['grantDiscount'] = 0;
				}
				if($eleve->obtenirSecondeNationalite())
				{
					$reponse['secondNationality'] = $eleve->obtenirSecondeNationalite();
				}
				if($eleve->obtenirStatutNational())
				{
					$reponse['nationalStatus'] = $eleve->obtenirStatutNational();
				}
				if($eleve->obtenirRessortissantUE())
				{
					$reponse['UEmember'] = $eleve->obtenirRessortissantUE();
				}
				else
				{
					$reponse['UEmember'] = 0;
				}
				if($eleve->obtenirRepriseNiveau())
				{
					$reponse['levelRestart'] = $eleve->obtenirRepriseNiveau();
				}
				else
				{
					$reponse['levelRestart'] = 0;
				}
				
				$anneeScolaireEnCours = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
				$reponse['actualAcdemicYearName'] = $anneeScolaireEnCours->obtenirNom();
				
				if($eleve->obtenirClasseActuelle()){
					$classe = $classeGestionnaire->obtenirClasse($eleve->obtenirClasseActuelle());
					$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaire($classe->obtenirIdAnneeScolaire());
					$reponse['actualClassName'] = $classe->obtenirNom();
				}
				else{
					$reponse['actualClassName'] = "Non déterminé";
				}

				$listeTotaux = $fraisGestionnaire->obtenirFactureTotalParEleve($eleve->obtenirId());
				$reponse['debit'] = $listeTotaux['debit'];
				$reponse['credit'] = $listeTotaux['credit'];
			}
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirRapportElevesParSection($critere)
    {
        try
        {
			$reponse = array();

			$eleveGestionnaire = new EleveGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			$listeIntermediaire = $sectionGestionnaire->obtenirListeSections();

			foreach ($listeIntermediaire as $section) {
				$critere->idSection = $section->obtenirId();
				$sectionInfo = array();
				$sectionInfo['name'] = $section->obtenirNom();
				$sectionInfo['value'] = $eleveGestionnaire->obtenirNombreElevesFiltre($critere);
				$reponse[$section->obtenirId()] = $sectionInfo;
			}
			$sectionGestionnaire = null;
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirRapportElevesParNiveaux($critere)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();

			$listeIntermediaire = $niveauGestionnaire->obtenirListeNiveaux();

			foreach ($listeIntermediaire as $niveau) {
				$critere->idNiveau = $niveau->obtenirId();
				$niveauInfo = array();
				$niveauInfo['name'] = $niveau->obtenirNom();
				$niveauInfo['value'] = $eleveGestionnaire->obtenirNombreElevesFiltre($critere);
				$reponse[$niveau->obtenirId()] = $niveauInfo;
			}
			$niveauGestionnaire = null;
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function SupprimerEleve($Identifiant, $MotDePasse, $IdEleve)
    {
        try
        {
			$reponse = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			$personnel = $personnelGestionnaire->obtenirPersonnelParIdentifiant($Identifiant);
			
			if($personnel == null)
			{
				$reponse['message'] = "Accès interdit";
			}
			else
			{
				if(password_verify($MotDePasse, $personnel->obtenirMotDePasse()))
				{
					$eleveGestionnaire->supprimerEleve($IdEleve);
					$reponse['id'] = $IdEleve;
				}
				else
				{
					$reponse['message'] = "Mot de passe incorrecte";
				}
			}
			$personnelGestionnaire = null;
			$eleveGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function SupprimerParent($Identifiant, $MotDePasse, $IdParent)
    {
        try
        {
			$reponse = array();
			$parentGestionnaire = new ParentGestionnaire();
			$personnelGestionnaire = new PersonnelGestionnaire();
			
			$personnel = $personnelGestionnaire->obtenirPersonnelParIdentifiant($Identifiant);
			
			if($personnel == null)
			{
				$reponse['message'] = "Accès interdit";
			}
			else
			{
				/*if(password_verify($MotDePasse, $personnel->obtenirMotDePasse()))
				{
					$parentGestionnaire->supprimerParent($IdParent);
					$reponse['id'] = $IdParent;
				}
				else
				{
					$reponse['message'] = "Mot de passe incorrecte";
				}*/
				$parentGestionnaire->supprimerParent($IdParent);
				$reponse['id'] = $IdParent;
			}
			$personnelGestionnaire = null;
			$parentGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function SupprimerProfesseur($Identifiant, $MotDePasse, $IdProfesseur)
    {
        try
        {
			$reponse = array();
			$professeurGestionnaire = new ProfesseurGestionnaire();
			$personnelGestionnaire = new PersonnelGestionnaire();

			$personnel = $personnelGestionnaire->obtenirPersonnelParIdentifiant($Identifiant);
			
			if($personnel == null)
			{
				$reponse['message'] = "Accès interdit";
			}
			else
			{
				if(password_verify($MotDePasse, $personnel->obtenirMotDePasse()))
				{
					$professeurGestionnaire->supprimerProfesseur($IdProfesseur);
					$reponse['id'] = $IdProfesseur;
				}
				else
				{
					$reponse['message'] = "Mot de passe incorrecte";
				}
			}
			$personnelGestionnaire = null;
			$professeurGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
	}

	function ModifierEncaissement($Id, $TypePaiement, $Apparie, $ReferenceExterne, $DateReference)
	{
		try
		{
			$encaissementGestionnaire = new EncaissementGestionnaire();
			
			$encaissement = $encaissementGestionnaire->obtenirEncaissement($Id);
			$encaissement->modifierTypePaiement($TypePaiement);
			$encaissement->modifierApparie($Apparie);
			$encaissement->modifierReferenceExterne($ReferenceExterne);
			$encaissement->modifierDateReference($DateReference);
			$encaissement = $encaissementGestionnaire->modifierEncaissement($encaissement);
			$reponse = array();
			$reponse['id'] = $encaissement->obtenirId();
			$encaissementGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function ObtenirEncaissement($Id)
	{
		try
		{
			$reponse = array();
			$encaissementGestionnaire = new EncaissementGestionnaire();
			$encaissement = $encaissementGestionnaire->obtenirEncaissement($Id);
			if ($encaissement)
			{
				$reponse['id'] = $encaissement->obtenirId();
				$reponse['billId'] = $encaissement->obtenirIdFacture();
				$reponse['amount'] = $encaissement->obtenirMontant();
				$reponse['paymentType'] = $encaissement->obtenirTypePaiement();
				$reponse['matched'] = $encaissement->obtenirApparie();
				$reponse['externalReference'] = $encaissement->obtenirReferenceExterne();
				$reponse['referenceDate'] = $encaissement->obtenirDateReference();
				$reponse['yearNumber'] = $encaissement->obtenirNumeroAnnee();
				$reponse['status'] = $encaissement->obtenirStatut();
			}
			$encaissementGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function ObtenirListeEncaissements()
	{
		try
		{
			$listeEncaissements = array();
			$encaissementGestionnaire = new EncaissementGestionnaire();
			
			$listeIntermediaire = $encaissementGestionnaire->obtenirListeEncaissements();
			foreach ($listeIntermediaire as $encaissement) {
				$encaissementInfo = array();
				$encaissementInfo['id'] = $encaissement->obtenirId();
				$encaissementInfo['billId'] = $encaissement->obtenirIdFacture();
				$encaissementInfo['amount'] = $encaissement->obtenirMontant();
				$encaissementInfo['paymentType'] = $encaissement->obtenirTypePaiement();
				$encaissementInfo['matched'] = $encaissement->obtenirApparie();
				$encaissementInfo['externalReference'] = $encaissement->obtenirReferenceExterne();
				$encaissementInfo['referenceDate'] = $encaissement->obtenirDateReference();
				$encaissementInfo['yearNumber'] = $encaissement->obtenirNumeroAnnee();
				$encaissementInfo['status'] = $encaissement->obtenirStatut();
				
				$listeEncaissements[$encaissement->obtenirId()] = $encaissementInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			$encaissementGestionnaire = null;
			echo json_encode($listeEncaissements, JSON_FORCE_OBJECT);
		}
		catch (Exception $e)
		{
			Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
		}
	}
	
	function ObtenirNombreEncaissementsFiltre($critere)
    {
        try
        {
			$reponse = array();
			$encaissementGestionnaire = new EncaissementGestionnaire();
			$nombreEncaissements = $encaissementGestionnaire->obtenirNombreEncaissementsFiltre($critere);
			$reponse['total'] = $nombreEncaissements;
			$encaissementGestionnaire = null;
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function ObtenirListeEncaissementsFiltre($critere)
    {
        try
        {
			$listeEncaissements = array();
			$encaissementGestionnaire = new EncaissementGestionnaire();
			$listeIntermediaire = $encaissementGestionnaire->obtenirListeEncaissementsFiltre($critere);
			foreach ($listeIntermediaire as $encaissement) {
				$encaissementInfo = array();
				$encaissementInfo['id'] = $encaissement->obtenirId();
				$encaissementInfo['billId'] = $encaissement->obtenirIdFacture();
				$encaissementInfo['amount'] = $encaissement->obtenirMontant();
				$encaissementInfo['paymentType'] = $encaissement->obtenirTypePaiement();
				$encaissementInfo['matched'] = $encaissement->obtenirApparie();
				$encaissementInfo['externalReference'] = $encaissement->obtenirReferenceExterne();
				$encaissementInfo['referenceDate'] = $encaissement->obtenirDateReference();
				$encaissementInfo['yearNumber'] = $encaissement->obtenirNumeroAnnee();
				$encaissementInfo['status'] = $encaissement->obtenirStatut();
				$encaissementInfo['matricule'] = $encaissement->obtenirMatricule();
				$encaissementInfo['name'] = $encaissement->obtenirNom();
				$encaissementInfo['firstNames'] = $encaissement->obtenirPrenoms();
				
				$listeEncaissements[$encaissement->obtenirId()] = $encaissementInfo;
			}
			$sectionGestionnaire = null;
			$niveauGestionnaire = null;
			$encaissementGestionnaire = null;
			echo json_encode($listeEncaissements, JSON_FORCE_OBJECT);
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
			$reponse = array();
			$reponse['message'] = $e->getMessage();
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
	
	function InitialiserListeElevesSansClasse()
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesSansClasse();
			foreach ($listeIntermediaire as $eleve) {
				
				$eleve->modifierClasseActuelle($eleveGestionnaire->obtenirClasseActuelle($eleve->obtenirId()));
	
				if($eleve->obtenirClasseActuelle()){
					$eleve = $eleveGestionnaire->modifierEleve($eleve);
				}
			}
			$eleveGestionnaire = null;
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
        }
    }
	
	function InitialiserSatutNational()
    {
        try
        {
			$listeEleves = array();
			$eleveGestionnaire = new EleveGestionnaire();
			$listeIntermediaire = $eleveGestionnaire->obtenirListeElevesFiltre($critere);
			foreach ($listeIntermediaire as $eleve) {
				$eleve->modifierStatutNational(ObtenirStatutNational($eleve->obtenirNationalite(), $eleve->obtenirSecondeNationalite()));
				$eleve->modifierRessortissantUE(EstRessortissantUE($eleve->obtenirNationalite(), $eleve->obtenirSecondeNationalite()));
				$eleve = $eleveGestionnaire->modifierEleve($eleve);
			}
			$eleveGestionnaire = null;
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
        }
    }

	function CorrigerFacturation()
    {
        try
        {
			$fraisGestionnaire = new FraisGestionnaire();
			$fraisGestionnaire->corrigerListeEncaissementsNonComptbilises();
			$fraisGestionnaire = null;
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
        }
    }

	function CorrigerFactures()
    {
        try
        {
			$anneeScolaireGestionnaire = new AnneeScolaireGestionnaire();
			$fraisGestionnaire = new FraisGestionnaire();
			$niveauGestionnaire = new NiveauGestionnaire();
			$sectionGestionnaire = new SectionGestionnaire();
			
			$anneeScolaire = $anneeScolaireGestionnaire->obtenirAnneeScolaireParStatut('enCours');
			if ($anneeScolaire)
			{	
				$listeEleves = $fraisGestionnaire->obtenirFacturesNonComptabilisees($anneeScolaire->obtenirId());
				foreach ($listeEleves as $eleve) {
					$niveau = $niveauGestionnaire->obtenirNiveau($eleve['IdNiveau']);

					if($niveau)
					{
						$reductionBoursiere = $eleve['ReductionBoursiere'];
						if(!$reductionBoursiere)
						{
							$reductionBoursiere = 0;
						}
						
						$section = $sectionGestionnaire->obtenirSection($niveau->obtenirIdSection());
						if($section)
						{
							$fraisGestionnaire->abonnerEleveNouvelleAnnee($eleve['Id'], $reductionBoursiere, $niveau->obtenirId(), $niveau->obtenirIdSection(), $anneeScolaire->obtenirId(), 'aReinscrire', $section->obtenirNom(), $niveau->obtenirNom());
						}
					}
				}
			}
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
        }
    }

	function CorrigerClasses()
    {
        try
        {
			$eleveGestionnaire = new EleveGestionnaire();
			$eleveGestionnaire->corrigerClasseActuelle();
			$eleveGestionnaire = null;
        }
        catch (Exception $e)
        {
        	Logger::logError('Caught exception: '.$e);
        }
    }
			
	function ObtenirStatutNational($Nationalite, $SecondeNationalite)
	{
		if($Nationalite == "France" || $SecondeNationalite == "France")
		{
			return "Francais";
		}
		else if(($Nationalite == "Mali" && $SecondeNationalite != "France") || ($Nationalite != "France" && $SecondeNationalite == "Mali"))
		{
			return "National";
		}
		else if($Nationalite != "Mali" && $Nationalite != "France" && $SecondeNationalite != "Mali" && $SecondeNationalite != "France")
		{
			return "Étranger Tier";
		}
		else
		{
			return null;
		}
	}

	function EstRessortissantUE($Nationalite, $SecondeNationalite)
	{
		$MembresUE = array("Allemagne", "Autriche", "Belgique", "Bulgarie", "Chypre", "Croatie", "Danemark", "Espagne", "Estonie", "Finlande", "France", "Grèce", "Hongrie", "Irlande", "Italie", "Lettonie", "Lituanie", "Luxembourg", "Malte", "Pays-Bas", "Pologne", "Portugal", "Roumanie", "Slovaquie", "Slovénie", "Suède", "République tchèque"); 
	  
		if (in_array($Nationalite, $MembresUE) && $SecondeNationalite != "Mali")
		{
			return 1;
		}
		else if (!in_array($Nationalite, $MembresUE) && $SecondeNationalite != "Mali")
		{
			return 0;
		}
		else
		{
			return -1;
		}
	}
?>
