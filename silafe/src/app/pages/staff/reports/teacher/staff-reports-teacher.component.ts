import { 
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle'; 
import { AuthService } from '../../../../services/';

@Component({
    selector: 'app-reports-teacher',
    templateUrl: './staff-reports-teacher.component.html',
    styleUrls: ['./staff-reports-teacher.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffReportsTeacherComponent {

    public title: string;

    constructor(
        private _userIdleService: UserIdleService,
        private _authService: AuthService) {
            this.title = "Rapports Professeur";
        }

    ngAfterViewInit() {
	
    }
}
