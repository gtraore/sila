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
import { DialogService } from '../../dialog/dialog.service';
import { ReferenceDataService } from '../../../services/reference-data.service';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { StaffService } from '../../../services/';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { StudentStatus, StudentSex, CanteenSubscription, GrantDiscount, BinationalStatus, NationalStatus, UEMembership, Duration } from '../../../models/sila.model';
import { WaitingSpinComponent } from '../../../shared/waitingspinner/waitingspin.component';

@Component({
    selector: 'app-report-step',
    templateUrl: './staff-report-step.component.html',
    styleUrls: ['./staff-inscription.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffReportStepComponent extends BaseTableComponent {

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
    public reportInitialized : boolean;
    private spinner: WaitingSpinComponent;
	
	public multi: any[];
	public showXAxis = true;
	public showYAxis = true;
	public gradient = false;
	public showLegend = true;
	public showXAxisLabel = true;
	public xAxisLabel = 'Sections';
	public showYAxisLabel = true;
	public yAxisLabel = 'Nombre';
	public showLabels = true;
	public explodeSlices = false;
    public doughnut = false;
    public studentReport: Array<any>;
	public colorScheme = {
	domain: ['#2F3E9E', '#D22E2E', '#378D3B', '#0096A6', '#F47B00', '#606060']
	};
    
    public stateGroups = [
        {code: 'section', name: 'Section'},
        {code: 'level', name: 'Niveaux'}
    ];
    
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
        protected _formBuilder: FormBuilder,
        protected _cd: ChangeDetectorRef,
        private _staffService: StaffService,
        private _referenceDataService: ReferenceDataService,
        private _messageService: MessageService) {
            super(_formBuilder, _cd);
            this.spinner = new WaitingSpinComponent();
            this.title = "Rapports";
    }

    ngOnInit() {
        this._initializeReport();
    }

    ngOnDestroy() {
		
    }

    private _initializeReport() : void{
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

            if(sessionStorage.getItem("report-pageSize") && sessionStorage.getItem("report-pageOffset")){
                if(!this.searchForm.controls["matricule"].value){
                    this.searchForm.controls["matricule"].setValue(sessionStorage.getItem("report-matricule"));
                }
                if(!this.searchForm.controls["name"].value){
                    this.searchForm.controls["name"].setValue(sessionStorage.getItem("report-name"));
                }
                if(!this.searchForm.controls["firstNames"].value){
                    this.searchForm.controls["firstNames"].setValue(sessionStorage.getItem("report-firstNames"));
                }
                if(!this.searchForm.controls["birthDate"].value){
                    this.searchForm.controls["birthDate"].setValue(sessionStorage.getItem("report-birthDate"));
                }
                if(!this.searchForm.controls["telephone"].value){
                    this.searchForm.controls["telephone"].setValue(sessionStorage.getItem("report-telephone"));
                }
            }
            this.onChangePage({pageSize: this.pageSize, offset: 0});
            this.onStateGroupSelected();
        });
	
        if(sessionStorage.getItem("report-pageSize") && sessionStorage.getItem("report-pageOffset")){
            this.searchForm.controls["stateGroup"].setValue(sessionStorage.getItem("report-stateGroup"));
            this.searchForm.controls["birthCountry"].setValue(sessionStorage.getItem("report-birthCountry"));
            this.searchForm.controls["nationality"].setValue(sessionStorage.getItem("report-nationality"));
            this.searchForm.controls["currentClass"].setValue(sessionStorage.getItem("report-currentClass"));
            this.searchForm.controls["parent"].setValue(sessionStorage.getItem("report-parent"));
            this.searchForm.controls["status"].setValue(sessionStorage.getItem("report-status"));
            this.searchForm.controls["sex"].setValue(sessionStorage.getItem("report-sex"));
            this.searchForm.controls["level"].setValue(sessionStorage.getItem("report-level"));
            this.searchForm.controls["canteen"].setValue(sessionStorage.getItem("report-canteen"));
            this.searchForm.controls["discount"].setValue(sessionStorage.getItem("report-discount"));
            this.searchForm.controls["binational"].setValue(sessionStorage.getItem("report-binational"));
            this.searchForm.controls["national"].setValue(sessionStorage.getItem("report-national"));
            this.searchForm.controls["UEmember"].setValue(sessionStorage.getItem("report-UEmember"));
            this.searchForm.controls["duration"].setValue(sessionStorage.getItem("report-duration"));
            this.pageSize = +sessionStorage.getItem("report-pageSize");
            this.pageOffset = +sessionStorage.getItem("report-pageOffset");
            this.onChangePage({pageSize: this.pageSize, offset: this.pageOffset});
            this.onStateGroupSelected();
        }
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            stateGroup:['section'],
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
        if(this.reportInitialized){
            if(criteria.stateGroup){
                sessionStorage.setItem("report-stateGroup", criteria.stateGroup);
            }
            if(criteria.status){
                sessionStorage.setItem("report-status", criteria.status);
            }
            if(criteria.matricule){
                sessionStorage.setItem("report-matricule", criteria.matricule);
            }
            if(criteria.name){
                sessionStorage.setItem("report-name", criteria.name);
            }
            if(criteria.firstNames){
                sessionStorage.setItem("report-firstNames", criteria.firstNames);
            }
            if(criteria.birthDate){
                sessionStorage.setItem("report-birthDate", criteria.birthDate);
            }
            if(criteria.sex){
                sessionStorage.setItem("report-sex", criteria.sex);
            }
            if(criteria.birthCountry){
                sessionStorage.setItem("report-birthCountry", criteria.birthCountry);
            }
            if(criteria.nationality){
                sessionStorage.setItem("report-nationality", criteria.nationality);
            }
            if(criteria.level){
                sessionStorage.setItem("report-level", criteria.level);
            }
            if(criteria.currentClass){
                sessionStorage.setItem("report-currentClass", criteria.currentClass);
            }
            if(criteria.telephone){
                sessionStorage.setItem("report-telephone", criteria.telephone);
            }
            if(criteria.parent){
                sessionStorage.setItem("report-parent", criteria.parent);
            }
            if(criteria.canteen){
                sessionStorage.setItem("report-canteen", criteria.canteen);
            }
            if(criteria.discount){
                sessionStorage.setItem("report-discount", criteria.discount);
            }
            if(criteria.binational){
                sessionStorage.setItem("report-binational", criteria.binational);
            }
            if(criteria.national){
                sessionStorage.setItem("report-national", criteria.national);
            }
            if(criteria.UEmember){
                sessionStorage.setItem("report-UEmember", criteria.UEmember);
            }
            if(criteria.duration){
                sessionStorage.setItem("report-duration", criteria.duration);
            }
            if(criteria.pageSize){
                sessionStorage.setItem("report-pageSize", ''+criteria.pageSize);
            }
            else{
                sessionStorage.setItem("report-pageSize", '10');
            }
            if(criteria.pageOffset){
                sessionStorage.setItem("report-pageOffset", ''+criteria.pageOffset);
            }
            else{
                sessionStorage.setItem("report-pageOffset", '0');
            }
        }
        this.reportInitialized = true;
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getStudentsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        this.onStateGroupSelected();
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
        this.reportInitialized = false;
        sessionStorage.removeItem("report-status");
        sessionStorage.removeItem("report-matricule");
        sessionStorage.removeItem("report-name");
        sessionStorage.removeItem("report-firstNames");
        sessionStorage.removeItem("report-birthDate");
        sessionStorage.removeItem("report-sex");
        sessionStorage.removeItem("report-birthCountry");
        sessionStorage.removeItem("report-nationality");
        sessionStorage.removeItem("report-level");
        sessionStorage.removeItem("report-currentClass");
        sessionStorage.removeItem("report-telephone");
        sessionStorage.removeItem("report-parent");
        sessionStorage.removeItem("report-canteen");
        sessionStorage.removeItem("report-discount");
        sessionStorage.removeItem("report-binational");
        sessionStorage.removeItem("report-national");
        sessionStorage.removeItem("report-UEmember");
        sessionStorage.removeItem("report-duration");
        sessionStorage.removeItem("report-pageSize");
        sessionStorage.removeItem("report-pageOffset");
        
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

	public onSelect(event) {
        
	}

    public onStateGroupSelected() : void {
        if(this.searchForm.controls['stateGroup'].value == 'section'){
            this.getStudentReport('section');
        }
        else if(this.searchForm.controls['stateGroup'].value == 'level'){
            this.getStudentReport('level');
        }
    }

    async getStudentReport(group : string) {
        this.spinner.startWaitingSpinner();
        let criteria = {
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
            duration: null,
        };

        criteria.matricule = this.searchForm.controls['matricule'].value;
        criteria.name = this.searchForm.controls['name'].value;
        criteria.firstNames = this.searchForm.controls['firstNames'].value;
        criteria.birthDate = this.searchForm.controls['birthDate'].value;
        criteria.telephone = this.searchForm.controls['telephone'].value;

        if (this.searchForm.controls['status'].value != StudentStatus.All) {
            criteria.status = this.searchForm.controls['status'].value;
        }
        if (this.searchForm.controls['sex'].value != StudentSex.All) {
            criteria.sex = this.searchForm.controls['sex'].value;
        }
        if (this.searchForm.controls['birthCountry'].value != 'all') {
            criteria.birthCountry = this.searchForm.controls['birthCountry'].value;
        }
        if (this.searchForm.controls['nationality'].value != 'all') {
            criteria.nationality = this.searchForm.controls['nationality'].value;
        }
        if (this.searchForm.controls['level'].value != 'all') {
            criteria.level = this.searchForm.controls['level'].value;
        }
        if (this.searchForm.controls['currentClass'].value != 'all') {
            criteria.currentClass = this.searchForm.controls['currentClass'].value;
        }
        if (this.searchForm.controls['parent'].value != 'all') {
            criteria.parent = this.searchForm.controls['parent'].value;
        }
        if (this.searchForm.controls['canteen'].value != CanteenSubscription.All) {
            criteria.canteen = this.searchForm.controls['canteen'].value;
        }
        if (this.searchForm.controls['discount'].value != GrantDiscount.All) {
            criteria.discount = this.searchForm.controls['discount'].value;
        }
        if (this.searchForm.controls['binational'].value != BinationalStatus.All) {
            criteria.binational = this.searchForm.controls['binational'].value;
        }
        if (this.searchForm.controls['national'].value != NationalStatus.All) {
            criteria.national = this.searchForm.controls['national'].value;
        }
        if (this.searchForm.controls['UEmember'].value != UEMembership.All) {
            criteria.UEmember = this.searchForm.controls['UEmember'].value;
        }
        if (this.searchForm.controls['duration'].value != Duration.All) {
            criteria.duration = this.searchForm.controls['duration'].value;
        }

        if(group == 'section'){
            this._staffService.getStudentReportBySection(criteria).subscribe((data : any) => {
                this.xAxisLabel = 'Sections';
                this.studentReport = data;
                this.studentReport.forEach(report => {
                    report.value = +report.value;
                });
            }).add(() => this.spinner.stopWaitingSpinner());
        }
        else if(group == 'level'){
            this._staffService.getStudentReportByLevel(criteria).subscribe((data : any) => {
                this.xAxisLabel = 'Niveaux';
                this.studentReport = data;
                this.studentReport.forEach(report => {
                    report.value = +report.value;
                });
            }).add(() => this.spinner.stopWaitingSpinner());
        }
    }
}