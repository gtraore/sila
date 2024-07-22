import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';
import { Class } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './export-classe.dialog.html',
})
export class ExportClasseDialog {

    public form: FormGroup;
    public classes: Array<Class>;
    public title: string;
    public classeId: string;

    classeOptionsFilters = [
        {
            key: 'name', value: 'Nom',
        },
        {
            key: 'description', value: 'Description',
        },
        {
            key: 'capacity', value: 'Capacité',
        },
        {
            key: 'status', value: 'Statut',
        }
      ];
      @ViewChild('allSelected') private allSelected: MatOption;

    constructor(
        public dialogRef: MatDialogRef<ExportClasseDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        this.classes = data.classes;
        this.form = this._formBuilder.group({
            'classeOptions': [null, Validators.required],
        });
    }


    ngOnInit() {
        this.form = this._formBuilder.group({
            classeOptions: new FormControl('')
        });
    }
    
    tosslePerOneClasseOptions(all){ 
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.classeOptions.value.length==this.classeOptionsFilters.length)
            this.allSelected.select();
    
    }
    
    toggleAllClasseOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.classeOptions
          .patchValue([...this.classeOptionsFilters.map(item => item.key), 0]);
      } else {
        this.form.controls.classeOptions.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['classeOptions'].value) {
            this.data.classeOptions = this.form.controls['classeOptions'].value;
            this.dialogRef.close(this.data);
        }
    }

}