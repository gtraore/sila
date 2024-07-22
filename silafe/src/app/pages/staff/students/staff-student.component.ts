import { 
    ChangeDetectionStrategy,
    Component, 
    OnInit,
    ChangeDetectorRef,
    ViewEncapsulation
} from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { FormGroup, FormBuilder, Validators} from '@angular/forms';
import htmlToPdfmake from "html-to-pdfmake"
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { AuthService } from '../../../services/auth.service';
import { ReferenceDataService } from '../../../services/reference-data.service';
import { Cost, Student, Level, HealthRecord, StudentStatus, GetDisplayNameOfParentRelationType, GetDisplayNameOfStudentStatus } from '../../../models/sila.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { SystemConfiguration } from '../../../models/sila.model';
import * as moment from 'moment';
import { MatDialog } from '@angular/material/dialog';
import { ImageAngelots } from './imageAngelot';
import { DialogEleveComponent } from '../../dialog/dialog-eleve.component';
import { UiPath } from '../../ui-path';
import { printToPDF } from '../../../theme/utils/app-printer';
import { getLocaleDateFormat, DatePipe } from '@angular/common';
import { modelGroupProvider } from '@angular/forms/src/directives/ng_model_group';
import { EFAULT } from 'constants';

var writtenNumber = require('written-number');

const monthNames = ["janvier", "février", "mars", "avril", "mai", "juin",
  "juillet", "août", "septembre", "octobre", "novembre", "décembre"
];

@Component({
    templateUrl: './staff-student.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush,
    providers : [ImageAngelots]
})
export class StudentComponent implements OnInit {

    public form: FormGroup;
    public settings: Settings;
    public title: string;
    public isCreation: boolean;
    public studentStatus: string;
    public canInscribe: boolean;
    public canDisable: boolean;
    public hasPhoto: boolean;
    public studentID: string;
    private _model: Student;
    public step = 0;
    public levelList: Array<Level>;
    public parentsList = [];
    public siblingsList = [];
    public scolarHistory = [];
    public healthRecord: HealthRecord;
    public countriesList = [];
    public costsList: Array<Cost>;
    public isAdminOrFinancial : boolean = false;
    private _systemConfiguration: SystemConfiguration;
    public Date = {
        value: ''
        };

