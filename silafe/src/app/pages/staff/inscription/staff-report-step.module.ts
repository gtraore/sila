import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { NgxChartsModule } from '@swimlane/ngx-charts';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffReportStepComponent } from './staff-report-step.component';

export const routes = [
    { path: '', component: StaffReportStepComponent, pathMatch: 'full' }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule,
        ReactiveFormsModule,
		NgxChartsModule,
        SharedModule
    ],
    declarations: [
        StaffReportStepComponent
    ]
})
export class StaffReportStepModule {}
