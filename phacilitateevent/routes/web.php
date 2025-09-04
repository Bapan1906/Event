<?php



use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\Admin\SubCompanyController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Admin\LoginController;

// use App\Http\Controllers\Admin\RegisterController;

use App\Http\Controllers\Admin\PasswordController;

// use App\Http\Controllers\Frontend\IndexController;

use App\Http\Controllers\Admin\SitesettingsController;

use App\Http\Controllers\Admin\UserDetailController;

use App\Http\Controllers\Admin\CategoryController;

use App\Http\Middleware\Authenticate;

use App\Http\Controllers\Admin\BannerController;

use App\Http\Controllers\Admin\ContactController;

use App\Http\Controllers\Admin\SubscribeController;

use App\Http\Controllers\Admin\CustomerController;

use App\Http\Controllers\Admin\NotificationController;

// use App\Http\Controllers\Admin\InvoiceController;

use App\Http\Controllers\Admin\ExcelImportController;

use App\Http\Controllers\Admin\EventController;

use App\Http\Controllers\Admin\EmailController;

use App\Http\Controllers\Admin\QuestionController;

use App\Http\Controllers\Admin\QuizController;

use App\Http\Controllers\Admin\CustomerLoginController;

use App\Http\Controllers\Admin\RoleController;

use App\Http\Controllers\Admin\CustomerRegistrationController;

use App\Http\Controllers\Admin\QuestionSetController;

// use App\Http\Controllers\Admin\SettingController;

use App\Http\Controllers\Admin\QuizAttendanceController;

use App\Http\Controllers\Admin\CertificateController;

use App\Http\Controllers\Admin\TemplateManagementController;

/*

|--------------------------------------------------------------------------

| Web Routes

|--------------------------------------------------------------------------

|

| Here is where you can register web routes for your application. These

| routes are loaded by the RouteServiceProvider within a group which

| contains the "web" middleware group. Now create something great!

|

*/

//Homepage

Route::get('/', [HomeController::class, 'home']);

//Route::get('/admin/dashboard',[DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/connect/login', [LoginController::class, 'login'])->name('admin.login');


Route::get('/admin/content', 'App\Http\Controllers\Admin\PageController@index');



Route::get('/connect/logout', [LoginController::class, 'logOut'])->name('admin.logout');



Route::post('/connect/login', [LoginController::class, 'loginPost'])->name('admin.login.post');
Route::get('/connect/login', [LoginController::class, 'login'])->name('admin.login');

Route::post('/connect/user/update-password', [UserDetailController::class, 'updatePassword'])->name('update-password');
Route::get('/connect/user/update-password', [UserDetailController::class, 'showPasswordUpdateForm'])->name('password-update-form');

Route::get('/connect/forgetpassword', [PasswordController::class, 'forget'])->name('admin.forgetpassword');
Route::get('/connect/resetpassword', [PasswordController::class, 'reset']);
// forget pass
Route::get('connect/forgot-password', [PasswordController::class, 'showForgotPasswordForm'])->name('forgot-password');
Route::post('connect/forgot-password', [PasswordController::class, 'sendOTP'])->name('forgot-password.send-otp');
Route::post('connect/verify-otp', [PasswordController::class, 'verifyOTP'])->name('forgot-password.verify.otp');
Route::post('connect/reset-password', [PasswordController::class, 'resetPassword'])->name('reset-password');
Route::get('connect/reset-password-form/{email}', [PasswordController::class, 'showResetPasswordForm'])->name('password-reset-form');
Route::get('/unauthorized', function () {
    abort(401); })->name('unauthorized');

// Login

