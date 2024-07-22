import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    ViewChild, 
    ViewEncapsulation ,
    ElementRef 
} from '@angular/core';
import { FormBuilder } from '@angular/forms';
import { Observable, fromEvent } from 'rxjs';
import { combineLatest } from 'rxjs/observable/combineLatest';
import { startWith } from 'rxjs/operators/startWith';
import { debounceTime } from 'rxjs/operators/debounceTime';
import { distinctUntilChanged } from 'rxjs/operators/distinctUntilChanged';
import { ReferenceDataService } from '../../../services/reference-data.service';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { Router } from '@angular/router';
import { StaffService } from '../../../services/staff.service';
import { AuthService } from '../../../services/auth.service';
import { ParentStatus } from '../../../models/sila.model';
import { ExportParent } from '../../../theme/utils/app-export';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-parents.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class ParentsComponent extends BaseTableComponent {
    
    @ViewChild('name') name: ElementRef;
    @ViewChild('firstNames') firstNames: ElementRef;
    @ViewChild('occupation') occupation: ElementRef;
    @ViewChild('address') address: ElementRef;
    @ViewChild('mobilePhone') mobilePhone: ElementRef;
    @ViewChild('homePhone') homePhone: ElementRef;
    @ViewChild('email') email: ElementRef;
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;
    public countries: Array<any>;
    public isAdmin : boolean = false;
    public parentsInitialized : boolean;

    public statusList = [
        {code: ParentStatus.All, name: 'Tous les statuts'},
        {code: ParentStatus.Active, name: 'Actif'},
        {code: ParentStatus.Inactive, name: 'Inactif'}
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
            this.title = "Parents";
    }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isAdministrator() || this._authService.isSystem()){
          this.isAdmin = true;
        }

        this._referenceDataService.fetchCountriesList(data => {
            this.countries = data;
            this.countries.splice(0, 0, {code: 'all', name: this._messageService.get('ALL_COUNTRIES')});
        });
		
        combineLatest(
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.firstNames.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.occupation.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.address.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.mobilePhone.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.homePhone.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.email.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('nationality').valueChanges.pipe(startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventName,
                eventFirstNames,
                eventOccupation,
                eventAddress,
                eventMobilePhone,
                eventHomePhone,
                eventEmail,
                nationality,
                status
            ]) => {
            this.searchForm.patchValue({
                name: eventName ? eventName['target'].value : null,
                firstNames: eventFirstNames ? eventFirstNames['target'].value : null,
                occupation: eventOccupation ? eventOccupation['target'].value : null, 
                address: eventAddress ? eventAddress['target'].value : null, 
                mobilePhone: eventMobilePhone ? eventMobilePhone['target'].value : null, 
                homePhone: eventHomePhone ? eventHomePhone['target'].value : null, 
                email: eventEmail ? eventEmail['target'].value : null, 
                nationality,
                status
            }, {emitEvent: false});

            if(sessionStorage.getItem("parents-pageSize") && sessionStorage.getItem("parents-pageOffset")){
                if(!this.searchForm.controls["name"].value){
                    this.searchForm.controls["name"].setValue(sessionStorage.getItem("parents-name"));
                }
                if(!this.searchForm.controls["firstNames"].value){
                    this.searchForm.controls["firstNames"].setValue(sessionStorage.getItem("parents-firstNames"));
                }
                if(!this.searchForm.controls["occupation"].value){
                    this.searchForm.controls["occupation"].setValue(sessionStorage.getItem("parents-occupation"));
                }
                if(!this.searchForm.controls["address"].value){
                    this.searchForm.controls["address"].setValue(sessionStorage.getItem("parents-address"));
                }
                if(!this.searchForm.controls["mobilePhone"].value){
                    this.searchForm.controls["mobilePhone"].setValue(sessionStorage.getItem("parents-mobilePhone"));
                }
                if(!this.searchForm.controls["homePhone"].value){
                    this.searchForm.controls["homePhone"].setValue(sessionStorage.getItem("parents-homePhone"));
                }
                if(!this.searchForm.controls["email"].value){
                    this.searchForm.controls["email"].setValue(sessionStorage.getItem("parents-email"));
                }
            }
            this.onChangePage({pageSize: this.pageSize, offset: 0});
        });

        if(sessionStorage.getItem("parents-pageSize") && sessionStorage.getItem("parents-pageOffset")){
            this.searchForm.controls["nationality"].setValue(sessionStorage.getItem("parents-nationality"));
            this.searchForm.controls["status"].setValue(sessionStorage.getItem("parents-status"));
            this.pageSize = +sessionStorage.getItem("parents-pageSize");
            this.pageOffset = +sessionStorage.getItem("parents-pageOffset");
            this.onChangePage({pageSize: this.pageSize, offset: this.pageOffset});
        }
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            name: null,
            firstNames: null,
            occupation: null,
            address: null,
            mobilePhone: null,
            homePhone: null,
            email: null,
            nationality: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        if(this.parentsInitialized){
            if(criteria.status){
                sessionStorage.setItem("parents-status", criteria.status);
            }
            if(criteria.name){
                sessionStorage.setItem("parents-name", criteria.name);
            }
            if(criteria.firstNames){
                sessionStorage.setItem("parents-firstNames", criteria.firstNames);
            }
            if(criteria.occupation){
                sessionStorage.setItem("parents-occupation", criteria.occupation);
            }
            if(criteria.address){
                sessionStorage.setItem("parents-address", criteria.address);
            }
            if(criteria.mobilePhone){
                sessionStorage.setItem("parents-mobilePhone", criteria.mobilePhone);
            }
            if(criteria.homePhone){
                sessionStorage.setItem("parents-homePhone", criteria.homePhone);
            }
            if(criteria.email){
                sessionStorage.setItem("parents-email", criteria.email);
            }
            if(criteria.nationality){
                sessionStorage.setItem("parents-nationality", criteria.nationality);
            }
			
            if(criteria.pageSize){
                sessionStorage.setItem("parents-pageSize", ''+criteria.pageSize);
            }
            else{
                sessionStorage.setItem("parents-pageSize", '10');
            }
            if(criteria.pageOffset){
                sessionStorage.setItem("parents-pageOffset", ''+criteria.pageOffset);
            }
            else{
                sessionStorage.setItem("parents-pageOffset", '0');
            }
        }
        this.parentsInitialized = true;
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getParentsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getParentsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == ParentStatus.All) {
            criteria.status = null;
        }
        if (criteria.nationality == 'Tous les pays') {
            criteria.nationality = null;
        }
    }

    clearFilters():void {
        this.parentsInitialized = false;
        sessionStorage.removeItem("parents-name");
        sessionStorage.removeItem("parents-firstNames");
        sessionStorage.removeItem("parents-occupation");
        sessionStorage.removeItem("parents-address");
        sessionStorage.removeItem("parents-mobilePhone");
        sessionStorage.removeItem("parents-homePhone");
        sessionStorage.removeItem("parents-email");
        sessionStorage.removeItem("parents-nationality");
        sessionStorage.removeItem("parents-status");
        sessionStorage.removeItem("parents-pageSize");
        sessionStorage.removeItem("parents-pageOffset");

        this.searchForm.controls["name"].setValue(null);
        this.searchForm.controls["firstNames"].setValue(null);
        this.searchForm.controls["occupation"].setValue(null);
        this.searchForm.controls["address"].setValue(null);
        this.searchForm.controls["mobilePhone"].setValue(null);
        this.searchForm.controls["homePhone"].setValue(null);
        this.searchForm.controls["email"].setValue(null);
        this.searchForm.controls["nationality"].setValue(null);
        this.searchForm.controls["status"].setValue(null);
        this.pageSize = 10;
        this.pageOffset = 0;
    }

    onClickExportButton():void {
        this._dialogService.openExportParentDialog({
            title: "Choisir les données à exporter"
            }).afterClosed().subscribe(data => {
                if (!data) {            
                    return;
                }
                else { 
                    ExportParent(this.pageRows, data.parentOptions);
                }
        });
     }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.parents.view}/${selectedRow.id}`]);
    }

    delete(selectedRow) {
        /*this._dialogService.openConfirmPasswordDialog({ 
            title: "Confirmation de suppression",
            message: "Veuillez confimer avec votre mot de passe"
         }).afterClosed().subscribe(result => {
                if (result && result.actualPassword && this._authService.getUserId()) {
                    this._staffService.deleteParent(this._authService.getUserId(), result.actualPassword, selectedRow.id)
                    .subscribe((data:any) => {
                        if (data && data['message']) {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                        } else {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: "Parent supprimé avec succès"});
                            this.onChangePage({pageSize: this.pageSize, offset: 0});
                            this._cd.markForCheck();
                        }
                    });
                }
            });*/
            this._staffService.deleteParent(this._authService.getUserId(), "pwd", selectedRow.id)
            .subscribe((data:any) => {
                if (data && data['message']) {
                    this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                } else {
                    this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: "Parent supprimé avec succès"});
                    this.onChangePage({pageSize: this.pageSize, offset: 0});
                    this._cd.markForCheck();
                }
            });
    }

    newParent() {
        this._router.navigate([UiPath.staff.parents.add]);
    }
}
