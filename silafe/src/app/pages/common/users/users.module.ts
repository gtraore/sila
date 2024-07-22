import { NgModule } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule, ReactiveFormsModule } from '@angular/forms';
import { SharedModule } from '../../../shared/shared.module';
import { UsersComponent } from './users.component';
import { UserComponent } from './user.component';

@NgModule({
    imports: [
        CommonModule,
        FormsModule,
        ReactiveFormsModule,
        SharedModule
    ],
    exports: [
        UsersComponent,
        UserComponent,
    ],
    declarations: [
        UsersComponent,
        UserComponent,
    ]
})
export class UsersModule {}
