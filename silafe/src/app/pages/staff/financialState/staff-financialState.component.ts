import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    ViewChild, 
    ElementRef,
    OnInit,
    ViewEncapsulation 
} from '@angular/core';
import { FormGroup, FormBuilder} from '@angular/forms';
import { Store } from '@ngrx/store';
import { fromEvent } from 'rxjs';
import { combineLatest } from 'rxjs/observable/combineLatest';
import { debounceTime } from 'rxjs/operators/debounceTime';
import { distinctUntilChanged } from 'rxjs/operators/distinctUntilChanged';
import { startWith } from 'rxjs/operators/startWith';
import { tap } from 'rxjs/operators/tap';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { DialogService } from '../../dialog/dialog.service';
import { MessageService } from '../../../services/message.service';
import { StaffService } from '../../../services/staff.service';
import { AcademicYear, FinancialState, Section, Cost, Class, Level, CostFrequency } from '../../../models/sila.model';
import { ExportFinance } from '../../../theme/utils/app-export';
import { ShowLoading, HideLoading } from '../../../store/actions';
import { WaitingSpinComponent } from '../../../shared/waitingspinner/waitingspin.component';

@Component({
    selector: 'app-financialState',
    templateUrl: './staff-financialState.component.html',
    styleUrls: ['./staff-financialState.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffFinancialStateComponent implements OnInit {

    @ViewChild('matricule') matricule: ElementRef;
    @ViewChild('name') name: ElementRef;
    @ViewChild('firstNames') firstNames: ElementRef;

    public form: FormGroup;
    public filterForm: FormGroup;
    public title: string;
    public loadingIndicator: boolean;
    public academicYears: Array<AcademicYear>;
    public selectedAcademicYear: AcademicYear;
    public financialStates: Array<FinancialState>;
    public sections: Array<Section>;
    public levels: Array<Level>;
    public classes: Array<Class>;
    public costs: Array<Cost>;
    public showFilterForm: boolean;
    private spinner: WaitingSpinComponent;
    private _initialized: boolean;

    public verticalOrientation: boolean;
    public horizontalOrientation: boolean;
    public chartData: Array<any>;
    public showXAxis = true;
    public showYAxis = true;
    public gradient = false;
    public showLegend = true;
    public showXAxisLabel = true;
    public xAxisLabel = 'Sections';
    public showYAxisLabel = true;
    public yAxisLabel = 'Nombre';
    public legendTitle = 'Légende';
    public colorScheme = {
        domain: ['#D22E2E', '#378D3B', '#2F3E9E', '#0096A6', '#F47B00', '#606060']
    };  
    public settings: Settings;
    
    public stateGroups = [
        {code: 'section', name: 'Section'},
        {code: 'level', name: 'Niveaux'}
    ];
    
    public orientations = [
        {code: 'vertical', name: 'Verticale'},
        {code: 'horizontal', name: 'Horizontale'}
    ];

    public states = [
        {code: 'all', name: 'Tous les états'},
        {code: 'unpaid', name: 'Impayés'},
        {code: 'paid', name: 'Payés'}
    ];

    public frequencyList = [
        {code: CostFrequency.All, name: 'Toutes les péroides'},
        {code: CostFrequency.Year, name: 'Année'},
        {code: CostFrequency.Trimester1, name: 'Trimestre 1'},
        {code: CostFrequency.Trimester2, name: 'Trimestre 2'},
        {code: CostFrequency.Trimester3, name: 'Trimestre 3'},
        {code: CostFrequency.Ponctual, name: 'Ponctuelle'}
    ];

    constructor(
        public appSettings:AppSettings,
        public fb: FormBuilder, 
        protected _cd: ChangeDetectorRef,
        protected _store: Store<any>,
        private _staffService: StaffService,
        private _messageService: MessageService,
        private _dialogService: DialogService) {
            this.spinner = new WaitingSpinComponent();
            this.title = "États financiers";
            this.settings = this.appSettings.settings; 
            this.form = this.fb.group({
                'academicYear': null,
                'stateGroup': null,
                'orientation': null
            });
            this.form.controls['stateGroup'].setValue('section');
            this.form.controls['orientation'].setValue('vertical');

            this.filterForm = this.fb.group({
                'section': null,
                'level': null,
                'selectedClass': null,
                'matricule': null,
                'name': null,
                'firstNames': null,
                'cost': null,
                'state': null,
                'frequency': null
            });
    }

    ngOnInit(){
        this._staffService.getAcademicYears()
        .subscribe((data : any) => {
            this.academicYears = data;                          
        });
        
        this._staffService.getSections().subscribe((data: any) => {
            this.sections = data;
            this.sections.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_SECTIONS')});
        });
        this._staffService.getLevels().subscribe((data : any) => {
            this.levels = data;
            this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
        });
        this._staffService.getClasses().subscribe((data: any) => {
            this.classes = data;
            this.classes.forEach(item => {
                item.name = item.fullName;
            });
            this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
        });
    }

    public onAcademicYearSelected() : void {
        this._staffService.getAcademicYear(this.form.controls['academicYear'].value)
        .subscribe((academicYear : any) => {
            this.selectedAcademicYear = academicYear;
            this._cd.markForCheck();
            this.showFilterForm = true;

            if(!this._initialized){
                combineLatest(
                    fromEvent(this.matricule.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
                    fromEvent(this.name.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
                    fromEvent(this.firstNames.nativeElement,'keyup').pipe(debounceTime(800), distinctUntilChanged(), startWith(null)),
                    this.filterForm.get('section').valueChanges.pipe(startWith(null)),
                    this.filterForm.get('level').valueChanges.pipe(startWith(null)),
                    this.filterForm.get('selectedClass').valueChanges.pipe(startWith(null)),
                    this.filterForm.get('cost').valueChanges.pipe(startWith(null)),
                    this.filterForm.get('state').valueChanges.pipe(startWith(null)),
                    this.filterForm.get('frequency').valueChanges.pipe(startWith(null))            
                )
                .subscribe((
                    [
                        eventMatricule,
                        eventName,
                        eventFirstNames,
                        section,
                        level,
                        selectedClass,
                        cost,
                        state,
                        frequency
                    ]) => {
                    this.filterForm.patchValue({
                        matricule: eventMatricule ? eventMatricule['target'].value : null,
                        name: eventName ? eventName['target'].value : null,
                        firstNames: eventFirstNames ? eventFirstNames['target'].value : null,
                        section, 
                        level, 
                        selectedClass,
                        cost,
                        state,
                        frequency
                    }, {emitEvent: false});
                    this.updateFinancialSates();
                });
                    
                this.filterForm.get('section').valueChanges.pipe(
                    startWith(null),
                    tap(sectionId => {
                        if (!sectionId || sectionId == -1) {
                            return;
                        }
                        if(sectionId == 'all'){
                            this._staffService.getLevels()
                            .subscribe((data : any) => {
                                this.filterForm.get('level').setValue(null);
                                this.levels = data;
                                this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
                            });
                            this._staffService.getClasses()
                            .subscribe((data : any) => {
                                this.filterForm.get('selectedClass').setValue(null);
                                this.classes = data;
                                this.classes.forEach(item => {
                                    item.name = item.fullName;
                                });
                                this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
                            });
                            this._staffService.getCosts()
                            .subscribe((data : any) => {
                                this.filterForm.get('cost').setValue(null);
                                this.costs = data;
                                this.costs.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_COSTS')});
                            });
                        }
                        else{
                            this._staffService.getLevelsBySection(sectionId)
                            .subscribe((data : any) => {
                                this.filterForm.get('level').setValue(null);
                                this.levels = data;
                                this.levels.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_LEVELS')});
                            });

                            this._staffService.getClassesBySection(sectionId)
                            .subscribe((data : any) => {
                                this.filterForm.get('selectedClass').setValue(null);
                                this.classes = data;
                                this.classes.forEach(item => {
                                    item.name = item.fullName;
                                });
                                this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
                            });
                            
                            this._staffService.getCostsBySection(sectionId)
                            .subscribe((data : any) => {
                                this.filterForm.get('cost').setValue(null);
                                this.costs = data;
                                this.costs.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_COSTS')});
                            });
                        }
                        this.updateFinancialSates();
                    })).subscribe();
                
                this.filterForm.get('level').valueChanges.pipe(
                    startWith(null),
                    tap(levelId => {
                        if (!levelId || levelId == -1) {
                            return;
                        }
                        if(levelId == 'all'){
                            if(this.filterForm.get('section').value == 'all'){
                                this._staffService.getClasses()
                                .subscribe((data : any) => {
                                    this.filterForm.get('selectedClass').setValue(null);
                                    this.classes = data;
                                    this.classes.forEach(item => {
                                        item.name = item.fullName;
                                    });
                                    this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
                                });
                                this._staffService.getCosts()
                                .subscribe((data : any) => {
                                    this.filterForm.get('cost').setValue(null);
                                    this.costs = data;
                                    this.costs.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_COSTS')});
                                });
                            }
                            else{
                                this._staffService.getClassesBySection(this.filterForm.get('section').value)
                                .subscribe((data : any) => {
                                    this.filterForm.get('selectedClass').setValue(null);
                                    this.classes = data;
                                    this.classes.forEach(item => {
                                        item.name = item.fullName;
                                    });
                                    this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
                                });
                                this._staffService.getCostsBySection(this.filterForm.get('section').value)
                                .subscribe((data : any) => {
                                    this.filterForm.get('cost').setValue(null);
                                    this.costs = data;
                                    this.costs.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_COSTS')});
                                });
                            }
                        }
                        else{
                            this._staffService.getClassesByLevel(levelId)
                            .subscribe((data : any) => {
                                this.filterForm.get('selectedClass').setValue(null);
                                this.classes = data;
                                this.classes.forEach(item => {
                                    item.name = item.fullName;
                                });
                                this.classes.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_CLASSES')});
                            });
                            this._staffService.getCostsByLevel(this.filterForm.get('section').value, levelId)
                            .subscribe((data : any) => {
                                this.filterForm.get('cost').setValue(null);
                                this.costs = data;
                                this.costs.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_COSTS')});
                            });
                        }
                        this.updateFinancialSates();
                    })).subscribe();
            
                this.filterForm.get('selectedClass').valueChanges.pipe(
                    startWith(null),
                    tap(classId => {
                        if (!classId || classId == -1) {
                            return;
                        }
                        this.updateFinancialSates();                
                    })).subscribe();
                
                this.updateFinancialSates();

                this._staffService.getCosts()
                .subscribe((data : any) => {
                    this.filterForm.get('cost').setValue(null);
                    this.costs = data;
                    this.costs.splice(0, 0, {id: 'all', name: this._messageService.get('ALL_COSTS')});
                });

                this._initialized = true;
            }
            this.onStateGroupSelected();
        });
    }

    public onStateGroupSelected() : void {
        if(this.form.controls['stateGroup'].value == 'section'){
            this._staffService.getSections().subscribe((data : any) => {
                this.getChartData('section', data);
                });
        }
        else if(this.form.controls['stateGroup'].value == 'level'){
            this._staffService.getLevels().subscribe((data : any) => {
                this.getChartData('level', data);
                });
        }
        this.updateFinancialSates();
    }

    public onCostSelected() : void {
        if(this.form.controls['stateGroup'].value == 'section'){
            this._staffService.getSections().subscribe((data : any) => {
                this.getChartData('section', data);
                });
        }
        else if(this.form.controls['stateGroup'].value == 'level'){
            this._staffService.getLevels().subscribe((data : any) => {
                this.getChartData('level', data);
                });
        }
        this.updateFinancialSates();
    }

    public onStateSelected() : void {
        if(this.form.controls['stateGroup'].value == 'section'){
            this._staffService.getSections().subscribe((data : any) => {
                this.getChartData('section', data);
                });
        }
        else if(this.form.controls['stateGroup'].value == 'level'){
            this._staffService.getLevels().subscribe((data : any) => {
                this.getChartData('level', data);
                });
        }
        this.updateFinancialSates();
    }

    public updateFinancialSates() : void {
        this.loadingIndicator = true;
        let matricule = this.filterForm.get('matricule').value? this.filterForm.get('matricule').value : null;
        let name = this.filterForm.get('name').value? this.filterForm.get('name').value : null;
        let firstNames = this.filterForm.get('firstNames').value? this.filterForm.get('firstNames').value : null;
        let section = this.filterForm.get('section').value && this.filterForm.get('section').value != 'all'? this.filterForm.get('section').value : null;
        let level = this.filterForm.get('level').value && this.filterForm.get('level').value != 'all'? this.filterForm.get('level').value : null;
        let selectedClass = this.filterForm.get('selectedClass').value && this.filterForm.get('selectedClass').value != 'all'? this.filterForm.get('selectedClass').value : null;
        let cost = this.filterForm.get('cost').value && this.filterForm.get('cost').value != 'all'? this.filterForm.get('cost').value : null;
        let unpaid = this.filterForm.get('state').value && this.filterForm.get('state').value == 'unpaid'? true : false;
        let paid = this.filterForm.get('state').value && this.filterForm.get('state').value == 'paid'? true : false;
        let frequency = this.filterForm.get('frequency').value && this.filterForm.get('frequency').value != 'all'? this.filterForm.get('frequency').value : null;

        let criteria = {
            acdemicYearId : this.selectedAcademicYear.id, 
            matricule : matricule, 
            name : name, 
            firstNames : firstNames, 
            section : section,
            level : level,
            class : selectedClass,
            cost : cost,
            unpaid : unpaid,
            paid : paid,
            frequency : frequency
        };

        this._staffService.getFinancialSates(criteria).subscribe((data : any) => {
            this.financialStates = data;
            this.loadingIndicator = false;
            this._cd.markForCheck();
            });
    }

    async getChartData(group : string, data : Array<any>) {
        let index = 0;
        this.spinner.startWaitingSpinner();
        if(group == 'section'){
            for (let element of data) {        
                try {
                    await this._staffService.getChartDataBySection(element.id, this.selectedAcademicYear.id)
                        .toPromise().then(
                            serie => { 
                                element.series = serie;
                                index++;
                                if(index == data.length){
                                    this.chartData = data;
                                    this.xAxisLabel = 'Sections';
                                    this.onOrientationSelected();
                                    this._cd.markForCheck();
                                }
                            });
                } catch(error) {
                    
                }
            }
        }
        else if(group == 'level'){
            for (let element of data) {        
                try {
                    await this._staffService.getChartDataByLevel(element.id, element.sectionId, this.selectedAcademicYear.id)
                        .toPromise().then(
                            serie => { 
                                element.series = serie;
                                index++;
                                if(index == data.length){
                                    this.chartData = data;
                                    this.xAxisLabel = 'Niveaux';
                                    this.onOrientationSelected();
                                    this._cd.markForCheck();
                                }
                            });
                } catch(error) {
                    
                }
            }
        }
        this.spinner.stopWaitingSpinner();
    }

    public onOrientationSelected() : void {
        if(this.form.controls['orientation'].value == 'vertical'){
            this.verticalOrientation = true;
            this.horizontalOrientation = false;
        }
        else if(this.form.controls['orientation'].value == 'horizontal'){
            this.verticalOrientation = false;
            this.horizontalOrientation = true;
        }
    }

    public onSelect(event) : void {
        
    }

    onClickExportButton():void {
       this._dialogService.openExportFinanceDialog({
           title: "Choisir les données à exporter"
           }).afterClosed().subscribe(data => {
               if (!data || !data.options) {              
                   return;
               }
               else { 
                   ExportFinance(this.financialStates, data.options);
               }
       });
    }
}
