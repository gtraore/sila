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
import { BaseTableComponent } from '../../common/base-table.component';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { Router } from '@angular/router';
import { StaffService } from '../../../services/staff.service';
import { AcademicYearStatus, GetDisplayNameOfAcademicYearStatus } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-academic-years.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffAcademicYearsComponent extends BaseTableComponent {
    
    @ViewChild('name') name: ElementRef;
    @ViewChild('startDate') startDate: ElementRef;
    @ViewChild('endDate') endDate: ElementRef;
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;

    public statusList = [
        {code: AcademicYearStatus.All, name: 'Tous les statuts'},
        {code: AcademicYearStatus.New, name: 'Nouvelle'},
        {code: AcademicYearStatus.InProgress, name: 'En cours'},
        {code: AcademicYearStatus.Closed, name: 'Fermée'}
    ];

    constructor(
        public appSettings: AppSettings, 
        protected _cd: ChangeDetectorRef,
        private _router: Router, 
        protected _formBuilder: FormBuilder,
        private _staffService: StaffService) {
            super(_formBuilder, _cd);
        this.settings = this.appSettings.settings;
        this.title = "Années scolaire";
    }

    ngOnInit() {		
        combineLatest(
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.startDate.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.endDate.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventName,
                eventStartDate,
                eventEndDate,
                status
            ]) => {
            this.searchForm.patchValue({
                name: eventName ? eventName['target'].value : null,
                startDate: eventStartDate ? eventStartDate['target'].value : null,
                endDate: eventEndDate ? eventEndDate['target'].value : null,
                status
            }, {emitEvent: false});
            this.onChangePage({pageSize: this.pageSize, offset: 0});
            this._cd.markForCheck();
        });
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            name: null,
            startDate: null,
            endDate: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getAcademicYearsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getAcademicYearsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == AcademicYearStatus.All) {
            criteria.status = null;
        }
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.academicYears.view}/${selectedRow.id}`]);
    }

    newAcademicYear() {
        this._router.navigate([UiPath.staff.academicYears.add]);
    }

    toStatusName(status){
        return GetDisplayNameOfAcademicYearStatus(status);
    }
}
