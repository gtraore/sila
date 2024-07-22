import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    OnInit, 
    ViewEncapsulation 
} from '@angular/core';
import { FormGroup, FormBuilder } from '@angular/forms';
import { DragulaService } from 'ng2-dragula';
import { StaffService } from '../../../services/';
import { AuthService } from '../../../services/auth.service';
import { AppSettings } from '../../../app.settings';
import { Settings } from '../../../app.settings.model';
import { DialogService, SeverityEnum } from '../../dialog/dialog.service';
import { Cost, Section, Level, Student, StudentStatus, GrantDiscount } from '../../../models/sila.model';
import { WaitingSpinComponent } from '../../../shared/waitingspinner/waitingspin.component';

const hint_text = 'Glissez ici pour abonner';

@Component({
    selector: 'app-subscription-step',
    templateUrl: './staff-subscription-step.component.html',
    styleUrls: ['./staff-inscription.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffSubscriptionStepComponent implements OnInit {

    public title: string;    
    public settings: Settings;
    public loadingIndicator: boolean;
    public form: FormGroup;
    public updateInProgress: boolean;
    public selectedCost : Cost;
    public sections: Array<Section>;
    public levels: Array<Level>;
    public costsList : Array<Cost>;
    public students : Array<Student>;
    public studentsToSubscribeList : Array<Student>;
    public subscribedStudentsList : Array<Student>;
    public isAdminOrFinancial : boolean = false;
    private spinner: WaitingSpinComponent;

    public statusList = [
        {code: StudentStatus.All, name: 'Tous les statuts'},
        {code: StudentStatus.ToInscribe, name: 'À inscrire'},
        {code: StudentStatus.Inscribed, name: 'Inscrit'},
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
        private _authService: AuthService,
        private _staffService: StaffService,
        private _dragulaService: DragulaService,
        private _dialogService: DialogService) {
            this.spinner = new WaitingSpinComponent();
            this.title = "Abonnement";
            this.form = this._formBuilder.group({
                matricule: null,
                status: null,
                section: null,
                level: null,
                cost: null,
                name: null,
                firstNames: null,
                discount: null
            });

            _dragulaService.createGroup('subscritptionCards', {});
    }

    ngOnInit() {
        if(this._authService.isManager() || this._authService.isFinancial()){
          this.isAdminOrFinancial = true;
        }
        this._initializeSubscritption();
    }

    ngOnDestroy() {
        this._dragulaService.destroy('subscritptionCards');
    }

    private _initializeSubscritption(): void {
        this._staffService.getSections().subscribe((data : any) => {
                this.sections = data;
            });
    }

    public updateSubscritption(): void {
        let subscribedList : string = "";
        let unsubscribedList : string = "";
        if(this.students){
            this.students.forEach((student, index) => {
                if (student.id && student.subscribed) {
                    subscribedList += index + ":" + student.id + ":" + student.totalAmount + ":" + student.reduction + ";";
                }
                else if (student.id && !student.subscribed) {
                    unsubscribedList += index + ":" + student.id + ":" + student.totalAmount + ":" + student.reduction + ";";
                }
            });
        }

        this.updateInProgress = true;
        this._staffService.updateSubscritptionsInCost(this.selectedCost.id, subscribedList, unsubscribedList)
            .subscribe((answer : any) => {
                if(answer && answer['message']){
                    this._dialogService.openInfoDialog({severity: SeverityEnum.ERROR, message: answer['message']});
                } else {
                    this._dialogService.openInfoDialog({
                        severity: SeverityEnum.INFO, 
                        message: "Modifications enregistrées avec succès."
                    });
                }
                this.onFilterSelected();
            })
            .add(() => this.updateInProgress = false);
    }

    public onFilterSelected(){
        if(this.selectedCost){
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
    
            if(this.form.controls['level'].value && this.form.controls['level'].value != 'all')
                criteria.level = this.form.controls['level'].value;
    
            if(this.form.controls['discount'].value && this.form.controls['discount'].value != 'all')
                criteria.discount = this.form.controls['discount'].value;
    
            this.spinner.startWaitingSpinner();
            this._staffService.getSubscriptionsInCost(this.selectedCost.id, criteria)
                .subscribe((subscribedStudents : any) => {
                    this.subscribedStudentsList = subscribedStudents;
                    this._staffService.getStudentsToSubscribeList(this.selectedCost.id, criteria).subscribe((studentsToSubscribe : any) => {
                        this.studentsToSubscribeList = studentsToSubscribe;
                        this.students = new Array();
                        this.subscribedStudentsList.forEach(student => {
                            student.subscribed = true;
                            this.students.push(student);
                        });
                        this.studentsToSubscribeList.forEach(student => {
                            student.subscribed = false;
                            this.students.push(student);
                        });
                        this._cd.markForCheck();
                    });
                }).add(() => this.spinner.stopWaitingSpinner());
        }
    }

    public onSectionSelected(){
        if(this.form.controls['section'].value){
            this._staffService.getLevelsBySection(this.form.controls['section'].value)
            .subscribe((data : any) => {
                this.levels = data;
                this._cd.markForCheck();
            });
            this._staffService.getCostsBySection(this.form.controls['section'].value)
            .subscribe((data : any) => {
                this.form.controls['cost'].setValue(null);
                this.selectedCost = null;
                this.costsList = data;
                this._cd.markForCheck();
            });
        }
    }

    public onLevelSelected(){
        if(this.form.controls['level'].value){
            this._staffService.getCostsByLevel(this.form.controls['section'].value, this.form.controls['level'].value)
            .subscribe((data : any) => {
                this.form.controls['cost'].setValue(null);
                this.selectedCost = null;
                this.costsList = data;
                this._cd.markForCheck();
            });
        }
    }

    public onCostSelected(){
        let costId = this.form.controls['cost'].value;

        if (!costId || costId == -1) {
            return;
        }
        
        this._staffService.getCost(costId)
            .subscribe((data : any) => {
                this.selectedCost = data;
                this.onFilterSelected();
            });
    }
}