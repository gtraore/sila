import { Component } from '@angular/core';
import { Spinner } from 'spin.js';
declare var $: any;

@Component({
    selector: 'app-waitingspin',
    templateUrl: './waitingspin.component.html'
})
export class WaitingSpinComponent {
    private spinner: Spinner;

    constructor() {
    }

    public startWaitingSpinner(): void {
        $("#spinnerContainer").show();
        var spinContainer = (<HTMLScriptElement[]><any>$("#spinnerContainer").eq(0))[0];
        this.spinner = new Spinner(this.spinnerOptions).spin(spinContainer);
    }

    public stopWaitingSpinner(): void {
        this.spinner.stop();
        $("#spinnerContainer").hide();
    }

    private spinnerOptions = {
        lines: 10, // The number of lines to draw
        length: 30, // The length of each line
        width: 13, // The line thickness
        radius: 25, // The radius of the inner circle
        scale: 1, // Scales overall size of the spinner
        corners: 1, // Corner roundness (0..1)
        color: '#757c82', // CSS color or array of colors (greyscale-500)
        fadeColor: 'transparent', // CSS color or array of colors
        speed: 1, // Rounds per second
        rotate: 0, // The rotation offset
        animation: 'spinner-line-shrink', // The CSS animation name for the lines
        direction: 1, // 1: clockwise, -1: counterclockwise
        zIndex: 2e9, // The z-index (defaults to 2000000000)
        className: 'spinner', // The CSS class to assign to the spinner
        top: '50%', // Top position relative to parent
        left: '50%', // Left position relative to parent
        shadow: '0 0 1px transparent', // Box-shadow for the lines
        position: 'fixed' // Element positioning
    };
}