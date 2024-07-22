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
import { ClassStatus } from '../../../models/sila.model';
import { UiPath } from '../../ui-path';

@Component({
    templateUrl: './staff-classes.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffClassesComponent extends BaseTableComponent {
    
    @ViewChild('name') name: ElementRef;
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;
    public academicYears: Array<any>;
    public teachers: Array<any>;
    public levels: Array<any>;

    public statusList = [
        {code: ClassStatus.All, name: 'Tous les statuts'},
        {code: ClassStatus.Active, name: 'Actif'},
        {code: ClassStatus.Inactive, name: 'Inactif'}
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
        this.title = "Classes";
    }

    ngOnInit() {
        this._staffService.getAcademicYears().subscribe((data: any) => {
            this.academicYears = data;
            this.academicYears.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_YEARS')});
        });
        this._staffService.getTeachers().subscribe((data: any) => {
            this.teachers = data;
            this.teachers.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_TEACHERS')});
        });
        this._staffService.getLevels().subscribe((data: any) => {
            this.levels = data;
            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
        });
		
        combineLatest(
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('academicYear').valueChanges.pipe(startWith(null)),
            this.searchForm.get('teacher').valueChanges.pipe(startWith(null)),
            this.searchForm.get('level').valueChanges.pipe(startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventName,
                academicYear,
                teacher,
                level,
                status
            ]) => {
            this.searchForm.patchValue({
                name: eventName ? eventName['target'].value : null,
                academicYear,
                teacher,
                level,
                status
            }, {emitEvent: false});
            this.onChangePage({pageSize: this.pageSize, offset: 0});
            this._cd.markForCheck();
        });
    }

    protected _createSearchForm() {
        this.searchForm = this._formBuilder.group({
            name: null,
            academicYear: null,
            teacher: null,
            level: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getClassesListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getClassesNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == ClassStatus.All) {
            criteria.status = null;
        }
        if (criteria.academicYear == 'all') {
            criteria.academicYear = null;
        }
        if (criteria.teacher == 'all') {
            criteria.teacher = null;
        }
        if (criteria.level == 'all') {
            criteria.level = null;
        }
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.classes.view}/${selectedRow.id}`]);
    }

    newClass() {
        this._router.navigate([UiPath.staff.classes.add]);
    }
}
