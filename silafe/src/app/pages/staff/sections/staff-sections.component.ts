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
import { SectionStatus } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-sections.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffSectionsComponent extends BaseTableComponent {
    
    @ViewChild('name') name: ElementRef;
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;

    public statusList = [
        {code: SectionStatus.All, name: 'Tous les statuts'},
        {code: SectionStatus.Active, name: 'Actif'},
        {code: SectionStatus.Inactive, name: 'Inactif'}
    ];

    constructor(
        public appSettings: AppSettings, 
        protected _cd: ChangeDetectorRef,
        private _router: Router, 
        protected _formBuilder: FormBuilder,
        private _staffService: StaffService) {
            super(_formBuilder, _cd);
        this.settings = this.appSettings.settings;
        this.title = "Sections";
    }

    ngOnInit() {
        combineLatest(
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventName,
                status
            ]) => {
            this.searchForm.patchValue({
                name: eventName ? eventName['target'].value : null,
                status
            }, {emitEvent: false});
            this.onChangePage({pageSize: this.pageSize, offset: 0});
            this._cd.markForCheck();
        });
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            name: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getSectionsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getSectionsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == SectionStatus.All) {
            criteria.status = null;
        }
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.sections.view}/${selectedRow.id}`]);
    }

    newSection() {
        this._router.navigate([UiPath.staff.sections.add]);
    }
}
