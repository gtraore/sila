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
import { tap } from 'rxjs/operators/tap';
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { Router } from '@angular/router';
import { StaffService } from '../../../services/staff.service';
import { 
    CostStatus, 
    GetDisplayNameOfCostType, 
    GetDisplayNameOfCostFrequency, 
    CostType,
    CostFrequency
} from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-costs.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffCostsComponent extends BaseTableComponent {
    
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;
    public academicYears: Array<any>;
    public sections: Array<any>;
    public levels: Array<any>;

    public typeList = [
        {code: CostType.All, name: 'Tous les types'},
        {code: CostType.Inscription, name: 'Inscription'},
        {code: CostType.ReInscription, name: 'Réinscription'},
        {code: CostType.Scolarity, name: 'Scolarité'},
        {code: CostType.Cafeteria, name: 'Cantine'},
        {code: CostType.Supply, name: 'Fourniture'},
        {code: CostType.Book, name: 'Manuel'},
        {code: CostType.Insurance, name: 'Assurance'},
        {code: CostType.Cotisation, name: 'Cotisation'},
        {code: CostType.Other, name: 'Autre'}
    ];

    public frequencyList = [
        {code: CostFrequency.All, name: 'Toutes les péroides'},
        {code: CostFrequency.Year, name: 'Année'},
        {code: CostFrequency.Trimester1, name: 'Trimestre 1'},
        {code: CostFrequency.Trimester2, name: 'Trimestre 2'},
        {code: CostFrequency.Trimester3, name: 'Trimestre 3'},
        {code: CostFrequency.Ponctual, name: 'Ponctuelle'}
    ];

    public statusList = [
        {code: CostStatus.All, name: 'Tous les statuts'},
        {code: CostStatus.Active, name: 'Actif'},
        {code: CostStatus.Inactive, name: 'Inactif'}
    ];

    constructor(
        public appSettings: AppSettings, 
        protected _cd: ChangeDetectorRef,
        private _router: Router, 
        protected _formBuilder: FormBuilder,
        private _staffService: StaffService,
        private _messageService: MessageService) {
            super(_formBuilder, _cd);
        this.settings = this.appSettings.settings;
        this.title = "Frais";
    }

    ngOnInit() {
        this._staffService.getAcademicYears().subscribe((data: any) => {
            this.academicYears = data;
            this.academicYears.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_YEARS')});
        });
        this._staffService.getSections().subscribe((data: any) => {
            this.sections = data;
            this.sections.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_SECTIONS')});
        });
        this._staffService.getLevels().subscribe((data : any) => {
            this.levels = data;
            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
        });

        combineLatest(
            this.searchForm.get('type').valueChanges.pipe(startWith(null)),
            this.searchForm.get('frequency').valueChanges.pipe(startWith(null)),
            this.searchForm.get('academicYear').valueChanges.pipe(startWith(null)),
            this.searchForm.get('section').valueChanges.pipe(startWith(null)),
            this.searchForm.get('level').valueChanges.pipe(startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                type,
                frequency,
                academicYear,
                section,
                level,
                status
            ]) => {
            this.searchForm.patchValue({
                type,
                frequency,
                academicYear,
                section,
                level,
                status
            }, {emitEvent: false});

            this.searchForm.get('section').valueChanges.pipe(
                startWith(null),
                tap(sectionId => {
                    if (!sectionId || sectionId == -1) {
                        return;
                    }
                    if(sectionId == 'all'){
                        this._staffService.getLevels()
                        .subscribe((data : any) => {
                            this.searchForm.get('level').setValue(null);
                            this.levels = data;
                            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
                        });
                    }
                    else{
                        this._staffService.getLevelsBySection(sectionId)
                        .subscribe((data : any) => {
                            this.searchForm.get('level').setValue(null);
                            this.levels = data;
                            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
                        });
                    }
                })
            ).subscribe();
            this.onChangePage({pageSize: this.pageSize, offset: 0});
            this._cd.markForCheck();
        });
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            type: null,
            frequency: null,
            academicYear: null,
            section: null,
            level: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getCostsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getCostsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == CostStatus.All) {
            criteria.status = null;
        }
        if (criteria.academicYear == 'all') {
            criteria.academicYear = null;
        }
        if (criteria.section == 'all') {
            criteria.section = null;
        }
        if (criteria.level == 'all') {
            criteria.level = null;
        }
        if (criteria.type == CostType.All) {
            criteria.type = null;
        }
        if (criteria.frequency == CostFrequency.All) {
            criteria.frequency = null;
        }
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.costs.view}/${selectedRow.id}`]);
    }

    newCost() {
        this._router.navigate([UiPath.staff.costs.add]);
    }

    public toTypeName(type) {
        return GetDisplayNameOfCostType(type);
    }

    public toFrequencyName(frequency) {
        return GetDisplayNameOfCostFrequency(frequency);
    }
}
