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
import { MessageService } from '../../../services/message.service';
import { BaseTableComponent } from '../../common/base-table.component';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { Router } from '@angular/router';
import { StaffService } from '../../../services/staff.service';
import { LevelStatus } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-levels.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffLevelsComponent extends BaseTableComponent {
    
    @ViewChild('name') name: ElementRef;
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;
    public sections: Array<any>;

    public statusList = [
        {code: LevelStatus.All, name: 'Tous les statuts'},
        {code: LevelStatus.Active, name: 'Actif'},
        {code: LevelStatus.Inactive, name: 'Inactif'}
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
        this.title = "Niveaux";
    }

    ngOnInit() {
        this._staffService.getSections().subscribe((data: any) => {
            this.sections = data;
            this.sections.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_SECTIONS')});
        });
		
        combineLatest(
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('section').valueChanges.pipe(startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventName,
                section,
                status
            ]) => {
            this.searchForm.patchValue({
                name: eventName ? eventName['target'].value : null,
                section,
                status
            }, {emitEvent: false});
            this.onChangePage({pageSize: this.pageSize, offset: 0});
            this._cd.markForCheck();
        });
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            name: null,
            section: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getLevelsListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getLevelsNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == LevelStatus.All) {
            criteria.status = null;
        }
        if (criteria.section == 'all') {
            criteria.section = null;
        }
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.levels.view}/${selectedRow.id}`]);
    }

    newLevel() {
        this._router.navigate([UiPath.staff.levels.add]);
    }
}
