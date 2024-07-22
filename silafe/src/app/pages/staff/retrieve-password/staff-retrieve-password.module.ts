import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { RetrievePasswordModule } from '../../common/retrieve-password/retrieve-password.module';
import { StaffRetrievePasswordComponent } from './staff-retrieve-password.component';

export const routes = [
    { path: '', component: StaffRetrievePasswordComponent, pathMatch: 'full' }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule, 
        ReactiveFormsModule,
        SharedModule,
        RetrievePasswordModule
    ],
    declarations: [
        StaffRetrievePasswordComponent
    ]
})
export class StaffRetrievePasswordModule { }