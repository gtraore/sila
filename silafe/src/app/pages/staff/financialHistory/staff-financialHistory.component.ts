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
import { ReferenceDataService } from '../../../services/reference-data.service';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { StaffService } from '../../../services/';
import { AuthService } from '../../../services/auth.service';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StudentStatus, StudentSex, CanteenSubscription, GrantDiscount, BinationalStatus, NationalStatus, UEMembership, Duration, GetDisplayNameOfStudentSex } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';
import * as internal from 'assert';

@Component({
    selector: 'app-financialHistory',
    templateUrl: './staff-financialHistory.component.html',
    styleUrls: ['./staff-financialHistory.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffFinancialHistoryComponent extends BaseTableComponent {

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
    public pageInitialized : boolean;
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
        private _messageService: MessageService) {
            super(_formBuilder, _cd);
            this.title = "Historiques financiers";
    }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isAdministrator() || this._authService.isSystem()){
          this.isAdmin = true;
        }
        this._initializePage();
    }

    ngOnDestroy() {
		
    }

    private _initializePage() : void{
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

            if(sessionStorage.getItem("financialHistory-pageSize") && sessionStorage.getItem("financialHistory-pageOffset")){
                if(!this.searchForm.controls["matricule"].value){
                    this.searchForm.controls["matricule"].setValue(sessionStorage.getItem("financialHistory-matricule"));
                }
                if(!this.searchForm.controls["name"].value){
                    this.searchForm.controls["name"].setValue(sessionStorage.getItem("financialHistory-name"));
                }
                if(!this.searchForm.controls["firstNames"].value){
                    this.searchForm.controls["firstNames"].setValue(sessionStorage.getItem("financialHistory-firstNames"));
                }
                if(!this.searchForm.controls["birthDate"].value){
                    this.searchForm.controls["birthDate"].setValue(sessionStorage.getItem("financialHistory-birthDate"));
                }
                if(!this.searchForm.controls["telephone"].value){
                    this.searchForm.controls["telephone"].setValue(sessionStorage.getItem("financialHistory-telephone"));
                }
            }
            this.onChangePage({pageSize: this.pageSize, offset: 0});
        });
	
        if(sessionStorage.getItem("financialHistory-pageSize") && sessionStorage.getItem("financialHistory-pageOffset")){
            this.searchForm.controls["birthCountry"].setValue(sessionStorage.getItem("financialHistory-birthCountry"));
            this.searchForm.controls["nationality"].setValue(sessionStorage.getItem("financialHistory-nationality"));
            this.searchForm.controls["currentClass"].setValue(sessionStorage.getItem("financialHistory-currentClass"));
            this.searchForm.controls["parent"].setValue(sessionStorage.getItem("financialHistory-parent"));
            this.searchForm.controls["status"].setValue(sessionStorage.getItem("financialHistory-status"));
            this.searchForm.controls["sex"].setValue(sessionStorage.getItem("financialHistory-sex"));
            this.searchForm.controls["level"].setValue(sessionStorage.getItem("financialHistory-level"));
            this.searchForm.controls["canteen"].setValue(sessionStorage.getItem("financialHistory-canteen"));
            this.searchForm.controls["discount"].setValue(sessionStorage.getItem("financialHistory-discount"));
            this.searchForm.controls["binational"].setValue(sessionStorage.getItem("financialHistory-binational"));
            this.searchForm.controls["national"].setValue(sessionStorage.getItem("financialHistory-national"));
            this.searchForm.controls["UEmember"].setValue(sessionStorage.getItem("financialHistory-UEmember"));
            this.searchForm.controls["duration"].setValue(sessionStorage.getItem("financialHistory-duration"));
            this.pageSize = +sessionStorage.getItem("financialHistory-pageSize");
            this.pageOffset = +sessionStorage.getItem("financialHistory-pageOffset");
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
        if(this.pageInitialized){
            if(criteria.status){
                sessionStorage.setItem("financialHistory-status", criteria.status);
            }
            if(criteria.matricule){
                sessionStorage.setItem("financialHistory-matricule", criteria.matricule);
            }
            if(criteria.name){
                sessionStorage.setItem("financialHistory-name", criteria.name);
            }
            if(criteria.firstNames){
                sessionStorage.setItem("financialHistory-firstNames", criteria.firstNames);
            }
            if(criteria.birthDate){
                sessionStorage.setItem("financialHistory-birthDate", criteria.birthDate);
            }
            if(criteria.sex){
                sessionStorage.setItem("financialHistory-sex", criteria.sex);
            }
            if(criteria.birthCountry){
                sessionStorage.setItem("financialHistory-birthCountry", criteria.birthCountry);
            }
            if(criteria.nationality){
                sessionStorage.setItem("financialHistory-nationality", criteria.nationality);
            }
            if(criteria.level){
                sessionStorage.setItem("financialHistory-level", criteria.level);
            }
            if(criteria.currentClass){
                sessionStorage.setItem("financialHistory-currentClass", criteria.currentClass);
            }
            if(criteria.telephone){
                sessionStorage.setItem("financialHistory-telephone", criteria.telephone);
            }
            if(criteria.parent){
                sessionStorage.setItem("financialHistory-parent", criteria.parent);
            }
            if(criteria.canteen){
                sessionStorage.setItem("financialHistory-canteen", criteria.canteen);
            }
            if(criteria.discount){
                sessionStorage.setItem("financialHistory-discount", criteria.discount);
            }
            if(criteria.binational){
                sessionStorage.setItem("financialHistory-binational", criteria.binational);
            }
            if(criteria.national){
                sessionStorage.setItem("financialHistory-national", criteria.national);
            }
            if(criteria.UEmember){
                sessionStorage.setItem("financialHistory-UEmember", criteria.UEmember);
            }
            if(criteria.duration){
                sessionStorage.setItem("financialHistory-duration", criteria.duration);
            }
            if(criteria.pageSize){
                sessionStorage.setItem("financialHistory-pageSize", ''+criteria.pageSize);
            }
            else{
                sessionStorage.setItem("financialHistory-pageSize", '10');
            }
            if(criteria.pageOffset){
                sessionStorage.setItem("financialHistory-pageOffset", ''+criteria.pageOffset);
            }
            else{
                sessionStorage.setItem("financialHistory-pageOffset", '0');
            }
        }
        this.pageInitialized = true;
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
        this.pageInitialized = false;
        sessionStorage.removeItem("financialHistory-status");
        sessionStorage.removeItem("financialHistory-matricule");
        sessionStorage.removeItem("financialHistory-name");
        sessionStorage.removeItem("financialHistory-firstNames");
        sessionStorage.removeItem("financialHistory-birthDate");
        sessionStorage.removeItem("financialHistory-sex");
        sessionStorage.removeItem("financialHistory-birthCountry");
        sessionStorage.removeItem("financialHistory-nationality");
        sessionStorage.removeItem("financialHistory-level");
        sessionStorage.removeItem("financialHistory-currentClass");
        sessionStorage.removeItem("financialHistory-telephone");
        sessionStorage.removeItem("financialHistory-parent");
        sessionStorage.removeItem("financialHistory-canteen");
        sessionStorage.removeItem("financialHistory-discount");
        sessionStorage.removeItem("financialHistory-binational");
        sessionStorage.removeItem("financialHistory-national");
        sessionStorage.removeItem("financialHistory-UEmember");
        sessionStorage.removeItem("financialHistory-duration");
        sessionStorage.removeItem("financialHistory-pageSize");
        sessionStorage.removeItem("financialHistory-pageOffset");
        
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

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.financialHistory.view}/${selectedRow.id}`]);
    }

    public toStudentSexName(studentSex) {
        return GetDisplayNameOfStudentSex(studentSex);
    }
}