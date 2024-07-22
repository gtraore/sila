import { 
    ChangeDetectionStrategy,
    Component, 
    Input,
    ViewEncapsulation 
} from '@angular/core';
import { UserIdleService } from 'angular-user-idle'; 
import { AuthService } from '../../../services/';

@Component({
    selector: 'app-receipts',
    templateUrl: './staff-receipts.component.html',
    styleUrls: ['./staff-receipts.component.scss'],
    encapsulation: ViewEncapsulation.None,
    changeDetection: ChangeDetectionStrategy.OnPush
})
export class StaffReceiptsComponent {

    public title: string;

    constructor(
        private _userIdleService: UserIdleService,
        private _authService: AuthService) {
            this.title = "Encaisements";
        }

    ngAfterViewInit() {
	
    }
}
