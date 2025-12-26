<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\MyController;
use App\Http\Controllers\SitemapXmlController;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Upload;
use App\Models\Comment;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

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
Route::get('/clear-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');

    return "Cache is cleared!";
});

Route::get('/foo', function () {
    Artisan::call('storage:link');
});

Route::get('/mpdfReport', [App\Http\Controllers\mpdfController::class, 'index']);

Route::get('/sitemap.xml', [SitemapXmlController::class, 'sitemap']);
Route::get('/', [App\Http\Controllers\WelcomeController::class, 'index'])->name('/');

Route::get('/about', [App\Http\Controllers\AboutController::class, 'about'])->name('about');
Route::get('/video-face', [App\Http\Controllers\MainController::class, 'main'])->name('main');
//Route::get('/resource', [App\Http\Controllers\ResourceController::class, 'index'])->name('resource');
//Route::post('/resource/search', [App\Http\Controllers\ResourceController::class, 'search'])->name('resource');
Route::any('/about/search', function (Request $request) {
    //$q = Input::get('q');
    $q = $request->q;
    $visitors = Session::get('visitors');
    if ($q != "") {
        $uploads = Upload::where('subject_name', 'LIKE', '%' . $q . '%')->paginate(5)->setPath('');

        // upper and below code is very important

        $pagination = $uploads->appends(array(
            'q' => $request->q,
        ));

        if (count($uploads) > 0) {
            return view('about')->with('uploads', $uploads)->with('visitors', $visitors)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 5);
        }

    }

    $uploads = Upload::latest()->paginate(5);

    return view('about', compact('uploads'))->with('visitors', $visitors)
        ->with('i', (request()->input('page', 1) - 1) * 5);
})->name('about.search');

Route::get('/resources', [App\Http\Controllers\UploadController::class, 'show'])->name('resources');

Route::get('login', [App\Http\Controllers\Auth\AuthController::class, 'index'])->name('login');
Route::post('post-login', [App\Http\Controllers\Auth\AuthController::class, 'postLogin'])->name('login.post');
Route::get('registration', [App\Http\Controllers\Auth\AuthController::class, 'registration'])->name('register');
Route::post('post-registration', [App\Http\Controllers\Auth\AuthController::class, 'postRegistration'])->name('register.post');
Route::post('logout', [App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout');

/* New Added Routes */
Route::get('home', [App\Http\Controllers\Auth\AuthController::class, 'home'])->middleware(['auth', 'is_verify_email', 'admin']);
Route::get('home', [App\Http\Controllers\Auth\AuthController::class, 'home'])->middleware(['auth', 'is_verify_email']);
//Route::get('home', [App\Http\Controllers\Auth\AuthController::class, 'home'])->middleware(['auth', 'is_verify_email']);
Route::get('account/verify/{token}', [App\Http\Controllers\Auth\AuthController::class, 'verifyAccount'])->name('user.verify');

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'admin'])->name('home')->middleware('admin');
//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::post('getUserEmail', [App\Http\Controllers\Auth\AuthController::class, 'getUserEmail'])->name('getUserEmail');

