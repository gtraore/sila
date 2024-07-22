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
import { tap } from 'rxjs/operators/tap';
import { distinctUntilChanged } from 'rxjs/operators/distinctUntilChanged';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { ExportCashing } from '../../../theme/utils/app-export';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { Router } from '@angular/router';
import { StaffService } from '../../../services/staff.service';
import { AuthService } from '../../../services/auth.service';
import { UiPath } from '../../ui-path';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';

@Component({
    templateUrl: './staff-cashings.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffCashingsComponent extends BaseTableComponent {
    
    @ViewChild('externalReference') externalReference: ElementRef;
    @ViewChild('yearNumber') yearNumber: ElementRef;
    @ViewChild('matricule') matricule: ElementRef;
    @ViewChild('name') name: ElementRef;
    @ViewChild('firstNames') firstNames: ElementRef;
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;
    public isAdmin : boolean = false;

    public matchingList = [
        {key: -1, name: 'Tous'},
        {key: 0, name: 'Non appariés'},
        {key: 1, name: 'Appariés'}
    ];

    public paymentTypeList = [
        'Tous',
        'AMBASSADE',
        'BANQUE ATLANTIQUE',
        'BCI',
        'BCS',
        'BDM',
        'BICI',
        'BIM',
        'BNDA',
        'BOA',
        'BMS',
        'BSIC',
        'CORIS',
        'ECOBANK',
        'ORABANK',
        'UBA',
        'INCONNUE'
    ];

    constructor(
        public appSettings: AppSettings, 
        protected _cd: ChangeDetectorRef,
        private _router: Router, 
        protected _formBuilder: FormBuilder,
        private _staffService: StaffService,
        private _authService: AuthService,
        private _messageService: MessageService,
        private _dialogService: DialogService) {
            super(_formBuilder, _cd);
        this.settings = this.appSettings.settings;
        this.title = "Encaissements";
    }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isAdministrator() || this._authService.isSystem()){
          this.isAdmin = true;
        }
		
        combineLatest(
            fromEvent(this.externalReference.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.yearNumber.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.matricule.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.firstNames.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('paymentType').valueChanges.pipe(startWith(null)),
            this.searchForm.get('matching').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventExternalReference,
                eventYearNumber,
                eventMatricule,
                eventName,
                eventFirstNames,
                paymentType,
                matching
            ]) => {
            this.searchForm.patchValue({
                externalReference: eventExternalReference ? eventExternalReference['target'].value : null,
                yearNumber: eventYearNumber ? eventYearNumber['target'].value : null,
                matricule: eventMatricule ? eventMatricule['target'].value : null,
                name: eventName ? eventName['target'].value : null,
                firstNames: eventFirstNames ? eventFirstNames['target'].value : null,
                paymentType,
                matching
            }, {emitEvent: false});

            this.onChangePage({pageSize: this.pageSize, offset: 0});
            this._cd.markForCheck();
        });
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            externalReference: null,
            yearNumber: null,
            matricule: null,
            name: null,
            firstNames: null,
            paymentType: null,
            matching: null,
        });
    }

    protected _search(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getCashingsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getCashingsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.paymentType == 'Tous') {
            criteria.paymentType = null;
        }
        if (criteria.matching == -1) {
            criteria.matching = null;
        }
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.cashings.view}/${selectedRow.id}`]);
    }

    onClickExportButton():void {
        this._dialogService.openExportCashingDialog({
            title: "Choisir les données à exporter"
            }).afterClosed().subscribe(data => {
                if (!data) {            
                    return;
                }
                else { 
                    let criteria = {
                        pageOffset    : 0,
                        pageSize      : +this.total, 
                        paymentType        : this.searchForm.controls["paymentType"].value, 
                        matching        : this.searchForm.controls["matching"].value, 
                        externalReference: this.searchForm.controls["externalReference"].value, 
                        yearNumber    : this.searchForm.controls["yearNumber"].value,
                        matricule    : this.searchForm.controls["matricule"].value,
                        name    : this.searchForm.controls["name"].value,
                        firstNames    : this.searchForm.controls["firstNames"].value,
                        matched : null
                    };

                    this._setCriteriaEmptyWhenSelectAll(criteria);

                    this._staffService.getCashingsListFiltered(criteria)
                    .subscribe((list:any) => {
                        if (list && list['message']) {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: list['message']});
                        } else {
                            ExportCashing(list, data.cashingOptions);
                        }
                    });
                }
        });
     }

     public toMatched(matched) {
         return matched == 1 ? 'Apparié' : 'Non apparié';
     }
}
