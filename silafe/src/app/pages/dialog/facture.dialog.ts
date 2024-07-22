import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';
import { Cost } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './facture.dialog.html',
})
export class FactureDialog {

    @ViewChild('allSelected') private allSelected: MatOption;
    
    public form: FormGroup;
    public title: string;
    public studentID: string;
    public isCreation: boolean;
    public costsList: Array<Cost>;  

    constructor(
        public dialogRef: MatDialogRef<FactureDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder,
        private _staffService: StaffService) {

        this.title = data.title;
        this.studentID = data.id;

        this.form = this._formBuilder.group({
            'factureOptions': [null, Validators.required],
        });
//getCostsForStudent(selectedCostList, this._model.id)
        this._staffService.getStudentCosts(this.studentID)
            .subscribe((data : any) => {
                this.costsList = data;
        });

    }

    ngOnInit() {
        this.form = this._formBuilder.group({
            factureOptions: new FormControl('')
        });
    }

    tosslePerOneFactureOptions(all){
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.factureOptions.value.length==this.costsList.length)
            this.allSelected.select();
    }
    
    toggleAllFactureOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.factureOptions
          .patchValue([...this.costsList.map(item => item.id), 0]);
      } else {
        this.form.controls.factureOptions.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['factureOptions'].value) {
            this.data.factureOptions = this.form.controls['factureOptions'].value;
            this.dialogRef.close(this.data);
        }
    }

}