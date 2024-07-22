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
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { Router } from '@angular/router';
import { StaffService } from '../../../services/staff.service';
import { AuthService } from '../../../services/auth.service';
import { TeacherStatus, 
    TeacherMobility, 
    TeacherDiscipline, 
    GetDisplayNameOfTeacherDiscipline, 
    GetDisplayNameOfTeacherMobility 
} from '../../../models/sila.model';
import { UiPath } from '../../ui-path';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';

@Component({
    templateUrl: './staff-teachers.component.html',
    providers: [ StaffService ] ,
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffTeachersComponent extends BaseTableComponent {
    
    @ViewChild('name') name: ElementRef;
    @ViewChild('firstNames') firstNames: ElementRef;
    public settings: Settings;
    public title: string;
    public loadingIndicator: boolean = true;
    public sections: Array<any>;
    public levels: Array<any>;
    public isAdmin : boolean = false;

    public mobilityList = [
        {code: TeacherMobility.All, name: 'Toutes les mobilités'},
        {code: TeacherMobility.Mobile, name: 'Mobile'},
        {code: TeacherMobility.NotMobile, name: 'Pas mobile'}
    ];

    public disciplineList = [
        {code: TeacherDiscipline.All, name: 'Toutes les disciplines'},
        {code: TeacherDiscipline.Histoiry, name: 'Histoire'},
        {code: TeacherDiscipline.Maths, name: 'Mathématique'},
        {code: TeacherDiscipline.French, name: 'Français'},
        {code: TeacherDiscipline.English, name: 'Anglais'},
        {code: TeacherDiscipline.Arts, name: 'Arts'},
        {code: TeacherDiscipline.Physic, name: 'Physique'},
        {code: TeacherDiscipline.General, name: 'Général'}
    ];

    public statusList = [
        {code: TeacherStatus.All, name: 'Tous les statuts'},
        {code: TeacherStatus.Active, name: 'Actif'},
        {code: TeacherStatus.Inactive, name: 'Inactif'}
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
        this.title = "Professeurs";
    }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isAdministrator() || this._authService.isSystem()){
          this.isAdmin = true;
        }

        this._staffService.getSections().subscribe((data: any) => {
            this.sections = data;
            this.sections.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_SECTIONS')});
        });
        
        this._staffService.getLevels().subscribe((data : any) => {
            this.levels = data;
            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
        });
		
        combineLatest(
            fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            fromEvent(this.firstNames.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
            this.searchForm.get('section').valueChanges.pipe(startWith(null)),
            this.searchForm.get('level').valueChanges.pipe(startWith(null)),
            this.searchForm.get('mobility').valueChanges.pipe(startWith(null)),
            this.searchForm.get('discipline').valueChanges.pipe(startWith(null)),
            this.searchForm.get('status').valueChanges.pipe(startWith(null))
        )
        .subscribe((
            [
                eventName,
                eventFirstNames,
                section,
                level,
                mobility,
                discipline,
                status
            ]) => {
            this.searchForm.patchValue({
                name: eventName ? eventName['target'].value : null,
                firstNames: eventFirstNames ? eventFirstNames['target'].value : null,
                section,
                level,
                mobility,
                discipline,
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
            name: null,
            firstNames: null,
            section: null,
            level: null,
            mobility: null,
            discipline: null,
            status: null
        });
    }

    protected _search(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getTeachersListFiltered(criteria);
    }

    protected _count(criteria: any): Observable<any> {
        this._setCriteriaEmptyWhenSelectAll(criteria);
        return this._staffService.getTeachersNumberFiltered(criteria); 
    }

    private _setCriteriaEmptyWhenSelectAll(criteria: any) {
        if (criteria.status == TeacherStatus.All) {
            criteria.status = null;
        }
        if (criteria.mobility == TeacherMobility.All) {
            criteria.mobility = null;
        }
        if (criteria.discipline == TeacherDiscipline.All) {
            criteria.discipline = null;
        }
        if (criteria.section == 'all') {
            criteria.section = null;
        }
        if (criteria.level == 'all') {
            criteria.level = null;
        }
    }

    open(selectedRow) {
        this._router.navigate([`${UiPath.staff.teachers.view}/${selectedRow.id}`]);
    }

    delete(selectedRow) {
        this._dialogService.openConfirmPasswordDialog({ 
            title: "Confirmation de suppression",
            message: "Veuillez confimer avec votre mot de passe"
         }).afterClosed().subscribe(result => {
                if (result && result.actualPassword && this._authService.getUserId()) {
                    this._staffService.deleteTeacher(this._authService.getUserId(), result.actualPassword, selectedRow.id)
                    .subscribe((data:any) => {
                        if (data && data['message']) {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: data['message']});
                        } else {
                            this._dialogService.openInfoDialog({severity: SeverityEnum.INFO, message: "Professeur supprimé avec succès"});
                            this.onChangePage({pageSize: this.pageSize, offset: 0});
                            this._cd.markForCheck();
                        }
                    });
                }
            });
    }

    newTeacher() {
        this._router.navigate([UiPath.staff.teachers.add]);
    }

    public toDisciplineName(discipline) {
        return GetDisplayNameOfTeacherDiscipline(discipline);
    }

    public toMobilityName(mobility) {
        return GetDisplayNameOfTeacherMobility(mobility);
    }
}
