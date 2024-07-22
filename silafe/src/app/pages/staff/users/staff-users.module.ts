import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { UsersModule } from '../../common/users/users.module';
import { StaffUsersComponent } from './staff-users.component';
import { StaffUserComponent } from './staff-user.component';

export const routes = [
    { path: '', component: StaffUsersComponent, pathMatch: 'full' },
    { path: 'new', component: StaffUserComponent, data: { breadcrumb: 'Nouveau' }    },
    { path: 'view/:id', component: StaffUserComponent, data: { breadcrumb: 'Consultation' }    }
];

@NgModule({
    imports: [
        CommonModule,
        RouterModule.forChild(routes),
        FormsModule,
	    ReactiveFormsModule,
        SharedModule,
        UsersModule
    ],
    declarations: [
        StaffUsersComponent,
	    StaffUserComponent,
	]
})
export class StaffUsersModule {}
