import { 
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle'; 
import { AuthService } from '../../../../services/';

@Component({
    selector: 'app-reports-student',
    templateUrl: './staff-reports-student.component.html',
    styleUrls: ['./staff-reports-student.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffReportsStudentComponent {

    public title: string;

    constructor(
        private _userIdleService: UserIdleService,
        private _authService: AuthService) {
            this.title = "Rapports Élève";
        }

    ngAfterViewInit() {
	
    }
}
