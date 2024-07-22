// Http testing module and mocking controller
import { HttpClientTestingModule, HttpTestingController } from '@angular/common/http/testing';
import { TestBed, inject } from '@angular/core/testing';
import { BaseService } from './base.service';
import { environment } from '../../environments/environment';
import { APP_CONFIG, APP_DI_CONFIG } from '../app.config';

describe('BaseService testing', () => {

    let baseService: BaseService;
    let httpMock: HttpTestingController;
    const testData = {Response: 'success'};

    beforeEach(() => {
        TestBed.configureTestingModule({
            providers: [
                { provide: APP_CONFIG, useValue: APP_DI_CONFIG },
                BaseService,
            ],
            imports: [
                HttpClientTestingModule
            ]
        });

        // Inject the http service and test controller for each test
        baseService = TestBed.get(BaseService);
        httpMock = TestBed.get(HttpTestingController);
    });

    /// Tests begin ///
    it('can test BaseService.get', 
         () => {
            baseService.get('get').subscribe(data =>
                expect(data).toEqual(testData)
            );

            // We set the expectations for the HttpClient mock
            const req = httpMock.expectOne(`${environment.apiEndPoint}get`);
            expect(req.request.method).toEqual('GET');
            // Then we set the fake data to be returned by the mock
            req.flush(testData);

            // Finally, assert that there are no outstanding requests.
            httpMock.verify();
        }
    );

    it('can test BaseService.put', 
         () => {
            baseService.put('put', {}).subscribe(data =>
                expect(data).toEqual(testData)
            );

            // We set the expectations for the HttpClient mock
            const req = httpMock.expectOne(`${environment.apiEndPoint}put`);
            expect(req.request.method).toEqual('PUT');
            // Then we set the fake data to be returned by the mock
            req.flush(testData);

            // Finally, assert that there are no outstanding requests.
            httpMock.verify();
        }
    );

    it('can test BaseService.post', 
         () => {
            baseService.post('post', {}).subscribe(data =>
                expect(data).toEqual(testData)
            );

            // We set the expectations for the HttpClient mock
            const req = httpMock.expectOne(`${environment.apiEndPoint}post`);
            expect(req.request.method).toEqual('POST');
            // Then we set the fake data to be returned by the mock
            req.flush(testData);

            // Finally, assert that there are no outstanding requests.
            httpMock.verify();
        }
    );

    it('can test BaseService.delete', 
         () => {
            baseService.delete('delete', '1234').subscribe(data =>
                expect(data).toEqual(testData)
            );

            // We set the expectations for the HttpClient mock
            const req = httpMock.expectOne(`${environment.apiEndPoint}delete/1234`);
            expect(req.request.method).toEqual('DELETE');
            // Then we set the fake data to be returned by the mock
            req.flush(testData);

            // Finally, assert that there are no outstanding requests.
            httpMock.verify();
        }
    );

    afterEach(() => {
        httpMock.verify();
    });

});