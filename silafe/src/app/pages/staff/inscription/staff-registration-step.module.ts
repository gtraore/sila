import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffRegistrationStepComponent } from './staff-registration-step.component';
import { StudentComponent } from '../students/staff-student.component';

export const routes = [
    { path: '', component: StaffRegistrationStepComponent, pathMatch: 'full' },
    { path: 'new', component: StudentComponent, data: { breadcrumb: 'Nouveau' }    },
    { path: 'view/:id', component: StudentComponent, data: { breadcrumb: 'Consultation' }    }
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
        StaffRegistrationStepComponent
    ]
})
export class StaffRegistrationStepModule {}
