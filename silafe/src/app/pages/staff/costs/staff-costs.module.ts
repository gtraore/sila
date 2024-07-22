import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffCostsComponent } from './staff-costs.component';
import { StaffCostComponent } from './staff-cost.component';

export const routes = [
    { path: '', component: StaffCostsComponent, pathMatch: 'full' },
    { path: 'new', component: StaffCostComponent, data: { breadcrumb: 'Nouveau' }    },
    { path: 'view/:id', component: StaffCostComponent, data: { breadcrumb: 'Consultation' }    }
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
        StaffCostsComponent,
        StaffCostComponent,
    ]
})
export class StaffCostsModule {}
