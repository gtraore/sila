import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { StaffSubscriptionStepComponent } from './staff-subscription-step.component';
import { DragulaModule } from 'ng2-dragula';

export const routes = [{ path: '', component: StaffSubscriptionStepComponent, pathMatch: 'full' }];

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
        StaffSubscriptionStepComponent
    ]
})
export class StaffSubscriptionStepModule {}
