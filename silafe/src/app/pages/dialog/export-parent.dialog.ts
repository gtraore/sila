import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';
import { Parent } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './export-parent.dialog.html',
})
export class ExportParentDialog {

    public form: FormGroup;
    public parents: Array<Parent>;
    public title: string;
    public parentId: string;

    parentOptionsFilters = [
        {
            key: 'name', value: 'Nom',
        },
        {
            key: 'firstNames', value: 'Prénoms',
        },
        {
            key: 'nationality', value: 'Nationalité',
        },
        {
            key: 'occupation', value: 'Profession',
        },
        {
            key: 'address', value: 'Adresse',
        },
        {
            key: 'mobilePhone', value: 'Tél portable',
        },
        {
            key: 'homePhone', value: 'Tél fixe',
        },
        {
            key: 'email', value: 'Email',
        },
        {
            key: 'status', value: 'Statut',
        }
      ];
      @ViewChild('allSelected') private allSelected: MatOption;

    constructor(
        public dialogRef: MatDialogRef<ExportParentDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        this.parents = data.parents;
        this.form = this._formBuilder.group({
            'parentOptions': [null, Validators.required],
        });
    }


    ngOnInit() {
        this.form = this._formBuilder.group({
            parentOptions: new FormControl('')
        });
    }
    
    tosslePerOneParentOptions(all){ 
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.parentOptions.value.length==this.parentOptionsFilters.length)
            this.allSelected.select();
    
    }
    
    toggleAllParentOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.parentOptions
          .patchValue([...this.parentOptionsFilters.map(item => item.key), 0]);
      } else {
        this.form.controls.parentOptions.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['parentOptions'].value) {
            this.data.parentOptions = this.form.controls['parentOptions'].value;
            this.dialogRef.close(this.data);
        }
    }

}