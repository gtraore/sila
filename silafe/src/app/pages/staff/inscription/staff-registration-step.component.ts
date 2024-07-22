import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    ViewChild, 
    ElementRef,
    ViewEncapsulation 
} from '@angular/core';
import { FormBuilder } from '@angular/forms';
import { Router } from '@angular/router';
import { Observable, fromEvent } from 'rxjs';
import { combineLatest } from 'rxjs/observable/combineLatest';
import { debounceTime } from 'rxjs/operators/debounceTime';
import { distinctUntilChanged } from 'rxjs/operators/distinctUntilChanged';
import { startWith } from 'rxjs/operators/startWith';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { ReferenceDataService } from '../../../services/reference-data.service';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { ExportStudent } from '../../../theme/utils/app-export';
import { StaffService } from '../../../services/';
import { AuthService } from '../../../services/auth.service';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StudentStatus, StudentSex, CanteenSubscription, GrantDiscount, BinationalStatus, NationalStatus, UEMembership, Duration, GetDisplayNameOfStudentSex } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';
import * as internal from 'assert';

@Component({
    selector: 'app-registration-step',
    templateUrl: './staff-registration-step.component.html',
    styleUrls: ['./staff-inscription.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffRegistrationStepComponent extends BaseTableComponent {

    @ViewChild('matricule') matricule: ElementRef;
    @ViewChild('name') name: ElementRef;
    @ViewChild('firstNames') firstNames: ElementRef;
    @ViewChild('birthDate') birthDate: ElementRef;
    @ViewChild('telephone') telephone: ElementRef;

    public title: string;    
    public settings: Settings;
    public loadingIndicator: boolean;
    public countries: Array<any>;
    public levels: Array<any>;
    public classes: Array<any>;
    public parents: Array<any>;
    public registrationStep : boolean;
    public inscriptionStep : boolean;
    public subscriptionStep : boolean;
    public registrationInitialized : boolean;
    public inscriptionInitialized : boolean;
    public subscriptionInitialized : boolean;
    public isAdmin : boolean = false;
    
    public sexList = [
        {code: StudentSex.All, name: 'Tous les sexes'},
        {code: StudentSex.Male, name: 'Masculin'},
        {code: StudentSex.Female, name: 'Féminin'}
    ];

    public statusList = [
        {code: StudentStatus.All, name: 'Tous les statuts'},
        {code: StudentStatus.ToInscribe, name: 'À inscrire'},
        {code: StudentStatus.Inscribed, name: 'Inscrit'},
        {code: StudentStatus.ToReInscribe, name: 'À réinscrire'},
        {code: StudentStatus.InInscription, name: 'En inscription'},
        {code: StudentStatus.Uninscribe, name: 'Désinscrit'}
    ];

    public canteenList = [
        {code: CanteenSubscription.All, name: 'Tous'},
        {code: CanteenSubscription.Subscribed, name: 'Abonnés'},
        {code: CanteenSubscription.Unsubscribed, name: 'Non Abonnés'}
    ];
	
    public discountList = [
        {code: GrantDiscount.All, name: 'Tous'},
        {code: GrantDiscount.Granted, name: 'Boursiers'},
        {code: GrantDiscount.Ungranted, name: 'Non Boursiers'}
    ];
	
    public binationalList = [
        {code: BinationalStatus.All, name: 'Tous'},
        {code: BinationalStatus.With, name: 'Avec'},
        {code: BinationalStatus.Without, name: 'Sans'}
    ];
	
    public nationalList = [
        {code: NationalStatus.All, name: 'Tous'},
        {code: NationalStatus.National, name: 'Nationaux'},
        {code: NationalStatus.French, name: 'Français'},
        {code: NationalStatus.Stranger, name: 'Étrangers Tiers'}
    ];
	
    public UEmemberList = [
        {code: UEMembership.All, name: 'Tous'},
        {code: UEMembership.Member, name: 'Ressortissants'},
        {code: UEMembership.MemberNoFrench, name: 'Ressortissants non français'},
        {code: UEMembership.None, name: 'Non ressortissants'}
    ];
	
    public durationList = [
        {code: Duration.All, name: 'Tous'},
        {code: Duration.Existing, name: 'Anciens'},
        {code: Duration.New, name: 'Nouveaux'}
    ];
  
    constructor(
        public appSettings: AppSettings, 
        private _router: Router, 
        protected _formBuilder: FormBuilder,
        protected _cd: ChangeDetectorRef,
        private _staffService: StaffService,
        private _authService: AuthService,
        private _referenceDataService: ReferenceDataService,
        private _messageService: MessageService,
        private _dialogService: DialogService) {
            super(_formBuilder, _cd);
            this.title = "Enregistrement";
    }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isAdministrator() || this._authService.isSystem()){
          this.isAdmin = true;
        }
        this._initializeRegistration();
    }

    ngOnDestroy() {
		
    }

    private _initializeRegistration() : void{
        this._referenceDataService.fetchCountriesList(data => {
            this.countries = data;
            this.countries.splice(0, 0, {code: 'all', name: this._messageService.get('ALL_COUNTRIES')});
        });
        this._staffService.getLevels().subscribe((data: any) => {
            this.levels = data;
            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
        });
        this._staffService.getClassesForSelection().subscribe((data: any) => {
            this.classes = data;
            this.classes.forEach(item => {
                item.name = item.fullName;
            });
            this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
        });
        this._staffService.getParents().subscribe((data: any) => {
            this.parents = data;
            this.parents.splice(0, 0, {id: 'all', fullName: this._messageService.get('ALL_PARENTS')});
        });
		
        combineLatest(
            fromEvent(this.matricule.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.firstNames.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.birthDate.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.telephone.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('sex').valueChanges.pipe(startWith(null)),
            this.searchForm.get('birthCountry').valueChanges.pipe(startWith(null)),
            this.searchForm.get('nationality').valueChanges.pipe(startWith(null)),
            this.searchForm.get('level').valueChanges.pipe(startWith(null)),
            this.searchForm.get('currentClass').valueChanges.pipe(startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null)),
            this.searchForm.get('parent').valueChanges.pipe(startWith(null)),
            this.searchForm.get('canteen').valueChanges.pipe(startWith(null)),
            this.searchForm.get('discount').valueChanges.pipe(startWith(null)),
            this.searchForm.get('binational').valueChanges.pipe(startWith(null)),
            this.searchForm.get('national').valueChanges.pipe(startWith(null)),
            this.searchForm.get('UEmember').valueChanges.pipe(startWith(null)),
            this.searchForm.get('duration').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventMatricule,
                eventName,
                eventFirstNames,
                eventBirthDate,
                eventTelephone,
                sex,
                birthCountry,
                nationality,
                level,
                currentClass,
                status,
                parent,
                canteen,
                discount,
                binational,
                national,
                UEmember,
                duration
            ]) => {
            this.searchForm.patchValue({
                matricule: eventMatricule ? eventMatricule['target'].value : null,
                name: eventName ? eventName['target'].value : null,
                firstNames: eventFirstNames ? eventFirstNames['target'].value : null,
                birthDate: eventBirthDate ? eventBirthDate['target'].value : null, 
                telephone: eventTelephone ? eventTelephone['target'].value : null, 
                sex,
                birthCountry, 
                nationality,
                level, 
                currentClass,
                status,
                parent,
                canteen,
                discount,
                binational,
                national,
                UEmember,
                duration
            }, {emitEvent: false});

            if(sessionStorage.getItem("registration-pageSize") && sessionStorage.getItem("registration-pageOffset")){
                if(!this.searchForm.controls["matricule"].value){
                    this.searchForm.controls["matricule"].setValue(sessionStorage.getItem("registration-matricule"));
                }
                if(!this.searchForm.controls["name"].value){
                    this.searchForm.controls["name"].setValue(sessionStorage.getItem("registration-name"));
                }
                if(!this.searchForm.controls["firstNames"].value){
                    this.searchForm.controls["firstNames"].setValue(sessionStorage.getItem("registration-firstNames"));
                }
                if(!this.searchForm.controls["birthDate"].value){
                    this.searchForm.controls["birthDate"].setValue(sessionStorage.getItem("registration-birthDate"));
                }
                if(!this.searchForm.controls["telephone"].value){
                    this.searchForm.controls["telephone"].setValue(sessionStorage.getItem("registration-telephone"));
                }
            }
            this.onChangePage({pageSize: this.pageSize, offset: 0});
        });
	
        if(sessionStorage.getItem("registration-pageSize") && sessionStorage.getItem("registration-pageOffset")){
            this.searchForm.controls["birthCountry"].setValue(sessionStorage.getItem("registration-birthCountry"));
            this.searchForm.controls["nationality"].setValue(sessionStorage.getItem("registration-nationality"));
            this.searchForm.controls["currentClass"].setValue(sessionStorage.getItem("registration-currentClass"));
            this.searchForm.controls["parent"].setValue(sessionStorage.getItem("registration-parent"));
            this.searchForm.controls["status"].setValue(sessionStorage.getItem("registration-status"));
            this.searchForm.controls["sex"].setValue(sessionStorage.getItem("registration-sex"));
            this.searchForm.controls["level"].setValue(sessionStorage.getItem("registration-level"));
            this.searchForm.controls["canteen"].setValue(sessionStorage.getItem("registration-canteen"));
            this.searchForm.controls["discount"].setValue(sessionStorage.getItem("registration-discount"));
            this.searchForm.controls["binational"].setValue(sessionStorage.getItem("registration-binational"));
            this.searchForm.controls["national"].setValue(sessionStorage.getItem("registration-national"));
            this.searchForm.controls["UEmember"].setValue(sessionStorage.getItem("registration-UEmember"));
            this.searchForm.controls["duration"].setValue(sessionStorage.getItem("registration-duration"));
            this.pageSize = +sessionStorage.getItem("registration-pageSize");
            this.pageOffset = +sessionStorage.getItem("registration-pageOffset");
            this.onChangePage({pageSize: this.pageSize, offset: this.pageOffset});
        }
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            matricule: null,
            name: null,
            firstNames: null,
            birthDate: null,
            telephone: null,
            sex: null,
            birthCountry: null,
            nationality: null,
            level: null,
            currentClass: null,
            status: null,
            parent: null,
            canteen: null,
            discount: null,
            binational: null,
            national: null,
            UEmember: null,
            duration: null
        });
    }

    private setting = {
      element: {
        dynamicDownload: null as HTMLElement
      }
    }

    protected _search(criteria: any): Observable<any> {
        if(this.registrationInitialized){
            if(criteria.status){
                sessionStorage.setItem("registration-status", criteria.status);
            }
            if(criteria.matricule){
                sessionStorage.setItem("registration-matricule", criteria.matricule);
            }
            if(criteria.name){
                sessionStorage.setItem("registration-name", criteria.name);
            }
            if(criteria.firstNames){
                sessionStorage.setItem("registration-firstNames", criteria.firstNames);
            }
            if(criteria.birthDate){
                sessionStorage.setItem("registration-birthDate", criteria.birthDate);
            }
            if(criteria.sex){
                sessionStorage.setItem("registration-sex", criteria.sex);
            }
            if(criteria.birthCountry){
                sessionStorage.setItem("registration-birthCountry", criteria.birthCountry);
            }
            if(criteria.nationality){
                sessionStorage.setItem("registration-nationality", criteria.nationality);
            }
            if(criteria.level){
                sessionStorage.setItem("registration-level", criteria.level);
            }
            if(criteria.currentClass){
                sessionStorage.setItem("registration-currentClass", criteria.currentClass);
            }
            if(criteria.telephone){
                sessionStorage.setItem("registration-telephone", criteria.telephone);
            }
            if(criteria.parent){
                sessionStorage.setItem("registration-parent", criteria.parent);
            }
            if(criteria.canteen){
                sessionStorage.setItem("registration-canteen", criteria.canteen);
            }
            if(criteria.discount){
                sessionStorage.setItem("registration-discount", criteria.discount);
            }
            if(criteria.binational){
                sessionStorage.setItem("registration-binational", criteria.binational);
            }
            if(criteria.national){
                sessionStorage.setItem("registration-national", criteria.national);
            }
            if(criteria.UEmember){
                sessionStorage.setItem("registration-UEmember", criteria.UEmember);
            }
            if(criteria.duration){
                sessionStorage.setItem("registration-duration", criteria.duration);
            }
            if(criteria.pageSize){
                sessionStorage.setItem("registration-pageSize", ''+criteria.pageSize);
            }
            else{
                sessionStorage.setItem("registration-pageSize", '10');
            }
            if(criteria.pageOffset){
                sessionStorage.setItem("registration-pageOffset", ''+criteria.pageOffset);
            }
            else{
                sessionStorage.setItem("registration-pageOffset", '0');
            }
        }
        this.registrationInitialized = true;
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getStudentsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getStudentsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == StudentStatus.All) {
            criteria.status = null;
        }
        if (criteria.sex == StudentSex.All) {
            criteria.sex = null;
        }
        if (criteria.birthCountry == 'Tous les pays') {
            criteria.birthCountry = null;
        }
        if (criteria.nationality == 'Tous les pays') {
            criteria.nationality = null;
        }
        if (criteria.level == 'all') {
            criteria.level = null;
        }
        if (criteria.currentClass == 'all') {
            criteria.currentClass = null;
        }
        if (criteria.parent == 'all') {
            criteria.parent = null;
        }
        if (criteria.canteen == CanteenSubscription.All) {
            criteria.canteen = null;
        }
        if (criteria.discount == GrantDiscount.All) {
            criteria.discount = null;
        }
        if (criteria.binational == BinationalStatus.All) {
            criteria.binational = null;
        }
        if (criteria.national == NationalStatus.All) {
            criteria.national = null;
        }
        if (criteria.UEmember == UEMembership.All) {
            criteria.UEmember = null;
        }
        if (criteria.duration == Duration.All) {
            criteria.duration = null;
        }
    }

    clearFilters():void {
        this.registrationInitialized = false;
        sessionStorage.removeItem("registration-status");
        sessionStorage.removeItem("registration-matricule");
        sessionStorage.removeItem("registration-name");
        sessionStorage.removeItem("registration-firstNames");
        sessionStorage.removeItem("registration-birthDate");
        sessionStorage.removeItem("registration-sex");
        sessionStorage.removeItem("registration-birthCountry");
        sessionStorage.removeItem("registration-nationality");
        sessionStorage.removeItem("registration-level");
        sessionStorage.removeItem("registration-currentClass");
        sessionStorage.removeItem("registration-telephone");
        sessionStorage.removeItem("registration-parent");
        sessionStorage.removeItem("registration-canteen");
        sessionStorage.removeItem("registration-discount");
        sessionStorage.removeItem("registration-binational");
        sessionStorage.removeItem("registration-national");
        sessionStorage.removeItem("registration-UEmember");
        sessionStorage.removeItem("registration-duration");
        sessionStorage.removeItem("registration-pageSize");
        sessionStorage.removeItem("registration-pageOffset");
        
        this.searchForm.controls["matricule"].setValue(null);
        this.searchForm.controls["name"].setValue(null);
        this.searchForm.controls["firstNames"].setValue(null);
        this.searchForm.controls["birthDate"].setValue(null);
        this.searchForm.controls["birthCountry"].setValue(null);
        this.searchForm.controls["nationality"].setValue(null);
        this.searchForm.controls["currentClass"].setValue(null);
        this.searchForm.controls["telephone"].setValue(null);
        this.searchForm.controls["parent"].setValue(null);
        this.searchForm.controls["matricule"].setValue(null);
        this.searchForm.controls["status"].setValue(null);
        this.searchForm.controls["sex"].setValue(null);
        this.searchForm.controls["level"].setValue(null);
        this.searchForm.controls["canteen"].setValue(null);
        this.searchForm.controls["discount"].setValue(null);
        this.searchForm.controls["binational"].setValue(null);
        this.searchForm.controls["national"].setValue(null);
        this.searchForm.controls["UEmember"].setValue(null);
        this.searchForm.controls["duration"].setValue(null);
        this.pageSize = 10;
        this.pageOffset = 0;
    }

    onClickExportButton():void {
        this._dialogService.openExportStudentDialog({
            title: "Choisir les données à exporter"
            }).afterClosed().subscribe(data => {
                if (!data) {            
                    return;
                }
                else { 
                    let criteria = {
                        pageOffset    : 0,
                        pageSize      : +this.total, 
                        status        : this.searchForm.controls["status"].value, 
                        matricule     : this.searchForm.controls["matricule"].value, 
                        name          : this.searchForm.controls["name"].value, 
                        firstNames    : this.searchForm.controls["firstNames"].value, 
                        birthDate     : this.searchForm.controls["birthDate"].value,
                        sex           : this.searchForm.controls["sex"].value,  
                        birthCountry  : this.searchForm.controls["birthCountry"].value, 
                        nationality   : this.searchForm.controls["nationality"].value,
                        level         : this.searchForm.controls["level"].value,
                        currentClass  : this.searchForm.controls["currentClass"].value,
                        telephone     : this.searchForm.controls["telephone"].value,
                        parent        : this.searchForm.controls["parent"].value,
                        canteen       : this.searchForm.controls["canteen"].value,
                        discount      : this.searchForm.controls["discount"].value,
                        binational    : this.searchForm.controls["binational"].value,
                        national      : this.searchForm.controls["national"].value,
                        UEmember      : this.searchForm.controls["UEmember"].value,
                        duration      : this.searchForm.controls["duration"].value
                    };

                    this._setCriteriaEmptyWhenSelectAll(criteria);

                    this._staffService.getStudentsListFiltered(criteria)
                    .subscribe((list:any) => {
                        if (list && list['message']) {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: list['message']});
                        } else {
                            ExportStudent(list, data.studentOptions);
                        }
                    });
                }
        });
    }

    onClickExportNumberButton():void {
        let criteria = {
            pageOffset    : 0,
            numberOnly    : true,
            pageSize      : +this.total, 
            status        : this.searchForm.controls["status"].value, 
            matricule     : this.searchForm.controls["matricule"].value, 
            name          : this.searchForm.controls["name"].value, 
            firstNames    : this.searchForm.controls["firstNames"].value, 
            birthDate     : this.searchForm.controls["birthDate"].value,
            sex           : this.searchForm.controls["sex"].value,  
            birthCountry  : this.searchForm.controls["birthCountry"].value, 
            nationality   : this.searchForm.controls["nationality"].value,
            level         : this.searchForm.controls["level"].value,
            currentClass  : this.searchForm.controls["currentClass"].value,
            telephone     : this.searchForm.controls["telephone"].value,
            parent        : this.searchForm.controls["parent"].value,
            canteen       : this.searchForm.controls["canteen"].value,
            discount      : this.searchForm.controls["discount"].value,
            binational    : this.searchForm.controls["binational"].value,
            national      : this.searchForm.controls["national"].value,
            UEmember      : this.searchForm.controls["UEmember"].value,
            duration      : this.searchForm.controls["duration"].value
        };

        this._setCriteriaEmptyWhenSelectAll(criteria);

        this._staffService.getStudentsListFiltered(criteria)
        .subscribe((list:any) => {
            if (list && list['message']) {
                this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: list['message']});
            } else {
                let fileName = 'numeros_export_' + new    Date().getTime() + '.txt';
                let content = '';

                list.forEach(element => {
                    if(element && element.contactTel){
                        content += element.contactTel + '\n';
                    }
                });
                this.exportNumber(fileName, content);
            }
        });
    }

    private exportNumber(fileName: string,content: string) {
      if (!this.setting.element.dynamicDownload) {
        this.setting.element.dynamicDownload = document.createElement('a');
      }
      const element = this.setting.element.dynamicDownload;
      const fileType = 'text/plain';
      element.setAttribute('href', `data:${fileType};charset=utf-8,${encodeURIComponent(content)}`);
      element.setAttribute('download', fileName);
      var event = new MouseEvent("click");
      element.dispatchEvent(event);
    }

    onClickExportEmailButton():void {
        let criteria = {
            pageOffset    : 0,
            emailOnly     : true,
            pageSize      : +this.total, 
            status        : this.searchForm.controls["status"].value, 
            matricule     : this.searchForm.controls["matricule"].value, 
            name          : this.searchForm.controls["name"].value, 
            firstNames    : this.searchForm.controls["firstNames"].value, 
            birthDate     : this.searchForm.controls["birthDate"].value,
            sex           : this.searchForm.controls["sex"].value,  
            birthCountry  : this.searchForm.controls["birthCountry"].value, 
            nationality   : this.searchForm.controls["nationality"].value,
            level         : this.searchForm.controls["level"].value,
            currentClass  : this.searchForm.controls["currentClass"].value,
            telephone     : this.searchForm.controls["telephone"].value,
            parent        : this.searchForm.controls["parent"].value,
            canteen       : this.searchForm.controls["canteen"].value,
            discount      : this.searchForm.controls["discount"].value,
            binational    : this.searchForm.controls["binational"].value,
            national      : this.searchForm.controls["national"].value,
            UEmember      : this.searchForm.controls["UEmember"].value,
            duration      : this.searchForm.controls["duration"].value
        };

        this._setCriteriaEmptyWhenSelectAll(criteria);

        this._staffService.getStudentsListFiltered(criteria)
        .subscribe((list:any) => {
            if (list && list['message']) {
                this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: list['message']});
            } else {
                let fileName = 'emails_export_' + new    Date().getTime() + '.txt';
                let content = '';

                list.forEach(element => {
                    if(element && element.email && element.email != "À déterminer"){
                        content += element.email + '\n';
                    }
                });
                this.exportEmail(fileName, content);
            }
        });
    }

    private exportEmail(fileName: string,content: string) {
      if (!this.setting.element.dynamicDownload) {
        this.setting.element.dynamicDownload = document.createElement('a');
      }
      const element = this.setting.element.dynamicDownload;
      const fileType = 'text/plain';
      element.setAttribute('href', `data:${fileType};charset=utf-8,${encodeURIComponent(content)}`);
      element.setAttribute('download', fileName);
      var event = new MouseEvent("click");
      element.dispatchEvent(event);
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.inscription.view}/${selectedRow.id}`]);
    }

    delete(selectedRow) {
        this._dialogService.openConfirmPasswordDialog({ 
            title: "Confirmation de suppression",
            message: "Veuillez confimer avec votre mot de passe"
         }).afterClosed().subscribe(result => {
                if (result && result.actualPassword && this._authService.getUserId()) {
                    this._staffService.deleteStudent(this._authService.getUserId(), result.actualPassword, selectedRow.id)
                    .subscribe((data:any) => {
                        if (data && data['message']) {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                        } else {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: "Élève supprimé avec succès"});
                            this.onChangePage({pageSize: this.pageSize, offset: 0});
                            this._cd.markForCheck();
                        }
                    });
                }
            });
    }

    newStudent() {
        this._router.navigate([UiPath.staff.inscription.add]);
    }

    public toStudentSexName(studentSex) {
        return GetDisplayNameOfStudentSex(studentSex);
    }
}