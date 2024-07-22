import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffCashingsComponent } from './staff-cashings.component';
import { StaffCashingComponent } from './staff-cashing.component';

export const routes = [
    { path: '', component: StaffCashingsComponent, pathMatch: 'full' },
    { path: 'view/:id', component: StaffCashingComponent, data: { breadcrumb: 'Consultation' }    }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule,
        ReactiveFormsModule,
        SharedModule
    ],
    declarations: [
        StaffCashingsComponent,
        StaffCashingComponent,
    ]
})
export class StaffCashingsModule {}
