import { Component, Inject, ViewChild } from '@angular/core';
import { MatDialogRef, MAT_DIALOG_DATA, MatOption } from '@angular/material';
import { FormGroup, FormBuilder, Validators, FormControl } from '@angular/forms';
import { Cashing } from '../../models/sila.model';
import { StaffService } from '../../services/staff.service';

@Component({
    templateUrl: './export-cashing.dialog.html',
})
export class ExportCashingDialog {

    public form: FormGroup;
    public cashings: Array<Cashing>;
    public title: string;
    public cashingId: string;

    cashingOptionsFilters = [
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
            key: 'matched', value: 'Rapprochement',
        },
        {
            key: 'yearNumber', value: 'Numéro interne',
        },
        {
            key: 'externalReference', value: 'Référence externe',
        },
        {
            key: 'referenceDate', value: 'Date de référence',
        },
        {
            key: 'paymentType', value: 'Type de paiement',
        },
        {
            key: 'amount', value: 'Montant',
        }
      ];
      @ViewChild('allSelected') private allSelected: MatOption;

    constructor(
        public dialogRef: MatDialogRef<ExportCashingDialog>,
        @Inject(MAT_DIALOG_DATA) public data: any, 
        private _formBuilder: FormBuilder, 
        private _staffService: StaffService) {

        this.title = data.title;

        this.cashings = data.cashings;
        this.form = this._formBuilder.group({
            'cashingOptions': [null, Validators.required],
        });
    }


    ngOnInit() {
        this.form = this._formBuilder.group({
            cashingOptions: new FormControl('')
        });
    }
    
    tosslePerOneCashingOptions(all){ 
       if (this.allSelected.selected) {  
            this.allSelected.deselect();
            return false;
        }
      if(this.form.controls.cashingOptions.value.length==this.cashingOptionsFilters.length)
            this.allSelected.select();
    
    }
    
    toggleAllCashingOptionsSelection(){
      if (this.allSelected.selected) {
        this.form.controls.cashingOptions
          .patchValue([...this.cashingOptionsFilters.map(item => item.key), 0]);
      } else {
        this.form.controls.cashingOptions.patchValue([]);
      }
    }

    onClose(): void {
        this.dialogRef.close();
    }

    public onConfirm(): void {
        if (this.form.valid && this.form.controls['cashingOptions'].value) {
            this.data.cashingOptions = this.form.controls['cashingOptions'].value;
            this.dialogRef.close(this.data);
        }
    }

}