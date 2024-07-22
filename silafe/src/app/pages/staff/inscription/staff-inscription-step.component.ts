import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    OnInit, 
    ViewEncapsulation
} from '@angular/core';
import { FormGroup, FormBuilder } from '@angular/forms';
import { DragulaService } from 'ng2-dragula';
import { startWith } from 'rxjs/operators/startWith';
import { tap } from 'rxjs/operators/tap';
import { ISubscription } from "rxjs/Subscription";
import { StaffService } from '../../../services/';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { Class, Section, Level, Student, StudentStatus, GrantDiscount } from '../../../models/sila.model';
import { WaitingSpinComponent } from '../../../shared/waitingspinner/waitingspin.component';

const hint_text = 'Glissez ici pour affecter';
var classCapacity : number = 0;

@Component({
    selector: 'app-inscription-step',
    templateUrl: './staff-inscription-step.component.html',
    styleUrls: ['./staff-inscription.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffInscriptionStepComponent implements OnInit {

    public title: string;    
    public settings: Settings;
    public loadingIndicator: boolean;
    public form: FormGroup;
    private _emptyStudent = {name: hint_text};
    public updateInProgress: boolean;
    public selectedClass : Class;
    public sections: Array<Section>;
    public levels: Array<Level>;
    public sudentLevels: Array<Level>;
    public classesList : Array<Class>;
    public studentsToInscribeList : Array<Student>;
    public inscribedStudentsList : Array<Student>;
    private spinner: WaitingSpinComponent;
    private subscription: ISubscription;

    public statusList = [
        {code: StudentStatus.All, name: 'Tous les statuts'},
        {code: StudentStatus.ToInscribe, name: 'À inscrire'},
        {code: StudentStatus.ToReInscribe, name: 'À réinscrire'},
        {code: StudentStatus.InInscription, name: 'En inscription'}
    ];
	
    public discountList = [
        {code: GrantDiscount.All, name: 'Tous'},
        {code: GrantDiscount.Granted, name: 'Boursiers'},
        {code: GrantDiscount.Ungranted, name: 'Non Boursiers'}
    ];
  
    constructor(
        public appSettings: AppSettings, 
        protected _formBuilder: FormBuilder,
        protected _cd: ChangeDetectorRef,
        private _staffService: StaffService,
        private _dragulaService: DragulaService,
        private _dialogService: DialogService) {
            this.spinner = new WaitingSpinComponent();
            this.title = "Inscription";
            this.form = this._formBuilder.group({
                sudentLevel: null,
                matricule: null,
                status: null,
                section: null,
                level: null,
                class: null,
                name: null,
                firstNames: null,
                discount: null
            });

            _dragulaService.createGroup('inscriptionCards', {
                accepts: function(el, target, source, sibling) {
                    if (el.textContent.indexOf(hint_text) > -1) {
                        return false;
                    }
                    if (source.id != 'inscribedContent' && target.id == 'inscribedContent') {
                        let counterStudents = 0;
                        target.querySelectorAll('mat-card').forEach(t => {
                            if (t.textContent != el.textContent) {
                                counterStudents++;
                            }
                        })
                        if (counterStudents >= classCapacity) {
                            _dialogService.openInfoDialog({
                                severity: SeverityEnum.ERROR, 
                                message: "Vous avez atteint le maximum d'affectations possibles pour cette classe"
                            });
                            return false;
                        }
                    }
                    return true;
                }
            });

            this.subscription = this._dragulaService.dropModel('inscriptionCards').subscribe(({ sourceModel, targetModel, target, source }) => {
                
                if (source.id == 'inscribedContent' && target.id != 'inscribedContent') {
                    if (sourceModel.length == 0) {
                        sourceModel.push(this._emptyStudent);
                    }
                }
                if (source.id != 'inscribedContent' && target.id == 'inscribedContent') {
                    const index: number = targetModel.indexOf(this._emptyStudent);
                    if (index !== -1) {
                        targetModel.splice(index, 1);
                    }
                }
            });
    }

    ngOnInit() {
        this._initializeInscription();
    }

    ngOnDestroy() {
        this.subscription.unsubscribe();
        this._dragulaService.destroy('inscriptionCards');
    }

    private _initializeInscription(): void {
        this._staffService.getSections().subscribe((data : any) => {
                this.sections = data;
            });

        this.form.get('class').valueChanges.pipe(
            startWith(null),
            tap(classId => {
                if (!classId || classId == -1) {
                    return;
                }
                this._staffService.getClass(classId)
                    .subscribe((data : any) => {
                        this.selectedClass = data; 
                        this._staffService.getSudentLevels(this.selectedClass.levelId)
                            .subscribe((levels : any) => {
                                this.sudentLevels = levels; 
                                this.form.controls['sudentLevel'].setValue(this.selectedClass.levelId);
                                classCapacity = this.selectedClass.capacity;
                                this.onFilterSelected();
                            });
                    });
            })
        ).subscribe();
    }

    public updateInscription(): void {
        let inscribedList : string = "";
        let uninscribedList : string = "";

        if(this.inscribedStudentsList){
            this.inscribedStudentsList.forEach((student, index) => {
                if (student.id) {
                    inscribedList += index + ":" + student.id + ";";
                }
            });
        }

        if(this.studentsToInscribeList){
            this.studentsToInscribeList.forEach((student, index) => {
                if (student.id) {
                    uninscribedList += index + ":" + student.id + ";";
                }
            });
        }
        
        this.updateInProgress = true;
        this._staffService.updateInscriptionsInClass(this.selectedClass.id, inscribedList, uninscribedList)
            .subscribe((answer : any) => {
                if(answer && answer['message']){
                    this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: answer['message']});
                } else {
                    this._dialogService.openInfoDialog({
                        severity: SeverityEnum.INFO, 
                        message: "Modifications enregistrées avec succès."
                    });
                }
            })
            .add(() => this.updateInProgress = false);
    }

    public onFilterSelected(){

        let criteria = {
            matricule : null,
            status : null,
            section : null,
            level : null,
            name: null,
            firstNames: null,
            discount: null
        };

    if(this.form.controls['matricule'].value)
        criteria.matricule = this.form.controls['matricule'].value;

    if(this.form.controls['name'].value)
        criteria.name = this.form.controls['name'].value;

    if(this.form.controls['firstNames'].value)
        criteria.firstNames = this.form.controls['firstNames'].value;

    if(this.form.controls['status'].value && this.form.controls['status'].value != 'all')
        criteria.status = this.form.controls['status'].value;

    if(this.form.controls['section'].value && this.form.controls['section'].value != 'all')
        criteria.section = this.form.controls['section'].value;

    if(this.form.controls['sudentLevel'].value && this.form.controls['sudentLevel'].value != 'all')
        criteria.level = this.form.controls['sudentLevel'].value;

    if(this.form.controls['discount'].value && this.form.controls['discount'].value != 'all')
        criteria.discount = this.form.controls['discount'].value;

        this.spinner.startWaitingSpinner();
        this._staffService.getInscriptionsInClass(this.selectedClass.id, criteria)
        .subscribe((inscribedStudents : any) => {
            this.inscribedStudentsList = inscribedStudents; 
            if (this.inscribedStudentsList.length == 0) {
                this.inscribedStudentsList.push(this._emptyStudent);
            }
            
            this._staffService.getStudentsToInscribeList(criteria).subscribe((studentsToInscribe : any) => {
                this.studentsToInscribeList = studentsToInscribe;
                this._cd.markForCheck();
            }).add(() => this.spinner.stopWaitingSpinner());
        });
    }

    public onSectionSelected(){
        if(this.form.controls['section'].value){
            this._staffService.getLevelsBySection(this.form.controls['section'].value)
            .subscribe((data : any) => {
                this.levels = data;
                this._cd.markForCheck();
            });
            this._staffService.getClassesBySection(this.form.controls['section'].value)
            .subscribe((data : any) => {
                this.form.controls['class'].setValue(null);
                this.selectedClass = null;
                this.classesList = data;
                this._cd.markForCheck();
            });
        }
    }

    public onLevelSelected(){
        if(this.form.controls['level'].value){
            this._staffService.getClassesByLevel(this.form.controls['level'].value)
            .subscribe((data : any) => {
                this.form.controls['class'].setValue(null);
                this.selectedClass = null;
                this.classesList = data;
                this._cd.markForCheck();
            });
        }
    }
}