Route::group(['middleware' => 'auth', 'check'], function () {



    Route::get('/connect/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/connect/qrcode-generator', [NotificationController::class, 'QR'])->name('admin.qr');
    Route::post('/connect/qrcode-save', [NotificationController::class, 'QRSave'])->name('admin.qrsave');
    Route::post('/send-email', [NotificationController::class, 'sendEmail'])->name('qr.mail');
    Route::post('/fetch-customer', [NotificationController::class, 'fetchCustomer'])->name('qr.fetchCustomer');
    Route::get('/connect/logo', [DashboardController::class, 'logo']);
    Route::post('/connect/logo', [DashboardController::class, 'upload']);
    Route::get('/connect/dashboard/viewAll/{verified}/{event}', [DashboardController::class, 'viewAll'])->name('admin.dashboard.viewAll');
    Route::get('/connect/dashboard/viewSpent/{customer}/{event}', [DashboardController::class, 'viewSpent'])->name('admin.dashboard.viewSpent');



    // Customers

    /*
    Route::get('connect/sale-a-property/prebooking-form/step3/{id}', [CustomerController::class, 'step3'])->name('sale-a-property.prebooking-form.step3');
    */
    /*  
      Route::get('connect/sale-a-property/prebooking-form/step4/{id}', [CustomerController::class, 'step4'])->name('sale-a-property.prebooking-form.step4');
   */

    Route::get('connect/customer/fetchCustomer', [CustomerController::class, 'fetchCustomer'])->name('customer.fetchCustomer');

    Route::patch('connect/user/{id}', [CustomerController::class, 'customerupdate'])->name('customer.update');
    Route::get('connect/customer/searchCustomer', [CustomerController::class, 'searchCustomer'])->name('customer.searchCustomer');
    

    Route::get('connect/customer/changeStatus', [CustomerController::class, 'changeStatus'])->name('customer.changeStatus');

});

