import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { RetrievePasswordComponent } from './retrieve-password.component';

@NgModule({
    imports: [
        CommonModule,
        RouterModule,
        FormsModule, 
        ReactiveFormsModule,
        SharedModule
    ],
    exports: [
        RetrievePasswordComponent
    ],
    declarations: [
        RetrievePasswordComponent
    ]
})
export class RetrievePasswordModule { }