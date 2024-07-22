import { 
    ChangeDetectionStrategy,
    ChangeDetectorRef,
    Component, 
    ViewChild, 
    OnInit,
    ViewEncapsulation
} from '@angular/core';
import { FormGroup, FormBuilder } from '@angular/forms';
import { MatOption } from '@angular/material';
import { ActivatedRoute } from '@angular/router';
import { StaffService } from '../../../services/';
import { Student, Cost, AcademicYear, Transaction, GetDisplayNameOfCostType, GetDisplayNameOfTransactionMode } from '../../../models/sila.model';

@Component({
    selector: 'staff-studentFinance',
    templateUrl: './staff-studentFinance.component.html',
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffStudentFinanceComponent implements OnInit {

    @ViewChild('allSelected') allSelected: MatOption;

    public form: FormGroup;
    public title: string;
    public selectedAcademicYear: string;
    public selectedStudentId: string;
    public academicYears: Array<AcademicYear>;
    public studentSelected: boolean;
    public costSelected: boolean;
    public costsList: Array<Cost>;
    public transactionsList: Array<Transaction>;
    public selectedStudent: Student;
    public selectedCosts: Array<Cost>;
    public selectedCostIds: Array<string>;
    public subtotal :number = 0;
    
    constructor(
        protected _formBuilder: FormBuilder,
        protected _cd: ChangeDetectorRef,
        private _staffService: StaffService,
        private _route: ActivatedRoute) {
            this.title = "Historique financier";
            this.form = this._formBuilder.group({
                academicYear: null,
                costs: null
            });
            this.subtotal = 0;
            this.selectedCosts = new Array<Cost>();
            this.selectedCostIds = new Array<string>();
        }

    ngOnInit() {
        this._staffService.getAcademicYears()
        .subscribe((data : any) => {
            this.academicYears = data;                          
        });
        this._route.params.subscribe(params => {
            this.selectedStudentId = params['id'];
            this._staffService.getStudent(this.selectedStudentId)
            .subscribe((data : any) =>{
                this.selectedStudent = data;
                this.title = this.selectedStudent.matricule;
                this._staffService.getStudentTransactions(this.selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                    this.transactionsList = data;
                    this.studentSelected = true;
                    this._cd.markForCheck();
                });
                this._cd.markForCheck();
            });
            this._staffService.getStudentCosts(this.selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                this.costsList = data;
                this._cd.markForCheck();
            });
        });
    }

    public onCostsSelected(){
      this.costSelected = false;
      this.subtotal = 0;
      this.selectedCosts = new Array<Cost>();
      this.selectedCostIds = new Array<string>();
      
      if(this.form.controls['costs'].value && this.form.controls['costs'].value.length > 0){
          this.getCostsForStudent();
      }
    }

    async getCostsForStudent() {
        for (let costId of this.form.controls['costs'].value) {
            if(costId != "0"){
                await this._staffService.getCostForStudent(costId, this.selectedStudent.id)
                .subscribe((data : any) =>{
                    if(!this.selectedCostIds.includes(costId)){
                        this.selectedCostIds.push(costId);
                        this.selectedCosts.push(data);
                        this.subtotal += +data.debit;
                    }
                });
            }
        }
        this.costSelected = true;
    }

    public togglePerOneFraisOptions(all){
        if (this.allSelected.selected) {  
            this.allSelected.deselect();
            this.onCostsSelected();
            return false;
        }
        if(this.form.controls['costs'].value.length==this.costsList.length)
            this.allSelected.select();
        this.onCostsSelected();
    }
    
    public toggleAllFraisOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls['costs']
          .patchValue([...this.costsList.map(item => item.id), 0]);
          this.onCostsSelected();
      } else {
        this.costSelected = false;
        this.subtotal = 0;
        this.selectedCosts = new Array<Cost>();
        this.selectedCostIds = new Array<string>();
        this.form.controls['costs'].patchValue([]);
      }
    }

    public toMatched(matched) {
        return matched == 1 ? 'Apparié' : 'Non apparié';
    }

    public toCostTypeName(costType) {
        return GetDisplayNameOfCostType(costType);
    }

    public toTransactionMode(transactionMode) {
        return GetDisplayNameOfTransactionMode(transactionMode);
    }

    public onAcademicYearSelected() : void {
	    this.selectedAcademicYear = this.form.controls['academicYear'].value;

        if(this.selectedStudentId){
            this._staffService.getStudentTransactions(this.selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                this.transactionsList = data;
                this._cd.markForCheck();
            });
            
            this._staffService.getStudentCosts(this.selectedStudentId, this.selectedAcademicYear).subscribe((data: any) => {
                this.costsList = data;
                this.form.controls['costs'].setValue(null);
                this.onCostsSelected();
                this._cd.markForCheck();
            });
        }
    }
}
