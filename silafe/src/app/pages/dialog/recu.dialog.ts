import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';
import { Cost } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './recu.dialog.html',
})
export class RecuDialog {

    @ViewChild('allSelected') private allSelected: MatOption;

    public form: FormGroup;
    public title: string;
    public studentID: string;
    public isCreation: boolean;
    public costsList: Array<Cost>;  

    constructor(
        public dialogRef: MatDialogRef<RecuDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder,
        private _staffService: StaffService) {

        this.title = data.title;
        this.studentID = data.id;

        this.form = this._formBuilder.group({
            'recuOptions': [null, Validators.required],
        });

        this._staffService.getStudentCosts(this.studentID)
            .subscribe((data : any) => {
                this.costsList = data;
        });

    }

    ngOnInit() {
        this.form = this._formBuilder.group({
            recuOptions: new FormControl('')
        });
    }

    tosslePerOneRecuOptions(all){
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.recuOptions.value.length==this.costsList.length)
            this.allSelected.select();
    }
    
    toggleAllRecuOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.recuOptions
          .patchValue([...this.costsList.map(item => item.id), 0]);
      } else {
        this.form.controls.recuOptions.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['recuOptions'].value) {
            this.data.recuOptions = this.form.controls['recuOptions'].value;
            this.dialogRef.close(this.data);
        }
    }

}