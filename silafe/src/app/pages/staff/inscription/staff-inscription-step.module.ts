import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffInscriptionStepComponent } from './staff-inscription-step.component';
import { DragulaModule } from 'ng2-dragula';

export const routes = [{ path: '', component: StaffInscriptionStepComponent, pathMatch: 'full' }];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        DragulaModule.forRoot(),
        FormsModule,
        ReactiveFormsModule,
        SharedModule
    ],
    declarations: [
        StaffInscriptionStepComponent
    ]
})
export class StaffInscriptionStepModule {}