Route::get('contact-us', [StaticController::class, 'contactForm'])->name('static.contact');


    // Home/landing page
    Route::get('/', [QuizController::class, 'landing_page'])->name('quiz.landing');

    Route::get('/home', [QuizController::class, 'landing_page'])->name('quiz.landing');


    Route::group(['middleware' => 'web'], function () {

        // Quiz Related.
        Route::get('/{event_code?}', [QuizController::class, 'landing_page'])->name('quiz.landing');
        Route::get('/quiz/about', [QuizController::class, 'about_page'])->name('quiz.about');
        Route::get('/quiz/{event_code}', [QuizController::class, 'index'])->name('quiz.dashbiard.list');
        Route::post('/quiz/{event_code}', [QuizController::class, 'saveAnswer'])->name('quiz.save-answer');
        Route::get('/quiz/answer/{questionId}', [QuizController::class, 'getAnswer'])->name('quiz.get-answer');
        Route::post('/quiz/submit', [QuizController::class, 'submitQuiz'])->name('quiz.submit');

        // Customer Login.
        Route::get('/customer/login', [CustomerLoginController::class, 'index'])->name('customer.login');
        Route::post('/customer/login', [CustomerLoginController::class, 'loginPost'])->name('customer.login.process');
        Route::post('/customer/logout', [CustomerLoginController::class, 'logout'])->name('customer.logout');
        
        // Customer Registration.
        Route::get('/registration/{event_code}', [CustomerRegistrationController::class, 'index'])->name('customer.registration');
        Route::post('/registration/{event_code}', [CustomerRegistrationController::class, 'saveCustomerData'])->name('customer.registration.save');

        
    });

    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    Route::middleware(['auth', 'singlerole:1'])->group(function () {
    
        //Site Settings
        Route::get('connect/sitesettings', [SitesettingsController::class, 'index'])->name('sitesettings.index');
        Route::post('connect/sitesettings', [SitesettingsController::class, 'edit'])->name('sitesettings.edit');

        //Category
        Route::get('connect/category/add/index', [CategoryController::class, 'index'])->name('category.add.index');
        Route::post('connect/category/add', [CategoryController::class, 'add'])->name('category.add');
        Route::get('connect/category/list', [CategoryController::class, 'list'])->name('category.list');
        Route::get('connect/category/edit/{id}', [CategoryController::class, 'edit_cate'])->name('category.edit');
        Route::put('connect/category/update/{id}', [CategoryController::class, 'update_cate'])->name('category.update');
        Route::post('connect/category/delete/{id}', [CategoryController::class, 'delete_cate'])->name('category.delete');
    });
        
    //Routes accecisble for Super admin =3 , event admin = 10 
    // Route::middleware(['auth', 'multiplerole:1,2,24,16'])->group(function () {
    // Route::middleware(['auth', 'multiplerole'])->group(function () {

        Route::get('/connect/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        // NEW
        Route::get('/admin/dashboard/fetch-category-wise-customers', [DashboardController::class, 'fetchCategoryWiseCustomers']);
        Route::get('/admin/dashboard/fetch-facility-wise-customers', [DashboardController::class, 'fetchFacilityWiseCustomers']);


        //Notifications
        Route::get('connect/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('connect/notifications/mark-as-read/{notification}', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');

       
        //Role Managenment
        Route::get('connect/role/add/index', [RoleController::class, 'index'])->name('role.add.index');
        Route::post('connect/role/add', [RoleController::class, 'add'])->name('role.add');
        Route::get('connect/role/list', [RoleController::class, 'list'])->name('role.list');
        Route::get('connect/role/edit/{id}', [RoleController::class, 'edit'])->name('role.edit');
        Route::put('connect/role/update/{id}', [RoleController::class, 'update'])->name('role.update');
        Route::get('connect/role/delete/{id}', [RoleController::class, 'delete'])->name('role.delete');

        
        //User Managenment
        Route::get('connect/user/add/index', [UserDetailController::class, 'index'])->name('user.add.index');
        Route::post('connect/user/add', [UserDetailController::class, 'add'])->name('user.add');
        Route::get('connect/user/list', [UserDetailController::class, 'list'])->name('user.list');
        Route::get('connect/user/edit/{id}', [UserDetailController::class, 'edit'])->name('user.edit');
        Route::put('connect/user/update/{id}', [UserDetailController::class, 'update'])->name('user.update');
        Route::delete('connect/user/delete/{id}', [UserDetailController::class, 'delete'])->name('user.delete');
        Route::get('connect/user/status-change/{id}', [UserDetailController::class, 'changeStatus'])->name('user.changeStatus');
        Route::post('connect/user/toggle-status', [UserDetailController::class, 'toggleStatus'])->name('user.toggleStatus');
        Route::get('connect/user/voucher/{id}', [UserDetailController::class, 'show'])->name('voucher.show');        

        //Event Management
        Route::get('connect/event', [EventController::class, 'index'])->name('event.index');
        Route::get('connect/event/add', [EventController::class, 'add'])->name('event.add');
        Route::post('connect/event/store', [EventController::class, 'store'])->name('event.store');
        Route::get('connect/event/edit/{event_id}', [EventController::class, 'edit'])->name('event.edit');

        Route::post('connect/event/edit/{event_id}', [EventController::class, 'update'])->name('event.update');
        Route::post('connect/event/delete/{event_id}', [EventController::class, 'delete'])->name('event.delete');
        Route::get('connect/event/event-status', [EventController::class, 'eventStatus'])->name('event-status');
        Route::get('contect/event/detaills/{event_id}', [EventController::class, 'showEventDetaills'])->name('event.detaills');

        //Email Manage

        Route::get('connect/email-manage/email', [EmailController::class, 'emailDisp'])->name('email.emailShow.index');
        Route::get('connect/email-manage/email-facility-add', [EmailController::class, 'emailFacilityAdd'])->name('email.emailShow.create');
        Route::post('connect/email-manage/email-facility-save', [EmailController::class, 'emailFacilityStore'])->name('email.emailShow.save');
        Route::post('/connect/email-manage/email-sent', [EmailController::class, 'sendEmail'])->name('email.emailShow.notify');
        Route::post('/connect/email-manage/fetch-email', [EmailController::class, 'fetchEmail'])->name('email.emailFetch.show');

        // Template Management
        Route::get('/connect/template-management', [TemplateManagementController::class, 'index'])->name('template.list');
        Route::get('/connect/template-management/add', [TemplateManagementController::class, 'addTemplate'])->name('template.add');
        Route::post('/connect/template-management/add', [TemplateManagementController::class, 'storeTemplate'])->name('template.store');
        // Route::get('/connect/template-edit',[TemplateManagementController::class, 'editTemplate'])->name('template.edit');
        Route::get('/connect/template-management/edit/{id}', [TemplateManagementController::class, 'editTemplate'])->name('template.edit');
        Route::put('/connect/template-management/update/{id}', [TemplateManagementController::class, 'updateTemplate'])->name('template.update');
        Route::get('/connect/template-management/delete/{id}', [TemplateManagementController::class, 'delete'])->name('template.delete');
        Route::get('/connect/template-detaills/{id}', [TemplateManagementController::class, 'templateDetaills'])->name('template.detaills');
        
        // Route::get('/connect/certificate/{id}',[TemplateManagementController::class, 'certificate'])->name('view.certificate');

        //Attendance

        Route::get('/connect/dashboard/viewAll/{verified}', [DashboardController::class, 'viewAllAttendance'])->name('admin.attendance.viewAll');
        Route::get('/connect/dashboard/attendance-search/{verified}', [DashboardController::class, 'searchListAttendance'])->name('attendance.search');
        
        Route::get('/connect/attended-customer', [DashboardController::class, 'AttendedCustomerList'])->name('admin.attended.list');
        Route::get('/connect/attended-customer-assign-certificate/{customer}/{event}', [DashboardController::class, 'AttendedCustomerAssignCertificate'])->name('admin.attended.customer.assign.certificate');
 
        // Route::get('/customer/certificate', [DashboardController::class, 'certificateSearch'])->name('customer.certificate');
        Route::get('/customer/certificate/{customer}/{certId}', [DashboardController::class, 'certificateSearch'])->name('customer.certificate');

        Route::get('/certificate/assign/{customerId}/{certificateId}', [DashboardController::class, 'assignCertificate'])->name('certificate.assign');
        


        //Certificate Managenment
        Route::get('connect/certificate/add', [CertificateController::class, 'add'])->name('certificate.add');
        Route::post('connect/certificate/save', [CertificateController::class, 'save'])->name('certificate.save');
        Route::get('connect/certificate/list', [CertificateController::class, 'list'])->name('certificate.list');
        Route::get('connect/certificate/edit/{id}', [CertificateController::class, 'edit'])->name('certificate.edit');
        Route::put('connect/certificate/update/{id}', [CertificateController::class, 'update'])->name('certificate.update');
        Route::post('connect/certificate/delete/{id}', [CertificateController::class, 'delete'])->name('certificate.delete');
        Route::post('connect/certificate/toggle-status', [CertificateController::class, 'toggleStatus'])->name('certificate.toggleStatus');

        // facilited
        Route::get('connect/facilited-items/create', [CategoryController::class, 'create'])->name('facilited_items.create');
        Route::post('connect/facilited-items/store', [CategoryController::class, 'store'])->name('facilited_items.store');
        Route::get('connect/facilited-items', [CategoryController::class, 'view'])->name('facilited_items.index');
        Route::get('connect/facilited-items/{facilited_id}/edit', [CategoryController::class, 'edit'])->name('facilited_items.edit');
        Route::put('connect/facilited-items/{facilited_id}', [CategoryController::class, 'update'])->name('facilited_items.update');
        Route::delete('connect/facilited-items/{facilited_id}/delete', [CategoryController::class, 'delete'])->name('facilited_items.delete');
        Route::get('connect/facilited-items/event-facility', [CategoryController::class, 'eventToFacilityList'])->name('event.facilited_items.index');
        Route::get('connect/facilited-items/event-facility-add', [CategoryController::class, 'eventToFacilityAdd'])->name('event.facilited_items.create');
        Route::post('connect/facilited-items/event-facility-save', [CategoryController::class, 'eventToFacilityStore'])->name('event.facilited_items.save');
        Route::post('connect/facilited-items/event-facility-list', [CategoryController::class, 'eventFacilitedList'])->name('event.facilited_items.list');
        Route::post('connect/facilited-items/event-facility-delete', [CategoryController::class, 'eventFacilitedDelete'])->name('event.facilited_items.delete');


        //User to Facility

        Route::get('connect/facilited-items/facility-user', [CategoryController::class, 'facilityToUserList'])->name('user.facilited_items.index');
        Route::post('connect/facilited-items/user-facility-list', [CategoryController::class, 'userFacilitedList'])->name('user.facilited_items.list');
        Route::get('connect/facilited-items/user-facility-add', [CategoryController::class, 'userToFacilityAdd'])->name('user.facilited_items.create');
        Route::post('connect/facilited-items/user-facility-save', [CategoryController::class, 'userToFacilityStore'])->name('user.facilited_items.save');
        Route::post('connect/facilited-items/user-facility-delete', [CategoryController::class, 'userFacilitedDelete'])->name('user.facilited_items.delete');
        
       
        //Banner Management
        Route::get('connect/banner/add/index', [BannerController::class, 'index'])->name('banner.add.index');
        Route::post('connect/banner/add', [BannerController::class, 'add'])->name('banner.add');
        Route::get('connect/banner/list', [BannerController::class, 'list'])->name('banner.list');
        Route::get('connect/banner/edit/{id}', [BannerController::class, 'edit'])->name('banner.edit');
        Route::post('connect/banner/edit/{id}', [BannerController::class, 'update'])->name('banner.update');
        Route::get('connect/banner/delete/{id}', [BannerController::class, 'delete'])->name('banner.delete');
        Route::get('connect/banner/status-change/{id}', [BannerController::class, 'changeStatus'])->name('banner.changeStatus');

        //Contact
        Route::get('connect/contact/list', [ContactController::class, 'list'])->name('contact.list');
        Route::get('connect/contact/delete/{id}', [ContactController::class, 'delete'])->name('contact.delete');

        //Subscribe (Email)
        Route::get('connect/subscribe/list', [SubscribeController::class, 'list'])->name('subscribe.list');
        Route::get('connect/subscribe/delete/{id}', [SubscribeController::class, 'delete'])->name('subscribe.delete');

        //Excel Upload    ????
        Route::get('connect/excel/import', [ExcelImportController::class, 'index'])->name('import.form');
        Route::post('connect/excel/import/step3', [ExcelImportController::class, 'step3'])->name('import.step3');

        // Route::post('connect/excel/import/step1', [ExcelImportController::class, 'step1'])->name('import.step1');
        // Route::post('connect/excel/import/step2', [ExcelImportController::class, 'step2'])->name('import.step2');
        // Route::post('connect/excel/import/step4', [ExcelImportController::class, 'step4'])->name('import.step4');
        // Route::post('connect/excel/import/step5', [ExcelImportController::class, 'step5'])->name('import.step5');
        // Route::post('connect/excel/import/step6', [ExcelImportController::class, 'step6'])->name('import.step6');
        // Route::post('connect/excel/import/step7', [ExcelImportController::class, 'step7'])->name('import.step7');
        // Route::post('connect/excel/import/step8', [ExcelImportController::class, 'step8'])->name('import.step8');
        // Route::post('connect/excel/import/step9', [ExcelImportController::class, 'step9'])->name('import.step9');
        // Route::post('connect/excel/import/step10', [ExcelImportController::class, 'step10'])->name('import.step10');
        // Route::post('connect/excel/import/step11', [ExcelImportController::class, 'step11'])->name('import.step11');
        // Route::post('connect/excel/import/step12', [ExcelImportController::class, 'step12'])->name('import.step12');
        // Route::post('connect/excel/import/step13', [ExcelImportController::class, 'step13'])->name('import.step13');


        // Question Routes
        Route::get('/connect/dashboard/questions',[QuestionController::class, 'index'])->name('dashboard.questions');
        Route::post('/connect/dashboard/questions',[QuestionController::class, 'store'])->name('store.questions');

        Route::get('/connect/dashboard/list-questions', [QuestionController::class, 'listQuestions'])->name('dashboard.list.questions');
        Route::get('/connect/dashboard/list-question-search', [QuestionController::class, 'searchListQuestions'])->name('questions.search');


        // Question Set

        Route::get('/connect/dashboard/question-set', [QuestionSetController::class, 'index'])->name('dashboard.question.set');

        Route::get('/connect/dashboard/add-question-set/add', [QuestionSetController::class, 'addQuestionSet'])->name('dashboard.question.add');

        Route::post('/connect/dashboard/add-question-set/save', [QuestionSetController::class, 'storeQuestionSet'])->name('dashboard.question.save');
      
        Route::get('/connect/dashboard/edit-question-set/{id}', [QuestionSetController::class, 'editQUestionSet'])->name('dashboard.question.set.edit');
    
        Route::post('/connect/dashboard/update-question-set/{id}', [QuestionSetController::class, 'update'])->name('dashboard.question.update');

        Route::delete('/connect/dashboard/question-set/delete/{id}', [QuestionSetController::class, 'destroy'])->name('dashboard.question.set.delete');

        //  question-set setting 
        Route::get('/connect/dashboard/question-set/settings/{id}', [QuestionSetController::class, 'settings'])->name('dashboard.setting');  


        // Quiz Attendance 
        Route::get('/connect/dashboard/quiz-attendance', [QuizAttendanceController::class, 'index'])->name('dashboard.quiz.attendance');
        

        // customer
        Route::get('connect/user/customer-list', [CustomerController::class, 'customerlist'])->name('customer.list.user');

        Route::get('connect/customer/add-customer', [CustomerController::class, 'addCustomer'])->name('customer.add-customer');

        Route::post('connect/customer/delete-customer/{id}', [CustomerController::class, 'deleteCustomer'])->name('customer.delete-customer');

        Route::post('connect/customer/save', [CustomerController::class, 'addCustomerSave'])->name('customer.save');

        Route::post('connect/customer/add', [CustomerController::class, 'add'])->name('customer.add');

        Route::get('connect/user/{id}/customer-edit', [CustomerController::class, 'customeredit'])->name('customer.edit');

    
    // });