Route::get('forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');
Route::group(['prefix' => 'admin', 'middleware' => 'auth', 'middleware' => 'admin'], function () {

    Route::get('/password', 'App\Http\Controllers\PasswordController@index')->name('password.index');
    Route::post('/password/reset', 'App\Http\Controllers\PasswordController@store')->name('password.store');  
    /* Routes videos */
    Route::get('/videos', 'App\Http\Controllers\VideoController@index')->name('videos.index');    

    Route::get('/videos/create', 'App\Http\Controllers\VideoController@create')->name('videos.create');    

    Route::get('/videos/edit/{id}', 'App\Http\Controllers\VideoController@edit')->name('videos.edit');

    Route::post('/videos/store', 'App\Http\Controllers\VideoController@store')->name('videos.store');

    Route::post('/videos/update/{id}', 'App\Http\Controllers\VideoController@update')->name('videos.update');    

    Route::get('/videos/destroy/{id}', 'App\Http\Controllers\VideoController@destroy')->name('videos.destroy');

    Route::get('/uploads', 'App\Http\Controllers\UploadController@index')->name('uploads');
    Route::get('/uploads/create', 'App\Http\Controllers\UploadController@create')->name('uploads.create');
    Route::post('/uploads/store', 'App\Http\Controllers\UploadController@store')->name('uploads.store');
    Route::get('/uploads/destroy/{id}', 'App\Http\Controllers\UploadController@destroy')->name('uploads.destroy');

    Route::any('/uploads/search', function (Request $request) {
        //$q = Input::get('q');
        $q = $request->q;
        if ($q != "") {
            $uploads = Upload::where('subject_name', 'LIKE', '%' . $q . '%')->paginate(5)->setPath('');

            // upper and below code is very important

            $pagination = $uploads->appends(array(
                'q' => $request->q,
            ));

            if (count($uploads) > 0) {
                return view('admin.uploads.index')->with('uploads', $uploads)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 5);
            }

        }

        $uploads = Upload::latest()->paginate(5);

        return view('admin.uploads.index', compact('uploads'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    })->name('uploads.search');

    Route::get('/downloads', 'App\Http\Controllers\DownloadController@index')->name('downloads');

    Route::any('/downloads/search', function (Request $request) {
        //$q = Input::get('q');
        $q = $request->q;
        if ($q != "") {
            $downloads = Upload::where('subject_name', 'LIKE', '%' . $q . '%')->paginate(5)->setPath('');

            // upper and below code is very important

            $pagination = $downloads->appends(array(
                'q' => $request->q,
            ));

            if (count($downloads) > 0) {
                return view('admin.downloads.index')->with('downloads', $downloads)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 5);
            }

        }

        $downloads = Upload::latest()->paginate(5);

        return view('admin.downloads.index', compact('downloads'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    })->name('downloads.search');

    Route::get('/file-upload', 'App\Http\Controllers\FileUploadController@fileUpload')->name('file.upload');
    Route::get('/file-upload', 'App\Http\Controllers\FileUploadController@fileUpload')->name('file.upload');
    Route::post('/file-upload', 'App\Http\Controllers\FileUploadController@fileUploadPost')->name('file.upload.post');
    //Route::get('/file-download', 'App\Http\Controllers\FileUploadController@index')->name('file.download');

    /* Routes subjects */
    Route::get('/subjects', [
        'uses' => 'App\Http\Controllers\SubjectController@index',
        'as' => 'subjects.index',
    ]);

    Route::get('/subjects/create', [
        'uses' => 'App\Http\Controllers\SubjectController@create',
        'as' => 'subjects.create',
    ]);

    Route::get('/subjects/edit/{id}', [
        'uses' => 'App\Http\Controllers\SubjectController@edit',
        'as' => 'subjects.edit',
    ]);

    Route::post('/subjects/store', [
        'uses' => 'App\Http\Controllers\SubjectController@store',
        'as' => 'subjects.store',
    ]);

    Route::post('/subjects/update/{id}', [
        'uses' => 'App\Http\Controllers\SubjectController@update',
        'as' => 'subjects.update',
    ]);

    Route::get('/subjects/destroy/{id}', [
        'uses' => 'App\Http\Controllers\SubjectController@destroy',
        'as' => 'subjects.destroy',
    ]);

    Route::any('/subjects/search', function (Request $request) {
        //$q = Input::get('q');

        $q = $request->q;
        if ($q != "") {
            $subjects = Subject::where('subject_name', 'LIKE', '%' . $q . '%')->paginate(5)->setPath('');

            // upper and below code is very important

            $pagination = $subjects->appends(array(
                'q' => $request->q,
            ));

            if (count($subjects) > 0) {
                return view('admin.subjects.index')->with('subjects', $subjects)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 5);
            }

        }

        $subjects = Subject::latest()->paginate(5);

        return view('admin.subjects.index', compact('subjects'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    })->name('subjects.search');

    /* Routes students */
    Route::get('/students', [
        'uses' => 'App\Http\Controllers\StudentController@index',
        'as' => 'students.index',
    ]);

    Route::get('/students/destroy/{id}', [
        'uses' => 'App\Http\Controllers\StudentController@destroy',
        'as' => 'students.destroy',
    ]);

    Route::any('/students/search', function (Request $request) {
        //$q = Input::get('q');
        $q = $request->q;
        if ($q != "") {
            $students = Student::where('name', 'LIKE', '%' . $q . '%')->paginate(30)->setPath('');

            // upper and below code is very important

            $pagination = $students->appends(array(
                'q' => $request->q,
            ));

            if (count($students) > 0) {
                return view('admin.students.index')->with('students', $students)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 30);
            }

        }

        $students = Student::latest()->paginate(30);

        return view('admin.students.index', compact('students'))
            ->with('i', (request()->input('page', 1) - 1) * 30);
    })->name('students.search');

    /* Routes chapters */
    Route::get('/chapters', [
        'uses' => 'App\Http\Controllers\ChapterController@index',
        'as' => 'chapters.index',
    ]);

    Route::get('/chapters/create', [
        'uses' => 'App\Http\Controllers\ChapterController@create',
        'as' => 'chapters.create',
    ]);

    Route::get('/chapters/edit/{id}', [
        'uses' => 'App\Http\Controllers\ChapterController@edit',
        'as' => 'chapters.edit',
    ]);

    Route::post('/chapters/store', [
        'uses' => 'App\Http\Controllers\ChapterController@store',
        'as' => 'chapters.store',
    ]);

    Route::post('/chapters/update/{id}', [
        'uses' => 'App\Http\Controllers\ChapterController@update',
        'as' => 'chapters.update',
    ]);

    Route::get('/chapters/destroy/{id}', [
        'uses' => 'App\Http\Controllers\ChapterController@destroy',
        'as' => 'chapters.destroy',
    ]);

    Route::any('/chapters/search', function (Request $request) {
        //$q = Input::get('q');
        $q = $request->q;
        if ($q != "") {
            $chapters = Chapter::where('chapter_description', 'LIKE', '%' . $q . '%')->paginate(5)->setPath('');

            // upper and below code is very important

            $pagination = $chapters->appends(array(
                'q' => $request->q,
            ));

            if (count($chapters) > 0) {
                return view('admin.chapters.index')->with('chapters', $chapters)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 5);
            }

        }

        $chapters = Chapter::latest()->paginate(5);

        return view('admin.chapters.index', compact('chapters'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    })->name('chapters.search');

    /* Routes comments */
    Route::get('/comments', [
        'uses' => 'App\Http\Controllers\CommentController@index',
        'as' => 'comments.index',
    ]);

    Route::get('/comments/edit/{id}', [
        'uses' => 'App\Http\Controllers\CommentController@edit',
        'as' => 'comments.edit',
    ]);

    Route::post('/comments/update/{id}', [
        'uses' => 'App\Http\Controllers\CommentController@update',
        'as' => 'comments.update',
    ]);

    Route::get('/comments/destroy/{id}', [
        'uses' => 'App\Http\Controllers\CommentController@destroy',
        'as' => 'comments.destroy',
    ]);

    Route::any('/comments/search', function (Request $request) {
        //$q = Input::get('q');
        $q = $request->q;
        if ($q != "") {
            $comments = Comment::where('comments', 'LIKE', '%' . $q . '%')->paginate(5)->setPath('');

            // upper and below code is very important

            $pagination = $comments->appends(array(
                'q' => $request->q,
            ));

            if (count($comments) > 0) {
                return view('admin.comments.index')->with('comments', $comments)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 5);
            }

        }

        $comments = Comment::latest()->paginate(5);

        return view('admin.comments.index', compact('comments'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    })->name('comments.search');    

    Route::get('/utilities/flush', [
        'uses' => 'App\Http\Controllers\UtilityController@flush',
        'as' => 'utilities.flush',
    ]);

    Route::post('/utilities/flush-data', 'App\Http\Controllers\UtilityController@flushData')->name('utilities.flush-data');

    Route::get('/setup', [
        'uses' => 'App\Http\Controllers\SetupController@index',
        'as' => 'setup.index',
    ]);

    Route::get('/setup/edit/{id}', [
        'uses' => 'App\Http\Controllers\SetupController@edit',
        'as' => 'setup.edit',
    ]);

    Route::post('/setup/update/{id}', [
        'uses' => 'App\Http\Controllers\SetupController@update',
        'as' => 'setup.update',
    ]);

    /* Routes usermaster */
    Route::get('/users', [
        'uses' => 'App\Http\Controllers\UserMasterController@index',
        'as' => 'users.index',
    ]);

    Route::get('/users/create', [
        'uses' => 'App\Http\Controllers\UserMasterController@create',
        'as' => 'users.create',
    ]);

    Route::post('/users/store', [
        'uses' => 'App\Http\Controllers\UserMasterController@store',
        'as' => 'users.store',
    ]);

    Route::get('/users/destroy/{id}', [
        'uses' => 'App\Http\Controllers\UserMasterController@destroy',
        'as' => 'users.destroy',
    ]);

    Route::post('users/getUserid', 'App\Http\Controllers\UserMasterController@getUserid')->name('users.getUserid');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'throttle:60,1'], ], function () {
    Route::get('removeFile/{filename}', [App\Http\Controllers\PaginationController::class, 'removeFile'])->name('removeFile');

    Route::get('/questions', [
        'uses' => 'App\Http\Controllers\QuestionBankController@index',
        'as' => 'questions.index',
    ]);

    Route::get('/questions/create', [
        'uses' => 'App\Http\Controllers\QuestionBankController@create',
        'as' => 'questions.create',
    ]);

    Route::get('/questions/edit/{id}', [
        'uses' => 'App\Http\Controllers\QuestionBankController@edit',
        'as' => 'questions.edit',
    ]);

    Route::post('/questions/store', [
        'uses' => 'App\Http\Controllers\QuestionBankController@store',
        'as' => 'questions.store',
    ]);

    Route::post('/questions/update/{id}', [
        'uses' => 'App\Http\Controllers\QuestionBankController@update',
        'as' => 'questions.update',
    ]);

    Route::get('/questions/destroy/{id}', [
        'uses' => 'App\Http\Controllers\QuestionBankController@destroy',
        'as' => 'questions.destroy',
    ]);

    Route::any('/questions/search', function (Request $request) {

        $q = $request->q;
        if ($q != "") {
            if (Auth::user()->name == 'Admin') {
                $questions = Question::with('subject')->with('chapter')->whereHas('subject', function ($query) use ($q) {
                    $query->where('subject_name', 'like', '%' . $q . '%');
                })->orWhereHas('chapter', function ($query) use ($q) {
                    $query->where('chapter_description', 'like', '%' . $q . '%');
                })->orWhere(function ($query) use ($q) {
                    $query->where('question', 'LIKE', '%' . $q . '%');
                })->paginate(5)->setPath('');

            } else {
                $questions = Question::with('subject')->with('chapter')->whereHas('subject', function ($query) use ($q) {
                    $query->where('subject_name', 'like', '%' . $q . '%')->where('user_id', auth()->id());
                })->orWhereHas('chapter', function ($query) use ($q) {
                    $query->where('chapter_description', 'like', '%' . $q . '%')->where('user_id', auth()->id());
                })->orWhere(function ($query) use ($q) {
                    $query->where('question', 'LIKE', '%' . $q . '%')->where('user_id', auth()->id());
                })->paginate(5)->setPath('');
            }

            // upper and below code is very important

            $pagination = $questions->appends(array(
                'q' => $request->q,
            ));

            // a query is being added to $questions

            if (count($questions) > 0) {
                return view('admin.questions.index')->with('questions', $questions)->withQuery($q)->with('i', (request()->input('page', 1) - 1) * 5);
            } else {
                return view('admin.questions.index')->with('search_result', 'No records found !!!');
            }

        } else {
            if (Auth::user()->name == 'Admin') {
                $questions = Question::latest()->paginate(5);
            } else {
                $questions = Question::where('user_id', auth()->id())->latest()->paginate(5);
            }

            return view('admin.questions.index', compact('questions'))
                ->with('i', (request()->input('page', 1) - 1) * 5);
        }

    })->name('questions.search');

    Route::post('questions/getchapters', 'App\Http\Controllers\QuestionBankController@getChapters')->name('questions.getchapters');
    Route::post('settings/upload', 'App\Http\Controllers\SettingsController@upload')->name('settings.upload');

    Route::get('/parameters', [
        'uses' => 'App\Http\Controllers\ParameterController@index',
        'as' => 'parameters.index',
    ]);

    Route::get('/parameters/create', [
        'uses' => 'App\Http\Controllers\ParameterController@create',
        'as' => 'parameters.create',
    ]);

    Route::post('/parameters/store', [
        'uses' => 'App\Http\Controllers\ParameterController@store',
        'as' => 'parameters.store',
    ]);

    Route::get('/parameters/destroy/{id}', [
        'uses' => 'App\Http\Controllers\ParameterController@destroy',
        'as' => 'parameters.destroy',
    ]);

    Route::post('/parameters/updateTag', 'App\Http\Controllers\ParameterController@updateTag')->name('parameters.updateTag');

    Route::get('/utilities', [
        'uses' => 'App\Http\Controllers\UtilityController@index',
        'as' => 'utilities.index',
    ]);

    Route::post('/utilities/process', [
        'uses' => 'App\Http\Controllers\UtilityController@process',
        'as' => 'utilities.process',
    ]);

    // pdf file display and print with test id
    Route::get('/outputs', 'App\Http\Controllers\OutputController@showOutput');
    Route::get('/importExportViewPDF', 'App\Http\Controllers\OutputController@importExportViewPDF');
    Route::post('/outputs/pdf', 'App\Http\Controllers\OutputController@createOutputPDF');
    Route::get('/detail-outputs', 'App\Http\Controllers\OutputController@showDetailOutput');
    Route::post('/detail-ind-outputs', 'App\Http\Controllers\OutputController@showIndDetailOutput');
    //Route::get('/detail-ind-outputs', 'App\Http\Controllers\OutputController@showIndDetailOutput');
    Route::get('/display-ind-outputs/{test_id}/{roll_no}', 'App\Http\Controllers\OutputController@displayIndOutput')->name('displayIndOutput');

    Route::post('/tag', 'App\Http\Controllers\QuestionBankController@tag')->name('questions.indexTagInterface.tag');
    Route::post('/untag', 'App\Http\Controllers\QuestionBankController@untag')->name('questions.indexTagInterface.untag');

    // remove file
    Route::get('removeFile/{filename}', [App\Http\Controllers\PaginationController::class, 'removeFile'])->name('removeFile');
    
    //import questions from excel file
    Route::get('importView', [MyController::class, 'importView'])->name('importView');
    Route::post('import', [MyController::class, 'import'])->name('import');
});

Route::get('/admin/questions/indexTagInterface/search/', [
    'uses' => 'App\Http\Controllers\QuestionBankController@search',
    'as' => 'questions.indexTagInterface.search',
]);

Route::post('/admin/questions/show', 'App\Http\Controllers\QuestionBankController@show')->name('questions.show');
Route::get('/admin/questions/list/{subject_code}/{chapter_code}', 'App\Http\Controllers\QuestionBankController@list')->name('questions.list');

Route::get('/admin/questions/tagInterface', [
    'uses' => 'App\Http\Controllers\QuestionBankController@tagInterface',
    'as' => 'questions.tagInterface',
]);

Route::post('/admin/questions/tagQuestions', [
    'uses' => 'App\Http\Controllers\QuestionBankController@tagQuestions',
    'as' => 'questions.tagQuestions',
]);

Route::get('/admin/questions/indexTagInterface/{subject_code?}/{chapter_code?}/{search?}', [
    'uses' => 'App\Http\Controllers\QuestionBankController@indexTagInterface',
    'as' => 'questions.indexTagInterface',
]);

Route::post('/admin/questions/indexTagInterface/updateQuestionTag', 'App\Http\Controllers\QuestionBankController@updateQuestionTag')->name('questions.indexTagInterface.updateQuestionTag');

Route::post('comments/store', [
    'uses' => 'App\Http\Controllers\CommentController@store',
    'as' => 'comments.store',
]);

Route::post('getchapters', 'App\Http\Controllers\QuestionBankController@getChapters')->name('getchapters');
Route::post('saveblog', 'App\Http\Controllers\QuestionBankController@saveBlog')->name('saveblog');

Route::get('/test', 'App\Http\Controllers\TestController@index')->name('test.index');
Route::get('/test/register', [
    'uses' => 'App\Http\Controllers\TestController@register',
    'as' => 'test.register',
]);

Route::post('/test/post', [
    'uses' => 'App\Http\Controllers\TestController@post',
    'as' => 'test.post_register',
]);

Route::post('/test/login', [
    'uses' => 'App\Http\Controllers\TestController@login',
    'as' => 'test.login',
]);

Route::get('/test/view_passkey', [
    'uses' => 'App\Http\Controllers\TestController@view_passkey',
    'as' => 'test.view_passkey',
]);

Route::post('/test/validate_passkey', [
    'uses' => 'App\Http\Controllers\TestController@validate_passkey',
    'as' => 'test.validate_passkey',
]);

Route::get('/test/view_instructions', [
    'uses' => 'App\Http\Controllers\TestController@view_instructions',
    'as' => 'test.view_instructions',
]);

Route::post('/test/init', [
    'uses' => 'App\Http\Controllers\TestController@init',
    'as' => 'test.init',
]);

Route::post('/test/updateReply', 'App\Http\Controllers\TestController@updateReply')->name('test.updateReply');

Route::any('/test/results', [
    'uses' => 'App\Http\Controllers\TestController@results',
    'as' => 'test.results',
]);

Route::any('/test/logout', [
    'uses' => 'App\Http\Controllers\TestController@logout',
    'as' => 'test.logout',
]);

Route::get('/test/online-compiler', [
    'uses' => 'App\Http\Controllers\TestController@online_compiler',
    'as' => 'test.online_compiler',
]);

Route::post('/test/onlineMake', 'App\Http\Controllers\TestController@onlineMake')->name('test.onlineMake');

Route::get('importExportView', [MyController::class, 'importExportView']);
Route::post('export', [MyController::class, 'export'])->name('export');

Route::get('report', [MyController::class, 'generatePDF'])->name('report');

Route::get('/test/showMailView', [
    'uses' => 'App\Http\Controllers\TestController@showMailView',
    'as' => 'test.showMailView',
]);

Route::post('/test/sendEmail', [
    'uses' => 'App\Http\Controllers\TestController@sendEmail',
    'as' => 'test.sendEmail',
]);

Route::get('/attendance', [
    'uses' => 'App\Http\Controllers\AttendanceController@index',
    'as' => 'attendance.index',
]);

Route::post('/attendance/post', [App\Http\Controllers\AttendanceController::class, 'post'])->name('attendance.post_register');

Route::get('attendance/verify/{token}', [App\Http\Controllers\AttendanceController::class, 'verifyAttendance'])->name('attendance.verify');

Route::get('exportAttendanceView', [App\Http\Controllers\AttendanceController::class, 'exportAttendanceView']);
Route::post('exportAttendance', [App\Http\Controllers\AttendanceController::class, 'exportAttendance'])->name('exportAttendance');
Route::get('paginate', 'App\Http\Controllers\PaginationController@index')->name('paginate');
Route::get('get/{filename}', [App\Http\Controllers\PaginationController::class, 'getFile'])->name('getFile');