    constructor(public appSettings: AppSettings, 
        public fb: FormBuilder, 
        private _staffService: StaffService,
        private _authService: AuthService,
        private _route: ActivatedRoute, 
        private _dialogService: DialogService,
        private _referenceDataService: ReferenceDataService,
        private dialog: MatDialog,
        private _image: ImageAngelots,
        private _router: Router,
        private datePipe: DatePipe,  
        protected _cd: ChangeDetectorRef
        ) {

        this.settings = this.appSettings.settings; 
        this.form = this.fb.group({
            'matricule': null,
            'name': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'firstNames': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'sex': ['masculin', Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(60)])],
            'birthDate': [null, Validators.required],
            'birthCountry': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'birthPlace': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'nationality': [null, Validators.compose([Validators.required, Validators.minLength(2), Validators.maxLength(255)])],
            'levelId': [null, Validators.required],
            'contactName': null,
            'contactTel': [null, Validators.compose([Validators.pattern("^[0-9]{11}$")])],
            'levelRestart':[null],
            'secondNationality': null,
            'grantDiscount': [0, Validators.compose([Validators.required, Validators.pattern("^[0-9]{1,3}$")])],
            'weight': null,
            'height': null,
            'familyMedicalIssues': null,
            'chilhoodDifficulties': null,
            'malariaCrisis': null,
            'actualParticuliarDifficulties': null,
            'actualMedicalTreatment': null,
            'traditionnalMedicalTreatment': null,
            'surgicalProcedures': null,
            'previousIllnesses': null,
            'drugAllergies': null,
            'foodAllergies': null,
            'otherAllergies': null,
            'givenVaccinations': null,
            'doctorName': null,
            'doctorAddress': null,
            'doctorPhone': [null, Validators.pattern("^[0-9]{11}$")],
            'wantedHealthcareFacility': null
        });
        this.form.controls['matricule'].disable();
    }

    ngOnInit() {
        this._route.params.subscribe(params => {
            let id = params['id'];
            this.isCreation = !id;
            this.studentID = id;

            if(this._authService.isManager() || this._authService.isFinancial()){
              this.isAdminOrFinancial = true;
            }

            this._staffService.getLevels()
            .subscribe((data : any) => {
                this.levelList = data;
                this._cd.markForCheck();
            });
            
            this._referenceDataService.fetchCountriesList(data => this.countriesList = data);
    

            if(!this.isCreation) {
              this._staffService.getSystemConfiguration()
                  .subscribe((data : any) => {
                      this._systemConfiguration = data;
                  });
                this._staffService.getStudent(id)
                    .subscribe((data : any) => {
                        this._model = data;
                        console.log(this._model);
                        this.title = this._model.matricule;
                        this.form.controls['matricule'].setValue(this._model.matricule);
                        this.form.controls['name'].setValue(this._model.name);
                        this.form.controls['firstNames'].setValue(this._model.firstNames);
                        this.form.controls['sex'].setValue(this._model.sex);
                        this.form.controls['birthDate'].setValue(new Date(+this._model.birthDate.substring(6, 10),+this._model.birthDate.substring(3, 5)-1,+this._model.birthDate.substring(0, 2)));
                        this.form.controls['birthCountry'].setValue(this._model.birthCountry);
                        this.form.controls['birthPlace'].setValue(this._model.birthPlace);
                        this.form.controls['nationality'].setValue(this._model.nationality);
                        this.form.controls['levelId'].setValue(this._model.levelId);
                        this.form.controls['contactName'].setValue(this._model.contactName);
                        this.form.controls['contactTel'].setValue(this._model.contactTel);
                        this.form.controls['secondNationality'].setValue(this._model.secondNationality);
                        this.form.controls['grantDiscount'].setValue(this._model.grantDiscount);
                        if (this._model.levelRestart) {
                            this.form.controls['levelRestart'].setValue(true);
                        } else {
                            this.form.controls['levelRestart'].setValue(false);
                        }
                        this.studentStatus = GetDisplayNameOfStudentStatus(this._model.status);

                        if(this._model.grantDiscount){
                          this.studentStatus += ", Boursier";
                        }
                        else{
                          this.studentStatus += ", Non boursier";
                        }
                        if(this._model.nationalStatus){
                          this.studentStatus += ", " + this._model.nationalStatus;
                        }
                        if(this._model.UEmember){
                          this.studentStatus += ", Ressortissant UE";
                        }
                        if (this._model.status == StudentStatus.ToInscribe || this._model.status == StudentStatus.ToReInscribe) {
                            this.canInscribe = true;
                        }
                        if (this._model.status != StudentStatus.Uninscribe) {
                            this.canDisable = true;
                        }
                        if(this._model.photoPath){
                          this.hasPhoto = true;
                        }
                        this._cd.markForCheck();
                    });

                this._staffService.getRelationForStudent(id)
                    .subscribe((data : any) => {
                        this.parentsList = data;
                    });
                    
                this._staffService.getSiblingsForStudent(id)
                    .subscribe((data : any) => {
                        this.siblingsList = data;
                    });

                this._staffService.getScolarHistory(id)
                    .subscribe((data : any) => {
                        this.scolarHistory = data;
                    });

                this._staffService.getHealthRecord(id)
                    .subscribe((data : any) => {
                        this.healthRecord = data;
                        this.form.controls['weight'].setValue(this.healthRecord.weight);
                        this.form.controls['height'].setValue(this.healthRecord.height);
                        this.form.controls['familyMedicalIssues'].setValue(this.healthRecord.familyMedicalIssues);
                        this.form.controls['chilhoodDifficulties'].setValue(this.healthRecord.chilhoodDifficulties);
                        this.form.controls['malariaCrisis'].setValue(this.healthRecord.malariaCrisis);
                        this.form.controls['actualParticuliarDifficulties'].setValue(this.healthRecord.actualParticuliarDifficulties);
                        this.form.controls['actualMedicalTreatment'].setValue(this.healthRecord.actualMedicalTreatment);
                        this.form.controls['traditionnalMedicalTreatment'].setValue(this.healthRecord.traditionnalMedicalTreatment);
                        this.form.controls['surgicalProcedures'].setValue(this.healthRecord.surgicalProcedures);
                        this.form.controls['previousIllnesses'].setValue(this.healthRecord.previousIllnesses);
                        this.form.controls['drugAllergies'].setValue(this.healthRecord.drugAllergies);
                        this.form.controls['foodAllergies'].setValue(this.healthRecord.foodAllergies);
                        this.form.controls['otherAllergies'].setValue(this.healthRecord.otherAllergies);
                        this.form.controls['givenVaccinations'].setValue(this.healthRecord.givenVaccinations);
                        this.form.controls['doctorName'].setValue(this.healthRecord.doctorName);
                        this.form.controls['doctorAddress'].setValue(this.healthRecord.doctorAddress);
                        if(this.healthRecord.doctorPhone != 0){
                          this.form.controls['doctorPhone'].setValue(this.healthRecord.doctorPhone);
                        }
                        this.form.controls['wantedHealthcareFacility'].setValue(this.healthRecord.wantedHealthcareFacility);

                    });
                this._staffService.getStudentCosts(id).subscribe((data: any) => {
                        this.costsList = data;
                });
            }
            else{
                this.title = "Nouvel élève";
            }
        });

        var jour = new Date().getDate().toString();
        var annee = new Date().getFullYear().toString();
        var mois = monthNames[new Date().getMonth()];
        var Date1 = jour+" "+mois+" "+annee
        this.Date.value = Date1;
    }

    OpenDialog(){
      let dialogRef =  this.dialog.open(DialogEleveComponent);
      dialogRef.disableClose = true;
        dialogRef.afterClosed().subscribe(result => {
          if (result == 'radiation'){
            this.RadiationPDF();
          }
          else if (result == 'certificatScolarite'){
            this.CertificatScolaritePDF();
          }
          else if (result == 'inscription'){
            this.InscriptionPDF();
          }
          else if (result == 'reinscription'){
            this.ReinscriptionPDF();
          }
          else if (result == 'ficheMedical'){
            this.FicheMedicalPDF();
          }
          else if (result == 'autorisationPaiement'){
            this.AutorisationPaiementPDF();
          }
          else if (result == 'facture'){
            this.OpenDialogFacture();
          }
          else if (result == 'recuPaiement'){
            this.OpenDialogRecu();
          }
        });
    }

    OpenDialogFacture():void {
      this._dialogService.openFactureDialog({
          title: "Choisir les factures à imprimer",
          id: this.studentID
          }).afterClosed().subscribe(data => {
              if (!data || !data.factureOptions) {            
                  return;
              }
              this.FacturePDF(data.factureOptions);
      });
   }

   OpenDialogRecu():void {
     this._dialogService.openRecuDialog({
         title: "Choisir les reçus à imprimer",
         id: this.studentID
         }).afterClosed().subscribe(data => {
          if (!data || !data.recuOptions) {   
                 return;
             }
             let selectedCostList = "";

             data.recuOptions.forEach(selectedCost => {
              selectedCostList+= selectedCost  + ";";
             });

             this._staffService.getCostsForStudent(selectedCostList, this._model.id)
             .subscribe((costs : any) =>{
              this.RecuPaiementPDF(costs);
             });
     });
  }

    RadiationPDF(){            
      if(this._model.status != StudentStatus.Uninscribe){
        this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: "Veuillez désinscrire l'élève avant l'impression de la lettre de radiation"});
        return;                        
      }  
      if(this._model.sex == 'masculin'){
        var determinant = "Il";
        var verbeInscrire = "inscrit";
        var verbeNaitre = "né";
      } else {
        var determinant = "Elle";
        var verbeInscrire = "inscrite";
        var verbeNaitre = "née";
      } 
      
      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();
      var birthPlace = this._model.birthPlace? " à "+this._model.birthPlace+", "+this._model.birthCountry : ""; 
	  
      var fileName = "Radiation_"+this._model.firstNames+" "+NOM1+".pdf";
	    var title = 'CERTIFICAT DE RADIATION';
	    var content = [
                {
                  text:' ',
                  lineHeight: 2,
                },
                {
                  alignment: 'justify',
                  fontSize: 12,
                  lineHeight: 2,
                  text:'Je ' + (this._systemConfiguration.proviseurSex == 'masculin'? 'soussigné' : 'soussignée') + ', ' + this._systemConfiguration.proviseurName + ', ' + (this._systemConfiguration.proviseurSex == 'masculin'? 'Proviseur' : 'Proviseure') + ' du Groupe Scolaire les Angelots, certifie que '+
                   this._model.firstNames+" "+NOM1 +', '+verbeNaitre+' le'+" "+this._model.birthDate+birthPlace+
                   ', ne fait plus partie de notre effectif.',
                },
                {
                  text:' ',
                  fontSize: 12,
                  lineHeight: 2,
                },
                {
                  alignment: 'justify',
                  fontSize: 12,
                  lineHeight: 2,
                  text: determinant+" était "+verbeInscrire+" en "+this._model.levelName+", pour l'année scolaire "+this._model.actualAcdemicYearName+".",
                },
                {
                  text:' ',
                  fontSize: 12,
										
                  lineHeight: 2,
                },
                {
                  alignment: 'justify', 
                  fontSize: 12,
										
                  lineHeight: 2,
                  text: "En foi de quoi, je lui délivre le présent certificat pour servir et valoir ce que de droit.",
                 
                },
                {
                  text:' ',
                  fontSize: 12,
                  lineHeight: 2,
                },
                {
                  text: "Bamako, le "+ this.Date.value,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurSex == "masculin"? "Le Proviseur" : "La Proviseure",
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurName,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: "Groupe Scolaire Les Angelots BP E3448 - BAMAKO / MALI",
                  alignment: 'center',
                  margin: [0, 100, 0, 0],
                  fontSize: 10,
                },
                {
                  text: "Tél. : +223.44.90.21.63 - www.groupescolairelesangelots.com -",
                  alignment: 'center',
                  fontSize: 10,
                },
                {
                  text: "Mail : info@groupescolairelesangelots.com",
                  alignment: 'center',
                  fontSize: 10,
                }
              ];		
		  printToPDF(title, content, fileName, this._image);
    }

    ReinscriptionPDF(){ 
      if(this._model.sex == 'masculin'){
        var verbeInscrire = "inscrit";
        var verbeNaitre = "né";
        var verbeRenscrire = "réinscrit";
      } else {
        var verbeInscrire = "inscrite";
        var verbeNaitre = "née";
        var verbeRenscrire = "réinscrite";
      } 
        
      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();
      var birthPlace = this._model.birthPlace? " à "+this._model.birthPlace+", "+this._model.birthCountry : ""; 

      var fileName = "Réinscription_"+this._model.firstNames+" "+NOM1+".pdf";
	    var title = 'ATTESTATION DE RÉINSCRIPTION';
	    var content = [
                {
                  text:' ',
                  lineHeight: 2,
                },
                {
																																					
                  fontSize: 12,
                  lineHeight: 2,
                  alignment: 'justify',
				 
                  text:"Je  " + (this._systemConfiguration.proviseurSex == "masculin"? "soussigné" : "soussignée") + ",  " + this._systemConfiguration.proviseurName + ",  " + (this._systemConfiguration.proviseurSex == "masculin"? "Proviseur" : "Proviseure") + "  du  Groupe  Scolaire  les  Angelots, atteste que "+ this._model.firstNames+" "+NOM1 +",  "+verbeNaitre+"  le"+"  "+this._model.birthDate+birthPlace+",  actuellement "+verbeInscrire+""+((this._model.actualClassName == "Non déterminé")?(""):(" en " + this._model.actualClassName))+"  dans  cet   établissement   pour  l'année  scolaire  "+this._model.actualAcdemicYearName+",  est "+verbeRenscrire+"  en  "+this._model.nextLevelName+"  pour  l'année  scolaire  "+this._model.nextAcademicYear+".",
							  
                },
                {
                  text:' ',
                  lineHeight: 2,
                },
                {
																														
                  fontSize: 12,
										
                  lineHeight: 2,
                  alignment: 'justify',
                  text: "En foi de quoi, je lui délivre le présent certificat pour servir et valoir ce que de droit.",
                },
                {
                  text:' ',
                  fontSize: 12,
                  lineHeight: 2,
                },
                {
                  text: "Bamako, le "+ this.Date.value,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurSex == "masculin"? "Le Proviseur" : "La Proviseure",
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurName,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: "Groupe Scolaire Les Angelots BP E3448 - BAMAKO / MALI",
                  alignment: 'center',
                  margin: [0, 150, 0, 0],
                  fontSize: 10,
                },
                {
                  text: "Tél. : +223.44.90.21.63 - www.groupescolairelesangelots.com -",
                  alignment: 'center',
                  fontSize: 10,
                },
                {
                  text: "Mail : info@groupescolairelesangelots.com",
                  alignment: 'center',
                  fontSize: 10,
                }
              ];
		  printToPDF(title, content, fileName, this._image);
    }

    InscriptionPDF(){ 
      if(this._model.sex == 'masculin'){
        var verbeInscrire = "inscrit";
        var verbeNaitre = "né";
      } else {
        var verbeInscrire = "inscrite";
        var verbeNaitre = "née";
      } 
        
      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();
      var birthPlace = this._model.birthPlace? " à "+this._model.birthPlace+", "+this._model.birthCountry : ""; 
	  
      if(this._model.nextLevelName && this._model.nextAcademicYear){
        var ending = ",  est "+verbeInscrire+"  en  "+this._model.nextLevelName+"  pour  l'année  scolaire  "+this._model.nextAcademicYear+".";
      } else {
        var ending = ",  est "+verbeInscrire+"  en  "+this._model.levelName+"  pour  l'année  scolaire  "+this._model.actualAcdemicYearName+".";
      } 
	  
      var fileName = "Inscription_"+this._model.firstNames+" "+NOM1+".pdf";
	    var title = 'ATTESTATION D\'INSCRIPTION';
	    var content = [
                {
                  text:' ',
                  lineHeight: 2,
                },
                {
                  fontSize: 12,
                  lineHeight: 2,
                  alignment: 'justify',
				 
                  text:"Je  " + (this._systemConfiguration.proviseurSex == "masculin"? "soussigné" : "soussignée") + ",  " + this._systemConfiguration.proviseurName + ",  " + (this._systemConfiguration.proviseurSex == "masculin"? "Proviseur" : "Proviseure") + "  du  Groupe  Scolaire  les  Angelots, atteste que " + this._model.firstNames + " " + NOM1 + ",  "+verbeNaitre+"  le  " + this._model.birthDate+birthPlace + ending,
                },
                {
                  text:' ',
                  lineHeight: 2,
                },
                {
																														
                  fontSize: 12,
										
                  lineHeight: 2,
                  alignment: 'justify',
                  text: "En foi de quoi, je lui délivre le présent certificat pour servir et valoir ce que de droit.",
                },
                {
                  text:' ',
                  fontSize: 12,
                  lineHeight: 2,
                },
                {
                  text: "Bamako, le "+ this.Date.value,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurSex == "masculin"? "Le Proviseur" : "La Proviseure",
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurName,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: "Groupe Scolaire Les Angelots BP E3448 - BAMAKO / MALI",
                  alignment: 'center',
                  margin: [0, 150, 0, 0],
                  fontSize: 10,
                },
                {
                  text: "Tél. : +223.44.90.21.63 - www.groupescolairelesangelots.com -",
                  alignment: 'center',
                  fontSize: 10,
                },
                {
                  text: "Mail : info@groupescolairelesangelots.com",
                  alignment: 'center',
                  fontSize: 10,
                }
              ];
		  printToPDF(title, content, fileName, this._image);
    }
     
    CertificatScolaritePDF(){ 
      if(this._model.sex == 'masculin'){
        var verbeInscrire = "inscrit";
        var verbeNaitre = "né";
      } else {
        var verbeInscrire = "inscrite";
        var verbeNaitre = "née";
      } 
        
      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();
      var birthPlace = this._model.birthPlace? " à "+this._model.birthPlace+", "+this._model.birthCountry : ""; 

      var fileName = "Certificat_"+this._model.firstNames+" "+NOM1+".pdf";
	    var title = 'CERTIFICAT DE SCOLARITÉ';
	    var content = [
                {
                  text:' ',
                  lineHeight: 2,
                },
                {
																																					
                  fontSize: 12,
                  lineHeight: 2,
                  alignment: 'justify',
                  text:"Je  " + (this._systemConfiguration.proviseurSex == "masculin"? "soussigné" : "soussignée") + ", " + this._systemConfiguration.proviseurName + ",  " + (this._systemConfiguration.proviseurSex == "masculin"? "Proviseur" : "Proviseure") + "  du  Groupe  Scolaire  les  Angelots, certifie que "+ this._model.firstNames+" "+NOM1 +",  "+verbeNaitre+"  le"+"  "+this._model.birthDate+birthPlace+" est "+verbeInscrire+"  "+((this._model.actualClassName == "Non déterminé")?(""):(" en classe  de  " + this._model.actualClassName))+"  dans  cet   établissement   pour  l'année  scolaire  "+this._model.actualAcdemicYearName+".",
                },
                {
                  text:"",
				  
				 
																																																																																																																								
                  lineHeight: 2,
                  fontSize: 12
                },
                {
                  text:' ',
                  lineHeight: 2,
                },
                {
																														
                  fontSize: 12,
										
                  lineHeight: 2,
                  alignment: 'justify',
                  text: "En foi de quoi, je lui délivre le présent certificat pour servir et valoir ce que de droit.",
                },
                {
                  text:' ',
                  fontSize: 12,
                  lineHeight: 2,
                },
                {
                  text: "Bamako, le "+ this.Date.value,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurSex == "masculin"? "Le Proviseur" : "La Proviseure",
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: this._systemConfiguration.proviseurName,
                  margin: [320, 0, 0, 0],
                  lineHeight: 4,
                  fontSize: 12,
                },
                {
                  text: "Groupe Scolaire Les Angelots BP E3448 - BAMAKO / MALI",
                  alignment: 'center',
                  margin: [0, 150, 0, 0],
                  fontSize: 10,
                },
                {
                  text: "Tél. : +223.44.90.21.63 - www.groupescolairelesangelots.com -",
                  alignment: 'center',
                  fontSize: 10,
                },
                {
                  text: "Mail : info@groupescolairelesangelots.com",
                  alignment: 'center',
                  fontSize: 10,
                }
              ];		
		  printToPDF(title, content, fileName, this._image);
    }
     
    FicheMedicalPDF(){ 
      var pere, mere, weight, height;
      this.parentsList.forEach(parent => {
        if(parent.type == 'pere'){
          pere = parent;
        }
        else if(parent.type == 'mere'){
          mere = parent;
        }
      });

      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();

      var fileName = "Fiche Médicale_"+this._model.firstNames+" "+NOM1+".pdf";
      var title = 'FICHE DE RENSEIGNEMENTS MÉDICALE ' + this._model.actualAcdemicYearName;
      var birthPlace = this._model.birthPlace? this._model.birthPlace+", "+this._model.birthCountry : ""; 

      weight = '......';
      height = '......';

      if(this.healthRecord.weight){
        weight = this.healthRecord.weight.replace('.',',');
      }
      if(this.healthRecord.height){
        height = this.healthRecord.height.replace('.',',');
      }

      var fatherFullName = pere&&pere.fullName? pere.fullName : '';
      var fatherOccupation = pere&&pere.occupation? pere.occupation : '';
      var motherFullName = mere&&mere.fullName? mere.fullName : '';
      var motherOccupation = mere&&mere.occupation? mere.occupation : '';
      var homeAddress = pere&&pere.address? pere.address : (mere&&mere.address? mere.address : '');
      var fatherMobilePhone = pere&&pere.mobilePhone? pere.mobilePhone : '';
      var homePhone = pere&&pere.homePhone? pere.homePhone : (mere&&mere.homePhone? mere.homePhone : '');
      var motherMobilePhone = mere&&mere.mobilePhone? mere.mobilePhone : '';
      var contactName = this._model.contactName?this._model.contactName : '..........................................................................................................................................';
      var contactTel = this._model.contactTel?this._model.contactTel : '..........................................................................................................................................';
      var familyMedicalIssues = this.healthRecord.familyMedicalIssues? ('<p>'+this.healthRecord.familyMedicalIssues+'</p>') : 
      ('<ul><li>Diabète</li></ul>'+ '<ul><li>Hypertension</li></ul>'+'<ul><li>Problèmes cardiaques</li></ul>'+
      '<br>'+
      '<p>'+
      'Autres ? Lesquelles ?..............................................................................................................................................'+
      '</p>');
      var chilhoodDifficulties = this.healthRecord.chilhoodDifficulties?this.healthRecord.chilhoodDifficulties : '......................................................................................................................................................................................................................................................................................................................................';
      var malariaCrisis = this.healthRecord.malariaCrisis?this.healthRecord.malariaCrisis : '.............................................................................................................................................';
      var actualParticuliarDifficulties = this.healthRecord.actualParticuliarDifficulties?this.healthRecord.actualParticuliarDifficulties : '......................................................................................................................................................................................................................................................................................................................................';
      var actualMedicalTreatment = this.healthRecord.actualMedicalTreatment?this.healthRecord.actualMedicalTreatment : '...................................................................................................................................................................';
      var traditionnalMedicalTreatment = this.healthRecord.traditionnalMedicalTreatment?this.healthRecord.traditionnalMedicalTreatment : '...................................................................................................................................................................';
      var surgicalProcedures = this.healthRecord.surgicalProcedures?this.healthRecord.surgicalProcedures : '......................................................................................................................................................................................................................................................................................................................................';
      var previousIllnesses = this.healthRecord.previousIllnesses?('<p>'+'Maladies précédentes : '+'</p>'+'<p>'+this.healthRecord.previousIllnesses+'</p>') :
      ('<p>'+'A-t-il eu les maladies  suivantes ? Si oui, merci de préciser l\'année.'+'</p>'+ 
      '<ul><li>Varicelle ......................................</li></ul>'+
      '<ul><li>Rubéole .......................................</li></ul>'+
      '<ul><li>Oreillons ......................................</li></ul>'+ 
      '<ul><li>Méningite ....................................</li></ul>');
      var drugAllergies = this.healthRecord.drugAllergies?this.healthRecord.drugAllergies : '.................................................................................................';
      var foodAllergies = this.healthRecord.foodAllergies?this.healthRecord.foodAllergies : '........................................................................................................................................';
      var otherAllergies = this.healthRecord.otherAllergies?this.healthRecord.otherAllergies : '................................................................................................';
      var givenVaccinations = this.healthRecord.givenVaccinations?this.healthRecord.givenVaccinations : '......................................................................................................................................................................................................................................................................................................................................';
      var doctorName = this.healthRecord.doctorName?this.healthRecord.doctorName : '...................................................................................................................................................................';
      var doctorAddress = this.healthRecord.doctorAddress?this.healthRecord.doctorAddress : '.................................................................................................................................................';
      var doctorPhone = this.healthRecord.doctorPhone?this.formatPhone(this.healthRecord.doctorPhone) : '.................................................................................................................................................';
      var wantedHealthcareFacility = this.healthRecord.wantedHealthcareFacility?this.healthRecord.wantedHealthcareFacility : '.................................................................................................................................................';
            
      if(homeAddress == 'À déterminer'){
        homeAddress = '';
      }
      
      if(fatherMobilePhone == '0'){
        fatherMobilePhone = '';
      }
      
      if(homePhone == '0'){
        homePhone = '';
      }
      
      if(motherMobilePhone == '0'){
        motherMobilePhone = '';
      }
      
      if(contactTel == '0'){
        contactTel = '';
      }

      var content = htmlToPdfmake(
        '<br>'+
        '<table data-pdfmake="{&quot;widths&quot;:[&quot;55%&quot;,&quot;45%&quot;],&quot;heights&quot;:40}">'+
        '<tr>'+
        '<td>Nom de l\'élève : '+NOM1+'</td>'+
        '<td>Date de naissance : '+this._model.birthDate+ '</td>'+
        '</tr>'+
              
        '<tr>'+
        '<td>Prénom : '+ this._model.firstNames+'</td>'+
        '<td>Lieu de naissance : '+birthPlace+ '</td>'+
        '</tr>'+
              
        '<tr>'+
        '<td>Sexe : '+ this._model.sex+ '</td>'+
        '<td>Nationalité : '+ this._model.nationality+ '</td>'+
        '</tr>'+
              
        '<tr>'+
        '<td>Nom et prénom du père : ' + fatherFullName +'</td>'+
        '<td>Profession : ' + fatherOccupation +'</td>'+
        '</tr>'+
              
        '<tr>'+
        '<td>Nom et prénom de la mère : ' + motherFullName +'</td>'+
        '<td>Profession : ' + motherOccupation +'</td>'+
        '</tr>'+
              
        '<tr>'+
        '<td style="height:40;">Adresse précise du domicile : ' + homeAddress +'</td>'+
        '<td style="height:40;">Tél portable du père : '+ this.formatPhone(fatherMobilePhone)+'</td>'+
        '</tr>'+
              
        '<tr>'+
        '<td>Tél fixe domicile : '+this.formatPhone(homePhone)+'</td>'+
        '<td>Tél portable de la mère : '+this.formatPhone(motherMobilePhone)+'</td>'+
        '</tr>'+
        '</table>'+

        '<br>'+
        '<p>'+
        'En cas d\'urgence, personne à contacter autre que le responsable légal (préciser le(s) nom(s) et le(s) numéro(s) de téléphone de cette (ces) personne(s)).'+
        '</p>'+
        '<ul><li>'+contactName+
        '</li><li>'+this.formatPhone(contactTel)+'</li></ul>'+
        '</p>'+
        '<br>'+
        '<table data-pdfmake="{&quot;widths&quot;:[&quot;100%&quot;]}">'+
        '<tr>'+
        '<td style="font-weight:bold;text-align: center;">Antécédents médicaux</td>'+
        '</tr>'+
        '</table>'+
        '<br>'+
        '<p>'+
        'Information  Poids : '+weight+', Taille : '+height+
        '</p>'+
        '<br>'+
        '<p>'+
        'Y-a-t-il des problèmes médicaux dans la famille ?'+
        '</p>'+ 
        familyMedicalIssues+
        '<p>'+
        'L\'élève a-t-il rencontré des difficultés dans la première enfance (marche, langage, traumatisme, accident) ?'+
        '</p>'+
        '<p>'+
        chilhoodDifficulties+
       '</p>'+
        '<br>'+
        '<p>'+
        'A-t-il souvent des crises de paludisme ? '+malariaCrisis+
        '</p>'+
        '<br>'+
        '<p>'+
        'A-t-il des difficultés particulières actuellement (maladie chronique, trouble psychologique) ?'+
        '</p>'+
        '<p>'+
        actualParticuliarDifficulties+
       '</p>'+
        '<br>'+
        '<p>'+
        'Prend-t-il régulièrement un traitement médical ? Si oui, joindre une copie des ordonnances.</p>'+
        '</p>'+ 
        '<p>'+
        actualMedicalTreatment+
       '</p>'+
        '<br>'+
        '<p>'+
        'Avez-vous recours à la médecine traditionnelle ? Pour quelle pathologie ?'+
        '</p>'+
        '<p>'+
        traditionnalMedicalTreatment+
        '</p>'+
        '<br>'+
        '<p>'+
        'L\'élève a-t-il déjà subi une ou plusieurs interventions chirurgicales et en quelle année ?'+
        '</p>'+
        '<p>'+
        surgicalProcedures+
        '</p>'+
        previousIllnesses+
        '<br>'+
        '<p>'+
        'Est-il allergique à :'+
        '</p>'+ 
        '<ul><li>Certains médicaments, lequelles ?'+drugAllergies+'</li></ul>'+ 
        '<ul><li>Certains aliments, lequelles ?'+foodAllergies+'</li></ul>'+
        '<ul><li>Autres (insectes, poussières etc.)?'+otherAllergies+'</li></ul>'+
        '<br>'+
        '<p>'+
        'La vaccination contre la rubéole, les oreillons, la rubéole, les hépatites A et B, les infections papillomavirus humains n\'est pas obligatoire, mais recommandée. Si ces vaccins ont été faits, merci de le préciser : N.B. <strong>N\'oubliez pas de nous remettre une copie du carnet de vaccination.</strong> '+
        '</p>'+
        '<p>'+
        givenVaccinations+
       '</p>'+
       '<p>'+
       'Nom et prénom du médecin traitant (généraliste ou pédiatre) que l\'élève consulte habituellement :'+
       '</p>'+ 
       '<p>'+
       doctorName+
      '</p>'+
        '<br>'+
        '<p>'+
        'Adresse professionnelle de ce médecin :'+doctorAddress+
        '</p>'+
        '<br>'+
        '<p>'+
        'Téléphone professionnel/personnel de ce médecin :'+doctorPhone+
        '</p>'+
        '<br>'+
        '<p>'+
        'Établissement de soins souhaité :'+wantedHealthcareFacility+                
        '</p>'+
        '<br>'+
        '<p>'+
        'Fait à Bamako, le ............   20....                                  Signature des parents ou du responsable légal'+
        '</p>');
		  printToPDF(title, content, fileName, this._image);
    }

    private isMaternelle(){
      return this._model.nextLevelName == "PS"
      || this._model.nextLevelName == "MS" || this._model.nextLevelName == "GS";
    }

    private isElementaire(){
      return this._model.nextLevelName == "CP"
      || this._model.nextLevelName == "CE1" || this._model.nextLevelName == "CE2"
      || this._model.nextLevelName == "CM1" || this._model.nextLevelName == "CM2";
    }

    private isCollege(){
      return this._model.nextLevelName == "6e" || this._model.nextLevelName == "5e"
      || this._model.nextLevelName == "4e" || this._model.nextLevelName == "3e";
    }

    private isLycee(){
      return this._model.nextLevelName == "2nde" || this._model.nextLevelName == "1ere"
      || this._model.nextLevelName == "Terminale";
    }
    
    AutorisationPaiementPDF(){ 
      var costsTable = "";
      let total : number = 0;

      this.costsList.forEach(cost => {
        if(this._model.nextAcademicYear == cost.academicYearName){
          if(cost.type == 'inscription' || cost.type == 'reinscription' || cost.type == 'assurance' || cost.type == 'cotisation' || 
          (cost.type == 'manuel' && (this.isElementaire() || this.isCollege() || this.isLycee())) || (cost.type == 'fourniture' && (this.isElementaire() || this.isMaternelle()))){
            costsTable += '<tr>'+
            '<td>'+ cost.fullName +' : </td>'+
            '<td>'+ cost.parentAmount.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+ '</td>'+
            '</tr>';
            total += +cost.parentAmount;
          }
        }
      });
      costsTable += '<tr>'+
      '<td>Total : '+'</td>'+
      '<td>'+ total.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') +' FCFA'+ '</td>'+
      '</tr>';

      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();

      var fileName = "Autorisation de paiement_"+this._model.firstNames+" "+NOM1+".pdf";
      var title = 'GROUPE SCOLAIRE LES ANGELOTS';

      var displayStatus = GetDisplayNameOfStudentStatus(this._model.status);

      if(this._model.status == 'aInscrire'){
        displayStatus = "Nouveau";
      }
      else if(this._model.status == 'aReinscrire'){
        displayStatus = "Ancien";
      }

      var ddMMyyyy = this.datePipe.transform(new Date(),"dd-MM-yyyy");
      var content = htmlToPdfmake(
        '<br>'+
        '<div style="font-weight:bold;text-align: center;background-color: cyan;width:100%;">'+ '                                                            AUTORISATION DE PAIEMENT                                                            '+
        '</div>'+
        '<br>'+
        '<div style="font-weight:bold;text-align: center;">'+ 'Frais d\'inscription '+this._model.nextAcademicYear+
        '</div>'+
        '<br>'+
        '<table data-pdfmake="{&quot;widths&quot;:[&quot;45%&quot;,&quot;55%&quot;],&quot;heights&quot;:25}">'+
        '<tr>'+
        '<td>Année Scolaire : '+'</td>'+
        '<td>' + this._model.nextAcademicYear + '</td>'+
        '</tr>'+
              
        '<tr>'+
        '<td>Matricule : '+'</td>'+
        '<td>'+this._model.matricule +'</td>'+
        '</tr>'+

        '<tr>'+
        '<td>Prénoms - Nom : '+'</td>'+
        '<td>'+this._model.firstNames +' '+ this._model.name.toUpperCase()+'</td>'+
        '</tr>'+

        '<tr>'+
        '<td>Date de naissance :'+'</td>'+
        '<td>'+ this._model.birthDate+ '</td>'+
        '</tr>'+

        '<tr>'+
        '<td>Classe : '+'</td>'+
        '<td>'+(this._model.status == 'aReinscrire'? this._model.nextLevelName : this._model.levelName)+ '</td>'+
        '</tr>'+

        '<tr>'+
        '<td>Statut : '+'</td>'+
        '<td>'+ this._model.displayStatus+ '</td>'+
        '</tr>'+
        costsTable+
        '</table>'+
        '<br>'+
        '<p>'+'Bamako, le '+ddMMyyyy+
        '</p>'+
        '<p>'+
        'Durée de validité'+ '                                                                                       '+'SIGNATURE'+
        '</p>'+
        '<p>'+
        '3 jours ouvrables'+'													  '+ this._systemConfiguration.paymentAuth+
        '</p>');
		  printToPDF(title, content, fileName, this._image);
    }
    
    FacturePDF(selectedCosts){ 
      var costsTable = "";
      let amountTotal : number = 0;
      let discountTotal : number = 0;
      let parentTotal : number = 0;

      selectedCosts.forEach(costId => {
        this.costsList.forEach(cost => {
          if(cost.id == costId){
            let discount = cost.amount - +cost.parentAmount;
            
            costsTable += '<tr>'+
            '<td style="text-align: center;font-size:10px;">'+cost.sectionName+'</td>'+
            '<td style="text-align: center;font-size:10px;">'+cost.academicYearName+'</td>'+
            '<td style="text-align: center;font-size:10px;">'+cost.name+'</td>'+
            '<td style="text-align: center;font-size:10px;">'+cost.amount.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
            '<td style="text-align: center;font-size:10px;">'+discount.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
            '<td style="text-align: center;font-size:10px;">'+cost.parentAmount.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
            '</tr>';
            amountTotal += +cost.amount;
            discountTotal += discount;
            parentTotal += +cost.parentAmount;
          }
        });
      });

      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();

      var fileName = "Facture_"+this._model.firstNames+" "+NOM1+".pdf";
      var title = 'GROUPE SCOLAIRE LES ANGELOTS';

      var ddMMyyyy = this.datePipe.transform(new Date(),"dd-MM-yyyy");
      var content = htmlToPdfmake(
        '<br>'+
        '<div style="font-weight:bold;text-align: center;">Facture'+
        '</div>'+
        '<br>'+
        '<div style="font-weight:bold;text-align: center;">'+this._model.name.toUpperCase()+" "+this._model.firstNames+
        '</div>'+
        '<table data-pdfmake="{&quot;widths&quot;:[&quot;50%&quot;,&quot;50%&quot;],&quot;heights&quot;:15}">'+
        '<tr>'+
        '<td style="text-align: center;font-size:10px;">Section : '+this._model.sectionName+'</td>'+
        '<td style="text-align: center;font-size:10px;">'+ddMMyyyy+'</td>'+
        '</tr>'+
		    '<tr>'+
        '<td style="text-align: center;font-size:10px;">Niveau : '+this._model.levelName+'</td>'+
        '<td style="text-align: center;font-size:10px;">No. de compte BSIC Mali'+'</td>'+
        '</tr>'+
		    '<tr>'+
        '<td style="text-align: center;font-size:10px;">Classe : '+this._model.actualClassName+'</td>'+
        '<td style="text-align: center;font-size:10px;">43 500 200 212'+'</td>'+
        '</tr>'+
        '</table>'+ 
        '<br>'+
        '<div style="font-weight:bold;">Doit :'+
        '</div>'+
        '<br>'+
        '<table data-pdfmake="{&quot;widths&quot;:[&quot;15%&quot;,&quot;15%&quot;,&quot;25%&quot;,&quot;15%&quot;,&quot;15%&quot;,&quot;15%&quot;],&quot;heights&quot;:25}">'+
        '<tr>'+
        '<td style="font-weight:bold;text-align: center;">Programme'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Année frais'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Intitulé frais'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Montant à payer'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Quotient accordé ('+this._model.grantDiscount+'%)'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Reliquat à payer'+'</td>'+
        '</tr>'+
        costsTable +
        '</table>'+
        '<table data-pdfmake="{&quot;widths&quot;:[&quot;55%&quot;,&quot;15%&quot;,&quot;15%&quot;,&quot;15%&quot;],&quot;heights&quot;:25}">'+
        '<tr>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">TOTAUX'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+amountTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+discountTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+parentTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '</tr>'+
        '</table>'+ 
        '<br>'+
        '<div style="font-weight:bold;text-align: center;">Arrêtée la présente facture à la somme de'+
        '</div>'+
        '<div style="font-size:14px;font-weight:bold;text-align: center;">'+this.capital_letter(writtenNumber(parentTotal, {lang: 'fr'}))+' Francs CFA'+
        '</div>'+
        '<br>'+
        '<br>'+
        '<div style="font-weight:bold;">'+
        'Pour Acquit :'+ '                                                                                            '+'Service Comptable'+
        '</div>');
		  printToPDF(title, content, fileName, this._image);
    }

    capital_letter(str) 
    {
        str = str.split(" ");

        for (var i = 0, x = str.length; i < x; i++) {
            str[i] = str[i][0].toUpperCase() + str[i].substr(1);
        }

        return str.join(" ");
    }
    
    RecuPaiementPDF(selectedCosts){
      var receiptNumber = "";
      var costsTable = "";
      let amountTotal : number = 0;
      let parentTotal : number = 0;
      let lastPaymentTotal : number = 0;
      let payeTotal : number = 0;
      let reliquatTotal : number = 0;
      
      selectedCosts.forEach(cost => {
        let paye = (+cost.parentAmount - +cost.debit);
        if(paye == 0){
          this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: "Aucun paiement n'a été reçu pour le frais " + cost.name});
          return;                        
        }
  
        receiptNumber = cost.receiptNumber;
        
        costsTable += '<tr>'+
        '<td style="text-align: center;font-size:10px;">'+cost.name+'</td>'+
        '<td style="text-align: center;font-size:10px;">'+cost.amount.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="text-align: center;font-size:10px;">'+cost.parentAmount.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="text-align: center;font-size:10px;">'+cost.lastPayment.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="text-align: center;font-size:10px;">'+paye.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="text-align: center;font-size:10px;">'+cost.debit.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '</tr>';
        amountTotal += +cost.amount;
        parentTotal += +cost.parentAmount;
        lastPaymentTotal += +cost.lastPayment;
        payeTotal += paye;
        reliquatTotal += +cost.debit;
      });
	  
      var NOM = this._model.name;
      var NOM1 = NOM.toUpperCase();

      var fileName = "Reçu de paiement_"+this._model.firstNames+" "+NOM1+".pdf";
      var title = 'GROUPE SCOLAIRE LES ANGELOTS';

      var ddMMyyyy = this.datePipe.transform(new Date(),"dd-MM-yyyy");

      var content = htmlToPdfmake(
        '<div style="font-weight:bold;text-align: center;background-color: cyan;width:100%;">Reçu No : '+receiptNumber+
        '</div>'+
        '<br>'+
        '<table data-pdfmake="{&quot;widths&quot;:[&quot;25%&quot;,&quot;15%&quot;,&quot;15%&quot;,&quot;15%&quot;,&quot;15%&quot;,&quot;15%&quot;],&quot;heights&quot;:25}">'+
        '<tr>'+
        '<td style="font-weight:bold;text-align: center;">Intitulé frais'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Montant à payer'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Montant réduction'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Dernier paiement'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Total payé'+'</td>'+
        '<td style="font-weight:bold;text-align: center;">Reliquat à payer'+'</td>'+
        '</tr>'+
        costsTable +
        '<tr>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">TOTAUX'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+amountTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+parentTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+lastPaymentTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+payeTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '<td style="font-weight:bold;text-align: center;font-size:10px;">'+reliquatTotal.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1 ') + ' FCFA'+'</td>'+
        '</tr>'+
        '</table>'+
        '<br>'+
        '<br>'+
        '<p>'+
        'SIGNATURE'+
        '</p>');

        content.unshift(
          { text: ' '},
          {
            table: {
            widths:['*'],
            body: [[{ text: "Date : " + ddMMyyyy, style: 'filledRow' }]]
            }
          },
          { text: ' '},
          {
            table: {
            widths:['*'],
            body: [[{ text: "Élève : " + this._model.firstNames+" "+NOM1, style: 'filledRow' }]]
            }
          },
          { text: ' '},
          {
            table: {
            widths:['*'],
            body: [[{ text: "Matriclue : " + this._model.matricule, style: 'filledRow' }]]
            }
          },
          { text: ' '},
          {
            table: {
            widths:['*'],
            body: [[{ text: "Section : " + this._model.sectionName, style: 'filledRow' }]]
            }
          },
          { text: ' '},
          {
            table: {
            widths:['*'],
            body: [[{ text: "Classe : " + this._model.actualClassName, style: 'filledRow' }]]
            }
          },
          { text: ' '});

		  printToPDF(title, content, fileName, this._image);
    }

    public onSubmit():void {
        this.saveStudent();
    }

    public saveStudent():void {
      if (this.form.valid) {
          let matricule : string = this.form.controls['matricule'].value,
              name : string = this.form.controls['name'].value,
              firstNames : string = this.form.controls['firstNames'].value,
              sex : string = this.form.controls['sex'].value,
              birthDate : string = moment(this.form.controls['birthDate'].value).format('DD/MM/YYYY'),
              birthCountry : string = this.form.controls['birthCountry'].value,
              birthPlace : string = this.form.controls['birthPlace'].value,
              nationality : string = this.form.controls['nationality'].value,
              levelId : string = this.form.controls['levelId'].value,
              contactName : string = this.form.controls['contactName'].value,
              contactTel : number = this.form.controls['contactTel'].value,
              secondNationality : string = this.form.controls['secondNationality'].value,
              grantDiscount : number = this.form.controls['grantDiscount'].value,
              levelRestart: number = this.form.controls['levelRestart'].value? 1 : 0;
          
          if (this.isCreation) {
              this._staffService.addStudent(name, firstNames, sex, birthDate, birthCountry, birthPlace, nationality, levelId, contactName, contactTel, secondNationality, grantDiscount, false)
                  .subscribe((data : any) => {
                    if(data['message']){
                      this._handleSimilarity(data['similarities']);
                    }
                    else if(data['id']){
                      this._onAfterAdd(data);
                    }
                  });
          } else {
              this._staffService.updateStudent(this._model.id, matricule, name, firstNames, sex, birthDate, birthCountry, birthPlace, nationality, levelId, this._model.status, contactName, contactTel, secondNationality, grantDiscount, levelRestart)
                  .subscribe((student : any) => {
                    this._onAfterUpdate(student);
                    this._updateHealthRecord();
                  });
          }
      }
    }

    private _handleSimilarity(list: any) {
      this._dialogService.openSimilarityDialog({
          title: "Attention", 
          message: "Les élèves suivants présentent des similitudes avec le nouveau :",
          confirmBtnText: "Forcer l'ajout",
          list: Object.keys(list).map(key => list[key]) 
      })
      .afterClosed().subscribe(confirmed => {
          if (confirmed) {
            let name : string = this.form.controls['name'].value,
                firstNames : string = this.form.controls['firstNames'].value,
                sex : string = this.form.controls['sex'].value,
                birthDate : string = moment(this.form.controls['birthDate'].value).format('DD/MM/YYYY'),
                birthCountry : string = this.form.controls['birthCountry'].value,
                birthPlace : string = this.form.controls['birthPlace'].value,
                nationality : string = this.form.controls['nationality'].value,
                levelId : string = this.form.controls['levelId'].value,
                contactName : string = this.form.controls['contactName'].value,
                contactTel : number = this.form.controls['contactTel'].value,
                secondNationality : string = this.form.controls['secondNationality'].value,
                grantDiscount : number = this.form.controls['grantDiscount'].value;

            this._staffService.addStudent(name, firstNames, sex, birthDate, birthCountry, birthPlace, nationality, levelId, contactName, contactTel, secondNationality, grantDiscount, true)
                .subscribe((data : any) => {
                  if(data['id']){
                    this._onAfterAdd(data);
                  }
                });
          }
      });
    }

    private _updateHealthRecord() {
      let weight: number = this.form.controls['weight'].value,
          height: number = this.form.controls['height'].value,
          familyMedicalIssues: string = this.form.controls['familyMedicalIssues'].value,
          chilhoodDifficulties: string = this.form.controls['chilhoodDifficulties'].value,
          malariaCrisis: string = this.form.controls['malariaCrisis'].value,
          actualParticuliarDifficulties: string = this.form.controls['actualParticuliarDifficulties'].value,
          actualMedicalTreatment: string = this.form.controls['actualMedicalTreatment'].value,
          traditionnalMedicalTreatment: string = this.form.controls['traditionnalMedicalTreatment'].value,
          surgicalProcedures: string = this.form.controls['surgicalProcedures'].value,
          previousIllnesses: string = this.form.controls['previousIllnesses'].value,
          drugAllergies: string = this.form.controls['drugAllergies'].value,
          foodAllergies: string = this.form.controls['foodAllergies'].value,
          otherAllergies: string = this.form.controls['otherAllergies'].value,
          givenVaccinations: string = this.form.controls['givenVaccinations'].value,
          doctorName: string = this.form.controls['doctorName'].value,
          doctorAddress: string = this.form.controls['doctorAddress'].value,
          doctorPhone: number = this.form.controls['doctorPhone'].value,
          wantedHealthcareFacility: string = this.form.controls['wantedHealthcareFacility'].value;
      this._staffService.updateHealthRecord(this.healthRecord.id, this.healthRecord.studentId, weight, height, 
        familyMedicalIssues, chilhoodDifficulties, malariaCrisis, 
        actualParticuliarDifficulties, actualMedicalTreatment, 
        traditionnalMedicalTreatment, surgicalProcedures, 
        previousIllnesses, drugAllergies, foodAllergies, 
        otherAllergies, givenVaccinations, doctorName, 
        doctorAddress, doctorPhone, wantedHealthcareFacility)
          .subscribe((data : any) => {
          });
    }

    private _onAfterAdd(data: any) {
      if (data && data['message']) {
          this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
      } else {
          this._model = data;
          this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Nouvel élève enregistré avec le marticule ' + this._model.matricule});
          this._router.navigate([UiPath.staff.inscription.process]);
      }
    }

    private _onAfterUpdate(data: any) {
      if (data && data['message']) {
          this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
      } else {
          this._model = data;
          this.canInscribe = false;
          this.canDisable = false;
          this.hasPhoto = false;
          if (this._model.status == StudentStatus.ToInscribe || this._model.status == StudentStatus.ToReInscribe) {
              this.canInscribe = true;
          }
          if (this._model.status != StudentStatus.Uninscribe) {
              this.canDisable = true;
          }
          if(this._model.photoPath){
            this.hasPhoto = true;
          }
          this.studentStatus = GetDisplayNameOfStudentStatus(this._model.status);
          if(this._model.grantDiscount){
            this.studentStatus += ", Boursier";
          }
          else{
            this.studentStatus += ", Non boursier";
          }
          if(this._model.nationalStatus){
            this.studentStatus += ", " + this._model.nationalStatus;
          }
          if(this._model.UEmember){
            this.studentStatus += ", Ressortissant UE";
          }
          this._cd.markForCheck();
          this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: 'Modifications enregistrées avec succès'});
      }
    }

    public ajouterParent() : void{
        this._staffService.getParentsForStudent(this._model.id)
            .subscribe((list : any) => {
                this._dialogService.openParentRelationDialog({
                    parents : list,
                    title: "Ajout de parent existant", 
                    studentId: this._model.id, 
                    parentId: null
                    }).afterClosed().subscribe(data => {
                        if (!data) {
                            return;
                        }

                        this.parentsList.push({
                                "parentId"   : data.parentId,
                                "studentId"  : this._model.id,
                                "type"       : data.type,
                                "name"       : data.name,
                                "firstNames" : data.firstNames,
                                "occupation" : data.occupation
                            });

                        let relationList = "";
                        this.parentsList.forEach((parent, index) => {
                            relationList += parent.parentId + ":" + parent.type + ";";
                        });
    
                        this._staffService.updateRelationForStudent(this._model.id, relationList)
                            .subscribe((data : any) => {
                                if (data && data['message']) {
                                    this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                                } else {
                                    this._staffService.getRelationForStudent(this._model.id)
                                        .subscribe((list : any) => {
                                            this.parentsList = list;
                                            this._cd.markForCheck();
                                        });
                                }
                            });
                    });
            });
    }

    public ajouterNouveauParent() : void{      
      this._dialogService.openNewParentRelationDialog({
        title: "Ajout de nouveau parent", 
        studentId: this._model.id
        }).afterClosed().subscribe(data => {
            if (!data) {
                return;
            }

            this._staffService.addNewParentRelation(data.name, data.firstNames, data.nationality, 
              data.occupation, data.address, data.mobilePhone, data.homePhone, data.email, this._model.id, data.type)
                .subscribe((data : any) => {
                    if (data && data['message']) {
                        this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                    } else {
                        this._staffService.getRelationForStudent(this._model.id)
                            .subscribe((list : any) => {
                                this.parentsList = list;
                                this._cd.markForCheck();
                            });
                    }
                });
        });
  }

    public ajouterScolarite() : void{
      this._dialogService.openScolarityDialog({}).afterClosed().subscribe(data => {
              if (!data) {
                  return;
              }
              this._staffService.addScolarHistory(
                this._model.id, 
                data.schoolName, 
                data.startYear, 
                data.endYear, 
                data.section, 
                data.level
                ).subscribe((history : any) => {
                  this.scolarHistory = history;
                  this._cd.markForCheck();
              });
          });
    }

    public disable() : void{
      this._dialogService.openConfirmDialog({
          title: "Confirmation", 
          message: "Veuillez confirmer la désactivation de l'élève"
      })
      .afterClosed().subscribe(confirmed => {
          if (confirmed) {
            this._staffService.disableStudent(this._model.id)
                .subscribe(data => {
                  this._onAfterUpdate(data)
                });
          }
      });
    }

    public readyForInscription() : void{
      this._dialogService.openConfirmDialog({
          title: "Confirmation", 
          message: "Veuillez confirmer le changement de statut de l'élève"
      })
      .afterClosed().subscribe(confirmed => {
          if (confirmed) {
            this._staffService.readyForInscriptionStudent(this._model.id)
                .subscribe(data => {
                  this._onAfterUpdate(data)
                });
          }
      });
    }

    openStudent(selectedRow) {
        this._router.navigate([`${UiPath.staff.students.view}/${selectedRow.id}`]);
    }

    openParent(selectedRow) {
        this._router.navigate([`${UiPath.staff.parents.view}/${selectedRow.id}`]);
    }

    setStep(index: number) {
        this.step = index;
    }

    nextStep() {
        this.step++;
    }

    prevStep() {
        this.step--;
    }
	
    public toRelationTypeName(relationType) {
        return GetDisplayNameOfParentRelationType(relationType);
    }

    public formatPhone(phone){
      if(phone == '')
        return '';
      
      if(phone.toString().length != 11)
        return '';
      else
        return phone.toString().charAt(0) + phone.toString().charAt(1) + phone.toString().charAt(2)
      + " " + phone.toString().charAt(3) + phone.toString().charAt(4)
      + " " + phone.toString().charAt(5) + phone.toString().charAt(6)
      + " " + phone.toString().charAt(7) + phone.toString().charAt(8)
      + " " + phone.toString().charAt(9) + phone.toString().charAt(10)
    }
}