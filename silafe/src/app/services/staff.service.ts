import { Injectable, Inject } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { map } from 'rxjs/operators/map';
import { APP_CONFIG, IAppConfig } from '../app.config';
import { CommonService } from './common.service';
import { StudentImport, ClassImport, TeacherImport, MassInscription } from '../models/sila.model';
import { isValidDateFormat } from '../theme/utils/app-validators';

@Injectable({
  providedIn: 'root'
})
export class StaffService extends CommonService {

  constructor(
    @Inject(APP_CONFIG) private _appConfig: IAppConfig,
    public http: HttpClient) {
      super(_appConfig.apiEndPoint + 'Services/Personnel.php', http);
  }
  
  addStaff(userName : string, userFirstname : string, userEmail : string, userPassword : string, userIdentifier : string, userAccess : string){
    let params = { 
      "service"     : "creerPersonnel", 
      "cleSecurite" : sessionStorage.getItem("accessToken"), 
      "nom"         : userName, 
      "prenom"      : userFirstname, 
      "email"       : userEmail, 
      "motDePasse"  : userPassword , 
      "identifiant" : userIdentifier , 
      "acces"       : userAccess 
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateStaff(userId : string, userName : string, userFirstname : string, userEmail : string, userPassword : string, userIdentifier : string, userAccess : string, userStatus : string){

    let params = { 
      "service"     : "modifierPersonnel", 
      "cleSecurite" : sessionStorage.getItem("accessToken"), 
      "id"          : userId, 
      "nom"         : userName, 
      "prenom"      : userFirstname, 
      "email"       : userEmail, 
      "motDePasse"  : userPassword , 
      "identifiant" : userIdentifier , 
      "acces"       : userAccess, 
      "statut"      : userStatus 
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
  
  getStaffList(){

    let params = { 
      "service"     : "obtenirListePersonnel", 
      "cleSecurite" : sessionStorage.getItem("accessToken") 
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
            .pipe(
              map((data: any) => Object.keys(data).map(key => data[key]))
            );
  }
  
  getInactiveStaffList(){

    let params = { 
      "service"     : "obtenirListePersonnelInactif", 
      "cleSecurite" : sessionStorage.getItem("accessToken") 
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
            .pipe(
              map((data: any) => Object.keys(data).map(key => data[key]))
            );
  }

  updateStaffPassword(userActualPassword : string, userNewPassword : string){

    let params = { 
      "service"           : "modifierMDPPersonnel", 
      "cleSecurite"       : sessionStorage.getItem("accessToken"), 
      "motDePasseActuel"  : userActualPassword, 
      "nouveauMotDePasse" : userNewPassword 
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
  
  getStaff(id: string){

    let params = { 
      "service"     : "obtenirPersonnel", 
      "id"          : id, 
      "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getFolder(id: string) {
      let params = { 
          "service"     : "obtenirDossier", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addFolder(name: string, folderId: string, link: string) {
      let params = { 
          "service"     : "creerDossier", 
          "nom"         : name,
          "idDossier"	  : folderId,
          "lien"	      : link,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateFolder(id: string, name: string, folderId: string) {
      let params = { 
          "service"     : "modifierDossier", 
          "id"          : id,
          "nom"         : name,
          "idDossier"	  : folderId,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  deleteFolder(id: string) {
      let params = { 
          "service"     : "supprimerDossier", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getRootFolders(access: string) {
      let params = { 
        "service"       : "obtenirListeDossiersRacine",
        "acces"         : access,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getFolders(folderId: string) {
      let params = { 
        "service"       : "obtenirListeDossiersParDossier", 
        "idDossier"     : folderId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  findFolders(folderId: string, name: string) {
      let params = { 
        "service"       : "rechercheDossierParNom", 
        "idDossier"     : folderId,
        "nom"           : name,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  findRootFolders(name: string) {
      let params = { 
        "service"       : "rechercheDossierRacineParNom", 
        "nom"           : name,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getParentFolders(folderId: string) {
      let params = { 
        "service"       : "obtenirListeDossiersParent", 
        "idDossier"     : folderId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  downloadFile(link: string) {
    let params = { 
        "service"     : "telechargerFichier", 
        "lien"        : link,
        "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), { responseType: 'blob' });
  }

  uploadFile(content:any) {
      return this.http.post(this.url,content);
  }

  getFile(id: string) {
      let params = { 
          "service"     : "obtenirFichier", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addFile(name: string, folderId: string, description: string, link: string) {
      let params = { 
          "service"     : "creerFichier", 
          "nom"         : name,
          "idDossier"	  : folderId,
          "description" : description,
          "lien"	      : link,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateFile(id: string, name: string, folderId: string, description: string) {
      let params = { 
          "service"     : "modifierFichier", 
          "id"          : id,
          "nom"         : name,
          "idDossier"	  : folderId,
          "description" : description,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  deleteFile(id: string) {
      let params = { 
          "service"     : "supprimerFichier", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addRevision(id: string, link: string) {
      let params = { 
          "service"     : "ajouterVersionFichier", 
          "id"          : id,
          "lien"        : link,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  deleteRevision(id: string, version: number) {
      let params = { 
          "service"     : "supprimerVersionFichier", 
          "id"          : id,
          "numero"      : version,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getFileRevisions(fileId: string) {
      let params = { 
        "service"       : "obtenirListeRevisionsFichierParFichier", 
        "id"            : fileId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getFiles(folderId: string) {
      let params = { 
        "service"       : "obtenirListeFichiersParDossier", 
        "idDossier"     : folderId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  findFiles(folderId: string, name: string) {
      let params = { 
        "service"       : "rechercheFichierParNom", 
        "idDossier"     : folderId,
        "nom"           : name,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getAcademicYear(id: string) {
      let params = { 
          "service"     : "obtenirAnneeScolaire", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addAcademicYear(name: string, startDate: string, endDate: string) {
      let params = { 
          "service"     : "creerAnneeScolaire", 
          "nom"         : name,
          "dateDebut"   : startDate,
          "dateFin"     : endDate,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateAcademicYear(id: string, name: string, startDate: string, endDate: string, status: string) {
      let params = { 
          "service"     : "modifierAnneeScolaire", 
          "id"          : id,
          "nom"         : name,
          "dateDebut"   : startDate,
          "dateFin"     : endDate,
          "statut"      : status,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  startAcademicYear(id: string) {
      let params = { 
          "service"     : "demarrerAnneeScolaire", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  endAcademicYear(id: string) {
      let params = { 
          "service"     : "fermerAnneeScolaire", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getAcademicYears() {
      let params = { 
          "service"     : "obtenirListeAnneeScolaires", 
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
              .pipe(
                map((data: any) => Object.keys(data).map(key => data[key]))
              );
  }
  
  getAcademicYearsNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreAnneesScolaireFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name,
      "dateDebut"               : isValidDateFormat(criteria.startDate)?criteria.startDate:null,
      "dateFin"                 : isValidDateFormat(criteria.endDate)?criteria.endDate:null
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getAcademicYearsListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeAnneesScolaireFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name,
      "dateDebut"               : isValidDateFormat(criteria.startDate)?criteria.startDate:null,
      "dateFin"                 : isValidDateFormat(criteria.endDate)?criteria.endDate:null
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getAcademicYearsForSelection(){
      let params = { 
          "service"     : "obtenirListeAnneeScolairesPourSelection", 
          "cleSecurite" : sessionStorage.getItem("accessToken")
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
              .pipe(
                  map((data: any) => Object.keys(data).map(key => data[key]))
              );
  }

  getStudent(id: string) {
      let params = { 
          "service"     : "obtenirEleve", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addStudent(name: string, firstNames: string, sex: string, birthDate: string, birthCountry: string, birthPlace: string, nationality: string, levelId: string, contactName: string, contactTel: number, secondNationality: string, grantDiscount: number, forceAdd: boolean) {
      let params = { 
          "service"                  : "creerEleve", 
          "nom"                      : name,
          "prenoms"                  : firstNames,
          "sexe"                     : sex,
          "dateNaissance"            : birthDate,
          "lieuNaissance"            : birthCountry,
          "villeNaissance"           : birthPlace,
          "nationalite"              : nationality,
          "idNiveau"                 : levelId,
          "nomPrenomsContactUrgence" : contactName,
          "telephoneContactUrgence"  : contactTel,
          "secondeNationalite"       : secondNationality,
          "reductionBoursiere"       : grantDiscount,
          "forcerAjout"              : forceAdd,
          "cleSecurite"              : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateStudent(id: string, matricule: string, name: string, firstNames: string, sex: string, birthDate: string, birthCountry: string, birthPlace: string, nationality: string, levelId: string, status: string, contactName: string, contactTel: number, secondNationality: string, grantDiscount: number, levelRestart: number) {
      let params = { 
          "service"                  : "modifierEleve", 
          "id"                       : id,
          "matricule"                : matricule,
          "nom"                      : name,
          "prenoms"                  : firstNames,
          "sexe"                     : sex,
          "dateNaissance"            : birthDate,
          "lieuNaissance"            : birthCountry,
          "villeNaissance"           : birthPlace,
          "nationalite"              : nationality,
          "idNiveau"                 : levelId,
          "statut"                   : status,
          "nomPrenomsContactUrgence" : contactName,
          "telephoneContactUrgence"  : contactTel,
          "secondeNationalite"       : secondNationality,
          "reductionBoursiere"       : grantDiscount,
          "repriseNiveau"            : levelRestart,
          "cleSecurite"              : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getStudents() {
      let params = { 
          "service"     : "obtenirListeEleves", 
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
              .pipe(
                map((data: any) => Object.keys(data).map(key => data[key]))
              );
  }

  addStudentImport(student: StudentImport) {
    let params = {
      "service"                 : "importerEleve", 
      "matricule"               : student.matricule, 
      "nom"                     : student.name, 
      "prenoms"                 : student.firstNames, 
      "sexe"                    : student.sex, 
      "dateNaissance"           : student.birthDate, 
      "villeNaissance"          : student.birthPlace, 
      "lieuNaissance"           : student.birthCountry,
      "nationalite"             : student.nationality,
      "nomNiveau"               : student.levelName,
  
      "nomsPere"                : student.father,
      "nationalitePere"         : student.fatherNationality,
      "professionPere"          : student.fatherOccupation,
      "contactPere"             : student.fatherContact,
      "nomsMere"                : student.mother,
      "nationaliteMere"         : student.motherNationality,
      "professionMere"          : student.motherOccupation,
      "contactMere"             : student.motherContact,
      "reductionBoursiere"      : student.grantDiscount,
      "statut"                  : student.status, 
      "nomPrenomsContactUrgence": student.contactName, 
      "telephoneContactUrgence" : student.contactTel,
      "secondeNationalite"      : student.secondNationality,
      "nomClasse"               : student.actualClassName,
      "nomAnnee"                : student.academicYear,
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
     };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addfromMassiveInscription(massiveInscript: MassInscription) {
    let params = {
      "service"              	    : "modifierInscriptionsMass", 
      "matricule"						      : massiveInscript.matricule, 
      "classeActuelle"            : massiveInscript.actualClassName, 
      "nomAnnee"                  : massiveInscript.academicYear, 
	    "cleSecurite"          	    : sessionStorage.getItem("accessToken"), 
     };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
  
  addClassImport(classe: ClassImport) {
    let params = {
      "service"              		: "creerClasse", 
      "nom"            				: classe.name, 
      "description"					: classe.description, 
      "nomAnneeScolaire"    : classe.academicYearName,

      "nomNiveau"           : classe.levelName, 
      "capacite"         			: classe.capacity, 
      "nomProfesseur"       : classe.teacherName,
      "statut"           			: classe.status,
	  "cleSecurite"          	: sessionStorage.getItem("accessToken"), 
     };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
  
  addTeacherImport(teacher: TeacherImport) {
    let params = {
      "service"             : "creerProfesseur", 
      "prenoms"            	: teacher.firstNames, 
      "nom"					: teacher.name, 
      "mobilite"            : teacher.mobility,
      "discipline"          : teacher.discipline, 
      "nomSection"          : teacher.sectionName,
      "statut"           	: teacher.status,
	  "cleSecurite"         : sessionStorage.getItem("accessToken"), 
     };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getStudentsListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeElevesFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "matricule"               : criteria.matricule, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames, 
      "dateNaissance"           : isValidDateFormat(criteria.birthDate)?criteria.birthDate:null,
      "sexe"                    : criteria.sex, 
      "lieuNaissance"           : criteria.birthCountry, 
      "nationalite"             : criteria.nationality,
      "idNiveau"                : criteria.level,
      "classeActuelle"          : criteria.currentClass,
      "telephone"               : criteria.telephone,
      "parent"                  : criteria.parent,
      "cantine"                 : criteria.canteen,
      "boursier"                : criteria.discount,
      "binationaux"             : criteria.binational,
      "statutNational"          : criteria.national,
      "ressortissantUE"         : criteria.UEmember,
      "anciennete"              : criteria.duration,
      "numeroUniquement"        : criteria.numberOnly,
      "emailUniquement"         : criteria.emailOnly
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getStudentsNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreElevesFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "matricule"               : criteria.matricule, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames,
      "dateNaissance"           : isValidDateFormat(criteria.birthDate)?criteria.birthDate:null,
      "sexe"                    : criteria.sex, 
      "lieuNaissance"           : criteria.birthCountry, 
      "nationalite"             : criteria.nationality,
      "idNiveau"                : criteria.level,
      "classeActuelle"          : criteria.currentClass,
      "telephone"               : criteria.telephone,
      "parent"                  : criteria.parent,
      "cantine"                 : criteria.canteen,
      "boursier"                : criteria.discount,
      "binationaux"             : criteria.binational,
      "statutNational"          : criteria.national,
      "ressortissantUE"         : criteria.UEmember,
      "anciennete"              : criteria.duration
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getParent(id: string) {
      let params = { 
          "service"     : "obtenirParent", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addParent(name: string, firstNames: string, nationality: string, occupation: string, address: string, mobilePhone: number, homePhone: number, email: string) {
      let params = { 
          "service"           : "creerParent", 
          "nom"               : name,
          "prenoms"           : firstNames,
          "nationalite"       : nationality,
          "profession"        : occupation,
          "adresse"           : address,
          "telephonePortable" : mobilePhone,
          "telephoneFixe"     : homePhone,
          "email"             : email,
          "cleSecurite"       : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addNewParentRelation(name: string, firstNames: string, nationality: string, occupation: string, address: string, mobilePhone: number, homePhone: number, email: string, studentId: string, type: string) {
      let params = { 
          "service"           : "creerParent", 
          "nom"               : name,
          "prenoms"           : firstNames,
          "nationalite"       : nationality,
          "profession"        : occupation,
          "adresse"           : address,
          "telephonePortable" : mobilePhone,
          "telephoneFixe"     : homePhone,
          "email"             : email,
          "idEleve"           : studentId,
          "typeRelation"      : type,
          "cleSecurite"       : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateParent(id: string, name: string, firstNames: string, nationality: string, occupation: string, address: string, mobilePhone: number, homePhone: number, email: string, status: string) {
      let params = { 
          "service"           : "modifierParent", 
          "id"                : id,
          "nom"               : name,
          "prenoms"           : firstNames,
          "nationalite"       : nationality,
          "profession"        : occupation,
          "adresse"           : address,
          "telephonePortable" : mobilePhone,
          "telephoneFixe"     : homePhone,
          "email"             : email,
          "statut"            : status,
          "cleSecurite"       : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getParents() {
      let params = { 
          "service"     : "obtenirListeParents", 
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
              .pipe(
                map((data: any) => Object.keys(data).map(key => data[key]))
              );
  }

  getInactiveParents(){
      let params = { 
          "service"     : "obtenirListeInactifParents", 
          "cleSecurite" : sessionStorage.getItem("accessToken")
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
              .pipe(
                  map((data: any) => Object.keys(data).map(key => data[key]))
              );
  }

  getParentsListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeParentsFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames, 
      "nationalite"             : criteria.nationality,
      "profession"              : criteria.occupation,
      "adresse"                 : criteria.address,
      "telephonePortable"       : criteria.mobilePhone,
      "telephoneFixe"           : criteria.homePhone,
      "email"                   : criteria.email
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getParentsNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreParentsFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "matricule"               : criteria.matricule, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames, 
      "nationalite"             : criteria.nationality,
      "profession"              : criteria.occupation,
      "adresse"                 : criteria.address,
      "telephonePortable"       : criteria.mobilePhone,
      "telephoneFixe"           : criteria.homePhone,
      "email"                   : criteria.email
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
  
  getSection(id: string) {
      let params = { 
          "service"     : "obtenirSection", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addSection(name: string, description: string) {
      let params = { 
          "service"     : "creerSection", 
          "nom"         : name,
          "description" : description,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateSection(id: string, name: string, description: string, status: string) {
      let params = { 
          "service"     : "modifierSection", 
          "id"          : id,
          "nom"         : name,
          "description" : description,
          "statut"     	: status,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getSections() {
      let params = { 
        "service"       : "obtenirListeSections", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getInactiveSections() {
      let params = { 
        "service"       : "obtenirListeInactifSections", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getSectionsNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreSectionsFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name
    };
    
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getSectionsListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeSectionsFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name
    };
    
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getLevel(id: string) {
      let params = { 
          "service"     : "obtenirNiveau", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addLevel(name: string, sectionId: string, description: string) {
      let params = { 
          "service"     : "creerNiveau", 
          "nom"         : name,
          "idSection"	  : sectionId,
          "description" : description,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateLevel(id: string, name: string, sectionId: string, description: string, status: string) {
      let params = { 
          "service"     : "modifierNiveau", 
          "id"          : id,
          "nom"         : name,
          "idSection"	  : sectionId,
          "description" : description,
          "statut"     	: status,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getLevels() {
      let params = { 
        "service"       : "obtenirListeNiveaux", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getInactiveLevels() {
      let params = { 
        "service"       : "obtenirListeInactifNiveaux", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getLevelsNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreNiveauxFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name, 
      "idSection"               : criteria.section
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getLevelsListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeNiveauxFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name, 
      "idSection"               : criteria.section
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getTeacher(id: string) {
    let params = { 
        "service"       : "obtenirProfesseur", 
        "id"            : id,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addTeacher(name : string, firstNames : string, mobility : string, discipline : string, sectionId : string, levelId : string){
      let params = { 
        "service"        : "creerProfesseur", 
        "cleSecurite"    : sessionStorage.getItem("accessToken"), 
        "prenoms"        : firstNames, 
        "nom"            : name,
        "mobilite"       : mobility,
        "discipline"     : discipline,
        "idSection"      : sectionId,
        "idNiveau"       : levelId
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateTeacher(id: string, name : string, firstNames : string, mobility : string, discipline : string, sectionId : string, levelId : string, status : string){
      let params = { 
        "service"        : "modifierProfesseur",
        "id"             : id,
        "cleSecurite"    : sessionStorage.getItem("accessToken"), 
        "prenoms"        : firstNames, 
        "nom"            : name,
        "mobilite"       : mobility,
        "discipline"     : discipline,
        "idSection"      : sectionId,
        "idNiveau"       : levelId,
        "statut"         : status
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getTeachers() {
      let params = { 
        "service"        : "obtenirListeProfesseurs", 
        "cleSecurite"    : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getInactiveTeachers() {
      let params = { 
        "service"        : "obtenirListeInactifProfesseurs", 
        "cleSecurite"    : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getTeachersNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreProfesseursFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames, 
      "mobilite"                : criteria.mobility,
      "discipline"              : criteria.discipline,
      "idSection"               : criteria.section,
      "idNiveau"                : criteria.level
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getTeachersListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeProfesseursFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames, 
      "mobilite"                : criteria.mobility,
      "discipline"              : criteria.discipline,
      "idSection"               : criteria.section,
      "idNiveau"                : criteria.level
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getClass(id: string) {
      let params = { 
          "service"     : "obtenirClasse", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addClass(name: string, description: string, academicYearId: string, levelId: string, capacity: number, teacherId: string) {
      let params = { 
          "service"         : "creerClasse", 
          "nom"             : name,
          "description"     : description,
          "idAnneeScolaire"	: academicYearId,
          "idNiveau"	      : levelId,
          "capacite"	      : capacity,
          "idProfesseur"  	: teacherId,
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateClass(id: string, name: string, description: string, academicYearId: string, levelId: string, capacity: number, teacherId: string, status: string) {
      let params = { 
          "service"         : "modifierClasse", 
          "id"              : id,
          "nom"             : name,
          "description"     : description,
          "idAnneeScolaire"	: academicYearId,
          "idNiveau"	      : levelId,
          "capacite"	      : capacity,
          "idProfesseur"  	: teacherId,
          "statut"     	    : status,
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getClasses() {
      let params = { 
        "service"       : "obtenirListeClasses", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getClassesBySection(sectionId: string) {
      let params = { 
        "service"       : "obtenirListeClassesParSection", 
        "idSection"     : sectionId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getClassesByLevel(levelId: string) {
      let params = { 
        "service"       : "obtenirListeClassesParNiveau", 
        "idNiveau"      : levelId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getInactiveClasses() {
      let params = { 
        "service"       : "obtenirListeInactifClasses", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getClassesNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreClassesFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name, 
      "idAnneeScolaire"         : criteria.academicYear, 
      "idNiveau"                : criteria.level,
      "idProfesseur"            : criteria.teacher
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getClassesListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeClassesFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "nom"                     : criteria.name, 
      "idAnneeScolaire"         : criteria.academicYear, 
      "idNiveau"                : criteria.level,
      "idProfesseur"            : criteria.teacher
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getClassesForSelection(academicYearId?: string | null) {
    let params = academicYearId?{ 
      "service"       : "obtenirListeClassesPourSelection",
      "idAnneeScolaire": academicYearId, 
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    } : { 
      "service"       : "obtenirListeClassesPourSelection", 
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
}

  getCost(id: string) {
      let params = { 
          "service"     : "obtenirFrais", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  addCost(type: string, name: string, amount: number, frequence: string, sectionId: string, levelId: string, academicYearId: string) {
      let params = { 
          "service"         : "creerFrais", 
          "type"            : type,
          "nom"             : name,
          "montant"         : amount,
          "frequence"       : frequence,
          "idSection"       : sectionId,
          "idNiveau"        : levelId,
          "idAnneeScolaire" : academicYearId,
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateCost(id: string, type: string, name: string, amount: number, frequence: string, sectionId: string, levelId: string, academicYearId: string, status: string) {
      let params = { 
          "service"         : "modifierFrais", 
          "id"              : id,
          "type"            : type,
          "nom"             : name,
          "montant"         : amount,
          "frequence"       : frequence,
          "idSection"       : sectionId,
          "idNiveau"        : levelId,
          "idAnneeScolaire" : academicYearId,
          "statut"     	    : status,
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getCosts() {
      let params = { 
        "service"       : "obtenirListeFrais", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getInactiveCosts() {
      let params = { 
        "service"       : "obtenirListeInactifFrais", 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getCostsNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreFraisFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "type"                    : criteria.type, 
      "frequence"               : criteria.frequency, 
      "idSection"               : criteria.section,
      "idNiveau"                : criteria.level,
      "idAnneeScolaire"         : criteria.academicYear
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getCostsListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeFraisFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "statut"                  : criteria.status, 
      "type"                    : criteria.type, 
      "frequence"               : criteria.frequency, 
      "idSection"               : criteria.section,
      "idNiveau"                : criteria.level,
      "idAnneeScolaire"         : criteria.academicYear
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getCostsForSelection() {
    let params = { 
      "service"       : "obtenirListeFraisPourSelection", 
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getCostForStudent(costId: string, studentId: string) {
      let params = { 
          "service"     : "obtenirFraisPourEleve", 
          "idFrais"     : costId,
          "idEleve"     : studentId,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getCostsForStudent(costList: string, studentId: string) {
      let params = { 
          "service"     : "obtenirListeFraisPourEleve", 
          "listeFrais"  : costList,
          "idEleve"     : studentId,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getLevelsBySection(sectionId: string) {
      let params = { 
        "service"       : "obtenirListeNiveauxParSection", 
        "idSection"     : sectionId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getSudentLevels(levelId: string) {
      let params = { 
        "service"       : "obtenirListeNiveauxAAffecter", 
        "idNiveau"      : levelId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getCostsBySection(sectionId: string) {
      let params = { 
        "service"       : "obtenirListeFraisParSection", 
        "idSection"     : sectionId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getCostsByLevel(sectionId: string, levelId: string) {
      let params = { 
        "service"       : "obtenirListeFraisParNiveau", 
        "idSection"     : sectionId,
        "idNiveau"      : levelId,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getStudentCosts(studentId: string, academicYearId?: string | null) {
    let params = academicYearId?{ 
      "service"       : "obtenirListeFraisParEleve", 
      "idEleve"       : studentId,
      "idAnneeScolaire": academicYearId,  
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    } : { 
      "service"       : "obtenirListeFraisParEleve", 
      "idEleve"       : studentId,
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
	
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  updateRelationForParent(parentId: string, relationList: string) {
      let params = { 
          "service"         : "modifierRelationPourParent",
          "idParent"        : parentId,
          "listeRelations"  : relationList,
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateRelationForStudent(studentId: string, relationList: string) {
      let params = { 
          "service"         : "modifierRelationPourEleve",
          "idEleve"         : studentId, 
          "listeRelations"  : relationList,
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getRelationForParent(parentId: string) {
      let params = { 
        "service"       : "obtenirRelationsPourParent", 
        "idParent"      : parentId, 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getRelationForStudent(studentId: string) {
      let params = { 
        "service"       : "obtenirRelationsPourEleve", 
        "idEleve"       : studentId, 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getSiblingsForStudent(studentId: string) {
      let params = { 
        "service"       : "obtenirFratriePourEleve", 
        "idEleve"       : studentId, 
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getStudentsForParent(parentId: string) {
      let params = { 
          "service"     : "obtenirListeElevesPourParent", 
          "idParent"    : parentId, 
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
              .pipe( map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getParentsForStudent(studentId: string) {
      let params = { 
          "service"     : "obtenirListeParentsPourEleve", 
          "idEleve"     : studentId, 
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
              .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getInscriptionsInClass(classId: string, criteria) {
    let params = { 
        "service"     : "obtenirListeElevesAffectes", 
        "idClasse"    : classId, 
        "statut"      : criteria.status, 
        "matricule"   : criteria.matricule, 
        "idSection"   : criteria.section,
        "idNiveau"    : criteria.level,
        "nom"         : criteria.name, 
        "prenoms"     : criteria.firstNames, 
        "boursier"    : criteria.discount,
        "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
            .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getStudentsToInscribeList(criteria) {
    let params = { 
        "service"     : "obtenirListeElevesAAffecter",
        "statut"      : criteria.status, 
        "matricule"   : criteria.matricule, 
        "idSection"   : criteria.section,
        "idNiveau"    : criteria.level,
        "nom"         : criteria.name, 
        "prenoms"     : criteria.firstNames, 
        "boursier"    : criteria.discount,
        "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
            .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  updateInscriptionsInClass(classId: string, inscribedList: string, uninscribedList: string) {
      let params = { 
          "service"              : "modifierInscriptionsParClasse",
          "idClasse"             : classId, 
          "listeAffectations"    : inscribedList,
          "listeDesaffectations" : uninscribedList,
          "cleSecurite"          : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getSubscriptionsInCost(costId: string, criteria) {
    let params = { 
        "service"     : "obtenirListeElevesAvecAbonnement", 
        "idFrais"     : costId, 
        "statut"      : criteria.status, 
        "matricule"   : criteria.matricule, 
        "idSection"   : criteria.section,
        "idNiveau"    : criteria.level,
        "nom"         : criteria.name, 
        "prenoms"     : criteria.firstNames, 
        "boursier"    : criteria.discount,
        "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
            .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getStudentsToSubscribeList(costId: string, criteria) {
    let params = { 
        "service"     : "obtenirListeElevesSansAbonnement",
        "idFrais"     : costId, 
        "statut"      : criteria.status, 
        "matricule"   : criteria.matricule, 
        "idSection"   : criteria.section,
        "idNiveau"    : criteria.level,
        "nom"         : criteria.name, 
        "prenoms"     : criteria.firstNames, 
        "boursier"    : criteria.discount,
        "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
            .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  updateSubscritptionsInCost(costId: string, subscribedList: string, unsubscribedList: string) {
      let params = { 
          "service"              : "modifierAbonnementParFrais",
          "idFrais"              : costId, 
          "listeAffectations"    : subscribedList,
          "listeDesaffectations" : unsubscribedList,
          "cleSecurite"          : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getCashing(id: string) {
    let params = { 
        "service"       : "obtenirEncaissement", 
        "id"            : id,
        "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateCashing(id: string, paymentType : string, matched : number, externalReference : string, referenceDate : string){
      let params = { 
        "service"        : "modifierEncaissement",
        "id"             : id,
        "cleSecurite"    : sessionStorage.getItem("accessToken"),
        "typePaiement"   : paymentType,
        "apparie"        : matched,
        "referenceExterne": externalReference,
        "dateReference"  : referenceDate
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getCashings() {
      let params = { 
        "service"        : "obtenirListeEncaissements", 
        "cleSecurite"    : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getCashingsNumberFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirNombreEncaissementsFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "typePaiement"            : criteria.paymentType,
      "referenceExterne"        : criteria.externalReference,
      "numeroAnnee"             : criteria.yearNumber,
      "matricule"               : criteria.matricule,
      "nom"                     : criteria.name,
      "prenoms"                 : criteria.firstNames,
      "apparie"                 : criteria.matching
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getCashingsListFiltered(criteria) {

    let params = { 
      "service"                 : "obtenirListeEncaissementsFiltre", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "numPage"                 : criteria.pageOffset + 1, 
      "ligneParPage"            : criteria.pageSize, 
      "typePaiement"            : criteria.paymentType, 
      "referenceExterne"        : criteria.externalReference,
      "numeroAnnee"             : criteria.yearNumber,
      "matricule"               : criteria.matricule,
      "nom"                     : criteria.name,
      "prenoms"                 : criteria.firstNames,
      "apparie"                 : criteria.matching
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  saveCashing(studentId: string, billId: string, amount: string, paymentType: string, externalReference: string, referenceDate: string, academicYearId?: string | null) {
    let params = academicYearId?{ 
      "service"       : "encaisserFrais", 
      "idEleve"       : studentId,
      "idFacture"     : billId, 
      "montant"       : amount, 
      "typePaiement"  : paymentType,
      "referenceExterne": externalReference,
      "dateReference" : referenceDate,
      "idAnneeScolaire": academicYearId,  
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    } : { 
      "service"       : "encaisserFrais", 
      "idEleve"       : studentId,
      "idFacture"     : billId, 
      "typePaiement"  : paymentType,
      "montant"       : amount, 
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  saveCashings(studentId: string, costList: string, amount: string, paymentType: string, externalReference: string, referenceDate: string, academicYearId?: string | null) {
    let params = academicYearId?{ 
      "service"       : "encaisserPlusieursFrais", 
      "idEleve"       : studentId,
      "idsFrais"      : costList, 
      "montant"       : amount, 
      "typePaiement"  : paymentType,
      "referenceExterne": externalReference,
      "dateReference" : referenceDate,
      "idAnneeScolaire": academicYearId,  
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    } : { 
      "service"       : "encaisserPlusieursFrais", 
      "idEleve"       : studentId,
      "idsFrais"      : costList, 
      "montant"       : amount, 
      "typePaiement"  : paymentType,
      "referenceExterne": externalReference,
      "dateReference" : referenceDate,
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  saveRefund(studentId: string, billId: string, amount: string, academicYearId?: string | null) {
    let params = academicYearId?{ 
      "service"       : "rembourserFrais", 
      "idEleve"       : studentId,
      "idFacture"     : billId, 
      "montant"       : amount,
      "idAnneeScolaire": academicYearId,  
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    } : { 
      "service"       : "rembourserFrais", 
      "idEleve"       : studentId,
      "idFacture"     : billId, 
      "montant"       : amount,
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  updateTransactionCashing(id: string, amount: string, paymentType: string, externalReference: string, referenceDate: string) {
    let params = { 
      "service"       : "modifierEncaissementFrais", 
      "id"            : id, 
      "montant"       : amount, 
      "typePaiement"  : paymentType,
      "referenceExterne": externalReference,
      "dateReference" : referenceDate,
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateRefund(id: string, amount: string) {
    let params = { 
      "service"       : "modifierRemboursementFrais", 
      "id"            : id, 
      "montant"       : amount, 
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  useCredits(id: string) {
      let params = { 
          "service"     : "repartirCredit", 
          "id"          : id,
          "cleSecurite" : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getStudentTransactions(studentId: string, academicYearId?: string | null) {
    let params = academicYearId?{ 
      "service"       : "obtenirListeTransactionsParEleve", 
      "idEleve"       : studentId,
      "idAnneeScolaire": academicYearId, 
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    } : { 
      "service"       : "obtenirListeTransactionsParEleve", 
      "idEleve"       : studentId,
      "cleSecurite"   : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getScolarHistory(studentId: string) {
      let params = { 
          "service"         : "obtenirHistoriqueScolarite",
          "idEleve"         : studentId, 
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  addScolarHistory(studentId: string, schoolName: string, startYear: string, endYear: string, section: string, level: string) {
      let params = { 
        "service"          : "ajouterHistoriqueScolarite", 
        "idEleve"          : studentId, 
        "nomEtablissement" : schoolName, 
        "anneeDebut"       : startYear, 
        "anneeFin"         : endYear, 
        "section"          : section, 
        "niveau"           : level, 
        "cleSecurite"      : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  updateScolarHistory(studentId: string, schoolName: string, startYear: string, endYear: string, section: string, level: string, id: string) {
      let params = { 
        "service"          : "modifierHistoriqueScolarite", 
        "idEleve"          : studentId, 
        "nomEtablissement" : schoolName, 
        "anneeDebut"       : startYear, 
        "anneeFin"         : endYear, 
        "section"          : section, 
        "niveau"           : level, 
        "id"               : id, 
        "cleSecurite"      : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  deleteScolarHistory(studentId: string, id: string) {
      let params = { 
        "service"          : "supprimerHistoriqueScolarite", 
        "idEleve"          : studentId, 
        "id"               : id, 
        "cleSecurite"      : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getHealthRecord(studentId: string) {
      let params = { 
          "service"         : "obtenirFicheSante",
          "idEleve"         : studentId, 
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateHealthRecord(id: string, studentId: string, weight: number, height: number, 
    familyMedicalIssues: string, chilhoodDifficulties: string, malariaCrisis: string, 
    actualParticuliarDifficulties: string, actualMedicalTreatment: string, 
    traditionnalMedicalTreatment: string, surgicalProcedures: string, 
    previousIllnesses: string, drugAllergies: string, foodAllergies: string, 
    otherAllergies: string, givenVaccinations: string, doctorName: string, 
    doctorAddress: string, doctorPhone: number, wantedHealthcareFacility: string) {
      let params = { 
        "service"                           : "modifierFicheSante", 
        "id"                                : id, 
        "idEleve"                           : studentId, 
        "poids"                             : weight,
        "taille"                            : height,
        "problemesMedicauxFamille"          : familyMedicalIssues,
        "difficultesEnfance"                : chilhoodDifficulties,
        "crisesPaludisme"                   : malariaCrisis,
        "difficultesParticulieresActuelles" : actualParticuliarDifficulties,
        "traitementMedicalActuel"           : actualMedicalTreatment,
        "medecineTraditionnelle"            : traditionnalMedicalTreatment,
        "interventionsChirurgicales"        : surgicalProcedures,
        "maladiesAnterieures"               : previousIllnesses,
        "allergiesMedicaments"              : drugAllergies,
        "allergiesAliments"                 : foodAllergies,
        "autresAllergies"                   : otherAllergies,
        "vaccinationsEffectuees"            : givenVaccinations,
        "nomCompletMedecin"                 : doctorName,
        "adresseMedecin"                    : doctorAddress,
        "telephoneMedecin"                  : doctorPhone,
        "etablissementSoinsSouhaite"        : wantedHealthcareFacility,
        "cleSecurite"                       : sessionStorage.getItem("accessToken"), 
      };      
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
  
  getChartDataBySection(sectionId: string, acdemicYearId: string) {
      let params = { 
          "service"         : "obtenirDonneesGraphiqueParSection",
          "idSection"       : sectionId, 
          "idAnneeScolaire" : acdemicYearId, 
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getChartDataByLevel(levelId: string, sectionId: string, acdemicYearId: string) {
      let params = { 
          "service"         : "obtenirDonneesGraphiqueParNiveau",
          "idNiveau"        : levelId, 
          "idSection"       : sectionId, 
          "idAnneeScolaire" : acdemicYearId, 
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  getFinancialSates(criteria) {
      let params = { 
          "service"         : "obtenirEtatFinancier",
          "idAnneeScolaire" : criteria.acdemicYearId, 
          "matricule"       : criteria.matricule, 
          "nom"             : criteria.name, 
          "prenoms"         : criteria.firstNames, 
          "idSection"       : criteria.section,
          "idNiveau"        : criteria.level,
          "idClasse"        : criteria.class,
          "idFrais"         : criteria.cost,
          "impayes"         : criteria.unpaid,
          "payes"           : criteria.paid,
          "frequence"       : criteria.frequency,
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
        .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  disableStudent(studentId: string) {
      let params = { 
          "service"         : "desinscrireEleve",
          "idEleve"         : studentId, 
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  readyForInscriptionStudent(studentId: string) {
    let params = { 
        "service"         : "commencerInscriptionEleve",
        "idEleve"         : studentId, 
        "cleSecurite"     : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
}
  
  getSystemConfiguration() {
      let params = { 
          "service"         : "obtenirConfigurationSysteme",
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
  
  clearAllBills() {
      let params = { 
          "service"         : "reglerToutesLesFactures",
          "cleSecurite"     : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  updateSystemConfiguration(config) {
      let params = { 
          "service"                  : "modifierConfigurationSysteme",
          "nomsAutorisationPaiement" : config.paymentAuth, 
          "nomCompletProviseur"      : config.proviseurName, 
          "sexeProviseur"            : config.proviseurSex, 
          "cleSecurite"              : sessionStorage.getItem("accessToken"), 
      };
      return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  getStudentReportBySection(criteria) {
    let params = { 
      "service"                 : "obtenirRapportElevesParSection", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "matricule"               : criteria.matricule, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames, 
      "dateNaissance"           : isValidDateFormat(criteria.birthDate)?criteria.birthDate:null,
      "sexe"                    : criteria.sex, 
      "lieuNaissance"           : criteria.birthCountry, 
      "nationalite"             : criteria.nationality,
      "idNiveau"                : criteria.level,
      "classeActuelle"          : criteria.currentClass,
      "telephone"               : criteria.telephone,
      "parent"                  : criteria.parent,
      "cantine"                 : criteria.canteen,
      "boursier"                : criteria.discount,
      "binationaux"             : criteria.binational,
      "statutNational"          : criteria.national,
      "ressortissantUE"         : criteria.UEmember,
      "anciennete"              : criteria.duration
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }

  getStudentReportByLevel(criteria) {
    let params = { 
      "service"                 : "obtenirRapportElevesParNiveaux", 
      "cleSecurite"             : sessionStorage.getItem("accessToken"), 
      "statut"                  : criteria.status, 
      "matricule"               : criteria.matricule, 
      "nom"                     : criteria.name, 
      "prenoms"                 : criteria.firstNames, 
      "dateNaissance"           : isValidDateFormat(criteria.birthDate)?criteria.birthDate:null,
      "sexe"                    : criteria.sex, 
      "lieuNaissance"           : criteria.birthCountry, 
      "nationalite"             : criteria.nationality,
      "idNiveau"                : criteria.level,
      "classeActuelle"          : criteria.currentClass,
      "telephone"               : criteria.telephone,
      "parent"                  : criteria.parent,
      "cantine"                 : criteria.canteen,
      "boursier"                : criteria.discount,
      "binationaux"             : criteria.binational,
      "statutNational"          : criteria.national,
      "ressortissantUE"         : criteria.UEmember,
      "anciennete"              : criteria.duration
    };

    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers)
      .pipe(map((data: any) => Object.keys(data).map(key => data[key])));
  }
  
  deleteStudent(identifier : string, password : string, studentId : string){
    let params = { 
      "service"     : "supprimerEleve", 
      "identifiant" : identifier, 
      "motDePasse"  : password,
      "idEleve"     : studentId,
      "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  deleteParent(identifier : string, password : string, parentId : string){
    let params = { 
      "service"     : "supprimerParent", 
      "identifiant" : identifier, 
      "motDePasse"  : password,
      "idParent"    : parentId,
      "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }

  deleteTeacher(identifier : string, password : string, teacherId : string){
    let params = { 
      "service"     : "supprimerProfesseur", 
      "identifiant" : identifier, 
      "motDePasse"  : password,
      "idProfesseur": teacherId,
      "cleSecurite" : sessionStorage.getItem("accessToken"), 
    };
    return this.http.post(this.url, btoa(unescape(encodeURIComponent(JSON.stringify(params)))), this.headers);
  }
}
