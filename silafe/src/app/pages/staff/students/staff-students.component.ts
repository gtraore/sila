import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    ViewChild, 
    ViewEncapsulation,
    ElementRef 
} from '@angular/core';
import { FormBuilder } from '@angular/forms';
import { Router } from '@angular/router';
import { Observable, fromEvent } from 'rxjs';
import { combineLatest } from 'rxjs/observable/combineLatest';
import { startWith } from 'rxjs/operators/startWith';
import { debounceTime } from 'rxjs/operators/debounceTime';
import { distinctUntilChanged } from 'rxjs/operators/distinctUntilChanged';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { ReferenceDataService } from '../../../services/reference-data.service';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { ExportStudent } from '../../../theme/utils/app-export';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StaffService } from '../../../services/staff.service';
import { AuthService } from '../../../services/auth.service';
import { StudentSex, StudentStatus, CanteenSubscription, GrantDiscount, BinationalStatus, NationalStatus, UEMembership, Duration, GetDisplayNameOfStudentSex } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-students.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StudentsComponent extends BaseTableComponent {
    
    @ViewChild('matricule') matricule: ElementRef;
    @ViewChild('name') name: ElementRef;
    @ViewChild('firstNames') firstNames: ElementRef;
    @ViewChild('birthDate') birthDate: ElementRef;
    @ViewChild('telephone') telephone: ElementRef;

    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;
    public countries: Array<any>;
    public levels: Array<any>;
    public classes: Array<any>;
    public parents: Array<any>;
    public studentsInitialized : boolean;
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
        {code: StudentStatus.Finished, name: 'Terminé'},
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
            this.settings = this.appSettings.settings;
            this.title = "Élèves";
    }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isAdministrator() || this._authService.isSystem()){
          this.isAdmin = true;
        }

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

            if(sessionStorage.getItem("students-pageSize") && sessionStorage.getItem("students-pageOffset")){
                if(!this.searchForm.controls["matricule"].value){
                    this.searchForm.controls["matricule"].setValue(sessionStorage.getItem("students-matricule"));
                }
                if(!this.searchForm.controls["name"].value){
                    this.searchForm.controls["name"].setValue(sessionStorage.getItem("students-name"));
                }
                if(!this.searchForm.controls["firstNames"].value){
                    this.searchForm.controls["firstNames"].setValue(sessionStorage.getItem("students-firstNames"));
                }
                if(!this.searchForm.controls["birthDate"].value){
                    this.searchForm.controls["birthDate"].setValue(sessionStorage.getItem("students-birthDate"));
                }
                if(!this.searchForm.controls["telephone"].value){
                    this.searchForm.controls["telephone"].setValue(sessionStorage.getItem("students-telephone"));
                }
            }
            this.onChangePage({pageSize: this.pageSize, offset: 0});
        });

        if(sessionStorage.getItem("students-pageSize") && sessionStorage.getItem("students-pageOffset")){
            this.searchForm.controls["birthCountry"].setValue(sessionStorage.getItem("students-birthCountry"));
            this.searchForm.controls["nationality"].setValue(sessionStorage.getItem("students-nationality"));
            this.searchForm.controls["currentClass"].setValue(sessionStorage.getItem("students-currentClass"));
            this.searchForm.controls["parent"].setValue(sessionStorage.getItem("students-parent"));
            this.searchForm.controls["status"].setValue(sessionStorage.getItem("students-status"));
            this.searchForm.controls["sex"].setValue(sessionStorage.getItem("students-sex"));
            this.searchForm.controls["level"].setValue(sessionStorage.getItem("students-level"));
            this.searchForm.controls["canteen"].setValue(sessionStorage.getItem("students-canteen"));
            this.searchForm.controls["discount"].setValue(sessionStorage.getItem("students-discount"));
            this.searchForm.controls["binational"].setValue(sessionStorage.getItem("students-binational"));
            this.searchForm.controls["national"].setValue(sessionStorage.getItem("students-national"));
            this.searchForm.controls["UEmember"].setValue(sessionStorage.getItem("students-UEmember"));
            this.searchForm.controls["duration"].setValue(sessionStorage.getItem("students-duration"));
            this.pageSize = +sessionStorage.getItem("students-pageSize");
            this.pageOffset = +sessionStorage.getItem("students-pageOffset");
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

    protected _search(criteria: any): Observable<any> {
        if(this.studentsInitialized){
            if(criteria.status){
                sessionStorage.setItem("students-status", criteria.status);
            }
            if(criteria.matricule){
                sessionStorage.setItem("students-matricule", criteria.matricule);
            }
            if(criteria.name){
                sessionStorage.setItem("students-name", criteria.name);
            }
            if(criteria.firstNames){
                sessionStorage.setItem("students-firstNames", criteria.firstNames);
            }
            if(criteria.birthDate){
                sessionStorage.setItem("students-birthDate", criteria.birthDate);
            }
            if(criteria.sex){
                sessionStorage.setItem("students-sex", criteria.sex);
            }
            if(criteria.birthCountry){
                sessionStorage.setItem("students-birthCountry", criteria.birthCountry);
            }
            if(criteria.nationality){
                sessionStorage.setItem("students-nationality", criteria.nationality);
            }
            if(criteria.level){
                sessionStorage.setItem("students-level", criteria.level);
            }
            if(criteria.currentClass){
                sessionStorage.setItem("students-currentClass", criteria.currentClass);
            }
            if(criteria.telephone){
                sessionStorage.setItem("students-telephone", criteria.telephone);
            }
            if(criteria.parent){
                sessionStorage.setItem("students-parent", criteria.parent);
            }
            if(criteria.canteen){
                sessionStorage.setItem("students-canteen", criteria.canteen);
            }
            if(criteria.discount){
                sessionStorage.setItem("students-discount", criteria.discount);
            }
            if(criteria.binational){
                sessionStorage.setItem("students-binational", criteria.binational);
            }
            if(criteria.national){
                sessionStorage.setItem("students-national", criteria.national);
            }
            if(criteria.UEmember){
                sessionStorage.setItem("students-UEmember", criteria.UEmember);
            }
            if(criteria.duration){
                sessionStorage.setItem("students-duration", criteria.duration);
            }
            if(criteria.pageSize){
                sessionStorage.setItem("students-pageSize", ''+criteria.pageSize);
            }
            else{
                sessionStorage.setItem("students-pageSize", '10');
            }
            if(criteria.pageOffset){
                sessionStorage.setItem("students-pageOffset", ''+criteria.pageOffset);
            }
            else{
                sessionStorage.setItem("students-pageOffset", '0');
            }
        }
        this.studentsInitialized = true;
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
        if (criteria.sex == StudentSex.All) {
            criteria.sex = null;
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
        this.studentsInitialized = false;
        sessionStorage.removeItem("students-status");
        sessionStorage.removeItem("students-matricule");
        sessionStorage.removeItem("students-name");
        sessionStorage.removeItem("students-firstNames");
        sessionStorage.removeItem("students-birthDate");
        sessionStorage.removeItem("students-sex");
        sessionStorage.removeItem("students-birthCountry");
        sessionStorage.removeItem("students-nationality");
        sessionStorage.removeItem("students-level");
        sessionStorage.removeItem("students-currentClass");
        sessionStorage.removeItem("students-telephone");
        sessionStorage.removeItem("students-parent");
        sessionStorage.removeItem("students-canteen");
        sessionStorage.removeItem("students-discount");
        sessionStorage.removeItem("students-binational");
        sessionStorage.removeItem("students-national");
        sessionStorage.removeItem("students-UEmember");
        sessionStorage.removeItem("students-duration");
        sessionStorage.removeItem("students-pageSize");
        sessionStorage.removeItem("students-pageOffset");
        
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

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.students.view}/${selectedRow.id}`]);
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
        this._router.navigate([UiPath.staff.students.add]);
    }

    public toStudentSexName(studentSex) {
        return GetDisplayNameOfStudentSex(studentSex);
    }
}
