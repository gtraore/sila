import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';

@Component({
    templateUrl: './export-finance.dialog.html',
})
export class ExportFinanceDialog {

    public form: FormGroup;
    public title: string;

    optionsFilters = [
        {
            key: 'sectionName', value: 'Section',
        },
        {
            key: 'levelName', value: 'Niveau',
        },
        {
            key: 'className', value: 'Classe',
        },
        {
            key: 'matricule', value: 'Matricule',
        },
        {
            key: 'name', value: 'Nom',
        },
        {
            key: 'firstNames', value: 'Prénoms',
        },
        {
            key: 'costName', value: 'Frais',
        },
        {
            key: 'amount', value: 'Montant (FCFA)',
        },
        {
            key: 'discount', value: 'Réduction (%)',
        },
        {
            key: 'parentAmount', value: 'Part parent (FCFA)',
        },
        {
            key: 'ambassyAmount', value: 'Part ambassade (FCFA)',
        },
        {
            key: 'debit', value: 'Reliquat (FCFA)',
        },
        {
            key: 'credit', value: 'Crédit (FCFA)',
        }
      ];
      @ViewChild('allSelected') private allSelected: MatOption;

    constructor(
        public dialogRef: MatDialogRef<ExportFinanceDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder) {

        this.title = data.title;
        this.form = this._formBuilder.group({
            'options': [null, Validators.required],
        });
    }

    ngOnInit() {
        this.form = this._formBuilder.group({
            options: new FormControl('')
        });
    }
    
    tosslePerOneOptions(all){ 
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.options.value.length==this.optionsFilters.length)
            this.allSelected.select();
    
    }
    
    toggleAllOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.options
          .patchValue([...this.optionsFilters.map(item => item.key), 0]);
      } else {
        this.form.controls.options.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['options'].value) {
            this.data.options = this.form.controls['options'].value;
            this.dialogRef.close(this.data);
        }
    }

}